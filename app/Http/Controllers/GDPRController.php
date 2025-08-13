<?php

namespace App\Http\Controllers;

use App\Models\GdprDataRequest;
use App\Models\GdprConsent;
use App\Models\User;
use App\Services\GDPRComplianceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GDPRController extends Controller
{
    protected GDPRComplianceService $gdprService;

    public function __construct(GDPRComplianceService $gdprService)
    {
        $this->gdprService = $gdprService;
        $this->middleware('auth');
    }

    /**
     * Display GDPR dashboard for current user.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        $data = [
            'user' => $user,
            'dataRequests' => GdprDataRequest::where('user_id', $user->id)
                                            ->orderBy('created_at', 'desc')
                                            ->paginate(10),
            'consents' => GdprConsent::where('user_id', $user->id)
                                    ->orderBy('created_at', 'desc')
                                    ->get(),
            'availableDataTypes' => $this->gdprService->getAvailableDataTypes(),
        ];

        return view('gdpr.dashboard', $data);
    }

    /**
     * Request data export (Right to Access / Data Portability).
     */
    public function requestDataExport(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data_types' => 'array',
            'data_types.*' => 'string|in:' . implode(',', array_keys($this->gdprService->getAvailableDataTypes())),
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $dataTypes = $request->input('data_types', array_keys($this->gdprService->getAvailableDataTypes()));

        $dataRequest = GdprDataRequest::create([
            'user_id' => $user->id,
            'requested_by' => $user->id,
            'request_type' => 'access',
            'description' => $request->input('description'),
            'requested_data_types' => $dataTypes,
        ]);

        return response()->json([
            'message' => 'Data export request submitted successfully',
            'request_id' => $dataRequest->id,
            'status' => $dataRequest->status,
        ]);
    }

    /**
     * Request data erasure (Right to be Forgotten).
     */
    public function requestDataErasure(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data_types' => 'array',
            'data_types.*' => 'string|in:' . implode(',', array_keys($this->gdprService->getAvailableDataTypes())),
            'description' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $dataTypes = $request->input('data_types', ['profile', 'communication', 'files']);

        $dataRequest = GdprDataRequest::create([
            'user_id' => $user->id,
            'requested_by' => $user->id,
            'request_type' => 'erasure',
            'description' => $request->input('description'),
            'requested_data_types' => $dataTypes,
        ]);

        return response()->json([
            'message' => 'Data erasure request submitted successfully',
            'request_id' => $dataRequest->id,
            'status' => $dataRequest->status,
        ]);
    }

    /**
     * Request data rectification.
     */
    public function requestDataRectification(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required|string|max:1000',
            'data_types' => 'array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();

        $dataRequest = GdprDataRequest::create([
            'user_id' => $user->id,
            'requested_by' => $user->id,
            'request_type' => 'rectification',
            'description' => $request->input('description'),
            'requested_data_types' => $request->input('data_types', ['profile']),
        ]);

        return response()->json([
            'message' => 'Data rectification request submitted successfully',
            'request_id' => $dataRequest->id,
            'status' => $dataRequest->status,
        ]);
    }

    /**
     * Grant consent for specific type.
     */
    public function grantConsent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'consent_type' => 'required|string|in:cookies,data_processing,marketing,analytics,third_party,essential',
            'consent_text' => 'required|string',
            'version' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        
        $consent = $this->gdprService->grantConsent(
            $user,
            $request->input('consent_type'),
            $request->input('consent_text'),
            $request->input('version', '1.0')
        );

        return response()->json([
            'message' => 'Consent granted successfully',
            'consent' => [
                'type' => $consent->consent_type,
                'granted_at' => $consent->granted_at,
                'status' => $consent->status_label,
            ],
        ]);
    }

    /**
     * Withdraw consent for specific type.
     */
    public function withdrawConsent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'consent_type' => 'required|string',
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $consent = GdprConsent::where('user_id', $user->id)
                             ->where('consent_type', $request->input('consent_type'))
                             ->first();

        if (!$consent) {
            return response()->json(['error' => 'Consent not found'], 404);
        }

        $result = $consent->withdraw($request->input('reason'));

        if ($result) {
            return response()->json([
                'message' => 'Consent withdrawn successfully',
                'consent' => [
                    'type' => $consent->consent_type,
                    'withdrawn_at' => $consent->withdrawn_at,
                    'status' => $consent->status_label,
                ],
            ]);
        }

        return response()->json(['error' => 'Failed to withdraw consent'], 500);
    }

    /**
     * Download exported data file.
     */
    public function downloadExport(GdprDataRequest $request): StreamedResponse
    {
        if ($request->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (!$request->export_file_path || !Storage::exists($request->export_file_path)) {
            abort(404, 'Export file not found');
        }

        return Storage::download($request->export_file_path, 'my_data_export.json');
    }

    /**
     * Cancel a data request.
     */
    public function cancelRequest(GdprDataRequest $request): JsonResponse
    {
        if ($request->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!in_array($request->status, ['pending', 'processing'])) {
            return response()->json(['error' => 'Request cannot be cancelled'], 400);
        }

        $request->cancel();

        return response()->json([
            'message' => 'Request cancelled successfully',
            'status' => $request->status,
        ]);
    }

    /**
     * Admin: List all GDPR requests.
     */
    public function adminDashboard()
    {
        $this->authorize('manage-gdpr');

        $data = [
            'pendingRequests' => GdprDataRequest::pending()->with(['user', 'requester'])->get(),
            'overdueRequests' => GdprDataRequest::overdue()->with(['user', 'requester'])->get(),
            'recentRequests' => GdprDataRequest::with(['user', 'requester'])
                                              ->orderBy('created_at', 'desc')
                                              ->limit(10)
                                              ->get(),
            'stats' => [
                'total_requests' => GdprDataRequest::count(),
                'pending_count' => GdprDataRequest::where('status', 'pending')->count(),
                'overdue_count' => GdprDataRequest::overdue()->count(),
                'completed_count' => GdprDataRequest::where('status', 'completed')->count(),
            ],
        ];

        return view('gdpr.admin.dashboard', $data);
    }

    /**
     * Admin: Process a GDPR request.
     */
    public function processRequest(GdprDataRequest $request): JsonResponse
    {
        $this->authorize('manage-gdpr');

        if (!$request->canBeProcessed()) {
            return response()->json(['error' => 'Request cannot be processed'], 400);
        }

        $success = $this->gdprService->processDataRequest($request);

        if ($success) {
            return response()->json([
                'message' => 'Request processed successfully',
                'status' => $request->fresh()->status,
            ]);
        }

        return response()->json(['error' => 'Failed to process request'], 500);
    }

    /**
     * Admin: Verify a GDPR request.
     */
    public function verifyRequest(GdprDataRequest $request): JsonResponse
    {
        $this->authorize('manage-gdpr');

        $request->verify();

        return response()->json([
            'message' => 'Request verified successfully',
            'verified_at' => $request->verified_at,
        ]);
    }

    /**
     * Admin: Reject a GDPR request.
     */
    public function rejectRequest(Request $httpRequest, GdprDataRequest $request): JsonResponse
    {
        $this->authorize('manage-gdpr');

        $validator = Validator::make($httpRequest->all(), [
            'reason' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->reject($httpRequest->input('reason'));

        return response()->json([
            'message' => 'Request rejected successfully',
            'status' => $request->status,
        ]);
    }

    /**
     * Get user's consent status.
     */
    public function getConsentStatus(): JsonResponse
    {
        $user = Auth::user();
        $consents = GdprConsent::where('user_id', $user->id)->get();

        $consentStatus = [];
        foreach (['cookies', 'data_processing', 'marketing', 'analytics', 'third_party', 'essential'] as $type) {
            $consent = $consents->where('consent_type', $type)->first();
            $consentStatus[$type] = [
                'granted' => $consent ? $consent->isActive() : false,
                'granted_at' => $consent?->granted_at,
                'withdrawn_at' => $consent?->withdrawn_at,
                'version' => $consent?->version,
            ];
        }

        return response()->json($consentStatus);
    }

    /**
     * Export user data immediately (for testing).
     */
    public function exportUserData(Request $request): JsonResponse
    {
        $user = Auth::user();
        $dataTypes = $request->input('data_types', array_keys($this->gdprService->getAvailableDataTypes()));

        $data = $this->gdprService->exportUserData($user, $dataTypes);

        return response()->json($data);
    }
} 