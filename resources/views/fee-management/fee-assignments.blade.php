@extends('layouts.admin')

@section('title', 'Fee Assignments Management')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-6">
            <div class="flex-1 min-w-0">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li>
                            <a href="{{ route('fee-management.index') }}" class="text-gray-500 hover:text-gray-700">
                                Fee Management
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="ml-1 font-medium text-gray-900 md:ml-2">Fee Assignments</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Fee Assignments Management
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Assign fees to students and manage discounts/waivers for {{ $currentTerm->name ?? 'current term' }}
                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:mt-0 md:ml-4">
                <button onclick="openBulkAssignModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Bulk Assign
                </button>
                <button onclick="openBulkActionModal()" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100-4m0 4v2m0-6V4"></path>
                    </svg>
                    Bulk Actions
                </button>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="mb-6 rounded-md bg-green-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-md bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Fee Assignments List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Fee Assignments</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Fee assignments for {{ $currentTerm->name ?? 'current term' }}
                        </p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="selectAll" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="selectAll" class="text-sm text-gray-700">Select All</label>
                    </div>
                </div>
            </div>

            @if($feeAssignments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Student
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fee Type
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Amount
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Discounts/Waivers
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Payment Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($feeAssignments as $assignment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="selected_assignments[]" value="{{ $assignment->id }}" 
                                               class="assignment-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                    <span class="text-sm font-medium text-gray-700">
                                                        {{ substr($assignment->student->user->name ?? 'N/A', 0, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $assignment->student->user->name ?? 'N/A' }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $assignment->student->admission_number ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $assignment->feeStructure->feeType->name ?? 'N/A' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $assignment->feeStructure->feeType->category ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            ₦{{ number_format($assignment->effective_amount, 2) }}
                                        </div>
                                        @if($assignment->custom_amount)
                                            <div class="text-sm text-blue-600">
                                                Custom amount
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            @if($assignment->discount_amount > 0)
                                                <div class="text-sm text-green-600">
                                                    Discount: ₦{{ number_format($assignment->discount_amount, 2) }}
                                                </div>
                                            @endif
                                            @if($assignment->waiver_amount > 0)
                                                <div class="text-sm text-blue-600">
                                                    Waiver: ₦{{ number_format($assignment->waiver_amount, 2) }}
                                                </div>
                                            @endif
                                            @if($assignment->discount_amount == 0 && $assignment->waiver_amount == 0)
                                                <span class="text-sm text-gray-500">None</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($assignment->feePayment)
                                            @php
                                                $payment = $assignment->feePayment;
                                                $statusColors = [
                                                    'paid' => 'bg-green-100 text-green-800',
                                                    'partial' => 'bg-yellow-100 text-yellow-800',
                                                    'pending' => 'bg-gray-100 text-gray-800',
                                                    'overdue' => 'bg-red-100 text-red-800',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                            <div class="text-sm text-gray-500 mt-1">
                                                ₦{{ number_format($payment->amount_paid, 2) }} / ₦{{ number_format($payment->amount_due, 2) }}
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                Not Generated
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'active' => 'bg-green-100 text-green-800',
                                                'waived' => 'bg-blue-100 text-blue-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$assignment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($assignment->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            @if($assignment->feePayment)
                                                <a href="{{ route('payments.show', $assignment->feePayment) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    View Payment
                                                </a>
                                            @endif
                                            <button class="text-gray-600 hover:text-gray-900">Edit</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($feeAssignments->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $feeAssignments->links() }}
                    </div>
                @endif
            @else
                <div class="px-4 py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No fee assignments</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by assigning fees to students.</p>
                    <div class="mt-6">
                        <button onclick="openBulkAssignModal()" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Assign Fees to Students
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Bulk Assign Modal -->
<div id="bulkAssignModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50 hidden">
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 w-full max-w-5xl mx-auto p-0 relative">
        <div class="px-10 pt-10 pb-6 border-b border-gray-100 rounded-t-xl bg-white">
            <div class="flex items-center mb-2">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Bulk Assign Fees</h2>
                    <p class="text-sm text-gray-600">Assign fees to multiple students or classes at once</p>
                </div>
            </div>
        </div>
        <form id="bulkAssignForm" class="space-y-8 w-full px-10 pt-8 pb-6 bg-white rounded-b-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="fee_structure_id" class="block font-semibold text-sm text-gray-700 mb-2">Fee Structure <span class="text-red-500">*</span></label>
                    <select id="fee_structure_id" name="fee_structure_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50">
                        <option value="">Select a fee structure</option>
                        @foreach($feeStructures as $structure)
                            <option value="{{ $structure->id }}">
                                {{ $structure->feeType->name ?? 'N/A' }} — ₦{{ number_format($structure->amount, 2) }} (Due: {{ $structure->due_date->format('Y-m-d') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="class_ids" class="block font-semibold text-sm text-gray-700 mb-2">Classes</label>
                    <select id="class_ids" name="class_ids[]" multiple
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 h-32">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}{{ $class->section ? ' - ' . $class->section : '' }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Selecting classes will assign fees to all students in those classes. Hold Ctrl (Windows) or Cmd (Mac) to select multiple classes.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="student_ids" class="block font-semibold text-sm text-gray-700 mb-2">Students <span class="text-red-500">*</span></label>
                    <select id="student_ids" name="student_ids[]" multiple required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 h-32">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">
                                {{ $student->display_name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Windows) or Cmd (Mac) to select multiple students.</p>
                </div>
                <div>
                    <label for="discount_amount" class="block font-semibold text-sm text-gray-700 mb-2">Discount Amount</label>
                    <input type="number" step="0.01" min="0" id="discount_amount" name="discount_amount"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50"
                        placeholder="e.g. 500.00">
                </div>
            </div>
            <div>
                <label for="discount_reason" class="block font-semibold text-sm text-gray-700 mb-2">Discount Reason</label>
                <input type="text" id="discount_reason" name="discount_reason"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50"
                    placeholder="e.g. Scholarship, Sibling Discount">
            </div>
            <div class="flex items-center justify-end space-x-4 pt-6 flex-nowrap w-full border-t border-gray-100 mt-4">
                <button type="button" onclick="closeBulkAssignModal()"
                    class="min-w-[140px] px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="button" onclick="submitBulkAssignForm()" id="assignBtn"
                    class="min-w-[140px] px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 border-2 border-green-800 shadow-lg z-10 transition-all duration-200 flex items-center font-medium"
                    style="background-color: #22c55e;">
                    <svg id="assignSpinner" class="hidden animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Assign Fees</span>
                </button>
            </div>
            <div id="bulkAssignResult" class="mt-2 text-sm"></div>
        </form>
    </div>
</div>
<script>
function submitBulkAssignForm() {
    const btn = document.getElementById('assignBtn');
    const spinner = document.getElementById('assignSpinner');
    btn.disabled = true;
    spinner.classList.remove('hidden');
    const form = document.getElementById('bulkAssignForm');
    const formData = new FormData(form);
    fetch("{{ route('fee-management.bulk-assign') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const resultDiv = document.getElementById('bulkAssignResult');
        if(data.success) {
            resultDiv.innerHTML = `<span class='text-green-700 font-semibold'>${data.message}</span>`;
            form.reset();
        } else {
            resultDiv.innerHTML = `<span class='text-red-700 font-semibold'>${data.message || 'An error occurred.'}</span>`;
        }
    })
    .catch(() => {
        document.getElementById('bulkAssignResult').innerHTML = `<span class='text-red-700 font-semibold'>An error occurred.</span>`;
    })
    .finally(() => {
        btn.disabled = false;
        spinner.classList.add('hidden');
    });
}
</script>

<!-- Bulk Actions Modal -->
<div id="bulkActionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Bulk Actions</h3>
                <button onclick="closeBulkActionModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 text-left">
                        <h4 class="text-md font-medium text-gray-900">Apply Discount</h4>
                        <p class="text-sm text-gray-500 mt-1">Apply discount to selected assignments</p>
                    </button>
                    <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 text-left">
                        <h4 class="text-md font-medium text-gray-900">Apply Waiver</h4>
                        <p class="text-sm text-gray-500 mt-1">Apply waiver to selected assignments</p>
                    </button>
                </div>
                
                <div class="mb-4 p-4 bg-yellow-50 rounded-lg">
                    <p class="text-sm text-yellow-800">Select fee assignments from the list above to enable bulk actions.</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeBulkActionModal()"
                        class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openBulkAssignModal() {
    document.getElementById('bulkAssignModal').classList.remove('hidden');
}

function closeBulkAssignModal() {
    document.getElementById('bulkAssignModal').classList.add('hidden');
}

function openBulkActionModal() {
    document.getElementById('bulkActionModal').classList.remove('hidden');
}

function closeBulkActionModal() {
    document.getElementById('bulkActionModal').classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('bulkAssignModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBulkAssignModal();
    }
});

document.getElementById('bulkActionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBulkActionModal();
    }
});

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.assignment-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});
</script>
@endsection 