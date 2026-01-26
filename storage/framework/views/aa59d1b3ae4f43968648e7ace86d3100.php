

<?php $__env->startSection('title', 'Campus Director Dashboard | OrgSync+'); ?>
<?php $__env->startSection('dashboard-title', 'Campus Director Dashboard'); ?>

<?php $__env->startSection('sidebar'); ?>

<aside class="cd-sidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo e(route('director.dashboard')); ?>" class="nav-link active">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="pending-signatures" onclick="showSection('pending-signatures'); return false;">
                    <i class="nav-icon fas fa-file-signature"></i>
                    <span class="nav-text">Pending Signatures</span>
                    <span class="badge badge-danger" id="pendingSignaturesCount" style="display:none; margin-left: auto; background: #dc3545; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 11px;">0</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="approvals" onclick="showSection('approvals'); return false;">
                    <i class="nav-icon fas fa-check-circle"></i>
                    <span class="nav-text">Approvals</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="event-requests" onclick="showSection('event-requests'); return false;">
                    <i class="nav-icon fas fa-clipboard-list"></i>
                    <span class="nav-text">Event Requests</span>
                    <span class="badge badge-warning" id="pendingEventRequestsCount" style="display:none; margin-left: auto; background: #ffc107; color: #000; padding: 2px 8px; border-radius: 10px; font-size: 11px;">0</span>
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
                        <a href="#" class="submenu-link" data-section="calendar" onclick="showSection('calendar')">
                            <span>Calendar</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="document-approvals" onclick="showSection('document-approvals')">
                            <span>Document Approvals</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="events" onclick="showSection('events'); return false;">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="finance" onclick="showSection('finance'); return false;">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="leaderboard" onclick="showSection('leaderboard'); return false;">
                            <span>Leaderboard</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="organizations" onclick="showSection('organizations')">
                            <span>Organizations</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="reports" onclick="showSection('reports'); return false;">
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="settings" onclick="showSection('settings'); return false;">
                            <span>Settings</span>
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
    const sidebar = document.querySelector('.cd-sidebar');
    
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
            const elements = document.querySelectorAll('.dashboard-stats, .cd-actions, .content-section, .content-section.full-width, .dashboard-content');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
            
            console.log('CD Sidebar toggled:', isCollapsed ? 'collapsed' : 'expanded');
        });
    }

    // Handle submenu toggles
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const parentItem = this.closest('.nav-item');
            const submenu = parentItem.querySelector('.submenu');
            
            // Toggle submenu
            if (parentItem.classList.contains('open')) {
                parentItem.classList.remove('open');
                submenu.style.maxHeight = null;
            } else {
                // Close other submenus
                document.querySelectorAll('.nav-item.open').forEach(item => {
                    item.classList.remove('open');
                    item.querySelector('.submenu').style.maxHeight = null;
                });
                
                // Open this submenu
                parentItem.classList.add('open');
                submenu.style.maxHeight = submenu.scrollHeight + 'px';
            }
        });
    });

    // Handle menu item clicks and update active state
    const menuLinks = document.querySelectorAll('.nav-link');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Remove active class from all menu links
            menuLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            const section = this.dataset.section;
            
            // Store active section in localStorage for persistence
            localStorage.setItem('activeCdSection', section);
            
            // Trigger custom event for section change
            window.dispatchEvent(new CustomEvent('cdMenuChanged', {
                detail: { section: section }
            }));
        });
    });
    
    // Initialize active section from localStorage or default to dashboard
    // If we navigated directly to the dashboard (no section param), always show dashboard
    const urlParams = new URLSearchParams(window.location.search);
    const urlSection = urlParams.get('section');
    
    let currentSection;
    if (urlSection) {
        // URL has a section param, use it
        currentSection = urlSection;
    } else {
        // No section param - this is a fresh page load to dashboard
        currentSection = 'dashboard';
    }
    
    // Update active menu item
    const activeLink = document.querySelector(`.nav-link[data-section="${currentSection}"]`);
    if (activeLink) {
        menuLinks.forEach(l => l.classList.remove('active'));
        activeLink.classList.add('active');
    }
    
    // Store current section
    localStorage.setItem('activeCdSection', currentSection);
    
    // Trigger initial event
    window.dispatchEvent(new CustomEvent('cdMenuChanged', {
        detail: { section: currentSection }
    }));
});

// Function to get current active section
function getCurrentCdSection() {
    const storedSection = localStorage.getItem('activeCdSection');
    return storedSection || 'dashboard';
}

// Function to check if a specific section is active
function isCdSection(sectionName) {
    return getCurrentCdSection() === sectionName;
}
</script>

<style>
/* Campus Director Sidebar Uniform Design */
.cd-sidebar {
    position: fixed;
    top: 80px;
    left: 0;
    width: 260px;
    height: calc(100vh - 80px);
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    z-index: 999;
    overflow-y: auto;
    overflow-x: hidden;
    transition: all 0.3s ease;
}

/* Collapsed State */
.cd-sidebar.collapsed {
    width: 60px;
}

.cd-sidebar.collapsed .menu-label {
    display: none;
}

.cd-sidebar.collapsed .nav-text {
    display: none;
}

.cd-sidebar.collapsed .nav-link {
    padding: 15px 10px;
    justify-content: center;
}

.cd-sidebar.collapsed .nav-icon {
    margin-right: 0;
}

.cd-sidebar.collapsed .submenu-arrow {
    display: none;
}

.cd-sidebar.collapsed .submenu {
    display: none;
}

.cd-sidebar .sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.cd-sidebar .menu-toggle {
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
    transition: opacity 0.3s ease;
}

.cd-sidebar .menu-toggle:hover {
    opacity: 0.8;
}

.cd-sidebar .menu-icon {
    font-size: 18px;
}

.cd-sidebar .sidebar-nav {
    padding: 10px 0;
}

.cd-sidebar .nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.cd-sidebar .nav-item {
    margin: 0;
}

.cd-sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    position: relative;
}

.cd-sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    border-left-color: rgba(255, 255, 255, 0.3);
}

.cd-sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: #60a5fa;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
}

.cd-sidebar .nav-icon {
    width: 20px;
    height: 20px;
    margin-right: 15px;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cd-sidebar .nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Submenu Styles */
.cd-sidebar .submenu-arrow {
    margin-left: auto;
    font-size: 12px;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cd-sidebar .submenu-arrow.rotated {
    transform: rotate(180deg);
}

.cd-sidebar .nav-link:hover .submenu-arrow {
    transform: translateX(3px);
}

.cd-sidebar .nav-link:hover .submenu-arrow.rotated {
    transform: rotate(180deg) translateX(3px);
}

.cd-sidebar .nav-item.open .submenu-arrow {
    transform: rotate(180deg);
}

.cd-sidebar .submenu {
    list-style: none;
    padding: 0;
    margin: 0;
    background: rgba(0, 0, 0, 0.2);
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    opacity: 0;
}

.cd-sidebar .nav-item.open .submenu {
    opacity: 1;
}

.cd-sidebar .submenu-item {
    margin: 0;
}

.cd-sidebar .submenu-link {
    display: block;
    padding: 12px 20px 12px 55px;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 13px;
    font-weight: 400;
    border-left: 3px solid transparent;
    position: relative;
}

.cd-sidebar .submenu-link::before {
    content: '→';
    position: absolute;
    left: 35px;
    opacity: 0;
    transition: all 0.3s ease;
}

.cd-sidebar .submenu-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-left-color: rgba(255, 255, 255, 0.3);
    text-decoration: none;
    transform: translateX(5px);
}

.cd-sidebar .submenu-link:hover::before {
    opacity: 1;
    left: 40px;
}

.cd-sidebar .submenu-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: #60a5fa;
    transform: translateX(5px);
}

.cd-sidebar .submenu-link.active::before {
    content: '●';
    opacity: 1;
    color: #60a5fa;
}

/* Responsive Design */
@media (max-width: 768px) {
    .cd-sidebar {
        width: 240px;
        transform: translateX(-100%);
    }
    
    .cd-sidebar.active {
        transform: translateX(0);
    }
    
    .cd-sidebar .nav-link {
        padding: 12px 15px;
        font-size: 13px;
    }
    
    .cd-sidebar .nav-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        font-size: 14px;
    }
}

/* Scrollbar Styling */
.cd-sidebar::-webkit-scrollbar {
    width: 4px;
}

.cd-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.cd-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

.cd-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Animation for active state changes */
.cd-sidebar .nav-link {
    position: relative;
}

