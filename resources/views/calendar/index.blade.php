@extends('layouts.app')

@section('title', 'Events Calendar')

@push('styles')
<style>
/* FullCalendar Custom Styling */
#fullcalendar-widget {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
}

#fullcalendar-widget .fc {
    background: white;
}

#fullcalendar-widget .fc-toolbar-title {
    font-size: 1.5rem !important;
    font-weight: 600;
    color: #333;
}

#fullcalendar-widget .fc-button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
    transition: all 0.2s ease;
}

#fullcalendar-widget .fc-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
}

#fullcalendar-widget .fc-button-active {
    background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%) !important;
}

#fullcalendar-widget .fc-day-today {
    background: rgba(102, 126, 234, 0.1) !important;
}

#fullcalendar-widget .fc-daygrid-day-number {
    font-weight: 500;
    color: #333;
    padding: 8px;
}

#fullcalendar-widget .fc-col-header-cell-cushion {
    font-weight: 600;
    color: #555;
    padding: 10px 0;
}

#fullcalendar-widget .fc-daygrid-day {
    min-height: 100px;
}

#fullcalendar-widget .fc-event {
    border-radius: 4px;
    padding: 2px 6px;
    font-size: 12px;
    font-weight: 500;
    border: none !important;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

#fullcalendar-widget .fc-event:hover {
    transform: scale(1.02);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

#fullcalendar-widget .fc-daygrid-event-dot {
    display: none;
}

#fullcalendar-widget .fc-h-event {
    background: #3788d8;
}

#fullcalendar-widget .fc-daygrid-more-link {
    color: #667eea;
    font-weight: 600;
}

#fullcalendar-widget .fc-popover {
    border-radius: 8px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}

#fullcalendar-widget .fc-popover-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 8px 8px 0 0;
}

/* Calendar header styling */
.calendar-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 25px;
    border-radius: 12px 12px 0 0;
    margin: -25px -25px 20px -25px;
}

.calendar-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.calendar-legend {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}

.calendar-legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.calendar-legend-color {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    display: inline-block;
}

