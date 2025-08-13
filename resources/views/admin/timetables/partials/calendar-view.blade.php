<div class="glass-effect rounded-2xl overflow-hidden shadow-2xl">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-white">Calendar View</h3>
            <div class="flex items-center space-x-3">
                <button onclick="previousMonth()" class="text-white hover:text-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <span id="currentMonth" class="text-white font-semibold min-w-[120px] text-center">
                    {{ now()->format('F Y') }}
                </span>
                <button onclick="nextMonth()" class="text-white hover:text-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Calendar Grid -->
        <div class="grid grid-cols-7 gap-1 mb-4">
            <!-- Day Headers -->
            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                <div class="bg-gray-100 text-center py-3 font-semibold text-gray-700 rounded-lg">
                    {{ $day }}
                </div>
            @endforeach
            
            <!-- Calendar Days -->
            @php
                $startDate = now()->startOfMonth()->startOfWeek();
                $endDate = now()->endOfMonth()->endOfWeek();
                $currentDate = $startDate->copy();
            @endphp
            
            @while($currentDate <= $endDate)
                @php
                    $isCurrentMonth = $currentDate->month === now()->month;
                    $isToday = $currentDate->isToday();
                    $daySchedules = $timetables->filter(function($schedule) use ($currentDate) {
                        $scheduleDate = \Carbon\Carbon::parse($schedule->date ?? $currentDate);
                        return $scheduleDate->isSameDay($currentDate);
                    });
                @endphp
                
                <div class="min-h-[120px] border border-gray-200 rounded-lg p-2 
                    {{ $isCurrentMonth ? 'bg-white' : 'bg-gray-50' }}
                    {{ $isToday ? 'ring-2 ring-blue-500 bg-blue-50' : '' }}
                    hover:bg-gray-50 transition-colors cursor-pointer"
                    onclick="selectDate('{{ $currentDate->format('Y-m-d') }}')">
                    
                    <!-- Date Number -->
                    <div class="text-sm font-semibold mb-2 
                        {{ $isCurrentMonth ? 'text-gray-900' : 'text-gray-400' }}
                        {{ $isToday ? 'text-blue-600' : '' }}">
                        {{ $currentDate->day }}
                    </div>
                    
                    <!-- Schedule Events -->
                    <div class="space-y-1">
                        @foreach($daySchedules->take(3) as $schedule)
                            <div class="calendar-event bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs p-1 rounded cursor-pointer hover:from-blue-600 hover:to-indigo-700 transition-colors"
                                onclick="viewScheduleDetails({{ $schedule->id }}); event.stopPropagation();"
                                title="{{ $schedule->subject->name ?? 'N/A' }} - {{ $schedule->class->name ?? 'N/A' }}">
                                <div class="truncate font-medium">{{ $schedule->subject->name ?? 'N/A' }}</div>
                                <div class="truncate text-xs opacity-90">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ $schedule->class->name ?? 'N/A' }}
                                </div>
                            </div>
                        @endforeach
                        
                        @if($daySchedules->count() > 3)
                            <div class="text-xs text-gray-500 text-center py-1">
                                +{{ $daySchedules->count() - 3 }} more
                            </div>
                        @endif
                        
                        @if($daySchedules->isEmpty() && $isCurrentMonth)
                            <div class="text-center py-4">
                                <button onclick="createScheduleForDate('{{ $currentDate->format('Y-m-d') }}'); event.stopPropagation();"
                                        class="text-gray-400 hover:text-indigo-600 transition-colors"
                                        title="Add schedule for this date">
                                    <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                @php $currentDate->addDay(); @endphp
            @endwhile
        </div>
        
        <!-- Calendar Controls -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-4">
                <button onclick="goToToday()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors text-sm">
                    Today
                </button>
                <div class="flex items-center space-x-2">
                    <label class="text-sm font-medium text-gray-700">View:</label>
                    <select onchange="changeCalendarView(this.value)" class="border border-gray-300 rounded px-2 py-1 text-sm">
                        <option value="month">Month</option>
                        <option value="week">Week</option>
                        <option value="day">Day</option>
                    </select>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="text-sm text-gray-600">
                    Showing {{ $timetables->count() }} schedules
                </div>
                <button onclick="refreshCalendar()" class="text-indigo-600 hover:text-indigo-800 transition-colors" title="Refresh">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>
                <button onclick="exportCalendarToPDF()" class="text-indigo-600 hover:text-indigo-800 transition-colors" title="Export PDF">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Event Details Sidebar -->
