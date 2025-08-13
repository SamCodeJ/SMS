<div class="glass-effect rounded-2xl overflow-hidden shadow-2xl">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
        <h3 class="text-xl font-bold text-white">Schedule List</h3>
    </div>
    
    @if($timetables->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" onchange="toggleAllSelection()">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($timetables as $entry)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" value="{{ $entry->id }}" class="schedule-checkbox rounded border-gray-300 text-indigo-600 shadow-sm">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$entry->day_of_week] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($entry->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($entry->end_time)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold mr-3">
                                        {{ substr($entry->subject->name ?? 'N/A', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $entry->subject->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $entry->subject->code ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center text-white text-xs font-bold mr-3">
                                        {{ substr($entry->teacher->user->name ?? 'N/A', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $entry->teacher->user->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $entry->teacher->employee_id ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $entry->class->name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $entry->class->section ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $entry->room ?? 'Not assigned' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($entry->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button onclick="editSchedule({{ $entry->id }})" 
                                            class="text-indigo-600 hover:text-indigo-900 transition-colors" title="Edit">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="duplicateSchedule({{ $entry->id }})" 
                                            class="text-blue-600 hover:text-blue-900 transition-colors" title="Duplicate">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="deleteSchedule({{ $entry->id }})" 
                                            class="text-red-600 hover:text-red-900 transition-colors" title="Delete">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Bulk Actions -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500">Selected: <span id="selectedCount">0</span> items</span>
                    <div class="bulk-actions hidden space-x-2">
                        <button onclick="bulkDelete()" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition-colors">
                            Delete Selected
                        </button>
                        <button onclick="bulkToggleStatus()" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition-colors">
                            Toggle Status
                        </button>
                        <button onclick="bulkExport()" class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition-colors">
                            Export Selected
                        </button>
                    </div>
                </div>
                
                <div class="text-sm text-gray-500">
                    Showing {{ $timetables->count() }} of {{ $timetables->total() ?? $timetables->count() }} schedules
                </div>
            </div>
        </div>
        
        @if(method_exists($timetables, 'links'))
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $timetables->links() }}
            </div>
        @endif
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

<script>
function toggleAllSelection() {
    const checkboxes = document.querySelectorAll('.schedule-checkbox');
    const selectAll = event.target.checked;
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll;
    });
    
    updateSelectedCount();
}

function updateSelectedCount() {
    const selected = document.querySelectorAll('.schedule-checkbox:checked');
    const count = selected.length;
    
    document.getElementById('selectedCount').textContent = count;
    document.querySelector('.bulk-actions').classList.toggle('hidden', count === 0);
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

function bulkDelete() {
    const selected = document.querySelectorAll('.schedule-checkbox:checked');
    if (selected.length > 0 && confirm(`Delete ${selected.length} selected schedules?`)) {
        // Add bulk delete logic
        console.log('Bulk deleting schedules');
    }
}

function bulkToggleStatus() {
    const selected = document.querySelectorAll('.schedule-checkbox:checked');
    if (selected.length > 0) {
        // Add bulk status toggle logic
        console.log('Toggling status for selected schedules');
    }
}

function bulkExport() {
    const selectedTimetables = document.querySelectorAll('.schedule-checkbox:checked');
    
    if (selectedTimetables.length === 0) {
        alert('Please select timetables to export');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.timetables.export-selected") }}';
    form.target = '_blank';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    selectedTimetables.forEach(checkbox => {
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'timetable_ids[]';
        idInput.value = checkbox.value;
        form.appendChild(idInput);
    });
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.schedule-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
});
</script> 