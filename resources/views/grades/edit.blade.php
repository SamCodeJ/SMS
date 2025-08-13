@extends('layouts.teacher')

@section('title', 'Edit Grade')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Grade</h1>
                        <p class="text-gray-600">Update student grade information</p>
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
                    <i class="fas fa-star text-yellow-500 mr-3"></i>
                    Edit Grade Information
                </h2>
                <p class="text-gray-600 mt-2">
                    Student: <strong>{{ $grade->student->user->name }}</strong> | 
                    Subject: <strong>{{ $grade->subject->name }}</strong> | 
                    Assessment: <strong>{{ $grade->assessment_type }}</strong>
                </p>
            </div>
            
            <form method="POST" action="{{ route('teacher.grades.update', $grade) }}" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Score -->
                    <div>
                        <label for="score" class="block text-sm font-medium text-gray-700 mb-2">
                            Score <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="score" id="score" step="0.01" min="0" 
                               value="{{ old('score', $grade->score) }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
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
                               value="{{ old('max_score', $grade->max_score) }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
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
                               value="{{ old('assessment_date', $grade->assessment_date->format('Y-m-d')) }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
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
                               value="{{ old('weight', $grade->weight) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
                               placeholder="Assessment weight (0-5)">
                        <p class="text-sm text-gray-500 mt-1">Current weight: {{ $grade->weight }}</p>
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
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
                              placeholder="Enter any additional remarks about this grade">{{ old('remarks', $grade->remarks) }}</textarea>
                    @error('remarks')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Assessment Criteria -->
                @if($grade->assessment_criteria)
                <div class="mt-6">
                    <label for="assessment_criteria" class="block text-sm font-medium text-gray-700 mb-2">
                        Assessment Criteria (JSON)
                    </label>
                    <textarea name="assessment_criteria" id="assessment_criteria" rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors font-mono text-sm"
                              placeholder='{"criteria1": "score1", "criteria2": "score2"}'>{{ old('assessment_criteria', is_array($grade->assessment_criteria) ? json_encode($grade->assessment_criteria, JSON_PRETTY_PRINT) : $grade->assessment_criteria) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Enter as JSON format for detailed criteria breakdown</p>
                    @error('assessment_criteria')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                <!-- Fee Clearance Requirement -->
                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="requires_fee_clearance" value="1" 
                               {{ old('requires_fee_clearance', $grade->requires_fee_clearance) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-yellow-600 shadow-sm focus:border-yellow-300 focus:ring focus:ring-yellow-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">Require fee clearance before publishing</span>
                    </label>
                </div>

                <!-- Current Grade Information -->
                <div class="mt-6 bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Current Grade Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Current Score</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $grade->score }}/{{ $grade->max_score }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Current Percentage</p>
                            <p class="text-lg font-semibold text-gray-900">{{ number_format($grade->percentage, 1) }}%</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $grade->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $grade->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ route('teacher.grades.show', $grade) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update Grade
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
            console.log('New Percentage:', percentage.toFixed(2) + '%');
        }
    }
    
    scoreInput.addEventListener('input', updatePercentage);
    maxScoreInput.addEventListener('input', updatePercentage);
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const score = parseFloat(scoreInput.value) || 0;
        const maxScore = parseFloat(maxScoreInput.value) || 0;
        
        if (score > maxScore) {
            e.preventDefault();
            alert('Score cannot be greater than maximum score.');
            return false;
        }
    });
});
</script>
@endsection 