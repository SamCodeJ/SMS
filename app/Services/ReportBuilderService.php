<?php

namespace App\Services;

use App\Models\CustomReport;
use App\Models\ReportTemplate;
use App\Models\DataSource;
use App\Models\ReportExecution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

class ReportBuilderService
{
    protected QueryBuilderService $queryBuilderService;
    protected ReportExportService $exportService;

    public function __construct(
        QueryBuilderService $queryBuilderService,
        ReportExportService $exportService
    ) {
        $this->queryBuilderService = $queryBuilderService;
        $this->exportService = $exportService;
    }

    /**
     * Execute a custom report.
     */
    public function executeReport(CustomReport $report, array $parameters = [], string $format = 'json'): array
    {
        $execution = $this->createExecution($report, $parameters, $format);
        
        try {
            $execution->markAsStarted();
            
            // Build and execute query
            $query = $this->queryBuilderService->buildQuery($report->query_builder, $parameters);
            $data = $query->get();
            
            // Apply formatting
            $formattedData = $this->applyFormatting($data, $report->formatting);
            
            // Apply grouping if specified
            if (!empty($report->grouping)) {
                $formattedData = $this->applyGrouping($formattedData, $report->grouping);
            }
            
            // Apply sorting if specified
            if (!empty($report->sorting)) {
                $formattedData = $this->applySorting($formattedData, $report->sorting);
            }
            
            $result = [
                'data' => $formattedData,
                'metadata' => [
                    'total_records' => $formattedData->count(),
                    'execution_time' => $execution->getDuration(),
                    'parameters' => $parameters,
                    'format' => $format,
                ],
            ];
            
            if ($format !== 'json') {
                $filePath = $this->exportService->export($formattedData, $format, $report->name);
                $execution->markAsCompleted($filePath, $formattedData->count());
                $result['file_path'] = $filePath;
                $result['download_url'] = $execution->getDownloadUrl();
            } else {
                $execution->markAsCompleted('', $formattedData->count());
            }
            
            return $result;
            
        } catch (\Exception $e) {
            $execution->markAsFailed($e->getMessage());
            Log::error('Report execution failed', [
                'report_id' => $report->id,
                'error' => $e->getMessage(),
                'parameters' => $parameters,
            ]);
            throw $e;
        }
    }

    /**
     * Preview a report with limited data.
     */
    public function previewReport(CustomReport $report, array $parameters = [], int $limit = 100): array
    {
        $query = $this->queryBuilderService->buildQuery($report->query_builder, $parameters);
        $data = $query->limit($limit)->get();
        
        $formattedData = $this->applyFormatting($data, $report->formatting);
        
        return [
            'data' => $formattedData,
            'metadata' => [
                'total_records' => $formattedData->count(),
                'is_preview' => true,
                'preview_limit' => $limit,
            ],
        ];
    }

