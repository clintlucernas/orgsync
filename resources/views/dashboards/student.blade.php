@extends('layouts.app')

@section('title')
{{ $organization->abbreviation ?? 'Organization' }} Dashboard | OrgSync+
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary-color: #2c5282;
    --secondary-color: #ed8936;
    --accent-color: #38a169;
    --background-color: #f8fafc;
    --text-dark: #2d3748;
    --border-color: #e2e8f0;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border-color);
}

.navbar-brand {
    font-weight: 700;
    color: var(--primary-color) !important;
}

.main-container {
    margin-top: 2rem;
    margin-bottom: 2rem;
}

.dashboard-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
}

.welcome-banner {
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    color: white;
    padding: 2rem;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 2rem;
}

.welcome-banner h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-banner p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.org-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--secondary-color), #f093fb);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.2rem;
    color: white;
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.organization-info {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.stats-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-3px);
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.stats-label {
    font-size: 0.9rem;
    color: var(--text-dark);
    opacity: 0.8;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.feature-icon {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.feature-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: var(--text-dark);
}

.feature-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    border: none;
    border-radius: 8px;
    padding: 0.6rem 1.5rem;
    font-weight: 600;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.coming-soon-badge {
    background: linear-gradient(135deg, #ff7f2a 0%, #ff6b1a 100%);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    margin-top: 0.5rem;
}

.footer {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    border-top: 1px solid var(--border-color);
    padding: 1.5rem 0;
    margin-top: 3rem;
}
</style>
@endpush

@section('content')
<div class="main-container">
    <div class="container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h1>
                @if(isset($organizationData))
                    {{ $organizationData['name'] ?? 'Your Organization' }}
                @else
                    Your Organization
                @endif
                Dashboard
            </h1>
            <p>Manage your student organization activities, events, and members all in one place</p>
        </div>

        <!-- Organization Info -->
        @if(isset($organizationData) && $organizationData['logged_in'])
        <div class="organization-info">
            <div class="row align-items-center">
                <div class="col-md-1">
                    <div class="org-avatar">
                        {{ substr($organizationData['abbreviation'] ?? 'ORG', 0, 3) }}
                    </div>
                </div>
                <div class="col-md-7">
                    <h4 class="mb-1">{{ $organizationData['name'] ?? 'Organization Name' }}</h4>
                    <p class="mb-0 text-muted">
                        <strong>Abbreviation:</strong> {{ $organizationData['abbreviation'] ?? 'N/A' }}
                    </p>
                    @if(isset($organizationData['email']) && $organizationData['email'] !== 'N/A')
                    <p class="mb-0 text-muted">
                        <strong>Email:</strong> {{ $organizationData['email'] }}
                    </p>
                    @endif
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-success fs-6 mb-2">
                        <i class="fas fa-check-circle me-1"></i>
                        {{ ucfirst($organizationData['status'] ?? 'Active') }} Organization
                    </span>
                    @if(isset($organizationData['created_at']))
                    <p class="text-muted small mb-0">
                        <strong><i class="fas fa-calendar me-1"></i>Member Since:</strong> {{ date('F Y', strtotime($organizationData['created_at'])) }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
        @else
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Please log in to access your organization dashboard.
            <a href="http://localhost/accreditation-portal-laravel/public/portal" class="alert-link">Login here</a>
        </div>
        @endif

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Quick Stats -->
        @if(isset($organizationData) && $organizationData['logged_in'])
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Active Events</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">{{ $organizationData['officers_count'] ?? 0 }}</div>
                    <div class="stats-label">Officers</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Pending Reports</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Announcements</div>
                </div>
            </div>
        </div>
        @endif

        <!-- Features Grid -->
        <div class="row g-4 mb-5">
            <!-- Events Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="feature-title">Events Management</h3>
                    <p class="feature-description">
                        Create, schedule, and manage your organization's events and activities.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>

            <!-- Member Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="feature-title">Member Management</h3>
                    <p class="feature-description">
                        Manage your organization members, roles, and permissions.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>

            <!-- Reports & Analytics -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="feature-title">Reports & Analytics</h3>
                    <p class="feature-description">
                        Generate reports and view analytics about your organization's activities.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>

            <!-- Announcements -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="feature-title">Announcements</h3>
                    <p class="feature-description">
                        Post and manage announcements for your organization members.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>

            <!-- Financial Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3 class="feature-title">Financial Management</h3>
                    <p class="feature-description">
                        Track budgets, expenses, and financial reports for your organization.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>

            <!-- Document Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card dashboard-card">
                    <div class="feature-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h3 class="feature-title">Document Management</h3>
                    <p class="feature-description">
                        Store, organize, and share important organization documents.
                    </p>
                    <div class="coming-soon-badge">Coming Soon</div>
                </div>
            </div>
        </div>

        <!-- Getting Started Section -->
        <div class="dashboard-card mt-5">
            <div class="card-body p-4">
                <div class="text-center">
                    <h2 class="mb-4">
                        <i class="fas fa-rocket me-2 text-primary"></i>Welcome to Your Dashboard
                    </h2>
                    <p class="lead mb-4">
                        @if(isset($organizationData) && $organizationData['logged_in'])
                            You're all set up, {{ $organizationData['name'] ?? 'Organization' }}! Start exploring the features above to manage your organization effectively.
                        @else
                            This dashboard is ready for organization management. Please log in to access all features.
                        @endif
                    </p>
                    <div class="row g-3 justify-content-center">
                        <div class="col-auto">
                            <button class="btn btn-primary btn-lg">
                                <i class="fas fa-play me-2"></i>Get Started
                            </button>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-question-circle me-2"></i>Help & Support
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer mt-5">
    <div class="container">
        <p class="mb-0">
            <i class="fas fa-university me-2"></i>
            OrgSync+ Student Organization Dashboard
            @if(isset($organizationData))
                - {{ $organizationData['name'] ?? 'Organization' }}
            @endif
        </p>
        <small class="text-muted">CTU Main Campus | Student Affairs Services</small>
    </div>
</footer>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
    });

    console.log('🎉 Student Organization Dashboard Loaded!');
    @if(isset($organizationData))
    console.log('Organization: {{ $organizationData["name"] ?? "Unknown" }}');
    @endif
});

// Feature button handlers
document.addEventListener('DOMContentLoaded', function() {
    // Handle coming soon features
    const comingSoonCards = document.querySelectorAll('.coming-soon-badge');
    comingSoonCards.forEach(badge => {
        badge.parentElement.style.opacity = '0.8';
        badge.parentElement.addEventListener('click', function(e) {
            e.preventDefault();
            alert('This feature is coming soon! Stay tuned for updates.');
        });
    });
});
</script>
@endpush