.cd-sidebar .nav-link::before {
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

.cd-sidebar .nav-link.active::before {
    transform: scaleY(1);
}

/* Focus states for accessibility */
.cd-sidebar .nav-link:focus {
    outline: 2px solid #60a5fa;
    outline-offset: -2px;
}

.cd-sidebar .menu-toggle:focus {
    outline: 2px solid #60a5fa;
    outline-offset: 2px;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<!-- Organization Approvals Section -->
<div id="approvals" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-check-circle"></i> Organization Approvals</h3>
            <div class="header-actions">
                <button class="btn btn-secondary" onclick="loadCdApprovals()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Approval Statistics -->
        <div class="approval-stats" style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 180px; cursor: pointer;" onclick="filterCdApprovals('pending')">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="cdPendingCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Pending</span>
                </div>
            </div>
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 180px; cursor: pointer;" onclick="filterCdApprovals('under_review')">
                <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-search"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="cdUnderReviewCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Under Review</span>
                </div>
            </div>
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 180px; cursor: pointer;" onclick="filterCdApprovals('approved')">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="cdApprovedCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Approved</span>
                </div>
            </div>
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 180px; cursor: pointer;" onclick="filterCdApprovals('rejected')">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="cdRejectedCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Rejected</span>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="approval-tabs" style="display: flex; gap: 0; margin-bottom: 20px; border-bottom: 2px solid #dee2e6;">
            <button id="cdTabAll" class="approval-tab active" onclick="filterCdApprovals('all')" style="padding: 12px 25px; border: none; background: #007bff; color: white; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                All Applications
            </button>
            <button id="cdTabPending" class="approval-tab" onclick="filterCdApprovals('pending')" style="padding: 12px 25px; border: none; background: #e9ecef; color: #495057; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                Pending
            </button>
            <button id="cdTabUnderReview" class="approval-tab" onclick="filterCdApprovals('under_review')" style="padding: 12px 25px; border: none; background: #e9ecef; color: #495057; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                Under Review
            </button>
            <button id="cdTabApproved" class="approval-tab" onclick="filterCdApprovals('approved')" style="padding: 12px 25px; border: none; background: #e9ecef; color: #495057; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                Approved
            </button>
            <button id="cdTabRejected" class="approval-tab" onclick="filterCdApprovals('rejected')" style="padding: 12px 25px; border: none; background: #e9ecef; color: #495057; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                Rejected
            </button>
        </div>

        <!-- Approvals Table -->
        <div class="table-container">
            <table class="data-table" id="cdApprovalsTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 200px;">Organization</th>
                        <th style="width: 150px;">President</th>
                        <th style="width: 120px;">Status</th>
                        <th style="width: 120px;">Submitted</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading applications...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Application Modal -->
<div id="viewApplicationModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 900px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600;"><i class="fas fa-building"></i> Organization Application Details</h3>
            <button onclick="closeApplicationModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;" id="applicationModalContent">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p>Loading application details...</p>
            </div>
        </div>
        <div class="modal-footer" style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px; display: flex; justify-content: flex-end; gap: 10px;" id="applicationModalFooter">
        </div>
    </div>
</div>

<!-- Event Requests Section -->
<div id="event-requests" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-clipboard-list"></i> Event Requests</h3>
            <button class="btn btn-secondary" onclick="loadDirectorEventRequests()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        
        <!-- Event Request Tabs -->
        <div class="event-tabs" style="display: flex; gap: 10px; margin-bottom: 20px;">
            <button class="btn btn-primary event-tab-btn active" data-status="all" onclick="filterDirectorEvents('all')">
                <i class="fas fa-list"></i> All <span id="allEventsCount" class="badge badge-light" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-warning event-tab-btn" data-status="pending" onclick="filterDirectorEvents('pending')">
                <i class="fas fa-clock"></i> Pending <span id="pendingEventsCount" class="badge badge-warning" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-info event-tab-btn" data-status="adviser_approved" onclick="filterDirectorEvents('adviser_approved')">
                <i class="fas fa-user-check"></i> Adviser Approved <span id="adviserApprovedCount" class="badge badge-info" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-success event-tab-btn" data-status="approved" onclick="filterDirectorEvents('approved')">
                <i class="fas fa-check-circle"></i> Approved <span id="approvedEventsCount" class="badge badge-success" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-danger event-tab-btn" data-status="rejected" onclick="filterDirectorEvents('rejected')">
                <i class="fas fa-times-circle"></i> Rejected <span id="rejectedEventsCount" class="badge badge-danger" style="margin-left: 5px;">0</span>
            </button>
        </div>
        
        <!-- Events Table -->
        <div class="table-container" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <table class="data-table" id="directorEventsTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white;">
                        <th style="padding: 15px; text-align: left;">Event Name</th>
                        <th style="padding: 15px; text-align: left;">Organization</th>
                        <th style="padding: 15px; text-align: left;">Location</th>
                        <th style="padding: 15px; text-align: left;">Date</th>
                        <th style="padding: 15px; text-align: center;">Status</th>
                        <th style="padding: 15px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="directorEventsTableBody">
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 40px;">
                            <i class="fas fa-spinner fa-spin"></i> Loading event requests...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Event Details Modal for Director -->
<div id="eventDetailsModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 800px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600;"><i class="fas fa-calendar-alt"></i> Event Details</h3>
            <button onclick="closeEventDetailsModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;" id="eventDetailsModalContent">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p>Loading event details...</p>
            </div>
        </div>
        <div class="modal-footer" style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px; display: flex; justify-content: flex-end; gap: 10px;" id="eventDetailsModalFooter">
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<!-- ========================================
     PENDING SIGNATURES SECTION (Campus Director)
     Events awaiting director signature after College Dean approval
     ======================================== -->
<div id="pending-signatures" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <div>
                <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-file-signature text-primary"></i> Pending Signatures</h3>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Events requiring your signature to complete the approval workflow</p>
            </div>
            <button class="btn btn-secondary" onclick="loadDirectorPendingSignatures()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        
        <!-- Organization Type Filter Tabs -->
        <div class="signature-tabs" style="display: flex; gap: 10px; margin-bottom: 20px;">
            <button class="btn btn-primary signature-tab-btn active" data-filter="all" onclick="filterDirectorSignatures('all')">
                <i class="fas fa-list"></i> All <span id="allSignaturesCount" class="badge badge-light" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-info signature-tab-btn" data-filter="unified" onclick="filterDirectorSignatures('unified')">
                <i class="fas fa-university"></i> Unified <span id="unifiedSignaturesCount" class="badge badge-info" style="margin-left: 5px;">0</span>
            </button>
            <button class="btn btn-outline-warning signature-tab-btn" data-filter="departmental" onclick="filterDirectorSignatures('departmental')">
                <i class="fas fa-building"></i> Departmental <span id="departmentalSignaturesCount" class="badge badge-warning" style="margin-left: 5px;">0</span>
            </button>
        </div>
        
        <!-- Pending Signatures Table -->
        <div class="table-container" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <table class="data-table" id="directorSignaturesTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white;">
                        <th style="padding: 15px; text-align: left;">Event Name</th>
                        <th style="padding: 15px; text-align: left;">Organization</th>
                        <th style="padding: 15px; text-align: center;">Type</th>
                        <th style="padding: 15px; text-align: left;">Date</th>
                        <th style="padding: 15px; text-align: center;">Signatures Progress</th>
                        <th style="padding: 15px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="directorSignaturesTableBody">
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 40px;">
                            <i class="fas fa-spinner fa-spin"></i> Loading pending signatures...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Signature Workflow Legend -->
        <div class="signature-legend" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
            <h6 style="margin: 0 0 10px 0; font-weight: 600;"><i class="fas fa-info-circle"></i> Signatory Workflow</h6>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <span><i class="fas fa-check-circle text-success"></i> SAS Admin (1st)</span>
                <span><i class="fas fa-user-check text-info"></i> Adviser (2nd)</span>
                <span><i class="fas fa-user-graduate text-warning"></i> College Dean (3rd - Departmental Only)</span>
                <span><i class="fas fa-user-tie text-primary"></i> Campus Director (Final)</span>
            </div>
        </div>
    </div>
</div>

<!-- Director Signature Modal -->
<div id="directorSignatureModal" class="director-modal-overlay" style="display: none;">
    <div class="director-modal-container director-signature-modal">
        <div class="director-modal-header">
            <h4><i class="fas fa-file-signature"></i> Review & Sign Event</h4>
            <button type="button" class="director-close-btn" onclick="closeDirectorSignatureModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="director-modal-body">
            <!-- Step Indicator -->
            <div class="director-steps mb-3">
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <div class="step-item" id="step1Indicator">
                        <span class="step-number active">1</span>
                        <span class="step-label">Draw Signature</span>
                    </div>
                    <div class="step-divider"><i class="fas fa-arrow-right text-muted"></i></div>
                    <div class="step-item" id="step2Indicator">
                        <span class="step-number">2</span>
                        <span class="step-label">Place on Document</span>
                    </div>
                    <div class="step-divider"><i class="fas fa-arrow-right text-muted"></i></div>
                    <div class="step-item" id="step3Indicator">
                        <span class="step-number">3</span>
                        <span class="step-label">Confirm & Approve</span>
                    </div>
                </div>
            </div>

            <!-- Step 1: Draw Signature -->
            <div id="directorStep1" class="director-step">
                <!-- Event Information -->
                <div class="director-event-info bg-light p-3 rounded mb-3" id="directorEventInfo">
                    <div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading event details...</div>
                </div>
                
                <!-- Signature Progress -->
                <div class="director-signature-progress mb-3">
                    <h6><i class="fas fa-tasks"></i> Signature Progress</h6>
                    <div id="directorSignatureProgress" class="p-3 bg-light rounded">
                        <div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
                    </div>
                </div>
                
                <!-- Signature Section -->
                <div class="director-signature-section">
                    <h6><i class="fas fa-signature"></i> Your Signature</h6>
                    <ul class="nav nav-tabs mb-3" id="directorSignatureTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="#directorDrawSignature" onclick="switchDirectorSignatureTab('draw', event)">
                                <i class="fas fa-pen"></i> Draw Signature
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="#directorUploadSignature" onclick="switchDirectorSignatureTab('upload', event)">
                                <i class="fas fa-upload"></i> Upload Image
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="directorSignatureTabContent">
                        <!-- Draw Signature Tab -->
                        <div class="tab-pane fade show active" id="directorDrawSignature">
                            <div class="director-signature-pad-container">
                                <canvas id="directorSignaturePad" width="500" height="150"></canvas>
                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearDirectorSignature()">
                                    <i class="fas fa-eraser"></i> Clear
                                </button>
                                <small class="text-muted">Draw your signature above</small>
                            </div>
                        </div>
                        
                        <!-- Upload Signature Tab -->
                        <div class="tab-pane fade" id="directorUploadSignature">
                            <div class="director-upload-area p-4 border rounded text-center">
                                <input type="file" class="d-none" id="directorSignatureUpload" accept="image/png,image/jpeg" onchange="handleDirectorSignatureUpload(this)">
                                <div id="directorUploadPreview" style="display: none;">
                                    <img id="directorUploadedSignature" src="" style="max-width: 200px; max-height: 100px;">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearDirectorUpload()">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                </div>
                                <div id="directorUploadPlaceholder">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                    <p class="mb-2">Upload your signature image (PNG or JPG)</p>
                                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('directorSignatureUpload').click()">
                                        <i class="fas fa-file-image"></i> Choose File
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Place Signature on Document -->
            <div id="directorStep2" class="director-step" style="display: none;">
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle"></i> <strong>Click on the document</strong> where you want to place your signature.
                </div>
                
                <!-- Document selector -->
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="fas fa-file-pdf text-danger"></i> Select Document to Sign:</label>
                    <select id="directorDocumentSelector" class="form-select" onchange="loadDocumentForSigning()">
                        <option value="">-- Select a document --</option>
                    </select>
                </div>
                
                <!-- Signature preview -->
                <div class="mb-3 p-2 bg-light rounded text-center">
                    <small class="text-muted">Your Signature:</small><br>
                    <img id="signaturePreviewImg" src="" style="max-height: 60px; border: 1px dashed #ccc; background: white; padding: 5px;">
                </div>
                
                <!-- PDF viewer with click-to-place -->
                <div id="documentPlacementContainer" class="border rounded position-relative" style="height: 500px; overflow: auto; background: #e9ecef;">
                    <div class="text-center p-5 text-muted" id="documentPlaceholder">
                        <i class="fas fa-file-pdf fa-3x mb-3"></i>
                        <p>Select a document above to preview and place your signature</p>
                    </div>
                    <!-- Document canvas for PDF rendering -->
                    <canvas id="documentCanvas" style="display: none; cursor: crosshair;"></canvas>
                    <!-- Signature placement marker -->
                    <div id="signaturePlacementMarker" style="display: none; position: absolute; border: 2px dashed #28a745; background: rgba(40, 167, 69, 0.1); padding: 5px; pointer-events: none;">
                        <img id="placedSignatureImg" src="" style="height: 50px;">
                    </div>
                </div>
                
                <!-- Position info -->
                <div class="mt-2 text-muted small" id="signaturePositionInfo" style="display: none;">
                    <i class="fas fa-crosshairs"></i> Signature position: <span id="positionX">0</span>%, <span id="positionY">0</span>%
                </div>
            </div>

            <!-- Step 3: Confirm & Remarks -->
            <div id="directorStep3" class="director-step" style="display: none;">
                <div class="alert alert-success mb-3">
                    <i class="fas fa-check-circle"></i> Your signature has been placed on the document. Review the details below and confirm.
                </div>
                
                <!-- Summary -->
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-clipboard-check"></i> Signature Summary
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Document:</strong>
                                <p id="summaryDocumentName" class="text-muted mb-2">-</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Signature Preview:</strong>
                                <div class="p-2 bg-light rounded text-center">
                                    <img id="summarySignatureImg" src="" style="max-height: 50px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Remarks Section -->
                <div class="director-remarks-section">
                    <label for="directorSignatureRemarks"><i class="fas fa-comment-alt"></i> Remarks (Optional)</label>
                    <textarea id="directorSignatureRemarks" class="form-control" rows="2" placeholder="Add any comments or notes..."></textarea>
                </div>
            </div>
        </div>
        <div class="director-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeDirectorSignatureModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" class="btn btn-danger" id="directorRejectBtn" onclick="rejectEventAsDirector()">
                <i class="fas fa-times-circle"></i> Reject
            </button>
            <button type="button" class="btn btn-outline-primary" id="directorBackBtn" onclick="goToDirectorStep(1)" style="display: none;">
                <i class="fas fa-arrow-left"></i> Back
            </button>
            <button type="button" class="btn btn-primary" id="directorNextBtn" onclick="goToDirectorStep(2)">
                <i class="fas fa-arrow-right"></i> Next: Place Signature
            </button>
            <button type="button" class="btn btn-success" id="directorSignApproveBtn" onclick="approveEventWithDirectorSignature()" style="display: none;">
                <i class="fas fa-check-circle"></i> Approve & Sign
            </button>
        </div>
    </div>
</div>

<!-- Director Toast Notification -->
<div id="directorNotificationToast" class="director-toast" style="display: none;">
    <div class="director-toast-content">
        <i class="director-toast-icon fas fa-check-circle"></i>
        <span class="director-toast-message"></span>
        <button class="director-toast-close" onclick="hideDirectorToast()">&times;</button>
    </div>
</div>

<!-- Document Approvals Section -->
<div id="document-approvals" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-file-signature"></i> Event Document Approvals</h3>
            <button class="btn btn-secondary" onclick="loadPendingDocumentsForRole('directorPendingDocumentsTable', 'directorPendingDocsCount')">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        
        <div class="table-container">
            <table class="data-table" id="directorPendingDocumentsTable">
                <thead>
                    <tr>
                        <th>Document Type</th>
                        <th>Event Name</th>
                        <th>Organization</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading pending documents...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Finance Section -->
<div id="finance" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-coins"></i> Finance</h3>
        </div>
        <div id="finance-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance data...</p>
        </div>
    </div>
</div>

<!-- Leaderboard Section -->
<div id="leaderboard" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div id="standalone-leaderboard-container">
            <p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>
        </div>
    </div>
</div>

<!-- Organization Hub Section -->
<div id="organization-hub" class="dashboard-content" style="display: none;">
    <?php echo $__env->make('partials.organization-hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<!-- Organizations Section -->
<div id="organizations" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> Student Organizations</h3>
            <div class="header-actions">
                <button id="refreshOrgsBtn" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Organization Statistics -->
        <div class="stats-grid" id="orgStats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users text-primary"></i>
                </div>
                <div class="stat-content">
                    <h4 id="totalOrgsCount">0</h4>
                    <p>Total Organizations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="stat-content">
                    <h4 id="activeOrgsCount">0</h4>
                    <p>Active Organizations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="stat-content">
                    <h4 id="pendingOrgsCount">0</h4>
                    <p>Pending Approval</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ban text-danger"></i>
                </div>
                <div class="stat-content">
                    <h4 id="suspendedOrgsCount">0</h4>
                    <p>Suspended</p>
                </div>
            </div>
        </div>

        <!-- Search, Filter, and Sort Controls -->
        <div class="org-controls">
            <div class="search-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="orgSearch" placeholder="Search organizations..." class="search-input">
            </div>
            <div class="filter-group">
                <select id="orgStatusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                    <option value="inactive">Inactive</option>
                </select>
                <select id="orgTypeFilter" class="filter-select">
                    <option value="">All Types</option>
                    <option value="academic">Academic</option>
                    <option value="sports">Sports</option>
                    <option value="cultural">Cultural</option>
                    <option value="religious">Religious</option>
                </select>
                <select id="orgSortBy" class="filter-select">
                    <option value="">Sort By</option>
                    <option value="name-asc">Name (A-Z)</option>
                    <option value="name-desc">Name (Z-A)</option>
                    <option value="status-asc">Status (A-Z)</option>
                    <option value="status-desc">Status (Z-A)</option>
                    <option value="type-asc">Type (A-Z)</option>
                    <option value="type-desc">Type (Z-A)</option>
                    <option value="founded-asc">Founded (Oldest)</option>
                    <option value="founded-desc">Founded (Newest)</option>
                    <option value="members-asc">Members (Low-High)</option>
                    <option value="members-desc">Members (High-Low)</option>
                </select>
            </div>
        </div>

        <!-- Organizations Table -->
        <div class="table-container">
            <div class="table-header">
                <h4>Student Organizations</h4>
            </div>
            <table class="data-table" id="organizationsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>President</th>
                        <th>Status</th>
                        <th>Members</th>
                        <th>Last Activity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading organizations...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Organization Details Modal -->
<div id="organizationDetailsModal" class="org-details-modal" style="display: none;">
    <div class="org-details-modal-overlay" onclick="closeOrganizationDetailsModal()"></div>
    <div class="org-details-modal-container">
        <div class="org-details-modal-header">
            <h3><i class="fas fa-building"></i> Organization Details</h3>
            <button type="button" class="close-btn" onclick="closeOrganizationDetailsModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="org-details-modal-body" id="organizationDetailsContent">
            <!-- Content loaded dynamically -->
        </div>
    </div>
</div>

<!-- Calendar Section -->
<div id="calendar" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-calendar-alt"></i> Calendar</h3>
        </div>
        <div id="calendar-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>
        </div>
    </div>
</div>

<!-- Events Section -->
<div id="events" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-calendar-check"></i> Events Hub</h3>
        </div>
        <div id="events-hub-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading events...</p>
        </div>
    </div>
</div>

<!-- Reports Section -->
<div id="reports" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-chart-bar"></i> Reports & Analytics</h3>
        </div>
        <div id="analytics-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading analytics...</p>
        </div>
    </div>
</div>

<!-- Settings Section -->
<div id="settings" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="settings-container-inline">
            <!-- Header -->
            <div class="settings-header-inline">
                <h3><i class="fas fa-cog"></i> Settings</h3>
                <p>Manage your account settings and preferences</p>
            </div>

            <!-- Settings Content -->
            <div class="settings-body-inline">
                <!-- Tabs -->
                <div class="settings-tabs-inline">
                    <button class="settings-tab-inline active" data-tab="account-inline">
                        <i class="fas fa-user"></i> Account
                    </button>
                    <button class="settings-tab-inline" data-tab="signature-pin-inline">
                        <i class="fas fa-key"></i> Signature PIN
                    </button>
                    <button class="settings-tab-inline" data-tab="notifications-inline">
                        <i class="fas fa-bell"></i> Notifications
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="settings-content-inline">
                    <!-- Account Tab -->
                    <div class="settings-section-inline active" id="account-inline-section">
                        <h4>Account Information</h4>
                        
                        <div class="alert alert-info-inline">
                            <i class="fas fa-info-circle"></i>
                            Account settings are managed by the system administrator for this account type.
                        </div>
                        
                        <form id="accountFormInline" class="settings-form-inline">
                            <?php echo csrf_field(); ?>
                            <div class="form-group-inline">
                                <label for="username_inline">Username</label>
                                <input type="text" id="username_inline" value="<?php echo e(session('username')); ?>" disabled>
                                <small class="form-text-inline">Username cannot be changed</small>
                            </div>
                            
                            <div class="form-group-inline">
                                <label for="complete_name_inline">Full Name</label>
                                <input type="text" id="complete_name_inline" name="complete_name" 
                                       value="<?php echo e(ucwords(str_replace('_', ' ', session('username')))); ?>"
                                       disabled>
                            </div>
                            
                            <div class="form-group-inline">
                                <label for="user_email_inline">Email Address</label>
                                <input type="email" id="user_email_inline" name="user_email" 
                                       value="<?php echo e(session('user_email')); ?>"
                                       disabled>
                            </div>
                            
                            <div class="form-group-inline">
                                <label for="user_role_inline">Role</label>
                                <input type="text" id="user_role_inline" value="<?php echo e(ucwords(str_replace('_', ' ', session('user_role')))); ?>" disabled>
                                <small class="form-text-inline">Role is assigned by administrators</small>
                            </div>
                        </form>
                    </div>

                    <!-- Signature PIN Tab -->
                    <div class="settings-section-inline" id="signature-pin-inline-section">
                        <h4><i class="fas fa-key" style="margin-right: 8px;"></i> Signature PIN</h4>
                        <p class="text-muted-inline">Set your 6-digit PIN for approving events and signing documents</p>
                        
                        <!-- Current PIN Status -->
                        <div id="directorPinStatus" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i id="directorPinStatusIcon" class="fas fa-circle" style="font-size: 12px;"></i>
                                <span id="directorPinStatusText">Checking PIN status...</span>
                            </div>
                        </div>
                        
                        <!-- PIN Form -->
                        <form id="directorPinForm" onsubmit="saveDirectorPinSettings(event)" class="settings-form-inline">
                            <div class="form-group-inline" style="margin-bottom: 20px;">
                                <label for="directorCurrentPin">
                                    Current PIN <span id="directorCurrentPinRequired" style="color: #dc3545; display: none;">*</span>
                                </label>
                                <div style="position: relative; display: inline-block;">
                                    <input type="password" 
                                           id="directorCurrentPin" 
                                           name="current_pin"
                                           maxlength="6" 
                                           pattern="[0-9]{6}"
                                           placeholder="Enter current 6-digit PIN"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           style="width: 220px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                    <button type="button" onclick="toggleDirectorPinVisibility('directorCurrentPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="form-text-inline">Leave empty if you haven't set a PIN yet</small>
                            </div>
                            
                            <div class="form-group-inline" style="margin-bottom: 20px;">
                                <label for="directorNewPin">
                                    New PIN <span style="color: #dc3545;">*</span>
                                </label>
                                <div style="position: relative; display: inline-block;">
                                    <input type="password" 
                                           id="directorNewPin" 
                                           name="new_pin"
                                           maxlength="6" 
                                           pattern="[0-9]{6}"
                                           placeholder="Enter new 6-digit PIN"
                                           required
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           style="width: 220px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                    <button type="button" onclick="toggleDirectorPinVisibility('directorNewPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="form-text-inline">Must be exactly 6 digits (numbers only)</small>
                            </div>
                            
                            <div class="form-group-inline" style="margin-bottom: 25px;">
                                <label for="directorConfirmPin">
                                    Confirm New PIN <span style="color: #dc3545;">*</span>
                                </label>
                                <div style="position: relative; display: inline-block;">
                                    <input type="password" 
                                           id="directorConfirmPin" 
                                           name="confirm_pin"
                                           maxlength="6" 
                                           pattern="[0-9]{6}"
                                           placeholder="Confirm new 6-digit PIN"
                                           required
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                           style="width: 220px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                    <button type="button" onclick="toggleDirectorPinVisibility('directorConfirmPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="directorPinMatchError" style="color: #dc3545; margin-top: 5px; display: none;">
                                    <i class="fas fa-exclamation-circle"></i> PINs do not match
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 10px;">
                                <button type="submit" id="saveDirectorPinBtn" class="btn-primary-inline" style="padding: 12px 30px; border-radius: 8px; font-weight: 500;">
                                    <i class="fas fa-save"></i> Save PIN
                                </button>
                                <button type="button" onclick="resetDirectorPinForm()" class="btn-secondary-inline" style="padding: 12px 20px; border-radius: 8px;">
                                    <i class="fas fa-undo"></i> Reset
                                </button>
                            </div>
                        </form>
                        
                        <!-- PIN Usage Information -->
                        <div style="margin-top: 30px; background: #e7f3ff; border-radius: 12px; padding: 20px; border-left: 4px solid #22c55e;">
                            <h5 style="margin: 0 0 10px 0; color: #1e3a8a;"><i class="fas fa-info-circle"></i> PIN Usage</h5>
                            <ul style="margin: 0; padding-left: 20px; color: #333;">
                                <li style="margin-bottom: 5px;">Your PIN is used to digitally sign and approve event requests</li>
                                <li style="margin-bottom: 5px;">Keep your PIN confidential - do not share it with anyone</li>
                                <li style="margin-bottom: 5px;">As Campus Director, your signature will be positioned on the right side of documents</li>
                                <li>You can change your PIN at any time from this settings page</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Notifications Tab -->
                    <div class="settings-section-inline" id="notifications-inline-section">
                        <h4>Notification Preferences</h4>
                        <p class="text-muted-inline">Configure how you receive notifications.</p>
                        
                        <div class="notification-options-inline">
                            <div class="notification-option-inline">
                                <div class="option-info-inline">
                                    <h5>Email Notifications</h5>
                                    <p>Receive important updates via email</p>
                                </div>
                                <label class="toggle-switch-inline">
                                    <input type="checkbox" id="email_notifications_inline" checked>
                                    <span class="toggle-slider-inline"></span>
                                </label>
                            </div>
                            
                            <div class="notification-option-inline">
                                <div class="option-info-inline">
                                    <h5>System Alerts</h5>
                                    <p>Get notified about system updates and maintenance</p>
                                </div>
                                <label class="toggle-switch-inline">
                                    <input type="checkbox" id="system_alerts_inline" checked>
                                    <span class="toggle-slider-inline"></span>
                                </label>
                            </div>
                            
                            <div class="notification-option-inline">
                                <div class="option-info-inline">
                                    <h5>Approval Notifications</h5>
                                    <p>Receive notifications for pending approvals</p>
                                </div>
                                <label class="toggle-switch-inline">
                                    <input type="checkbox" id="approval_notifications_inline" checked>
                                    <span class="toggle-slider-inline"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Removed dashboard stats, Campus Director actions, and recent activity sections -->

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --accent: #1177bb;
    --bg: #f7fbfd;
    --primary: #0a567f;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
}

/* Events Hub Embedded Styles */
#events-hub-container .events-hub-container {
    padding: 0;
}

#events-hub-container .page-title {
    display: none; /* Hide duplicate title since we already have section header */
}

#events-hub-container .filters-bar {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    border: 1px solid #dee2e6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

#events-hub-container .filters-row {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

#events-hub-container .filter-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

#events-hub-container .filter-item label {
    font-size: 14px;
    color: #495057;
    white-space: nowrap;
    margin: 0;
    font-weight: 500;
}

#events-hub-container .filter-item select,
#events-hub-container .filter-item input[type="date"],
#events-hub-container .filter-item input[type="text"] {
    padding: 10px 14px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: border-color 0.2s, box-shadow 0.2s;
}

#events-hub-container .filter-item select:focus,
#events-hub-container .filter-item input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    outline: none;
}

#events-hub-container .filter-item select {
    min-width: 150px;
    cursor: pointer;
}

#events-hub-container .filter-item input[type="text"] {
    min-width: 250px;
}

#events-hub-container .filter-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: white;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    cursor: pointer;
    transition: all 0.2s;
}

#events-hub-container .filter-checkbox:hover {
    border-color: #007bff;
    background: #f8f9ff;
}

#events-hub-container .filter-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #007bff;
}

#events-hub-container .filter-checkbox label {
    font-size: 14px;
    color: #495057;
    cursor: pointer;
    margin: 0;
    font-weight: 500;
}

#events-hub-container .events-list {
    background: white;
    border-radius: 12px;
    border: 1px solid #dee2e6;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

#events-hub-container .event-item {
    padding: 20px 25px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    transition: background 0.2s;
}

#events-hub-container .event-item:hover {
    background: #f8f9ff;
}

#events-hub-container .event-item:last-child {
    border-bottom: none;
}

#events-hub-container .event-content {
    flex: 1;
}

#events-hub-container .event-title {
    font-size: 1.15rem;
    font-weight: 600;
    color: #007bff;
    margin: 0 0 8px 0;
    cursor: pointer;
    transition: color 0.2s;
}

#events-hub-container .event-title:hover {
    color: #0056b3;
    text-decoration: underline;
}

#events-hub-container .event-description {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 10px;
    line-height: 1.6;
}

#events-hub-container .event-info {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 8px;
}

#events-hub-container .event-info i {
    width: 16px;
    color: #007bff;
}

#events-hub-container .event-date {
    font-size: 13px;
    color: #495057;
    font-weight: 500;
}

#events-hub-container .event-date i {
    color: #007bff;
}

#events-hub-container .event-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    min-width: 130px;
}

#events-hub-container .status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

#events-hub-container .btn-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
}

#events-hub-container .btn-primary:hover {
    background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

#events-hub-container .no-events {
    text-align: center;
    padding: 80px 20px;
    color: #6c757d;
}

#events-hub-container .no-events i {
    font-size: 5rem;
    color: #dee2e6;
    margin-bottom: 20px;
    display: block;
}

#events-hub-container .no-events h3 {
    margin-bottom: 10px;
    color: #495057;
    font-weight: 600;
}

#events-hub-container .no-events p {
    color: #6c757d;
}

@media (max-width: 768px) {
    #events-hub-container .filters-row {
        flex-direction: column;
        align-items: stretch;
    }
    
    #events-hub-container .filter-item {
        width: 100%;
    }
    
    #events-hub-container .filter-item select,
    #events-hub-container .filter-item input {
        width: 100%;
        min-width: 100%;
    }
    
    #events-hub-container .event-item {
        flex-direction: column;
    }
    
    #events-hub-container .event-actions {
        flex-direction: row;
        width: 100%;
        justify-content: space-between;
        align-items: center;
    }
}

