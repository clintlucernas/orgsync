@extends('student-portal.layout')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="portal-hero">
    <div class="hero-bg">
        <img src="{{ asset('images/SAS IMAGE 1.jpg') }}" alt="OrgSync+" class="hero-image">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
        <div class="hero-brand">
            <div class="emblem-circle">
                <img src="{{ asset('images/LOGO.png') }}" alt="OrgSync+ Logo">
            </div>
            <div class="brand-text">
                <h1 class="brand-title"><span class="org">Org</span><span class="sync">Sync+</span></h1>
            </div>
        </div>
        <p class="hero-subtitle">
            Your gateway to student organizations at Cebu Technological University Main Campus. 
            Discover, connect, and be part of an amazing community.
        </p>
        <div class="hero-actions">
            <a href="{{ route('portal.organizations') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-building"></i>
                Explore Organizations
            </a>
            <a href="{{ route('portal.events') }}" class="btn btn-outline-white btn-lg">
                <i class="fas fa-calendar-alt"></i>
                View Events
            </a>
        </div>
    </div>
    <div class="hero-scroll-indicator">
        <span>Scroll to explore</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-number" data-count="{{ $stats['total_organizations'] }}">{{ $stats['total_organizations'] }}</div>
                <div class="stat-label">Accredited Organizations</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number" data-count="{{ $stats['total_events'] }}">{{ $stats['total_events'] }}</div>
                <div class="stat-label">Total Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number" data-count="{{ $stats['upcoming_events'] }}">{{ $stats['upcoming_events'] }}</div>
                <div class="stat-label">Upcoming Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="stat-number" data-count="{{ $stats['active_announcements'] }}">{{ $stats['active_announcements'] }}</div>
                <div class="stat-label">Active Announcements</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Organizations Section -->
<section class="section organizations-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-star"></i>
                <span>Featured</span>
            </div>
            <h2 class="section-title">Accredited Organizations</h2>
            <p class="section-subtitle">Discover the vibrant student organizations at CTU Main Campus</p>
        </div>
        
        @if($featuredOrganizations->count() > 0)
        <div class="org-grid">
            @foreach($featuredOrganizations as $org)
            <div class="org-card">
                <div class="org-card-header">
                    <div class="org-logo">
                        @if($org->logo_path)
                            <img src="{{ asset('storage/' . $org->logo_path) }}" alt="{{ $org->organization_name }}">
                        @else
                            <div class="org-logo-placeholder">
                                <i class="fas fa-users"></i>
                            </div>
                        @endif
                    </div>
                    <div class="org-type-badge {{ strtolower($org->organization_type ?? 'unified') }}">
                        {{ ucfirst($org->organization_type ?? 'Organization') }}
                    </div>
                </div>
                <div class="org-card-body">
                    <h3 class="org-name">{{ $org->organization_name }}</h3>
                    @if($org->abbreviation)
                        <p class="org-abbrev">{{ $org->abbreviation }}</p>
                    @endif
                    @if($org->organization_college)
                        <p class="org-college">
                            <i class="fas fa-graduation-cap"></i>
                            {{ $org->organization_college }}
                        </p>
                    @endif
                    <p class="org-description">
                        {{ \Illuminate\Support\Str::limit($org->organization_description ?? 'A student organization at CTU Main Campus.', 100) }}
                    </p>
                </div>
                <div class="org-card-footer">
                    <a href="{{ route('portal.organizations.show', $org->id) }}" class="btn btn-view">
                        View Details
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="section-footer">
            <a href="{{ route('portal.organizations') }}" class="btn btn-primary">
                View All Organizations
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-building"></i>
            <h3>No Organizations Yet</h3>
            <p>Check back soon for accredited organizations.</p>
        </div>
        @endif
    </div>
</section>

<!-- Upcoming Events Section -->
<section class="section events-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-calendar-alt"></i>
                <span>What's Happening</span>
            </div>
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-subtitle">Don't miss out on exciting activities and gatherings</p>
        </div>
        
        @if($upcomingEvents->count() > 0)
        <div class="events-grid">
            @foreach($upcomingEvents as $event)
            <div class="event-card">
                <div class="event-date-badge">
                    <span class="event-day">{{ \Carbon\Carbon::parse($event->ev_start_date)->format('d') }}</span>
                    <span class="event-month">{{ \Carbon\Carbon::parse($event->ev_start_date)->format('M') }}</span>
                </div>
                <div class="event-card-content">
                    <div class="event-meta">
                        @if($event->organization)
                            <span class="event-org">
                                <i class="fas fa-building"></i>
                                {{ $event->organization->organization_name ?? $event->organization->abbreviation ?? 'Organization' }}
                            </span>
                        @endif
                    </div>
                    <h3 class="event-title">{{ $event->ev_name }}</h3>
                    <p class="event-description">{{ \Illuminate\Support\Str::limit($event->ev_description, 80) }}</p>
                    <div class="event-details">
                        <span class="event-location">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $event->ev_loc ?? 'TBA' }}
                        </span>
                        <span class="event-time">
                            <i class="fas fa-clock"></i>
                            {{ \Carbon\Carbon::parse($event->ev_start_date)->format('M d, Y') }}
                        </span>
                    </div>
                    @if(!empty($event->event_det_id))
                        <a href="{{ route('portal.events.show', $event->event_det_id) }}" class="event-link">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <span class="event-link disabled">Learn More <i class="fas fa-arrow-right"></i></span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="section-footer">
            <a href="{{ route('portal.events') }}" class="btn btn-primary">
                View All Events
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3>No Upcoming Events</h3>
            <p>Stay tuned for future events from student organizations.</p>
        </div>
        @endif
    </div>
