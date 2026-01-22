@extends('student-portal.layout')

@section('title', 'Events')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="page-header-bg">
        <div class="page-header-overlay"></div>
    </div>
    <div class="container">
        <nav class="breadcrumb-nav">
            <a href="{{ route('portal.home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Events</span>
        </nav>
        <h1 class="page-title">Events</h1>
        <p class="page-subtitle">Discover upcoming activities and gatherings from student organizations</p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <form action="{{ route('portal.events') }}" method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group search-group">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search events..." value="{{ request('search') }}" class="filter-input">
                </div>
                
                <div class="filter-group">
                    <select name="status" class="filter-select">
                        <option value="all">All Events</option>
                        <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="past" {{ request('status') == 'past' ? 'selected' : '' }}>Past Events</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <select name="organization" class="filter-select">
                        <option value="all">All Organizations</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}" {{ request('organization') == $org->id ? 'selected' : '' }}>
                                {{ $org->abbreviation ?? $org->organization_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary filter-btn">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
                
                @if(request()->hasAny(['search', 'status', 'organization']))
                    <a href="{{ route('portal.events') }}" class="btn btn-outline clear-btn">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Events Grid -->
<section class="section">
    <div class="container">
        @if($events->count() > 0)
            <div class="results-info">
                <p>Showing {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} of {{ $events->total() }} events</p>
            </div>
            
            <div class="events-grid full">
                @foreach($events as $event)
                @php
                    $startDate = \Carbon\Carbon::parse($event->ev_start_date);
                    $endDate = \Carbon\Carbon::parse($event->ev_end_date);
                    $isUpcoming = $startDate->isFuture();
                    $isOngoing = $startDate->isPast() && $endDate->isFuture();
                    $isPast = $endDate->isPast();
                @endphp
                <div class="event-card {{ $isPast ? 'past' : '' }}">
                    <div class="event-date-badge {{ $isPast ? 'past' : ($isOngoing ? 'ongoing' : '') }}">
                        <span class="event-day">{{ $startDate->format('d') }}</span>
                        <span class="event-month">{{ $startDate->format('M') }}</span>
                        @if($isOngoing)
                            <span class="event-status-tag">Now</span>
                        @endif
                    </div>
                    <div class="event-card-content">
                        <div class="event-meta">
                            @if($event->organization)
                                <span class="event-org">
                                    <i class="fas fa-building"></i>
                                    {{ $event->organization->abbreviation ?? $event->organization->organization_name ?? 'Organization' }}
                                </span>
                            @endif
                            @if($isPast)
                                <span class="event-status past">Completed</span>
                            @elseif($isOngoing)
                                <span class="event-status ongoing">Ongoing</span>
                            @else
                                <span class="event-status upcoming">Upcoming</span>
                            @endif
                        </div>
                        <h3 class="event-title">{{ $event->ev_name }}</h3>
                        <p class="event-description">{{ \Illuminate\Support\Str::limit($event->ev_description, 120) }}</p>
                        <div class="event-details">
                            <span class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $event->ev_loc ?? 'TBA' }}
                            </span>
                            <span class="event-time">
                                <i class="fas fa-clock"></i>
                                @if($startDate->isSameDay($endDate))
                                    {{ $startDate->format('M d, Y') }}
                                @else
                                    {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}
                                @endif
                            </span>
                        </div>
                        @if(!empty($event->event_det_id))
                            <a href="{{ route('portal.events.show', $event->event_det_id) }}" class="event-link">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        @else
                            <span class="event-link disabled">View Details <i class="fas fa-arrow-right"></i></span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $events->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state large">
                <i class="fas fa-calendar-times"></i>
                <h3>No Events Found</h3>
                <p>We couldn't find any events matching your criteria. Try adjusting your filters.</p>
                <a href="{{ route('portal.events') }}" class="btn btn-primary">
                    <i class="fas fa-redo"></i>
                    Reset Filters
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
    .results-info {
        margin-bottom: 1.5rem;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
    
    .events-grid.full {
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    }
    
    .event-status {
        font-size: 0.7rem;
        padding: 3px 8px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .event-status.upcoming {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .event-status.ongoing {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .event-status.past {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .event-card.past {
        opacity: 0.85;
    }
    
    .event-date-badge.past {
        background: linear-gradient(135deg, #9ca3af, #6b7280);
    }
    
    .event-date-badge.ongoing {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        animation: pulse 2s infinite;
    }
    
    .event-status-tag {
        font-size: 0.6rem;
        background: rgba(255,255,255,0.2);
        padding: 2px 6px;
        border-radius: 4px;
        margin-top: 4px;
    }
    
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
        50% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
    }
</style>
@endpush