.calendar-legend-text {
    font-size: 13px;
    color: #666;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="padding: 20px;">
    <div class="row">
        <div class="col-12">
            <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="calendar-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h2><i class="fas fa-calendar-alt"></i> Events Calendar</h2>
                        
                        @if(in_array(strtolower($userRole ?? 'guest'), ['sas', 'sas_admin', 'director', 'campus_director', 'admin']))
                        <button class="btn btn-light" id="addMeetingBtn" style="border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-plus"></i> Add Meeting
                        </button>
                        @endif
                    </div>
                </div>

                <!-- Calendar Legend -->
                <div class="calendar-legend">
                    <div class="calendar-legend-item">
                        <span class="calendar-legend-color" style="background-color: #3788d8;"></span>
                        <span class="calendar-legend-text">Organization Events</span>
                    </div>
                    <div class="calendar-legend-item">
                        <span class="calendar-legend-color" style="background-color: #28a745;"></span>
                        <span class="calendar-legend-text">SDG-Aligned Events</span>
                    </div>
                    <div class="calendar-legend-item">
                        <span class="calendar-legend-color" style="background-color: #dc3545;"></span>
                        <span class="calendar-legend-text">SAS Meetings</span>
                    </div>
                </div>

                <!-- Calendar Container -->
                <div id="fullcalendar-widget" style="min-height: 600px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Meeting Modal -->
<div class="modal fade" id="meetingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meetingModalTitle">Add Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="meetingForm">
                <div class="modal-body">
                    <input type="hidden" id="meetingId">
                    
                    <div class="mb-3">
                        <label for="meetingTitle" class="form-label">Meeting Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="meetingTitle" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meetingStart" class="form-label">Start Date & Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="meetingStart" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meetingEnd" class="form-label">End Date & Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="meetingEnd" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meetingLocation" class="form-label">Location</label>
                        <input type="text" class="form-control" id="meetingLocation">
                    </div>
                    
                    <div class="mb-3">
                        <label for="meetingDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="meetingDescription" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Meeting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventDetailsTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="eventDetailsBody">
                <!-- Event details will be populated here -->
            </div>
            <div class="modal-footer" id="eventDetailsFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('fullcalendar-widget');
    const userRole = '{{ strtolower($userRole ?? "guest") }}';
    const canManageMeetings = ['sas', 'sas_admin', 'director', 'campus_director', 'admin'].includes(userRole);
    
    // Initialize FullCalendar with enhanced settings
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        buttonText: {
            today: 'Today',
            month: 'Month',
            week: 'Week',
            day: 'Day',
            list: 'List'
        },
        themeSystem: 'standard',
        editable: false,
        selectable: true,
        selectMirror: true,
        dayMaxEvents: 3,
        weekNumbers: false,
        navLinks: true,
        nowIndicator: true,
        aspectRatio: 1.8,
        expandRows: true,
        stickyHeaderDates: true,
        handleWindowResize: true,
        events: {
            url: '{{ route("calendar.events") }}',
            failure: function() {
                console.error('Failed to fetch calendar events');
            }
        },
        eventDisplay: 'block',
        eventClick: function(info) {
            showEventDetails(info.event);
        },
        eventDidMount: function(info) {
            // Add tooltip with event title
            info.el.setAttribute('title', info.event.title);
        },
        height: 'auto',
        contentHeight: 650,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
        },
        dayHeaderFormat: {
            weekday: 'short'
        },
        views: {
            dayGridMonth: {
                dayMaxEventRows: 3,
                moreLinkContent: function(args) {
                    return '+' + args.num + ' more';
                }
            },
            timeGridWeek: {
                slotMinTime: '07:00:00',
                slotMaxTime: '22:00:00'
            },
            timeGridDay: {
                slotMinTime: '07:00:00',
                slotMaxTime: '22:00:00'
            }
        },
        loading: function(isLoading) {
            if (isLoading) {
                calendarEl.style.opacity = '0.6';
            } else {
                calendarEl.style.opacity = '1';
            }
        }
    });
    
    calendar.render();
    
    // Show event details
    function showEventDetails(event) {
        const props = event.extendedProps;
        const isMeeting = props.type === 'meeting';
        
        document.getElementById('eventDetailsTitle').textContent = event.title;
        
        let detailsHTML = `
            <div class="mb-3">
                <strong><i class="fas fa-calendar"></i> Start:</strong> ${formatDateTime(event.start)}
            </div>
            <div class="mb-3">
                <strong><i class="fas fa-calendar"></i> End:</strong> ${formatDateTime(event.end)}
            </div>
        `;
        
        if (props.location) {
            detailsHTML += `
                <div class="mb-3">
                    <strong><i class="fas fa-map-marker-alt"></i> Location:</strong> ${props.location}
                </div>
            `;
        }
        
        if (props.organization) {
            detailsHTML += `
                <div class="mb-3">
                    <strong><i class="fas fa-users"></i> Organization:</strong> ${props.organization}
                </div>
            `;
        }
        
        if (props.description) {
            detailsHTML += `
                <div class="mb-3">
                    <strong><i class="fas fa-info-circle"></i> Description:</strong><br>
                    ${props.description}
                </div>
            `;
        }
        
        if (props.is_sdg_aligned) {
            detailsHTML += `
                <div class="mb-3">
                    <span class="badge bg-success"><i class="fas fa-leaf"></i> SDG-Aligned</span>
                </div>
            `;
        }
        
        document.getElementById('eventDetailsBody').innerHTML = detailsHTML;
        
        // Add edit/delete buttons for SAS meetings
        const footer = document.getElementById('eventDetailsFooter');
        if (isMeeting && canManageMeetings) {
            footer.innerHTML = `
                <button type="button" class="btn btn-danger" onclick="deleteMeeting('${event.id}')">
                    <i class="fas fa-trash"></i> Delete
                </button>
                <button type="button" class="btn btn-primary" onclick="editMeeting('${event.id}', '${event.title}', '${event.start.toISOString()}', '${event.end.toISOString()}', '${props.location || ''}', '${props.description || ''}')">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            `;
        } else {
            footer.innerHTML = `
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            `;
        }
        
        new bootstrap.Modal(document.getElementById('eventDetailsModal')).show();
    }
    
    // Format date time
    function formatDateTime(date) {
        if (!date) return 'N/A';
        return new Date(date).toLocaleString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    // Add Meeting Button
    if (canManageMeetings && document.getElementById('addMeetingBtn')) {
        document.getElementById('addMeetingBtn').addEventListener('click', function() {
            document.getElementById('meetingModalTitle').textContent = 'Add Meeting';
            document.getElementById('meetingForm').reset();
            document.getElementById('meetingId').value = '';

            // Set minimum selectable datetime to now (in local format for datetime-local input)
            const now = new Date();
            const nowLocal = new Date(now.getTime() - (now.getTimezoneOffset() * 60000)).toISOString().slice(0,16);
            const startEl = document.getElementById('meetingStart');
            const endEl = document.getElementById('meetingEnd');
            if (startEl) startEl.min = nowLocal;
            if (endEl) endEl.min = nowLocal;

            new bootstrap.Modal(document.getElementById('meetingModal')).show();
        });
    }
    
    // Meeting Form Submit
    document.getElementById('meetingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const meetingId = document.getElementById('meetingId').value;
        const url = meetingId ? `/calendar/meetings/${meetingId}` : '{{ route("calendar.meetings.store") }}';
        const method = meetingId ? 'PUT' : 'POST';

        const startVal = document.getElementById('meetingStart').value;
        const endVal = document.getElementById('meetingEnd').value;

        // Client-side validation: start must not be in the past and end must be after start
        if (!startVal || !endVal) {
            alert('Please provide both start and end date/time');
            return;
        }
        const startDate = new Date(startVal);
        const endDate = new Date(endVal);
        const now = new Date();
        if (startDate < now) {
            alert('Start date/time cannot be in the past');
            return;
        }
        if (endDate <= startDate) {
            alert('End date/time must be after start date/time');
            return;
        }
        
        const data = {
            title: document.getElementById('meetingTitle').value,
            start: document.getElementById('meetingStart').value,
            end: document.getElementById('meetingEnd').value,
            location: document.getElementById('meetingLocation').value,
            description: document.getElementById('meetingDescription').value,
            _token: '{{ csrf_token() }}'
        };
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('meetingModal')).hide();
                calendar.refetchEvents();
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while saving the meeting');
        });
    });
    
    // Edit Meeting
    window.editMeeting = function(id, title, start, end, location, description) {
        document.getElementById('meetingModalTitle').textContent = 'Edit Meeting';
        document.getElementById('meetingId').value = id;
        document.getElementById('meetingTitle').value = title;
        document.getElementById('meetingStart').value = start.substring(0, 16);
        document.getElementById('meetingEnd').value = end.substring(0, 16);
        document.getElementById('meetingLocation').value = location;
        document.getElementById('meetingDescription').value = description;
        
        bootstrap.Modal.getInstance(document.getElementById('eventDetailsModal')).hide();
        new bootstrap.Modal(document.getElementById('meetingModal')).show();
    };
    
    // Delete Meeting
    window.deleteMeeting = function(id) {
        if (!confirm('Are you sure you want to delete this meeting?')) return;
        
        fetch(`/calendar/meetings/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('eventDetailsModal')).hide();
                calendar.refetchEvents();
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the meeting');
        });
    };
});
</script>
@endpush
@endsection
