@extends('layouts.admin')

@section('title', 'Bulk Import Students')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Bulk Import Students</h3>
                    <div class="card-actions">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Students
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Instructions -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle"></i> Import Instructions
                        </h6>
                        <ul class="mb-0">
                            <li>Download the CSV template using the button below</li>
                            <li>Fill in the student information in the template</li>
                            <li>Upload the completed CSV file</li>
                            <li>Required fields: name, email, admission_number</li>
                            <li>Passwords will be auto-generated if not provided (default: password123)</li>
                        </ul>
                    </div>

                    <!-- Download Template -->
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <h5>Step 1: Download Template</h5>
                            <p class="text-muted">Download the CSV template to get started</p>
                            <a href="{{ route('students.import.template') }}" class="btn btn-primary">
                                <i class="fas fa-download"></i> Download CSV Template
                            </a>
                        </div>
                    </div>

                    <!-- Upload Form -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Step 2: Upload CSV File</h5>
                        </div>
                        <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="csv_file" class="form-label">
                                                Select CSV File <span class="text-danger">*</span>
                                            </label>
                                            <input type="file" 
                                                   class="form-control @error('csv_file') is-invalid @enderror" 
                                                   id="csv_file" 
                                                   name="csv_file" 
                                                   accept=".csv,.txt" 
                                                   required>
                                            @error('csv_file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Accepted formats: CSV (.csv), Text (.txt). Maximum file size: 2MB
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="default_class_id" class="form-label">Default Class</label>
                                            <select class="form-select @error('default_class_id') is-invalid @enderror" 
                                                    id="default_class_id" 
                                                    name="default_class_id">
                                                <option value="">Select Default Class</option>
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->id }}" {{ old('default_class_id') == $class->id ? 'selected' : '' }}>
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('default_class_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Used when class_id is empty in CSV
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- File Preview Area -->
                                <div id="filePreview" class="d-none">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h6 class="mb-0">File Preview</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="previewContent"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success" id="importBtn" disabled>
                                        <i class="fas fa-upload"></i> Import Students
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- CSV Format Reference -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0">CSV Format Reference</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Column</th>
                                            <th>Required</th>
                                            <th>Description</th>
                                            <th>Example</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>name</code></td>
                                            <td><span class="badge bg-danger">Yes</span></td>
                                            <td>Student's full name</td>
                                            <td>John Doe</td>
                                        </tr>
                                        <tr>
                                            <td><code>email</code></td>
                                            <td><span class="badge bg-danger">Yes</span></td>
                                            <td>Student's email address</td>
                                            <td>john.doe@example.com</td>
                                        </tr>
                                        <tr>
                                            <td><code>password</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Login password</td>
                                            <td>password123</td>
                                        </tr>
                                        <tr>
                                            <td><code>admission_number</code></td>
                                            <td><span class="badge bg-danger">Yes</span></td>
                                            <td>Unique admission number</td>
                                            <td>STU001</td>
                                        </tr>
                                        <tr>
                                            <td><code>class_id</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Class ID (or use default)</td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td><code>date_of_birth</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Date in YYYY-MM-DD format</td>
                                            <td>2010-05-15</td>
                                        </tr>
                                        <tr>
                                            <td><code>blood_group</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Blood group</td>
                                            <td>O+</td>
                                        </tr>
                                        <tr>
                                            <td><code>emergency_contact</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Emergency phone number</td>
                                            <td>+1234567890</td>
                                        </tr>
                                        <tr>
                                            <td><code>parent_name</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Parent/Guardian name</td>
                                            <td>Jane Doe</td>
                                        </tr>
                                        <tr>
                                            <td><code>parent_email</code></td>
                                            <td><span class="badge bg-secondary">No</span></td>
                                            <td>Parent/Guardian email</td>
                                            <td>jane.doe@example.com</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('csv_file');
        const importBtn = document.getElementById('importBtn');
        const filePreview = document.getElementById('filePreview');
        const previewContent = document.getElementById('previewContent');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Enable import button
                importBtn.disabled = false;
                
                // Show file info
                const fileSize = (file.size / 1024).toFixed(2);
                const fileInfo = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>File:</strong> ${file.name}<br>
                            <strong>Size:</strong> ${fileSize} KB<br>
                            <strong>Type:</strong> ${file.type || 'text/csv'}
                        </div>
                        <div class="text-success">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                `;
                previewContent.innerHTML = fileInfo;
                filePreview.classList.remove('d-none');

                // Optional: Read and preview first few lines
                if (file.type === 'text/csv' || file.name.endsWith('.csv')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const lines = e.target.result.split('\n').slice(0, 4); // First 4 lines
                        if (lines.length > 1) {
                            let previewTable = '<div class="mt-3"><strong>Preview (first 3 rows):</strong><div class="table-responsive"><table class="table table-sm table-bordered">';
                            
                            lines.forEach((line, index) => {
                                if (line.trim()) {
                                    const cells = line.split(',');
                                    previewTable += '<tr>';
                                    cells.forEach(cell => {
                                        const tag = index === 0 ? 'th' : 'td';
                                        previewTable += `<${tag} class="${index === 0 ? 'table-light' : ''}">${cell.trim()}</${tag}>`;
                                    });
                                    previewTable += '</tr>';
                                }
                            });
                            
                            previewTable += '</table></div></div>';
                            previewContent.innerHTML += previewTable;
                        }
                    };
                    reader.readAsText(file);
                }
            } else {
                importBtn.disabled = true;
                filePreview.classList.add('d-none');
            }
        });
    });
</script>
@endpush 