    /**
     * Validate report configuration.
     */
    public function validateReport(CustomReport $report): array
    {
        $errors = [];
        
        // Validate query builder
        if (empty($report->query_builder)) {
            $errors[] = 'Query builder configuration is required';
        } else {
            $queryValidation = $this->queryBuilderService->validateQuery($report->query_builder);
            if (!$queryValidation['valid']) {
                $errors = array_merge($errors, $queryValidation['errors']);
            }
        }
        
        // Validate fields selection
        if (empty($report->fields_selection)) {
            $errors[] = 'At least one field must be selected';
        }
        
        // Validate data source access
        if (isset($report->query_builder['data_source_id'])) {
            $dataSource = DataSource::find($report->query_builder['data_source_id']);
            if (!$dataSource) {
                $errors[] = 'Data source not found';
            } elseif (!$dataSource->canBeAccessedBy(auth()->user())) {
                $errors[] = 'Access denied to data source';
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Get available data sources for a user.
     */
    public function getAvailableDataSources($user): Collection
    {
        return DataSource::active()
            ->get()
            ->filter(function ($dataSource) use ($user) {
                return $dataSource->canBeAccessedBy($user);
            });
    }

    /**
     * Create a new report from template.
     */
    public function createFromTemplate(ReportTemplate $template, array $data, $user): CustomReport
    {
        $report = new CustomReport();
        $report->name = $data['name'];
        $report->description = $data['description'] ?? '';
        $report->category = $template->category;
        $report->template_id = $template->id;
        $report->created_by = $user->id;
        
        // Copy template configuration
        $report->query_builder = $template->query_config;
        $report->fields_selection = $data['fields_selection'] ?? [];
        $report->filters = $data['filters'] ?? [];
        $report->grouping = $data['grouping'] ?? [];
        $report->sorting = $data['sorting'] ?? [];
        $report->formatting = $data['formatting'] ?? [];
        $report->layout = $template->getDefaultLayout();
        $report->permissions = $data['permissions'] ?? [];
        
        $report->save();
        $report->logAudit('created');
        
        return $report;
    }

    /**
     * Clone a report.
     */
    public function cloneReport(CustomReport $sourceReport, array $data, $user): CustomReport
    {
        $cloned = $sourceReport->cloneForUser($user, $data['name']);
        $cloned->logAudit('created');
        
        return $cloned;
    }

    /**
     * Get report statistics.
     */
    public function getReportStatistics(CustomReport $report): array
    {
        $executions = $report->executions();
        
        return [
            'total_executions' => $executions->count(),
            'successful_executions' => $executions->completed()->count(),
            'failed_executions' => $executions->failed()->count(),
            'last_execution' => $report->getLastExecution(),
            'average_execution_time' => $executions->completed()->avg('duration') ?? 0,
            'total_records_processed' => $executions->completed()->sum('record_count') ?? 0,
        ];
    }

    /**
     * Create report execution record.
     */
    protected function createExecution(CustomReport $report, array $parameters, string $format): ReportExecution
    {
        return ReportExecution::create([
            'report_id' => $report->id,
            'executed_by' => auth()->id(),
            'status' => 'pending',
            'parameters' => $parameters,
            'export_format' => $format,
        ]);
    }

    /**
     * Apply formatting to data.
     */
    protected function applyFormatting(Collection $data, array $formatting): Collection
    {
        if (empty($formatting)) {
            return $data;
        }

        return $data->map(function ($item) use ($formatting) {
            $formatted = [];
            
            foreach ($item as $key => $value) {
                if (isset($formatting[$key])) {
                    $formatted[$key] = $this->formatValue($value, $formatting[$key]);
                } else {
                    $formatted[$key] = $value;
                }
            }
            
            return $formatted;
        });
    }

    /**
     * Format a single value.
     */
    protected function formatValue($value, array $format)
    {
        $type = $format['type'] ?? 'string';
        
        return match($type) {
            'date' => $value ? \Carbon\Carbon::parse($value)->format($format['format'] ?? 'Y-m-d') : null,
            'datetime' => $value ? \Carbon\Carbon::parse($value)->format($format['format'] ?? 'Y-m-d H:i:s') : null,
            'number' => is_numeric($value) ? number_format($value, $format['decimals'] ?? 2) : $value,
            'currency' => is_numeric($value) ? ($format['symbol'] ?? '₦') . number_format($value, 2) : $value,
            'percentage' => is_numeric($value) ? number_format($value * 100, $format['decimals'] ?? 2) . '%' : $value,
            'boolean' => $value ? ($format['true_label'] ?? 'Yes') : ($format['false_label'] ?? 'No'),
            default => $value,
        };
    }

    /**
     * Apply grouping to data.
     */
    protected function applyGrouping(Collection $data, array $grouping): Collection
    {
        if (empty($grouping['fields'])) {
            return $data;
        }

        $grouped = $data->groupBy($grouping['fields']);
        
        if ($grouping['aggregate'] ?? false) {
            return $grouped->map(function ($group) use ($grouping) {
                return $this->applyAggregation($group, $grouping['aggregate']);
            });
        }
        
        return $grouped;
    }

    /**
     * Apply aggregation to grouped data.
     */
    protected function applyAggregation(Collection $group, array $aggregation): array
    {
        $result = [];
        
        foreach ($aggregation as $field => $function) {
            $result[$field] = match($function) {
                'sum' => $group->sum($field),
                'avg' => $group->avg($field),
                'count' => $group->count(),
                'min' => $group->min($field),
                'max' => $group->max($field),
                default => $group->first()[$field] ?? null,
            };
        }
        
        return $result;
    }

    /**
     * Apply sorting to data.
     */
    protected function applySorting(Collection $data, array $sorting): Collection
    {
        if (empty($sorting)) {
            return $data;
        }

        return $data->sortBy(function ($item) use ($sorting) {
            $sortValues = [];
            
            foreach ($sorting as $sort) {
                $value = $item[$sort['field']] ?? null;
                $sortValues[] = $sort['direction'] === 'desc' ? -$value : $value;
            }
            
            return $sortValues;
        });
    }
} 