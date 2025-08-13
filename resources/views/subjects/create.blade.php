@extends('layouts.admin')

@section('title', 'Add New Subject')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Add New Subject</h3>
                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Subjects
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('subjects.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Subject Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Subject Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       placeholder="e.g., Mathematics, English Literature">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Subject Code -->
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Subject Code</label>
                                <input type="text" 
                                       class="form-control @error('code') is-invalid @enderror" 
                                       id="code" 
                                       name="code" 
                                       value="{{ old('code') }}" 
                                       placeholder="e.g., MATH101, ENG201"
                                       maxlength="50">
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Optional unique identifier for the subject</div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Subject Type -->
                            <div class="col-md-4 mb-3">
                                <label for="type" class="form-label">Subject Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Credit Hours -->
                            <div class="col-md-4 mb-3">
                                <label for="credit_hours" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('credit_hours') is-invalid @enderror" 
                                       id="credit_hours" 
                                       name="credit_hours" 
                                       value="{{ old('credit_hours', 4) }}" 
                                       min="1" 
                                       max="10" 
                                       required>
                                @error('credit_hours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Number of credit hours (1-10)</div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" {{ old('status', 'active') == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if(Auth::user()->hasRole('super_admin') && $schools->count() > 0)
                            <div class="row">
                                <!-- School Selection for Super Admin -->
                                <div class="col-md-6 mb-3">
                                    <label for="school_id" class="form-label">School <span class="text-danger">*</span></label>
                                    <select class="form-select @error('school_id') is-invalid @enderror" id="school_id" name="school_id" required>
                                        <option value="">Select School</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('school_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Description -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="3" 
                                          placeholder="Brief description of the subject (optional)"
                                          maxlength="1000">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <span id="descriptionCount">0</span>/1000 characters
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Create Subject
                                    </button>
                                    <button type="submit" name="action" value="create_and_new" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Create & Add Another
                                    </button>
                                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character count for description
    const descriptionTextarea = document.getElementById('description');
    const descriptionCount = document.getElementById('descriptionCount');
    
    if (descriptionTextarea && descriptionCount) {
        function updateCount() {
            const currentLength = descriptionTextarea.value.length;
            descriptionCount.textContent = currentLength;
            
            if (currentLength > 950) {
                descriptionCount.parentElement.classList.add('text-warning');
            } else {
                descriptionCount.parentElement.classList.remove('text-warning');
            }
        }
        
        // Update count on input
        descriptionTextarea.addEventListener('input', updateCount);
        
        // Update count on page load
        updateCount();
    }
    
    // Auto-generate subject code based on name (optional)
    const nameInput = document.getElementById('name');
    const codeInput = document.getElementById('code');
    
    if (nameInput && codeInput) {
        nameInput.addEventListener('input', function() {
            if (!codeInput.value) { // Only auto-generate if code field is empty
                const name = this.value.trim();
                if (name) {
                    // Generate simple code from name
                    const words = name.split(' ');
                    let code = '';
                    
                    if (words.length === 1) {
                        code = words[0].substring(0, 4).toUpperCase();
                    } else {
                        code = words.map(word => word.substring(0, 2)).join('').toUpperCase();
                    }
                    
                    // Add 101 as default number
                    code += '101';
                    
                    codeInput.value = code;
                }
            }
        });
    }
});
</script>
@endpush
@endsection 