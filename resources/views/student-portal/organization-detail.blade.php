@extends('student-portal.layout')

@section('title', $organization->organization_name)

@section('content')
<!-- Organization Header -->
<section class="org-detail-header">
    <div class="org-detail-header-bg">
        <div class="org-detail-header-overlay"></div>
    </div>
    <div class="container">
        <nav class="breadcrumb-nav light">
            <a href="{{ route('portal.home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('portal.organizations') }}">Organizations</a>
            <i class="fas fa-chevron-right"></i>
            <span>{{ $organization->abbreviation ?? $organization->organization_name }}</span>
        </nav>
        
        <div class="org-detail-hero">
            <div class="org-detail-logo">
                @if($organization->logo_path)
                    <img src="{{ asset('storage/' . $organization->logo_path) }}" alt="{{ $organization->organization_name }}">
                @else
                    <div class="org-logo-placeholder large">
                        <i class="fas fa-users"></i>
                    </div>
                @endif
            </div>
            <div class="org-detail-info">
                <div class="org-badges">
                    <span class="badge accredited">
                        <i class="fas fa-certificate"></i>
                        Accredited
                    </span>
                    @if($organization->organization_type)
                        <span class="badge type {{ strtolower($organization->organization_type) }}">
                            {{ ucfirst($organization->organization_type) }}
                        </span>
                    @endif
                </div>
                <h1 class="org-detail-name">{{ $organization->organization_name }}</h1>
                @if($organization->abbreviation)
                    <p class="org-detail-abbrev">{{ $organization->abbreviation }}</p>
                @endif
                @if($organization->organization_college)
                    <p class="org-detail-college">
                        <i class="fas fa-graduation-cap"></i>
                        {{ $organization->organization_college }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Organization Details -->
<section class="section org-detail-section">
    <div class="container">
        <div class="org-detail-grid">
            <!-- Main Content -->
            <div class="org-detail-main">
                <!-- About -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-info-circle"></i> About</h2>
                    </div>
                    <div class="detail-card-body">
                        <p class="org-full-description">
                            {{ $organization->organization_description ?? 'This organization has not provided a description yet. Contact them for more information.' }}
                        </p>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-calendar-alt"></i> Upcoming Events</h2>
                        @if($upcomingEvents->count() > 0)
                            <a href="{{ route('portal.events', ['organization' => $organization->id]) }}" class="view-all-link">
                                View All <i class="fas fa-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                    <div class="detail-card-body">
                        @if($upcomingEvents->count() > 0)
                            <div class="mini-events-list">
                                @foreach($upcomingEvents as $event)
                                    <div class="mini-event-item">
                                        <div class="mini-event-date">
                                            <span class="day">{{ \Carbon\Carbon::parse($event->ev_start_date)->format('d') }}</span>
                                            <span class="month">{{ \Carbon\Carbon::parse($event->ev_start_date)->format('M') }}</span>
                                        </div>
                                        <div class="mini-event-info">
                                            <h4>{{ $event->ev_name }}</h4>
                                            <p>
                                                <i class="fas fa-map-marker-alt"></i>
                                                {{ $event->ev_loc ?? 'TBA' }}
                                            </p>
                                        </div>
                                        @if(!empty($event->event_det_id))
                                            <a href="{{ route('portal.events.show', $event->event_det_id) }}" class="mini-event-link">
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        @else
                                            <span class="mini-event-link disabled"><i class="fas fa-arrow-right"></i></span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state small">
                                <i class="fas fa-calendar-times"></i>
                                <p>No upcoming events scheduled</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Past Events -->
                @if($pastEvents->count() > 0)
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-history"></i> Past Events</h2>
                    </div>
                    <div class="detail-card-body">
                        <div class="mini-events-list past">
                            @foreach($pastEvents as $event)
                                <div class="mini-event-item">
                                    <div class="mini-event-date past">
                                        <span class="day">{{ \Carbon\Carbon::parse($event->ev_end_date)->format('d') }}</span>
                                        <span class="month">{{ \Carbon\Carbon::parse($event->ev_end_date)->format('M') }}</span>
                                    </div>
                                    <div class="mini-event-info">
                                        <h4>{{ $event->ev_name }}</h4>
                                        <p>
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ $event->ev_loc ?? 'TBA' }}
                                        </p>
                                    </div>
                                    <a href="{{ route('portal.events.show', $event->event_det_id) }}" class="mini-event-link">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Announcements -->
                @if($announcements->count() > 0)
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h2><i class="fas fa-bullhorn"></i> Announcements</h2>
                    </div>
                    <div class="detail-card-body">
                        <div class="mini-announcements-list">
                            @foreach($announcements as $announcement)
                                <div class="mini-announcement-item">
                                    <div class="mini-announcement-icon">
                                        <i class="fas fa-bullhorn"></i>
                                    </div>
                                    <div class="mini-announcement-info">
                                        <h4>{{ $announcement->title ?? $announcement->ANN_TITLE }}</h4>
                                        <p>{{ \Illuminate\Support\Str::limit($announcement->message ?? $announcement->ANN_MESSAGE ?? '', 100) }}</p>
                                        <span class="mini-announcement-date">
                                            {{ $announcement->published_at ? \Carbon\Carbon::parse($announcement->published_at)->diffForHumans() : 'Recently' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="org-detail-sidebar">
                <!-- Contact Info Card -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-address-card"></i> Contact Information</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <ul class="contact-list">
                            @if($organization->organization_email)
                                <li>
                                    <i class="fas fa-envelope"></i>
                                    <span>{{ $organization->organization_email }}</span>
                                </li>
                            @endif
                            @if($organization->facebook_account)
                                <li>
                                    <i class="fab fa-facebook"></i>
                                    <a href="{{ $organization->facebook_account }}" target="_blank" rel="noopener">
                                        Facebook Page
                                    </a>
                                </li>
                            @endif
                            @if($organization->contact_number)
                                <li>
                                    <i class="fas fa-phone"></i>
                                    <span>{{ $organization->contact_number }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Adviser Info Card -->
                @if($organization->adviser_name)
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-user-tie"></i> Adviser</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="adviser-info">
                            <div class="adviser-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="adviser-details">
                                <h4>{{ $organization->adviser_name }}</h4>
                                @if($organization->adviser_department)
                                    <p>{{ $organization->adviser_department }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Accreditation Info -->
                <div class="sidebar-card accent">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-certificate"></i> Accreditation</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="accreditation-info">
                            <div class="accred-badge">
                                <i class="fas fa-check-circle"></i>
                                <span>Fully Accredited</span>
                            </div>
                            @if($organization->final_approved_at)
                                <p class="accred-date">
                                    Since {{ \Carbon\Carbon::parse($organization->final_approved_at)->format('F Y') }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="quick-actions">
                            <a href="{{ route('portal.events', ['organization' => $organization->id]) }}" class="quick-action-btn">
                                <i class="fas fa-calendar-alt"></i>
                                View Events
                            </a>
                            @if($organization->organization_email)
                                <a href="mailto:{{ $organization->organization_email }}" class="quick-action-btn">
                                    <i class="fas fa-envelope"></i>
                                    Contact
                                </a>
                            @endif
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
        <a href="{{ route('portal.organizations') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Back to Organizations
        </a>
    </div>
</section>
@endsection
