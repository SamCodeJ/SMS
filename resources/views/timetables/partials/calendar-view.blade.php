<div id="calendar" class="calendar-view"></div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.10/main.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.10/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/main.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        slotMinTime: '08:00:00',
        slotMaxTime: '18:00:00',
        weekends: true,
        editable: true,
        droppable: false,
        height: 'auto',
        events: function(fetchInfo, successCallback, failureCallback) {
            fetchTimetableEvents(successCallback, failureCallback);
        },
        eventClick: function(info) {
            showEventDetails(info.event);
        },
        eventDrop: function(info) {
            updateEventTime(info.event);
        },
        eventResize: function(info) {
            updateEventDuration(info.event);
        }
    });
    calendar.render();
});

function fetchTimetableEvents(successCallback, failureCallback) {
    const filter = document.getElementById('filterType').value;
    const filterId = document.getElementById('filterId').value;
    
    fetch(`/timetables/data?type=${filter}&id=${filterId}`)
        .then(response => response.json())
        .then(events => {
            const formattedEvents = events.map(event => ({
                id: event.id,
                title: event.subject.name,
                start: getEventDateTime(event.day_of_week, event.start_time),
                end: getEventDateTime(event.day_of_week, event.end_time),
                backgroundColor: event.color_code || '#3498db',
                borderColor: event.color_code || '#3498db',
                extendedProps: {
                    teacher: event.teacher.user.name,
                    class: event.class.name + ' ' + event.class.section,
                    room: event.room_number,
                    subject: event.subject.name
                }
            }));
            successCallback(formattedEvents);
        })
        .catch(error => {
            console.error('Error fetching events:', error);
            failureCallback(error);
        });
}

function getEventDateTime(dayOfWeek, time) {
    // Get current week's Monday
    const monday = getMonday();
    const eventDate = new Date(monday);
    eventDate.setDate(monday.getDate() + (dayOfWeek - 1));
    
    return eventDate.toISOString().split('T')[0] + 'T' + time + ':00';
}

function getMonday() {
    const today = new Date();
    const day = today.getDay();
    const diff = today.getDate() - day + (day === 0 ? -6 : 1);
    return new Date(today.setDate(diff));
}

function showEventDetails(event) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">${event.title}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Teacher:</strong> ${event.extendedProps.teacher}</p>
                    <p><strong>Class:</strong> ${event.extendedProps.class}</p>
                    <p><strong>Room:</strong> ${event.extendedProps.room || 'Not specified'}</p>
                    <p><strong>Time:</strong> ${event.start.toLocaleTimeString()} - ${event.end.toLocaleTimeString()}</p>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
    
    modal.addEventListener('hidden.bs.modal', function() {
        document.body.removeChild(modal);
    });
}

function updateEventTime(event) {
    // Handle event drop - update start time and day
    console.log('Event moved:', event);
    // Implement API call to update timetable entry
}

function updateEventDuration(event) {
    // Handle event resize - update duration
    console.log('Event resized:', event);
    // Implement API call to update timetable entry
}
</script>
@endpush 