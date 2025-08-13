@extends('layouts.app')

@push('styles')
<style>
    /* Fix z-index issues and ensure proper layering */
    .main-content {
        position: relative;
        z-index: 1;
    }
    
    /* Ensure mobile menu doesn't interfere */
    #mobileMenu {
        z-index: 9999;
    }
    
    /* Fix potential overlay issues */
    .overlay-fix {
        position: relative;
        z-index: auto;
    }
    
    /* Ensure proper content stacking */
    .content-wrapper {
        isolation: isolate;
    }
    
    /* Hide any stuck overlays */
    .mobile-action-sheet.translate-y-full {
        transform: translateY(100%) !important;
    }
</style>
@endpush

@section('content')
<div class="py-12 main-content content-wrapper">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 overlay-fix">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $student->user->name ?? 'Student' }}'s Profile</h1>
                    <p class="text-gray-600">Complete academic and personal information</p>
                </div>
                <a href="{{ route('parent.children') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-150">
                    ← Back to Children
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Student Basic Info -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Profile Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-8 text-center">
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-blue-600 text-3xl font-bold">{{ substr($student->user->name ?? 'S', 0, 1) }}</span>
                        </div>
                        <h2 class="text-2xl font-bold text-white">{{ $student->user->name ?? 'Student' }}</h2>
                        <p class="text-blue-100">{{ $student->admission_number ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Class:</span>
                                <span class="font-medium">{{ $student->schoolClass->name ?? $student->class ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Section:</span>
                                <span class="font-medium">{{ $student->section ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Roll Number:</span>
                                <span class="font-medium">{{ $student->roll_number ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $student->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Details -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-medium">{{ $student->user->email ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Date of Birth:</span>
                            <span class="font-medium">{{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Age:</span>
                            <span class="font-medium">{{ $student->date_of_birth ? $student->date_of_birth->age : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Blood Group:</span>
                            <span class="font-medium">
                                @if($student->blood_group)
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded">{{ $student->blood_group }}</span>
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Admission Date:</span>
                            <span class="font-medium">{{ $student->admission_date ? $student->admission_date->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        @if($student->emergency_contact)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Emergency Contact:</span>
                            <span class="font-medium">{{ $student->emergency_contact }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Medical Information -->
                @if($student->medical_conditions && count($student->medical_conditions) > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Medical Information</h3>
                    <div class="space-y-2">
                        @foreach($student->medical_conditions as $condition)
                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded-full">{{ $condition }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Academic Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Academic Performance -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Academic Performance</h3>
                    
                    @if($recentGrades && $recentGrades->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Term</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recentGrades as $grade)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $grade->subject->name ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $grade->score ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                    {{ ($grade->percentage ?? 0) >= 70 ? 'bg-green-100 text-green-800' : 
                                                       (($grade->percentage ?? 0) >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ $grade->grade ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $grade->academicTerm->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $grade->assessment_date ? $grade->assessment_date->format('M d, Y') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-6 bg-gray-50 rounded-lg">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-200 rounded-full mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm">No grades available yet</p>
                        </div>
                    @endif
                </div>

                <!-- Fee Payment Status -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Fee Payment Status</h3>
                    
                    @php
                        $payments = collect();
                        try {
                            $payments = $student->feePayments()->latest()->take(5)->get();
                        } catch (Exception $e) {
                            // Handle error gracefully
                        }
                    @endphp
                    
                    @if($payments->count() > 0)
                        <div class="space-y-4">
                            @foreach($payments as $payment)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-gray-900">{{ $payment->description ?? 'Fee Payment' }}</h4>
                                            <p class="text-sm text-gray-500">{{ $payment->academicTerm->name ?? 'N/A' }}</p>
                                            <p class="text-sm text-gray-500">Due: {{ $payment->due_date ? $payment->due_date->format('M d, Y') : 'N/A' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-semibold text-gray-900">{{ $payment->amount ? number_format($payment->amount, 2) : '0.00' }}</p>
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                {{ ($payment->status ?? 'pending') === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($payment->status ?? 'Pending') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 bg-gray-50 rounded-lg">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-200 rounded-full mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm">No fee payment records available</p>
                        </div>
                    @endif
                </div>

                <!-- Parent Information -->
                @if($student->parentRelationships && $student->parentRelationships->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Parent/Guardian Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($student->parentRelationships as $relationship)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-gray-900">{{ $relationship->parent->name }}</h4>
                                    <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">
                                        {{ ucfirst($relationship->relationship ?? 'Parent') }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600">{{ $relationship->parent->email }}</p>
                                @if($relationship->is_primary_contact)
                                    <span class="inline-block mt-2 px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">
                                        Primary Contact
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="#" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg border border-blue-200 transition-colors text-center">
                            <div class="text-blue-600 font-medium">View All Grades</div>
                            <div class="text-sm text-blue-500">Academic history</div>
                        </a>
                        <a href="#" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg border border-green-200 transition-colors text-center">
                            <div class="text-green-600 font-medium">Attendance</div>
                            <div class="text-sm text-green-500">Check attendance</div>
                        </a>
                        <a href="#" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg border border-purple-200 transition-colors text-center">
                            <div class="text-purple-600 font-medium">Timetable</div>
                            <div class="text-sm text-purple-500">Class schedule</div>
                        </a>
                        <a href="#" class="bg-orange-50 hover:bg-orange-100 p-4 rounded-lg border border-orange-200 transition-colors text-center">
                            <div class="text-orange-600 font-medium">Fee History</div>
                            <div class="text-sm text-orange-500">Payment records</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Force hide any stuck mobile overlays
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu) {
        mobileMenu.classList.add('hidden');
        const sheet = mobileMenu.querySelector('.mobile-action-sheet');
        if (sheet) {
            sheet.classList.add('translate-y-full');
        }
    }
    
    // Force hide PWA install prompt if it's stuck
    const pwaPrompt = document.getElementById('pwaInstallPrompt');
    if (pwaPrompt) {
        pwaPrompt.classList.add('translate-y-full');
    }
    
    // Clear any modal backgrounds that might be stuck
    const overlays = document.querySelectorAll('.bg-gray-900.bg-opacity-50');
    overlays.forEach(overlay => {
        if (overlay.style.display !== 'none' && !overlay.classList.contains('hidden')) {
            overlay.classList.add('hidden');
        }
    });
    
    // Additional aggressive cleanup for this specific page
    setTimeout(() => {
        // Look for any elements that might be browser extension overlays
        const suspiciousElements = document.querySelectorAll('div[style*="position: absolute"], div[style*="position: fixed"]');
        suspiciousElements.forEach(element => {
            const rect = element.getBoundingClientRect();
            // If it's a large element covering significant screen area
            if (rect.width > 200 && rect.height > 200) {
                // Check if it contains document-like content or icons
                if (element.innerHTML.includes('svg') || element.innerHTML.includes('document') || element.innerHTML.includes('file')) {
                    element.style.display = 'none';
                    console.log('Hidden suspicious overlay element:', element);
                }
            }
        });
        
        // Check for elements with very high z-index (often browser extensions)
        const highZElements = document.querySelectorAll('*');
        highZElements.forEach(element => {
            const style = window.getComputedStyle(element);
            const zIndex = parseInt(style.zIndex);
            if (zIndex > 1000 && (style.position === 'fixed' || style.position === 'absolute')) {
                const rect = element.getBoundingClientRect();
                if (rect.width > 100 && rect.height > 100) {
                    element.style.display = 'none';
                    console.log('Hidden high z-index element:', element, 'z-index:', zIndex);
                }
            }
        });
    }, 500); // Run after page fully loads
});
</script>
@endpush

@endsection 