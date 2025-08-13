@extends('layouts.admin')

@section('title', 'Teacher Workload Analysis')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Teacher Workload Analysis</h1>
                    <p class="mt-2 text-sm text-gray-600">Analyze and optimize teacher workload distribution across the system</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.teachers.dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Teacher Dashboard
                    </a>
                    <a href="{{ route('admin.teachers.assignments') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Manage Assignments
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg border border-green-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Optimal Workload</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $workloadData->where('workload_score', '>=', 5)->where('workload_score', '<=', 15)->count() }}</p>
                        <p class="text-sm text-green-600">Teachers with balanced workload</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-red-50 to-pink-50 p-6 rounded-lg border border-red-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.866-.833-2.634 0L3.178 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Overloaded</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $overloadedTeachers->count() }}</p>
                        <p class="text-sm text-red-600">Need workload reduction</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-6 rounded-lg border border-yellow-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Underutilized</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $underutilizedTeachers->count() }}</p>
                        <p class="text-sm text-yellow-600">Can take more assignments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workload Distribution Chart -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Workload Distribution</h3>
                <p class="mt-1 text-sm text-gray-600">Visual representation of teacher workload across the system</p>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($workloadData->take(20) as $data)
                    @php
                        $teacher = $data['teacher'];
                        $workloadScore = $data['workload_score'];
                        $percentage = min(($workloadScore / 20) * 100, 100);
                        $colorClass = $workloadScore > 15 ? 'bg-red-500' : ($workloadScore > 10 ? 'bg-yellow-500' : 'bg-green-500');
                        $textColorClass = $workloadScore > 15 ? 'text-red-700' : ($workloadScore > 10 ? 'text-yellow-700' : 'text-green-700');
                    @endphp
                    <div class="flex items-center">
                        <div class="w-48 flex-shrink-0">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                    <span class="text-xs font-medium text-gray-700">{{ substr($teacher->user->name, 0, 2) }}</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $teacher->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $teacher->subject_specialty }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 mx-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="{{ $colorClass }} h-3 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        <div class="w-32 text-right">
                            <span class="text-sm font-medium {{ $textColorClass }}">{{ number_format($workloadScore, 1) }}</span>
                            <div class="text-xs text-gray-500">
                                {{ $data['total_assignments'] }} assignments, {{ $data['total_students'] }} students
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Overloaded Teachers Alert -->
        @if($overloadedTeachers->isNotEmpty())
        <div class="bg-red-50 border border-red-200 rounded-lg mb-8">
            <div class="px-6 py-4 border-b border-red-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.866-.833-2.634 0L3.178 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-red-800">Overloaded Teachers (Action Required)</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($overloadedTeachers as $data)
                    @php $teacher = $data['teacher']; @endphp
                    <div class="bg-white border border-red-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-red-700">{{ substr($teacher->user->name, 0, 2) }}</span>
                                </div>
                                <div class="ml-3">
                                    <p class="font-medium text-gray-900">{{ $teacher->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $teacher->subject_specialty }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-red-600">{{ number_format($data['workload_score'], 1) }}</p>
                                <p class="text-xs text-gray-500">Workload Score</p>
                            </div>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $data['total_assignments'] }}</p>
                                <p class="text-xs text-gray-500">Assignments</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $data['total_students'] }}</p>
                                <p class="text-xs text-gray-500">Students</p>
                            </div>
                            <div>
                                <button onclick="redistributeWorkload({{ $teacher->id }})" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-xs">
                                    Redistribute
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Underutilized Teachers -->
        @if($underutilizedTeachers->isNotEmpty())
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg mb-8">
            <div class="px-6 py-4 border-b border-yellow-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-yellow-800">Underutilized Teachers (Available for More Assignments)</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($underutilizedTeachers as $data)
                    @php $teacher = $data['teacher']; @endphp
                    <div class="bg-white border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-yellow-700">{{ substr($teacher->user->name, 0, 2) }}</span>
                                </div>
                                <div class="ml-3">
                                    <p class="font-medium text-gray-900">{{ $teacher->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $teacher->subject_specialty }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $data['total_assignments'] }}</p>
                                <p class="text-xs text-gray-500">Assignments</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $data['total_students'] }}</p>
                                <p class="text-xs text-gray-500">Students</p>
                            </div>
                            <div>
                                <button onclick="assignMore({{ $teacher->id }})" 
                                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-2 py-1 rounded text-xs">
                                    Assign More
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Detailed Workload Table -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Detailed Workload Analysis</h3>
                    <div class="flex space-x-2">
                        <button onclick="exportWorkloadData()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            Export Data
                        </button>
                        <button onclick="optimizeWorkload()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            Auto-Optimize
                        </button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjects</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Students</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workload Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($workloadData as $data)
                        @php 
                            $teacher = $data['teacher'];
                            $workloadScore = $data['workload_score'];
                            $status = $workloadScore > 15 ? 'overloaded' : ($workloadScore < 5 ? 'underutilized' : 'optimal');
                            $statusColor = $status == 'overloaded' ? 'red' : ($status == 'underutilized' ? 'yellow' : 'green');
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-medium text-gray-700">{{ substr($teacher->user->name, 0, 2) }}</span>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $teacher->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $teacher->subject_specialty }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $teacher->employment_status == 'full_time' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ collect($teacher->classSubjects)->pluck('class_id')->unique()->count() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $data['total_assignments'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $data['total_students'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="flex items-center">
                                    <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                        <div class="h-2 bg-{{ $statusColor }}-500 rounded-full" 
                                             style="width: {{ min(($workloadScore / 20) * 100, 100) }}%"></div>
                                    </div>
                                    <span class="font-medium">{{ number_format($workloadScore, 1) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.teachers.show', $teacher) }}" 
                                       class="text-indigo-600 hover:text-indigo-900">View</a>
                                    <button onclick="adjustTeacherWorkload({{ $teacher->id }})" 
                                            class="text-yellow-600 hover:text-yellow-900">Adjust</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function redistributeWorkload(teacherId) {
    if (confirm('This will redistribute some assignments from this teacher to others. Continue?')) {
        // Add logic to redistribute workload
        console.log('Redistributing workload for teacher:', teacherId);
        // You can make an AJAX call here to handle the redistribution
    }
}

function assignMore(teacherId) {
    // Redirect to assignments page with teacher pre-selected
    window.location.href = '{{ route("admin.teachers.assignments") }}?teacher_id=' + teacherId;
}

function adjustTeacherWorkload(teacherId) {
    // Open modal or redirect to adjust specific teacher workload
    window.location.href = '{{ route("admin.teachers.assignments") }}?adjust_teacher=' + teacherId;
}

function exportWorkloadData() {
    // Get current filters
    const departmentFilter = document.getElementById('departmentFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    
    // Build URL with filters
    const url = new URL('{{ route("admin.teachers.export") }}', window.location.origin);
    if (departmentFilter) url.searchParams.set('department', departmentFilter);
    if (statusFilter) url.searchParams.set('status', statusFilter);
    
    window.open(url.toString(), '_blank');
}

function optimizeWorkload() {
    if (confirm('This will automatically redistribute assignments to optimize workload across all teachers. Continue?')) {
        // Add logic for automatic workload optimization
        console.log('Auto-optimizing workload...');
        // You can make an AJAX call here to handle auto-optimization
    }
}
</script>
@endpush
@endsection 