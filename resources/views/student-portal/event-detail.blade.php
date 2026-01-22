@extends('student-portal.layout')

@section('title', $event->ev_name)

@section('content')
@php
    $startDate = \Carbon\Carbon::parse($event->ev_start_date);
    $endDate = \Carbon\Carbon::parse($event->ev_end_date);
    $isUpcoming = $startDate->isFuture();
    $isOngoing = $startDate->isPast() && $endDate->isFuture();
    $isPast = $endDate->isPast();
@endphp

<!-- Event Header -->
<section class="event-detail-header {{ $isPast ? 'past' : ($isOngoing ? 'ongoing' : 'upcoming') }}">
    <div class="event-detail-header-bg">
        <div class="event-detail-header-overlay"></div>
    </div>
    <div class="container">
        <nav class="breadcrumb-nav light">
            <a href="{{ route('portal.home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('portal.events') }}">Events</a>
            <i class="fas fa-chevron-right"></i>
            <span>{{ \Illuminate\Support\Str::limit($event->ev_name, 30) }}</span>
        </nav>
        
        <div class="event-detail-hero">
            <div class="event-detail-date">
                <span class="big-day">{{ $startDate->format('d') }}</span>
                <span class="big-month">{{ $startDate->format('M Y') }}</span>
                @if($isOngoing)
                    <span class="status-badge ongoing">Happening Now</span>
                @elseif($isPast)
                    <span class="status-badge past">Completed</span>
                @else
                    <span class="status-badge upcoming">Upcoming</span>
                @endif
            </div>
            <div class="event-detail-info">
                <div class="event-badges">
                    @if($event->organization)
                        <a href="{{ route('portal.organizations.show', $event->organization->id ?? $event->orgs_id) }}" class="badge org-badge">
                            <i class="fas fa-building"></i>
                            {{ $event->organization->abbreviation ?? $event->organization->organization_name ?? 'Organization' }}
                        </a>
                    @endif
                </div>
                <h1 class="event-detail-name">{{ $event->ev_name }}</h1>
                <div class="event-detail-meta">
                    <span class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $event->ev_loc ?? 'Location TBA' }}
                    </span>
                    <span class="meta-item">
                        <i class="fas fa-calendar"></i>
                        @if($startDate->isSameDay($endDate))
                            {{ $startDate->format('F d, Y') }}
                        @else
                            {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Details -->
<section class="section event-detail-section">
    <div class="container">
        <div class="event-detail-grid">
            <!-- Main Content -->
            <div class="event-detail-main">
                <!-- About the Event -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-info-circle"></i> About This Event</h2>
                    </div>
                    <div class="detail-card-body">
                        <div class="event-full-description">
                            {!! nl2br(e($event->ev_description ?? 'No description available for this event.')) !!}
                        </div>
                    </div>
                </div>

                <!-- SDG Alignment -->
                @if($event->ev_sdg_aligned && $event->selected_sdgs)
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-globe"></i> SDG Alignment</h2>
                    </div>
                    <div class="detail-card-body">
                        <p class="sdg-intro">This event is aligned with the following Sustainable Development Goals:</p>
                        <div class="sdg-tags">
                            @php
                                $sdgs = is_string($event->selected_sdgs) ? json_decode($event->selected_sdgs, true) : $event->selected_sdgs;
                            @endphp
                            @if($sdgs)
                                @foreach($sdgs as $sdg)
                                    <span class="sdg-tag sdg-{{ $sdg }}">SDG {{ $sdg }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Event Attendance -->
                @if($isOngoing || ($isUpcoming && $startDate->diffInDays(now()) <= 7))
                <div class="detail-card highlight">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-clipboard-check"></i> Event Attendance</h2>
                    </div>
                    <div class="detail-card-body">
                        <div class="attendance-cta">
                            <div class="attendance-info">
                                <i class="fas fa-qr-code"></i>
                                <div>
                                    <h4>Attending this event?</h4>
                                    <p>Mark your attendance and provide feedback after the event.</p>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary btn-lg attendance-btn" data-event-id="{{ $event->event_det_id }}">
                                <i class="fas fa-check-circle"></i>
                                Mark Attendance
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Related Events -->
                @if($relatedEvents->count() > 0)
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-calendar-alt"></i> More from {{ $event->organization->abbreviation ?? 'this Organization' }}</h2>
                    </div>
                    <div class="detail-card-body">
                        <div class="related-events-list">
                            @foreach($relatedEvents as $relEvent)
                            @php
                                $relStartDate = \Carbon\Carbon::parse($relEvent->ev_start_date);
                            @endphp
                            <div class="related-event-item">
                                <div class="related-event-date">
                                    <span class="day">{{ $relStartDate->format('d') }}</span>
                                    <span class="month">{{ $relStartDate->format('M') }}</span>
                                </div>
                                <div class="related-event-info">
                                    <h4>{{ $relEvent->ev_name }}</h4>
                                    <p>{{ \Illuminate\Support\Str::limit($relEvent->ev_description, 60) }}</p>
                                </div>
                                @if(!empty($relEvent->event_det_id))
                                    <a href="{{ route('portal.events.show', $relEvent->event_det_id) }}" class="related-event-link">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                @else
                                    <span class="related-event-link disabled"><i class="fas fa-arrow-right"></i></span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="event-detail-sidebar">
                <!-- Event Info Card -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-info"></i> Event Details</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <ul class="event-info-list">
                            <li>
                                <span class="label">Date</span>
                                <span class="value">
                                    @if($startDate->isSameDay($endDate))
                                        {{ $startDate->format('F d, Y') }}
                                    @else
                                        {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}
                                    @endif
                                </span>
                            </li>
                            <li>
                                <span class="label">Location</span>
                                <span class="value">{{ $event->ev_loc ?? 'TBA' }}</span>
                            </li>
                            <li>
                                <span class="label">Status</span>
                                <span class="value status {{ $isPast ? 'past' : ($isOngoing ? 'ongoing' : 'upcoming') }}">
                                    @if($isPast)
                                        Completed
                                    @elseif($isOngoing)
                                        Happening Now
                                    @else
                                        Upcoming
                                    @endif
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Organizer Card -->
                @if($event->organization)
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-users"></i> Organizer</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="organizer-info">
                            <div class="organizer-logo">
                                @if($event->organization->logo_path)
                                    <img src="{{ asset('storage/' . $event->organization->logo_path) }}" alt="{{ $event->organization->organization_name }}">
                                @else
                                    <div class="org-logo-placeholder small">
                                        <i class="fas fa-users"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="organizer-details">
                                <h4>{{ $event->organization->organization_name }}</h4>
                                @if($event->organization->abbreviation)
                                    <p class="abbrev">{{ $event->organization->abbreviation }}</p>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('portal.organizations.show', $event->organization->id) }}" class="btn btn-outline btn-block">
                            View Organization
                        </a>
                    </div>
                </div>
                @endif

                <!-- Countdown Card (for upcoming events) -->
                @if($isUpcoming)
                <div class="sidebar-card accent">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-hourglass-half"></i> Countdown</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="countdown" data-date="{{ $startDate->format('Y-m-d H:i:s') }}">
                            <div class="countdown-item">
                                <span class="countdown-number" id="countdown-days">--</span>
                                <span class="countdown-label">Days</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-number" id="countdown-hours">--</span>
                                <span class="countdown-label">Hours</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-number" id="countdown-mins">--</span>
                                <span class="countdown-label">Mins</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Share Card -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-share-alt"></i> Share Event</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($event->ev_name) }}" target="_blank" class="share-btn twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <button class="share-btn copy" onclick="copyEventLink()">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Back Button -->
