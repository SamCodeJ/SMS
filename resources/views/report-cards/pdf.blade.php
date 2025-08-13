<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ Report Card - {{ $reportCard->student->user->name }} - {{ config('app.name', 'School Management System') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .report-card {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .school-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .school-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .school-details {
            flex: 1;
            text-align: center;
            padding: 0 20px;
        }

        .school-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .school-address {
            font-size: 14px;
            color: #666;
            margin-bottom: 3px;
        }

        .student-photo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 2px solid #ddd;
            border-radius: 4px;
        }

        .report-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .info-section {
            flex: 1;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
        }

        .info-label {
            font-weight: bold;
            width: 120px;
            color: #2c3e50;
        }

        .info-value {
            flex: 1;
            color: #333;
        }

        .grades-section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: white;
            background: #2c3e50;
            padding: 10px;
            margin-bottom: 0;
            text-align: center;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
        }

        .grades-table th,
        .grades-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        .grades-table th {
            background: #34495e;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }

        .grades-table td {
            font-size: 11px;
        }

        .subject-name {
            text-align: left !important;
            font-weight: bold;
        }

        .teacher-comment {
            text-align: left !important;
            font-size: 10px;
            max-width: 120px;
            word-wrap: break-word;
        }

        .grade-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            color: white;
            font-weight: bold;
            font-size: 10px;
        }

        .grade-a { background: #27ae60; }
        .grade-b { background: #f39c12; }
        .grade-c { background: #e67e22; }
        .grade-d { background: #e74c3c; }
        .grade-f { background: #c0392b; }

        .status-pass { background: #27ae60; }
        .status-fail { background: #e74c3c; }

        .summary-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 15px;
        }

        .summary-box {
            flex: 1;
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .summary-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .summary-stats {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .stat-label {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }

        .comments-section {
            margin-bottom: 20px;
        }

        .comment-box {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin-bottom: 10px;
        }

        .comment-type {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .comment-text {
            margin-bottom: 5px;
            font-style: italic;
        }

        .comment-author {
            font-size: 10px;
            color: #666;
            text-align: right;
        }

        .signatures-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .signature-box {
            text-align: center;
            flex: 1;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-bottom: 5px;
            height: 40px;
        }

        .signature-label {
            font-weight: bold;
            font-size: 11px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
        }

        .overall-summary {
            background: #3498db;
            color: white;
            font-weight: bold;
        }

        .page-break {
            page-break-before: always;
        }

        @media print {
            .report-card {
                padding: 0;
                margin: 0;
                max-width: none;
            }
            
            .page-break {
                page-break-before: always;
            }
        }

        .fee-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }

        .fee-cleared { background: #27ae60; }
        .fee-outstanding { background: #e74c3c; }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72px;
            color: rgba(0,0,0,0.1);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @if(!$reportCard->fees_cleared)
        <div class="watermark">FEES OUTSTANDING</div>
    @endif

    <div class="report-card">
        <!-- Header -->
        <div class="header">
            <div class="school-info">
                <div>
                    @if($school && $school->logo_path)
                        <img src="{{ public_path('storage/' . $school->logo_path) }}" alt="{{ $school->name }}" class="school-logo">
                    @else
                        <div style="width: 80px; height: 80px; background: #f0f0f0; border: 2px dashed #ccc; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #999;">LOGO</span>
                        </div>
                    @endif
                </div>
                <div class="school-details">
                    <div class="school-name">{{ $school->name ?? 'SCHOOL NAME' }}</div>
                    <div class="school-address">{{ $school->address ?? 'School Address' }}</div>
                    <div class="school-address">{{ $school->phone ?? 'Phone' }} | {{ $school->email ?? 'Email' }}</div>
                    <div class="school-address">{{ $school->website ?? 'Website' }}</div>
                </div>
                <div>
                    @if($reportCard->student->user->profile_photo_path)
                        <img src="{{ public_path('storage/' . $reportCard->student->user->profile_photo_path) }}" 
                             alt="{{ $reportCard->student->user->name }}" class="student-photo">
                    @else
                        <div style="width: 80px; height: 80px; background: #f0f0f0; border: 2px solid #ddd; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #999; font-size: 10px;">PHOTO</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="report-title">Student Report Card</div>
        </div>

        <!-- Student Information -->
        <div class="student-info">
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label">Student Name:</span>
                    <span class="info-value">{{ $reportCard->student->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Admission No:</span>
                    <span class="info-value">{{ $reportCard->student->admission_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Class:</span>
                    <span class="info-value">{{ $reportCard->student->class_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Roll Number:</span>
                    <span class="info-value">{{ $reportCard->student->roll_number ?? 'N/A' }}</span>
                </div>
            </div>
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label">Academic Term:</span>
                    <span class="info-value">{{ $reportCard->academicTerm->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Academic Year:</span>
                    <span class="info-value">{{ $reportCard->academicTerm->academic_year }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Class Position:</span>
                    <span class="info-value">{{ $reportCard->formatted_position }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Overall Average:</span>
                    <span class="info-value">{{ number_format($reportCard->overall_average, 1) }}% ({{ $reportCard->overall_grade }})</span>
                </div>
            </div>
        </div>

        <!-- Academic Performance -->
        <div class="grades-section">
            <div class="section-title">ACADEMIC PERFORMANCE</div>
            <table class="grades-table">
                <thead>
                    <tr>
                        <th rowspan="2">SUBJECT</th>
                        <th colspan="2">CONTINUOUS ASSESSMENT</th>
                        <th colspan="2">EXAMINATION</th>
                        <th rowspan="2">TOTAL<br>(%)</th>
                        <th rowspan="2">GRADE</th>
                        <th rowspan="2">POINTS</th>
                        <th rowspan="2">STATUS</th>
                        <th rowspan="2">TEACHER'S COMMENT</th>
                    </tr>
                    <tr>
                        <th>Score</th>
                        <th>Grade</th>
                        <th>Score</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gradeSummaries as $summary)
                        <tr>
                            <td class="subject-name">{{ $summary->subject->name }}</td>
                            <td>{{ $summary->continuous_assessment_percentage ? number_format($summary->continuous_assessment_percentage, 1) : '-' }}</td>
                            <td>
                                @if($summary->continuous_assessment_grade)
                                    <span class="grade-badge grade-{{ strtolower(substr($summary->continuous_assessment_grade, 0, 1)) }}">
                                        {{ $summary->continuous_assessment_grade }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $summary->exam_percentage ? number_format($summary->exam_percentage, 1) : '-' }}</td>
                            <td>
                                @if($summary->exam_grade)
                                    <span class="grade-badge grade-{{ strtolower(substr($summary->exam_grade, 0, 1)) }}">
                                        {{ $summary->exam_grade }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td><strong>{{ number_format($summary->final_percentage, 1) }}</strong></td>
                            <td>
                                <span class="grade-badge grade-{{ strtolower(substr($summary->final_grade, 0, 1)) }}">
                                    {{ $summary->final_grade }}
                                </span>
                            </td>
                            <td>{{ number_format($summary->grade_points, 1) }}</td>
                            <td>
                                <span class="grade-badge {{ $summary->status === 'pass' ? 'status-pass' : 'status-fail' }}">
                                    {{ strtoupper($summary->status) }}
                                </span>
                            </td>
                            <td class="teacher-comment">
                                @if(isset($teacherComments['subject']) && $teacherComments['subject']->where('subject_id', $summary->subject_id)->first())
                                    {{ $teacherComments['subject']->where('subject_id', $summary->subject_id)->first()->comment }}
                                @else
                                    Good work
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 20px; color: #666;">
                                No academic data available for this term.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($gradeSummaries->count() > 0)
                    <tfoot>
                        <tr class="overall-summary">
                            <td><strong>OVERALL PERFORMANCE</strong></td>
                            <td colspan="4"><strong>Class Average: {{ number_format($reportCard->class_average, 1) }}%</strong></td>
                            <td><strong>{{ number_format($reportCard->overall_average, 1) }}%</strong></td>
                            <td><strong>{{ $reportCard->overall_grade }}</strong></td>
                            <td><strong>{{ number_format($reportCard->overall_gpa, 2) }}</strong></td>
                            <td><strong>{{ $reportCard->formatted_position }}</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Summary Sections -->
        <div class="summary-section">
            <!-- Attendance -->
            <div class="summary-box">
                <div class="summary-title">ATTENDANCE RECORD</div>
                <div class="summary-stats">
                    <div class="stat-item">
                        <div class="stat-value" style="color: #27ae60;">{{ $reportCard->days_present ?? 0 }}</div>
                        <div class="stat-label">Days Present</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" style="color: #e74c3c;">{{ $reportCard->days_absent ?? 0 }}</div>
                        <div class="stat-label">Days Absent</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" style="color: #3498db;">{{ number_format($reportCard->attendance_percentage ?? 0, 1) }}%</div>
                        <div class="stat-label">Attendance</div>
                    </div>
                </div>
                <div style="margin-top: 10px; font-size: 10px; color: #666;">
                    Out of {{ $reportCard->total_school_days ?? 0 }} school days
                </div>
            </div>

            <!-- Conduct & Effort -->
            <div class="summary-box">
                <div class="summary-title">CONDUCT & EFFORT</div>
                <div class="summary-stats">
                    <div class="stat-item">
                        <div class="stat-value" style="color: #f39c12;">{{ $reportCard->overall_conduct ? number_format($reportCard->overall_conduct, 1) : 'N/A' }}</div>
                        <div class="stat-label">Conduct<br>(out of 5.0)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" style="color: #9b59b6;">{{ $reportCard->overall_effort ? number_format($reportCard->overall_effort, 1) : 'N/A' }}</div>
                        <div class="stat-label">Effort<br>(out of 5.0)</div>
                    </div>
                </div>
            </div>

            <!-- Fee Status -->
            <div class="summary-box">
                <div class="summary-title">FEE STATUS</div>
                <div style="text-align: center; margin-top: 15px;">
                    @if($reportCard->fees_cleared)
                        <div class="fee-status fee-cleared">FEES CLEARED</div>
                        <div style="margin-top: 10px; font-size: 10px; color: #27ae60;">
                            All fees have been paid
                        </div>
                    @else
                        <div class="fee-status fee-outstanding">FEES OUTSTANDING</div>
                        <div style="margin-top: 10px; font-size: 10px; color: #e74c3c;">
                            Balance: ${{ number_format($reportCard->outstanding_fees, 2) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Teacher Comments -->
        @if(isset($teacherComments) && $teacherComments->count() > 0)
            <div class="comments-section">
                <div class="section-title">TEACHER COMMENTS</div>
                
                @if(isset($teacherComments['class_teacher']) && $teacherComments['class_teacher']->count() > 0)
                    @foreach($teacherComments['class_teacher'] as $comment)
                        <div class="comment-box">
                            <div class="comment-type">Class Teacher's Comment</div>
                            <div class="comment-text">{{ $comment->comment }}</div>
                            @if($comment->recommendation)
                                <div style="margin-top: 5px;"><strong>Recommendation:</strong> {{ $comment->recommendation }}</div>
                            @endif
                            <div class="comment-author">- {{ $comment->teacher->user->name }}</div>
                        </div>
                    @endforeach
                @endif

                @if(isset($teacherComments['head_teacher']) && $teacherComments['head_teacher']->count() > 0)
                    @foreach($teacherComments['head_teacher'] as $comment)
                        <div class="comment-box" style="border-left-color: #27ae60;">
                            <div class="comment-type">Head Teacher's Comment</div>
                            <div class="comment-text">{{ $comment->comment }}</div>
                            @if($comment->recommendation)
                                <div style="margin-top: 5px;"><strong>Recommendation:</strong> {{ $comment->recommendation }}</div>
                            @endif
                            <div class="comment-author">- {{ $comment->teacher->user->name }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        @endif

        <!-- Additional Information -->
        @if($reportCard->achievements || $reportCard->areas_for_improvement || $reportCard->next_term_begins)
            <div class="comments-section">
                <div class="section-title">ADDITIONAL INFORMATION</div>
                
                @if($reportCard->achievements)
                    <div class="comment-box" style="border-left-color: #f39c12;">
                        <div class="comment-type">Achievements & Awards</div>
                        <div class="comment-text">{{ $reportCard->achievements }}</div>
                    </div>
                @endif

                @if($reportCard->areas_for_improvement)
                    <div class="comment-box" style="border-left-color: #e67e22;">
                        <div class="comment-type">Areas for Improvement</div>
                        <div class="comment-text">{{ $reportCard->areas_for_improvement }}</div>
                    </div>
                @endif

                @if($reportCard->next_term_begins)
                    <div class="comment-box" style="border-left-color: #9b59b6;">
                        <div class="comment-type">Next Term Information</div>
                        <div class="comment-text">
                            <strong>Next Term Begins:</strong> {{ $reportCard->next_term_begins->format('F j, Y') }}
                            @if($reportCard->next_term_subjects)
                                <br><strong>Subjects:</strong> {{ $reportCard->next_term_subjects }}
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Signatures -->
        <div class="signatures-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">CLASS TEACHER</div>
                <div style="font-size: 10px; color: #666;">Signature & Date</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">HEAD TEACHER</div>
                <div style="font-size: 10px; color: #666;">Signature & Date</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">PARENT/GUARDIAN</div>
                <div style="font-size: 10px; color: #666;">Signature & Date</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Generated on {{ $reportCard->created_at->format('F j, Y \a\t g:i A') }} by {{ $reportCard->generatedBy->name }}
            @if($reportCard->template_version)
                | Template Version: {{ $reportCard->template_version }}
            @endif
            <br>
            This report card is computer generated and does not require a signature.
        </div>
    </div>
</body>
</html> 