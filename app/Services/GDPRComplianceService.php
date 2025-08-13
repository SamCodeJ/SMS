<?php

namespace App\Services;

use App\Models\User;
use App\Models\GdprConsent;
use App\Models\GdprDataRequest;
use App\Models\Student;
use App\Models\Grade;
use App\Models\FeePayment;
use App\Models\AuditTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class GDPRComplianceService
{
    /**
     * Data types that can be requested for export/deletion.
     */
    protected array $availableDataTypes = [
        'profile' => 'Personal Profile Information',
        'academic' => 'Academic Records and Grades',
        'financial' => 'Fee Payments and Financial Data',
        'communication' => 'Messages and Communications',
        'attendance' => 'Attendance Records',
        'audit' => 'Activity Logs and Audit Trail',
        'consent' => 'Consent and Privacy Settings',
        'files' => 'Uploaded Files and Attachments',
    ];

    /**
     * Get all user data for export (Right to Access / Data Portability).
     */
    public function exportUserData(User $user, array $dataTypes = null): array
    {
        $dataTypes = $dataTypes ?? array_keys($this->availableDataTypes);
        $exportData = [
            'user_id' => $user->id,
            'export_date' => now()->toISOString(),
            'data_types' => $dataTypes,
            'data' => [],
        ];

        foreach ($dataTypes as $type) {
            try {
                $exportData['data'][$type] = $this->exportDataType($user, $type);
            } catch (Exception $e) {
                Log::error("Failed to export data type '{$type}' for user {$user->id}", [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                ]);
                $exportData['data'][$type] = ['error' => 'Export failed for this data type'];
            }
        }

        return $exportData;
    }

    /**
     * Export specific data type for a user.
     */
    protected function exportDataType(User $user, string $type): array
    {
        return match($type) {
            'profile' => $this->exportProfileData($user),
            'academic' => $this->exportAcademicData($user),
            'financial' => $this->exportFinancialData($user),
            'communication' => $this->exportCommunicationData($user),
            'attendance' => $this->exportAttendanceData($user),
            'audit' => $this->exportAuditData($user),
            'consent' => $this->exportConsentData($user),
            'files' => $this->exportFileData($user),
            default => [],
        };
    }

    /**
     * Export user profile data.
     */
    protected function exportProfileData(User $user): array
    {
        $data = [
            'basic_info' => $user->only([
                'name', 'email', 'created_at', 'updated_at', 'is_active'
            ]),
            'role' => $user->role?->only(['name', 'slug']),
        ];

        // Add student-specific data if user is a student
        if ($user->student) {
            $data['student_info'] = $user->student->only([
                'admission_number', 'date_of_birth', 'blood_group',
                'medical_conditions', 'emergency_contact', 'admission_date',
                'roll_number', 'is_active'
            ]);
            $data['class_info'] = $user->student->schoolClass?->only(['name', 'grade_level']);
        }

        // Add teacher-specific data if user is a teacher
        if ($user->teacher) {
            $data['teacher_info'] = $user->teacher->only([
                'employee_id', 'qualification', 'specialization', 'hire_date'
            ]);
        }

        return $data;
    }

    /**
     * Export academic data.
     */
    protected function exportAcademicData(User $user): array
    {
        if (!$user->student) {
            return [];
        }

        return [
            'grades' => Grade::where('student_id', $user->student->id)
                           ->with(['subject', 'academicTerm', 'assessmentType'])
                           ->get()
                           ->map(function ($grade) {
                               return $grade->only([
                                   'score', 'max_score', 'percentage', 'letter_grade',
                                   'grade_points', 'remarks', 'is_published', 'created_at'
                               ]) + [
                                   'subject' => $grade->subject?->name,
                                   'term' => $grade->academicTerm?->name,
                                   'assessment_type' => $grade->assessmentType?->name,
                               ];
                           }),
            'grade_summaries' => $user->student->gradeSummaries()
                                              ->with(['academicTerm', 'schoolClass'])
                                              ->get()
                                              ->map(function ($summary) {
                                                  return $summary->only([
                                                      'total_subjects', 'total_score', 'average_percentage',
                                                      'overall_grade', 'gpa', 'rank', 'created_at'
                                                  ]) + [
                                                      'term' => $summary->academicTerm?->name,
                                                      'class' => $summary->schoolClass?->name,
                                                  ];
                                              }),
        ];
    }

    /**
     * Export financial data.
     */
    protected function exportFinancialData(User $user): array
    {
        if (!$user->student) {
            return [];
        }

        return [
            'fee_payments' => FeePayment::where('student_id', $user->student->id)
                                       ->with(['academicTerm', 'feeStructure'])
                                       ->get()
                                       ->map(function ($payment) {
                                           return $payment->only([
                                               'amount_due', 'amount_paid', 'balance', 'status',
                                               'due_date', 'paid_at', 'created_at'
                                           ]) + [
                                               'term' => $payment->academicTerm?->name,
                                               'fee_type' => $payment->feeStructure?->name,
                                           ];
                                       }),
        ];
    }

    /**
     * Export communication data.
     */
    protected function exportCommunicationData(User $user): array
    {
        $conversations = DB::table('conversations')
                          ->whereJsonContains('participants', $user->id)
                          ->get();

        $messages = DB::table('messages')
                     ->where('sender_id', $user->id)
                     ->orWhereIn('conversation_id', $conversations->pluck('id'))
                     ->get()
                     ->map(function ($message) use ($user) {
                         return [
                             'content' => '[ENCRYPTED_CONTENT]', // Don't export actual content for privacy
                             'sent_at' => $message->created_at,
                             'is_sender' => $message->sender_id == $user->id,
                         ];
                     });

        return [
            'conversations_count' => $conversations->count(),
            'messages_sent' => $messages->where('is_sender', true)->count(),
            'messages_received' => $messages->where('is_sender', false)->count(),
        ];
    }

    /**
     * Export attendance data.
     */
    protected function exportAttendanceData(User $user): array
    {
        if (!$user->student) {
            return [];
        }

        return [
            'attendance_records' => DB::table('attendance')
                                     ->where('student_id', $user->student->id)
                                     ->get()
                                     ->map(function ($record) {
                                         return [
                                             'date' => $record->date,
                                             'status' => $record->status,
                                             'remarks' => $record->remarks,
                                         ];
                                     }),
        ];
    }

    /**
     * Export audit trail data.
     */
    protected function exportAuditData(User $user): array
    {
        return [
            'audit_records' => AuditTrail::where('user_id', $user->id)
                                        ->orWhere('auditable_id', $user->id)
                                        ->get()
                                        ->map(function ($audit) {
                                            return $audit->only([
                                                'event_type', 'description', 'risk_level',
                                                'ip_address', 'created_at'
                                            ]);
                                        }),
        ];
    }

    /**
     * Export consent data.
     */
    protected function exportConsentData(User $user): array
    {
        return [
            'consents' => GdprConsent::where('user_id', $user->id)
                                    ->get()
                                    ->map(function ($consent) {
                                        return $consent->only([
                                            'consent_type', 'is_granted', 'granted_at',
                                            'withdrawn_at', 'version'
                                        ]);
                                    }),
        ];
    }

    /**
     * Export file data.
     */
    protected function exportFileData(User $user): array
    {
        // Get files uploaded by user or associated with their messages
        $messageAttachments = DB::table('message_attachments')
                               ->join('messages', 'message_attachments.message_id', '=', 'messages.id')
                               ->where('messages.sender_id', $user->id)
                               ->select('message_attachments.*')
                               ->get();

        return [
            'uploaded_files' => $messageAttachments->map(function ($file) {
                return [
                    'original_filename' => $file->original_filename,
                    'file_size' => $file->file_size,
                    'mime_type' => $file->mime_type,
                    'uploaded_at' => $file->created_at,
                ];
            }),
        ];
    }

    /**
     * Create a data export file.
     */
    public function createDataExportFile(User $user, array $dataTypes = null): string
    {
        $data = $this->exportUserData($user, $dataTypes);
        $filename = "user_data_export_{$user->id}_" . now()->format('Y-m-d_H-i-s') . '.json';
        $filePath = "exports/gdpr/{$filename}";

        Storage::put($filePath, json_encode($data, JSON_PRETTY_PRINT));

        return $filePath;
    }

    /**
     * Anonymize user data (Right to Erasure).
     */
    public function anonymizeUserData(User $user, array $dataTypes = null): bool
    {
        DB::beginTransaction();

        try {
            $dataTypes = $dataTypes ?? array_keys($this->availableDataTypes);

            foreach ($dataTypes as $type) {
                $this->anonymizeDataType($user, $type);
            }

            // Create audit log
            AuditService::logDataAccess(
                'user_data_anonymized',
                $user->id,
                ['anonymized_data_types' => $dataTypes]
            );

            DB::commit();
            return true;

        } catch (Exception $e) {
            DB::rollback();
            Log::error("Failed to anonymize user data for user {$user->id}", [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);
            return false;
        }
    }

    /**
     * Anonymize specific data type.
     */
    protected function anonymizeDataType(User $user, string $type): void
    {
        match($type) {
            'profile' => $this->anonymizeProfileData($user),
            'communication' => $this->anonymizeCommunicationData($user),
            'audit' => $this->anonymizeAuditData($user),
            'files' => $this->anonymizeFileData($user),
            default => null,
        };
    }

    /**
     * Anonymize profile data.
     */
    protected function anonymizeProfileData(User $user): void
    {
        $user->update([
            'name' => 'Anonymous User ' . $user->id,
            'email' => 'anonymized_' . $user->id . '@example.com',
            'is_active' => false,
        ]);

        if ($user->student) {
            $user->student->update([
                'emergency_contact' => '[ANONYMIZED]',
                'medical_conditions' => ['anonymized' => true],
                'is_active' => false,
            ]);
        }
    }

    /**
     * Anonymize communication data.
     */
    protected function anonymizeCommunicationData(User $user): void
    {
        DB::table('messages')
          ->where('sender_id', $user->id)
          ->update([
              'content' => '[ANONYMIZED]',
              'updated_at' => now(),
          ]);

        $this->anonymizeFileData($user);
    }

    /**
     * Anonymize audit data.
     */
    protected function anonymizeAuditData(User $user): void
    {
        AuditTrail::where('user_id', $user->id)
                  ->update([
                      'ip_address' => '[ANONYMIZED]',
                      'user_agent' => '[ANONYMIZED]',
                      'old_values' => ['anonymized' => true],
                      'new_values' => ['anonymized' => true],
                      'metadata' => ['anonymized' => true],
                  ]);
    }

    /**
     * Anonymize file data.
     */
    protected function anonymizeFileData(User $user): void
    {
        $messageAttachments = DB::table('message_attachments')
                               ->join('messages', 'message_attachments.message_id', '=', 'messages.id')
                               ->where('messages.sender_id', $user->id)
                               ->select('message_attachments.*')
                               ->get();

        foreach ($messageAttachments as $attachment) {
            if (Storage::exists($attachment->file_path)) {
                Storage::delete($attachment->file_path);
            }

            DB::table('message_attachments')
              ->where('id', $attachment->id)
              ->update([
                  'original_filename' => '[ANONYMIZED]',
                  'file_path' => '[DELETED]',
                  'updated_at' => now(),
              ]);
        }
    }

    /**
     * Process a GDPR data request.
     */
    public function processDataRequest(GdprDataRequest $request): bool
    {
        try {
            switch ($request->request_type) {
                case 'access':
                case 'portability':
                    $filePath = $this->createDataExportFile(
                        $request->user,
                        $request->requested_data_types
                    );
                    $request->complete('Data export completed', $filePath);
                    break;

                case 'erasure':
                    $this->anonymizeUserData($request->user, $request->requested_data_types);
                    $request->complete('User data anonymized successfully');
                    break;

                case 'rectification':
                    $request->update(['status' => 'processing']);
                    break;

                case 'restrict':
                    $request->user->update(['is_active' => false]);
                    $request->complete('User account restricted');
                    break;

                case 'object':
                    $request->update(['status' => 'processing']);
                    break;
            }

            return true;

        } catch (Exception $e) {
            $request->reject('Processing failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check consent status for a user.
     */
    public function checkUserConsent(User $user, string $consentType): bool
    {
        $consent = GdprConsent::where('user_id', $user->id)
                             ->where('consent_type', $consentType)
                             ->granted()
                             ->first();

        return $consent ? $consent->isActive() : false;
    }

    /**
     * Grant consent for a user.
     */
    public function grantConsent(User $user, string $consentType, string $consentText, string $version = '1.0'): GdprConsent
    {
        $consent = GdprConsent::updateOrCreate(
            ['user_id' => $user->id, 'consent_type' => $consentType],
            [
                'consent_text' => $consentText,
                'version' => $version,
                'is_granted' => true,
                'granted_at' => now(),
                'withdrawn_at' => null,
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
            ]
        );

        AuditService::logSecurityEvent(
            'gdpr_consent_granted',
            "GDPR consent granted for {$consentType}",
            ['user_id' => $user->id, 'consent_type' => $consentType]
        );

        return $consent;
    }

    /**
     * Get available data types for export.
     */
    public function getAvailableDataTypes(): array
    {
        return $this->availableDataTypes;
    }
} 