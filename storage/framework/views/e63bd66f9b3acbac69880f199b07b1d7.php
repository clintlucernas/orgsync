
<aside class="sas-sidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="dashboard">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="approvals">
                    <i class="nav-icon fas fa-check-circle"></i>
                    <span class="nav-text">Approvals</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="organizations">
                    <i class="nav-icon fas fa-building"></i>
                    <span class="nav-text">Organizations</span>
                </a>
            </li>

            <li class="nav-item has-submenu">
                <a href="#" class="nav-link submenu-toggle" data-section="operations">
                    <i class="nav-icon fas fa-briefcase"></i>
                    <span class="nav-text">Operations</span>
                    <i class="fas fa-chevron-down submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=announcement" class="submenu-link <?php echo e(request()->get('section') === 'announcement' ? 'active' : ''); ?>" data-section="announcement">
                            <span>Announcements</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=calendar" class="submenu-link <?php echo e(request()->get('section') === 'calendar' ? 'active' : ''); ?>" data-section="calendar">
                            <span>Calendar</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=events" class="submenu-link <?php echo e(request()->get('section') === 'events' ? 'active' : ''); ?>" data-section="events">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=finance" class="submenu-link <?php echo e(request()->get('section') === 'finance' ? 'active' : ''); ?>" data-section="finance">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=leaderboard" class="submenu-link <?php echo e(request()->get('section') === 'leaderboard' ? 'active' : ''); ?>" data-section="leaderboard">
                            <span>Leaderboard</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=reports" class="submenu-link <?php echo e(request()->get('section') === 'reports' ? 'active' : ''); ?>" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.dean')); ?>?section=requests" class="submenu-link <?php echo e(request()->get('section') === 'requests' ? 'active' : ''); ?>" data-section="requests">
                            <span>Requests</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle menu collapse functionality
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sas-sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            const isCollapsed = sidebar.classList.contains('collapsed');
            menuToggle.setAttribute('aria-expanded', !isCollapsed);
            
            // Update toggle label
            const menuLabel = menuToggle.querySelector('.menu-label');
            if (menuLabel) {
                menuLabel.textContent = isCollapsed ? 'SHOW MENU' : 'MENU';
            }
            
            // Adjust main content margins dynamically
            const mainContent = document.querySelector('.main-content');
            if (mainContent) {
                mainContent.style.marginLeft = isCollapsed ? '60px' : '250px';
            }
        });
    }

    // Handle submenu toggle for Operations
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.has-submenu');
            parent.classList.toggle('expanded');
            
            // Update aria-expanded
            const isExpanded = parent.classList.contains('expanded');
            this.setAttribute('aria-expanded', isExpanded);
        });
    });

    // Handle submenu item clicks
    const submenuLinks = document.querySelectorAll('.submenu-link[data-section]');
    submenuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            
            // Update active states
            document.querySelectorAll('.nav-link, .submenu-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Also highlight parent Operations menu
            const parentToggle = this.closest('.has-submenu').querySelector('.submenu-toggle');
            if (parentToggle) {
                parentToggle.classList.add('active');
            }
            
            // Show selected section
            showSection(section);
            
            // Store active section
            localStorage.setItem('activeDeanSection', section);
        });
    });

    // Handle section navigation for main nav links (non-submenu)
    const navLinks = document.querySelectorAll('.sas-sidebar .nav-link[data-section]:not(.submenu-toggle)');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            
            // Update active state
            document.querySelectorAll('.nav-link, .submenu-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Show selected section
            showSection(section);
            
            // Store active section
            localStorage.setItem('activeDeanSection', section);
        });
    });
    
    // Restore section from URL or localStorage
    const urlParams = new URLSearchParams(window.location.search);
    let section = urlParams.get('section');
    
    if (!section) {
        section = localStorage.getItem('activeDeanSection') || 'dashboard';
    }
    
    showSection(section);
    
    // Set active nav link or submenu link
    const operationsSections = ['announcement', 'calendar', 'events', 'finance', 'leaderboard', 'reports', 'requests'];
    if (operationsSections.includes(section)) {
        // Expand operations submenu
        const operationsMenu = document.querySelector('.has-submenu');
        if (operationsMenu) {
            operationsMenu.classList.add('expanded');
        }
        // Set active submenu link
        const activeSubmenuLink = document.querySelector(`.submenu-link[data-section="${section}"]`);
        if (activeSubmenuLink) {
            activeSubmenuLink.classList.add('active');
        }
        // Also highlight parent toggle
        const parentToggle = document.querySelector('.submenu-toggle');
        if (parentToggle) {
            parentToggle.classList.add('active');
        }
    } else {
        const activeLink = document.querySelector(`.sas-sidebar .nav-link[data-section="${section}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    }
});

// Function to show specific section
function showSection(sectionName) {
    // Ensure sidebar is visible and expanded
    const sidebar = document.querySelector('.dean-sidebar, .sidebar, aside');
    if (sidebar) {
        sidebar.style.display = 'block';
        sidebar.style.visibility = 'visible';
        sidebar.style.opacity = '1';
        sidebar.classList.remove('collapsed');
        
        // Restore sidebar menu toggle state
        const menuToggle = sidebar.querySelector('.menu-toggle, [aria-controls="sidebar"]');
        if (menuToggle) {
            menuToggle.setAttribute('aria-expanded', 'true');
        }
        console.log('Dean sidebar visibility ensured');
    }
    
    // Hide all sections
    document.querySelectorAll('.dashboard-content').forEach(content => {
        content.style.display = 'none';
    });
    
    // Show selected section
    const section = document.getElementById(sectionName);
    if (section) {
        section.style.display = 'block';
        
        // Update URL without reload
        const url = new URL(window.location);
        url.searchParams.set('section', sectionName);
        window.history.pushState({}, '', url);
        
        // Store in localStorage for persistence
        localStorage.setItem('activeDeanSection', sectionName);
        
        // Trigger loading functions for dynamic content
        if (sectionName === 'leaderboard' && typeof loadStandaloneLeaderboard === 'function') {
            loadStandaloneLeaderboard();
        } else if (sectionName === 'reports' && typeof loadAnalytics === 'function') {
            loadAnalytics();
        } else if (sectionName === 'finance' && typeof loadFinance === 'function') {
            loadFinance();
        } else if (sectionName === 'events' && typeof loadCollegeEvents === 'function') {
            loadCollegeEvents();
        } else if (sectionName === 'calendar' && typeof loadCalendar === 'function') {
            loadCalendar();
        } else if (sectionName === 'announcement' && typeof loadAnnouncements === 'function') {
            loadAnnouncements();
        } else if (sectionName === 'dean-organizations' && typeof loadDeanOrganizations === 'function') {
            loadDeanOrganizations();
        } else if (sectionName === 'requests' && typeof loadDeanRequests === 'function') {
            loadDeanRequests();
        } else if (sectionName === 'organizations' && typeof loadCollegeOrganizations === 'function') {
            loadCollegeOrganizations();
        } else if (sectionName === 'approvals' && typeof loadDeanPendingDocuments === 'function') {
            loadDeanPendingDocuments();
            // Also load pending signatures if supported
            if (typeof loadDeanPendingSignatures === 'function') {
                loadDeanPendingSignatures();
            }
        }

        // Ensure that the generic loader is invoked even if loader functions
        // are defined later in the page (this handles cases where the sidebar
        // script runs before the dashboard content scripts are parsed)
        if (typeof loadSectionData === 'function') {
            loadSectionData(sectionName);
        } else {
            setTimeout(function() {
                if (typeof loadSectionData === 'function') {
                    loadSectionData(sectionName);
                }
            }, 100);
        }
    }
}
</script>

<style>
/* Dean Sidebar Styles */
.sas-sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    width: 260px !important;
    height: calc(100vh - 80px) !important;
    background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1) !important;
    z-index: 999 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* Collapsed State */
.sas-sidebar.collapsed {
    width: 60px !important;
}

.sas-sidebar.collapsed .menu-label {
    opacity: 0 !important;
    width: 0 !important;
    overflow: hidden !important;
}

.sas-sidebar.collapsed .nav-link {
    padding: 15px 10px !important;
    justify-content: center !important;
}

.sas-sidebar.collapsed .nav-icon {
    margin-right: 0 !important;
}

.sas-sidebar.collapsed .submenu-arrow {
    display: none !important;
}

.sas-sidebar.collapsed .submenu {
    display: none !important;
}

.sas-sidebar.collapsed .nav-text {
    opacity: 0;
    width: 0;
    overflow: hidden;
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.menu-toggle {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 0;
    transition: all 0.3s ease;
}

.menu-toggle:hover {
    opacity: 0.8;
}

.menu-icon {
    font-size: 18px;
}

.sidebar-nav {
    padding: 10px 0;
}

.nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-item {
    margin: 0;
}

.nav-link {
    display: flex !important;
    align-items: center !important;
    padding: 15px 20px !important;
    color: rgba(255, 255, 255, 0.8) !important;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
    border-left: 3px solid transparent !important;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    text-decoration: none !important;
    border-left-color: rgba(255, 255, 255, 0.3) !important;
}

.nav-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
    border-left-color: #60a5fa !important;
}

.nav-icon {
    width: 20px;
    height: 20px;
    margin-right: 15px;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Submenu Styles - Operations Dropdown */
.has-submenu {
    position: relative;
}

.submenu-toggle {
    cursor: pointer;
}

.submenu-arrow {
    margin-left: auto !important;
    font-size: 12px !important;
    transition: transform 0.3s ease !important;
}

.has-submenu.expanded .submenu-arrow {
    transform: rotate(180deg) !important;
}

.submenu {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    background: rgba(0, 0, 0, 0.2) !important;
    max-height: 0 !important;
    overflow: hidden !important;
    transition: max-height 0.4s ease, opacity 0.3s ease !important;
    opacity: 0 !important;
}

.has-submenu.expanded .submenu {
    max-height: 500px !important;
    opacity: 1 !important;
}

.submenu-item {
    margin: 0 !important;
}

.submenu-link {
    display: block !important;
    padding: 12px 20px 12px 55px !important;
    color: rgba(255, 255, 255, 0.7) !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    border-left: 3px solid transparent !important;
}

.submenu-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    border-left-color: rgba(255, 255, 255, 0.3) !important;
    text-decoration: none !important;
    padding-left: 60px !important;
}

.submenu-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
    border-left-color: #60a5fa !important;
}

/* Scrollbar Styling */
.sas-sidebar::-webkit-scrollbar {
    width: 4px;
}

.sas-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.sas-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

.sas-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Responsive Design */
@media (max-width: 768px) {
    .sas-sidebar {
        width: 240px;
        transform: translateX(-100%);
    }
    
    .sas-sidebar.active {
        transform: translateX(0);
    }
}
</style>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/partials/dean-sidebar.blade.php ENDPATH**/ ?>