</section>

<!-- Announcements Section -->
<section class="section announcements-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-bullhorn"></i>
                <span>Stay Updated</span>
            </div>
            <h2 class="section-title">Latest Announcements</h2>
            <p class="section-subtitle">Important news and updates from student organizations and SAS</p>
        </div>
        
        @if($announcements->count() > 0)
        <div class="announcements-list">
            @foreach($announcements as $announcement)
            <div class="announcement-card {{ $announcement->is_emergency ? 'emergency' : '' }}">
                @if($announcement->is_emergency)
                    <div class="pinned-badge emergency">
                        <i class="fas fa-exclamation-triangle"></i>
                        Emergency
                    </div>
                @endif
                <div class="announcement-header">
                    <div class="announcement-icon {{ $announcement->is_emergency ? 'emergency' : 'general' }}">
                        @if($announcement->is_emergency)
                            <i class="fas fa-exclamation-circle"></i>
                        @else
                            <i class="fas fa-bullhorn"></i>
                        @endif
                    </div>
                    <div class="announcement-meta">
                        <span class="announcement-type">{{ $announcement->is_emergency ? 'Emergency' : 'General' }}</span>
                        <span class="announcement-date">
                            {{ $announcement->published_at ? \Carbon\Carbon::parse($announcement->published_at)->diffForHumans() : 'Recently' }}
                        </span>
                    </div>
                </div>
                <h3 class="announcement-title">{{ $announcement->ANN_TITLE }}</h3>
                <p class="announcement-content">
                    {{ \Illuminate\Support\Str::limit($announcement->ANN_MESSAGE ?? '', 200) }}
                </p>
            </div>
            @endforeach
        </div>
        
        <div class="section-footer">
            <a href="{{ route('portal.announcements') }}" class="btn btn-primary">
                View All Announcements
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <h3>No Announcements</h3>
            <p>Check back later for updates and news.</p>
        </div>
        @endif
    </div>
</section>

<!-- About Preview Section -->
<section class="section about-preview-section">
    <div class="container">
        <div class="about-preview-grid">
            <div class="about-preview-content">
                <div class="section-badge">
                    <i class="fas fa-info-circle"></i>
                    <span>About</span>
                </div>
                <h2 class="section-title">What is OrgSync+?</h2>
                <p class="about-text">
                    OrgSync+ is a comprehensive digital platform designed to streamline the management and 
                    operations of student organizations at CTU Main Campus. From event management to 
                    accreditation tracking, OrgSync+ brings everything together in one seamless experience.
                </p>
                <ul class="about-features">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Discover and connect with accredited student organizations</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Stay updated on upcoming events and activities</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Easy event attendance and feedback submission</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Real-time announcements and notifications</span>
                    </li>
                </ul>
                <a href="{{ route('portal.about') }}" class="btn btn-primary">
                    Learn More About OrgSync+
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="about-preview-image">
                <div class="image-frame">
                    <img src="{{ asset('images/SAS IMAGE 3.jpg') }}" alt="OrgSync+ Preview" onerror="this.src='{{ asset('images/CTU_BG.jpg') }}'">
                    <div class="image-decoration"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Get Involved?</h2>
            <p>Join a student organization today and make your college experience unforgettable!</p>
            <div class="cta-actions">
                <a href="{{ route('portal.organizations') }}" class="btn btn-white btn-lg">
                    <i class="fas fa-search"></i>
                    Find an Organization
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-white btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    Organization Login
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Animate stats on scroll
    const observerOptions = {
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumbers = entry.target.querySelectorAll('.stat-number');
                statNumbers.forEach(stat => {
                    const target = parseInt(stat.getAttribute('data-count'));
                    animateNumber(stat, 0, target, 1500);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        observer.observe(statsSection);
    }

    function animateNumber(element, start, end, duration) {
        const range = end - start;
        const startTime = performance.now();
        
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeOut = 1 - Math.pow(1 - progress, 3);
            element.textContent = Math.floor(start + range * easeOut);
            
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }
        
        requestAnimationFrame(update);
    }
</script>
@endpush
