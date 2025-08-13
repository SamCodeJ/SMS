@extends('layouts.teacher')

@section('title', 'Add New Grade')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-plus text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Add New Grade</h1>
                        <p class="text-gray-600">Enter student grade information</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('teacher.grades.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Grades
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-star text-green-500 mr-3"></i>
                    Grade Information
                </h2>
            </div>
            
            <form method="POST" action="{{ route('teacher.grades.store') }}" class="p-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Student Selection -->
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Student <span class="text-red-500">*</span>
                        </label>
                        <select name="student_id" id="student_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->name }} ({{ $student->admission_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject Selection -->
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <select name="subject_id" id="subject_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id', $selectedSubject) == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Academic Term -->
                    <div>
                        <label for="academic_term_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Academic Term <span class="text-red-500">*</span>
                        </label>
                        <select name="academic_term_id" id="academic_term_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                            <option value="">Select Term</option>
                            @foreach($academicTerms as $term)
                                <option value="{{ $term->id }}" {{ old('academic_term_id', $selectedTerm) == $term->id ? 'selected' : '' }}>
                                    {{ $term->name }} ({{ $term->start_date->format('M Y') }} - {{ $term->end_date->format('M Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('academic_term_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Assessment Type -->
                    <div>
                        <label for="assessment_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Assessment Type <span class="text-red-500">*</span>
                        </label>
                        <select name="assessment_type" id="assessment_type" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                            <option value="">Select Assessment Type</option>
                            @foreach($assessmentTypes as $type)
                                <option value="{{ $type->code }}" {{ old('assessment_type') == $type->code ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('assessment_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Score -->
                    <div>
                        <label for="score" class="block text-sm font-medium text-gray-700 mb-2">
                            Score <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="score" id="score" step="0.01" min="0" 
                               value="{{ old('score') }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                               placeholder="Enter score">
                        @error('score')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Score -->
                    <div>
                        <label for="max_score" class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Score <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="max_score" id="max_score" step="0.01" min="1" 
                               value="{{ old('max_score') }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                               placeholder="Enter maximum score">
                        @error('max_score')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Assessment Date -->
                    <div>
                        <label for="assessment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Assessment Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="assessment_date" id="assessment_date" 
                               value="{{ old('assessment_date', date('Y-m-d')) }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                        @error('assessment_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Weight -->
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">
                            Weight (Optional)
                        </label>
                        <input type="number" name="weight" id="weight" step="0.01" min="0" max="5" 
                               value="{{ old('weight', '1.0') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                               placeholder="Assessment weight (0-5)">
                        <p class="text-sm text-gray-500 mt-1">Default weight is 1.0</p>
                        @error('weight')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Remarks -->
                <div class="mt-6">
                    <label for="remarks" class="block text-sm font-medium text-gray-700 mb-2">
                        Remarks (Optional)
                    </label>
                    <textarea name="remarks" id="remarks" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                              placeholder="Enter any additional remarks about this grade">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fee Clearance Requirement -->
                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="requires_fee_clearance" value="1" 
                               {{ old('requires_fee_clearance', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">Require fee clearance before publishing</span>
                    </label>
                </div>

                <!-- Submit Buttons -->
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ route('teacher.grades.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Save Grade
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate percentage when score or max score changes
    const scoreInput = document.getElementById('score');
    const maxScoreInput = document.getElementById('max_score');
    
    function updatePercentage() {
        const score = parseFloat(scoreInput.value) || 0;
        const maxScore = parseFloat(maxScoreInput.value) || 0;
        
        if (maxScore > 0) {
            const percentage = (score / maxScore) * 100;
            // You could display this in a separate field if needed
            console.log('Percentage:', percentage.toFixed(2) + '%');
        }
    }
    
    scoreInput.addEventListener('input', updatePercentage);
    maxScoreInput.addEventListener('input', updatePercentage);
    
    // Auto-populate students when subject and class are selected
    const subjectSelect = document.getElementById('subject_id');
    const studentSelect = document.getElementById('student_id');
    
    subjectSelect.addEventListener('change', function() {
        const subjectId = this.value;
        if (subjectId) {
            // You could add AJAX here to load students for this subject
            // For now, we'll rely on the pre-loaded students
        }
    });
});
</script>
@endsection 