<section class="section section-compact">
    <div class="container">
        <a href="{{ route('portal.events') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Back to Events
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Countdown Timer
    const countdownEl = document.querySelector('.countdown');
    if (countdownEl) {
        const targetDate = new Date(countdownEl.dataset.date).getTime();
        
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = targetDate - now;
            
            if (diff > 0) {
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                
                document.getElementById('countdown-days').textContent = days;
                document.getElementById('countdown-hours').textContent = hours;
                document.getElementById('countdown-mins').textContent = mins;
            } else {
                document.getElementById('countdown-days').textContent = '0';
                document.getElementById('countdown-hours').textContent = '0';
                document.getElementById('countdown-mins').textContent = '0';
            }
        }
        
        updateCountdown();
        setInterval(updateCountdown, 60000);
    }
    
    // Copy Event Link
    function copyEventLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const btn = document.querySelector('.share-btn.copy');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.classList.add('copied');
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('copied');
            }, 2000);
        });
    }
</script>
@endpush

@push('styles')
<style>
    .event-detail-header.ongoing .event-detail-header-overlay {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(29, 78, 216, 0.95));
    }
    
    .event-detail-header.past .event-detail-header-overlay {
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.9), rgba(75, 85, 99, 0.95));
    }
    
    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 10px;
    }
    
    .status-badge.upcoming {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }
    
    .status-badge.ongoing {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        animation: pulse-badge 2s infinite;
    }
    
    .status-badge.past {
        background: rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.8);
    }
    
    @keyframes pulse-badge {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .sdg-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .sdg-tag {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        background: var(--primary-light);
        color: var(--primary);
    }
    
    .detail-card.highlight {
        border: 2px solid var(--primary);
        background: linear-gradient(135deg, rgba(255, 122, 0, 0.05), rgba(255, 122, 0, 0.02));
    }
    
    .attendance-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    
    .attendance-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .attendance-info i {
        font-size: 2.5rem;
        color: var(--primary);
    }
    
    .attendance-info h4 {
        margin: 0 0 4px;
        font-size: 1.1rem;
    }
    
    .attendance-info p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
    
    .countdown {
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    
    .countdown-item {
        text-align: center;
    }
    
    .countdown-number {
        display: block;
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        line-height: 1;
    }
    
    .countdown-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        text-transform: uppercase;
    }
    
    .share-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    
    .share-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .share-btn.facebook { background: #1877f2; }
    .share-btn.twitter { background: #1da1f2; }
    .share-btn.copy { background: var(--text-secondary); }
    .share-btn.copy.copied { background: #10b981; }
    
    .share-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .event-info-list .value.status {
        font-weight: 600;
    }
    
    .event-info-list .value.status.upcoming { color: #10b981; }
    .event-info-list .value.status.ongoing { color: #3b82f6; }
    .event-info-list .value.status.past { color: #9ca3af; }
    
    @media (max-width: 768px) {
        .attendance-cta {
            flex-direction: column;
            text-align: center;
        }
        
        .attendance-info {
            flex-direction: column;
        }
    }
</style>
@endpush
