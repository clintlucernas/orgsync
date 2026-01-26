<!-- Calendar Partial View - for AJAX loading in dashboards -->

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

<div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
    <div class="calendar-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2><i class="fas fa-calendar-alt"></i> Events Calendar</h2>
        </div>
    </div>

    <!-- Calendar Legend -->
    <div class="calendar-legend">
        <div class="calendar-legend-item">
            <span class="calendar-legend-color" style="background-color: #3788d8;"></span>
            <span class="calendar-legend-text">Approved Events</span>
        </div>
        <div class="calendar-legend-item">
            <span class="calendar-legend-color" style="background-color: #6c9bd1;"></span>
            <span class="calendar-legend-text">Pending/In Review</span>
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
    <div id="fullcalendar-widget" style="min-height: 600px; background: white;">
        <div style="text-align: center; padding: 60px 20px; color: #666;">
            <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
            <p style="margin-top: 15px;">Loading calendar...</p>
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

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">

<script>
(function() {
    console.log('Calendar partial script starting...');
    
    // Wait for DOM to be ready - important for AJAX-loaded content
    function initWhenReady() {
        var calendarEl = document.getElementById('fullcalendar-widget');
        if (!calendarEl) {
            console.log('Calendar element not found, retrying in 100ms...');
            setTimeout(initWhenReady, 100);
            return;
        }
        
        // Check if already initialized
        if (calendarEl.dataset.initialized === 'true') {
            console.log('Calendar already initialized');
            return;
        }
        
        console.log('Calendar element found, initializing...');
        calendarEl.dataset.initialized = 'true';
        
        var userRole = '<?php echo e(strtolower($userRole ?? "guest")); ?>';
        var canManageMeetings = ['sas', 'sas_admin', 'director', 'campus_director', 'admin'].indexOf(userRole) !== -1;
        
        function initCalendar() {
            console.log('FullCalendar library loaded, creating calendar...');
            // Clear loading indicator
            calendarEl.innerHTML = '';
            
            // Initialize FullCalendar
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                initialDate: new Date(),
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
                height: 'auto',
                contentHeight: 600,
                dayMaxEvents: 3,
                navLinks: true,
                nowIndicator: true,
                events: '/calendar/events<?php echo e(isset($college) && $college ? "?college=" . urlencode($college) : ""); ?>',
                eventClick: function(info) {
                    showEventDetails(info.event);
                },
                eventDidMount: function(info) {
                    info.el.setAttribute('title', info.event.title);
                },
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: 'short'
                },
                views: {
                    dayGridMonth: {
                        dayMaxEventRows: 3
                    },
                    timeGridWeek: {
                        slotMinTime: '07:00:00',
                        slotMaxTime: '22:00:00'
                    },
                    timeGridDay: {
                        slotMinTime: '07:00:00',
                        slotMaxTime: '22:00:00'
                    }
                }
            });
            
            calendar.render();
            console.log('Calendar rendered successfully');
            
            // Store calendar instance for external access
            window.dashboardCalendar = calendar;
        }
        
        function showEventDetails(event) {
            var props = event.extendedProps;
            var isMeeting = props.type === 'meeting';
            
            var detailsHTML = '<div class="mb-3"><strong><i class="fas fa-calendar"></i> Start:</strong> ' + formatDateTime(event.start) + '</div>' +
                '<div class="mb-3"><strong><i class="fas fa-calendar"></i> End:</strong> ' + formatDateTime(event.end) + '</div>';
            
            if (props.location) {
                detailsHTML += '<div class="mb-3"><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> ' + props.location + '</div>';
            }
            
            if (props.organization) {
                detailsHTML += '<div class="mb-3"><strong><i class="fas fa-users"></i> Organization:</strong> ' + props.organization + '</div>';
            }
            
            if (props.description) {
                detailsHTML += '<div class="mb-3"><strong><i class="fas fa-info-circle"></i> Description:</strong><br>' + props.description + '</div>';
            }

            if (props.status) {
                var statusColors = {
                    'approved': 'success', 'completed': 'success', 'ongoing': 'primary',
                    'pending': 'warning', 'submitted': 'info', 'rejected': 'danger', 'cancelled': 'secondary'
                };
                var statusColor = statusColors[props.status.toLowerCase()] || 'secondary';
                detailsHTML += '<div class="mb-3"><strong><i class="fas fa-flag"></i> Status:</strong> <span class="badge bg-' + statusColor + '">' + props.status + '</span></div>';
            }
            
            if (props.is_sdg_aligned) {
                detailsHTML += '<div class="mb-3"><span class="badge bg-success"><i class="fas fa-leaf"></i> SDG-Aligned</span></div>';
            }
            
            // Always use custom modal for consistent behavior across all dashboards
            // Remove any existing calendar modal first
            var existingModal = document.getElementById('calendarEventModal');
            if (existingModal) existingModal.remove();
            
            var modalHTML = '<div id="calendarEventModal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; display: flex; align-items: center; justify-content: center;" onclick="if(event.target === this) this.remove();">' +
                '<div style="background: white; border-radius: 12px; width: 90%; max-width: 500px; max-height: 85vh; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">' +
                    '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">' +
                        '<h5 style="margin: 0; font-size: 1.1rem;"><i class="fas fa-calendar-alt"></i> ' + event.title + '</h5>' +
                        '<button onclick="document.getElementById(\'calendarEventModal\').remove()" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 16px;">×</button>' +
                    '</div>' +
                    '<div style="padding: 20px; max-height: 60vh; overflow-y: auto;">' + detailsHTML + '</div>' +
                    '<div style="padding: 15px 20px; background: #f8f9fa; border-top: 1px solid #e9ecef; text-align: right;">' +
                        '<button onclick="document.getElementById(\'calendarEventModal\').remove()" style="padding: 8px 20px; background: #6c757d; color: white; border: none; border-radius: 6px; cursor: pointer;">Close</button>' +
                    '</div>' +
                '</div>' +
            '</div>';
            
            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }
        
        function formatDateTime(date) {
            if (!date) return 'N/A';
            return new Date(date).toLocaleString('en-US', {
                year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
        }
        
        // Load FullCalendar if not already loaded
        if (typeof FullCalendar !== 'undefined') {
            console.log('FullCalendar already loaded');
            initCalendar();
        } else {
            console.log('Loading FullCalendar from CDN...');
            var script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js';
            script.onload = function() {
                console.log('FullCalendar loaded from CDN');
                initCalendar();
            };
            script.onerror = function() {
                console.error('Failed to load FullCalendar from CDN');
                calendarEl.innerHTML = '<div style="text-align:center;padding:60px 20px;color:#dc3545;"><i class="fas fa-exclamation-triangle fa-3x" style="margin-bottom: 15px;"></i><h4>Failed to load calendar</h4><p>Please refresh the page.</p><button onclick="location.reload()" class="btn btn-primary mt-3"><i class="fas fa-sync-alt"></i> Refresh</button></div>';
            };
            document.head.appendChild(script);
        }
    }
    
    // Start initialization
    initWhenReady();
})();

