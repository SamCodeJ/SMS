@extends('layouts.admin')

@section('title', 'Fee Types Management')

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
                                <span class="ml-1 font-medium text-gray-900 md:ml-2">Fee Types</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Fee Types Management
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Create and manage different categories of fees for your school
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <button id="addFeeTypeBtn" onclick="openCreateModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add Fee Type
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

        <!-- Fee Types List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Fee Types</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    A list of all fee types configured for your school
                </p>
            </div>

            @if($feeTypes->count() > 0)
                <ul class="divide-y divide-gray-200">
                    @foreach($feeTypes as $feeType)
                        <li>
                            <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center
                                                {{ $feeType->category === 'academic' ? 'bg-blue-100' : '' }}
                                                {{ $feeType->category === 'transport' ? 'bg-green-100' : '' }}
                                                {{ $feeType->category === 'boarding' ? 'bg-purple-100' : '' }}
                                                {{ $feeType->category === 'meals' ? 'bg-yellow-100' : '' }}
                                                {{ $feeType->category === 'books' ? 'bg-indigo-100' : '' }}
                                                {{ $feeType->category === 'activities' ? 'bg-pink-100' : '' }}
                                                {{ $feeType->category === 'miscellaneous' ? 'bg-gray-100' : '' }}">
                                                <svg class="w-6 h-6 
                                                    {{ $feeType->category === 'academic' ? 'text-blue-600' : '' }}
                                                    {{ $feeType->category === 'transport' ? 'text-green-600' : '' }}
                                                    {{ $feeType->category === 'boarding' ? 'text-purple-600' : '' }}
                                                    {{ $feeType->category === 'meals' ? 'text-yellow-600' : '' }}
                                                    {{ $feeType->category === 'books' ? 'text-indigo-600' : '' }}
                                                    {{ $feeType->category === 'activities' ? 'text-pink-600' : '' }}
                                                    {{ $feeType->category === 'miscellaneous' ? 'text-gray-600' : '' }}" 
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="flex items-center">
                                                <p class="text-sm font-medium text-indigo-600">{{ $feeType->name }}</p>
                                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $feeType->code }}
                                                </span>
                                            </div>
                                            <div class="mt-1 flex items-center space-x-4">
                                                <p class="text-sm text-gray-500 capitalize">{{ $feeType->category }}</p>
                                                @if($feeType->default_amount)
                                                    <p class="text-sm text-gray-500">Default: ₦{{ number_format($feeType->default_amount) }}</p>
                                                @endif
                                                <div class="flex items-center space-x-2">
                                                    @if($feeType->is_mandatory)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                            Mandatory
                                                        </span>
                                                    @endif
                                                    @if($feeType->is_recurring)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            Recurring
                                                        </span>
                                                    @endif
                                                    @if($feeType->is_active)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($feeType->description)
                                                <p class="mt-1 text-sm text-gray-500">{{ $feeType->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-500">{{ $feeType->feeStructures->count() }} structure(s)</span>
                                        <button class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <!-- Pagination -->
                @if($feeTypes->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $feeTypes->links() }}
                    </div>
                @endif
            @else
                <div class="px-4 py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No fee types</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating your first fee type.</p>
                    <div class="mt-6">
                        <button id="addFeeTypeBtnEmpty" onclick="openCreateModal()" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Fee Type
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Fee Type Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50" style="display: none;">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Create New Fee Type</h3>
                <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('fee-management.fee-types.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Fee Type Name *</label>
                        <input type="text" name="name" id="name" required 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700">Fee Code *</label>
                        <input type="text" name="code" id="code" required maxlength="10"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <p class="mt-1 text-xs text-gray-500">Short unique code (e.g., TUITION, TRANSPORT)</p>
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Category *</label>
                        <select name="category" id="category" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <option value="">Select Category</option>
                            <option value="academic">Academic</option>
                            <option value="transport">Transport</option>
                            <option value="boarding">Boarding</option>
                            <option value="meals">Meals</option>
                            <option value="books">Books</option>
                            <option value="activities">Activities</option>
                            <option value="miscellaneous">Miscellaneous</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="default_amount" class="block text-sm font-medium text-gray-700">Default Amount</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₦</span>
                            </div>
                            <input type="number" name="default_amount" id="default_amount" step="0.01" min="0"
                                   class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('default_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" checked
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="is_mandatory" class="ml-2 block text-sm text-gray-900">
                            Mandatory Fee
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_recurring" id="is_recurring" value="1" checked
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="is_recurring" class="ml-2 block text-sm text-gray-900">
                            Recurring Fee
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeCreateModal()"
                            class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Create Fee Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    console.log('Opening modal...');
    const modal = document.getElementById('createModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.style.display = 'block';
        console.log('Modal opened successfully');
    } else {
        console.error('Modal element not found');
    }
}

function closeCreateModal() {
    console.log('Closing modal...');
    const modal = document.getElementById('createModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
        console.log('Modal closed successfully');
    }
}

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded for fee types page');
    
    // Verify modal exists
    const modal = document.getElementById('createModal');
    if (modal) {
        console.log('Modal found:', modal);
        
        // Close modal when clicking outside
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCreateModal();
            }
        });
    } else {
        console.error('Modal not found in DOM');
    }
    
    // Add backup event listeners to buttons
    const addBtns = [
        document.getElementById('addFeeTypeBtn'),
        document.getElementById('addFeeTypeBtnEmpty')
    ];
    
    addBtns.forEach(btn => {
        if (btn) {
            console.log('Adding backup listener to button:', btn.id);
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Button clicked via event listener');
                openCreateModal();
            });
        }
    });
    
    // Test modal functionality
    window.testModal = function() {
        console.log('Testing modal...');
        openCreateModal();
    };
    
    // Global function for testing from console
    window.debugModal = function() {
        const modal = document.getElementById('createModal');
        console.log('Modal element:', modal);
        console.log('Modal classes:', modal ? modal.className : 'Modal not found');
        console.log('Modal computed style display:', modal ? window.getComputedStyle(modal).display : 'N/A');
        if (modal) {
            modal.style.display = 'block';
            modal.classList.remove('hidden');
            console.log('Forced modal to show');
        }
    };
});
</script>
@endsection 