/* Settings Section Inline Styles */
.settings-container-inline {
    max-width: 100%;
}

.settings-header-inline {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 25px 30px;
    border-radius: 12px 12px 0 0;
    color: white;
}

.settings-header-inline h3 {
    margin: 0 0 5px 0;
    font-size: 1.5rem;
    font-weight: 700;
}

.settings-header-inline p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.settings-body-inline {
    background: white;
    border-radius: 0 0 12px 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.settings-tabs-inline {
    display: flex;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.settings-tab-inline {
    flex: 1;
    padding: 16px 20px;
    text-align: center;
    cursor: pointer;
    border: none;
    background: none;
    color: #6b7280;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.settings-tab-inline:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.settings-tab-inline.active {
    color: #667eea;
    border-bottom-color: #667eea;
    background: white;
}

.settings-content-inline {
    padding: 25px 30px;
}

.settings-section-inline {
    display: none;
}

.settings-section-inline.active {
    display: block;
}

.settings-section-inline h4 {
    margin: 0 0 20px 0;
    font-size: 1.2rem;
    color: #1f2937;
    font-weight: 600;
}

.settings-form-inline {
    max-width: 500px;
}

.form-group-inline {
    margin-bottom: 18px;
}

.form-group-inline label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
    font-size: 13px;
}

.form-group-inline input {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-group-inline input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group-inline input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-text-inline {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    color: #9ca3af;
}

.alert-info-inline {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #7dd3fc;
    font-size: 14px;
}

.security-card-inline {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.btn-primary-inline {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary-inline:hover {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
}

.btn-primary-inline:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-secondary-inline {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary-inline:hover {
    background: #e2e8f0;
    color: #475569;
}

.security-header-inline {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.security-header-inline > i {
    font-size: 20px;
    color: #667eea;
    margin-top: 2px;
}

.security-header-inline h5 {
    margin: 0 0 4px 0;
    font-size: 1rem;
    color: #1f2937;
}

.security-header-inline p {
    margin: 0;
    font-size: 13px;
    color: #6b7280;
}

.status-badge-inline {
    padding: 5px 12px;
    border-radius: 16px;
    font-size: 11px;
    font-weight: 600;
    margin-left: auto;
}

.status-badge-inline.enabled {
    background: #dcfce7;
    color: #15803d;
}

.status-badge-inline.disabled {
    background: #fef3c7;
    color: #d97706;
}

.text-muted-inline {
    color: #6b7280;
    font-size: 14px;
    margin-bottom: 20px;
}

.notification-options-inline {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.notification-option-inline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.option-info-inline h5 {
    margin: 0 0 4px 0;
    font-size: 0.95rem;
    color: #1f2937;
}

.option-info-inline p {
    margin: 0;
    font-size: 13px;
    color: #6b7280;
}

.toggle-switch-inline {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 26px;
}

.toggle-switch-inline input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider-inline {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.3s;
    border-radius: 26px;
}

.toggle-slider-inline:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

input:checked + .toggle-slider-inline {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

input:checked + .toggle-slider-inline:before {
    transform: translateX(20px);
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #002b5c, #1177bb);
    border-radius: 10px;
    transition: all 0.3s ease;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #1177bb, #1a4d8f);
    box-shadow: 0 0 10px rgba(17, 119, 187, 0.5);
}

/* Smooth scroll */
* {
    scroll-behavior: smooth;
}

body {
    background: var(--bg);
    color: #333;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    padding: 0;
}

/* Header */
.main-header {
    background: linear-gradient(90deg, #002b5c, #1177bb);
    color: #fff;
    padding: 15px 20px;
    margin: -20px -20px 20px -20px;
    border-radius: 0 0 10px 10px;
}

.topbar {
    position: sticky;
    top: 0;
    background: #002b5c;
    padding: 10px;
    z-index: 1001;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-logo {
    height: 44px;
    width: auto;
}

.header-text h1 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
}

.header-text p {
    font-size: 13px;
    opacity: 0.9;
    margin: 0;
}

.header-clock {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    color: rgba(255,255,255,0.95);
}

#director-clock {
    font-weight: 700;
    font-size: 16px;
}

#director-date {
    font-size: 12px;
    opacity: 0.95;
}

.logout-btn {
    background: transparent;
    color: #fff;
    border: none;
    padding: 8px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.logout-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.logout-btn:hover::before {
    width: 200px;
    height: 200px;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.1);
    transform: scale(1.05);
}

.logout-btn:active {
    transform: scale(0.95);
}

/* Sidebar - Fixed/Sticky with Toggle - Force Visibility */
.sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    height: calc(100vh - 80px) !important;
    width: 250px !important;
    background: #002b5c !important;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1) !important;
    z-index: 1000 !important;
    transition: transform 0.3s ease !important;
    overflow-y: auto !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.sidebar.collapsed {
    width: 60px !important;
    transform: translateX(0) !important;
}

/* Ensure sidebar is visible by default */
.sidebar:not(.collapsed) {
    transform: translateX(0) !important;
}

.sidebar .topbar {
    position: sticky !important;
    top: 0 !important;
    background: #002b5c !important;
    padding: 15px 20px !important;
    z-index: 1001 !important;
    border-bottom: 1px solid rgba(255,255,255,0.1) !important;
    display: block !important;
}

.menu-toggle {
    background: none;
    border: none;
    color: #fff;
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    justify-content: flex-start;
}

.menu-toggle:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(5px);
}

.menu-toggle:active {
    transform: scale(0.95);
}

.menu-label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    transition: opacity 0.3s ease;
}

.menu-icon {
    font-size: 16px;
    transition: transform 0.3s ease;
}

.menu-toggle:hover .menu-icon {
    transform: rotate(90deg);
}

.sidebar.collapsed .menu-label {
    display: none !important;
}

.sidebar.collapsed .menu-toggle {
    justify-content: center !important;
    padding: 15px 8px !important;
}

.sidebar .menu {
    list-style: none !important;
    padding: 20px 0 !important;
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu li {
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu li a {
    display: flex !important;
    align-items: center !important;
    padding: 15px 20px !important;
    color: rgba(255,255,255,0.8) !important;
    text-decoration: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border-left: 3px solid transparent !important;
    white-space: nowrap !important;
    position: relative !important;
}

.sidebar .menu li a::after {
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

.sidebar .menu li a:hover,
.sidebar .menu li a.active {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border-left-color: #60a5fa;
    transform: translateX(5px);
}

.sidebar .menu li a:hover::after,
.sidebar .menu li a.active::after {
    width: 100% !important;
}

.sidebar .menu li a i {
    width: 20px;
    margin-right: 15px;
    font-size: 16px;
    text-align: center;
    flex-shrink: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar .menu li a:hover i,
.sidebar .menu li a.active i {
    transform: scale(1.2) rotate(5deg);
    color: #60a5fa;
}

.sidebar .menu li a span {
    font-weight: 500;
    font-size: 14px;
    opacity: 1;
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .menu li a span {
    display: none !important;
}

.sidebar.collapsed .menu li a {
    justify-content: center !important;
    padding: 15px 8px !important;
    border-left: none !important;
}

.sidebar.collapsed .menu li a i {
    margin-right: 0 !important;
}

/* Responsive layout adjustments for collapsed sidebar */
.sidebar.collapsed ~ .main-content .dashboard-stats,
.sidebar.collapsed ~ .main-content .sas-actions,
.sidebar.collapsed ~ .main-content .content-section,
.sidebar.collapsed ~ .main-content .dashboard-content {
    margin-left: 80px !important;
    width: calc(100% - 100px) !important;
    transition: margin-left 0.3s ease, width 0.3s ease;
}

/* Adjust main content when sidebar is collapsed */
body:has(.sidebar.collapsed) .dashboard-stats,
body:has(.sidebar.collapsed) .sas-actions,
body:has(.sidebar.collapsed) .content-section,
body:has(.sidebar.collapsed) .dashboard-content {
    margin-left: 80px !important;
    width: calc(100% - 100px) !important;
    transition: margin-left 0.3s ease, width 0.3s ease;
}

/* Main content area adjustments */
.main-content {
    transition: margin-left 0.3s ease;
}

/* Clean sidebar styling - remove debug styles */
aside.sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    width: 250px !important;
    height: calc(100vh - 80px) !important;
    background: #002b5c !important;
    z-index: 9999 !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    transition: width 0.3s ease !important;
}

/* Clean menu toggle styling */
.menu-toggle {
    background: transparent !important;
    color: white !important;
    border: none !important;
    padding: 10px !important;
    display: flex !important;
    cursor: pointer !important;
}

.menu-toggle:hover {
    background: rgba(255,255,255,0.1) !important;
}

/* Dashboard Stats */
.dashboard-stats {
    display: grid;
    margin: 100px 20px 20px 270px;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    display: flex;
    margin-left: auto;
    margin-right: auto;
    align-items: center;
    gap: 50px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--accent), #1488cc);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 20px;
    color: #fff;
}

.stat-content h3 {
    font-size: 1.8rem;
    color: #002b5c;
    margin: 0;
    font-weight: 700;
}

.stat-content p {
    color: #666;
    margin: 5px 0 0 0;
    font-weight: 500;
    font-size: 13px;
}

/* SAS Actions */
.sas-actions {
    background: #fff;
    padding: 50px;
    border-radius: 12px;
    margin: 20px 20px 20px 270px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.sas-actions h3 {
    margin: 0 0 20px 0;
    color: #002b5c;
    font-size: 18px;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    background: #fff;
    border: 2px solid #e9ecef;
    padding: 5px;
    border-radius: 10px;
    border-color: #000000ff;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-align: center;
}

.action-btn:hover {
    border-color: var(--accent);
    background: #f8f9fa;
    transform: translateY(-1px);
}

.action-btn i {
    margin-top: 8px;
    font-size: 24px;
    color: var(--accent);
}

.action-btn span {
    font-weight: 500;
    color: #000000ff;
}

/* Content Sections */
.dashboard-content {
    display: block;
    margin: 20px 20px 20px 270px;
    width: calc(100% - 290px);
    max-width: calc(100vw - 300px);
    padding: 0;
    background: transparent;
    border-radius: 0;
    box-shadow: none;
}

.content-section {
    background: #fff;
    padding: 20px;
    margin: 0 0 20px 0;
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.content-section.large {
    grid-row: span 2;
}

.content-section.full-width {
    grid-column: 1 / -1;
    background: #fff;
    padding: 20px;
    margin: 0;
    width: 100%;
    min-height: calc(100vh - 200px);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8f9fa;
}

.section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 18px;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input, .filter-select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

/* Tables */
.table-container {
    overflow-x: auto;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

.data-table th, .data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
}

.data-table tbody tr:hover {
    background: #f8f9fa;
}

.org-name strong {
    display: block;
    color: #002b5c;
    font-weight: 600;
}

.org-name small {
    color: #6c757d;
    font-size: 12px;
}

/* Badges */
.status-badge, .role-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

/* Quick Stats */
.quick-stats {
    display: flex;
    gap: 20px;
    margin: 15px 0;
    justify-content: space-around;
}

.quick-stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: var(--accent);
}

.stat-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
}

/* Buttons */
.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-xs { padding: 6px 10px; font-size: 12px; }
.btn-sm { padding: 8px 12px; font-size: 14px; }

.btn-primary { background: var(--primary); color: white; }
.btn-secondary { background: var(--secondary); color: white; }
.btn-success { background: var(--success); color: white; }
.btn-info { background: var(--info); color: white; }
.btn-warning { background: var(--warning); color: #212529; }
.btn-danger { background: var(--danger); color: white; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.action-buttons {
    display: flex;
    gap: 6px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 15px;
}

/* Activity List */
.activity-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid transparent;
}

.activity-item:hover {
    background: #e9ecef;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.activity-icon.bg-success {
    background: var(--success);
}

.activity-icon.bg-info {
    background: var(--info);
}

.activity-icon.bg-warning {
    background: var(--warning);
}

.activity-content {
    flex: 1;
}

.activity-content p {
    margin: 0 0 5px 0;
    color: #495057;
}

.activity-content small {
    color: #6c757d;
    font-size: 12px;
}

/* ========================================
   Director Signature Modal Styles
   ======================================== */
.director-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 10000;
    display: flex;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(2px);
}

.director-modal-container {
    background: white;
    border-radius: 12px;
    max-width: 700px;
    width: 95%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.director-signature-modal {
    max-width: 900px !important;
    width: 95%;
}

.director-modal-header {
    position: sticky;
    top: 0;
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    color: white;
    padding: 18px 25px;
    border-radius: 12px 12px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 10;
}

.director-modal-header h4 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.director-close-btn {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.director-close-btn:hover {
    background: rgba(255,255,255,0.3);
}

.director-modal-body {
    padding: 25px;
}

.director-modal-footer {
    padding: 15px 25px;
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
    border-radius: 0 0 12px 12px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.director-event-info {
    border-left: 4px solid #3b82f6;
}

.director-documents-list .list-group-item {
    border-left: 3px solid transparent;
    transition: all 0.3s ease;
}

.director-documents-list .list-group-item:hover {
    border-left-color: #3b82f6;
    background: #f8f9fa;
}

/* Director Step Indicator */
.director-steps {
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.step-number {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    background: #e9ecef;
    color: #6c757d;
    transition: all 0.3s ease;
}

.step-number.active {
    background: #3b82f6;
    color: white;
}

.step-number.completed {
    background: #28a745;
    color: white;
}

.step-label {
    font-size: 0.85rem;
    color: #6c757d;
}

.step-divider {
    padding: 0 10px;
}

#documentCanvas {
    cursor: crosshair;
}

#signaturePlacementMarker {
    transition: transform 0.1s ease;
}

.director-signature-pad-container {
    border: 2px solid #3b82f6;
    border-radius: 8px;
    background: white;
    overflow: hidden;
}

.director-signature-pad-container canvas {
    display: block;
    width: 100%;
    cursor: crosshair;
    touch-action: none;
}

.director-upload-area {
    background: #f8f9fa;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.director-signature-section .nav-tabs .nav-link {
    color: #666;
    border: none;
    padding: 8px 16px;
}

.director-signature-section .nav-tabs .nav-link.active {
    color: #3b82f6;
    border-bottom: 2px solid #3b82f6;
    background: none;
}

/* Director Toast Notification */
.director-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10001;
    animation: directorSlideIn 0.3s ease;
}

@keyframes directorSlideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.director-toast-content {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    min-width: 300px;
}

.director-toast.success .director-toast-content {
    border-left: 4px solid #28a745;
}

.director-toast.error .director-toast-content {
    border-left: 4px solid #dc3545;
}

.director-toast.warning .director-toast-content {
    border-left: 4px solid #ffc107;
}

.director-toast-icon {
    font-size: 1.2rem;
}

.director-toast.success .director-toast-icon {
    color: #28a745;
}

.director-toast.error .director-toast-icon {
    color: #dc3545;
}

.director-toast.warning .director-toast-icon {
    color: #ffc107;
}

.director-toast-close {
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 5px;
    font-size: 1rem;
}

.director-toast-close:hover {
    color: #333;
}

/* Signature Progress Badges */
.signature-step {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    margin-right: 8px;
    margin-bottom: 5px;
}

.signature-step.completed {
    background: #d4edda;
    color: #155724;
}

.signature-step.pending {
    background: #fff3cd;
    color: #856404;
}

.signature-step.current {
    background: #cce5ff;
    color: #004085;
    font-weight: 600;
}

.signature-step.skipped {
    background: #e2e3e5;
    color: #6c757d;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Organization Hub API Base for Director -->
<script>
    var ORG_HUB_API_BASE = '/director';
</script>
<script src="<?php echo e(asset('js/organization-hub.js')); ?>"></script>
<!-- PDF.js for document preview -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    // Set PDF.js worker
    if (typeof pdfjsLib !== 'undefined') {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }
</script>
<script>
    // Update clock and date
    function updateDateTime() {
        const now = new Date();
        const timeElement = document.getElementById('director-clock');
        const dateElement = document.getElementById('director-date');
        
        if (timeElement && dateElement) {
            const timeOptions = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            const dateOptions = { 
                weekday: 'long',
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            
            timeElement.textContent = now.toLocaleTimeString('en-US', timeOptions);
            dateElement.textContent = now.toLocaleDateString('en-US', dateOptions);
        }
    }

    // Initialize clock update and menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Menu toggle functionality with dynamic content adjustment
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                menuToggle.setAttribute('aria-expanded', !isCollapsed);
                
                // Adjust main content margins dynamically
                const elements = document.querySelectorAll('.dashboard-stats, .sas-actions, .content-section');
                elements.forEach(element => {
                    if (isCollapsed) {
                        element.style.marginLeft = '80px';
                    } else {
                        element.style.marginLeft = '270px';
                    }
                });
            });
        }
    });

    function logout() {
        confirmLogout();
    }

    // Show/Hide Dashboard Sections
    function showSection(sectionName) {
        // Ensure sidebar is visible (if sidebar exists)
        const sidebar = document.querySelector('.director-sidebar, .sidebar, aside');
        if (sidebar) {
            sidebar.style.display = 'block';
            sidebar.style.visibility = 'visible';
            sidebar.style.opacity = '1';
            console.log('Director sidebar visibility ensured');
        }
        
        // Hide all dashboard content sections
        const allSections = document.querySelectorAll('.dashboard-content');
        allSections.forEach(section => {
            section.style.display = 'none';
        });
        
        // Show the requested section
        const targetSection = document.getElementById(sectionName);
        if (targetSection) {
            targetSection.style.display = 'block';
        }
        
        // Update localStorage and dispatch event for user icon visibility
        localStorage.setItem('activeCdSection', sectionName);
        window.dispatchEvent(new CustomEvent('cdMenuChanged', {
            detail: { section: sectionName }
        }));
    }

    // Load pending documents when document-approvals section is shown
    document.addEventListener('DOMContentLoaded', function() {
        const originalShowSection = window.showSection;
        if (originalShowSection) {
            window.showSection = function(sectionName) {
                originalShowSection(sectionName);
                if (sectionName === 'document-approvals') {
                    loadPendingDocumentsForRole('directorPendingDocumentsTable', 'directorPendingDocsCount');
                } else if (sectionName === 'approvals') {
                    loadCdApprovals();
                    loadCdStatistics();
                } else if (sectionName === 'leaderboard') {
                    loadStandaloneLeaderboard();
                } else if (sectionName === 'reports') {
                    loadAnalytics();
                } else if (sectionName === 'finance') {
                    loadFinance();
                } else if (sectionName === 'events') {
                    loadEvents();
                } else if (sectionName === 'calendar') {
                    loadCalendar();
                } else if (sectionName === 'event-requests') {
                    loadDirectorEventRequests();
                } else if (sectionName === 'pending-signatures') {
                    loadDirectorPendingSignatures();
                } else if (sectionName === 'organizations') {
                    // Load director organizations list when section is shown
                    setTimeout(loadDirectorOrganizations, 100);
                }
            };
        }
        
        // Check URL parameters and show appropriate section
        const urlParams = new URLSearchParams(window.location.search);
        const section = urlParams.get('section');
        
        if (section === 'finance') {
            if (window.showSection) window.showSection('finance');
        } else if (section === 'reports') {
            if (window.showSection) window.showSection('reports');
        } else if (section === 'calendar') {
            if (window.showSection) window.showSection('calendar');
        } else if (section === 'leaderboard') {
            if (window.showSection) window.showSection('leaderboard');
        } else if (section === 'events') {
            if (window.showSection) window.showSection('events');
        } else if (section === 'approvals') {
            if (window.showSection) window.showSection('approvals');
        } else if (section === 'event-requests') {
            if (window.showSection) window.showSection('event-requests');
        } else if (section === 'pending-signatures') {
            if (window.showSection) window.showSection('pending-signatures');
        }
        
        // Also handle menu clicks directly
        document.querySelectorAll('[data-section]').forEach(link => {
            link.addEventListener('click', function(e) {
                const section = this.getAttribute('data-section');
                if (section === 'leaderboard') {
                    loadStandaloneLeaderboard();
                } else if (section === 'reports') {
                    loadAnalytics();
                } else if (section === 'finance') {
                    loadFinance();
                } else if (section === 'events') {
                    loadEvents();
                } else if (section === 'calendar') {
                    loadCalendar();
                } else if (section === 'approvals') {
                    loadCdApprovals();
                    loadCdStatistics();
                } else if (section === 'event-requests') {
                    loadDirectorEventRequests();
                } else if (section === 'pending-signatures') {
                    loadDirectorPendingSignatures();
                }
            });
        });
    });

    // Load Leaderboard Content
    let leaderboardLoaded = false;
    function loadStandaloneLeaderboard() {
        if (leaderboardLoaded) return;
        
        const container = document.getElementById('standalone-leaderboard-container');
        if (!container) return;
        
        fetch('<?php echo e(route("analytics.leaderboard")); ?>')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                leaderboardLoaded = true;
            })
            .catch(error => {
                console.error('Error loading leaderboard:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard. Please try again.</div>';
            });
    }

    // Load Analytics Content
    let analyticsLoaded = false;
    function loadAnalytics() {
        if (analyticsLoaded) return;
        
        const container = document.getElementById('analytics-container');
        if (!container) return;
        
        fetch('<?php echo e(route("analytics.dashboard")); ?>?section=reports')
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const content = doc.querySelector('.container-fluid') || doc.body;
                container.innerHTML = content.innerHTML;
                
                // Initialize charts after content is loaded
                analyticsLoaded = true;
                
                // Re-initialize Chart.js charts if needed
                setTimeout(() => {
                    if (typeof initializeCharts === 'function') {
                        initializeCharts();
                    }
                }, 100);
            })
            .catch(error => {
                console.error('Error loading analytics:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading analytics. Please try again.</div>';
            });
    }

    // Load Finance Content
    let financeLoaded = false;
    function loadFinance() {
        if (financeLoaded) return;
        
        const container = document.getElementById('finance-container');
        if (!container) return;
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance data...</p></div>';
        
        fetch('<?php echo e(route("finance.reports.partial")); ?>')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                financeLoaded = true;
            })
            .catch(error => {
                console.error('Error loading finance:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;">Error loading finance data. <a href="<?php echo e(route("finance.reports.index")); ?>" class="alert-link">Click here</a> to open Finance Reports directly.</div>';
            });
    }
    
    // View finance report details in modal (global function for AJAX-loaded content)
    function viewFinanceReport(reportId) {
        // Fetch report details
        fetch(`/finance/reports/${reportId}?format=json`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const report = data.report;
                    
                    // Build modal content
                    let modalContent = `
                        <div id="financeReportViewModal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; display: flex; align-items: center; justify-content: center;" onclick="if(event.target === this) this.remove();">
                            <div style="background: white; border-radius: 12px; width: 90%; max-width: 700px; max-height: 85vh; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
                                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center;">
                                    <h3 style="margin: 0; font-size: 1.3rem;"><i class="fas fa-file-invoice-dollar"></i> Finance Report #${report.finance_id}</h3>
                                    <button onclick="document.getElementById('financeReportViewModal').remove()" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; font-size: 18px;">×</button>
                                </div>
                                <div style="padding: 25px; max-height: 60vh; overflow-y: auto;">
                                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Event Name</label>
                                            <p style="margin: 0; font-weight: 600;">${report.event_name}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Organization</label>
                                            <p style="margin: 0; font-weight: 600;">${report.organization_name}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">College</label>
                                            <p style="margin: 0;">${report.college || 'N/A'}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Event Date</label>
                                            <p style="margin: 0;">${report.event_date}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Status</label>
                                            <p style="margin: 0;"><span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: ${report.status === 'SUBMITTED' ? '#28a745' : (report.status === 'DRAFT' ? '#6c757d' : '#17a2b8')}; color: white;">${report.status}</span></p>
                                        </div>
                                    </div>
                                    
                                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; text-align: center;">
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Total Income</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #28a745;">₱${parseFloat(report.total_income).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Total Expenses</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #dc3545;">₱${parseFloat(report.total_expenses).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Net Amount</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: ${parseFloat(report.net_amount) >= 0 ? '#28a745' : '#dc3545'};">₱${parseFloat(report.net_amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    ${report.remarks ? `
                                    <div style="margin-bottom: 20px;">
                                        <label style="font-size: 12px; color: #6c757d;">Remarks/Notes</label>
                                        <p style="margin: 0; background: #fff3cd; padding: 10px; border-radius: 6px;">${report.remarks}</p>
                                    </div>
                                    ` : ''}
                                    
                                    ${report.expenses && report.expenses.length > 0 ? `
                                    <div style="margin-bottom: 20px;">
                                        <h5 style="margin: 0 0 10px 0; color: #dc3545;"><i class="fas fa-minus-circle"></i> Expenses</h5>
                                        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                            <thead style="background: #f8f9fa;">
                                                <tr>
                                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #dee2e6;">Description</th>
                                                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #dee2e6;">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${report.expenses.map(exp => `
                                                    <tr>
                                                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${exp.description}</td>
                                                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #eee;">₱${parseFloat(exp.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                    ` : ''}
                                    
                                    ${report.income && report.income.length > 0 ? `
                                    <div>
                                        <h5 style="margin: 0 0 10px 0; color: #28a745;"><i class="fas fa-plus-circle"></i> Income</h5>
                                        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                            <thead style="background: #f8f9fa;">
                                                <tr>
                                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #dee2e6;">Description</th>
                                                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #dee2e6;">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${report.income.map(inc => `
                                                    <tr>
                                                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${inc.description}</td>
                                                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #eee;">₱${parseFloat(inc.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                    ` : ''}
                                </div>
                                <div style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #e9ecef; text-align: right;">
                                    <button onclick="document.getElementById('financeReportViewModal').remove()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer;">Close</button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Remove existing modal if any
                    const existingModal = document.getElementById('financeReportViewModal');
                    if (existingModal) existingModal.remove();
                    
                    // Add modal to body
                    document.body.insertAdjacentHTML('beforeend', modalContent);
                } else {
                    throw new Error(data.message || 'Report not found');
                }
            })
            .catch(error => {
                console.error('Error loading report:', error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load finance report details.',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert('Failed to load finance report details.');
                }
            });
    }
    
    // Apply finance filters with AJAX (global function for AJAX-loaded content)
    function applyFinanceFilters() {
        const container = document.getElementById('finance-container');
        if (!container) {
            console.error('Finance container not found');
            return;
        }
        
        // Get filter values
        const status = document.getElementById('financeStatusFilter')?.value || '';
        const college = document.getElementById('financeCollegeFilter')?.value || '';
        const dateFrom = document.getElementById('financeDateFrom')?.value || '';
        const dateTo = document.getElementById('financeDateTo')?.value || '';
        const sort = document.getElementById('financeSortFilter')?.value || 'newest';
        
        // Build query string
        const params = new URLSearchParams();
        if (status) params.append('status', status);
        if (college) params.append('college', college);
        if (dateFrom) params.append('date_from', dateFrom);
        if (dateTo) params.append('date_to', dateTo);
        if (sort) params.append('sort', sort);
        
        // Show loading
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance reports...</p></div>';
        
        // Fetch filtered data
        fetch('/finance/reports/partial?' + params.toString())
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading finance reports:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;">Error loading finance reports. Please try again.</div>';
            });
    }

    // Load Events Content
    let eventsLoaded = false;
    function loadEvents() {
        if (eventsLoaded) return;
        
        const container = document.getElementById('events-hub-container');
        if (!container) return;
        
        fetch('<?php echo e(route("sas.events-hub.index")); ?>?ajax=1')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                eventsLoaded = true;
                
                // Re-initialize filter form handlers
                initEventsHubFilters();
            })
            .catch(error => {
                console.error('Error loading events:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading events. <a href="<?php echo e(route("sas.events-hub.index")); ?>" class="alert-link">Click here</a> to open Events Hub directly.</div>';
            });
    }
    
    // Initialize Events Hub filter handlers
    function initEventsHubFilters() {
        const filterForm = document.getElementById('filterForm');
        if (!filterForm) return;
        
        // Auto-submit form on filter change
        filterForm.querySelectorAll('select, input[type="checkbox"]').forEach(element => {
            element.addEventListener('change', function() {
                submitEventsFilter();
            });
        });

        // Submit on date change
        const dateFrom = filterForm.querySelector('#date_from');
        const dateTo = filterForm.querySelector('#date_to');
        if (dateFrom) dateFrom.addEventListener('change', submitEventsFilter);
        if (dateTo) dateTo.addEventListener('change', submitEventsFilter);

        // Search with debounce
        let searchTimeout;
        const searchInput = filterForm.querySelector('#search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(submitEventsFilter, 500);
            });
        }
    }
    
    function submitEventsFilter() {
        const form = document.getElementById('filterForm');
        if (!form) return;
        
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        params.set('ajax', '1');
        
        const container = document.getElementById('events-hub-container');
        container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading events...</p>';
        
        fetch('<?php echo e(route("sas.events-hub.index")); ?>?' + params.toString())
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                initEventsHubFilters();
            })
            .catch(error => {
                console.error('Error loading filtered events:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading events.</div>';
            });
    }
    
    // View event details in modal
    function viewEventInDashboard(eventId) {
        fetch('/events-hub/' + eventId + '?format=json')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: data.event.event_name,
                        html: `
                            <div style="text-align: left;">
                                <p><strong>Description:</strong> ${data.event.description || 'No description'}</p>
                                <p><strong>Organization:</strong> ${data.event.organization_name}</p>
                                <p><strong>Location:</strong> ${data.event.location}</p>
                                <p><strong>Date:</strong> ${data.event.start_date} - ${data.event.end_date}</p>
                                <p><strong>Status:</strong> <span class="badge" style="background: ${getEventStatusColor(data.event.event_status)}; color: white; padding: 4px 8px; border-radius: 4px;">${data.event.event_status}</span></p>
                            </div>
                        `,
                        width: 600,
                        showCloseButton: true,
                        showConfirmButton: false
                    });
                }
            })
            .catch(error => {
                console.error('Error loading event details:', error);
                Swal.fire('Error', 'Failed to load event details', 'error');
            });
    }
    
    function getEventStatusColor(status) {
        const colors = {
            'COMPLETED': '#28a745',
            'ONGOING': '#ffc107',
            'PENDING': '#6c757d',
            'APPROVED': '#17a2b8',
            'UPCOMING': '#007bff'
        };
        return colors[status?.toUpperCase()] || '#6c757d';
    }

    // Load Calendar Content
    let calendarLoaded = false;
    function loadCalendar() {
        if (calendarLoaded) return;
        
        const container = document.getElementById('calendar-container');
        if (!container) return;
        
        container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>';
        
        fetch('<?php echo e(route("calendar.index")); ?>?ajax=1')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                calendarLoaded = true;
                
                // Execute scripts that were loaded via AJAX
                const scripts = container.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    if (oldScript.src) {
                        newScript.src = oldScript.src;
                    } else {
                        newScript.textContent = oldScript.textContent;
                    }
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            })
            .catch(error => {
                console.error('Error loading calendar:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading calendar. Please try again.</div>';
            });
    }

    // ========== CD APPROVALS FUNCTIONS ==========
    let currentCdFilter = 'all';

    async function loadCdStatistics() {
        try {
            const response = await fetch('/cd/approvals/statistics');
            
            // Check if response is OK and is JSON
            if (!response.ok) {
                console.warn('CD statistics endpoint returned status:', response.status);
                return;
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('CD statistics endpoint did not return JSON');
                return;
            }
            
            const data = await response.json();
            
            if (data.success) {
                const pendingEl = document.getElementById('cdPendingCount');
                const reviewEl = document.getElementById('cdUnderReviewCount');
                const approvedEl = document.getElementById('cdApprovedCount');
                const rejectedEl = document.getElementById('cdRejectedCount');
                
                if (pendingEl) pendingEl.textContent = data.pending || 0;
                if (reviewEl) reviewEl.textContent = data.under_review || 0;
                if (approvedEl) approvedEl.textContent = data.approved || 0;
                if (rejectedEl) rejectedEl.textContent = data.rejected || 0;
            }
        } catch (error) {
            console.warn('Error loading CD statistics:', error.message);
        }
    }

    async function loadCdApprovals() {
        const tbody = document.querySelector('#cdApprovalsTable tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading applications...</td></tr>';
        
        try {
            const response = await fetch(`/cd/approvals/data?status=${currentCdFilter}`);
            
            // Check if response is OK and is JSON
            if (!response.ok) {
                console.warn('CD approvals endpoint returned status:', response.status);
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Unable to load applications (server error)</td></tr>';
                return;
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('CD approvals endpoint did not return JSON');
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Invalid response from server</td></tr>';
                return;
            }
            
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map(app => {
                    const statusBadge = getCdStatusBadge(app.cd_approval_status);
                    const submittedDate = app.submitted_at ? new Date(app.submitted_at).toLocaleDateString() : 'N/A';
                    
                    return `
                        <tr>
                            <td>
                                <strong>${app.organization_name || ''}</strong>
                                ${app.abbreviation ? `<br><small class="text-muted">(${app.abbreviation})</small>` : ''}
                            </td>
                            <td>${app.president_name || 'N/A'}</td>
                            <td>${statusBadge}</td>
                            <td>${submittedDate}</td>
                            <td>
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <button onclick="viewCdApplication('${app.id}')" class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No applications found</td></tr>';
            }
            
            // Also load statistics
            loadCdStatistics();
        } catch (error) {
            console.error('Error loading CD approvals:', error);
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error loading applications</td></tr>';
        }
    }

    function getCdStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Pending</span>',
            'under_review': '<span class="badge bg-info"><i class="fas fa-search"></i> Under Review</span>',
            'approved': '<span class="badge bg-success"><i class="fas fa-check"></i> Approved</span>',
            'rejected': '<span class="badge bg-danger"><i class="fas fa-times"></i> Rejected</span>',
            'revision_requested': '<span class="badge bg-secondary"><i class="fas fa-edit"></i> Revision Requested</span>'
        };
        return badges[status] || badges['pending'];
    }

    function filterCdApprovals(status) {
        currentCdFilter = status;
        
        // Update tab styles
        const tabs = ['All', 'Pending', 'UnderReview', 'Approved', 'Rejected'];
        tabs.forEach(tab => {
            const tabEl = document.getElementById(`cdTab${tab}`);
            if (tabEl) {
                if (tab.toLowerCase().replace('_', '') === status.replace('_', '') || (tab === 'All' && status === 'all')) {
                    tabEl.style.background = '#007bff';
                    tabEl.style.color = 'white';
                } else {
                    tabEl.style.background = '#e9ecef';
                    tabEl.style.color = '#495057';
                }
            }
        });
        
        loadCdApprovals();
    }

    async function viewCdApplication(id) {
        // Redirect to the full application review page for adviser selection and final approval
        window.location.href = `/cd/approvals/${id}`;
    }

    function closeApplicationModal() {
        document.getElementById('viewApplicationModal').style.display = 'none';
    }

    async function approveCdApplication(id) {
        const result = await Swal.fire({
            title: 'Approve Application?',
            text: 'This will approve the organization application and grant them access to OrgSync+.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, approve it!',
            input: 'textarea',
            inputLabel: 'Comments (optional)',
            inputPlaceholder: 'Enter any comments...'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`/cd/approvals/${id}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        cd_comments: result.value || '',
                        final_approval_notes: result.value || ''
                    })
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('Approved!', data.message || 'Application has been approved.', 'success');
                    closeApplicationModal();
                    loadCdApprovals();
                } else {
                    Swal.fire('Error', data.message || 'Failed to approve application', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error approving application: ' + error.message, 'error');
            }
        }
    }

    async function rejectCdApplication(id) {
        const result = await Swal.fire({
            title: 'Reject Application?',
            text: 'Please provide a reason for rejection.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, reject it!',
            input: 'textarea',
            inputLabel: 'Reason for rejection',
            inputPlaceholder: 'Enter the reason for rejection...',
            inputValidator: (value) => {
                if (!value) {
                    return 'Please provide a reason for rejection';
                }
            }
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`/cd/approvals/${id}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        cd_comments: result.value,
                        rejection_reason: result.value
                    })
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('Rejected', data.message || 'Application has been rejected.', 'success');
                    closeApplicationModal();
                    loadCdApprovals();
                } else {
                    Swal.fire('Error', data.message || 'Failed to reject application', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error rejecting application: ' + error.message, 'error');
            }
        }
    }

    async function requestCdRevision(id) {
        const result = await Swal.fire({
            title: 'Request Revision',
            text: 'Please specify what needs to be revised.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Send Request',
            input: 'textarea',
            inputLabel: 'Revision requirements',
            inputPlaceholder: 'Describe what needs to be revised...',
            inputValidator: (value) => {
                if (!value) {
                    return 'Please describe the revision requirements';
                }
            }
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`/cd/approvals/${id}/revision`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        cd_comments: result.value,
                        internal_notes: result.value
                    })
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('Sent!', data.message || 'Revision request has been sent.', 'success');
                    closeApplicationModal();
                    loadCdApprovals();
                } else {
                    Swal.fire('Error', data.message || 'Failed to send revision request', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error sending revision request: ' + error.message, 'error');
            }
        }
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('viewApplicationModal');
        if (e.target === modal) {
            closeApplicationModal();
        }
    });
    
    // Settings tabs functionality
    const settingsTabs = document.querySelectorAll('.settings-tab-inline');
    const settingsSections = document.querySelectorAll('.settings-section-inline');
    
    settingsTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Update active tab
            settingsTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding section
            settingsSections.forEach(s => s.classList.remove('active'));
            document.getElementById(targetTab + '-section').classList.add('active');
            
            // Load PIN status when signature PIN tab is clicked
            if (targetTab === 'signature-pin-inline') {
                loadDirectorPinStatus();
            }
        });
    });

    // ========== Director PIN Settings Functions ==========
    let directorHasPinSet = false;
    let directorPinStatusLoaded = false;

    function loadDirectorPinStatus() {
        if (directorPinStatusLoaded) return;
        
        fetch('/director/settings/pin-status', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            const statusDiv = document.getElementById('directorPinStatus');
            const statusIcon = document.getElementById('directorPinStatusIcon');
            const statusText = document.getElementById('directorPinStatusText');
            const currentPinRequired = document.getElementById('directorCurrentPinRequired');
            const currentPinInput = document.getElementById('directorCurrentPin');
            
            if (data.has_pin) {
                directorHasPinSet = true;
                statusDiv.style.background = '#d4edda';
                statusIcon.style.color = '#22c55e';
                statusText.textContent = 'PIN is set. You can update it below.';
                statusText.style.color = '#155724';
                currentPinRequired.style.display = 'inline';
                currentPinInput.required = true;
            } else {
                directorHasPinSet = false;
                statusDiv.style.background = '#fff3cd';
                statusIcon.style.color = '#856404';
                statusText.textContent = 'No PIN set. Please set your 6-digit PIN to enable event approvals.';
                statusText.style.color = '#856404';
                currentPinRequired.style.display = 'none';
                currentPinInput.required = false;
            }
            
            directorPinStatusLoaded = true;
        })
        .catch(error => {
            console.error('Error checking PIN status:', error);
            const statusDiv = document.getElementById('directorPinStatus');
            statusDiv.style.background = '#f8d7da';
            document.getElementById('directorPinStatusIcon').style.color = '#dc3545';
            document.getElementById('directorPinStatusText').textContent = 'Error checking PIN status';
        });
    }

    function toggleDirectorPinVisibility(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function saveDirectorPinSettings(event) {
        event.preventDefault();
        
        const currentPin = document.getElementById('directorCurrentPin').value;
        const newPin = document.getElementById('directorNewPin').value;
        const confirmPin = document.getElementById('directorConfirmPin').value;
        const pinMatchError = document.getElementById('directorPinMatchError');
        const savePinBtn = document.getElementById('saveDirectorPinBtn');
        
        // Validate new PIN
        if (!/^\d{6}$/.test(newPin)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid PIN',
                text: 'PIN must be exactly 6 digits (numbers only)',
                confirmButtonColor: '#22c55e'
            });
            return;
        }
        
        // Check if PINs match
        if (newPin !== confirmPin) {
            pinMatchError.style.display = 'block';
            document.getElementById('directorConfirmPin').focus();
            return;
        }
        pinMatchError.style.display = 'none';
        
        // Check if current PIN is required
        if (directorHasPinSet && !currentPin) {
            Swal.fire({
                icon: 'error',
                title: 'Current PIN Required',
                text: 'Please enter your current PIN to set a new one',
                confirmButtonColor: '#22c55e'
            });
            document.getElementById('directorCurrentPin').focus();
            return;
        }
        
        // Disable button and show loading
        savePinBtn.disabled = true;
        savePinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        
        // Send request to save PIN
        fetch('/director/settings/save-pin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                current_pin: currentPin || null,
                new_pin: newPin
            })
        })
        .then(response => response.json())
        .then(data => {
            savePinBtn.disabled = false;
            savePinBtn.innerHTML = '<i class="fas fa-save"></i> Save PIN';
            
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'PIN Saved!',
                    text: data.message || 'Your signature PIN has been updated successfully.',
                    confirmButtonColor: '#22c55e'
                });
                
                // Reset form and reload PIN status
                resetDirectorPinForm();
                directorPinStatusLoaded = false;
                loadDirectorPinStatus();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to save PIN. Please try again.',
                    confirmButtonColor: '#22c55e'
                });
            }
        })
        .catch(error => {
            console.error('Error saving PIN:', error);
            savePinBtn.disabled = false;
            savePinBtn.innerHTML = '<i class="fas fa-save"></i> Save PIN';
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while saving your PIN. Please try again.',
                confirmButtonColor: '#22c55e'
            });
        });
    }

    function resetDirectorPinForm() {
        document.getElementById('directorCurrentPin').value = '';
        document.getElementById('directorNewPin').value = '';
        document.getElementById('directorConfirmPin').value = '';
        document.getElementById('directorPinMatchError').style.display = 'none';
    }

    // ========== Director Event Requests Functions ==========
    let directorAllEvents = [];
    
    function loadDirectorEventRequests() {
        const tableBody = document.getElementById('directorEventsTableBody');
        if (!tableBody) return;
        
        tableBody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #6366f1;"></i>
                    <p style="margin-top: 10px; color: #64748b;">Loading event requests...</p>
                </td>
            </tr>
        `;
        
        fetch('/director/event-requests', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            directorAllEvents = data.events || [];
            filterDirectorEvents('all');
        })
        .catch(error => {
            console.error('Error loading events:', error);
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #ef4444;">
                        <i class="fas fa-exclamation-circle" style="font-size: 24px;"></i>
                        <p style="margin-top: 10px;">Failed to load event requests. Please try again.</p>
                    </td>
                </tr>
            `;
        });
    }
    
    function filterDirectorEvents(status) {
        // Update filter tab active state
        document.querySelectorAll('.event-tab-btn').forEach(tab => {
            tab.classList.remove('active', 'btn-primary');
            tab.classList.add('btn-outline-secondary');
            if (tab.getAttribute('data-status') === status) {
                tab.classList.add('active', 'btn-primary');
                tab.classList.remove('btn-outline-secondary', 'btn-outline-warning', 'btn-outline-info', 'btn-outline-success', 'btn-outline-danger');
            }
        });
        
        let filteredEvents = directorAllEvents;
        
        if (status !== 'all') {
            filteredEvents = directorAllEvents.filter(event => {
                const eventStatus = event.overall_status || event.status || 'pending';
                if (status === 'pending') {
                    return eventStatus === 'pending';
                } else if (status === 'adviser_approved') {
                    return eventStatus === 'adviser_approved' || event.adviser_status === 'approved';
                } else if (status === 'approved') {
                    return eventStatus === 'approved';
                } else if (status === 'rejected') {
                    return eventStatus === 'rejected';
                }
                return true;
            });
        }
        
        // Update counts
        updateDirectorEventCounts();
        
        renderDirectorEventsTable(filteredEvents);
    }
    
    function updateDirectorEventCounts() {
        const allCount = directorAllEvents.length;
        const pendingCount = directorAllEvents.filter(e => {
            const status = e.overall_status || e.status || 'pending';
            return status === 'pending';
        }).length;
        const adviserApprovedCount = directorAllEvents.filter(e => {
            const status = e.overall_status || e.status;
            return status === 'adviser_approved' || e.adviser_status === 'approved';
        }).length;
        const approvedCount = directorAllEvents.filter(e => {
            const status = e.overall_status || e.status;
            return status === 'approved';
        }).length;
        const rejectedCount = directorAllEvents.filter(e => {
            const status = e.overall_status || e.status;
            return status === 'rejected';
        }).length;
        
        document.getElementById('allEventsCount').textContent = allCount;
        document.getElementById('pendingEventsCount').textContent = pendingCount;
        document.getElementById('adviserApprovedCount').textContent = adviserApprovedCount;
        document.getElementById('approvedEventsCount').textContent = approvedCount;
        document.getElementById('rejectedEventsCount').textContent = rejectedCount;
    }
    
    function renderDirectorEventsTable(events) {
        const tableBody = document.getElementById('directorEventsTableBody');
        if (!tableBody) return;
        
        if (events.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #64748b;">
                        <i class="fas fa-calendar-times" style="font-size: 24px;"></i>
                        <p style="margin-top: 10px;">No event requests found.</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        tableBody.innerHTML = events.map(event => {
            let statusBadge = '';
            let actions = '';
            const eventId = event.id || event.event_id;
            const eventStatus = event.overall_status || event.status || 'pending';
            
            switch(eventStatus) {
                case 'adviser_approved':
                    statusBadge = '<span style="background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Adviser Approved</span>';
                    actions = `
                        <button onclick="viewDirectorEventDetails('${eventId}')" style="padding: 6px 12px; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; margin-right: 4px;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="approveDirectorEvent('${eventId}')" style="padding: 6px 12px; background: #22c55e; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; margin-right: 4px;" title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button onclick="rejectDirectorEvent('${eventId}')" style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;" title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    break;
                case 'pending':
                    statusBadge = '<span style="background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Pending</span>';
                    actions = `
                        <button onclick="viewDirectorEventDetails('${eventId}')" style="padding: 6px 12px; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    `;
                    break;
                case 'approved':
                    statusBadge = '<span style="background: #dcfce7; color: #22c55e; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Approved</span>';
                    actions = `
                        <button onclick="viewDirectorEventDetails('${eventId}')" style="padding: 6px 12px; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    `;
                    break;
                case 'rejected':
                    statusBadge = '<span style="background: #fee2e2; color: #ef4444; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Rejected</span>';
                    actions = `
                        <button onclick="viewDirectorEventDetails('${eventId}')" style="padding: 6px 12px; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    `;
                    break;
                default:
                    statusBadge = '<span style="background: #e2e8f0; color: #64748b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">' + eventStatus + '</span>';
                    actions = `
                        <button onclick="viewDirectorEventDetails('${eventId}')" style="padding: 6px 12px; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    `;
            }
            
            return `
                <tr data-status="${eventStatus}">
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">${event.event_name || 'N/A'}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">${event.organization_name || 'N/A'}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">${event.location || 'N/A'}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">${event.start_date || 'N/A'}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: center;">${statusBadge}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: center;">${actions}</td>
                </tr>
            `;
        }).join('');
    }
    
    function formatEventDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }
    
    function viewDirectorEventDetails(eventId) {
        const modal = document.getElementById('eventDetailsModal');
        const content = document.getElementById('eventDetailsModalContent');
        const footer = document.getElementById('eventDetailsModalFooter');
        
        if (!modal || !content) {
            console.error('Event details modal not found');
            return;
        }
        
        // Show loading
        content.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: #6366f1;"></i>
                <p style="margin-top: 15px; color: #64748b;">Loading event details...</p>
            </div>
        `;
        footer.innerHTML = '';
        modal.style.display = 'flex';
        
        fetch(`/director/event-requests/${eventId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.event) {
                const event = data.event;
                let statusBadge = '';
                let actionButtons = '';
                
                const eventStatus = event.overall_status || event.status || 'pending';
                const isUnified = event.is_unified || event.organization_type === 'unified';
                
                // Build status badge
                switch(eventStatus) {
                    case 'adviser_approved':
                        statusBadge = '<span style="background: #fef3c7; color: #d97706; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Pending Director Approval</span>';
                        actionButtons = `
                            <button onclick="approveDirectorEvent('${event.id || event.event_id}'); closeEventDetailsModal();" class="btn btn-success">
                                <i class="fas fa-check"></i> Approve Event
                            </button>
                            <button onclick="rejectDirectorEvent('${event.id || event.event_id}'); closeEventDetailsModal();" class="btn btn-danger">
                                <i class="fas fa-times"></i> Reject Event
                            </button>
                        `;
                        break;
                    case 'pending':
                        statusBadge = '<span style="background: #e0e7ff; color: #4f46e5; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Pending</span>';
                        break;
                    case 'approved':
                        statusBadge = '<span style="background: #dcfce7; color: #22c55e; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Approved</span>';
                        break;
                    case 'rejected':
                        statusBadge = '<span style="background: #fee2e2; color: #ef4444; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Rejected</span>';
                        break;
                    default:
                        statusBadge = '<span style="background: #e2e8f0; color: #64748b; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">' + eventStatus + '</span>';
                }
                
                // Build approval workflow status
                const getApprovalStatusIcon = (status) => {
                    if (status === 'approved') return '<i class="fas fa-check-circle" style="color: #22c55e;"></i>';
                    if (status === 'rejected') return '<i class="fas fa-times-circle" style="color: #ef4444;"></i>';
                    return '<i class="fas fa-clock" style="color: #f59e0b;"></i>';
                };
                
                const getApprovalStatusText = (status) => {
                    if (status === 'approved') return '<span style="color: #22c55e;">Approved</span>';
                    if (status === 'rejected') return '<span style="color: #ef4444;">Rejected</span>';
                    return '<span style="color: #f59e0b;">Pending</span>';
                };
                
                // Build approval workflow HTML
                let approvalWorkflowHtml = `
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; display: block;">Approval Workflow</label>
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                `;
                
                if (!isUnified) {
                    // Departmental - Show all stages
                    approvalWorkflowHtml += `
                        <div style="text-align: center; flex: 1; min-width: 80px;">
                            ${getApprovalStatusIcon(event.adviser_status)}
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Adviser</p>
                            ${getApprovalStatusText(event.adviser_status)}
                        </div>
                        <i class="fas fa-arrow-right" style="color: #cbd5e1;"></i>
                        <div style="text-align: center; flex: 1; min-width: 80px;">
                            ${getApprovalStatusIcon(event.sas_status)}
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">SAS</p>
                            ${getApprovalStatusText(event.sas_status)}
                        </div>
                        <i class="fas fa-arrow-right" style="color: #cbd5e1;"></i>
                        <div style="text-align: center; flex: 1; min-width: 80px;">
                            ${getApprovalStatusIcon(event.dean_status)}
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Dean</p>
                            ${getApprovalStatusText(event.dean_status)}
                        </div>
                        <i class="fas fa-arrow-right" style="color: #cbd5e1;"></i>
                    `;
                } else {
                    // Unified - SAS directly to Director
                    approvalWorkflowHtml += `
                        <div style="text-align: center; flex: 1; min-width: 80px;">
                            ${getApprovalStatusIcon(event.sas_status)}
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">SAS</p>
                            ${getApprovalStatusText(event.sas_status)}
                        </div>
                        <i class="fas fa-arrow-right" style="color: #cbd5e1;"></i>
                    `;
                }
                
                approvalWorkflowHtml += `
                        <div style="text-align: center; flex: 1; min-width: 80px;">
                            ${getApprovalStatusIcon(event.campus_director_status)}
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Director</p>
                            ${getApprovalStatusText(event.campus_director_status)}
                        </div>
                    </div>
                </div>
                `;
                
                // Build documents section
                let documentsHtml = '';
                const documentTypes = [];
                
                if (event.letter_of_intent) {
                    documentTypes.push({ name: 'Letter of Intent', path: event.letter_of_intent });
                }
                if (event.letter_for_venue) {
                    documentTypes.push({ name: 'Letter for Venue', path: event.letter_for_venue });
                }
                if (event.letter_for_participation) {
                    documentTypes.push({ name: 'Letter for Participation', path: event.letter_for_participation });
                }
                if (event.outside_event_form) {
                    documentTypes.push({ name: 'Outside Event Form', path: event.outside_event_form });
                }
                if (event.recommending_approval) {
                    documentTypes.push({ name: 'Recommending Approval', path: event.recommending_approval });
                }
                
                // Add other documents
                if (event.other_documents && event.other_documents.length > 0) {
                    event.other_documents.forEach((doc, idx) => {
                        documentTypes.push({ name: doc.name || `Document ${idx + 1}`, path: doc.path || doc });
                    });
                }
                
                // Add event_documents from the database
                if (event.event_documents && event.event_documents.length > 0) {
                    event.event_documents.forEach(doc => {
                        documentTypes.push({ name: doc.document_name || doc.name || 'Document', path: doc.document_path || doc.path });
                    });
                }
                
                if (documentTypes.length > 0) {
                    documentsHtml = `
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; display: block;">Attached Documents</label>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                            ${documentTypes.map(doc => `
                                <a href="#" onclick="previewOrOpen(${JSON.stringify(doc.path + '?inline=1')}, ${JSON.stringify(doc.name)}); return false;" class="btn btn-sm" style="background: #e0e7ff; color: #4f46e5; border: none; border-radius: 6px; padding: 8px 12px; font-size: 13px; text-decoration: none;">
                                    <i class="fas fa-file-pdf"></i> ${doc.name}
                                </a>
                            `).join('') }
                        </div>
                    </div>
                    `;
                }

                function previewOrOpen(url, title) {
                    if (typeof openPreview === 'function') {
                        openPreview(url, title);
                    } else {
                        // Fallback: open in new tab
                        window.open(url.replace('?inline=1',''), '_blank');
                    }
                }
                
                content.innerHTML = `
                    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0; color: #1e293b; font-size: 20px;">${event.event_name || 'Event Details'}</h3>
                        ${statusBadge}
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Organization</label>
                            <p style="margin: 5px 0 0 0; color: #1e293b; font-weight: 500;">${event.organization_name || 'N/A'}</p>
                            <small style="color: #94a3b8;">${isUnified ? 'Not Affiliated (Unified)' : 'Departmental'}</small>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Venue/Location</label>
                            <p style="margin: 5px 0 0 0; color: #1e293b; font-weight: 500;">${event.location || 'N/A'}</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Start Date</label>
                            <p style="margin: 5px 0 0 0; color: #1e293b; font-weight: 500;">${event.start_date || 'N/A'}</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">End Date</label>
                            <p style="margin: 5px 0 0 0; color: #1e293b; font-weight: 500;">${event.end_date || 'N/A'}</p>
                        </div>
                    </div>
                    
                    ${approvalWorkflowHtml}
                    
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <label style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Description</label>
                        <p style="margin: 8px 0 0 0; color: #1e293b; line-height: 1.6;">${event.description || 'No description provided.'}</p>
                    </div>
                    
                    ${documentsHtml}
                `;
                
                footer.innerHTML = `
                    <button onclick="closeEventDetailsModal()" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Close
                    </button>
                    ${actionButtons}
                `;
            } else {
                content.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #ef4444;">
                        <i class="fas fa-exclamation-circle" style="font-size: 32px;"></i>
                        <p style="margin-top: 15px;">Failed to load event details.</p>
                    </div>
                `;
                footer.innerHTML = `<button onclick="closeEventDetailsModal()" class="btn btn-secondary">Close</button>`;
            }
        })
        .catch(error => {
            console.error('Error loading event details:', error);
            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #ef4444;">
                    <i class="fas fa-exclamation-circle" style="font-size: 32px;"></i>
                    <p style="margin-top: 15px;">Error loading event details. Please try again.</p>
                </div>
            `;
            footer.innerHTML = `<button onclick="closeEventDetailsModal()" class="btn btn-secondary">Close</button>`;
        });
    }
    
    function closeEventDetailsModal() {
        const modal = document.getElementById('eventDetailsModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    
    function formatEventDateTime(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }
    
    function closeDirectorEventModal() {
        const modal = document.getElementById('directorEventDetailsModal');
        if (modal) {
            modal.style.display = 'none';
        }
        // Also close the eventDetailsModal
        closeEventDetailsModal();
    }
    
    // ========== Organizations (Director) Functions ==========
    let directorOrgsData = [];

    async function loadDirectorOrganizations() {
        const tableBody = document.querySelector('#organizationsTable tbody');
        if (!tableBody) return;

        // Show loading state
        tableBody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading organizations...</td></tr>';

        try {
            const response = await fetch('/director/organization-hub', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success && data.organizations) {
                directorOrgsData = data.organizations;
                renderDirectorOrganizations(directorOrgsData);
            } else {
                tableBody.innerHTML = '<tr><td colspan="7" class="text-center">No organizations found.</td></tr>';
            }
        } catch (error) {
            console.error('Error loading director organizations:', error);
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load organizations. Please try again.</td></tr>';
        }
    }

    function renderDirectorOrganizations(orgs) {
        const tableBody = document.querySelector('#organizationsTable tbody');
        if (!tableBody) return;

        // Update stats
        document.getElementById('totalOrgsCount').textContent = orgs.length;
        document.getElementById('activeOrgsCount').textContent = orgs.filter(o => (o.orgs_status == 1 || o.orgs_status === 'active')).length || '-';
        document.getElementById('pendingOrgsCount').textContent = orgs.filter(o => (o.final_status === 'pending' || o.final_status === 'submitted')).length || '0';
        document.getElementById('suspendedOrgsCount').textContent = orgs.filter(o => (o.orgs_status === 0 || o.orgs_status === 'suspended')).length || '0';

        if (!orgs.length) {
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center">No organizations found.</td></tr>';
            return;
        }

        tableBody.innerHTML = orgs.map(org => `
            <tr>
                <td>${org.organization_name || org.orgs_name || 'N/A'}</td>
                <td>${org.organization_type || org.orgs_type || 'N/A'}</td>
                <td>${org.president_name || org.president || '-'}</td>
                <td>${(org.orgs_status == 1 || org.orgs_status === 'active') ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>'}</td>
                <td>${org.members || '-'}</td>
                <td>${org.last_activity ? new Date(org.last_activity).toLocaleDateString() : '-'}</td>
                <td>
                    <button class="btn btn-primary btn-sm" onclick="viewOrganization('${org.orgsync_organization_id || org.id || org.orgs_id}')">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async function viewOrganization(orgId) {
        try {
            const modal = document.getElementById('organizationDetailsModal');
            const content = document.getElementById('organizationDetailsContent');
            if (!modal || !content) return;

            content.innerHTML = '<div style="text-align:center; padding:40px;"><i class="fas fa-spinner fa-spin"></i><p style="margin-top:12px;">Loading organization details...</p></div>';
            modal.style.display = 'flex';

            // Fetch organization details and officers
            const [orgRes, officersRes] = await Promise.all([
                fetch(`/director/organization-hub/${orgId}`, { headers: { 'Accept': 'application/json' } }),
                fetch(`/director/organization-hub/${orgId}/officers`, { headers: { 'Accept': 'application/json' } })
            ]);

            const orgData = await orgRes.json();
            const offData = await officersRes.json();

            if (!orgData.success) throw new Error(orgData.message || 'Organization not found');

            const org = orgData.organization || {};
            const officers = (offData.success && Array.isArray(offData.officers)) ? offData.officers : [];

            const logoUrl = org.logo_path ? `/storage/${org.logo_path}` : null;

            content.innerHTML = `
                <div style="display:flex; gap:20px; flex-wrap:wrap;">
                    <div style="text-align:center; min-width:140px;">
                        ${logoUrl ? `<img src="${logoUrl}" style="width:140px; height:140px; border-radius:12px; object-fit:cover;">` : `<div style="width:140px; height:140px; border-radius:12px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:48px; color:#64748b;">${(org.organization_name || 'N').charAt(0).toUpperCase()}</div>`}
                    </div>
                    <div style="flex:1; min-width:260px;">
                        <h2 style="margin:0 0 8px;">${org.organization_name || org.orgs_name || 'N/A'}</h2>
                        <p style="margin:0 0 8px; color:#64748b;">${org.abbreviation || org.orgs_abbreviation || ''}</p>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px; margin-top:10px;">
                            <div style="background:#f8fafc; padding:10px; border-radius:8px;">
                                <label style="font-size:11px; color:#64748b;">Type</label>
                                <div style="color:#1e293b; font-weight:600;">${org.organization_type || org.orgs_type || 'N/A'}</div>
                            </div>
                            <div style="background:#f8fafc; padding:10px; border-radius:8px;">
                                <label style="font-size:11px; color:#64748b;">College</label>
                                <div style="color:#1e293b; font-weight:600;">${org.organization_college || org.college || org.orgs_college || 'N/A'}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr style="margin:18px 0; border:none; border-top:1px solid #e2e8f0;">
                <h4 style="margin:0 0 8px;">Officers</h4>
                ${officers.length > 0 ? `<ul style="padding-left:18px;">${officers.map(o => `<li>${o.stud_full_name || o.offi_det_full_name || 'N/A'} - ${o.offi_det_position || 'N/A'}</li>`).join('')}</ul>` : '<p style="color:#64748b;">No officers found for this organization.</p>'}
            `;

        } catch (error) {
            console.error('Error loading organization details:', error);
            const content = document.getElementById('organizationDetailsContent');
            if (content) content.innerHTML = '<div style="text-align:center; padding:40px; color:#ef4444;"><i class="fas fa-exclamation-triangle"></i><p style="margin-top:12px;">Failed to load organization details.</p></div>';
        }
    }

    function closeOrganizationDetailsModal() {
        const modal = document.getElementById('organizationDetailsModal');
        if (modal) modal.style.display = 'none';
    }

    // Wire up listeners for Organizations section
    document.addEventListener('cdMenuChanged', function(e) {
        if (e.detail && e.detail.section === 'organizations') {
            setTimeout(loadDirectorOrganizations, 100);
        }
    });

    // Also handle refresh and basic search filtering
    document.addEventListener('DOMContentLoaded', function() {
        const refreshBtn = document.getElementById('refreshOrgsBtn');
        if (refreshBtn) refreshBtn.addEventListener('click', loadDirectorOrganizations);

        const searchInput = document.getElementById('orgSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                const filtered = directorOrgsData.filter(org => {
                    return (org.organization_name || org.orgs_name || '').toLowerCase().includes(q) ||
                        (org.abbreviation || org.orgs_abbreviation || '').toLowerCase().includes(q) ||
                        (org.organization_college || org.college || org.orgs_college || '').toLowerCase().includes(q);
                });
                renderDirectorOrganizations(filtered);
            });
        }
    });
    async function approveDirectorEvent(eventId) {
        // Step 1: Ask for PIN with custom HTML (similar to adviser)
        const { value: pin } = await Swal.fire({
            title: 'Enter Your Signature PIN',
            html: `
                <p style="margin-bottom: 20px; color: #666;">Please enter your 6-digit signature PIN to approve this event</p>
                <p style="margin-bottom: 15px; color: #28a745; font-size: 14px;"><i class="fas fa-shield-alt"></i> Your signature will be automatically positioned as <strong>Campus Director</strong></p>
                <div style="display: flex; gap: 10px; justify-content: center; margin: 20px 0;">
                    <input type="password" maxlength="1" class="pin-input" data-index="0" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="1" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="2" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="3" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="4" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="5" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                </div>
                <p style="color: #888; font-size: 12px;">Don't have a PIN? Set one up in Settings.</p>
            `,
            showCancelButton: true,
            confirmButtonText: 'Verify & Approve',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#22c55e',
            didOpen: () => {
                const inputs = document.querySelectorAll('.pin-input');
                
                // Focus first input
                inputs[0].focus();
                
                inputs.forEach((input, index) => {
                    // Only allow numbers
                    input.addEventListener('input', (e) => {
                        const value = e.target.value;
                        if (!/^\d*$/.test(value)) {
                            e.target.value = '';
                            return;
                        }
                        
                        // Auto-advance to next input
                        if (value && index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                        
                        // Add focus styling
                        e.target.style.borderColor = '#22c55e';
                    });
                    
                    // Handle backspace
                    input.addEventListener('keydown', (e) => {
                        if (e.key === 'Backspace' && !e.target.value && index > 0) {
                            inputs[index - 1].focus();
                        }
                    });
                    
                    // Add focus/blur styling
                    input.addEventListener('focus', (e) => {
                        e.target.style.borderColor = '#22c55e';
                        e.target.style.borderWidth = '2px';
                    });
                    
                    input.addEventListener('blur', (e) => {
                        if (!e.target.value) {
                            e.target.style.borderColor = '#ddd';
                        }
                    });
                });
            },
            preConfirm: () => {
                const inputs = document.querySelectorAll('.pin-input');
                const pin = Array.from(inputs).map(input => input.value).join('');
                
                if (pin.length !== 6) {
                    Swal.showValidationMessage('Please enter all 6 digits');
                    return false;
                }
                
                return pin;
            }
        });

        if (!pin) return;

        // Step 2: Verify PIN and approve with signature
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'directorApprovalLoading';
        loadingOverlay.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 10000;';
        loadingOverlay.innerHTML = `
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: #22c55e;"></i>
                <p style="margin-top: 15px; color: #1e293b;">Verifying PIN and approving event...</p>
                <p style="margin-top: 5px; color: #64748b; font-size: 12px;">Your signature will be positioned as Campus Director</p>
            </div>
        `;
        document.body.appendChild(loadingOverlay);
        
        try {
            const response = await fetch(`/director/event-requests/${eventId}/approve`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ pin: pin })
            });

            const data = await response.json();
            document.getElementById('directorApprovalLoading')?.remove();
            
            if (data.success) {
                showDirectorNotification('Event approved successfully! Your signature has been applied.', 'success');
                loadDirectorEventRequests();
                closeDirectorEventModal();
            } else {
                showDirectorNotification(data.message || 'Failed to approve event.', 'error');
            }
        } catch (error) {
            document.getElementById('directorApprovalLoading')?.remove();
            console.error('Error approving event:', error);
            showDirectorNotification('Failed to approve event. Please try again.', 'error');
        }
    }
    
    function rejectDirectorEvent(eventId) {
        const reason = prompt('Please enter the reason for rejection:');
        
        if (reason === null) {
            return; // User cancelled
        }
        
        if (!reason.trim()) {
            showDirectorNotification('Please provide a reason for rejection.', 'error');
            return;
        }
        
        // Show loading state
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'directorApprovalLoading';
        loadingOverlay.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 10000;';
        loadingOverlay.innerHTML = `
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: #ef4444;"></i>
                <p style="margin-top: 15px; color: #1e293b;">Rejecting event...</p>
            </div>
        `;
        document.body.appendChild(loadingOverlay);
        
        fetch(`/director/event-requests/${eventId}/reject`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('directorApprovalLoading')?.remove();
            
            if (data.success) {
                showDirectorNotification('Event rejected successfully!', 'success');
                loadDirectorEventRequests();
                closeDirectorEventModal();
            } else {
                showDirectorNotification(data.message || 'Failed to reject event.', 'error');
            }
        })
        .catch(error => {
            document.getElementById('directorApprovalLoading')?.remove();
            console.error('Error rejecting event:', error);
            showDirectorNotification('Failed to reject event. Please try again.', 'error');
        });
    }
    
    function showDirectorNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10001;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        `;
        
        switch(type) {
            case 'success':
                notification.style.background = '#22c55e';
                break;
            case 'error':
                notification.style.background = '#ef4444';
                break;
            default:
                notification.style.background = '#6366f1';
        }
        
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}" style="margin-right: 8px;"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Close director event modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('directorEventDetailsModal');
        if (e.target === modal) {
            closeDirectorEventModal();
        }
        
        // Also handle signature modal
        const sigModal = document.getElementById('directorSignatureModal');
        if (e.target === sigModal) {
            closeDirectorSignatureModal();
        }
    });
    
    // Close modals on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDirectorSignatureModal();
        }
    });

    // ========================================
    // Director Pending Signatures Functions
    // ========================================
    
    let directorSignatureCanvas = null;
    let directorSignatureCtx = null;
    let directorIsDrawing = false;
    let directorCurrentEventId = null;
    let directorSignatureData = null;
    let directorAllSignatures = [];
    let directorHasDrawn = false; // Track if user has drawn on canvas
    let directorVerifiedPin = null; // Store verified PIN for final submission
    
    // ========================================
    // NEW: PIN-based Approval Flow (like Adviser)
    // ========================================
    
    async function approveDirectorEvent(eventId) {
        // Step 1: Ask for PIN with custom HTML (same as adviser)
        const { value: pin } = await Swal.fire({
            title: 'Enter Your Signature PIN',
            html: `
                <p style="margin-bottom: 20px; color: #666;">Please enter your 6-digit signature PIN to approve this event</p>
                <div style="display: flex; gap: 10px; justify-content: center; margin: 20px 0;">
                    <input type="password" maxlength="1" class="pin-input" data-index="0" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="1" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="2" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="3" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="4" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                    <input type="password" maxlength="1" class="pin-input" data-index="5" 
                           style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                                  border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Verify & Continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#28a745',
            didOpen: () => {
                const inputs = document.querySelectorAll('.pin-input');
                
                // Focus first input
                inputs[0].focus();
                
                inputs.forEach((input, index) => {
                    // Only allow numbers
                    input.addEventListener('input', (e) => {
                        const value = e.target.value;
                        if (!/^\d*$/.test(value)) {
                            e.target.value = '';
                            return;
                        }
                        
                        // Auto-advance to next input
                        if (value && index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                        
                        // Add focus styling
                        e.target.style.borderColor = '#28a745';
                    });
                    
                    // Handle backspace
                    input.addEventListener('keydown', (e) => {
                        if (e.key === 'Backspace' && !e.target.value && index > 0) {
                            inputs[index - 1].focus();
                        }
                    });
                    
                    // Add focus/blur styling
                    input.addEventListener('focus', (e) => {
                        e.target.style.borderColor = '#28a745';
                        e.target.style.borderWidth = '2px';
                    });
                    
                    input.addEventListener('blur', (e) => {
                        if (!e.target.value) {
                            e.target.style.borderColor = '#ddd';
                        }
                    });
                });
            },
            preConfirm: () => {
                const inputs = document.querySelectorAll('.pin-input');
                const pin = Array.from(inputs).map(input => input.value).join('');
                
                if (pin.length !== 6) {
                    Swal.showValidationMessage('Please enter all 6 digits');
                    return false;
                }
                
                return pin;
            }
        });

        if (!pin) return;

        // Step 2: Verify PIN
        try {
            const verifyResponse = await fetch('/director/verify-pin', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ pin: pin })
            });

            const verifyData = await verifyResponse.json();

            if (!verifyData.success) {
                Swal.fire('Error', verifyData.message || 'Invalid PIN', 'error');
                return;
            }

            // Store verified PIN
            directorVerifiedPin = pin;

            // Step 3: Get event details for document signing
            const eventResponse = await fetch(`/director/event-requests/${eventId}`);
            const eventData = await eventResponse.json();

            if (!eventData.success) {
                Swal.fire('Error', 'Failed to load event details', 'error');
                return;
            }

            // Step 4: Show document signature interface
            await showDirectorDocumentSignature(eventId, eventData.event, pin);

        } catch (error) {
            console.error('Error in approval process:', error);
            Swal.fire('Error', 'Failed to process approval', 'error');
        }
    }

    async function showDirectorDocumentSignature(eventId, event, pin) {
        // Collect all documents that need to be signed
        const documents = collectDirectorDocumentsForSigning(event);
        
        if (documents.length === 0) {
            Swal.fire('No Documents', 'There are no documents to sign for this event.', 'info');
            return;
        }

        // Show overview of documents to be signed
        const result = await Swal.fire({
            title: '<strong>Document Signing Required</strong>',
            html: `
                <div style="text-align: left;">
                    <h5>${event.event_name}</h5>
                    <p><strong>Organization:</strong> ${event.organization_name}</p>
                    <hr>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> You must view and digitally sign each document individually before approving this event.
                    </div>
                    <h6>Documents requiring signature (${documents.length}):</h6>
                    <ul>
                        ${documents.map(doc => `<li><i class="fas fa-file-pdf"></i> ${doc.label}</li>`).join('')}
                    </ul>
                </div>
            `,
            width: '700px',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-signature"></i> Start Signing Documents',
            confirmButtonColor: '#28a745',
            cancelButtonText: '<i class="fas fa-times"></i> Cancel',
            cancelButtonColor: '#6c757d'
        });

        if (result.isConfirmed) {
            // Start the document signing process
            await signDirectorDocumentsSequentially(eventId, event, documents, pin);
        }
    }

    function collectDirectorDocumentsForSigning(event) {
        const documents = [];
        
        if (event.letter_of_intent) {
            documents.push({
                label: 'Letter of Intent',
                type: 'letter_of_intent',
                eventId: event.id
            });
        }
        
        if (event.event_type === 'inside') {
            if (event.letter_for_venue) {
                documents.push({
                    label: 'Letter for Venue',
                    type: 'letter_for_venue',
                    eventId: event.id
                });
            }
            if (event.letter_for_participation) {
                documents.push({
                    label: 'Letter for Participation',
                    type: 'letter_for_participation',
                    eventId: event.id
                });
            }
        } else {
            if (event.outside_event_form) {
                documents.push({
                    label: 'Outside Event Form',
                    type: 'outside_event_form',
                    eventId: event.id
                });
            }
            if (event.recommending_approval) {
                documents.push({
                    label: 'Recommending Approval',
                    type: 'recommending_approval',
                    eventId: event.id
                });
            }
        }
        
        return documents;
    }

    async function signDirectorDocumentsSequentially(eventId, event, documents, pin) {
        const signatures = [];
        
        for (let i = 0; i < documents.length; i++) {
            const doc = documents[i];
            const signatureData = await showDirectorDocumentForSigning(doc, i + 1, documents.length, event);
            
            if (signatureData === null) {
                // User cancelled
                Swal.fire('Cancelled', 'Document signing process was cancelled. Event was not approved.', 'info');
                return;
            }
            
            signatures.push({
                document: doc.type,
                signature: signatureData.signature,
                position: signatureData.position,
                signed_at: new Date().toISOString()
            });
        }
        
        // All documents signed, proceed with approval
        await finalizeDirectorApproval(eventId, pin, signatures);
    }

    async function showDirectorDocumentForSigning(document, currentIndex, totalDocs, event) {
        return new Promise((resolve) => {
            const documentUrl = `/director/event-requests/${document.eventId}/document/${document.type}`;
            
            Swal.fire({
                title: `<strong>Document ${currentIndex} of ${totalDocs}: ${document.label}</strong>`,
                html: `
                    <div style="text-align: left;" data-document-url="${documentUrl}">
                        <div class="progress mb-3">
                            <div class="progress-bar bg-success" role="progressbar" style="width: ${(currentIndex / totalDocs) * 100}%">
                                ${currentIndex} of ${totalDocs}
                            </div>
                        </div>
                        
                        <!-- Step Indicator -->
                        <div id="stepIndicator" class="alert alert-info mb-3">
                            <strong>Step 1:</strong> Draw your signature below
                        </div>
                        
                        <!-- Signature Creation Panel -->
                        <div id="signatureCreationPanel" style="text-align: center;">
                            <p class="mb-2"><strong>Draw Your Signature:</strong></p>
                            <div style="border: 2px solid #28a745; border-radius: 8px; background: white; margin: 0 auto;">
                                <canvas id="signaturePad" width="400" height="120" style="cursor: crosshair; touch-action: none;"></canvas>
                            </div>
                            <div class="mt-2">
                                <button id="clearSignature" class="btn btn-sm btn-warning">
                                    <i class="fas fa-eraser"></i> Clear
                                </button>
                                <button id="useSignature" class="btn btn-sm btn-success" disabled>
                                    <i class="fas fa-arrow-right"></i> Use This Signature
                                </button>
                            </div>
                        </div>
                        
                        <!-- Document Placement Panel (hidden initially) -->
                        <div id="placementPanel" style="display: none;">
                            <div class="alert alert-warning">
                                <i class="fas fa-hand-pointer"></i> Drag and position your signature on the document where you want to sign
                            </div>
                            
                            <!-- Page Navigation -->
                            <div class="mb-2 text-center" id="pageNavigation" style="display: none;">
                                <button id="prevPage" class="btn btn-sm btn-secondary" disabled>
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <span class="mx-3" style="font-weight: 600;">
                                    Page <span id="currentPage">1</span> of <span id="totalPages">1</span>
                                </span>
                                <button id="nextPage" class="btn btn-sm btn-secondary">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            
                            <!-- Zoom Controls -->
                            <div class="mb-2 text-center">
                                <button id="zoomOut" class="btn btn-sm btn-info">
                                    <i class="fas fa-search-minus"></i> Zoom Out
                                </button>
                                <span class="mx-2" style="font-weight: 600;">
                                    <span id="zoomLevel">150</span>%
                                </span>
                                <button id="zoomIn" class="btn btn-sm btn-info">
                                    <i class="fas fa-search-plus"></i> Zoom In
                                </button>
                                <button id="zoomFit" class="btn btn-sm btn-outline-info ml-2">
                                    <i class="fas fa-expand-arrows-alt"></i> Fit
                                </button>
                            </div>
                            
                            <!-- Document Viewer with Signature Overlay -->
                            <div style="position: relative; border: 2px solid #007bff; border-radius: 8px; overflow: auto; background: #f5f5f5; height: 700px; display: flex; align-items: center; justify-content: center;" id="pdfViewerContainer">
                                <canvas id="pdfCanvas" style="max-width: 100%; max-height: 100%; display: block;"></canvas>
                                
                                <!-- Draggable Signature -->
                                <div id="signatureOverlay" style="position: absolute; top: 100px; left: 100px; cursor: grab; border: 2px dashed #28a745; background: rgba(255,255,255,0.9); padding: 5px; border-radius: 4px; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                    <img id="signatureImage" src="" style="width: 120px; height: auto; display: block; pointer-events: none;" />
                                    <div style="text-align: center; font-size: 9px; color: #28a745; margin-top: 2px; font-weight: 600;">
                                        <i class="fas fa-arrows-alt"></i> DRAG
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-2 text-muted" style="font-size: 12px;">
                                <i class="fas fa-info-circle"></i> Page <span id="selectedPage">1</span> | Position: <span id="signaturePosition">X: 50, Y: 50</span>
                            </div>
                        </div>
                    </div>
                `,
                width: '900px',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check"></i> Confirm & Sign Document',
                confirmButtonColor: '#28a745',
                cancelButtonText: '<i class="fas fa-times"></i> Cancel Process',
                cancelButtonColor: '#dc3545',
                allowOutsideClick: false,
                didOpen: () => {
                    setupDirectorSignatureCreation(documentUrl);
                },
                preConfirm: () => {
                    const container = Swal.getHtmlContainer();
                    const placementPanel = container.querySelector('#placementPanel');
                    const canvas = container.querySelector('#signaturePad');
                    
                    if (!placementPanel || placementPanel.style.display === 'none') {
                        Swal.showValidationMessage('Please draw your signature and click "Use This Signature" to proceed');
                        return false;
                    }
                    
                    if (!canvas) {
                        Swal.showValidationMessage('Signature canvas not found');
                        return false;
                    }
                    
                    // Check if canvas is not empty
                    const ctx = canvas.getContext('2d');
                    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const hasContent = imageData.data.some(channel => channel !== 0);
                    
                    if (!hasContent) {
                        Swal.showValidationMessage('Please draw your signature first');
                        return false;
                    }
                    
                    const overlay = container.querySelector('#signatureOverlay');
                    if (!overlay) {
                        Swal.showValidationMessage('Signature overlay not found');
                        return false;
                    }
                    
                    // Get the PDF canvas and its position
                    const pdfCanvas = container.querySelector('#pdfCanvas');
                    if (!pdfCanvas) {
                        Swal.showValidationMessage('PDF canvas not found');
                        return false;
                    }
                    
                    const canvasRect = pdfCanvas.getBoundingClientRect();
                    const overlayRect = overlay.getBoundingClientRect();
                    
                    // Calculate position RELATIVE TO THE PDF CANVAS
                    const relativeX = overlayRect.left - canvasRect.left;
                    const relativeY = overlayRect.top - canvasRect.top;
                    
                    // Calculate percentage based on PDF canvas dimensions
                    const percentX = parseFloat(((relativeX / canvasRect.width) * 100).toFixed(2));
                    const percentY = parseFloat(((relativeY / canvasRect.height) * 100).toFixed(2));
                    
                    const currentPageSpan = container.querySelector('#currentPage');
                    const selectedPage = currentPageSpan ? parseInt(currentPageSpan.textContent) : 1;
                    
                    return {
                        signature: canvas.toDataURL('image/png'),
                        position: {
                            x: relativeX,
                            y: relativeY,
                            percentX: percentX,
                            percentY: percentY,
                            page: selectedPage
                        }
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    resolve(result.value);
                } else {
                    resolve(null);
                }
            });
        });
    }

    function setupDirectorSignatureCreation(documentUrl) {
        const container = Swal.getHtmlContainer();
        const canvas = container.querySelector('#signaturePad');
        const ctx = canvas.getContext('2d');
        const clearBtn = container.querySelector('#clearSignature');
        const useBtn = container.querySelector('#useSignature');
        const creationPanel = container.querySelector('#signatureCreationPanel');
        const placementPanel = container.querySelector('#placementPanel');
        const stepIndicator = container.querySelector('#stepIndicator');
        const signatureImage = container.querySelector('#signatureImage');
        const signatureOverlay = container.querySelector('#signatureOverlay');
        const positionDisplay = container.querySelector('#signaturePosition');
        
        let isDrawing = false;
        let lastX = 0;
        let lastY = 0;
        let hasSignature = false;

        // Get the display size (CSS pixels)
        const displayWidth = canvas.offsetWidth || 400;
        const displayHeight = canvas.offsetHeight || 120;
        
        // Set canvas internal dimensions
        canvas.width = displayWidth;
        canvas.height = displayHeight;
        canvas.style.width = displayWidth + 'px';
        canvas.style.height = displayHeight + 'px';
        
        // Fill with white background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Set drawing style
        ctx.strokeStyle = '#000000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        function getCoordinates(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            
            let clientX, clientY;
            
            if (e.touches && e.touches.length > 0) {
                clientX = e.touches[0].clientX;
                clientY = e.touches[0].clientY;
            } else {
                clientX = e.clientX;
                clientY = e.clientY;
            }
            
            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY
            };
        }

        function startDrawing(e) {
            e.preventDefault();
            e.stopPropagation();
            isDrawing = true;
            const coords = getCoordinates(e);
            lastX = coords.x;
            lastY = coords.y;
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
        }

        function draw(e) {
            e.preventDefault();
            e.stopPropagation();
            if (!isDrawing) return;
            
            const coords = getCoordinates(e);
            ctx.lineTo(coords.x, coords.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(coords.x, coords.y);
            lastX = coords.x;
            lastY = coords.y;
            
            // Enable "Use This Signature" button
            hasSignature = true;
            useBtn.disabled = false;
        }

        function stopDrawing() {
            isDrawing = false;
            ctx.beginPath();
        }

        // Event listeners for drawing
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);
        canvas.addEventListener('touchstart', startDrawing);
        canvas.addEventListener('touchmove', draw);
        canvas.addEventListener('touchend', stopDrawing);

        // Clear button
        clearBtn.addEventListener('click', () => {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            hasSignature = false;
            useBtn.disabled = true;
        });

        // Use signature button - show placement panel
        useBtn.addEventListener('click', () => {
            if (!hasSignature) return;
            
            // Get signature data
            const signatureDataUrl = canvas.toDataURL('image/png');
            signatureImage.src = signatureDataUrl;
            
            // Hide creation panel, show placement panel
            creationPanel.style.display = 'none';
            placementPanel.style.display = 'block';
            stepIndicator.innerHTML = '<strong>Step 2:</strong> Position your signature on the document';
            
            // Load PDF document
            loadDirectorPdfDocument(documentUrl);
            
            // Make signature draggable
            makeDirectorSignatureDraggable(signatureOverlay, positionDisplay);
        });
    }

    function loadDirectorPdfDocument(documentUrl) {
        const container = Swal.getHtmlContainer();
        const pdfCanvas = container.querySelector('#pdfCanvas');
        const pageNav = container.querySelector('#pageNavigation');
        const prevBtn = container.querySelector('#prevPage');
        const nextBtn = container.querySelector('#nextPage');
        const currentPageSpan = container.querySelector('#currentPage');
        const totalPagesSpan = container.querySelector('#totalPages');
        const zoomIn = container.querySelector('#zoomIn');
        const zoomOut = container.querySelector('#zoomOut');
        const zoomFit = container.querySelector('#zoomFit');
        const zoomLevel = container.querySelector('#zoomLevel');
        
        let pdfDoc = null;
        let currentPage = 1;
        let scale = 1.5;
        
        // Load PDF
        pdfjsLib.getDocument(documentUrl).promise.then(pdf => {
            pdfDoc = pdf;
            totalPagesSpan.textContent = pdf.numPages;
            
            if (pdf.numPages > 1) {
                pageNav.style.display = 'block';
            }
            
            renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
        }).catch(error => {
            console.error('Error loading PDF:', error);
            pdfCanvas.parentElement.innerHTML = '<div class="alert alert-danger">Failed to load PDF document</div>';
        });
        
        // Page navigation
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                currentPageSpan.textContent = currentPage;
                renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
            }
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === pdfDoc.numPages;
        });
        
        nextBtn.addEventListener('click', () => {
            if (pdfDoc && currentPage < pdfDoc.numPages) {
                currentPage++;
                currentPageSpan.textContent = currentPage;
                renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
            }
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === pdfDoc.numPages;
        });
        
        // Zoom controls
        zoomIn.addEventListener('click', () => {
            scale = Math.min(scale + 0.25, 3);
            zoomLevel.textContent = Math.round(scale * 100);
            if (pdfDoc) renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
        });
        
        zoomOut.addEventListener('click', () => {
            scale = Math.max(scale - 0.25, 0.5);
            zoomLevel.textContent = Math.round(scale * 100);
            if (pdfDoc) renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
        });
        
        zoomFit.addEventListener('click', () => {
            scale = 1;
            zoomLevel.textContent = '100';
            if (pdfDoc) renderDirectorPage(pdfDoc, currentPage, pdfCanvas, scale);
        });
    }

    function renderDirectorPage(pdfDoc, pageNum, canvas, scale) {
        pdfDoc.getPage(pageNum).then(page => {
            const viewport = page.getViewport({ scale: scale });
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            
            const ctx = canvas.getContext('2d');
            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            
            page.render(renderContext);
        });
    }

    function makeDirectorSignatureDraggable(overlay, positionDisplay) {
        let isDragging = false;
        let startX, startY;
        let overlayStartX, overlayStartY;
        
        overlay.addEventListener('mousedown', (e) => {
            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            overlayStartX = overlay.offsetLeft;
            overlayStartY = overlay.offsetTop;
            overlay.style.cursor = 'grabbing';
        });
        
        document.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            
            const deltaX = e.clientX - startX;
            const deltaY = e.clientY - startY;
            
            overlay.style.left = (overlayStartX + deltaX) + 'px';
            overlay.style.top = (overlayStartY + deltaY) + 'px';
            
            // Update position display
            const container = Swal.getHtmlContainer();
            const pdfCanvas = container.querySelector('#pdfCanvas');
            if (pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const overlayRect = overlay.getBoundingClientRect();
                const percentX = ((overlayRect.left - canvasRect.left) / canvasRect.width * 100).toFixed(1);
                const percentY = ((overlayRect.top - canvasRect.top) / canvasRect.height * 100).toFixed(1);
                positionDisplay.textContent = `X: ${percentX}%, Y: ${percentY}%`;
            }
        });
        
        document.addEventListener('mouseup', () => {
            isDragging = false;
            overlay.style.cursor = 'grab';
        });
        
        // Touch support
        overlay.addEventListener('touchstart', (e) => {
            isDragging = true;
            const touch = e.touches[0];
            startX = touch.clientX;
            startY = touch.clientY;
            overlayStartX = overlay.offsetLeft;
            overlayStartY = overlay.offsetTop;
        });
        
        document.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            
            const touch = e.touches[0];
            const deltaX = touch.clientX - startX;
            const deltaY = touch.clientY - startY;
            
            overlay.style.left = (overlayStartX + deltaX) + 'px';
            overlay.style.top = (overlayStartY + deltaY) + 'px';
        });
        
        document.addEventListener('touchend', () => {
            isDragging = false;
        });
    }

    async function finalizeDirectorApproval(eventId, pin, signatures) {
        try {
            console.log('Finalizing director approval with signatures:', signatures);
            
            // Show loading indicator
            Swal.fire({
                title: 'Processing...',
                html: 'Embedding signatures into PDF documents...<br><small>This may take a moment for multiple documents</small>',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const response = await fetch(`/director/api/events/${eventId}/approve-with-signature`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    pin: pin,
                    signatures: signatures,
                    remarks: 'Approved and signed by Campus Director'
                })
            });

            const data = await response.json();
            console.log('Approval response:', data);

            if (data.success) {
                let message = `
                    <p>All documents have been processed and the event has been approved.</p>
                    <p><strong>Total Documents:</strong> ${signatures.length}</p>
                    <p><strong>Dates Locked:</strong> Yes</p>
                `;
                
                // Add note about PDF embedding status
                if (data.unsigned_count && data.unsigned_count > 0) {
                    message += `
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Note:</strong> ${data.unsigned_count} document(s) could not be signed.
                            <br>Signatures were recorded in the system but not embedded in those PDFs.
                            <br><small>This may occur with certain PDF formats or corrupted files.</small>
                        </div>
                    `;
                } else {
                    message += `
                        <div class="alert alert-success mt-3">
                            <i class="fas fa-check-circle"></i> All signatures successfully embedded into PDF files
                        </div>
                    `;
                }
                
                if (data.notifications_sent > 0) {
                    message += `<p><i class="fas fa-bell"></i> ${data.notifications_sent} notification(s) sent to stakeholders.</p>`;
                }
                
                Swal.fire({
                    icon: 'success',
                    title: 'Event Approved!',
                    html: message,
                    confirmButtonColor: '#28a745'
                });
                
                loadDirectorPendingSignatures();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error approving event:', error);
            Swal.fire('Error', 'Failed to approve event. Please try again.', 'error');
        }
    }

    // Load pending signatures for director (keeps existing director API for table)
    function loadDirectorPendingSignatures() {
        const tableBody = document.getElementById('directorSignaturesTableBody');
        tableBody.innerHTML = `<tr><td colspan="6" class="text-center" style="padding: 40px;"><i class="fas fa-spinner fa-spin"></i> Loading pending signatures...</td></tr>`;
        
        fetch('/director/api/pending-signatures')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    directorAllSignatures = data.events || [];
                    renderDirectorSignatures(directorAllSignatures);
                    updateDirectorSignatureCounts(directorAllSignatures);
                } else {
                    tableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger" style="padding: 40px;"><i class="fas fa-exclamation-circle"></i> ${data.message || 'Failed to load pending signatures'}</td></tr>`;
                }
            })
            .catch(error => {
                console.error('Error loading pending signatures:', error);
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger" style="padding: 40px;"><i class="fas fa-exclamation-circle"></i> Error loading pending signatures</td></tr>`;
            })
            .finally(() => {
                // Also refresh the generic signatures badge (uses shared /signatures API)
                updateDirectorSignatureBadge();
            });
    }

    // Update the sidebar badge for pending signatures (uses shared API)
    function updateDirectorSignatureBadge() {
        fetch('/signatures/pending')
            .then(resp => resp.json())
            .then(data => {
                const badge = document.getElementById('pendingSignaturesCount');
                if (!badge) return;
                if (data.success && data.documents && data.documents.length > 0) {
                    badge.textContent = data.documents.length;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(err => console.error('Error updating signature badge:', err));
    }
    
    // Render signatures table
    function renderDirectorSignatures(events) {
        const tableBody = document.getElementById('directorSignaturesTableBody');
        
        if (!events || events.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center" style="padding: 60px;">
                        <i class="fas fa-check-circle fa-3x text-success mb-3" style="display: block;"></i>
                        <h5>No Pending Signatures</h5>
                        <p class="text-muted">All events have been signed. Great work!</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        events.forEach(event => {
            const orgType = event.org_type || 'unified';
            const typeBadge = orgType === 'departmental' 
                ? '<span class="badge badge-warning">Departmental</span>' 
                : '<span class="badge badge-info">Unified</span>';
            
            // Build signature progress display
            let progressHtml = buildSignatureProgress(event);
            
            html += `
                <tr data-org-type="${orgType}">
                    <td style="padding: 15px;">
                        <strong>${event.event_name || 'N/A'}</strong>
                        <br><small class="text-muted">${event.event_id}</small>
                    </td>
                    <td style="padding: 15px;">${event.organization_name || 'N/A'}</td>
                    <td style="padding: 15px; text-align: center;">${typeBadge}</td>
                    <td style="padding: 15px;">${formatEventDate(event.start_date)}</td>
                    <td style="padding: 15px;">${progressHtml}</td>
                    <td style="padding: 15px; text-align: center;">
                        <button class="btn btn-primary btn-sm" onclick="approveDirectorEvent('${event.event_id}')">
                            <i class="fas fa-signature"></i> Review & Sign
                        </button>
                    </td>
                </tr>
            `;
        });
        
        tableBody.innerHTML = html;
    }
    
    // Build signature progress display
    function buildSignatureProgress(event) {
        const signatures = event.signatures || {};
        let html = '<div style="display: flex; flex-wrap: wrap; gap: 5px;">';
        
        // SAS
        const sasStatus = signatures.sas || 'pending';
        html += `<span class="signature-step ${sasStatus === 'signed' ? 'completed' : 'pending'}">
            <i class="fas fa-${sasStatus === 'signed' ? 'check' : 'clock'}"></i> SAS
        </span>`;
        
        // Adviser
        const adviserStatus = signatures.adviser || 'pending';
        html += `<span class="signature-step ${adviserStatus === 'signed' ? 'completed' : 'pending'}">
            <i class="fas fa-${adviserStatus === 'signed' ? 'check' : 'clock'}"></i> Adviser
        </span>`;
        
        // College Dean (only for departmental)
        if (event.org_type === 'departmental') {
            const deanStatus = signatures.college_dean || 'pending';
            html += `<span class="signature-step ${deanStatus === 'signed' ? 'completed' : 'pending'}">
                <i class="fas fa-${deanStatus === 'signed' ? 'check' : 'clock'}"></i> Dean
            </span>`;
        }
        
        // Director (current user's turn)
        const directorStatus = signatures.campus_director || 'pending';
        html += `<span class="signature-step current">
            <i class="fas fa-pen"></i> Director
        </span>`;
        
        html += '</div>';
        return html;
    }
    
    // Update signature counts
    function updateDirectorSignatureCounts(events) {
        const all = events.length;
        const unified = events.filter(e => e.org_type === 'unified').length;
        const departmental = events.filter(e => e.org_type === 'departmental').length;
        
        document.getElementById('allSignaturesCount').textContent = all;
        document.getElementById('unifiedSignaturesCount').textContent = unified;
        document.getElementById('departmentalSignaturesCount').textContent = departmental;
        
        // Update sidebar badge
        const badge = document.getElementById('pendingSignaturesCount');
        if (badge) {
            if (all > 0) {
                badge.textContent = all;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }
    }
    
    // Filter signatures by organization type
    function filterDirectorSignatures(filter) {
        // Update active tab
        document.querySelectorAll('.signature-tab-btn').forEach(btn => {
            btn.classList.remove('active', 'btn-primary');
            btn.classList.add('btn-outline-' + (btn.dataset.filter === 'unified' ? 'info' : btn.dataset.filter === 'departmental' ? 'warning' : 'secondary'));
        });
        
        const activeBtn = document.querySelector(`.signature-tab-btn[data-filter="${filter}"]`);
        if (activeBtn) {
            activeBtn.classList.remove('btn-outline-info', 'btn-outline-warning', 'btn-outline-secondary');
            activeBtn.classList.add('active', 'btn-primary');
        }
        
        // Filter events
        let filteredEvents = directorAllSignatures;
        if (filter !== 'all') {
            filteredEvents = directorAllSignatures.filter(e => e.org_type === filter);
        }
        
        renderDirectorSignatures(filteredEvents);
    }
    
    // Format event date
    function formatEventDate(dateStr) {
        if (!dateStr) return 'N/A';
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }
    
    // Switch signature tabs
    function switchDirectorSignatureTab(tabName, event) {
        if (event) event.preventDefault();
        
        // Update tab buttons
        document.querySelectorAll('#directorSignatureTabs .nav-link').forEach(function(tab) {
            tab.classList.remove('active');
        });
        
        // Update tab panes
        document.querySelectorAll('#directorSignatureTabContent .tab-pane').forEach(function(pane) {
            pane.classList.remove('show', 'active');
        });
        
        if (tabName === 'draw') {
            document.querySelector('#directorSignatureTabs .nav-link[href="#directorDrawSignature"]').classList.add('active');
            document.getElementById('directorDrawSignature').classList.add('show', 'active');
            setTimeout(function() {
                initDirectorSignaturePad();
            }, 50);
        } else if (tabName === 'upload') {
            document.querySelector('#directorSignatureTabs .nav-link[href="#directorUploadSignature"]').classList.add('active');
            document.getElementById('directorUploadSignature').classList.add('show', 'active');
        }
    }
    
    // Initialize signature pad
    function initDirectorSignaturePad() {
        directorSignatureCanvas = document.getElementById('directorSignaturePad');
        if (!directorSignatureCanvas) return;
        
        directorSignatureCtx = directorSignatureCanvas.getContext('2d');
        
        // Set canvas size
        const container = directorSignatureCanvas.parentElement;
        directorSignatureCanvas.width = container.offsetWidth - 4;
        directorSignatureCanvas.height = 150;
        
        // Clear and set background
        clearDirectorSignature();
        
        // Mouse events
        directorSignatureCanvas.addEventListener('mousedown', startDirectorDrawing);
        directorSignatureCanvas.addEventListener('mousemove', directorDraw);
        directorSignatureCanvas.addEventListener('mouseup', stopDirectorDrawing);
        directorSignatureCanvas.addEventListener('mouseout', stopDirectorDrawing);
        
        // Touch events
        directorSignatureCanvas.addEventListener('touchstart', function(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousedown', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            directorSignatureCanvas.dispatchEvent(mouseEvent);
        });
        
        directorSignatureCanvas.addEventListener('touchmove', function(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            directorSignatureCanvas.dispatchEvent(mouseEvent);
        });
        
        directorSignatureCanvas.addEventListener('touchend', function(e) {
            e.preventDefault();
            const mouseEvent = new MouseEvent('mouseup', {});
            directorSignatureCanvas.dispatchEvent(mouseEvent);
        });
    }
    
    function startDirectorDrawing(e) {
        directorIsDrawing = true;
        const rect = directorSignatureCanvas.getBoundingClientRect();
        directorSignatureCtx.beginPath();
        directorSignatureCtx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
    }
    
    function directorDraw(e) {
        if (!directorIsDrawing) return;
        directorHasDrawn = true; // Mark that user has drawn
        const rect = directorSignatureCanvas.getBoundingClientRect();
        directorSignatureCtx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        directorSignatureCtx.strokeStyle = '#000';
        directorSignatureCtx.lineWidth = 2;
        directorSignatureCtx.lineCap = 'round';
        directorSignatureCtx.stroke();
    }
    
    function stopDirectorDrawing() {
        directorIsDrawing = false;
    }
    
    function clearDirectorSignature() {
        if (!directorSignatureCtx) return;
        directorSignatureCtx.fillStyle = '#fff';
        directorSignatureCtx.fillRect(0, 0, directorSignatureCanvas.width, directorSignatureCanvas.height);
        directorSignatureData = null;
        directorHasDrawn = false; // Reset drawing flag
    }
    
    function clearDirectorUpload() {
        const input = document.getElementById('directorSignatureUpload');
        const preview = document.getElementById('directorUploadPreview');
        const placeholder = document.getElementById('directorUploadPlaceholder');
        if (input) input.value = '';
        if (preview) preview.style.display = 'none';
        if (placeholder) placeholder.style.display = 'block';
        directorSignatureData = null;
    }
    
    // Handle signature upload
    function handleDirectorSignatureUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('directorUploadPreview');
                const placeholder = document.getElementById('directorUploadPlaceholder');
                const uploadedImg = document.getElementById('directorUploadedSignature');
                
                if (uploadedImg) uploadedImg.src = e.target.result;
                if (preview) preview.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
                
                directorSignatureData = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Director step variables
    let directorCurrentStep = 1;
    let directorEventDocuments = [];
    let directorSelectedDocument = null;
    let directorSignaturePosition = { percentX: 70, percentY: 85 }; // Default bottom-right position
    let directorPdfDoc = null;
    
    // Open director signature modal
    function openDirectorSignatureModal(eventId) {
        directorCurrentEventId = eventId;
        directorCurrentStep = 1;
        directorEventDocuments = [];
        directorSelectedDocument = null;
        directorSignaturePosition = { percentX: 70, percentY: 85 };
        
        const modal = document.getElementById('directorSignatureModal');
        const eventInfo = document.getElementById('directorEventInfo');
        const signatureProgress = document.getElementById('directorSignatureProgress');
        
        eventInfo.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading event details...</div>';
        signatureProgress.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
        
        // Reset steps
        updateDirectorStepUI(1);
        
        modal.style.display = 'flex';
        
        // Initialize signature pad
        setTimeout(() => {
            initDirectorSignaturePad();
        }, 100);
        
        // Fetch event details
        fetch(`/director/api/events/${eventId}/signature-details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const event = data.event;
                    directorEventDocuments = data.documents || [];
                    
                    eventInfo.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Event Name:</strong> ${event.event_name || 'N/A'}
                            </div>
                            <div class="col-md-6">
                                <strong>Organization:</strong> ${event.organization_name || 'N/A'}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <strong>Date:</strong> ${event.start_date || 'N/A'}
                            </div>
                            <div class="col-md-6">
                                <strong>Type:</strong> ${event.org_type === 'departmental' ? '<span class="badge badge-warning">Departmental</span>' : '<span class="badge badge-info">Unified</span>'}
                            </div>
                        </div>
                    `;
                    
                    // Signature progress
                    const signatures = data.signatures || {};
                    let progressHtml = '<div style="display: flex; flex-wrap: wrap; gap: 10px;">';
                    
                    // SAS
                    progressHtml += `<span class="signature-step ${signatures.sas?.status === 'signed' ? 'completed' : 'pending'}">
                        <i class="fas fa-${signatures.sas?.status === 'signed' ? 'check-circle' : 'clock'}"></i>
                        SAS ${signatures.sas?.name ? '(' + signatures.sas.name + ')' : ''}
                    </span>`;
                    
                    // Adviser
                    progressHtml += `<span class="signature-step ${signatures.adviser?.status === 'signed' ? 'completed' : 'pending'}">
                        <i class="fas fa-${signatures.adviser?.status === 'signed' ? 'check-circle' : 'clock'}"></i>
                        Adviser ${signatures.adviser?.name ? '(' + signatures.adviser.name + ')' : ''}
                    </span>`;
                    
                    // College Dean (for departmental)
                    if (event.org_type === 'departmental') {
                        progressHtml += `<span class="signature-step ${signatures.college_dean?.status === 'signed' ? 'completed' : 'pending'}">
                            <i class="fas fa-${signatures.college_dean?.status === 'signed' ? 'check-circle' : 'clock'}"></i>
                            College Dean ${signatures.college_dean?.name ? '(' + signatures.college_dean.name + ')' : ''}
                        </span>`;
                    }
                    
                    // Director (current)
                    progressHtml += `<span class="signature-step current">
                        <i class="fas fa-pen"></i> Campus Director (Your Turn)
                    </span>`;
                    
                    progressHtml += '</div>';
                    signatureProgress.innerHTML = progressHtml;
                    
                    // Populate document selector for step 2
                    populateDocumentSelector();
                } else {
                    eventInfo.innerHTML = '<div class="alert alert-warning">Failed to load event details</div>';
                }
            })
            .catch(error => {
                console.error('Error loading event details:', error);
                eventInfo.innerHTML = '<div class="alert alert-danger">Error loading event details</div>';
            });
    }
    
    function populateDocumentSelector() {
        const selector = document.getElementById('directorDocumentSelector');
        if (!selector) return;
        
        selector.innerHTML = '<option value="">-- Select a document --</option>';
        
        directorEventDocuments.forEach((doc, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = doc.document_name || `Document ${index + 1}`;
            option.dataset.path = doc.document_path;
            selector.appendChild(option);
        });
    }
    
    function updateDirectorStepUI(step) {
        directorCurrentStep = step;
        
        // Update step indicators
        for (let i = 1; i <= 3; i++) {
            const indicator = document.getElementById(`step${i}Indicator`);
            const stepNumber = indicator?.querySelector('.step-number');
            if (stepNumber) {
                stepNumber.classList.remove('active', 'completed');
                if (i < step) {
                    stepNumber.classList.add('completed');
                } else if (i === step) {
                    stepNumber.classList.add('active');
                }
            }
        }
        
        // Show/hide step content
        document.getElementById('directorStep1').style.display = step === 1 ? 'block' : 'none';
        document.getElementById('directorStep2').style.display = step === 2 ? 'block' : 'none';
        document.getElementById('directorStep3').style.display = step === 3 ? 'block' : 'none';
        
        // Update buttons
        document.getElementById('directorRejectBtn').style.display = step === 1 ? 'inline-block' : 'none';
        document.getElementById('directorBackBtn').style.display = step > 1 ? 'inline-block' : 'none';
        document.getElementById('directorNextBtn').style.display = step < 3 ? 'inline-block' : 'none';
        document.getElementById('directorSignApproveBtn').style.display = step === 3 ? 'inline-block' : 'none';
        
        // Update next button text and onclick handler
        const nextBtn = document.getElementById('directorNextBtn');
        if (step === 1) {
            nextBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Next: Place Signature';
            nextBtn.onclick = () => goToDirectorStep(2);
        } else if (step === 2) {
            nextBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Next: Confirm';
            nextBtn.onclick = () => goToDirectorStep(3);
        }
    }
    
    function goToDirectorStep(step) {
        if (step === 2 && directorCurrentStep === 1) {
            // Validate signature exists
            const activeTab = document.querySelector('#directorSignatureTabs .nav-link.active');
            const isDrawTab = activeTab && activeTab.getAttribute('href') === '#directorDrawSignature';
            
            if (isDrawTab) {
                if (isDirectorCanvasEmpty()) {
                    showDirectorToast('Please draw your signature before proceeding', 'warning');
                    return;
                }
                directorSignatureData = directorSignatureCanvas.toDataURL('image/png');
            } else {
                if (!directorSignatureData) {
                    showDirectorToast('Please upload your signature before proceeding', 'warning');
                    return;
                }
            }
            
            // Show signature preview
            document.getElementById('signaturePreviewImg').src = directorSignatureData;
            document.getElementById('placedSignatureImg').src = directorSignatureData;
            
            updateDirectorStepUI(2);
            
            // Auto-select first document if available
            const selector = document.getElementById('directorDocumentSelector');
            if (selector && selector.options.length > 1) {
                selector.selectedIndex = 1;
                loadDocumentForSigning();
            }
        } else if (step === 3 && directorCurrentStep === 2) {
            // Signature is already validated in step 1, document selection is optional
            // Update summary
            const docName = directorSelectedDocument ? directorSelectedDocument.name : 'No specific document selected';
            document.getElementById('summaryDocumentName').textContent = docName;
            document.getElementById('summarySignatureImg').src = directorSignatureData;
            
            updateDirectorStepUI(3);
        } else if (step === 1) {
            updateDirectorStepUI(1);
        } else if (step === 2 && directorCurrentStep === 3) {
            updateDirectorStepUI(2);
        }
    }
    
    function loadDocumentForSigning() {
        const selector = document.getElementById('directorDocumentSelector');
        const container = document.getElementById('documentPlacementContainer');
        const canvas = document.getElementById('documentCanvas');
        const placeholder = document.getElementById('documentPlaceholder');
        
        if (!selector || selector.value === '') {
            canvas.style.display = 'none';
            placeholder.style.display = 'block';
            directorSelectedDocument = null;
            return;
        }
        
        const docIndex = parseInt(selector.value);
        const doc = directorEventDocuments[docIndex];
        
        if (!doc) return;
        
        directorSelectedDocument = {
            index: docIndex,
            name: doc.document_name || `Document ${docIndex + 1}`,
            path: doc.document_path,
            type: doc.document_type
        };
        
        placeholder.style.display = 'none';
        canvas.style.display = 'block';
        
        // Load PDF using PDF.js if available, or show image preview
        loadDocumentPreview(doc.document_path);
    }
    
    function loadDocumentPreview(path) {
        const canvas = document.getElementById('documentCanvas');
        const ctx = canvas.getContext('2d');
        const container = document.getElementById('documentPlacementContainer');
        const marker = document.getElementById('signaturePlacementMarker');
        const positionInfo = document.getElementById('signaturePositionInfo');
        
        // Check if path is valid
        if (!path || path === '' || path === 'null' || path === 'undefined') {
            console.log('No document path provided, showing fallback');
            showDocumentFallback(path, canvas, ctx, marker, positionInfo);
            return;
        }
        
        // Check if path looks like a valid file path (basic validation)
        // Avoid making network requests for obviously invalid paths
        if (!path.includes('/') || path.length < 5) {
            console.log('Invalid document path, showing fallback');
            showDocumentFallback(path, canvas, ctx, marker, positionInfo);
            return;
        }
        
        // For now, just show fallback for all documents to avoid 404 errors
        // TODO: Implement proper document storage and retrieval
        console.log('Using fallback view for document preview');
        showDocumentFallback(path, canvas, ctx, marker, positionInfo);
    }
    
    function showDocumentFallback(path, canvas, ctx, marker, positionInfo) {
        // Draw a placeholder document area
        canvas.width = 600;
        canvas.height = 800;
        
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.strokeStyle = '#dee2e6';
        ctx.lineWidth = 2;
        ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
        
        // Header area
        ctx.fillStyle = '#f8f9fa';
        ctx.fillRect(10, 10, canvas.width - 20, 80);
        
        ctx.fillStyle = '#495057';
        ctx.font = 'bold 18px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('Document Preview', canvas.width / 2, 50);
        ctx.font = '14px Arial';
        ctx.fillText('Click below to place your signature', canvas.width / 2, 70);
        
        // Link to open full document
        ctx.fillStyle = '#3b82f6';
        ctx.font = '12px Arial';
        ctx.fillText('Open full document in new tab →', canvas.width / 2, 110);
        
        // Signature area indicator
        ctx.fillStyle = '#e9ecef';
        ctx.fillRect(300, 650, 280, 100);
        ctx.strokeStyle = '#adb5bd';
        ctx.setLineDash([5, 5]);
        ctx.strokeRect(300, 650, 280, 100);
        ctx.setLineDash([]);
        
        ctx.fillStyle = '#6c757d';
        ctx.font = '12px Arial';
        ctx.fillText('Campus Director Signature Area', 440, 700);
        
        setupSignaturePlacement(canvas, marker, positionInfo);
    }
    
    function setupSignaturePlacement(canvas, marker, positionInfo) {
        // Remove existing listeners
        canvas.removeEventListener('click', handleDocumentClick);
        
        // Add click handler
        canvas.addEventListener('click', handleDocumentClick);
        
        // Show initial position
        positionInfo.style.display = 'block';
        updateSignaturePlacement(directorSignaturePosition.percentX, directorSignaturePosition.percentY);
    }
    
    function handleDocumentClick(e) {
        const canvas = document.getElementById('documentCanvas');
        const rect = canvas.getBoundingClientRect();
        
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const percentX = (x / canvas.width) * 100;
        const percentY = (y / canvas.height) * 100;
        
        updateSignaturePlacement(percentX, percentY);
    }
    
    function updateSignaturePlacement(percentX, percentY) {
        const canvas = document.getElementById('documentCanvas');
        const marker = document.getElementById('signaturePlacementMarker');
        const container = document.getElementById('documentPlacementContainer');
        
        // Clamp values
        percentX = Math.max(5, Math.min(95, percentX));
        percentY = Math.max(5, Math.min(95, percentY));
        
        directorSignaturePosition = { percentX, percentY };
        
        // Update position display
        document.getElementById('positionX').textContent = percentX.toFixed(1);
        document.getElementById('positionY').textContent = percentY.toFixed(1);
        
        // Position the marker
        const canvasRect = canvas.getBoundingClientRect();
        const containerRect = container.getBoundingClientRect();
        
        const markerX = (canvas.offsetLeft + (canvas.width * percentX / 100)) - 50;
        const markerY = (canvas.offsetTop + (canvas.height * percentY / 100)) - 25;
        
        marker.style.left = markerX + 'px';
        marker.style.top = markerY + 'px';
        marker.style.display = 'block';
    }
    
    function closeDirectorSignatureModal() {
        const modal = document.getElementById('directorSignatureModal');
        if (modal) {
            modal.style.display = 'none';
        }
        directorCurrentEventId = null;
        directorSignatureData = null;
        directorCurrentStep = 1;
        directorEventDocuments = [];
        directorSelectedDocument = null;
        clearDirectorSignature();
        clearDirectorUpload();
        
        const remarks = document.getElementById('directorSignatureRemarks');
        if (remarks) remarks.value = '';
        
        // Hide marker
        const marker = document.getElementById('signaturePlacementMarker');
        if (marker) marker.style.display = 'none';
    }
    
    // Check if canvas has content
    function isDirectorCanvasEmpty() {
        // Use the hasDrawn flag as primary check
        return !directorHasDrawn;
    }
    
    // Approve event with signature
    function approveEventWithDirectorSignature() {
        if (!directorCurrentEventId) {
            showDirectorToast('No event selected', 'error');
            return;
        }
        
        // Signature data should already be set from step 1
        if (!directorSignatureData) {
            showDirectorToast('No signature found. Please go back and draw/upload your signature.', 'warning');
            return;
        }
        
        const remarks = document.getElementById('directorSignatureRemarks').value.trim() || 'Approved and signed by Campus Director';
        
        // Show loading
        const btn = document.getElementById('directorSignApproveBtn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        
        // Prepare request data with signature position
        const requestData = {
            remarks: remarks,
            signature: directorSignatureData,
            position: {
                percentX: directorSignaturePosition.percentX,
                percentY: directorSignaturePosition.percentY
            }
        };
        
        // Add selected document info if available
        if (directorSelectedDocument) {
            requestData.document = {
                type: directorSelectedDocument.type,
                path: directorSelectedDocument.path,
                name: directorSelectedDocument.name
            };
        }
        
        (async () => {
            try {
                // Use universal signature endpoint
                const payload = Object.assign({}, requestData, {
                    event_id: directorCurrentEventId,
                    signatory_role: 'campus_director'
                });

                const resp = await fetch('/events/approve', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });

                const data = await resp.json();
                btn.disabled = false;
                btn.innerHTML = originalText;

                if (data.success) {
                    closeDirectorSignatureModal();
                    showDirectorToast('Event approved and signed successfully!', 'success');
                    loadDirectorPendingSignatures();
                } else {
                    showDirectorToast('Failed to approve event: ' + (data.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                btn.disabled = false;
                btn.innerHTML = originalText;
                showDirectorToast('Failed to approve event. Please try again.', 'error');
            }
        })();
    }
    
    // Reject event
    function rejectEventAsDirector() {
        if (!directorCurrentEventId) {
            showDirectorToast('No event selected', 'error');
            return;
        }
        
        const remarks = document.getElementById('directorSignatureRemarks').value.trim();
        if (remarks.length < 10) {
            showDirectorToast('Please provide a rejection reason (at least 10 characters) in the remarks field', 'warning');
            return;
        }
        
        const btn = document.querySelector('#directorSignatureModal .btn-danger');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
        
        (async () => {
            try {
                const response = await fetch('/events/reject', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ event_id: directorCurrentEventId, signatory_role: 'campus_director', reason: remarks })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = originalText;

                if (data.success) {
                    closeDirectorSignatureModal();
                    showDirectorToast('Event rejected successfully', 'success');
                    loadDirectorPendingSignatures();
                } else {
                    showDirectorToast('Failed to reject event: ' + (data.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                btn.disabled = false;
                btn.innerHTML = originalText;
                showDirectorToast('Failed to reject event. Please try again.', 'error');
            }
        })();
    }
    
    // Toast notification
    function showDirectorToast(message, type = 'success') {
        const toast = document.getElementById('directorNotificationToast');
        const messageEl = toast.querySelector('.director-toast-message');
        const iconEl = toast.querySelector('.director-toast-icon');
        
        toast.className = 'director-toast ' + type;
        messageEl.textContent = message;
        
        if (type === 'success') {
            iconEl.className = 'director-toast-icon fas fa-check-circle';
        } else if (type === 'error') {
            iconEl.className = 'director-toast-icon fas fa-times-circle';
        } else if (type === 'warning') {
            iconEl.className = 'director-toast-icon fas fa-exclamation-triangle';
        }
        
        toast.style.display = 'block';
        
        setTimeout(() => {
            hideDirectorToast();
        }, 4000);
    }
    
    function hideDirectorToast() {
        const toast = document.getElementById('directorNotificationToast');
        toast.style.display = 'none';
    }
</script>

<script src="<?php echo e(asset('js/document-signatures.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/dashboards/director.blade.php ENDPATH**/ ?>