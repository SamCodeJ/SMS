@extends('layouts.teacher')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Students - {{ $subject->name }}</h2>
                    <p class="text-muted mb-0">{{ $students->count() }} students enrolled</p>
                </div>
                <div>
                    <a href="{{ route('teacher.subjects') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to Subjects
                    </a>
                    <a href="{{ route('teacher.grades.index', ['subject_id' => $subject->id]) }}" class="btn btn-primary">
                        <i class="fas fa-star me-2"></i>Manage Grades
                    </a>
                </div>
            </div>

            @if($students->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No Students Enrolled</h4>
                        <p class="text-muted">There are no students currently enrolled in this subject.</p>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="mb-0">Student List</h5>
                            </div>
                            <div class="col-auto">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="studentSearch" placeholder="Search students...">
                                    <button class="btn btn-outline-secondary" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Class</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        <tr>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    {{ $student->student_id ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <div class="avatar-title bg-primary rounded-circle">
                                                            {{ substr($student->user->name ?? 'N/A', 0, 1) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $student->user->name ?? 'N/A' }}</h6>
                                                        <small class="text-muted">{{ $student->user->email ?? 'N/A' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $student->class->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>{{ $student->user->email ?? 'N/A' }}</td>
                                            <td>{{ $student->user->phone_number ?? 'N/A' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('teacher.grades.index', ['student_id' => $student->id, 'subject_id' => $subject->id]) }}" 
                                                       class="btn btn-outline-primary btn-sm" title="View Grades">
                                                        <i class="fas fa-star"></i>
                                                    </a>
                                                    <a href="{{ route('teacher.students.show', $student) }}" 
                                                       class="btn btn-outline-info btn-sm" title="View Profile">
                                                        <i class="fas fa-user"></i>
                                                    </a>
                                                </div>
                                            </td>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('studentSearch');
    const tableRows = document.querySelectorAll('tbody tr');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endpush
@endsection 