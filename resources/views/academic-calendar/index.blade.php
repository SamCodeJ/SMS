@extends('layouts.app')

@section('title', 'Academic Calendar')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h1 class="text-3xl font-bold leading-7 text-gray-900 sm:text-4xl sm:truncate">
                    Academic Calendar
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage academic events, holidays, and examination schedules
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
                @can('create', \App\Models\AcademicEvent::class)
                    <a href="{{ route('academic-events.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Event
                    </a>
                @endcan
                @can('create', \App\Models\ExaminationSchedule::class)
                    <a href="{{ route('examinations.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Schedule Exam
                    </a>
                @endcan
            </div>
        </div>

        <!-- Calendar Controls -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <h3 class="text-lg font-medium text-gray-900">Calendar Controls</h3>
                        <div class="flex items-center space-x-2">
                            <button type="button" id="prevMonth" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <span id="currentMonth" class="text-lg font-semibold text-gray-900 min-w-0 px-4"></span>
                            <button type="button" id="nextMonth" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button type="button" id="todayBtn" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Today
                        </button>
                        <div class="flex items-center border border-gray-300 rounded-md">
                            <button type="button" id="monthView" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-l-md border-r border-gray-300">
                                Month
                            </button>
                            <button type="button" id="weekView" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 border-r border-gray-300">
                                Week
                            </button>
                            <button type="button" id="agendaView" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-r-md">
                                Agenda
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Event Type</label>
                        <select id="eventTypeFilter" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">All Types</option>
                            <option value="academic_event">Academic Events</option>
                            <option value="examination">Examinations</option>
                            <option value="timetable">Timetables</option>
                            <option value="holiday">Holidays</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Academic Term</label>
                        <select id="termFilter" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">All Terms</option>
                            @foreach($academicTerms as $term)
                                <option value="{{ $term->id }}" {{ $term->is_current ? 'selected' : '' }}>
                                    {{ $term->name }} ({{ $term->start_date->format('M Y') }} - {{ $term->end_date->format('M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                        <select id="priorityFilter" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">All Priorities</option>
                            <option value="urgent">Urgent</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" id="searchFilter" placeholder="Search events..." class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Calendar Container -->
        <div class="bg-white shadow rounded-lg">
            <div id="calendar" class="p-6"></div>
        </div>

        <!-- Statistics Cards -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Events</dt>
                                <dd class="text-lg font-medium text-gray-900" id="totalEvents">{{ $statistics['total_events'] ?? 0 }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('academic-events.index') }}" class="font-medium text-blue-700 hover:text-blue-900">View all events</a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Upcoming Exams</dt>
                                <dd class="text-lg font-medium text-gray-900" id="upcomingExams">{{ $statistics['upcoming_exams'] ?? 0 }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('examinations.index') }}" class="font-medium text-green-700 hover:text-green-900">View exams</a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">This Week</dt>
                                <dd class="text-lg font-medium text-gray-900" id="thisWeekEvents">{{ $statistics['this_week_events'] ?? 0 }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <span class="font-medium text-yellow-700">{{ $statistics['this_week_exams'] ?? 0 }} exams this week</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="mt-8 bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Upcoming Events</h3>
            </div>
            <div class="divide-y divide-gray-200" id="upcomingEventsList">
                @forelse($upcomingEvents as $event)
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    @if($event instanceof \App\Models\AcademicEvent)
                                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $event->color_code }}"></div>
                                    @else
                                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $event->title ?? $event->examination_name }}
                                        </p>
                                        @if($event instanceof \App\Models\AcademicEvent)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ ucfirst(str_replace('_', ' ', $event->examination_type)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-4 mt-1">
                                        <p class="text-sm text-gray-500">
                                            {{ $event->start_date->format('M j, Y') }}
                                            @if(!$event->is_all_day && $event->start_time)
                                                at {{ $event->start_time->format('g:i A') }}
                                            @endif
                                        </p>
                                        @if($event->location ?? $event->room_number)
                                            <p class="text-sm text-gray-500">
                                                📍 {{ $event->location ?? $event->room_number }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                @if($event instanceof \App\Models\AcademicEvent)
                                    <a href="{{ route('academic-events.show', $event) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                        View Details
                                    </a>
                                @else
                                    <a href="{{ route('examinations.show', $event) }}" class="text-green-600 hover:text-green-900 text-sm font-medium">
                                        View Details
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No upcoming events</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new event or exam schedule.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div id="eventModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">Event Details</h3>
                        <div class="mt-2" id="modalContent">
                            <!-- Dynamic content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" id="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Close
                </button>
                <button type="button" id="viewFullDetails" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                    View Full Details
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css" rel="stylesheet">
<style>
    .fc-event {
        border: none !important;
        padding: 2px 4px !important;
        font-size: 12px !important;
    }
    .fc-daygrid-event {
        margin-bottom: 1px !important;
    }
    .fc-event-title {
        font-weight: 500 !important;
    }
    .fc-toolbar {
        padding: 0 !important;
        margin-bottom: 1rem !important;
    }
    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
    }
    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 2px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    let calendar;
    
    // Initialize calendar
    initCalendar();
    
    function initCalendar() {
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: false, // We use custom controls
            height: 'auto',
            events: {
                url: '{{ route("academic-calendar.data") }}',
                method: 'GET',
                extraParams: function() {
                    return {
                        event_type: document.getElementById('eventTypeFilter').value,
                        academic_term_id: document.getElementById('termFilter').value,
                        priority: document.getElementById('priorityFilter').value,
                        search: document.getElementById('searchFilter').value
                    };
                },
                failure: function() {
                    alert('There was an error while fetching events!');
                }
            },
            eventClick: function(info) {
                showEventDetails(info.event);
            },
            eventDisplay: 'block',
            dayMaxEvents: 3,
            moreLinkClick: 'popover',
            eventDidMount: function(info) {
                // Add tooltip
                info.el.title = info.event.title + '\n' + 
                              (info.event.extendedProps.description || '') + '\n' +
                              'Click for details';
            }
        });
        
        calendar.render();
        updateCurrentMonth();
    }
    
    // Custom navigation controls
    document.getElementById('prevMonth').addEventListener('click', function() {
        calendar.prev();
        updateCurrentMonth();
    });
    
    document.getElementById('nextMonth').addEventListener('click', function() {
        calendar.next();
        updateCurrentMonth();
    });
    
    document.getElementById('todayBtn').addEventListener('click', function() {
        calendar.today();
        updateCurrentMonth();
    });
    
    // View controls
    document.getElementById('monthView').addEventListener('click', function() {
        calendar.changeView('dayGridMonth');
        updateViewButtons('monthView');
    });
    
    document.getElementById('weekView').addEventListener('click', function() {
        calendar.changeView('timeGridWeek');
        updateViewButtons('weekView');
    });
    
    document.getElementById('agendaView').addEventListener('click', function() {
        calendar.changeView('listWeek');
        updateViewButtons('agendaView');
    });
    
    // Filter controls
    ['eventTypeFilter', 'termFilter', 'priorityFilter'].forEach(id => {
        document.getElementById(id).addEventListener('change', function() {
            calendar.refetchEvents();
        });
    });
    
    // Search with debounce
    let searchTimeout;
    document.getElementById('searchFilter').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            calendar.refetchEvents();
        }, 500);
    });
    
    function updateCurrentMonth() {
        const currentDate = calendar.getDate();
        document.getElementById('currentMonth').textContent = 
            currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    }
    
    function updateViewButtons(activeView) {
        ['monthView', 'weekView', 'agendaView'].forEach(id => {
            const btn = document.getElementById(id);
            if (id === activeView) {
                btn.classList.add('bg-blue-50', 'text-blue-700');
                btn.classList.remove('text-gray-700');
            } else {
                btn.classList.remove('bg-blue-50', 'text-blue-700');
                btn.classList.add('text-gray-700');
            }
        });
    }
    
    // Modal handling
    const modal = document.getElementById('eventModal');
    const closeModal = document.getElementById('closeModal');
    const viewFullDetails = document.getElementById('viewFullDetails');
    let currentEvent = null;
    
    function showEventDetails(event) {
        currentEvent = event;
        const modalTitle = document.getElementById('modalTitle');
        const modalContent = document.getElementById('modalContent');
        
        modalTitle.textContent = event.title;
        
        let content = `
            <div class="space-y-3">
                <div>
                    <span class="font-medium text-gray-700">Date:</span>
                    <span class="text-gray-900">${event.start.toLocaleDateString()}</span>
                </div>
        `;
        
        if (event.extendedProps.time_range) {
            content += `
                <div>
                    <span class="font-medium text-gray-700">Time:</span>
                    <span class="text-gray-900">${event.extendedProps.time_range}</span>
                </div>
            `;
        }
        
        if (event.extendedProps.location) {
            content += `
                <div>
                    <span class="font-medium text-gray-700">Location:</span>
                    <span class="text-gray-900">${event.extendedProps.location}</span>
                </div>
            `;
        }
        
        if (event.extendedProps.description) {
            content += `
                <div>
                    <span class="font-medium text-gray-700">Description:</span>
                    <span class="text-gray-900">${event.extendedProps.description}</span>
                </div>
            `;
        }
        
        content += `
                <div>
                    <span class="font-medium text-gray-700">Type:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        ${event.extendedProps.type_label || event.extendedProps.type}
                    </span>
                </div>
            </div>
        `;
        
        modalContent.innerHTML = content;
        modal.classList.remove('hidden');
    }
    
    closeModal.addEventListener('click', function() {
        modal.classList.add('hidden');
    });
    
    viewFullDetails.addEventListener('click', function() {
        if (currentEvent && currentEvent.extendedProps.url) {
            window.location.href = currentEvent.extendedProps.url;
        }
    });
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
    
    // Initialize view buttons
    updateViewButtons('monthView');
});
</script>
@endpush 