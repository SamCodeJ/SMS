@extends('layouts.admin')

@section('title', 'Financial Dashboard')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-6">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Financial Dashboard
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $currentTerm ? "Academic Term: {$currentTerm->name}" : 'No active term' }}
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <select id="termSelector" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="{{ $currentTerm->id }}">{{ $currentTerm->name }}</option>
                </select>
                <button type="button" onclick="refreshDashboard()" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Refresh
                </button>
            </div>
        </div>

        <!-- Financial Health Score -->
        <div class="mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-2xl font-bold text-white" id="healthScore">
                                    {{ $dashboardData['overview']['financial_health_score']['overall_score'] ?? 0 }}
                                </span>
                            </div>
                        </div>
                        <div class="ml-6 flex-1">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">Financial Health Score</h3>
                                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium 
                                    {{ ($dashboardData['overview']['financial_health_score']['rating'] ?? '') === 'Excellent' ? 'bg-green-100 text-green-800' : 
                                       (($dashboardData['overview']['financial_health_score']['rating'] ?? '') === 'Good' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}" 
                                    id="healthRating">
                                    {{ $dashboardData['overview']['financial_health_score']['rating'] ?? 'N/A' }}
                                </span>
                            </div>
                            <div class="mt-2">
                                <div class="flex space-x-4 text-sm text-gray-600">
                                    <span>Collection Rate: {{ number_format($dashboardData['overview']['collection_rate'] ?? 0, 1) }}%</span>
                                    <span>Outstanding: ₦{{ number_format($dashboardData['overview']['total_outstanding'] ?? 0) }}</span>
                                    <span>Growth: 
                                        <span class="{{ ($dashboardData['overview']['growth']['revenue'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ ($dashboardData['overview']['growth']['revenue'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($dashboardData['overview']['growth']['revenue'] ?? 0, 1) }}%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Revenue -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                                <dd class="text-lg font-semibold text-gray-900">₦{{ number_format($dashboardData['overview']['total_paid'] ?? 0) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Outstanding Amount -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Outstanding</dt>
                                <dd class="text-lg font-semibold text-gray-900">₦{{ number_format($dashboardData['overview']['total_outstanding'] ?? 0) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Collection Rate -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Collection Rate</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ number_format($dashboardData['overview']['collection_rate'] ?? 0, 1) }}%</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Students -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Active Students</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ number_format($dashboardData['overview']['total_students'] ?? 0) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Revenue Trends Chart -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Revenue Trends</h3>
                    <p class="text-sm text-gray-500">Monthly revenue collection over time</p>
                </div>
                <div class="p-6">
                    <canvas id="revenueTrendsChart" height="300"></canvas>
                </div>
            </div>

            <!-- Outstanding Analysis Chart -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Outstanding Analysis</h3>
                    <p class="text-sm text-gray-500">Outstanding fees by age bucket</p>
                </div>
                <div class="p-6">
                    <canvas id="outstandingChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Collection Efficiency and Payment Methods Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Collection Efficiency by Class -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Collection Efficiency by Class</h3>
                    <p class="text-sm text-gray-500">Performance across different classes</p>
                </div>
                <div class="p-6">
                    <canvas id="classEfficiencyChart" height="300"></canvas>
                </div>
            </div>

            <!-- Payment Methods Analysis -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Payment Methods</h3>
                    <p class="text-sm text-gray-500">Distribution by payment method</p>
                </div>
                <div class="p-6">
                    <canvas id="paymentMethodsChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Fee Categories and Top Defaulters Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Fee Categories Analysis -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Fee Categories Performance</h3>
                    <p class="text-sm text-gray-500">Revenue breakdown by fee category</p>
                </div>
                <div class="p-6">
                    <canvas id="feeCategoriesChart" height="300"></canvas>
                </div>
            </div>

            <!-- Top Defaulters -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Top Defaulters</h3>
                    <p class="text-sm text-gray-500">Students with highest outstanding amounts</p>
                </div>
                <div class="p-6">
                    <div class="flow-root">
                        <ul class="-my-5 divide-y divide-gray-200">
                            @foreach(array_slice($dashboardData['top_defaulters'] ?? [], 0, 5) as $defaulter)
                            <li class="py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <span class="text-xs font-medium text-red-800">{{ $loop->iteration }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $defaulter['student_name'] }}</p>
                                        <p class="text-sm text-gray-500 truncate">{{ $defaulter['class'] }} • {{ $defaulter['admission_number'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">₦{{ number_format($defaulter['balance']) }}</p>
                                        <p class="text-xs text-red-600">{{ $defaulter['days_overdue'] }} days overdue</p>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @if(count($dashboardData['top_defaulters'] ?? []) > 5)
                    <div class="mt-6">
                        <a href="{{ route('financial-reports.defaulters') }}" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            View all defaulters
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Export and Reports Section -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Reports & Export</h3>
                <p class="text-sm text-gray-500">Generate comprehensive financial reports and export data</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <button onclick="generateReport('comprehensive')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Comprehensive Report
                    </button>
                    <button onclick="generateReport('collection')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Collection Report
                    </button>
                    <button onclick="generateReport('outstanding')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                        <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Outstanding Report
                    </button>
                    <div class="relative">
                        <button onclick="toggleExportMenu()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 w-full">
                            <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export for Accounting
                            <svg class="ml-2 -mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="exportMenu" class="hidden absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="#" onclick="exportForAccounting('quickbooks')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">QuickBooks</a>
                                <a href="#" onclick="exportForAccounting('xero')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Xero</a>
                                <a href="#" onclick="exportForAccounting('sage')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sage</a>
                                <a href="#" onclick="exportForAccounting('csv_general')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">General CSV</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                <svg class="animate-spin h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-2">Processing...</h3>
            <p class="text-sm text-gray-500 mt-1">Please wait while we generate your report.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Dashboard data from PHP
const dashboardData = @json($dashboardData);

// Chart instances
let charts = {};

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
});

function initializeCharts() {
    // Revenue Trends Chart
    const revenueCtx = document.getElementById('revenueTrendsChart').getContext('2d');
    charts.revenue = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: dashboardData.revenue_trends.labels || [],
            datasets: [{
                label: 'Revenue',
                data: dashboardData.revenue_trends.revenues || [],
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Forecast',
                data: dashboardData.revenue_trends.forecast || [],
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                borderDash: [5, 5],
                tension: 0.4,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₦' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Outstanding Analysis Chart
    const outstandingCtx = document.getElementById('outstandingChart').getContext('2d');
    const outstandingData = dashboardData.outstanding_analysis.age_analysis || [];
    charts.outstanding = new Chart(outstandingCtx, {
        type: 'doughnut',
        data: {
            labels: outstandingData.map(item => item.label),
            datasets: [{
                data: outstandingData.map(item => item.amount),
                backgroundColor: [
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6',
                    '#EC4899'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ₦' + context.parsed.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Class Efficiency Chart
    const classCtx = document.getElementById('classEfficiencyChart').getContext('2d');
    const classData = dashboardData.collection_efficiency.class_efficiency || [];
    charts.classEfficiency = new Chart(classCtx, {
        type: 'bar',
        data: {
            labels: classData.map(item => item.class),
            datasets: [{
                label: 'Collection Efficiency (%)',
                data: classData.map(item => item.efficiency),
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });

    // Payment Methods Chart
    const paymentCtx = document.getElementById('paymentMethodsChart').getContext('2d');
    const paymentData = dashboardData.payment_methods.method_stats || [];
    charts.paymentMethods = new Chart(paymentCtx, {
        type: 'pie',
        data: {
            labels: paymentData.map(item => item.method),
            datasets: [{
                data: paymentData.map(item => item.amount),
                backgroundColor: [
                    '#3B82F6',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ₦' + context.parsed.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Fee Categories Chart
    const categoriesCtx = document.getElementById('feeCategoriesChart').getContext('2d');
    const categoriesData = Object.values(dashboardData.fee_categories.category_breakdown || {});
    charts.feeCategories = new Chart(categoriesCtx, {
        type: 'bar',
        data: {
            labels: categoriesData.map(item => item.category),
            datasets: [{
                label: 'Total Paid',
                data: categoriesData.map(item => item.total_paid),
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                borderColor: 'rgb(34, 197, 94)',
                borderWidth: 1
            }, {
                label: 'Outstanding',
                data: categoriesData.map(item => item.total_outstanding),
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderColor: 'rgb(239, 68, 68)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₦' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function refreshDashboard() {
    const termId = document.getElementById('termSelector').value;
    
    showLoading();
    
    fetch(`/financial-reports/dashboard-data?academic_term_id=${termId}&refresh_cache=1`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update dashboard data
                updateDashboard(data.data);
            } else {
                console.error('Failed to refresh dashboard');
            }
        })
        .catch(error => {
            console.error('Error refreshing dashboard:', error);
        })
        .finally(() => {
            hideLoading();
        });
}

function updateDashboard(data) {
    // Update key metrics
    document.getElementById('healthScore').textContent = data.overview.financial_health_score.overall_score;
    document.getElementById('healthRating').textContent = data.overview.financial_health_score.rating;
    
    // Update charts with new data
    Object.keys(charts).forEach(chartKey => {
        charts[chartKey].destroy();
    });
    
    // Reinitialize charts with new data
    initializeCharts();
}

function generateReport(type) {
    const termId = document.getElementById('termSelector').value;
    
    showLoading();
    
    fetch('/financial-reports/generate-report', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            report_type: type,
            academic_term_id: termId,
            format: 'pdf'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open download link or show success message
            alert('Report generated successfully!');
            if (data.download_url) {
                window.open(data.download_url, '_blank');
            }
        } else {
            alert('Failed to generate report');
        }
    })
    .catch(error => {
        console.error('Error generating report:', error);
        alert('Error generating report');
    })
    .finally(() => {
        hideLoading();
    });
}

function exportForAccounting(software) {
    const termId = document.getElementById('termSelector').value;
    
    showLoading();
    
    fetch('/financial-reports/export-accounting', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            software: software,
            academic_term_id: termId,
            include_transactions: true,
            include_outstanding: true
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Export for ${software} prepared successfully!`);
            if (data.download_url) {
                window.open(data.download_url, '_blank');
            }
        } else {
            alert('Failed to prepare export');
        }
    })
    .catch(error => {
        console.error('Error preparing export:', error);
        alert('Error preparing export');
    })
    .finally(() => {
        hideLoading();
        toggleExportMenu(); // Close the menu
    });
}

function toggleExportMenu() {
    const menu = document.getElementById('exportMenu');
    menu.classList.toggle('hidden');
}

function showLoading() {
    document.getElementById('loadingOverlay').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.add('hidden');
}

// Close export menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById('exportMenu');
    const button = event.target.closest('button');
    
    if (!menu.contains(event.target) && !button?.textContent.includes('Export for Accounting')) {
        menu.classList.add('hidden');
    }
});
</script>
@endpush 