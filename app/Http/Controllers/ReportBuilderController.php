<?php

namespace App\Http\Controllers;

use App\Models\CustomReport;
use App\Models\ReportTemplate;
use App\Models\DataSource;
use App\Models\ReportExecution;
use App\Services\ReportBuilderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class ReportBuilderController extends Controller
{
    protected ReportBuilderService $reportBuilderService;

    public function __construct(ReportBuilderService $reportBuilderService)
    {
        $this->reportBuilderService = $reportBuilderService;
    }

    /**
     * Display the report builder dashboard.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        // Get user's reports
        $myReports = CustomReport::where('created_by', $user->id)
            ->with(['template', 'creator'])
            ->latest()
            ->paginate(10);

        // Get shared reports
        $sharedReports = CustomReport::whereHas('shares', function ($query) use ($user) {
            $query->where('shared_with', $user->id)
                  ->where('is_active', true)
                  ->where(function ($q) {
                      $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                  });
        })->with(['template', 'creator'])->latest()->take(10)->get();

        // Get public reports
        $publicReports = CustomReport::where('is_public', true)
            ->where('is_published', true)
            ->with(['template', 'creator'])
            ->latest()
            ->take(10)
            ->get();

        // Get recent executions
        $recentExecutions = ReportExecution::where('executed_by', $user->id)
            ->with(['report'])
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'myReports',
            'sharedReports',
            'publicReports',
            'recentExecutions'
        ));
    }

    /**
     * Show the form for creating a new report.
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        
        $templates = ReportTemplate::active()
            ->get()
            ->filter(function ($template) use ($user) {
                return $template->canBeUsedBy($user);
            });

        $dataSources = $this->reportBuilderService->getAvailableDataSources($user);
        
        $templateId = $request->get('template_id');
        $selectedTemplate = $templateId ? $templates->find($templateId) : null;

        return view('reports.create', compact(
            'templates',
            'dataSources',
            'selectedTemplate'
        ));
    }

    /**
     * Store a newly created report.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'template_id' => 'nullable|exists:report_templates,id',
            'query_builder' => 'required|array',
            'fields_selection' => 'required|array|min:1',
            'filters' => 'nullable|array',
            'grouping' => 'nullable|array',
            'sorting' => 'nullable|array',
            'formatting' => 'nullable|array',
            'permissions' => 'nullable|array',
            'is_public' => 'boolean',
        ]);

        $user = Auth::user();
        
        // Create the report
        $report = new CustomReport();
        $report->name = $request->name;
        $report->description = $request->description;
        $report->category = $request->category;
        $report->template_id = $request->template_id;
        $report->created_by = $user->id;
        $report->query_builder = $request->query_builder;
        $report->fields_selection = $request->fields_selection;
        $report->filters = $request->filters ?? [];
        $report->grouping = $request->grouping ?? [];
        $report->sorting = $request->sorting ?? [];
        $report->formatting = $request->formatting ?? [];
        $report->layout = $request->layout ?? [];
        $report->permissions = $request->permissions ?? [];
        $report->is_public = $request->boolean('is_public', false);
        $report->is_published = false;

        // Validate the report
        $validation = $this->reportBuilderService->validateReport($report);
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => 'Report validation failed',
                'errors' => $validation['errors'],
            ], 422);
        }

        $report->save();
        $report->logAudit('created');

        return response()->json([
            'success' => true,
            'message' => 'Report created successfully',
            'report' => $report->load(['template', 'creator']),
        ]);
    }

    /**
     * Display the specified report.
     */
    public function show(CustomReport $report): View
    {
        $user = Auth::user();
        
        if (!$report->canBeViewedBy($user)) {
            abort(403, 'You do not have permission to view this report.');
        }

        $report->load(['template', 'creator', 'shares.sharedWith', 'comments.user']);
        
        $statistics = $this->reportBuilderService->getReportStatistics($report);
        
        return view('reports.show', compact('report', 'statistics'));
    }

    /**
     * Show the form for editing the specified report.
     */
    public function edit(CustomReport $report): View
    {
        $user = Auth::user();
        
        if (!$report->canBeEditedBy($user)) {
            abort(403, 'You do not have permission to edit this report.');
        }

        $templates = ReportTemplate::active()
            ->get()
            ->filter(function ($template) use ($user) {
                return $template->canBeUsedBy($user);
            });

        $dataSources = $this->reportBuilderService->getAvailableDataSources($user);

        return view('reports.edit', compact('report', 'templates', 'dataSources'));
    }

    /**
     * Update the specified report.
     */
    public function update(Request $request, CustomReport $report): JsonResponse
    {
        $user = Auth::user();
        
        if (!$report->canBeEditedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit this report.',
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'query_builder' => 'required|array',
            'fields_selection' => 'required|array|min:1',
            'filters' => 'nullable|array',
            'grouping' => 'nullable|array',
            'sorting' => 'nullable|array',
            'formatting' => 'nullable|array',
            'permissions' => 'nullable|array',
            'is_public' => 'boolean',
        ]);

        $oldValues = $report->toArray();

        $report->name = $request->name;
        $report->description = $request->description;
        $report->category = $request->category;
        $report->query_builder = $request->query_builder;
        $report->fields_selection = $request->fields_selection;
        $report->filters = $request->filters ?? [];
        $report->grouping = $request->grouping ?? [];
        $report->sorting = $request->sorting ?? [];
        $report->formatting = $request->formatting ?? [];
        $report->layout = $request->layout ?? [];
        $report->permissions = $request->permissions ?? [];
        $report->is_public = $request->boolean('is_public', false);

        // Validate the report
        $validation = $this->reportBuilderService->validateReport($report);
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => 'Report validation failed',
                'errors' => $validation['errors'],
            ], 422);
        }

        $report->save();
        $report->logAudit('updated', $oldValues, $report->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Report updated successfully',
            'report' => $report->load(['template', 'creator']),
        ]);
    }

    /**
     * Remove the specified report.
     */
    public function destroy(CustomReport $report): JsonResponse
    {
        $user = Auth::user();
        
        if (!$report->canBeEditedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete this report.',
            ], 403);
        }

        $report->logAudit('deleted');
        $report->delete();

        return response()->json([
            'success' => true,
            'message' => 'Report deleted successfully',
        ]);
    }

    /**
     * Execute a report and return results.
     */
    public function execute(Request $request, CustomReport $report): JsonResponse
    {
        $user = Auth::user();
        
        if (!$report->canBeExecutedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to execute this report.',
            ], 403);
        }

        $request->validate([
            'parameters' => 'nullable|array',
            'format' => 'nullable|string|in:json,pdf,excel,csv',
        ]);

        $parameters = $request->get('parameters', []);
        $format = $request->get('format', 'json');

        try {
            $result = $this->reportBuilderService->executeReport($report, $parameters, $format);
            $report->logAudit('executed');

            return response()->json([
                'success' => true,
                'message' => 'Report executed successfully',
                'result' => $result,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Report execution failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Preview a report with limited data.
     */
    public function preview(Request $request, CustomReport $report): JsonResponse
    {
        $user = Auth::user();
        
        if (!$report->canBeViewedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this report.',
            ], 403);
        }

        $request->validate([
            'parameters' => 'nullable|array',
            'limit' => 'nullable|integer|min:1|max:1000',
        ]);

        $parameters = $request->get('parameters', []);
        $limit = $request->get('limit', 100);

        try {
            $result = $this->reportBuilderService->previewReport($report, $parameters, $limit);

            return response()->json([
                'success' => true,
                'message' => 'Report preview generated successfully',
                'result' => $result,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Report preview failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clone a report.
     */
    public function clone(Request $request, CustomReport $report): JsonResponse
    {
        $user = Auth::user();
        
        if (!$report->canBeViewedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to clone this report.',
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $cloned = $this->reportBuilderService->cloneReport($report, $request->only(['name']), $user);

        return response()->json([
            'success' => true,
            'message' => 'Report cloned successfully',
            'report' => $cloned->load(['template', 'creator']),
        ]);
    }

    /**
     * Download report execution file.
     */
    public function download(ReportExecution $execution): Response
    {
        $user = Auth::user();
        
        if (!$execution->report->canBeViewedBy($user)) {
            abort(403, 'You do not have permission to download this report.');
        }

        if (!$execution->fileExists()) {
            abort(404, 'Report file not found.');
        }

        $filePath = storage_path('app/' . $execution->file_path);
        $filename = basename($execution->file_path);

        return response()->download($filePath, $filename);
    }

    /**
     * Get available data sources.
     */
    public function getDataSources(): JsonResponse
    {
        $user = Auth::user();
        $dataSources = $this->reportBuilderService->getAvailableDataSources($user);

        return response()->json([
            'success' => true,
            'data_sources' => $dataSources,
        ]);
    }

    /**
     * Get data source fields.
     */
    public function getDataSourceFields(DataSource $dataSource): JsonResponse
    {
        $user = Auth::user();
        
        if (!$dataSource->canBeAccessedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this data source.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'fields' => $dataSource->getAvailableFields(),
            'relationships' => $dataSource->getRelationships(),
        ]);
    }

    /**
     * Get data source sample data.
     */
    public function getDataSourceSample(DataSource $dataSource): JsonResponse
    {
        $user = Auth::user();
        
        if (!$dataSource->canBeAccessedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this data source.',
            ], 403);
        }

        $sampleData = $dataSource->getSampleData(10);

        return response()->json([
            'success' => true,
            'sample_data' => $sampleData,
            'record_count' => $dataSource->getRecordCount(),
        ]);
    }
} 