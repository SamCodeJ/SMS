<div class="glass-effect rounded-2xl overflow-hidden shadow-2xl">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
        <h3 class="text-xl font-bold text-white">Weekly Schedule Grid</h3>
    </div>
    
    @if($timetableGrid->count() > 0)
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr>
                            <th class="border border-gray-300 bg-gray-50 p-3 text-left font-semibold text-gray-700">Time</th>
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayIndex => $dayName)
                                <th class="border border-gray-300 bg-gradient-to-r from-blue-50 to-indigo-50 p-3 text-center font-semibold text-gray-700">
                                    {{ $dayName }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timeSlots as $timeSlot)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="border border-gray-300 bg-gray-50 p-3 font-medium text-gray-700">
                                    {{ $timeSlot['start'] }} - {{ $timeSlot['end'] }}
                                </td>
                                @foreach(range(1, 7) as $dayIndex)
                                    <td class="border border-gray-300 p-2 min-h-[80px] w-[140px] align-top relative">
                                        @php
                                            $daySchedules = $timetableGrid->get($dayIndex, collect());
                                            $currentSlotSchedules = $daySchedules->filter(function($schedule) use ($timeSlot) {
                                                $startTime = \Carbon\Carbon::parse($schedule->start_time)->format('H:i');
                                                $endTime = \Carbon\Carbon::parse($schedule->end_time)->format('H:i');
                                                return $startTime >= $timeSlot['start'] && $endTime <= $timeSlot['end'];
                                            });
                                        @endphp
                                        
                                        @foreach($currentSlotSchedules as $schedule)
                                            <div class="timetable-entry mb-1" 
                                                 data-schedule-id="{{ $schedule->id }}"
                                                 onclick="viewScheduleDetails({{ $schedule->id }})"
                                                 title="Click to view details">
                                                <div class="text-xs font-semibold mb-1">{{ $schedule->subject->name ?? 'N/A' }}</div>
                                                <div class="text-xs">{{ $schedule->class->name ?? 'N/A' }} {{ $schedule->class->section ?? '' }}</div>
                                                <div class="text-xs opacity-90">{{ $schedule->teacher->user->name ?? 'N/A' }}</div>
                                                @if($schedule->room)
                                                    <div class="text-xs opacity-80">Room: {{ $schedule->room }}</div>
                                                @endif
                                                
                                                <!-- Quick action buttons -->
                                                <div class="hidden group-hover:flex absolute top-1 right-1 space-x-1">
                                                    <button onclick="editSchedule({{ $schedule->id }}); event.stopPropagation();" 
                                                            class="w-4 h-4 bg-white bg-opacity-80 rounded text-gray-600 hover:bg-opacity-100 flex items-center justify-center" 
                                                            title="Edit">
                                                        <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </button>
                                                    <button onclick="deleteSchedule({{ $schedule->id }}); event.stopPropagation();" 
                                                            class="w-4 h-4 bg-red-500 bg-opacity-80 rounded text-white hover:bg-opacity-100 flex items-center justify-center" 
                                                            title="Delete">
                                                        <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                        
                                        @if($currentSlotSchedules->isEmpty())
                                            <div class="w-full h-full min-h-[60px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs hover:border-indigo-300 hover:bg-indigo-50 transition-colors cursor-pointer"
                                                 onclick="createScheduleAtSlot('{{ $dayIndex }}', '{{ $timeSlot['start'] }}', '{{ $timeSlot['end'] }}')"
                                                 title="Click to add schedule">
                                                <div class="text-center">
                                                    <svg class="w-6 h-6 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                    <div>Add Class</div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Legend -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-gradient-to-r from-blue-500 to-purple-600 rounded"></div>
                        <span class="text-sm text-gray-600">Regular Classes</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-gradient-to-r from-red-500 to-pink-600 rounded border-2 border-red-300"></div>
                        <span class="text-sm text-gray-600">Conflicting Schedules</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 border-2 border-dashed border-gray-300 rounded"></div>
                        <span class="text-sm text-gray-600">Available Slots</span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <button onclick="printGrid()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        Print Schedule
                    </button>
                    <button onclick="exportGridToPDF()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        Export PDF
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="p-12 text-center">
            <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Schedules Found</h3>
            <p class="text-gray-500 mb-6">No timetable entries match the selected criteria.</p>
            <a href="{{ route('admin.timetables.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                Create First Schedule
            </a>
        </div>
    @endif
</div>

<!-- Schedule Details Modal -->
<div id="scheduleDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Schedule Details</h3>
                <button onclick="closeScheduleModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="scheduleDetailsContent" class="p-6">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<script>
function viewScheduleDetails(scheduleId) {
    // Load schedule details via AJAX
    fetch(`/admin/timetables/${scheduleId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('scheduleDetailsContent').innerHTML = `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Subject</label>
                        <p class="text-sm text-gray-900">${data.subject}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Class</label>
                        <p class="text-sm text-gray-900">${data.class}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teacher</label>
                        <p class="text-sm text-gray-900">${data.teacher}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Time</label>
                        <p class="text-sm text-gray-900">${data.time}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Room</label>
                        <p class="text-sm text-gray-900">${data.room || 'Not assigned'}</p>
                    </div>
                    <div class="flex space-x-2 pt-4">
                        <button onclick="editSchedule(${scheduleId})" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Edit
                        </button>
                        <button onclick="duplicateSchedule(${scheduleId})" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Duplicate
                        </button>
                        <button onclick="deleteSchedule(${scheduleId})" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>
            `;
            document.getElementById('scheduleDetailsModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading schedule details:', error);
        });
}

function closeScheduleModal() {
    document.getElementById('scheduleDetailsModal').classList.add('hidden');
}

function createScheduleAtSlot(dayOfWeek, startTime, endTime) {
    const params = new URLSearchParams({
        day_of_week: dayOfWeek,
        start_time: startTime,
        end_time: endTime
    });
    
    window.location.href = `/admin/timetables/create?${params.toString()}`;
}

function editSchedule(id) {
    window.location.href = `/admin/timetables/${id}/edit`;
}

function duplicateSchedule(id) {
    if (confirm('Create a duplicate of this schedule?')) {
        // Add duplication logic
        console.log('Duplicating schedule:', id);
    }
}

function deleteSchedule(id) {
    if (confirm('Are you sure you want to delete this schedule?')) {
        // Add delete logic
        console.log('Deleting schedule:', id);
    }
}

function printGrid() {
    window.print();
}

function exportGridToPDF() {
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

// Make timetable entries draggable for easy rescheduling
document.addEventListener('DOMContentLoaded', function() {
    // Add drag and drop functionality here if needed
    console.log('Grid view loaded');
});
</script>

<style>
.timetable-entry {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6px;
    margin: 1px 0;
    border-radius: 6px;
    font-size: 0.8em;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    cursor: pointer;
}

.timetable-entry:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.timetable-entry.group:hover .hidden {
    display: flex;
}

.conflict-entry {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border: 1px solid #fca5a5;
}
</style> 