<div id="eventDetailsSidebar" class="fixed top-0 right-0 h-full w-96 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50 hidden">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Schedule Details</h3>
            <button onclick="closeEventSidebar()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <div id="eventDetailsContent" class="p-6">
        <!-- Content will be loaded dynamically -->
    </div>
</div>

<script>
let currentViewDate = new Date();
let currentView = 'month';

function selectDate(date) {
    // Handle date selection
    console.log('Selected date:', date);
    loadSchedulesForDate(date);
}

function createScheduleForDate(date) {
    const params = new URLSearchParams({
        date: date
    });
    
    window.location.href = `/admin/timetables/create?${params.toString()}`;
}

function previousMonth() {
    currentViewDate.setMonth(currentViewDate.getMonth() - 1);
    updateCalendarDisplay();
}

function nextMonth() {
    currentViewDate.setMonth(currentViewDate.getMonth() + 1);
    updateCalendarDisplay();
}

function goToToday() {
    currentViewDate = new Date();
    updateCalendarDisplay();
}

function changeCalendarView(view) {
    currentView = view;
    updateCalendarDisplay();
}

function updateCalendarDisplay() {
    // Update calendar display based on current date and view
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    
    document.getElementById('currentMonth').textContent = 
        `${monthNames[currentViewDate.getMonth()]} ${currentViewDate.getFullYear()}`;
    
    // Reload the calendar with new date
    location.reload(); // Simple reload for now, could be made more sophisticated with AJAX
}

function loadSchedulesForDate(date) {
    // Load schedules for specific date via AJAX
    fetch(`/admin/timetables/date/${date}`)
        .then(response => response.json())
        .then(data => {
            showEventSidebar(data);
        })
        .catch(error => {
            console.error('Error loading schedules:', error);
        });
}

function showEventSidebar(schedules) {
    const content = schedules.map(schedule => `
        <div class="border border-gray-200 rounded-lg p-4 mb-4">
            <div class="flex items-center justify-between mb-2">
                <h4 class="font-semibold text-gray-900">${schedule.subject}</h4>
                <span class="text-sm text-gray-500">${schedule.time}</span>
            </div>
            <div class="text-sm text-gray-600 mb-2">
                <div>Class: ${schedule.class}</div>
                <div>Teacher: ${schedule.teacher}</div>
                <div>Room: ${schedule.room || 'Not assigned'}</div>
            </div>
            <div class="flex space-x-2">
                <button onclick="editSchedule(${schedule.id})" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                    Edit
                </button>
                <button onclick="deleteSchedule(${schedule.id})" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                    Delete
                </button>
            </div>
        </div>
    `).join('');
    
    document.getElementById('eventDetailsContent').innerHTML = content || '<p class="text-gray-500">No schedules for this date.</p>';
    document.getElementById('eventDetailsSidebar').classList.remove('hidden');
    document.getElementById('eventDetailsSidebar').classList.remove('translate-x-full');
}

function closeEventSidebar() {
    document.getElementById('eventDetailsSidebar').classList.add('translate-x-full');
    setTimeout(() => {
        document.getElementById('eventDetailsSidebar').classList.add('hidden');
    }, 300);
}

function refreshCalendar() {
    location.reload();
}

function exportCalendarToPDF() {
    // Get current filters
    const teacherFilter = document.getElementById('teacherFilter')?.value || '';
    const classFilter = document.getElementById('classFilter')?.value || '';
    const subjectFilter = document.getElementById('subjectFilter')?.value || '';
    
    // Build URL with filters
    const url = new URL('{{ route("admin.timetables.export-pdf") }}', window.location.origin);
    if (teacherFilter) url.searchParams.set('teacher_id', teacherFilter);
    if (classFilter) url.searchParams.set('class_id', classFilter);
    if (subjectFilter) url.searchParams.set('subject_id', subjectFilter);
    
    window.open(url.toString(), '_blank');
}

// Initialize calendar
document.addEventListener('DOMContentLoaded', function() {
    console.log('Calendar view loaded');
});
</script>

<style>
.calendar-event {
    font-size: 0.7rem;
    line-height: 1.2;
}

.calendar-event:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

#eventDetailsSidebar {
    box-shadow: -10px 0 25px rgba(0,0,0,0.1);
}
</style> 