@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @php
            $children = null;
            try {
                $children = auth()->user()->children;
            } catch (Exception $e) {
                $children = collect();
            }
        @endphp

        <!-- Messages & Communications -->
        @isset($messageData)
            <x-dashboard-messages :messageData="$messageData" :userRole="$messageData['user_role'] ?? 'parent'" />
        @endisset

        <!-- Children Overview Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">My Children</h2>
            
            @if($children && $children->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($children as $student)
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 text-xl font-bold">{{ substr($student->user->name ?? 'S', 0, 1) }}</span>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold">{{ $student->user->name ?? 'Student' }}</h3>
                                    <p class="text-gray-600">Class {{ $student->class ?? 'N/A' }} - Section {{ $student->section ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Admission Number:</span>
                                    <span class="font-semibold">{{ $student->admission_number ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Academic Term:</span>
                                    <span class="font-semibold">{{ \App\Models\AcademicTerm::where('status', 'active')->first()?->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('parent.children.show', $student->id) }}" class="text-blue-600 hover:text-blue-800">View Full Profile →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-gray-600">No children found. Please contact the school administrator to link your account with your children.</p>
                </div>
            @endif
        </div>

        <!-- Academic Progress Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Academic Progress</h2>
            
            @if($children && $children->count() > 0)
                @foreach($children as $student)
                    <div class="bg-white p-6 rounded-lg shadow mb-6">
                        <h3 class="text-lg font-semibold mb-4">{{ $student->user->name ?? 'Student' }}'s Grades</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Term</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php
                                        $grades = collect();
                                        try {
                                            $grades = $student->grades()->latest()->take(5)->get();
                                        } catch (Exception $e) {
                                            // Handle error gracefully
                                        }
                                    @endphp
                                    
                                    @if($grades->count() > 0)
                                        @foreach($grades as $grade)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">{{ $grade->subject->name ?? 'N/A' }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $grade->grade ?? 'N/A' }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">{{ $grade->academic_term->name ?? 'N/A' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">No grades available</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-gray-600">No academic progress data available.</p>
                </div>
            @endif
        </div>

        <!-- Fee Payment Status Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Fee Payment Status</h2>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="space-y-6">
                    @if($children && $children->count() > 0)
                        @foreach($children as $student)
                            <div class="border-b pb-4 last:border-b-0 last:pb-0">
                                <h3 class="text-lg font-semibold mb-4">{{ $student->user->name ?? 'Student' }}</h3>
                                <div class="space-y-4">
                                    @php
                                        $payments = collect();
                                        try {
                                            $payments = $student->feePayments()->latest()->take(3)->get();
                                        } catch (Exception $e) {
                                            // Handle error gracefully
                                        }
                                    @endphp
                                    
                                    @if($payments->count() > 0)
                                        @foreach($payments as $payment)
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="font-medium">{{ $payment->description ?? 'Fee Payment' }}</p>
                                                    <p class="text-sm text-gray-600">Due: {{ $payment->due_date ? $payment->due_date->format('M d, Y') : 'N/A' }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-semibold">₦{{ $payment->amount ? number_format($payment->amount, 2) : '0.00' }}</p>
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                        {{ ($payment->status ?? 'pending') === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ ucfirst($payment->status ?? 'Pending') }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-gray-600">No fee payment records found.</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-600">No fee payment information available.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Communications Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Communications</h2>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="space-y-4">
                    @php
                        $communications = collect();
                        try {
                            $communications = \App\Models\Communication::latest()->take(5)->get();
                        } catch (Exception $e) {
                            // Handle error gracefully
                        }
                    @endphp
                    
                    @if($communications->count() > 0)
                        @foreach($communications as $communication)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <h3 class="font-semibold">{{ $communication->title ?? 'Communication' }}</h3>
                                <p class="text-gray-600 text-sm">{{ Str::limit($communication->content ?? '', 100) }}</p>
                                <div class="mt-2 flex justify-between items-center">
                                    <span class="text-sm text-gray-500">{{ $communication->created_at ? $communication->created_at->format('M d, Y') : 'N/A' }}</span>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">Read More →</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-600">No communications available.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 