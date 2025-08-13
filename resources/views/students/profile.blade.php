@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid">
    <!-- Profile Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="position-relative">
                                <img src="{{ $student->user->profile_photo_path ? asset('storage/' . $student->user->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($student->user->name) . '&background=6366f1&color=fff&size=80' }}" 
                                     class="rounded-circle border border-3 border-white shadow-sm" 
                                     width="80" height="80"
                                     alt="{{ $student->user->name }}"
                                     id="profile-photo-preview">
                                <div class="position-absolute bottom-0 end-0">
                                    <button type="button" class="btn btn-sm btn-primary rounded-circle p-1" 
                                            data-bs-toggle="modal" data-bs-target="#photoModal">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <h4 class="mb-1">{{ $student->user->name }}</h4>
                            <p class="text-muted mb-2">{{ $student->admission_number }} • {{ $student->schoolClass->name ?? 'No Class Assigned' }}</p>
                            <div class="d-flex gap-3">
                                <div class="d-flex align-items-center">
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $profileCompletion }}%"></div>
                                    </div>
                                    <span class="ms-2 small text-muted">{{ $profileCompletion }}% Complete</span>
                                </div>
                                <div class="d-flex align-items-center text-muted">
                                    <i class="fas fa-graduation-cap me-1"></i>
                                    <span>{{ $academicStats['total_subjects'] }} Subjects</span>
                                </div>
                                <div class="d-flex align-items-center text-muted">
                                    <i class="fas fa-chart-line me-1"></i>
                                    <span>{{ number_format($academicStats['average_grade'], 1) }}% Average</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Navigation Tabs -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <ul class="nav nav-tabs nav-tabs-lg border-0" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="profile-tab" data-bs-toggle="tab" 
                                    data-bs-target="#profile-pane" type="button" role="tab">
                                <i class="fas fa-user me-2"></i>Profile Information
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="password-tab" data-bs-toggle="tab" 
                                    data-bs-target="#password-pane" type="button" role="tab">
                                <i class="fas fa-lock me-2"></i>Password & Security
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="settings-tab" data-bs-toggle="tab" 
                                    data-bs-target="#settings-pane" type="button" role="tab">
                                <i class="fas fa-cog me-2"></i>Settings
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="academic-tab" data-bs-toggle="tab" 
                                    data-bs-target="#academic-pane" type="button" role="tab">
                                <i class="fas fa-chart-bar me-2"></i>Academic Overview
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="profileTabsContent">
                        <!-- Profile Information Tab -->
                        <div class="tab-pane fade show active" id="profile-pane" role="tabpanel">
                            <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <!-- Personal Information -->
                                    <div class="col-md-6">
                                        <div class="card border-0 bg-light">
                                            <div class="card-header bg-transparent border-0">
                                                <h6 class="mb-0 fw-semibold">Personal Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <label for="name" class="form-label">Full Name</label>
                                                        <input type="text" 
                                                               class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" 
                                                               name="name" 
                                                               value="{{ old('name', $student->user->name) }}"
                                                               required>
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-12 mb-3">
                                                        <label for="email" class="form-label">Email Address</label>
                                                        <input type="email" 
                                                               class="form-control @error('email') is-invalid @enderror" 
                                                               id="email" 
                                                               name="email" 
                                                               value="{{ old('email', $student->user->email) }}"
                                                               required>
                                                        @error('email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                                                        <input type="date" 
                                                               class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                               id="date_of_birth" 
                                                               name="date_of_birth" 
                                                               value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
                                                        @error('date_of_birth')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label for="gender" class="form-label">Gender</label>
                                                        <select class="form-select @error('gender') is-invalid @enderror" 
                                                                id="gender" 
                                                                name="gender">
                                                            <option value="">Select Gender</option>
                                                            <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                                            <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                                            <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                                        </select>
                                                        @error('gender')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label for="phone" class="form-label">Phone Number</label>
                                                        <input type="tel" 
                                                               class="form-control @error('phone') is-invalid @enderror" 
                                                               id="phone" 
                                                               name="phone" 
                                                               value="{{ old('phone', $student->phone) }}">
                                                        @error('phone')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label for="blood_group" class="form-label">Blood Group</label>
                                                        <select class="form-select @error('blood_group') is-invalid @enderror" 
                                                                id="blood_group" 
                                                                name="blood_group">
                                                            <option value="">Select Blood Group</option>
                                                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bloodGroup)
                                                                <option value="{{ $bloodGroup }}" {{ old('blood_group', $student->blood_group) == $bloodGroup ? 'selected' : '' }}>
                                                                    {{ $bloodGroup }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('blood_group')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-12 mb-3">
                                                        <label for="address" class="form-label">Address</label>
                                                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                                                  id="address" 
                                                                  name="address" 
                                                                  rows="3"
                                                                  placeholder="Enter your full address">{{ old('address', $student->address) }}</textarea>
                                                        @error('address')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Emergency Contact & Medical Info -->
                                    <div class="col-md-6">
                                        <div class="card border-0 bg-light">
                                            <div class="card-header bg-transparent border-0">
                                                <h6 class="mb-0 fw-semibold">Emergency Contact & Medical Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <label for="emergency_contact_name" class="form-label">Emergency Contact Name</label>
                                                        <input type="text" 
                                                               class="form-control @error('emergency_contact_name') is-invalid @enderror" 
                                                               id="emergency_contact_name" 
                                                               name="emergency_contact_name" 
                                                               value="{{ old('emergency_contact_name', $student->emergency_contact_name) }}">
                                                        @error('emergency_contact_name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-12 mb-3">
                                                        <label for="emergency_contact" class="form-label">Emergency Contact Number</label>
                                                        <input type="tel" 
                                                               class="form-control @error('emergency_contact') is-invalid @enderror" 
                                                               id="emergency_contact" 
                                                               name="emergency_contact" 
                                                               value="{{ old('emergency_contact', $student->emergency_contact) }}"
                                                               required>
                                                        @error('emergency_contact')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    
                                                    <div class="col-12 mb-3">
                                                        <label for="medical_conditions" class="form-label">Medical Conditions</label>
                                                        <textarea class="form-control @error('medical_conditions') is-invalid @enderror" 
                                                                  id="medical_conditions" 
                                                                  name="medical_conditions[]" 
                                                                  rows="4"
                                                                  placeholder="List any medical conditions, allergies, or special needs">{{ old('medical_conditions.0', $student->medical_conditions ? implode(', ', $student->medical_conditions) : '') }}</textarea>
                                                        @error('medical_conditions')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Academic Information (Read Only) -->
                                        <div class="card border-0 bg-light mt-3">
                                            <div class="card-header bg-transparent border-0">
                                                <h6 class="mb-0 fw-semibold">Academic Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="text-center p-2">
                                                            <div class="fw-bold text-primary">{{ $student->admission_number }}</div>
                                                            <small class="text-muted">Admission Number</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="text-center p-2">
                                                            <div class="fw-bold text-primary">{{ $student->roll_number ?? 'N/A' }}</div>
                                                            <small class="text-muted">Roll Number</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="text-center p-2">
                                                            <div class="fw-bold text-success">{{ $student->schoolClass->name ?? 'N/A' }}</div>
                                                            <small class="text-muted">Class</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="text-center p-2">
                                                            <div class="fw-bold text-success">{{ $student->admission_date ? $student->admission_date->format('Y') : 'N/A' }}</div>
                                                            <small class="text-muted">Admission Year</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-4">
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>Update Profile
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Password & Security Tab -->
                        <div class="tab-pane fade" id="password-pane" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="card border-0 bg-light">
                                        <div class="card-header bg-transparent border-0">
                                            <h6 class="mb-0 fw-semibold">Change Password</h6>
                                            <p class="text-muted small mb-0">Ensure your account is secure by using a strong password</p>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ route('student.profile.password.update') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                
                                                <div class="mb-3">
                                                    <label for="current_password" class="form-label">Current Password</label>
                                                    <input type="password" 
                                                           class="form-control @error('current_password') is-invalid @enderror" 
                                                           id="current_password" 
                                                           name="current_password" 
                                                           required>
                                                    @error('current_password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">New Password</label>
                                                    <input type="password" 
                                                           class="form-control @error('password') is-invalid @enderror" 
                                                           id="password" 
                                                           name="password" 
                                                           required>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">Password must be at least 8 characters long</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                                    <input type="password" 
                                                           class="form-control" 
                                                           id="password_confirmation" 
                                                           name="password_confirmation" 
                                                           required>
                                                </div>
                                                
                                                <div class="text-end">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-key me-2"></i>Update Password
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Settings Tab -->
                        <div class="tab-pane fade" id="settings-pane" role="tabpanel">
                            <form action="{{ route('student.profile.settings.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card border-0 bg-light">
                                            <div class="card-header bg-transparent border-0">
                                                <h6 class="mb-0 fw-semibold">Notification Preferences</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="email_notifications" 
                                                           name="notification_preferences[email]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['notifications']['email'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="email_notifications">
                                                        Email Notifications
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="grade_notifications" 
                                                           name="notification_preferences[grades]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['notifications']['grades'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="grade_notifications">
                                                        Grade Updates
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="announcement_notifications" 
                                                           name="notification_preferences[announcements]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['notifications']['announcements'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="announcement_notifications">
                                                        School Announcements
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="fee_notifications" 
                                                           name="notification_preferences[fees]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['notifications']['fees'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="fee_notifications">
                                                        Fee Reminders
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="card border-0 bg-light">
                                            <div class="card-header bg-transparent border-0">
                                                <h6 class="mb-0 fw-semibold">Privacy Settings</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="profile_visibility" 
                                                           name="privacy_settings[profile_visible]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['privacy']['profile_visible'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="profile_visibility">
                                                        Profile Visible to Classmates
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="contact_visibility" 
                                                           name="privacy_settings[contact_visible]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['privacy']['contact_visible'] ?? false) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="contact_visibility">
                                                        Contact Info Visible
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" 
                                                           id="grade_visibility" 
                                                           name="privacy_settings[grades_visible]" 
                                                           value="1"
                                                           {{ (auth()->user()->settings['privacy']['grades_visible'] ?? false) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="grade_visibility">
                                                        Grades Visible to Parents
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-4">
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Settings
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Academic Overview Tab -->
                        <div class="tab-pane fade" id="academic-pane" role="tabpanel">
                            <div class="row">
                                <!-- Academic Statistics -->
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-header bg-transparent border-0">
                                            <h6 class="mb-0 fw-semibold">Academic Statistics</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-6 mb-3">
                                                    <div class="p-3 bg-primary bg-opacity-10 rounded">
                                                        <h4 class="text-primary mb-0">{{ $academicStats['total_subjects'] }}</h4>
                                                        <small class="text-muted">Total Subjects</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <div class="p-3 bg-success bg-opacity-10 rounded">
                                                        <h4 class="text-success mb-0">{{ number_format($academicStats['average_grade'], 1) }}%</h4>
                                                        <small class="text-muted">Average Grade</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <div class="p-3 bg-info bg-opacity-10 rounded">
                                                        <h4 class="text-info mb-0">{{ $academicStats['total_assessments'] }}</h4>
                                                        <small class="text-muted">Total Assessments</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <div class="p-3 bg-warning bg-opacity-10 rounded">
                                                        <h4 class="text-warning mb-0">{{ $academicStats['terms_completed'] }}</h4>
                                                        <small class="text-muted">Terms Completed</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Fee Status -->
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-header bg-transparent border-0">
                                            <h6 class="mb-0 fw-semibold">Current Term Fee Status</h6>
                                        </div>
                                        <div class="card-body">
                                            @if($currentTermFees)
                                                <div class="text-center">
                                                    @if($currentTermFees->status === 'paid')
                                                        <div class="text-success mb-3">
                                                            <i class="fas fa-check-circle fa-3x"></i>
                                                        </div>
                                                        <h6 class="text-success">Fees Paid</h6>
                                                        <p class="text-muted mb-0">Amount: ₦{{ number_format($currentTermFees->amount_paid, 2) }}</p>
                                                    @else
                                                        <div class="text-warning mb-3">
                                                            <i class="fas fa-exclamation-circle fa-3x"></i>
                                                        </div>
                                                        <h6 class="text-warning">Outstanding Balance</h6>
                                                        <p class="text-muted mb-0">
                                                            Balance: ₦{{ number_format($currentTermFees->balance, 2) }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="text-center text-muted">
                                                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                                                    <p class="mb-0">No fee information available</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Recent Grades -->
                            @if($recentGrades->count() > 0)
                            <div class="card border-0 bg-light mt-3">
                                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold">Recent Grades</h6>
                                    <a href="{{ route('student.grades') }}" class="btn btn-sm btn-outline-primary">
                                        View All Grades
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>Assessment</th>
                                                    <th>Score</th>
                                                    <th>Grade</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentGrades as $grade)
                                                <tr>
                                                    <td>{{ $grade->subject->name }}</td>
                                                    <td>{{ ucfirst($grade->assessment_type) }}</td>
                                                    <td>{{ $grade->formatted_score }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $grade->percentage >= 70 ? 'success' : ($grade->percentage >= 50 ? 'warning' : 'danger') }}">
                                                            {{ $grade->grade }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $grade->assessment_date ? $grade->assessment_date->format('M d') : 'N/A' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Parent Information -->
                            @if($student->parentRelationships->count() > 0)
                            <div class="card border-0 bg-light mt-3">
                                <div class="card-header bg-transparent border-0">
                                    <h6 class="mb-0 fw-semibold">Parent/Guardian Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($student->parentRelationships as $relationship)
                                        <div class="col-md-6 mb-3">
                                            <div class="p-3 border rounded bg-white">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <strong>{{ $relationship->parent->name }}</strong>
                                                    <span class="badge bg-info">{{ ucfirst($relationship->relationship) }}</span>
                                                </div>
                                                <div class="text-muted small">
                                                    <div><i class="fas fa-envelope me-1"></i> {{ $relationship->parent->email }}</div>
                                                    @if($relationship->is_primary_contact)
                                                        <div class="mt-1">
                                                            <span class="badge bg-primary">Primary Contact</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Profile Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img src="{{ $student->user->profile_photo_path ? asset('storage/' . $student->user->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($student->user->name) . '&background=6366f1&color=fff&size=150' }}" 
                             class="rounded-circle border border-3 border-white shadow-sm" 
                             width="150" height="150"
                             alt="{{ $student->user->name }}"
                             id="photo-preview">
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile_photo" class="form-label">Choose Photo</label>
                        <input type="file" 
                               class="form-control @error('profile_photo') is-invalid @enderror" 
                               id="profile_photo" 
                               name="profile_photo" 
                               accept="image/*"
                               onchange="previewImage(event)">
                        @error('profile_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Max file size: 2MB. Supported formats: JPG, PNG, GIF</div>
                    </div>
                </div>
                <div class="modal-footer">
                    @if($student->user->profile_photo_path)
                        <button type="button" class="btn btn-danger me-auto" onclick="deletePhoto()">
                            <i class="fas fa-trash"></i> Delete Photo
                        </button>
                    @endif
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Photo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').src = e.target.result;
            document.getElementById('profile-photo-preview').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

function deletePhoto() {
    if (confirm('Are you sure you want to delete your profile photo?')) {
        fetch('{{ route("student.profile.photo.delete") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endpush
@endsection 