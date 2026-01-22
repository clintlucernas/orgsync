{{-- Student Organization Sidebar --}}
<aside class="org-sidebar" id="orgSidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="true">
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
            <span class="menu-label">MENU</span>
        </button>
    </div>

    @php
        $isFullyAccredited = isset($organization) && (
            ($organization->status === 'approved') ||
            ($organization->status === 'accredited') ||
            (isset($organization->orgs_founded_year) && $organization->orgs_founded_year) ||
            (isset($organization->cd_approval_status) && $organization->cd_approval_status === 'approved')
        );

        $hasLimitedAccess = isset($organization) && (($organization->sas_approval_status ?? false) === 'approved' || session('organization_logged_in'));
    @endphp

    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('dashboard.student-organization') }}" class="nav-link {{ request()->routeIs('dashboard.student-organization') && !request()->has('section') ? 'active' : '' }}" data-section="home">
                    <i class="nav-icon fas fa-home"></i>
                    <span class="nav-text">Home</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard.student-organization') }}?section=announcement" class="nav-link {{ request()->get('section') === 'announcement' ? 'active' : '' }}" data-section="announcement">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span class="nav-text">Announcement</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard.student-organization') }}?section=calendar" class="nav-link {{ request()->get('section') === 'calendar' ? 'active' : '' }}" data-section="calendar">
                    <i class="nav-icon fas fa-calendar-alt"></i>
                    <span class="nav-text">Calendar</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard.student-organization') }}?section=leaderboard" class="nav-link {{ request()->get('section') === 'leaderboard' ? 'active' : '' }}" data-section="leaderboard">
                    <i class="nav-icon fas fa-trophy"></i>
                    <span class="nav-text">Leaderboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('organization.events.index') }}" class="nav-link {{ request()->routeIs('organization.events.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-calendar-check"></i>
                    <span class="nav-text">My Events</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard.student-organization') }}?section=all-events" class="nav-link {{ request()->get('section') === 'all-events' ? 'active' : '' }}" data-section="all-events">
                    <i class="nav-icon fas fa-calendar-alt"></i>
                    <span class="nav-text">All Approved Events</span>
                </a>
            </li>

            <li class="nav-item has-submenu {{ in_array(request()->get('section'), ['organization', 'accreditation', 'requests', 'finance', 'reports']) ? 'active' : '' }}">
                <a href="#" class="nav-link submenu-toggle" data-section="operations">
                    <i class="nav-icon fas fa-briefcase"></i>
                    <span class="nav-text">Operations</span>
                    <i class="fas fa-chevron-down submenu-arrow"></i>
                </a>
                <ul class="submenu" style="display: {{ in_array(request()->get('section'), ['organization', 'accreditation', 'requests', 'finance', 'reports']) || request()->routeIs('organization.accreditation.status') ? 'block' : 'none' }};">
                    <li class="submenu-item">
                        <a href="{{ route('dashboard.student-organization') }}?section=organization" class="submenu-link {{ request()->get('section') === 'organization' ? 'active' : '' }}" data-section="organization">
                            <span>Organization</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('organization.accreditation.status') }}" class="submenu-link {{ request()->routeIs('organization.accreditation.status') ? 'active' : '' }}" data-section="accreditation">
                            <span>Accreditation</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('dashboard.student-organization') }}?section=requests" class="submenu-link {{ request()->get('section') === 'requests' ? 'active' : '' }}" data-section="requests">
                            <span>Requests</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('dashboard.student-organization') }}?section=finance" class="submenu-link {{ request()->get('section') === 'finance' ? 'active' : '' }}" data-section="finance">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('dashboard.student-organization') }}?section=reports" class="submenu-link {{ request()->get('section') === 'reports' ? 'active' : '' }}" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.org-sidebar');
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    
    // Toggle sidebar collapse
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('collapsed');
            
            // Update aria-expanded
            const isExpanded = !sidebar.classList.contains('collapsed');
            menuToggle.setAttribute('aria-expanded', isExpanded);
        });
    }
    
    // Handle submenu toggles
    submenuToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.nav-item');
            const submenu = parent.querySelector('.submenu');
            
            // Toggle active class
            parent.classList.toggle('active');
            
            // Slide toggle submenu
            if (parent.classList.contains('active')) {
                submenu.style.display = 'block';
                setTimeout(() => {
                    submenu.style.maxHeight = submenu.scrollHeight + 'px';
                }, 10);
            } else {
                submenu.style.maxHeight = '0';
                setTimeout(() => {
                    submenu.style.display = 'none';
                }, 300);
            }
        });
    });
    
    // Open active submenu on load
    document.querySelectorAll('.nav-item.has-submenu.active').forEach(function(item) {
        const submenu = item.querySelector('.submenu');
        if (submenu) {
            submenu.style.display = 'block';
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
        }
    });
});
</script>
