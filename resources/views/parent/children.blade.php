@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">My Children</h1>
            <p class="text-gray-600">View and manage information about your children</p>
        </div>

        @if($children && $children->count() > 0)
            <div class="space-y-6">
                @foreach($children as $student)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <!-- Child Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mr-4">
                                    <span class="text-blue-600 text-2xl font-bold">{{ substr($student->user->name ?? 'S', 0, 1) }}</span>
                                </div>
                                <div class="text-white">
                                    <h2 class="text-2xl font-bold">{{ $student->user->name ?? 'Student' }}</h2>
                                    <p class="text-blue-100">Class {{ $student->class ?? 'N/A' }} - Section {{ $student->section ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Child Details -->
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <!-- Basic Information -->
                                <div class="lg:col-span-1">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Admission Number:</span>
                                            <span class="font-medium">{{ $student->admission_number ?? 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Email:</span>
                                            <span class="font-medium">{{ $student->user->email ?? 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Academic Term:</span>
                                            <span class="font-medium">{{ \App\Models\AcademicTerm::where('status', 'active')->first()?->name ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Grades -->
                                <div class="lg:col-span-1">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Grades</h3>
                                    @php
                                        $grades = collect();
                                        try {
                                            $grades = $student->grades()->latest()->take(3)->get();
                                        } catch (Exception $e) {
                                            // Handle error gracefully
                                        }
                                    @endphp
                                    
                                    @if($grades->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($grades as $grade)
                                                <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                                                    <span class="text-gray-600">{{ $grade->subject->name ?? 'N/A' }}</span>
                                                    <span class="font-semibold text-blue-600">{{ $grade->grade ?? 'N/A' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-500 text-sm">No recent grades available</p>
                                    @endif
                                </div>

                                <!-- Fee Status -->
                                <div class="lg:col-span-1">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Fee Status</h3>
                                    @php
                                        $payments = collect();
                                        try {
                                            $payments = $student->feePayments()->latest()->take(2)->get();
                                        } catch (Exception $e) {
                                            // Handle error gracefully
                                        }
                                    @endphp
                                    
                                    @if($payments->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($payments as $payment)
                                                <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                                                    <div>
                                                        <p class="text-sm font-medium">{{ $payment->description ?? 'Fee Payment' }}</p>
                                                        <p class="text-xs text-gray-500">{{ $payment->amount ? number_format($payment->amount, 2) : '0.00' }}</p>
                                                    </div>
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                        {{ ($payment->status ?? 'pending') === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ ucfirst($payment->status ?? 'Pending') }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-500 text-sm">No fee payment records</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('parent.children.show', $student->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition duration-150">
                                        View Full Profile
                                    </a>
                                    <a href="#" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition duration-150">
                                        View All Grades
                                    </a>
                                    <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition duration-150">
                                        View Attendance
                                    </a>
                                    <a href="#" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-sm font-medium transition duration-150">
                                        Fee History
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No Children Found</h3>
                <p class="text-gray-600 mb-6">
                    No children are currently linked to your account. Please contact the school administrator to link your account with your children's profiles.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition duration-150">
                        Back to Dashboard
                    </a>
                    <a href="#" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium transition duration-150">
                        Contact Support
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection 