@extends('layouts.admin')

@section('title', 'System Analytics')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">System Analytics</h1>
                    <p class="mt-2 text-sm text-gray-600">Comprehensive system performance and usage analytics</p>
                </div>
            </div>
        </div>

        <!-- User Growth Analytics -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">User Growth Trends</h3>
            </div>
            <div class="p-6">
                <div class="h-80 bg-gray-50 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">User Growth Chart</h3>
                        <p class="mt-1 text-sm text-gray-500">Chart will be displayed here</p>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600">{{ $analytics['user_growth']['data'][count($analytics['user_growth']['data']) - 1] ?? 0 }}</div>
                        <div class="text-sm text-blue-600">Users This Month</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-green-600">
                            {{ array_sum($analytics['user_growth']['data']) }}
                        </div>
                        <div class="text-sm text-green-600">Total Users (12 months)</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-purple-600">
                            {{ number_format(array_sum($analytics['user_growth']['data']) / 12, 1) }}
                        </div>
                        <div class="text-sm text-purple-600">Average Monthly Growth</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fee Collection Analytics -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Fee Collection Analytics</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">${{ number_format($analytics['fee_collection']['total_paid'] ?? 0, 2) }}</div>
                        <div class="text-sm text-gray-600">Total Collected</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-600">${{ number_format($analytics['fee_collection']['total_due'] ?? 0, 2) }}</div>
                        <div class="text-sm text-gray-600">Total Due</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">{{ number_format($analytics['fee_collection']['collection_rate'] ?? 0, 1) }}%</div>
                        <div class="text-sm text-gray-600">Collection Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Performance Analytics -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Academic Performance</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">{{ number_format($analytics['academic_performance']['average_grade'] ?? 0, 1) }}%</div>
                        <div class="text-sm text-gray-600">Average Grade</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">{{ number_format($analytics['academic_performance']['total_grades'] ?? 0) }}</div>
                        <div class="text-sm text-gray-600">Total Grades</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-600">{{ number_format($analytics['academic_performance']['pass_rate'] ?? 0) }}</div>
                        <div class="text-sm text-gray-600">Students Passing</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Usage Analytics -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Daily System Usage</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">{{ $analytics['system_usage']['active_users_today'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600">Active Users Today</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">{{ $analytics['system_usage']['communications_sent'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600">Communications Sent</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-600">{{ $analytics['system_usage']['grades_entered'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600">Grades Entered Today</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// User Growth Chart
const userGrowthData = @json($analytics['user_growth'] ?? ['months' => [], 'data' => []]);

if (userGrowthData.months && userGrowthData.months.length > 0) {
    // Chart implementation would go here
    console.log('User Growth Data:', userGrowthData);
}
</script>
@endpush
@endsection 