{{-- Approved Events List Component for All Dashboards --}}
{{-- Include this partial in any dashboard to display fully approved events --}}

@props([
    'title' => 'Approved Events',
    'limit' => 10,
    'showFilters' => true,
    'cardClass' => 'shadow-sm'
])

<div class="card {{ $cardClass }} mb-4" id="approved-events-widget">
    <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
        <h6 class="mb-0">
            <i class="fas fa-calendar-check me-2"></i>{{ $title }}
        </h6>
        @if($showFilters)
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item filter-events" href="#" data-filter="all">All Events</a></li>
                <li><a class="dropdown-item filter-events" href="#" data-filter="upcoming">Upcoming</a></li>
                <li><a class="dropdown-item filter-events" href="#" data-filter="ongoing">Ongoing</a></li>
                <li><a class="dropdown-item filter-events" href="#" data-filter="completed">Completed</a></li>
            </ul>
        </div>
        @endif
    </div>
    <div class="card-body p-0">
        <div id="approved-events-content">
            <div class="text-center py-4">
                <div class="spinner-border spinner-border-sm text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="ms-2">Loading approved events...</span>
            </div>
        </div>
    </div>
    <div class="card-footer bg-light text-end">
        <a href="{{ route('sas.events-hub.index', ['status' => 'APPROVED']) }}" class="btn btn-sm btn-outline-success">
            View All <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadApprovedEvents('all');

    // Filter click handlers
    document.querySelectorAll('.filter-events').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const filter = this.dataset.filter;
            loadApprovedEvents(filter);
        });
    });
});

async function loadApprovedEvents(filter = 'all') {
    const container = document.getElementById('approved-events-content');
    
    container.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border spinner-border-sm text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <span class="ms-2">Loading events...</span>
        </div>
    `;

    try {
        let url = '/events/approved?limit={{ $limit }}';
        if (filter === 'upcoming') {
            url += '&upcoming_only=1';
        }

        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (result.success && result.events) {
            renderApprovedEvents(result.events, filter);
        } else {
            showNoEvents();
        }
    } catch (error) {
        console.error('Error loading approved events:', error);
        showError();
    }
}

function renderApprovedEvents(events, filter) {
    const container = document.getElementById('approved-events-content');
    
    // Filter events based on selection
    const now = new Date();
    let filteredEvents = events;
    
    if (filter === 'upcoming') {
        filteredEvents = events.filter(e => new Date(e.start_date) > now);
    } else if (filter === 'ongoing') {
        filteredEvents = events.filter(e => {
            const start = new Date(e.start_date);
            const end = new Date(e.end_date);
            return start <= now && end >= now;
        });
    } else if (filter === 'completed') {
        filteredEvents = events.filter(e => new Date(e.end_date) < now);
    }

    if (filteredEvents.length === 0) {
        showNoEvents();
        return;
    }

    let html = '<div class="list-group list-group-flush">';

    filteredEvents.forEach(event => {
        const startDate = formatEventDate(event.start_date);
        const status = getEventTimeStatus(event.start_date, event.end_date);
        
        html += `
            <a href="/sas/events-hub/${event.event_id}" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">${escapeHtml(event.event_name)}</h6>
                        <p class="mb-1 small text-muted">
                            <i class="fas fa-users me-1"></i>${escapeHtml(event.organization_name)}
                            ${event.organization_college ? `<span class="ms-2"><i class="fas fa-school me-1"></i>${escapeHtml(event.organization_college)}</span>` : ''}
                        </p>
                        <p class="mb-0 small">
                            <i class="fas fa-calendar me-1 text-success"></i>${startDate}
                            ${event.location ? `<span class="ms-2"><i class="fas fa-map-marker-alt me-1"></i>${escapeHtml(event.location)}</span>` : ''}
                        </p>
                    </div>
                    <div class="text-end">
                        <span class="badge ${status.badgeClass}">${status.label}</span>
                        <div class="mt-1">
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i>Approved
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        `;
    });

    html += '</div>';
    container.innerHTML = html;
}

function getEventTimeStatus(startDate, endDate) {
    const now = new Date();
    const start = new Date(startDate);
    const end = new Date(endDate);

    if (end < now) {
        return { label: 'Completed', badgeClass: 'bg-secondary' };
    } else if (start > now) {
        return { label: 'Upcoming', badgeClass: 'bg-info' };
    } else {
        return { label: 'Ongoing', badgeClass: 'bg-primary' };
    }
}

function formatEventDate(dateString) {
    const options = { month: 'short', day: 'numeric', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showNoEvents() {
    document.getElementById('approved-events-content').innerHTML = `
        <div class="text-center py-4 text-muted">
            <i class="fas fa-calendar-times fa-3x mb-3 opacity-50"></i>
            <p class="mb-0">No approved events found</p>
        </div>
    `;
}

function showError() {
    document.getElementById('approved-events-content').innerHTML = `
        <div class="text-center py-4 text-danger">
            <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
            <p class="mb-0">Unable to load events</p>
        </div>
    `;
}
</script>

<style>
#approved-events-widget .list-group-item {
    border-left: 3px solid transparent;
    transition: all 0.2s ease;
}

#approved-events-widget .list-group-item:hover {
    border-left-color: #198754;
    background-color: #f8f9fa;
}

#approved-events-widget .list-group-item h6 {
    color: #198754;
}

#approved-events-widget .list-group-item:hover h6 {
    color: #146c43;
}
</style>