// Additional safeguards for embedded meeting modal (prevent scheduling in the past)
(function() {
    // When add meeting button is used in embedded partial
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'addMeetingBtn') {
            const now = new Date();
            const nowLocal = new Date(now.getTime() - (now.getTimezoneOffset() * 60000)).toISOString().slice(0,16);
            const startEl = document.getElementById('meetingStart');
            const endEl = document.getElementById('meetingEnd');
            if (startEl) startEl.min = nowLocal;
            if (endEl) endEl.min = nowLocal;
        }
    });

    // Validate on submit for embedded form as well
    var mf = document.getElementById('meetingForm');
    if (mf) {
        mf.addEventListener('submit', function(e) {
            const startVal = document.getElementById('meetingStart').value;
            const endVal = document.getElementById('meetingEnd').value;
            if (!startVal || !endVal) {
                alert('Please provide both start and end date/time');
                e.preventDefault();
                return;
            }
            const startDate = new Date(startVal);
            const endDate = new Date(endVal);
            const now = new Date();
            if (startDate < now) {
                alert('Start date/time cannot be in the past');
                e.preventDefault();
                return;
            }
            if (endDate <= startDate) {
                alert('End date/time must be after start date/time');
                e.preventDefault();
                return;
            }
        });
    }
})();
</script><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/calendar/partial.blade.php ENDPATH**/ ?>