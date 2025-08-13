@extends('layouts.admin')

@section('title', 'Student Profile - ' . $student->user->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Student Profile</h3>
                        <div class="btn-group">
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit Student
                            </a>
                            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Students
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Student Basic Information -->
                        <div class="col-md-4">
                            <div class="card border-0 bg-light">
                                <div class="card-body text-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name) }}&background=6366f1&color=fff&size=120" 
                                         class="rounded-circle mb-3" 
                                         alt="{{ $student->user->name }}">
                                    <h4 class="mb-1">{{ $student->user->name }}</h4>
                                    <p class="text-muted">{{ $student->admission_number }}</p>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h6 class="mb-0">{{ $student->age ?? 'N/A' }}</h6>
                                            <small class="text-muted">Age</small>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="mb-0">{{ $student->schoolClass ? $student->schoolClass->name : 'N/A' }}</h6>
                                            <small class="text-muted">Class</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Contact Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Email:</strong><br>
                                        <a href="mailto:{{ $student->user->email }}">{{ $student->user->email }}</a>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Emergency Contact:</strong><br>
                                        <a href="tel:{{ $student->emergency_contact }}">{{ $student->emergency_contact }}</a>
                                    </div>
                                    @if($student->blood_group)
                                    <div class="mb-2">
                                        <strong>Blood Group:</strong><br>
                                        <span class="badge bg-danger">{{ $student->blood_group }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Student Details -->
                        <div class="col-md-8">
                            <div class="row">
                                <!-- Academic Information -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Academic Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td><strong>Admission Number:</strong></td>
                                                    <td>{{ $student->admission_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Class:</strong></td>
                                                    <td>{{ $student->schoolClass ? $student->schoolClass->name : 'N/A' }}</td>
                                                </tr>
                                                @if($student->roll_number)
                                                <tr>
                                                    <td><strong>Roll Number:</strong></td>
                                                    <td>{{ $student->roll_number }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <td><strong>Date of Birth:</strong></td>
                                                    <td>{{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Admission Date:</strong></td>
                                                    <td>{{ $student->admission_date ? $student->admission_date->format('M d, Y') : 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status:</strong></td>
                                                    <td>
                                                        @if($student->is_active)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Medical Information -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Medical Information</h6>
                                        </div>
                                        <div class="card-body">
                                            @if($student->medical_conditions && count($student->medical_conditions) > 0)
                                                <strong>Medical Conditions:</strong>
                                                <ul class="mb-0">
                                                    @foreach($student->medical_conditions as $condition)
                                                        <li>{{ $condition }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-muted mb-0">No medical conditions recorded.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Parent/Guardian Information -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Parent/Guardian Information</h6>
                                </div>
                                <div class="card-body">
                                    @if($student->parentRelationships->count() > 0)
                                        <div class="row">
                                            @foreach($student->parentRelationships as $relationship)
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="mb-0">{{ $relationship->parent->name }}</h6>
                                                        <span class="badge bg-info">{{ ucfirst($relationship->relationship) }}</span>
                                                    </div>
                                                    <p class="mb-1">
                                                        <i class="fas fa-envelope me-2"></i>
                                                        <a href="mailto:{{ $relationship->parent->email }}">{{ $relationship->parent->email }}</a>
                                                    </p>
                                                    <div class="small text-muted">
                                                        @if($relationship->is_primary_contact)
                                                            <span class="badge bg-primary me-1">Primary Contact</span>
                                                        @endif
                                                        @if($relationship->can_pick_up)
                                                            <span class="badge bg-success me-1">Can Pick Up</span>
                                                        @endif
                                                        @if($relationship->financial_responsibility)
                                                            <span class="badge bg-warning me-1">Financial Responsibility</span>
                                                        @endif
                                                        @if($relationship->receives_notifications)
                                                            <span class="badge bg-info me-1">Receives Notifications</span>
                                                        @endif
                                                    </div>
                                                    @if($relationship->notes)
                                                        <p class="small text-muted mt-2 mb-0">{{ $relationship->notes }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">No parent/guardian information available.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Performance Summary -->
                    @if($academicHistory->count() > 0)
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Recent Academic Performance</h6>
                            <a href="{{ route('students.academic-history', $student) }}" class="btn btn-sm btn-outline-primary">
                                View Full History
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject</th>
                                            <th>Assessment Type</th>
                                            <th>Score</th>
                                            <th>Grade</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($academicHistory->flatten()->take(5) as $grade)
                                        <tr>
                                            <td>{{ $grade->subject->name }}</td>
                                            <td>{{ ucfirst($grade->assessment_type) }}</td>
                                            <td>{{ $grade->formatted_score }}</td>
                                            <td>
                                                <span class="badge bg-{{ $grade->percentage >= 70 ? 'success' : ($grade->percentage >= 50 ? 'warning' : 'danger') }}">
                                                    {{ $grade->grade }}
                                                </span>
                                            </td>
                                            <td>{{ $grade->assessment_date ? $grade->assessment_date->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Fee Payment Summary -->
                    @if($feePayments->count() > 0)
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Fee Payment Status</h6>
                            <a href="{{ route('students.fee-history', $student) }}" class="btn btn-sm btn-outline-primary">
                                View Full History
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Term</th>
                                            <th>Amount Due</th>
                                            <th>Amount Paid</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                            <th>Due Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($feePayments->take(3) as $payment)
                                        <tr>
                                            <td>{{ $payment->academicTerm ? $payment->academicTerm->name : 'N/A' }}</td>
                                            <td>₦{{ number_format($payment->amount_due, 2) }}</td>
                                            <td>₦{{ number_format($payment->amount_paid, 2) }}</td>
                                            <td>₦{{ number_format($payment->balance, 2) }}</td>
                                            <td>
                                                @if($payment->status === 'paid')
                                                    <span class="badge bg-success">Paid</span>
                                                @elseif($payment->status === 'overdue')
                                                    <span class="badge bg-danger">Overdue</span>
                                                @elseif($payment->status === 'partial')
                                                    <span class="badge bg-warning">Partial</span>
                                                @else
                                                    <span class="badge bg-secondary">Pending</span>
                                                @endif
                                            </td>
                                            <td>{{ $payment->due_date ? $payment->due_date->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 