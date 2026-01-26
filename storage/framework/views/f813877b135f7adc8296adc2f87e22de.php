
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
                <a href="#" class="nav-link" data-section="users">
                    <i class="nav-icon fas fa-users-cog"></i>
                    <span class="nav-text">User Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="approvals">
                    <i class="nav-icon fas fa-check-circle"></i>
                    <span class="nav-text">Approvals</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="accreditation-portal">
                    <i class="nav-icon fas fa-door-open"></i>
                    <span class="nav-text">Accreditation Portal</span>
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
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=announcement" class="submenu-link <?php echo e(request()->get('section') === 'announcement' ? 'active' : ''); ?>" data-section="announcement">
                            <span>Announcement</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=calendar" class="submenu-link <?php echo e(request()->get('section') === 'calendar' ? 'active' : ''); ?>" data-section="calendar">
                            <span>Calendar</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=events" class="submenu-link <?php echo e(request()->get('section') === 'events' ? 'active' : ''); ?>" data-section="events">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=finance" class="submenu-link <?php echo e(request()->get('section') === 'finance' ? 'active' : ''); ?>" data-section="finance">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=leaderboard" class="submenu-link <?php echo e(request()->get('section') === 'leaderboard' ? 'active' : ''); ?>" data-section="leaderboard">
                            <span>Leaderboard</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=organizations" class="submenu-link <?php echo e(request()->get('section') === 'organizations' ? 'active' : ''); ?>" data-section="organizations">
                            <span>Organizations</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=reports" class="submenu-link <?php echo e(request()->get('section') === 'reports' ? 'active' : ''); ?>" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo e(route('dashboard.admin')); ?>?section=requests" class="submenu-link <?php echo e(request()->get('section') === 'requests' ? 'active' : ''); ?>" data-section="requests">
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
            const elements = document.querySelectorAll('.dashboard-content');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
            
            console.log('SAS Sidebar toggled:', isCollapsed ? 'collapsed' : 'expanded');
        });
    }

    // Handle submenu toggles
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            const submenu = this.nextElementSibling;
            const arrow = this.querySelector('.submenu-arrow');
            
            if (submenu && submenu.classList.contains('submenu')) {
                submenu.classList.toggle('show');
                arrow.classList.toggle('rotated');
                
                // Update ARIA expanded
                const isExpanded = submenu.classList.contains('show');
                this.setAttribute('aria-expanded', isExpanded);
            }
        });
    });

    // Handle menu item clicks and update active state
    const menuLinks = document.querySelectorAll('.nav-link, .submenu-link');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const section = this.dataset.section;
            
            // Don't refresh for Operations section, Approvals, User Management, Accreditation Portal and their submenu items
            const isNoRefreshSection = section === 'operations' || 
                                       section === 'approvals' ||
                                       section === 'users' ||
                                       section === 'accreditation-portal' ||
                                       ['organizations', 'requests', 'announcement', 'calendar', 'events', 'finance', 'reports', 'leaderboard'].includes(section);
            
            if (isNoRefreshSection) {
                // For these sections, update active state without refresh
                menuLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                // If it's a submenu item, also expand the parent submenu
                if (this.classList.contains('submenu-link')) {
                    const parentSubmenu = this.closest('.submenu');
                    const parentToggle = parentSubmenu?.previousElementSibling;
                    
                    if (parentSubmenu && parentToggle) {
                        parentSubmenu.classList.add('show');
                        const arrow = parentToggle.querySelector('.submenu-arrow');
                        if (arrow) {
                            arrow.classList.add('rotated');
                        }
                        parentToggle.setAttribute('aria-expanded', 'true');
                    }
                }
                
                localStorage.setItem('activeSasSection', section);
                
                // Trigger custom event for section change
                window.dispatchEvent(new CustomEvent('sasMenuChanged', {
                    detail: { section: section }
                }));
                
                // Call showSection function if it exists
                if (typeof showSection === 'function') {
                    showSection(section);
                }
                
                console.log('Navigation clicked (no refresh):', section);
            } else {
                // For other sections (Dashboard, User Management), do a full page refresh
                const newUrl = section === 'dashboard' 
                    ? `<?php echo e(route('dashboard.admin')); ?>`
                    : `<?php echo e(route('dashboard.admin')); ?>?section=${section}`;
                
                window.location.href = newUrl;
                
                console.log('Navigation clicked - redirecting to:', section);
            }
        });
    });
    
    // Initialize active section from URL or default to dashboard
    const urlSection = new URLSearchParams(window.location.search).get('section');
    const currentSection = urlSection || 'dashboard';
    
    // Function to update active state
    function updateActiveState(section) {
        // Remove active class from all menu links
        menuLinks.forEach(l => l.classList.remove('active'));
        
        // Add active class to current section
        const activeLink = document.querySelector(`.nav-link[data-section="${section}"], .submenu-link[data-section="${section}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
            
            // If it's a submenu item, also expand the parent submenu
            if (activeLink.classList.contains('submenu-link')) {
                const parentSubmenu = activeLink.closest('.submenu');
                const parentToggle = parentSubmenu?.previousElementSibling;
                
                if (parentSubmenu && parentToggle) {
                    parentSubmenu.classList.add('show');
                    const arrow = parentToggle.querySelector('.submenu-arrow');
                    if (arrow) {
                        arrow.classList.add('rotated');
                    }
                    parentToggle.setAttribute('aria-expanded', 'true');
                }
            }
        }
        
        // Store current section
        localStorage.setItem('activeSasSection', section);
        
        // Trigger initial event
        window.dispatchEvent(new CustomEvent('sasMenuChanged', {
            detail: { section: section }
        }));
    }
    
    // Initialize active state
    updateActiveState(currentSection);
    
    // Handle browser back/forward navigation
    window.addEventListener('popstate', function(event) {
        const section = event.state?.section || new URLSearchParams(window.location.search).get('section') || 'dashboard';
        updateActiveState(section);
        
        if (typeof showSection === 'function') {
            showSection(section);
        }
    });
});

// Make functions globally available
window.getCurrentSasSection = function() {
    const urlSection = new URLSearchParams(window.location.search).get('section');
    const storedSection = localStorage.getItem('activeSasSection');
    return urlSection || storedSection || 'dashboard';
};

// Function to check if a specific section is active
window.isSasSection = function(sectionName) {
    return window.getCurrentSasSection() === sectionName;
};

// Function to programmatically navigate to a section
window.navigateToSection = function(section) {
    const link = document.querySelector(`.nav-link[data-section="${section}"], .submenu-link[data-section="${section}"]`);
    if (link) {
        link.click();
    }
};
</script>

<style>
/* SAS Admin Sidebar Uniform Design */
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
    transition: opacity 0.15s cubic-bezier(0.4, 0, 0.2, 1) !important;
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
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.menu-toggle:hover {
    opacity: 0.8;
    transform: translateX(5px);
}

.menu-toggle:active {
    transform: scale(0.95);
}

.menu-icon {
    font-size: 18px;
    transition: transform 0.3s ease;
}

.menu-toggle:hover .menu-icon {
    transform: rotate(90deg);
}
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
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border-left: 3px solid transparent !important;
    position: relative !important;
}

.nav-link::after {
    content: '' !important;
    position: absolute !important;
    left: 0 !important;
    top: 0 !important;
    height: 100% !important;
    width: 0 !important;
    background: rgba(255, 255, 255, 0.1) !important;
    transition: width 0.3s ease !important;
    z-index: -1 !important;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    text-decoration: none !important;
    border-left-color: rgba(255, 255, 255, 0.3) !important;
    transform: translateX(5px) !important;
}

.nav-link:hover::after {
    width: 100% !important;
}

.nav-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
    border-left-color: #60a5fa !important;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1) !important;
    transform: translateX(5px) !important;
}

.nav-link.active::after {
    width: 100% !important;
    background: rgba(96, 165, 250, 0.1) !important;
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
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.nav-link:hover .nav-icon {
    transform: scale(1.2) rotate(5deg);
}

.nav-link.active .nav-icon {
    transform: scale(1.15);
    color: #60a5fa;
}

.nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    opacity: 1;
    transition: opacity 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Smooth text fade when collapsing */
.sas-sidebar.collapsed .nav-text {
    opacity: 0;
    transition: opacity 0.15s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Submenu Styles */
.sas-sidebar .submenu-arrow {
    margin-left: auto !important;
    font-size: 12px !important;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.sas-sidebar .submenu-arrow.rotated {
    transform: rotate(180deg) !important;
}

.sas-sidebar .nav-link:hover .submenu-arrow {
    transform: translateX(3px) !important;
}

.sas-sidebar .nav-link:hover .submenu-arrow.rotated {
    transform: rotate(180deg) translateX(3px) !important;
}

.sas-sidebar .submenu {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    background: rgba(0, 0, 0, 0.2) !important;
    max-height: 0 !important;
    overflow: hidden !important;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease !important;
    opacity: 0 !important;
}

.sas-sidebar .submenu.show {
    opacity: 1 !important;
}

.sas-sidebar .submenu.show {
    max-height: 500px !important;
}

.sas-sidebar .submenu-item {
    margin: 0 !important;
}

.sas-sidebar .submenu-link {
    display: block !important;
    padding: 12px 20px 12px 55px !important;
    color: rgba(255, 255, 255, 0.7) !important;
    text-decoration: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    border-left: 3px solid transparent !important;
    position: relative !important;
}

.sas-sidebar .submenu-link::before {
    content: '→' !important;
    position: absolute !important;
    left: 35px !important;
    opacity: 0 !important;
    transition: all 0.3s ease !important;
}

.sas-sidebar .submenu-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    border-left-color: rgba(255, 255, 255, 0.3) !important;
    text-decoration: none !important;
    transform: translateX(5px) !important;
}

.sas-sidebar .submenu-link:hover::before {
    opacity: 1 !important;
    left: 40px !important;
}

.sas-sidebar .submenu-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
    border-left-color: #60a5fa !important;
    transform: translateX(5px) !important;
}\n\n.sas-sidebar .submenu-link.active::before {
    content: '●' !important;
    opacity: 1 !important;
    color: #60a5fa !important;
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
    
    .nav-link {
        padding: 12px 15px;
        font-size: 13px;
    }
    
    .nav-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        font-size: 14px;
    }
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

/* Animation for active state changes */
.nav-link {
    position: relative;
}

.nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #60a5fa;
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.nav-link.active::before {
    transform: scaleY(1);
}

/* Focus states for accessibility */
.nav-link:focus {
    outline: 2px solid #60a5fa;
    outline-offset: -2px;
}

.menu-toggle:focus {
    outline: 2px solid #60a5fa;
    outline-offset: 2px;
}

/* Collapsed State for Submenus */
.sas-sidebar.collapsed .submenu {
    display: none !important;
}

.sas-sidebar.collapsed .submenu-arrow {
    display: none !important;
}

.sas-sidebar.collapsed .nav-item:hover .submenu {
    display: block !important;
    position: absolute !important;
    left: 60px !important;
    top: 0 !important;
    min-width: 200px !important;
    background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3) !important;
    border-radius: 8px !important;
    z-index: 1000 !important;
    max-height: none !important;
    padding: 8px 0 !important;
}

.sas-sidebar.collapsed .nav-item:hover .submenu-link {
    padding: 12px 20px !important;
}

.sas-sidebar.collapsed .nav-item {
    position: relative !important;
}
</style><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/partials/sas-admin-sidebar.blade.php ENDPATH**/ ?>