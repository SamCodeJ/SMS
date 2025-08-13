@extends('layouts.teacher')

@section('title', 'Bulk Add Grades')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-list text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Bulk Add Grades</h1>
                        <p class="text-gray-600">Enter grades for multiple students at once</p>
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Selection Form -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-cog text-orange-500 mr-3"></i>
                    Assessment Settings
                </h2>
            </div>
            
            <form method="GET" action="{{ route('teacher.grades.bulk-create') }}" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Subject Selection -->
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <select name="subject_id" id="subject_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ $selectedSubject == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Class Selection -->
                    <div>
                        <label for="class_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Class <span class="text-red-500">*</span>
                        </label>
                        <select name="class_id" id="class_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Academic Term -->
                    <div>
                        <label for="academic_term_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Academic Term <span class="text-red-500">*</span>
                        </label>
                        <select name="academic_term_id" id="academic_term_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            <option value="">Select Term</option>
                            @foreach($academicTerms as $term)
                                <option value="{{ $term->id }}" {{ $selectedTerm == $term->id ? 'selected' : '' }}>
                                    {{ $term->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Assessment Type -->
                    <div>
                        <label for="assessment_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Assessment Type <span class="text-red-500">*</span>
                        </label>
                        <select name="assessment_type" id="assessment_type" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            <option value="">Select Type</option>
                            @foreach($assessmentTypes as $type)
                                <option value="{{ $type->code }}" {{ $selectedAssessmentType == $type->code ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end">
                    <button type="submit" 
                            class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-search mr-2"></i>
                        Load Students
                    </button>
                </div>
            </form>
        </div>

        <!-- Grade Entry Form -->
        @if($students->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-users text-orange-500 mr-3"></i>
                    Enter Grades for {{ $students->count() }} Students
                </h2>
                <p class="text-gray-600 mt-2">
                    Subject: <strong>{{ $subjects->find($selectedSubject)->name ?? 'N/A' }}</strong> | 
                    Class: <strong>{{ $classes->find($selectedClass)->name ?? 'N/A' }}</strong> | 
                    Assessment: <strong>{{ $assessmentTypes->where('code', $selectedAssessmentType)->first()->name ?? 'N/A' }}</strong>
                </p>
            </div>
            
            <form method="POST" action="{{ route('teacher.grades.bulk-store') }}" id="bulkGradeForm">
                @csrf
                
                <!-- Hidden fields for assessment details -->
                <input type="hidden" name="subject_id" value="{{ $selectedSubject }}">
                <input type="hidden" name="academic_term_id" value="{{ $selectedTerm }}">
                <input type="hidden" name="assessment_type" value="{{ $selectedAssessmentType }}">
                
                <div class="p-6">
                    <!-- Assessment Details -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label for="assessment_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Assessment Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="assessment_date" id="assessment_date" 
                                   value="{{ old('assessment_date', date('Y-m-d')) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                        </div>

                        <div>
                            <label for="max_score" class="block text-sm font-medium text-gray-700 mb-2">
                                Maximum Score <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="max_score" id="max_score" step="0.01" min="1" 
                                   value="{{ old('max_score', '100') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                   placeholder="e.g., 100">
                        </div>

                        <div>
                            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">
                                Weight (Optional)
                            </label>
                            <input type="number" name="weight" id="weight" step="0.01" min="0" max="5" 
                                   value="{{ old('weight', '1.0') }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                   placeholder="Assessment weight">
                        </div>
                    </div>

                    <!-- Fee Clearance Requirement -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="requires_fee_clearance" value="1" 
                                   {{ old('requires_fee_clearance', true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-orange-600 shadow-sm focus:border-orange-300 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Require fee clearance before publishing</span>
                        </label>
                    </div>

                    <!-- Students Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Student
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Roll Number
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Score
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Remarks
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($students as $student)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-white text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $student->user->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $student->admission_number }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $student->roll_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" 
                                               name="grades[{{ $student->id }}][score]" 
                                               step="0.01" min="0" 
                                               class="w-24 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                               placeholder="Score"
                                               value="{{ $student->existing_grade->score ?? '' }}">
                                        <input type="hidden" name="grades[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" 
                                               name="grades[{{ $student->id }}][remarks]" 
                                               class="w-48 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                               placeholder="Optional remarks"
                                               value="{{ $student->existing_grade->remarks ?? '' }}">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(isset($student->existing_grade))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-edit mr-1"></i>
                                                Update
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-plus mr-1"></i>
                                                New
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex items-center justify-end space-x-4">
                        <a href="{{ route('teacher.grades.index') }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Save All Grades
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @elseif($selectedSubject && $selectedClass)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No students found</h3>
                <p class="text-gray-500">No students are enrolled in the selected class for this subject.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate percentages when max score changes
    const maxScoreInput = document.getElementById('max_score');
    const scoreInputs = document.querySelectorAll('input[name*="[score]"]');
    
    function updatePercentages() {
        const maxScore = parseFloat(maxScoreInput.value) || 0;
        
        scoreInputs.forEach(input => {
            const score = parseFloat(input.value) || 0;
            if (maxScore > 0 && score > 0) {
                const percentage = (score / maxScore) * 100;
                // You could display this in a tooltip or separate column
                console.log('Student score:', score, 'Percentage:', percentage.toFixed(2) + '%');
            }
        });
    }
    
    maxScoreInput.addEventListener('input', updatePercentages);
    scoreInputs.forEach(input => {
        input.addEventListener('input', updatePercentages);
    });
    
    // Form validation
    const form = document.getElementById('bulkGradeForm');
    form.addEventListener('submit', function(e) {
        const scoreInputs = document.querySelectorAll('input[name*="[score]"]');
        let hasScores = false;
        
        scoreInputs.forEach(input => {
            if (input.value.trim() !== '') {
                hasScores = true;
            }
        });
        
        if (!hasScores) {
            e.preventDefault();
            alert('Please enter at least one score before submitting.');
        }
    });
});
</script>
@endsection 