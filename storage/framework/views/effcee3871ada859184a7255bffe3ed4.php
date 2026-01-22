

<?php $__env->startSection('title', 'Adviser Dashboard | OrgSync+'); ?>
<?php $__env->startSection('dashboard-title', 'Organization Adviser Dashboard'); ?>

<?php $__env->startSection('sidebar'); ?>

<aside class="org-sidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            
            <li class="nav-item">
                <a href="#" class="nav-link active" data-section="home">
                    <i class="nav-icon fas fa-home"></i>
                    <span class="nav-text">Home</span>
                </a>
            </li>
            
            
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="announcement">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span class="nav-text">Announcement</span>
                </a>
            </li>
            
            
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="calendar">
                    <i class="nav-icon fas fa-calendar-alt"></i>
                    <span class="nav-text">Calendar</span>
                </a>
            </li>
            
            
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="leaderboard">
                    <i class="nav-icon fas fa-trophy"></i>
                    <span class="nav-text">Leaderboard</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="requests">
                    <i class="nav-icon fas fa-clipboard-list"></i>
                    <span class="nav-text">Requests</span>
                    <span class="badge badge-warning" id="pendingRequestsCount" style="display:none; margin-left: auto; background: #ffc107; color: #000; padding: 2px 8px; border-radius: 10px; font-size: 11px;">0</span>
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
                        <a href="#" class="submenu-link" data-section="personnel">
                            <span>Personnel</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="organizations">
                            <span>Organizations</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="accreditation">
                            <span>Accreditation</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="requests">
                            <span>Requests</span>
                            <span class="badge badge-pending" id="adviserPendingDocsCount" style="display:none;">0</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="events">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="finance">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="settings">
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
    const sidebar = document.querySelector('.org-sidebar');
    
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
            const elements = document.querySelectorAll('.dashboard-stats, .adviser-actions, .dashboard-content, .content-section, .content-section.full-width');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
            
            console.log('Adviser Sidebar toggled:', isCollapsed ? 'collapsed' : 'expanded');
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
            // Don't prevent default for external routes
            if (!this.getAttribute('href').startsWith('#')) {
                return;
            }
            
            e.preventDefault();
            
            // Remove active class from all menu links
            menuLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            const section = this.dataset.section;
            
            // Call showSection function to actually display the section
            if (section && typeof showSection === 'function') {
                showSection(section);
            }
            
            // Store active section in localStorage for persistence
            localStorage.setItem('activeAdviserSection', section);
            
            // Trigger custom event for section change
            window.dispatchEvent(new CustomEvent('adviserMenuChanged', {
                detail: { section: section }
            }));
        });
    });
    
    // Initialize active section from localStorage or default to home
    const storedSection = localStorage.getItem('activeAdviserSection');
    const currentSection = storedSection || 'home';
    
    // Update active menu item
    const activeLink = document.querySelector(`.nav-link[data-section="${currentSection}"], .submenu-link[data-section="${currentSection}"]`);
    if (activeLink) {
        menuLinks.forEach(l => l.classList.remove('active'));
        activeLink.classList.add('active');
        
        // If it's a submenu item, ensure the submenu is open
        if (activeLink.classList.contains('submenu-link')) {
            const submenu = activeLink.closest('.submenu');
            const toggle = submenu.previousElementSibling;
            const arrow = toggle.querySelector('.submenu-arrow');
            
            submenu.classList.add('show');
            arrow.classList.add('rotated');
            toggle.setAttribute('aria-expanded', 'true');
        }
    }
    
    // Store current section
    localStorage.setItem('activeAdviserSection', currentSection);
    
    // Trigger initial event
    window.dispatchEvent(new CustomEvent('adviserMenuChanged', {
        detail: { section: currentSection }
    }));
});

// Function to get current active section
function getCurrentAdviserSection() {
    const storedSection = localStorage.getItem('activeAdviserSection');
    return storedSection || 'home';
}

// Function to check if a specific section is active
function isAdviserSection(sectionName) {
    return getCurrentAdviserSection() === sectionName;
}
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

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

<style>
/* Organization Details Modal Styles */
.org-details-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.org-details-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
}

.org-details-modal-container {
    position: relative;
    background: #fff;
    border-radius: 16px;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from { transform: translateY(-30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.org-details-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
}

.org-details-modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.org-details-modal-header .close-btn {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.2s;
}

.org-details-modal-header .close-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.org-details-modal-body {
    padding: 24px;
    overflow-y: auto;
    max-height: calc(90vh - 70px);
}

/* Organization Details Content Styles */
.org-details-header {
    display: flex;
    gap: 24px;
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.org-logo-section {
    flex-shrink: 0;
}

.org-logo {
    width: 100px;
    height: 100px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.org-logo-placeholder {
    width: 100px;
    height: 100px;
    border-radius: 12px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.org-info-section {
    flex: 1;
}

.org-name {
    margin: 0 0 4px 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e3c72;
}

.org-abbreviation {
    color: #6b7280;
    font-size: 1rem;
}

.org-badges {
    display: flex;
    gap: 8px;
    margin: 12px 0;
    flex-wrap: wrap;
}

.org-badges .badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-type {
    background: #e0e7ff;
    color: #4338ca;
}

.badge-college {
    background: #fef3c7;
    color: #92400e;
}

.badge-status.active {
    background: #d1fae5;
    color: #065f46;
}

.badge-status.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.org-email {
    margin: 8px 0 0;
    color: #6b7280;
    font-size: 0.9rem;
}

.org-email i {
    margin-right: 6px;
}

.org-section {
    margin-bottom: 20px;
}

.org-section h4 {
    margin: 0 0 12px 0;
    font-size: 1rem;
    font-weight: 600;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 8px;
}

.org-section h4 i {
    color: #1e3c72;
}

.org-description {
    color: #6b7280;
    line-height: 1.6;
    margin: 0;
}

.org-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}

.stat-card {
    background: #f9fafb;
    border-radius: 12px;
    padding: 16px;
    text-align: center;
}

.stat-icon {
    font-size: 1.5rem;
    color: #1e3c72;
    margin-bottom: 8px;
}

.stat-icon.approved { color: #10b981; }
.stat-icon.pending { color: #f59e0b; }
.stat-icon.completed { color: #6366f1; }

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1f2937;
}

.stat-label {
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.org-details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.officers-list, .staff-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.officer-item, .staff-item {
    background: #f9fafb;
    border-radius: 8px;
    padding: 12px;
}

.officer-role, .staff-role {
    display: block;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #1e3c72;
    font-weight: 600;
    margin-bottom: 4px;
}

.officer-name, .staff-name {
    display: block;
    font-weight: 600;
    color: #1f2937;
}

.officer-contact, .staff-contact, .officer-info, .staff-info {
    display: block;
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 4px;
}

.no-data {
    color: #9ca3af;
    font-style: italic;
    margin: 0;
}

@media (max-width: 768px) {
    .org-details-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .org-badges {
        justify-content: center;
    }
    
    .org-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .org-details-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Home Section -->
<div id="home" class="dashboard-content" style="display: block;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-home"></i> Home</h3>
        </div>
        <div id="home-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading home content...</p>
        </div>
    </div>
</div>

<!-- Announcement Section -->
<div id="announcement" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-bullhorn"></i> Announcements</h3>
        </div>
        <div id="announcements-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading announcements...</p>
        </div>
    </div>
</div>

<!-- Calendar Section -->
<div id="calendar" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-calendar-alt"></i> Calendar & Scheduling</h3>
        </div>
        <div id="calendar-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>
        </div>
    </div>
</div>

<!-- Leaderboard Section -->
<div id="leaderboard" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-trophy"></i> Organization Leaderboard</h3>
        </div>
        <div id="standalone-leaderboard-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>
        </div>
    </div>
</div>

<!-- Requests Section -->
<div id="requests" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        
        <div style="display: flex; gap: 0; margin-bottom: 24px; border-bottom: 2px solid #e2e8f0;">
            <button class="request-type-tab active" id="eventRequestsTab" onclick="switchRequestType('events')" style="
                padding: 14px 28px;
                border: none;
                background: transparent;
                color: #1e40af;
                font-weight: 600;
                font-size: 15px;
                cursor: pointer;
                border-bottom: 3px solid #1e40af;
                margin-bottom: -2px;
                transition: all 0.2s;
            ">
                <i class="fas fa-calendar-alt"></i> Event Requests
            </button>
            <button class="request-type-tab" id="concernRequestsTab" onclick="switchRequestType('concerns')" style="
                padding: 14px 28px;
                border: none;
                background: transparent;
                color: #64748b;
                font-weight: 600;
                font-size: 15px;
                cursor: pointer;
                border-bottom: 3px solid transparent;
                margin-bottom: -2px;
                transition: all 0.2s;
            ">
                <i class="fas fa-user-edit"></i> Other Concerns <span class="badge" id="concernPendingBadge" style="background: #ef4444; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 6px; display: none;">0</span>
            </button>
        </div>

        
        <div id="eventRequestsSection">
            <div class="section-header">
                <h3><i class="fas fa-clipboard-list"></i> Event Requests</h3>
                <button class="btn btn-secondary" onclick="loadEventRequests()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            
            <!-- Filter Tabs -->
            <div class="filter-tabs mb-3">
                <button class="filter-tab active" data-filter="pending" onclick="filterEventRequests('pending')">
                    <i class="fas fa-clock"></i> Pending <span class="badge" id="pendingCount">0</span>
                </button>
                <button class="filter-tab" data-filter="approved" onclick="filterEventRequests('approved')">
                    <i class="fas fa-check-circle"></i> Approved <span class="badge" id="approvedCount">0</span>
                </button>
                <button class="filter-tab" data-filter="rejected" onclick="filterEventRequests('rejected')">
                    <i class="fas fa-times-circle"></i> Rejected <span class="badge" id="rejectedCount">0</span>
                </button>
                <button class="filter-tab" data-filter="all" onclick="filterEventRequests('all')">
                    <i class="fas fa-list"></i> All <span class="badge" id="allCount">0</span>
                </button>
            </div>
            
            <div class="table-container">
                <table class="data-table" id="eventRequestsTable">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading event requests...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div id="concernRequestsSection" style="display: none;">
            <div class="section-header">
                <h3><i class="fas fa-user-edit"></i> Other Concern Requests</h3>
                <button class="btn btn-secondary" onclick="loadConcernRequests()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            
            <!-- Filter Tabs for Concerns -->
            <div class="filter-tabs mb-3">
                <button class="filter-tab active" data-filter="pending" onclick="filterConcernRequests('pending')">
                    <i class="fas fa-clock"></i> Pending <span class="badge" id="concernPendingCount">0</span>
                </button>
                <button class="filter-tab" data-filter="approved" onclick="filterConcernRequests('approved')">
                    <i class="fas fa-check-circle"></i> Approved <span class="badge" id="concernApprovedCount">0</span>
                </button>
                <button class="filter-tab" data-filter="rejected" onclick="filterConcernRequests('rejected')">
                    <i class="fas fa-times-circle"></i> Rejected <span class="badge" id="concernRejectedCount">0</span>
                </button>
                <button class="filter-tab" data-filter="all" onclick="filterConcernRequests('all')">
                    <i class="fas fa-list"></i> All <span class="badge" id="concernAllCount">0</span>
                </button>
            </div>
            
            <div class="table-container">
                <table class="data-table" id="concernRequestsTable">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Organization</th>
                            <th>Concern Type</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading concern requests...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Personnel Section -->
<div id="personnel" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-users"></i> Personnel Management</h3>
            <button class="btn btn-secondary" onclick="loadPersonnel()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="personnel-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading personnel...</p>
        </div>
    </div>
</div>

<!-- Organizations Section -->
<div id="organizations" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> Organizations Under Advisement</h3>
            <div class="header-actions">
                <button id="refreshOrgsBtn" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Organization Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-building text-primary"></i>
                </div>
                <div class="stat-content">
                    <h4 id="totalOrgsCount">0</h4>
                    <p>Organizations Under Advisement</p>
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
                    <i class="fas fa-users text-info"></i>
                </div>
                <div class="stat-content">
                    <h4 id="totalMembersCount">0</h4>
                    <p>Total Members</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                </div>
                <div class="stat-content">
                    <h4 id="pendingReportsCount">0</h4>
                    <p>Pending Reports</p>
                </div>
            </div>
        </div>

        <!-- Organizations Table -->
        <div class="table-container">
            <table class="data-table" id="organizationsTable">
                <thead>
                    <tr>
                        <th>Organization Name</th>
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
                        <td colspan="7" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading organizations...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Accreditation Section -->
<div id="accreditation" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-certificate"></i> Accreditation Management</h3>
            <button class="btn btn-secondary" onclick="loadAccreditation()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="accreditation-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading accreditation data...</p>
        </div>
    </div>
</div>

<!-- Events Section -->
<div id="events" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-calendar"></i> Event Management</h3>
            <button class="btn btn-secondary" onclick="eventsLoaded = false; loadEvents();">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="events-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading events...</p>
        </div>
    </div>
</div>

<!-- Finance Section -->
<div id="finance" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-coins"></i> Finance Reports</h3>
            <button class="btn btn-secondary" onclick="loadFinance()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="finance-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance reports...</p>
        </div>
    </div>
</div>

<!-- Reports Section -->
<div id="reports" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div id="reports-container" style="padding: 20px; background: white; border-radius: 8px;">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading reports...</p>
        </div>
    </div>
</div>

<!-- Settings Section -->
<div id="settings" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-cog"></i> Settings</h3>
        </div>
        <div id="settings-container">
            <!-- Signature PIN Section -->
            <div class="settings-card" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 20px;">
                <div class="settings-card-header" style="margin-bottom: 20px;">
                    <h4 style="margin: 0 0 5px 0; font-size: 18px; font-weight: 600; color: #1e3a8a;">
                        <i class="fas fa-key" style="margin-right: 8px;"></i> Signature PIN
                    </h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Set your 6-digit PIN for approving events and signing documents</p>
                </div>
                
                <div class="settings-card-body">
                    <!-- Current PIN Status -->
                    <div id="pinStatus" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i id="pinStatusIcon" class="fas fa-circle" style="font-size: 12px;"></i>
                            <span id="pinStatusText">Checking PIN status...</span>
                        </div>
                    </div>
                    
                    <!-- PIN Form -->
                    <form id="pinForm" onsubmit="savePinSettings(event)">
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="currentPin" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                                Current PIN <span id="currentPinRequired" style="color: #dc3545; display: none;">*</span>
                            </label>
                            <div style="position: relative;">
                                <input type="password" 
                                       id="currentPin" 
                                       name="current_pin"
                                       class="form-control" 
                                       maxlength="6" 
                                       pattern="[0-9]{6}"
                                       placeholder="Enter current 6-digit PIN"
                                       style="width: 200px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                <button type="button" onclick="togglePinVisibility('currentPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small style="color: #666; margin-top: 5px; display: block;">Leave empty if you haven't set a PIN yet</small>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="newPin" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                                New PIN <span style="color: #dc3545;">*</span>
                            </label>
                            <div style="position: relative;">
                                <input type="password" 
                                       id="newPin" 
                                       name="new_pin"
                                       class="form-control" 
                                       maxlength="6" 
                                       pattern="[0-9]{6}"
                                       placeholder="Enter new 6-digit PIN"
                                       required
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       style="width: 200px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                <button type="button" onclick="togglePinVisibility('newPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small style="color: #666; margin-top: 5px; display: block;">Must be exactly 6 digits (numbers only)</small>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 25px;">
                            <label for="confirmPin" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                                Confirm New PIN <span style="color: #dc3545;">*</span>
                            </label>
                            <div style="position: relative;">
                                <input type="password" 
                                       id="confirmPin" 
                                       name="confirm_pin"
                                       class="form-control" 
                                       maxlength="6" 
                                       pattern="[0-9]{6}"
                                       placeholder="Confirm new 6-digit PIN"
                                       required
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       style="width: 200px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; letter-spacing: 8px; text-align: center;">
                                <button type="button" onclick="togglePinVisibility('confirmPin')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="pinMatchError" style="color: #dc3545; margin-top: 5px; display: none;">
                                <i class="fas fa-exclamation-circle"></i> PINs do not match
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" id="savePinBtn" class="btn btn-primary" style="padding: 12px 30px; border-radius: 8px; font-weight: 500;">
                                <i class="fas fa-save"></i> Save PIN
                            </button>
                            <button type="button" onclick="resetPinForm()" class="btn btn-secondary" style="padding: 12px 20px; border-radius: 8px;">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- PIN Usage Information -->
            <div class="settings-card" style="background: #e7f3ff; border-radius: 12px; padding: 20px; border-left: 4px solid #1e3a8a;">
                <h5 style="margin: 0 0 10px 0; color: #1e3a8a;"><i class="fas fa-info-circle"></i> PIN Usage</h5>
                <ul style="margin: 0; padding-left: 20px; color: #333;">
                    <li style="margin-bottom: 5px;">Your PIN is used to digitally sign and approve event requests</li>
                    <li style="margin-bottom: 5px;">Keep your PIN confidential - do not share it with anyone</li>
                    <li style="margin-bottom: 5px;">You can change your PIN at any time from this settings page</li>
                    <li>If you forget your PIN, you can set a new one (requires current PIN if one is set)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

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
    background: linear-gradient(180deg, #1e3a8a, #1e40af);
    border-radius: 10px;
    transition: all 0.3s ease;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #1e40af, #1d4ed8);
    box-shadow: 0 0 10px rgba(30, 58, 138, 0.5);
}

/* Smooth scroll behavior */
* {
    scroll-behavior: smooth;
}

/* Content placeholder styling */
.content-placeholder {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 40px;
    margin: 20px 0;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    animation: slideInUp 0.5s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.content-placeholder p {
    color: #555;
    font-size: 16px;
    margin: 20px 0;
}

.content-placeholder ul {
    text-align: left;
    max-width: 500px;
    margin: 20px auto;
    color: #666;
}

.content-placeholder ul li {
    margin: 8px 0;
    padding-left: 5px;
}

/* Organization Sidebar Uniform Design */
.org-sidebar {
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
.org-sidebar.collapsed {
    width: 60px;
}

.org-sidebar.collapsed .menu-label {
    display: none;
}

.org-sidebar.collapsed .nav-text {
    display: none;
}

.org-sidebar.collapsed .nav-link {
    padding: 15px 10px;
    justify-content: center;
}

.org-sidebar.collapsed .nav-icon {
    margin-right: 0;
}

.org-sidebar.collapsed .submenu-arrow {
    display: none;
}

.org-sidebar .sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.org-sidebar .menu-toggle {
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

.org-sidebar .menu-toggle:hover {
    opacity: 0.8;
    transform: translateX(5px);
}

.org-sidebar .menu-toggle:active {
    transform: scale(0.95);
}

.org-sidebar .menu-icon {
    font-size: 18px;
    transition: transform 0.3s ease;
}

.org-sidebar .menu-toggle:hover .menu-icon {
    transform: rotate(90deg);
}

.org-sidebar .sidebar-nav {
    padding: 10px 0;
}

.org-sidebar .nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.org-sidebar .nav-item {
    margin: 0;
}

.org-sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-left: 3px solid transparent;
    position: relative;
}

.org-sidebar .nav-link::after {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 0;
    background: rgba(255, 255, 255, 0.1);
    transition: width 0.3s ease;
    z-index: -1;
}

.org-sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    border-left-color: rgba(255, 255, 255, 0.3);
    transform: translateX(5px);
}

.org-sidebar .nav-link:hover::after {
    width: 100%;
}

.org-sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: #60a5fa;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
}

.org-sidebar .nav-link.active::after {
    width: 100%;
    background: rgba(96, 165, 250, 0.1);
}

.org-sidebar .nav-icon {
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

.org-sidebar .nav-link:hover .nav-icon {
    transform: scale(1.2) rotate(5deg);
}

.org-sidebar .nav-link.active .nav-icon {
    transform: scale(1.15);
    color: #60a5fa;
}

.org-sidebar .nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Submenu Styling */
.org-sidebar .has-submenu .submenu-arrow {
    margin-left: auto;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.org-sidebar .has-submenu .submenu-arrow.rotated {
    transform: rotate(180deg);
}

.org-sidebar .nav-link:hover .submenu-arrow {
    transform: translateX(3px);
}

.org-sidebar .nav-link:hover .submenu-arrow.rotated {
    transform: rotate(180deg) translateX(3px);
}

.org-sidebar .submenu {
    list-style: none;
    margin: 0;
    padding: 0;
    background: rgba(0, 0, 0, 0.2);
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    opacity: 0;
}

.org-sidebar .submenu.show {
    max-height: 400px;
    opacity: 1;
}

.org-sidebar .submenu-item {
    margin: 0;
}

.org-sidebar .submenu-link {
    display: flex;
    align-items: center;
    padding: 12px 20px 12px 50px;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    font-size: 13px;
    font-weight: 400;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-left: 3px solid transparent;
    position: relative;
}

.org-sidebar .submenu-link::before {
    content: '→';
    position: absolute;
    left: 30px;
    opacity: 0;
    transition: all 0.3s ease;
}

.org-sidebar .submenu-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    border-left-color: rgba(255, 255, 255, 0.2);
    transform: translateX(5px);
}

.org-sidebar .submenu-link:hover::before {
    opacity: 1;
    left: 35px;
}

.org-sidebar .submenu-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: #60a5fa;
    transform: translateX(5px);
}

.org-sidebar .submenu-link.active::before {
    content: '●';
    opacity: 1;
    color: #60a5fa;
}

/* Statistics Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-content h4 {
    font-size: 2rem;
    font-weight: bold;
    margin: 0;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

body {
    background: url("<?php echo e(asset('images/CTU_BG.jpg')); ?>") no-repeat center center fixed;
    background-size: cover;
    background-color: var(--bg);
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
    background: rgba(0, 43, 92, 0.98);
    backdrop-filter: blur(10px);
    padding: 10px;
    z-index: 1001;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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

#adviser-clock {
    font-weight: 700;
    font-size: 16px;
}

#adviser-date {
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
    transition: background 0.15s, transform 0.12s;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.08);
    transform: scale(1.03);
}

/* Content Sections */
.dashboard-content {
    display: none;
}

.dashboard-content.active {
    display: block;
}

.content-section {
    background: rgba(255, 255, 255, 0.95);
    padding: 20px;
    margin: 20px 20px 20px 270px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.content-section.full-width {
    margin: 20px 20px 20px 270px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f8f9fa;
}

.section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 1.5rem;
    font-weight: 600;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

/* Empty Dashboard Styling */
.empty-dashboard {
    margin: 20px 20px 20px 270px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.empty-state {
    color: #666;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    color: var(--accent);
}

.empty-state h3 {
    color: #002b5c;
    font-size: 2rem;
    margin: 20px 0 10px 0;
}

/* Tables */
.table-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    position: sticky;
    top: 0;
    z-index: 1;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Buttons */
.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.9rem;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-primary:hover {
    background: #0056b3;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
}

.text-center {
    text-align: center;
}

.text-primary {
    color: #007bff !important;
}

.text-success {
    color: #28a745 !important;
}

.text-warning {
    color: #ffc107 !important;
}

.text-info {
    color: #17a2b8 !important;
}

/* Filter Tabs Styling */
.filter-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    padding: 15px 0;
}

.filter-tab {
    padding: 10px 20px;
    border: none;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.filter-tab:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.filter-tab.active {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    color: white;
}

.filter-tab .badge {
    background: rgba(255, 255, 255, 0.3);
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
}

.filter-tab.active .badge {
    background: rgba(255, 255, 255, 0.95);
    color: #1e3a8a;
}

/* Status Badges */
.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
}

.badge-info {
    background: #d1ecf1;
    color: #0c5460;
}

.badge-secondary {
    background: #e2e3e5;
    color: #383d41;
}

/* Responsive Design */
@media (max-width: 768px) {
    .org-sidebar {
        width: 240px;
        transform: translateX(-100%);
    }
    
    .org-sidebar.active {
        transform: translateX(0);
    }
    
    .content-section,
    .content-section.full-width,
    .empty-dashboard {
        margin-left: 20px !important;
        margin-right: 20px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

/* Scrollbar Styling */
.org-sidebar::-webkit-scrollbar {
    width: 4px;
}

.org-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.org-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

.org-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Organization Hub API Base for Adviser
    var ORG_HUB_API_BASE = '/adviser';
</script>
<script src="<?php echo e(asset('js/organization-hub.js')); ?>"></script>
<script>
// Function to show specific sections
function showSection(sectionName) {
    // Ensure sidebar is visible and expanded
    const sidebar = document.querySelector('.org-sidebar');
    if (sidebar) {
        sidebar.style.display = 'block';
        sidebar.style.visibility = 'visible';
        sidebar.style.opacity = '1';
        sidebar.classList.remove('collapsed');
        const menuToggle = document.getElementById('menuToggle');
        if (menuToggle) {
            menuToggle.setAttribute('aria-expanded', 'true');
            const menuLabel = menuToggle.querySelector('.menu-label');
            if (menuLabel) {
                menuLabel.textContent = 'MENU';
            }
        }
        console.log('Adviser sidebar visibility ensured');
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
    
    // Load dynamic content based on section
    if (sectionName === 'leaderboard') {
        loadStandaloneLeaderboard();
    } else if (sectionName === 'calendar') {
        loadCalendar();
    } else if (sectionName === 'announcement') {
        loadAnnouncements();
    } else if (sectionName === 'home') {
        loadHome();
    } else if (sectionName === 'personnel') {
        loadPersonnel();
    } else if (sectionName === 'accreditation') {
        loadAccreditation();
    } else if (sectionName === 'events') {
        loadEvents();
    } else if (sectionName === 'finance') {
        loadFinance();
    } else if (sectionName === 'organizations') {
        loadOrganizations();
    } else if (sectionName === 'requests') {
        loadEventRequests();
    } else if (sectionName === 'reports') {
        loadReports();
    } else if (sectionName === 'settings') {
        loadSettings();
    }
    
    // Update active menu item
    const menuLinks = document.querySelectorAll('.nav-link, .submenu-link');
    menuLinks.forEach(link => {
        link.classList.remove('active');
    });
    
    const activeLink = document.querySelector(`[data-section="${sectionName}"]`);
    if (activeLink) {
        activeLink.classList.add('active');
        
        // If it's a submenu item, ensure the submenu is open
        if (activeLink.classList.contains('submenu-link')) {
            const submenu = activeLink.closest('.submenu');
            const toggle = submenu.previousElementSibling;
            const arrow = toggle.querySelector('.submenu-arrow');
            
            submenu.classList.add('show');
            arrow.classList.add('rotated');
            toggle.setAttribute('aria-expanded', 'true');
        }
    }
    
    // Store active section
    localStorage.setItem('activeAdviserSection', sectionName);
}

// Load Standalone Leaderboard
function loadStandaloneLeaderboard() {
    const container = document.getElementById('standalone-leaderboard-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>';
    
    fetch('<?php echo e(route("analytics.leaderboard-ajax")); ?>')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading leaderboard:', error);
            container.innerHTML = '<p class="text-danger text-center"><i class="fas fa-exclamation-triangle"></i> Error loading leaderboard. Please try again.</p>';
        });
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

// Load Announcements Content
let announcementsLoaded = false;
function loadAnnouncements() {
    if (announcementsLoaded) return;
    
    const container = document.getElementById('announcements-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading announcements...</p>';
    
    fetch('<?php echo e(route("announcements.partial")); ?>')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            announcementsLoaded = true;
        })
        .catch(error => {
            console.error('Error loading announcements:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading announcements. Please try again.</div>';
        });
}

// Load Home Content
let homeLoaded = false;
function loadHome() {
    if (homeLoaded) return;
    
    const container = document.getElementById('home-container');
    if (!container) return;
    
    // Fetch events and organization data for comprehensive analytics
    Promise.all([
        fetch('/student-org/approved-events').then(r => r.json()).catch(() => ({ events: [] })),
        fetch('/student-org/approved-events?status=COMPLETED').then(r => r.json()).catch(() => ({ events: [] }))
    ])
    .then(([eventsData, financeData]) => {
        const events = eventsData.events || [];
        const completedEvents = financeData.events || [];
        
        // Calculate metrics
        const totalEvents = events.length;
        const pendingEvents = events.filter(e => e.ev_status === 'pending').length;
        const ongoingEvents = events.filter(e => e.ev_status === 'ongoing').length;
        const completedEventsCount = events.filter(e => e.ev_status === 'completed').length;
        const cancelledEvents = events.filter(e => e.ev_status === 'cancelled').length;
        
        // SDG-aligned events
        const sdgAlignedEvents = events.filter(e => e.sdg_aligned === 1 || e.sdg_aligned === true).length;
        
        // Finance metrics with late detection
        let totalIncome = 0;
        let totalExpenses = 0;
        let submittedReports = 0;
        let lateReports = 0;
        const now = new Date();
        
        completedEvents.forEach(event => {
            if (event.report_status === 'submitted' || event.report_status === 'approved') {
                submittedReports++;
                totalIncome += parseFloat(event.total_income || 0);
                totalExpenses += parseFloat(event.total_expenses || 0);
            } else if (event.report_status === 'pending' || !event.report_status) {
                // Check if late (2 days after event end date)
                const endDate = new Date(event.end_date);
                const deadline = new Date(endDate);
                deadline.setDate(deadline.getDate() + 2);
                
                if (now > deadline) {
                    lateReports++;
                }
            }
        });
        
        const netBalance = totalIncome - totalExpenses;
        const pendingReports = completedEventsCount - submittedReports - lateReports;
        
        // Performance metrics
        let totalAttendees = 0;
        let totalRatings = 0;
        let ratingSum = 0;
        const eventsWithPerformance = [];
        
        events.forEach(event => {
            const attendees = event.attendee_count || 0;
            const rating = event.avg_rating || 0;
            const ratingCount = event.rating_count || 0;
            
            totalAttendees += attendees;
            if (rating > 0) {
                totalRatings += ratingCount;
                ratingSum += rating * ratingCount;
            }
            
            if (attendees > 0 || rating > 0) {
                eventsWithPerformance.push({
                    name: event.name,
                    attendees: attendees,
                    rating: rating,
                    ratingCount: ratingCount,
                    date: event.start_date,
                    performanceScore: (attendees * 0.5) + (rating * ratingCount * 0.5)
                });
            }
        });
        
        const avgOverallRating = totalRatings > 0 ? (ratingSum / totalRatings).toFixed(1) : 0;
        const avgAttendees = events.length > 0 ? Math.round(totalAttendees / events.length) : 0;
        
        // Sort by performance score
        eventsWithPerformance.sort((a, b) => b.performanceScore - a.performanceScore);
        const topPerformingEvents = eventsWithPerformance.slice(0, 5);
        
        // Sort by attendees
        const topByAttendees = [...eventsWithPerformance].sort((a, b) => b.attendees - a.attendees).slice(0, 5);
        
        // Sort by rating
        const topByRating = [...eventsWithPerformance].filter(e => e.rating > 0).sort((a, b) => b.rating - a.rating).slice(0, 5);
        
        container.innerHTML = `
            <!-- Page Header -->
            <div style="margin-bottom: 30px;">
                <h2 style="margin: 0 0 8px; color: #1e3c72; font-size: 28px; font-weight: 700;">
                    <i class="fas fa-chart-line"></i> Reports & Analytics
                </h2>
                <p style="margin: 0; color: #6b7280; font-size: 15px;">View organization performance and analytics</p>
            </div>
            
            <!-- Key Metrics Row 1 -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-check fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Total Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-clock fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${pendingEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Pending Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-spinner fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${ongoingEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Ongoing Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${completedEventsCount}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Completed Events</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Key Metrics Row 2 - SDG & Performance -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-globe fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${sdgAlignedEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">SDG-Aligned Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalAttendees}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Total Attendees</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-user-friends fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgAttendees}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Avg Attendees/Event</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgOverallRating}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Avg Overall Rating</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Finance Overview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
                    <h5 class="mb-0"><i class="fas fa-coins"></i> Financial Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #f0fdf4; border-radius: 12px;">
                                <h4 style="color: #059669; font-weight: bold; margin: 0;">₱${totalIncome.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Total Income</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #fef2f2; border-radius: 12px;">
                                <h4 style="color: #dc3545; font-weight: bold; margin: 0;">₱${totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Total Expenses</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: ${netBalance >= 0 ? '#f0fdf4' : '#fef2f2'}; border-radius: 12px;">
                                <h4 style="color: ${netBalance >= 0 ? '#059669' : '#dc3545'}; font-weight: bold; margin: 0;">₱${netBalance.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Net Balance</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #eff6ff; border-radius: 12px;">
                                <h4 style="color: #3b82f6; font-weight: bold; margin: 0;">${submittedReports}</h4>
                                <p class="text-muted mb-0">Reports Submitted</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Event Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="adviserEventStatusChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Finance Report Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-check-circle text-success"></i> Submitted Reports</span>
                                    <strong>${submittedReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-success" style="width: ${completedEventsCount > 0 ? (submittedReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(submittedReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-clock text-warning"></i> Pending Reports</span>
                                    <strong>${pendingReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: ${completedEventsCount > 0 ? (pendingReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(pendingReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-exclamation-triangle text-danger"></i> Late Reports</span>
                                    <strong class="text-danger">${lateReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-danger" style="width: ${completedEventsCount > 0 ? (lateReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(lateReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            ${lateReports > 0 ? `
                                <div class="alert alert-danger mb-0">
                                    <i class="fas fa-exclamation-circle"></i> ${lateReports} finance report${lateReports > 1 ? 's are' : ' is'} <strong>LATE!</strong> Reports must be submitted within 2 days of event completion.
                                </div>
                            ` : pendingReports > 0 ? `
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle"></i> ${pendingReports} pending report${pendingReports > 1 ? 's' : ''}. Submit within 2 days of event completion.
                                </div>
                            ` : `
                                <div class="alert alert-success mb-0">
                                    <i class="fas fa-check-circle"></i> All finance reports submitted on time!
                                </div>
                            `}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Performing Events -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                            <h5 class="mb-0"><i class="fas fa-trophy"></i> Top Events by Attendance</h5>
                        </div>
                        <div class="card-body p-0">
                            ${topByAttendees.length > 0 ? `
                                <div class="list-group list-group-flush">
                                    ${topByAttendees.map((event, index) => `
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                        ${index + 1}
                                                    </span>
                                                    <div>
                                                        <strong>${event.name}</strong>
                                                        <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <h5 class="mb-0 text-primary">${event.attendees}</h5>
                                                    <small class="text-muted">attendees</small>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<p class="text-center text-muted p-4">No attendance data available</p>'}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none;">
                            <h5 class="mb-0"><i class="fas fa-star"></i> Top Events by Rating</h5>
                        </div>
                        <div class="card-body p-0">
                            ${topByRating.length > 0 ? `
                                <div class="list-group list-group-flush">
                                    ${topByRating.map((event, index) => `
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                        ${index + 1}
                                                    </span>
                                                    <div>
                                                        <strong>${event.name}</strong>
                                                        <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <h5 class="mb-0 text-warning">${event.rating.toFixed(1)} <i class="fas fa-star"></i></h5>
                                                    <small class="text-muted">${event.ratingCount} rating${event.ratingCount > 1 ? 's' : ''}</small>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<p class="text-center text-muted p-4">No rating data available</p>'}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Events Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Recent Events</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Event Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Attendees</th>
                                    <th>Rating</th>
                                    <th>Finance Report</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${events.slice(0, 10).map(event => {
                                    let reportStatus = 'N/A';
                                    let reportBadge = 'bg-secondary';
                                    
                                    if (event.ev_status === 'completed') {
                                        if (event.report_status === 'submitted' || event.report_status === 'approved') {
                                            reportStatus = 'Submitted';
                                            reportBadge = 'bg-success';
                                        } else {
                                            const endDate = new Date(event.end_date);
                                            const deadline = new Date(endDate);
                                            deadline.setDate(deadline.getDate() + 2);
                                            const now = new Date();
                                            
                                            if (now > deadline) {
                                                reportStatus = 'Late';
                                                reportBadge = 'bg-danger';
                                            } else {
                                                reportStatus = 'Pending';
                                                reportBadge = 'bg-warning';
                                            }
                                        }
                                    }
                                    
                                    return `
                                        <tr>
                                            <td><strong>${event.name}</strong></td>
                                            <td>${new Date(event.start_date).toLocaleDateString()} - ${new Date(event.end_date).toLocaleDateString()}</td>
                                            <td>
                                                <span class="badge" style="background: ${getAdviserStatusColor(event.ev_status)}; color: white;">
                                                    ${(event.ev_status || '').toUpperCase()}
                                                </span>
                                            </td>
                                            <td><strong>${event.attendee_count || 0}</strong></td>
                                            <td>
                                                ${event.avg_rating ? `<span class="text-warning"><strong>${event.avg_rating}</strong> <i class="fas fa-star"></i></span>` : '-'}
                                            </td>
                                            <td>
                                                <span class="badge ${reportBadge}">${reportStatus}</span>
                                            </td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
        
        // Create pie chart for event status
        setTimeout(() => {
            const ctx = document.getElementById('adviserEventStatusChart');
            if (ctx && window.Chart) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Ongoing', 'Completed', 'Cancelled'],
                        datasets: [{
                            data: [pendingEvents, ongoingEvents, completedEventsCount, cancelledEvents],
                            backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#ef4444']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        }, 100);
        
        homeLoaded = true;
    })
    .catch(error => {
        console.error('Error loading analytics:', error);
        container.innerHTML = '<div class="alert alert-danger">Error loading analytics data.</div>';
    });
}

// Get status color for adviser dashboard
function getAdviserStatusColor(status) {
    const statusUpper = (status || '').toUpperCase();
    const colors = {
        'APPROVED': 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
        'ONGOING': 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
        'COMPLETED': 'linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%)',
        'PENDING': 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
        'CANCELLED': 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)'
    };
    return colors[statusUpper] || 'linear-gradient(135deg, #64748b 0%, #475569 100%)';
}

// Load Reports & Analytics - Fetch and display analytics content inline
let reportsLoaded = false;
function loadReports() {
    if (reportsLoaded) return;
    
    const container = document.getElementById('reports-container');
    if (!container) return;
    
    // Show loading state
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading analytics dashboard...</p>';
    
    // Fetch the analytics dashboard and extract content
    fetch('<?php echo e(route("analytics.dashboard")); ?>')
        .then(response => response.text())
        .then(html => {
            // Parse the HTML
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extract the main content
            const mainContent = doc.querySelector('.container-fluid .col-12 > div');
            
            if (mainContent) {
                // Get all children after the header
                const children = Array.from(mainContent.children);
                
                // Find where the actual content starts (after the role message or header)
                let startIndex = 0;
                for (let i = 0; i < children.length; i++) {
                    if (children[i].classList.contains('mb-4') && 
                        (children[i].querySelector('#analyticsFilterForm') || 
                         children[i].classList.contains('row'))) {
                        startIndex = i;
                        break;
                    }
                }
                
                // Build the content HTML
                let contentHtml = '<div style="padding: 0;">';
                
                // Add all content sections
                for (let i = startIndex; i < children.length; i++) {
                    contentHtml += children[i].outerHTML;
                }
                
                contentHtml += '</div>';
                
                container.innerHTML = contentHtml;
                
                // Extract and execute script tags to initialize charts
                const scripts = doc.querySelectorAll('script');
                scripts.forEach(scriptElement => {
                    const scriptContent = scriptElement.innerHTML;
                    if (scriptContent && (scriptContent.includes('Chart') || scriptContent.includes('initializeCharts'))) {
                        try {
                            // Create a new script element and execute it
                            const newScript = document.createElement('script');
                            newScript.textContent = scriptContent;
                            document.body.appendChild(newScript);
                        } catch(e) {
                            console.error('Error executing chart script:', e);
                        }
                    }
                });
                
                // Also extract and add styles if any
                const styles = doc.querySelectorAll('style');
                styles.forEach(styleElement => {
                    if (!document.querySelector(`style[data-analytics-style]`)) {
                        const newStyle = document.createElement('style');
                        newStyle.setAttribute('data-analytics-style', 'true');
                        newStyle.textContent = styleElement.textContent;
                        document.head.appendChild(newStyle);
                    }
                });
                
                reportsLoaded = true;
            } else {
                throw new Error('Could not find main content');
            }
        })
        .catch(error => {
            console.error('Error loading analytics dashboard:', error);
            
            // Fallback: Use iframe
            container.innerHTML = `
                <div style="width: 100%; min-height: 1200px; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
                    <iframe src="<?php echo e(route('analytics.dashboard')); ?>" 
                            style="width: 100%; height: 1200px; border: none;" 
                            title="Analytics Dashboard">
                    </iframe>
                </div>
            `;
            reportsLoaded = true;
        });
}

// Load Personnel Content
let personnelLoaded = false;
function loadPersonnel() {
    const container = document.getElementById('personnel-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading personnel...</p>';
    
    // Fetch organizations the adviser manages and their staff
    fetch('<?php echo e(route("adviser.organizations")); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No organizations assigned to you yet.</div>';
                return;
            }
            
            let html = '<div class="personnel-list">';
            data.forEach(org => {
                html += `
                    <div class="org-personnel-card" style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h5 style="color: #667eea; margin-bottom: 15px;"><i class="fas fa-building"></i> ${org.orgs_displayed_name || org.orgs_name || org.organization_name}</h5>
                        <div id="personnel-org-${org.orgs_id}" style="padding-left: 15px;">
                            <p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading staff...</p>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
            personnelLoaded = true;
            
            // Load staff for each organization
            data.forEach(org => {
                loadOrgStaff(org.orgs_id);
            });
        })
        .catch(error => {
            console.error('Error loading personnel:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading personnel. Please try again.</div>';
        });
}

// Load staff for a specific organization
function loadOrgStaff(orgId) {
    const staffContainer = document.getElementById(`personnel-org-${orgId}`);
    if (!staffContainer) return;
    
    fetch(`<?php echo e(url('/adviser/organizations')); ?>/${orgId}/staff`)
        .then(response => response.json())
        .then(data => {
            if (!data.officers || data.officers.length === 0) {
                staffContainer.innerHTML = '<p class="text-muted">No officers found for this organization.</p>';
                return;
            }
            
            let html = '<div class="staff-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">';
            data.officers.forEach(officer => {
                html += `
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; text-align: center;">
                        <i class="fas fa-user-circle fa-3x" style="color: #667eea; margin-bottom: 10px;"></i>
                        <p style="margin: 0; font-weight: 600;">${officer.name || 'N/A'}</p>
                        <small class="text-muted">${officer.position || 'Member'}</small>
                    </div>
                `;
            });
            html += '</div>';
            staffContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading staff:', error);
            staffContainer.innerHTML = '<p class="text-danger">Error loading staff.</p>';
        });
}

// Load Accreditation Content
let accreditationLoaded = false;
function loadAccreditation() {
    const container = document.getElementById('accreditation-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading accreditation data...</p>';
    
    fetch('<?php echo e(route("adviser.organizations")); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No organizations assigned to you yet.</div>';
                return;
            }
            
            let html = `
                <div class="accreditation-list">
                    <table class="data-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 12px; text-align: left;">Organization</th>
                                <th style="padding: 12px; text-align: center;">Status</th>
                                <th style="padding: 12px; text-align: center;">SAS Approval</th>
                                <th style="padding: 12px; text-align: center;">Dean Approval</th>
                                <th style="padding: 12px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.forEach(org => {
                const statusBadge = org.status === 'accredited' ? 
                    '<span class="badge badge-success">Accredited</span>' : 
                    '<span class="badge badge-warning">Pending</span>';
                const sasStatus = org.sas_approval_status === 'approved' ? 
                    '<i class="fas fa-check-circle text-success"></i>' : 
                    '<i class="fas fa-clock text-warning"></i>';
                const deanStatus = org.dean_approval_status === 'approved' ? 
                    '<i class="fas fa-check-circle text-success"></i>' : 
                    '<i class="fas fa-clock text-warning"></i>';
                    
                html += `
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;">${org.orgs_name || org.organization_name}</td>
                        <td style="padding: 12px; text-align: center;">${statusBadge}</td>
                        <td style="padding: 12px; text-align: center;">${sasStatus}</td>
                        <td style="padding: 12px; text-align: center;">${deanStatus}</td>
                        <td style="padding: 12px; text-align: center;">
                            <button class="btn btn-sm btn-primary" onclick="viewOrgAccreditation('${org.orgs_id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
            accreditationLoaded = true;
        })
        .catch(error => {
            console.error('Error loading accreditation:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading accreditation data. Please try again.</div>';
        });
}

// View organization accreditation details
function viewOrgAccreditation(orgId) {
    window.location.href = `<?php echo e(url('/organization/accreditation')); ?>/${orgId}`;
}

// Load Events Content
let eventsLoaded = false;
function loadEvents() {
    if (eventsLoaded) return;
    
    const container = document.getElementById('events-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading events...</p>';
    
    fetch('<?php echo e(url("/events-hub")); ?>?ajax=1')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            eventsLoaded = true;
            
            // Execute any scripts in the loaded content
            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                if (script.src) {
                    newScript.src = script.src;
                } else {
                    newScript.textContent = script.textContent;
                }
                document.body.appendChild(newScript);
            });
        })
        .catch(error => {
            console.error('Error loading events:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading events. Please try refreshing the page.</div>';
        });
}

// Load Finance Content
let financeLoaded = false;
function loadFinance() {
    const container = document.getElementById('finance-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance reports...</p>';
    
    fetch('<?php echo e(route("finance.reports.partial")); ?>')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            financeLoaded = true;
            
            // Execute any scripts in the loaded content
            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                if (script.src) {
                    newScript.src = script.src;
                } else {
                    newScript.textContent = script.textContent;
                }
                document.body.appendChild(newScript);
            });
        })
        .catch(error => {
            console.error('Error loading finance reports:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading finance reports. <a href="<?php echo e(route("finance.reports.index")); ?>" class="alert-link">Click here</a> to open Finance Reports directly.</div>';
        });
}

// Note: The header clock/date is handled by the layout's updateDateTime() function
// which targets #currentDateTime. Do not override it here.

// Function to load organizations data from API
function loadOrganizations() {
    const tableBody = document.querySelector('#organizationsTable tbody');
    
    // Show loading state
    tableBody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading organizations...</td></tr>';
    
    // Fetch from API
    fetch('/adviser/organizations', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.organizations) {
            const organizations = data.organizations;
            
            // Update statistics
            document.getElementById('totalOrgsCount').textContent = organizations.length;
            document.getElementById('activeOrgsCount').textContent = organizations.filter(org => org.orgs_status == 1 || org.orgs_status === 'active').length;
            document.getElementById('totalMembersCount').textContent = organizations.reduce((sum, org) => sum + (org.members || 0), 0) || '-';
            document.getElementById('pendingReportsCount').textContent = '0';
            
            if (organizations.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" class="text-center">No organizations found under your advisement.</td></tr>';
                return;
            }
            
            // Populate table
            tableBody.innerHTML = organizations.map(org => `
                <tr>
                    <td>${org.organization_name || 'N/A'}</td>
                    <td>${org.orgs_type || 'Academic'}</td>
                    <td>${org.president || '-'}</td>
                    <td><span class="badge badge-${(org.orgs_status == 1 || org.orgs_status === 'active') ? 'success' : 'secondary'}">${(org.orgs_status == 1 || org.orgs_status === 'active') ? 'Active' : 'Inactive'}</span></td>
                    <td>${org.members || '-'}</td>
                    <td>${org.last_activity ? new Date(org.last_activity).toLocaleDateString() : '-'}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="viewOrganization('${org.orgs_id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="editOrganization('${org.orgs_id}')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </td>
                </tr>
            `).join('');
        } else {
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load organizations: ' + (data.message || 'Unknown error') + '</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error loading organizations:', error);
        tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error loading organizations. Please try again.</td></tr>';
    });
}

// Settings Functions
let settingsLoaded = false;
let hasPinSet = false;

function loadSettings() {
    if (settingsLoaded) return;
    
    // Check PIN status
    fetch('/adviser/settings/pin-status', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        const statusDiv = document.getElementById('pinStatus');
        const statusIcon = document.getElementById('pinStatusIcon');
        const statusText = document.getElementById('pinStatusText');
        const currentPinRequired = document.getElementById('currentPinRequired');
        const currentPinInput = document.getElementById('currentPin');
        
        if (data.has_pin) {
            hasPinSet = true;
            statusDiv.style.background = '#d4edda';
            statusIcon.style.color = '#28a745';
            statusText.textContent = 'PIN is set. You can update it below.';
            statusText.style.color = '#155724';
            currentPinRequired.style.display = 'inline';
            currentPinInput.required = true;
        } else {
            hasPinSet = false;
            statusDiv.style.background = '#fff3cd';
            statusIcon.style.color = '#856404';
            statusText.textContent = 'No PIN set. Please set your 6-digit PIN to enable event approvals.';
            statusText.style.color = '#856404';
            currentPinRequired.style.display = 'none';
            currentPinInput.required = false;
        }
        
        settingsLoaded = true;
    })
    .catch(error => {
        console.error('Error checking PIN status:', error);
        const statusDiv = document.getElementById('pinStatus');
        statusDiv.style.background = '#f8d7da';
        document.getElementById('pinStatusIcon').style.color = '#dc3545';
        document.getElementById('pinStatusText').textContent = 'Error checking PIN status';
    });
}

function togglePinVisibility(inputId) {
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

function savePinSettings(event) {
    event.preventDefault();
    
    const currentPin = document.getElementById('currentPin').value;
    const newPin = document.getElementById('newPin').value;
    const confirmPin = document.getElementById('confirmPin').value;
    const pinMatchError = document.getElementById('pinMatchError');
    const savePinBtn = document.getElementById('savePinBtn');
    
    // Validate new PIN
    if (!/^\d{6}$/.test(newPin)) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid PIN',
            text: 'PIN must be exactly 6 digits (numbers only)',
            confirmButtonColor: '#1e3a8a'
        });
        return;
    }
    
    // Check if PINs match
    if (newPin !== confirmPin) {
        pinMatchError.style.display = 'block';
        document.getElementById('confirmPin').focus();
        return;
    }
    pinMatchError.style.display = 'none';
    
    // Check if current PIN is required
    if (hasPinSet && !currentPin) {
        Swal.fire({
            icon: 'error',
            title: 'Current PIN Required',
            text: 'Please enter your current PIN to set a new one',
            confirmButtonColor: '#1e3a8a'
        });
        document.getElementById('currentPin').focus();
        return;
    }
    
    // Disable button and show loading
    savePinBtn.disabled = true;
    savePinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Send request to save PIN
    fetch('/adviser/settings/save-pin', {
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
                confirmButtonColor: '#1e3a8a'
            });
            
            // Reset form and reload settings
            resetPinForm();
            settingsLoaded = false;
            loadSettings();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Failed to save PIN. Please try again.',
                confirmButtonColor: '#1e3a8a'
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
            confirmButtonColor: '#1e3a8a'
        });
    });
}

function resetPinForm() {
    document.getElementById('currentPin').value = '';
    document.getElementById('newPin').value = '';
    document.getElementById('confirmPin').value = '';
    document.getElementById('pinMatchError').style.display = 'none';
    
    // Reset visibility
    ['currentPin', 'newPin', 'confirmPin'].forEach(id => {
        const input = document.getElementById(id);
        input.type = 'password';
        const icon = input.nextElementSibling.querySelector('i');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    });
}

// Function to view organization details
async function viewOrganization(orgId) {
    try {
        // Show loading state
        const modal = document.getElementById('organizationDetailsModal');
        const modalContent = document.getElementById('organizationDetailsContent');
        
        if (!modal || !modalContent) {
            console.error('Organization details modal not found');
            return;
        }
        
        modalContent.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                <p class="mt-3">Loading organization details...</p>
            </div>
        `;
        modal.style.display = 'flex';
        
        // Fetch organization details
        const response = await fetch(`/adviser/organizations/${orgId}/details`);
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message || 'Failed to load organization details');
        }
        
        const org = data.organization;
        const officers = data.officers;
        const staff = data.staff;
        const stats = data.statistics;
        
        // Build modal content
        modalContent.innerHTML = `
            <div class="org-details-header">
                <div class="org-logo-section">
                    ${org.orgs_logo ? `<img src="/storage/${org.orgs_logo}" alt="${org.orgs_name}" class="org-logo">` : 
                    `<div class="org-logo-placeholder"><i class="fas fa-users fa-3x"></i></div>`}
                </div>
                <div class="org-info-section">
                    <h2 class="org-name">${org.orgs_name}</h2>
                    ${org.orgs_abbreviation ? `<span class="org-abbreviation">(${org.orgs_abbreviation})</span>` : ''}
                    <div class="org-badges">
                        <span class="badge badge-type">${org.orgs_type || 'N/A'}</span>
                        <span class="badge badge-college">${org.orgs_college || 'N/A'}</span>
                        <span class="badge badge-status ${org.orgs_status == 1 ? 'active' : 'inactive'}">${org.orgs_status == 1 ? 'Active' : 'Inactive'}</span>
                    </div>
                    ${org.orgs_email ? `<p class="org-email"><i class="fas fa-envelope"></i> ${org.orgs_email}</p>` : ''}
                </div>
            </div>
            
            ${org.orgs_description ? `
            <div class="org-section">
                <h4><i class="fas fa-info-circle"></i> About</h4>
                <p class="org-description">${org.orgs_description}</p>
            </div>
            ` : ''}
            
            <div class="org-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-value">${stats.total_events || 0}</div>
                    <div class="stat-label">Total Events</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon approved"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value">${stats.approved_events || 0}</div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
                    <div class="stat-value">${stats.pending_events || 0}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon completed"><i class="fas fa-flag-checkered"></i></div>
                    <div class="stat-value">${stats.completed_events || 0}</div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            
            <div class="org-details-grid">
                <div class="org-section">
                    <h4><i class="fas fa-user-tie"></i> Officers</h4>
                    <div class="officers-list">
                        ${officers.president?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">President</span>
                            <span class="officer-name">${officers.president.name}</span>
                            ${officers.president.email ? `<span class="officer-contact"><i class="fas fa-envelope"></i> ${officers.president.email}</span>` : ''}
                            ${officers.president.degree_program ? `<span class="officer-info">${officers.president.degree_program} - ${officers.president.year_level || ''}</span>` : ''}
                        </div>` : ''}
                        ${officers.vice_president?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Vice President</span>
                            <span class="officer-name">${officers.vice_president.name}</span>
                        </div>` : ''}
                        ${officers.secretary?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Secretary</span>
                            <span class="officer-name">${officers.secretary.name}</span>
                        </div>` : ''}
                        ${officers.treasurer?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Treasurer</span>
                            <span class="officer-name">${officers.treasurer.name}</span>
                        </div>` : ''}
                        ${officers.auditor?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Auditor</span>
                            <span class="officer-name">${officers.auditor.name}</span>
                        </div>` : ''}
                        ${officers.pio?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">P.I.O.</span>
                            <span class="officer-name">${officers.pio.name}</span>
                        </div>` : ''}
                        ${!officers.president?.name && !officers.vice_president?.name ? '<p class="no-data">No officer information available</p>' : ''}
                    </div>
                </div>
                
                <div class="org-section">
                    <h4><i class="fas fa-chalkboard-teacher"></i> Staff</h4>
                    <div class="staff-list">
                        ${staff.adviser ? `
                        <div class="staff-item">
                            <span class="staff-role">Adviser</span>
                            <span class="staff-name">${staff.adviser.name || staff.adviser.adv_first_name || 'N/A'} ${staff.adviser.adv_last_name || ''}</span>
                            ${staff.adviser.email || staff.adviser.adv_email ? `<span class="staff-contact"><i class="fas fa-envelope"></i> ${staff.adviser.email || staff.adviser.adv_email}</span>` : ''}
                            ${staff.adviser.department || staff.adviser.adv_department ? `<span class="staff-info">${staff.adviser.department || staff.adviser.adv_department}</span>` : ''}
                        </div>` : '<p class="no-data">No adviser assigned</p>'}
                        ${staff.dean ? `
                        <div class="staff-item">
                            <span class="staff-role">College Dean</span>
                            <span class="staff-name">${staff.dean.complete_name || staff.dean.username || 'N/A'}</span>
                            ${staff.dean.user_email ? `<span class="staff-contact"><i class="fas fa-envelope"></i> ${staff.dean.user_email}</span>` : ''}
                            ${staff.dean.department ? `<span class="staff-info">${staff.dean.department}</span>` : ''}
                        </div>` : ''}
                    </div>
                </div>
            </div>
        `;
        
    } catch (error) {
        console.error('Error loading organization details:', error);
        const modalContent = document.getElementById('organizationDetailsContent');
        if (modalContent) {
            modalContent.innerHTML = `
                <div class="text-center py-5 text-danger">
                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                    <p class="mt-3">Failed to load organization details</p>
                    <p class="small">${error.message}</p>
                </div>
            `;
        }
    }
}

function closeOrganizationDetailsModal() {
    const modal = document.getElementById('organizationDetailsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Function to edit organization details
function editOrganization(orgId) {
    // Use JavaScript redirect instead of Laravel route helper to avoid route errors
    window.location.href = `/organizations/${orgId}/edit`;
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    // Initialize section display - default to 'home'
    const initialSection = localStorage.getItem('activeAdviserSection') || 'home';
    showSection(initialSection);
    
    // Load organizations data when organizations section is accessed
    document.addEventListener('adviserMenuChanged', function(e) {
        if (e.detail.section === 'organizations') {
            setTimeout(loadOrganizations, 100);
        }
    });
    
    // Handle refresh button
    const refreshBtn = document.getElementById('refreshOrgsBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', loadOrganizations);
    }
    
    console.log('🎓 Adviser Dashboard Loaded Successfully!');
});

function logout() {
    confirmLogout();
}

// Document Approval Functions
async function loadAdviserPendingDocuments() {
    try {
        const response = await fetch('/signatures/pending');
        const data = await response.json();

        const tbody = document.querySelector('#adviserPendingDocumentsTable tbody');
        const badge = document.getElementById('adviserPendingDocsCount');
        
        if (data.success && data.documents.length > 0) {
            tbody.innerHTML = data.documents.map(doc => `
                <tr>
                    <td>${doc.document_type}</td>
                    <td>${doc.event_name}</td>
                    <td>${doc.organization_name}</td>
                    <td>${doc.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="viewDocument('${doc.document_id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-sm btn-success" onclick="signDocument('${doc.routing_id}')">
                            <i class="fas fa-signature"></i> Sign
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="rejectDocument('${doc.routing_id}')">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </td>
                </tr>
            `).join('');
            
            badge.textContent = data.documents.length;
            badge.style.display = 'inline';
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No pending documents</td></tr>';
            badge.style.display = 'none';
        }
    } catch (error) {
        console.error('Error loading pending documents:', error);
    }
}

async function viewDocument(documentId) {
    window.open(`/signatures/download/${documentId}`, '_blank');
}

// Open signature modal to draw or upload a transparent PNG and sign
let currentRoutingToSign = null;
function signDocument(routingId) {
    currentRoutingToSign = routingId;
    const modal = document.getElementById('signatureUploadModal');
    if (modal) modal.style.display = 'flex';
    // initialize canvas
    setTimeout(initSignatureModalPad, 100);
}

// Signature modal HTML (inserted into the page)
const signatureModalHtml = `
<div id="signatureUploadModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:20000; align-items:center; justify-content:center;">
    <div style="background:#fff; width:600px; max-width:95%; border-radius:8px; overflow:hidden;">
        <div style="padding:16px; background:linear-gradient(90deg,#0d6efd,#6610f2); color:white; display:flex; justify-content:space-between; align-items:center;">
            <strong>Provide Signature</strong>
            <button style="background:transparent; border:none; color:white; font-size:20px;" onclick="closeSignatureModal()">&times;</button>
        </div>
        <div style="padding:16px;">
            <div style="margin-bottom:8px;">
                <ul class="nav nav-tabs mb-3" id="sigTabs">
                    <li class="nav-item"><a class="nav-link active" href="#" onclick="switchSigTab('draw', event)">Draw</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="switchSigTab('upload', event)">Upload</a></li>
                </ul>
            </div>
            <div id="sigDraw" style="display:block;">
                <canvas id="sigCanvas" width="520" height="120" style="border:1px solid #e5e7eb; background:#fff; display:block; margin:auto;"></canvas>
                <div class="mt-2 text-center">
                    <button class="btn btn-sm btn-outline-secondary" onclick="clearSigCanvas()">Clear</button>
                </div>
            </div>
            <div id="sigUpload" style="display:none; text-align:center;">
                <input type="file" id="sigFileInput" accept="image/png,image/jpeg" class="d-none" onchange="handleSigFile(this)">
                <div id="sigUploadPlaceholder">
                    <i class="fas fa-cloud-upload-alt fa-2x text-muted"></i>
                    <p class="text-muted">Upload a transparent PNG (recommended) or JPG</p>
                    <button class="btn btn-outline-primary" onclick="document.getElementById('sigFileInput').click()">Choose File</button>
                </div>
                <div id="sigUploadPreview" style="display:none;">
                    <img id="sigPreviewImg" src="" style="max-width:260px; max-height:120px; object-fit:contain;" />
                    <div class="mt-2"><button class="btn btn-sm btn-outline-danger" onclick="clearSigUpload()">Remove</button></div>
                </div>
                <div id="sigUploadInfo" class="small text-muted mt-2" style="display:none;"></div>
            </div>
            <div class="mt-3 text-end">
                <button class="btn btn-secondary" onclick="closeSignatureModal()">Cancel</button>
                <button class="btn btn-success" onclick="submitSignatureForRouting()">Sign & Submit</button>
            </div>
        </div>
    </div>
</div>`;

// Append modal HTML to document body (only once)
if (!document.getElementById('signatureUploadModal')) {
    const div = document.createElement('div');
    div.innerHTML = signatureModalHtml;
    document.body.appendChild(div.firstElementChild);
}

// Modal helpers
function closeSignatureModal() {
    const modal = document.getElementById('signatureUploadModal');
    if (modal) modal.style.display = 'none';
    closeSigUpload();
    clearSigCanvas();
    currentRoutingToSign = null;
}

function switchSigTab(tab, e) {
    e.preventDefault();
    document.querySelectorAll('#sigTabs .nav-link').forEach(a => a.classList.remove('active'));
    if (tab === 'draw') {
        document.querySelector('#sigTabs .nav-link').classList.add('active');
        document.getElementById('sigDraw').style.display = 'block';
        document.getElementById('sigUpload').style.display = 'none';
    } else {
        document.querySelectorAll('#sigTabs .nav-link')[1].classList.add('active');
        document.getElementById('sigDraw').style.display = 'none';
        document.getElementById('sigUpload').style.display = 'block';
    }
}

let sigCanvas, sigCtx, sigDrawing = false;
function initSignatureModalPad() {
    sigCanvas = document.getElementById('sigCanvas');
    if (!sigCanvas) return;
    sigCtx = sigCanvas.getContext('2d');
    sigCtx.fillStyle = '#fff';
    sigCtx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
    sigCtx.strokeStyle = '#000';
    sigCtx.lineWidth = 2;

    sigCanvas.onpointerdown = function(e) { sigDrawing = true; sigCtx.beginPath(); sigCtx.moveTo(e.offsetX, e.offsetY); };
    sigCanvas.onpointermove = function(e) { if (!sigDrawing) return; sigCtx.lineTo(e.offsetX, e.offsetY); sigCtx.stroke(); };
    sigCanvas.onpointerup = function() { sigDrawing = false; };
    sigCanvas.onpointerleave = function() { sigDrawing = false; };
}

function clearSigCanvas() {
    if (!sigCtx || !sigCanvas) return;
    sigCtx.fillStyle = '#fff';
    sigCtx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
}

function clearSigUpload() {
    const input = document.getElementById('sigFileInput');
    const img = document.getElementById('sigPreviewImg');
    const info = document.getElementById('sigUploadInfo');
    if (input) input.value = '';
    if (img) img.src = '';
    if (info) { info.style.display = 'none'; info.textContent = ''; }
    document.getElementById('sigUploadPreview').style.display = 'none';
    document.getElementById('sigUploadPlaceholder').style.display = 'block';
}

function handleSigFile(input) {
    if (!input || !input.files || !input.files[0]) {
        console.warn('No file selected for signature upload');
        return;
    }

    const file = input.files[0];
    console.log('Selected signature file:', file.name, file.type, file.size);

    // Basic validation (size and type)
    const allowed = ['image/png', 'image/jpeg'];
    const maxBytes = 2 * 1024 * 1024; // 2MB
    if (!allowed.includes(file.type)) {
        Swal.fire('Invalid file type', 'Please upload a PNG or JPG image for your signature', 'error');
        clearSigUpload();
        return;
    }
    if (file.size > maxBytes) {
        Swal.fire('File too large', 'Signature image must be 2MB or smaller', 'error');
        clearSigUpload();
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        try {
            const img = document.getElementById('sigPreviewImg');
            img.src = e.target.result;
            img.style.objectFit = 'contain';
            img.style.maxWidth = '260px';
            img.style.maxHeight = '120px';

            document.getElementById('sigUploadPreview').style.display = 'block';
            document.getElementById('sigUploadPlaceholder').style.display = 'none';

            const info = document.getElementById('sigUploadInfo');
            if (info) {
                info.style.display = 'block';
                info.textContent = `${file.name} — ${(file.size/1024).toFixed(0)} KB`;
            }

        } catch (err) {
            console.error('Error displaying uploaded signature:', err);
            Swal.fire('Error', 'Could not display uploaded image. Please try another file.', 'error');
            clearSigUpload();
        }
    };
    reader.onerror = function(err) {
        console.error('FileReader error', err);
        Swal.fire('Error', 'Failed to read the file. Please try again.', 'error');
        clearSigUpload();
    };
    reader.readAsDataURL(file);
}

async function submitSignatureForRouting() {
    if (!currentRoutingToSign) {
        Swal.fire('Error', 'No routing selected', 'error');
        return;
    }

    // Decide which signature source to send
    const drawTabVisible = document.getElementById('sigDraw').style.display === 'block';
    const formData = new FormData();
    formData.append('routing_id', currentRoutingToSign);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    if (drawTabVisible) {
        // Ensure canvas has content
        const blank = document.createElement('canvas');
        blank.width = sigCanvas.width; blank.height = sigCanvas.height;
        if (sigCanvas.toDataURL() === blank.toDataURL()) {
            Swal.fire('Error', 'Please draw your signature or upload a PNG', 'warning');
            return;
        }
        formData.append('signature_image', sigCanvas.toDataURL('image/png'));
    } else {
        const input = document.getElementById('sigFileInput');
        if (!input || !input.files || !input.files[0]) {
            Swal.fire('Error', 'Please upload your signature image', 'warning');
            return;
        }
        formData.append('signature_file', input.files[0]);
    }

    // Optional: include position (x/y) if you want to allow manual positioning
    try {
        const resp = await fetch('/signatures/sign', {
            method: 'POST',
            body: formData
        });
        const data = await resp.json();
        if (data.success) {
            Swal.fire('Signed!', data.message || 'Document signed', 'success');
            closeSignatureModal();
            loadAdviserPendingDocuments();
        } else {
            Swal.fire('Error', data.message || 'Failed to sign', 'error');
        }
    } catch (err) {
        console.error(err);
        Swal.fire('Error', 'Failed to sign document', 'error');
    }
}

async function rejectDocument(routingId) {
    const { value: reason } = await Swal.fire({
        title: 'Reject Document',
        input: 'textarea',
        inputLabel: 'Rejection Reason',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc3545',
        inputValidator: (value) => {
            if (!value) {
                return 'You must provide a reason for rejection';
            }
        }
    });

    if (reason) {
        try {
            const response = await fetch('/signatures/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    routing_id: routingId,
                    rejection_reason: reason
                })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire('Rejected!', data.message, 'success');
                loadAdviserPendingDocuments();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error rejecting document:', error);
            Swal.fire('Error', 'Failed to reject document', 'error');
        }
    }
}

// Load event requests when requests section is shown
let eventRequestsRefreshInterval = null;

document.addEventListener('DOMContentLoaded', function() {
    const originalShowSection = window.showSection;
    window.showSection = function(sectionName) {
        originalShowSection(sectionName);
        if (sectionName === 'requests') {
            // Clear any existing refresh interval
            if (eventRequestsRefreshInterval) {
                clearInterval(eventRequestsRefreshInterval);
            }
            
            // Load immediately
            loadEventRequests(true);
            
            // Auto-refresh every 30 seconds (without showing loader to avoid disruption)
            eventRequestsRefreshInterval = setInterval(() => {
                loadEventRequests(false);
                console.log('Auto-refreshed event requests at ' + new Date().toLocaleTimeString());
            }, 30000);
        } else {
            // Stop auto-refresh when leaving the requests section
            if (eventRequestsRefreshInterval) {
                clearInterval(eventRequestsRefreshInterval);
                eventRequestsRefreshInterval = null;
            }
        }
    };
    
    // If the page loads directly to the requests section, load events
    const currentSection = localStorage.getItem('activeAdviserSection');
    if (currentSection === 'requests') {
        setTimeout(() => {
            loadEventRequests();
        }, 1000);
    }
});

// Event Requests Functions
var adviserCurrentFilter = 'pending';
var adviserAllEvents = [];

async function loadEventRequests(showLoader = true) {
    try {
        // Show loading indicator
        if (showLoader) {
            const tableBody = document.querySelector('#eventRequestsTable tbody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading events...</td></tr>';
            }
        }

        console.log('Fetching event requests from /adviser/event-requests');
        const response = await fetch('/adviser/event-requests');
        const data = await response.json();
        console.log('Response received:', data);

        if (data.success) {
            adviserAllEvents = data.events;
            console.log('Events loaded:', adviserAllEvents.length, 'events');
            updateEventCounts();
            filterEventRequests(adviserCurrentFilter);
            updatePendingBadge();
        } else {
            console.error('API returned error:', data.message);
            const tbody = document.querySelector('#eventRequestsTable tbody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-warning">' + (data.message || 'No events found') + '</td></tr>';
        }
    } catch (error) {
        console.error('Error loading event requests:', error);
        const tbody = document.querySelector('#eventRequestsTable tbody');
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> Error loading events</td></tr>';
    }
}

function updateEventCounts() {
    const pending = adviserAllEvents.filter(e => e.status === 'pending').length;
    const approved = adviserAllEvents.filter(e => e.status === 'approved').length;
    const rejected = adviserAllEvents.filter(e => e.status === 'rejected').length;
    
    document.getElementById('pendingCount').textContent = pending;
    document.getElementById('approvedCount').textContent = approved;
    document.getElementById('rejectedCount').textContent = rejected;
    document.getElementById('allCount').textContent = adviserAllEvents.length;
}

function updatePendingBadge() {
    const pendingCount = adviserAllEvents.filter(e => e.status === 'pending').length;
    const badge = document.getElementById('pendingRequestsCount');
    
    if (pendingCount > 0) {
        badge.textContent = pendingCount;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

// ============== REQUEST TYPE SWITCHING ==============
var currentRequestType = 'events';

function switchRequestType(type) {
    currentRequestType = type;
    
    const eventRequestsTab = document.getElementById('eventRequestsTab');
    const concernRequestsTab = document.getElementById('concernRequestsTab');
    const eventRequestsSection = document.getElementById('eventRequestsSection');
    const concernRequestsSection = document.getElementById('concernRequestsSection');
    
    if (type === 'events') {
        // Update tabs
        eventRequestsTab.style.color = '#1e40af';
        eventRequestsTab.style.borderBottom = '3px solid #1e40af';
        concernRequestsTab.style.color = '#64748b';
        concernRequestsTab.style.borderBottom = '3px solid transparent';
        
        // Show/hide sections
        eventRequestsSection.style.display = 'block';
        concernRequestsSection.style.display = 'none';
        
        // Load data
        loadEventRequests();
    } else {
        // Update tabs
        concernRequestsTab.style.color = '#7c3aed';
        concernRequestsTab.style.borderBottom = '3px solid #7c3aed';
        eventRequestsTab.style.color = '#64748b';
        eventRequestsTab.style.borderBottom = '3px solid transparent';
        
        // Show/hide sections
        eventRequestsSection.style.display = 'none';
        concernRequestsSection.style.display = 'block';
        
        // Load data
        loadConcernRequests();
    }
}

// ============== CONCERN REQUESTS FUNCTIONS ==============
var concernCurrentFilter = 'pending';
var allConcernRequests = [];

async function loadConcernRequests(showLoader = true) {
    try {
        if (showLoader) {
            const tableBody = document.querySelector('#concernRequestsTable tbody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading concern requests...</td></tr>';
            }
        }

        const response = await fetch('/adviser/concern-requests');
        const data = await response.json();

        if (data.success) {
            allConcernRequests = data.concerns;
            updateConcernCounts();
            filterConcernRequests(concernCurrentFilter);
            updateConcernPendingBadge();
        } else {
            const tbody = document.querySelector('#concernRequestsTable tbody');
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-warning">' + (data.message || 'No concern requests found') + '</td></tr>';
        }
    } catch (error) {
        console.error('Error loading concern requests:', error);
        const tbody = document.querySelector('#concernRequestsTable tbody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> Error loading concern requests</td></tr>';
    }
}

function updateConcernCounts() {
    const pending = allConcernRequests.filter(c => c.adviser_status === 'pending').length;
    const approved = allConcernRequests.filter(c => c.adviser_status === 'approved').length;
    const rejected = allConcernRequests.filter(c => c.adviser_status === 'rejected').length;
    
    document.getElementById('concernPendingCount').textContent = pending;
    document.getElementById('concernApprovedCount').textContent = approved;
    document.getElementById('concernRejectedCount').textContent = rejected;
    document.getElementById('concernAllCount').textContent = allConcernRequests.length;
}

function updateConcernPendingBadge() {
    const pendingCount = allConcernRequests.filter(c => c.adviser_status === 'pending').length;
    const badge = document.getElementById('concernPendingBadge');
    
    if (badge) {
        if (pendingCount > 0) {
            badge.textContent = pendingCount;
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }
    }
}

function filterConcernRequests(filter) {
    concernCurrentFilter = filter;
    
    // Update active tab (only for concern filter tabs)
    document.querySelectorAll('#concernRequestsSection .filter-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    const activeTab = document.querySelector(`#concernRequestsSection [data-filter="${filter}"]`);
    if (activeTab) activeTab.classList.add('active');
    
    // Filter concerns based on adviser_status
    const filteredConcerns = filter === 'all' 
        ? allConcernRequests 
        : allConcernRequests.filter(c => c.adviser_status === filter);
    
    const tbody = document.querySelector('#concernRequestsTable tbody');
    
    if (filteredConcerns.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No concern requests found</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredConcerns.map(concern => {
        const statusBadge = getConcernStatusBadge(concern.adviser_status);
        const concernType = concern.concern_type === 'officer_change' ? 
            '<span style="color: #3b82f6;"><i class="fas fa-user-edit"></i> Officer Change</span>' : 
            '<span style="color: #a855f7;"><i class="fas fa-chalkboard-teacher"></i> Adviser Change</span>';
        
        let details = '';
        if (concern.concern_type === 'officer_change') {
            details = `<strong>${concern.officer_position || 'N/A'}</strong><br><small>New: ${concern.officer_name || 'N/A'}</small>`;
        } else {
            details = `<strong>Current:</strong> ${concern.current_adviser_name || 'N/A'}<br><small>New: ${concern.new_adviser_name || 'N/A'}</small>`;
        }
        
        let actions = '';
        if (concern.adviser_status === 'pending') {
            actions = `
                <button class="btn btn-sm" style="background: #10b981; color: white; padding: 6px 12px; border-radius: 6px; margin-right: 4px;" onclick="approveConcern('${concern.request_id}')">
                    <i class="fas fa-check"></i> Approve
                </button>
                <button class="btn btn-sm" style="background: #ef4444; color: white; padding: 6px 12px; border-radius: 6px;" onclick="rejectConcern('${concern.request_id}')">
                    <i class="fas fa-times"></i> Reject
                </button>
            `;
        } else {
            actions = `<button class="btn btn-sm" style="background: #6366f1; color: white; padding: 6px 12px; border-radius: 6px;" onclick="viewConcernDetails('${concern.request_id}')">
                <i class="fas fa-eye"></i> View
            </button>`;
        }
        
        return `
            <tr>
                <td><strong>${concern.request_id}</strong></td>
                <td>${concern.organization_name || 'N/A'}</td>
                <td>${concernType}</td>
                <td>${details}</td>
                <td>${statusBadge}</td>
                <td>${actions}</td>
            </tr>
        `;
    }).join('');
}

function getConcernStatusBadge(status) {
    switch(status) {
        case 'pending':
            return '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>';
        case 'approved':
            return '<span class="badge badge-success"><i class="fas fa-check"></i> Approved</span>';
        case 'rejected':
            return '<span class="badge badge-danger"><i class="fas fa-times"></i> Rejected</span>';
        default:
            return '<span class="badge badge-secondary">' + status + '</span>';
    }
}

async function viewConcernDetails(requestId) {
    const concern = allConcernRequests.find(c => c.request_id === requestId);
    if (!concern) return;
    
    let detailsHtml = '';
    
    if (concern.concern_type === 'officer_change') {
        detailsHtml = `
            <div style="text-align: left;">
                <p><strong>Request Type:</strong> ${concern.request_type || 'Update'}</p>
                <hr style="margin: 12px 0;">
                <p><strong>New Officer Details:</strong></p>
                <ul style="margin-left: 20px;">
                    <li><strong>Name:</strong> ${concern.officer_name || 'N/A'}</li>
                    <li><strong>Position:</strong> ${concern.officer_position || 'N/A'}</li>
                    <li><strong>Student ID:</strong> ${concern.officer_student_id || 'N/A'}</li>
                    <li><strong>Email:</strong> ${concern.officer_email || 'N/A'}</li>
                    <li><strong>Contact:</strong> ${concern.officer_contact || 'N/A'}</li>
                    <li><strong>Program:</strong> ${concern.officer_program || 'N/A'}</li>
                </ul>
                <hr style="margin: 12px 0;">
                <p><strong>Reason:</strong></p>
                <p style="background: #f3f4f6; padding: 12px; border-radius: 8px;">${concern.reason || 'N/A'}</p>
            </div>
        `;
    } else {
        detailsHtml = `
            <div style="text-align: left;">
                <p><strong>Current Adviser:</strong> ${concern.current_adviser_name || 'N/A'}</p>
                <hr style="margin: 12px 0;">
                <p><strong>Proposed New Adviser:</strong></p>
                <ul style="margin-left: 20px;">
                    <li><strong>Name:</strong> ${concern.new_adviser_name || 'N/A'}</li>
                    <li><strong>Email:</strong> ${concern.new_adviser_email || 'N/A'}</li>
                    <li><strong>Department:</strong> ${concern.new_adviser_department || 'N/A'}</li>
                    <li><strong>Contact:</strong> ${concern.new_adviser_contact || 'N/A'}</li>
                </ul>
                <hr style="margin: 12px 0;">
                <p><strong>Reason:</strong></p>
                <p style="background: #f3f4f6; padding: 12px; border-radius: 8px;">${concern.reason || 'N/A'}</p>
                ${concern.resignation_letter ? `<p><strong>Resignation Letter:</strong> <a href="/storage/${concern.resignation_letter}" target="_blank" style="color: #3b82f6;">View Document</a></p>` : ''}
            </div>
        `;
    }
    
    Swal.fire({
        title: `<i class="fas fa-file-alt"></i> ${concern.concern_type === 'officer_change' ? 'Officer Change' : 'Adviser Change'} Request`,
        html: detailsHtml,
        width: 600,
        confirmButtonText: 'Close',
        confirmButtonColor: '#6366f1'
    });
}

async function approveConcern(requestId) {
    const result = await Swal.fire({
        title: 'Approve Request?',
        text: 'This concern request will be forwarded to the College Dean for approval.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel',
        input: 'textarea',
        inputLabel: 'Remarks (optional)',
        inputPlaceholder: 'Add any remarks or notes...'
    });
    
    if (result.isConfirmed) {
        try {
            const response = await fetch(`/adviser/concern-requests/${requestId}/process`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    action: 'approve',
                    remarks: result.value || ''
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    title: 'Approved!',
                    text: 'The request has been approved and forwarded to the College Dean.',
                    icon: 'success',
                    confirmButtonColor: '#10b981'
                });
                loadConcernRequests();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to approve request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error approving concern:', error);
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while processing the request',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

async function rejectConcern(requestId) {
    const result = await Swal.fire({
        title: 'Reject Request?',
        text: 'Please provide a reason for rejection.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Reject',
        cancelButtonText: 'Cancel',
        input: 'textarea',
        inputLabel: 'Reason for Rejection',
        inputPlaceholder: 'Enter the reason for rejection...',
        inputValidator: (value) => {
            if (!value) {
                return 'Please provide a reason for rejection';
            }
        }
    });
    
    if (result.isConfirmed) {
        try {
            const response = await fetch(`/adviser/concern-requests/${requestId}/process`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    action: 'reject',
                    remarks: result.value
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    title: 'Rejected',
                    text: 'The request has been rejected.',
                    icon: 'info',
                    confirmButtonColor: '#6366f1'
                });
                loadConcernRequests();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to reject request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error rejecting concern:', error);
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while processing the request',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

function filterEventRequests(filter) {
    adviserCurrentFilter = filter;
    
    // Update active tab
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[data-filter="${filter}"]`).classList.add('active');
    
    // Filter events
    const filteredEvents = filter === 'all' 
        ? adviserAllEvents 
        : adviserAllEvents.filter(e => e.status === filter);
    
    // Render table
    const tbody = document.querySelector('#eventRequestsTable tbody');
    
    if (filteredEvents.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No events found</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredEvents.map(event => {
        const statusBadge = getStatusBadge(event.status);
        // Format date as MM/DD/YYYY
        const startDate = event.start_date ? new Date(event.start_date).toLocaleDateString('en-US', {month: '2-digit', day: '2-digit', year: 'numeric'}) : event.start_date;
        
        return `
            <tr>
                <td>
                    <strong>${event.event_name}</strong>
                    <br><small class="text-muted">${event.organization_name || ''}</small>
                </td>
                <td>${event.location}</td>
                <td>${startDate}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewEventDetails('${event.id}')">
                        View Details
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

function getStatusBadge(status) {
    const badges = {
        pending: '<span class="badge badge-warning" style="background-color: #f0ad4e; color: #fff; padding: 5px 15px; border-radius: 15px;">Pending</span>',
        approved: '<span class="badge badge-success" style="background-color: #5cb85c; color: #fff; padding: 5px 15px; border-radius: 15px;">Approved</span>',
        rejected: '<span class="badge badge-danger" style="background-color: #d9534f; color: #fff; padding: 5px 15px; border-radius: 15px;">Rejected</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

async function viewEventDetails(eventId) {
    try {
        const response = await fetch(`/adviser/event-requests/${eventId}`);
        const data = await response.json();
        
        if (data.success) {
            const event = data.event;
            // selected_sdgs is already an array from Laravel, no need to parse
            const sdgs = event.selected_sdgs && Array.isArray(event.selected_sdgs) ? event.selected_sdgs.join(', ') : 'None';
            
            // Generate adviser and dean info
            const adviserInfo = event.adviser ? `<strong>Adviser:</strong> ${event.adviser.name || 'N/A'} (${event.adviser.email || 'N/A'})` : '<strong>Adviser:</strong> Not assigned';
            const deanInfo = event.dean ? `<strong>College Dean:</strong> ${event.dean.name || 'N/A'} (${event.dean.email || 'N/A'})` : '<strong>College Dean:</strong> Not assigned';
            
            const documentsHtml = generateDocumentsList(event);
            
            Swal.fire({
                title: '<strong>' + event.event_name + '</strong>',
                html: `
                    <div style="text-align: left; max-height: 500px; overflow-y: auto;">
                        <p><strong>Organization:</strong> ${event.organization_name}</p>
                        <p><strong>College:</strong> ${event.organization_college || 'N/A'}</p>
                        <hr>
                        <h5><i class="fas fa-users"></i> Signatories:</h5>
                        <p>${adviserInfo}</p>
                        <p>${deanInfo}</p>
                        <hr>
                        <p><strong>Event Type:</strong> ${event.event_type === 'inside' ? 'Inside Campus' : 'Outside Campus'}</p>
                        <p><strong>Location:</strong> ${event.location}</p>
                        <p><strong>Date:</strong> ${event.start_date} to ${event.end_date}</p>
                        <p><strong>Description:</strong><br>${event.description}</p>
                        <p><strong>SDG Aligned:</strong> ${event.is_sdg_aligned ? 'Yes' : 'No'}</p>
                        ${event.is_sdg_aligned ? `<p><strong>Selected SDGs:</strong> ${sdgs}</p>` : ''}
                        <p><strong>Status:</strong> ${getStatusBadge(event.status)}</p>
                        <p><strong>Submitted:</strong> ${event.submitted_at}</p>
                        <hr>
                        <h5>Documents:</h5>
                        ${documentsHtml}
                    </div>
                `,
                width: '800px',
                showCloseButton: true,
                showCancelButton: event.status === 'pending',
                showConfirmButton: event.status === 'pending',
                confirmButtonText: '<i class="fas fa-check"></i> Approve Event',
                confirmButtonColor: '#28a745',
                cancelButtonText: '<i class="fas fa-times"></i> Reject Event',
                cancelButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    approveEvent(eventId);
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    rejectEvent(eventId);
                }
            });
        }
    } catch (error) {
        console.error('Error loading event details:', error);
        Swal.fire('Error', 'Failed to load event details', 'error');
    }
}

function generateDocumentsList(event) {
    let html = '<ul style="list-style: none; padding: 0;">';
    
    if (event.letter_of_intent) {
        html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_of_intent" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter of Intent</a></li>`;
    }
    
    if (event.event_type === 'inside') {
        if (event.letter_for_venue) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_for_venue" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter for Venue</a></li>`;
        }
        if (event.letter_for_participation) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_for_participation" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter for Participation</a></li>`;
        }
    } else {
        if (event.outside_event_form) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/outside_event_form" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Outside Event Form</a></li>`;
        }
        if (event.recommending_approval) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/recommending_approval" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Recommending Approval</a></li>`;
        }
    }
    
    if (event.other_documents && event.other_documents.length > 0) {
        event.other_documents.forEach((doc, index) => {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/other_document_${index}" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file"></i> Other Document ${index + 1}</a></li>`;
        });
    }
    
    html += '</ul>';
    return html;
}

async function approveEvent(eventId) {
    // Step 1: Ask for PIN with custom HTML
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
        const verifyResponse = await fetch('/adviser/verify-pin', {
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

        // Step 3: Get event details for document signing
        const eventResponse = await fetch(`/adviser/event-requests/${eventId}`);
        const eventData = await eventResponse.json();

        if (!eventData.success) {
            Swal.fire('Error', 'Failed to load event details', 'error');
            return;
        }

        // Step 4: Show document signature interface
        showDocumentSignature(eventId, eventData.event, pin);

    } catch (error) {
        console.error('Error in approval process:', error);
        Swal.fire('Error', 'Failed to process approval', 'error');
    }
}

async function showDocumentSignature(eventId, event, pin) {
    // Collect all documents that need to be signed
    const documents = collectDocumentsForSigning(event);
    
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
        await signDocumentsSequentially(eventId, event, documents, pin);
    }
}

function collectDocumentsForSigning(event) {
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
    
    if (event.other_documents && event.other_documents.length > 0) {
        event.other_documents.forEach((doc, index) => {
            documents.push({
                label: `Other Document ${index + 1}`,
                type: `other_document_${index}`,
                eventId: event.id
            });
        });
    }
    
    return documents;
}

async function signDocumentsSequentially(eventId, event, documents, pin) {
    const signatures = [];
    
    for (let i = 0; i < documents.length; i++) {
        const doc = documents[i];
        const signatureData = await showDocumentForSigning(doc, i + 1, documents.length, event);
        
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
    await finalizeApproval(eventId, pin, signatures);
}

async function showDocumentForSigning(document, currentIndex, totalDocs, event) {
    return new Promise((resolve) => {
        const documentUrl = `/adviser/event-requests/${document.eventId}/document/${document.type}`;
        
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
                setupSignatureCreation();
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
                
                // Calculate position RELATIVE TO THE PDF CANVAS, not the container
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

function setupSignatureCreation() {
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
    
    // Set canvas internal dimensions to match display size (1:1 ratio for simplicity)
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
        
        // Start a new path and move to the starting point
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
    }

    function draw(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!isDrawing) return;
        
        const coords = getCoordinates(e);
        
        // Draw line from last point to current point
        ctx.lineTo(coords.x, coords.y);
        ctx.stroke();
        
        // Start new sub-path from current position for smooth continuous line
        ctx.beginPath();
        ctx.moveTo(coords.x, coords.y);
        
        lastX = coords.x;
        lastY = coords.y;
        
        hasSignature = true;
        useBtn.disabled = false;
    }

    function stopDrawing(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        isDrawing = false;
    }

    // Remove existing listeners to prevent duplicates
    const newCanvas = canvas.cloneNode(true);
    canvas.parentNode.replaceChild(newCanvas, canvas);
    
    // Re-get canvas and context after replacing
    const freshCanvas = container.querySelector('#signaturePad');
    const freshCtx = freshCanvas.getContext('2d');
    
    // Re-apply canvas settings
    freshCanvas.width = displayWidth;
    freshCanvas.height = displayHeight;
    freshCanvas.style.width = displayWidth + 'px';
    freshCanvas.style.height = displayHeight + 'px';
    freshCanvas.style.cursor = 'crosshair';
    freshCanvas.style.touchAction = 'none';
    
    // Fill with white background
    freshCtx.fillStyle = '#ffffff';
    freshCtx.fillRect(0, 0, freshCanvas.width, freshCanvas.height);
    freshCtx.strokeStyle = '#000000';
    freshCtx.lineWidth = 2;
    freshCtx.lineCap = 'round';
    freshCtx.lineJoin = 'round';

    // Updated coordinate function for fresh canvas
    function getFreshCoordinates(e) {
        const rect = freshCanvas.getBoundingClientRect();
        const scaleX = freshCanvas.width / rect.width;
        const scaleY = freshCanvas.height / rect.height;
        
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

    function freshStartDrawing(e) {
        e.preventDefault();
        e.stopPropagation();
        isDrawing = true;
        const coords = getFreshCoordinates(e);
        lastX = coords.x;
        lastY = coords.y;
        freshCtx.beginPath();
        freshCtx.moveTo(lastX, lastY);
    }

    function freshDraw(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!isDrawing) return;
        
        const coords = getFreshCoordinates(e);
        freshCtx.lineTo(coords.x, coords.y);
        freshCtx.stroke();
        freshCtx.beginPath();
        freshCtx.moveTo(coords.x, coords.y);
        
        lastX = coords.x;
        lastY = coords.y;
        hasSignature = true;
        useBtn.disabled = false;
    }

    function freshStopDrawing(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        isDrawing = false;
    }

    // Mouse events
    freshCanvas.addEventListener('mousedown', freshStartDrawing, { passive: false });
    freshCanvas.addEventListener('mousemove', freshDraw, { passive: false });
    freshCanvas.addEventListener('mouseup', freshStopDrawing, { passive: false });
    freshCanvas.addEventListener('mouseleave', freshStopDrawing, { passive: false });

    // Touch events
    freshCanvas.addEventListener('touchstart', freshStartDrawing, { passive: false });
    freshCanvas.addEventListener('touchmove', freshDraw, { passive: false });
    freshCanvas.addEventListener('touchend', freshStopDrawing, { passive: false });
    freshCanvas.addEventListener('touchcancel', freshStopDrawing, { passive: false });

    // Clear button
    clearBtn.addEventListener('click', () => {
        // Reset canvas with white background
        freshCtx.fillStyle = '#ffffff';
        freshCtx.fillRect(0, 0, freshCanvas.width, freshCanvas.height);
        freshCtx.strokeStyle = '#000000';
        freshCtx.lineWidth = 2;
        freshCtx.lineCap = 'round';
        freshCtx.lineJoin = 'round';
        hasSignature = false;
        useBtn.disabled = true;
    });

    // Use signature button
    useBtn.addEventListener('click', async () => {
        const signatureData = freshCanvas.toDataURL('image/png');
        signatureImage.src = signatureData;
        
        creationPanel.style.display = 'none';
        placementPanel.style.display = 'block';
        stepIndicator.innerHTML = '<strong>Step 2:</strong> Auto-detecting signature position... ';
        stepIndicator.className = 'alert alert-info mb-3';
        
        // Load PDF and setup navigation
        const documentUrl = container.querySelector('[data-document-url]')?.dataset.documentUrl;
        if (documentUrl) {
            await loadPdfDocument(documentUrl);
            
            // After PDF loads, try to auto-detect signature position
            await autoDetectSignaturePosition(documentUrl);
        }
        
        stepIndicator.innerHTML = '<strong>Step 2:</strong> Drag your signature to adjust position (auto-positioned)';
        stepIndicator.className = 'alert alert-success mb-3';
        
        // Setup dragging
        setupSignatureDragging();
    });
}

// PDF.js viewer functionality
let pdfDoc = null;
let currentPage = 1;
let pageRendering = false;
let pageNumPending = null;
let currentZoom = 1.5; // Default zoom level
let signatureRelativePos = { percentX: 15, percentY: 15 }; // Store signature position as percentage

async function loadPdfDocument(url) {
    const container = Swal.getHtmlContainer();
    const canvas = container.querySelector('#pdfCanvas');
    const pageNavigation = container.querySelector('#pageNavigation');
    
    // Load PDF.js library if not already loaded
    if (typeof pdfjsLib === 'undefined') {
        await loadPdfJsLibrary();
    }
    
    try {
        // Load PDF document
        const loadingTask = pdfjsLib.getDocument(url);
        pdfDoc = await loadingTask.promise;
        
        const totalPages = pdfDoc.numPages;
        container.querySelector('#totalPages').textContent = totalPages;
        container.querySelector('#selectedPage').textContent = 1;
        
        // Show page navigation if more than 1 page
        if (totalPages > 1) {
            pageNavigation.style.display = 'block';
            setupPageNavigation();
        }
        
        // Setup zoom controls
        setupZoomControls();
        
        // Render first page
        currentPage = 1;
        renderPage(currentPage);
    } catch (error) {
        console.error('Error loading PDF:', error);
        Swal.showValidationMessage('Failed to load PDF document');
    }
}

function loadPdfJsLibrary() {
    return new Promise((resolve, reject) => {
        if (typeof pdfjsLib !== 'undefined') {
            resolve();
            return;
        }
        
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
        script.onload = () => {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            resolve();
        };
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

async function renderPage(num) {
    if (pageRendering) {
        pageNumPending = num;
        return;
    }
    
    pageRendering = true;
    
    const container = Swal.getHtmlContainer();
    const canvas = container.querySelector('#pdfCanvas');
    const ctx = canvas.getContext('2d');
    
    try {
        const page = await pdfDoc.getPage(num);
        const viewport = page.getViewport({ scale: currentZoom });
        
        canvas.height = viewport.height;
        canvas.width = viewport.width;
        
        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        
        await page.render(renderContext).promise;
        
        pageRendering = false;
        
        if (pageNumPending !== null) {
            renderPage(pageNumPending);
            pageNumPending = null;
        }
        
        // Update page display
        container.querySelector('#currentPage').textContent = num;
        container.querySelector('#selectedPage').textContent = num;
        currentPage = num;
        
        // Reposition signature overlay based on new canvas dimensions
        repositionSignatureOverlay();
    } catch (error) {
        console.error('Error rendering page:', error);
        pageRendering = false;
    }
}

function setupPageNavigation() {
    const container = Swal.getHtmlContainer();
    const prevBtn = container.querySelector('#prevPage');
    const nextBtn = container.querySelector('#nextPage');
    
    prevBtn.addEventListener('click', () => {
        if (currentPage <= 1) return;
        currentPage--;
        renderPage(currentPage);
        updatePageButtons();
    });
    
    nextBtn.addEventListener('click', () => {
        if (currentPage >= pdfDoc.numPages) return;
        currentPage++;
        renderPage(currentPage);
        updatePageButtons();
    });
    
    updatePageButtons();
}

function updatePageButtons() {
    const container = Swal.getHtmlContainer();
    const prevBtn = container.querySelector('#prevPage');
    const nextBtn = container.querySelector('#nextPage');
    
    if (prevBtn) prevBtn.disabled = currentPage <= 1;
    if (nextBtn) nextBtn.disabled = currentPage >= pdfDoc.numPages;
}

function setupZoomControls() {
    const container = Swal.getHtmlContainer();
    const zoomInBtn = container.querySelector('#zoomIn');
    const zoomOutBtn = container.querySelector('#zoomOut');
    const zoomFitBtn = container.querySelector('#zoomFit');
    const zoomLevelSpan = container.querySelector('#zoomLevel');
    
    zoomInBtn.addEventListener('click', () => {
        if (currentZoom < 5) { // Max 500%
            currentZoom += 0.25;
            updateZoomDisplay();
            renderPage(currentPage);
        }
    });
    
    zoomOutBtn.addEventListener('click', () => {
        if (currentZoom > 0.5) { // Min 50%
            currentZoom -= 0.25;
            updateZoomDisplay();
            renderPage(currentPage);
        }
    });
    
    zoomFitBtn.addEventListener('click', () => {
        currentZoom = 1.5; // Reset to default
        updateZoomDisplay();
        renderPage(currentPage);
    });
    
    function updateZoomDisplay() {
        zoomLevelSpan.textContent = Math.round(currentZoom * 100);
    }
    
    // Initial display
    updateZoomDisplay();
}

async function autoDetectSignaturePosition(documentUrl) {
    try {
        // First, get the user's role-based signature position
        const rolePosition = await getSignaturePositionForCurrentUser(documentUrl);
        
        if (rolePosition.success) {
            const container = Swal.getHtmlContainer();
            const signatureOverlay = container.querySelector('#signatureOverlay');
            const pdfCanvas = container.querySelector('#pdfCanvas');
            const stepIndicator = container.querySelector('#stepIndicator');
            
            if (signatureOverlay && pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                
                // Calculate position based on role
                const position = rolePosition.position;
                const canvasOffsetX = canvasRect.left - containerRect.left;
                const canvasOffsetY = canvasRect.top - containerRect.top;
                
                const x = canvasOffsetX + (position.percentX / 100) * canvasRect.width;
                const y = canvasOffsetY + (position.percentY / 100) * canvasRect.height;
                
                signatureOverlay.style.left = x + 'px';
                signatureOverlay.style.top = y + 'px';
                
                // Update step indicator with role info
                if (stepIndicator) {
                    stepIndicator.innerHTML = `<strong>Step 2:</strong> Signature auto-positioned for <span class="badge bg-primary">${rolePosition.role}</span> - Drag to adjust if needed`;
                    stepIndicator.className = 'alert alert-success mb-3';
                }
                
                // Store position for later use
                signatureRelativePos = {
                    percentX: position.percentX,
                    percentY: position.percentY
                };
                
                // Add role label to overlay
                let roleLabel = signatureOverlay.querySelector('.signature-role-label');
                if (!roleLabel) {
                    roleLabel = document.createElement('div');
                    roleLabel.className = 'signature-role-label';
                    roleLabel.style.cssText = 'text-align: center; font-size: 8px; color: #28a745; margin-top: 2px; font-weight: 600;';
                    signatureOverlay.appendChild(roleLabel);
                }
                roleLabel.textContent = rolePosition.role;
                
                // Navigate to last page if specified
                if (rolePosition.page && rolePosition.page !== currentPage && pdfDoc) {
                    currentPage = rolePosition.page;
                    await renderPage(currentPage);
                }
                
                console.log('Auto-positioned signature for role:', rolePosition.role, 'at:', position);
                return;
            }
        }
        
        // Fallback: Try document-specific detection
        const urlParts = documentUrl.split('/');
        const eventId = urlParts[urlParts.length - 3];
        const documentType = urlParts[urlParts.length - 1];
        
        // Call detection API
        const response = await fetch(`/adviser/event-requests/${eventId}/document/${documentType}/detect-signature`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await response.json();
        
        if (result.success && result.positions && result.positions.length > 0) {
            // Use the first detected position (highest confidence)
            const detectedPos = result.positions[0];
            
            const container = Swal.getHtmlContainer();
            const signatureOverlay = container.querySelector('#signatureOverlay');
            const pdfCanvas = container.querySelector('#pdfCanvas');
            
            if (signatureOverlay && pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                
                // Calculate position based on detected percentages
                const canvasOffsetX = canvasRect.left - containerRect.left;
                const canvasOffsetY = canvasRect.top - containerRect.top;
                
                const x = canvasOffsetX + (detectedPos.percentX / 100) * canvasRect.width;
                const y = canvasOffsetY + (detectedPos.percentY / 100) * canvasRect.height;
                
                signatureOverlay.style.left = x + 'px';
                signatureOverlay.style.top = y + 'px';
                
                // If detection found a specific page, navigate to it
                if (detectedPos.page && detectedPos.page !== currentPage) {
                    currentPage = detectedPos.page;
                    await renderPage(currentPage);
                }
                
                console.log('Auto-positioned signature at:', detectedPos);
            }
        } else {
            console.log('No signature positions detected, using default');
        }
    } catch (error) {
        console.error('Error detecting signature position:', error);
        // Silently fail - user can still position manually
    }
}

/**
 * Helper function to get signature position for current user
 * Uses the shared function from document-signatures.js if available
 */
async function getSignaturePositionForCurrentUser(documentPath) {
    // Check if the shared function exists
    if (typeof window.getSignaturePositionForCurrentUser === 'function') {
        return await window.getSignaturePositionForCurrentUser(documentPath);
    }
    
    // Fallback implementation
    try {
        let url = '/signatures/position';
        if (documentPath) {
            url += `?document_path=${encodeURIComponent(documentPath)}`;
        }
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            return {
                success: true,
                role: data.user_role,
                userName: data.user_name,
                position: data.position,
                page: data.page,
                pageCount: data.page_count
            };
        }
        
        // Fallback to Adviser position
        return {
            success: false,
            role: 'Adviser',
            position: { percentX: 10, percentY: 82 },
            page: 1
        };
        
    } catch (error) {
        console.error('Error getting signature position:', error);
        return {
            success: false,
            role: 'Adviser',
            position: { percentX: 10, percentY: 82 },
            page: 1
        };
    }
}

function repositionSignatureOverlay() {
    const container = Swal.getHtmlContainer();
    const signatureOverlay = container?.querySelector('#signatureOverlay');
    const pdfCanvas = container?.querySelector('#pdfCanvas');
    
    if (!signatureOverlay || !pdfCanvas) return;
    
    const canvasRect = pdfCanvas.getBoundingClientRect();
    const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
    
    // Calculate absolute position from stored percentage
    const canvasOffsetX = canvasRect.left - containerRect.left;
    const canvasOffsetY = canvasRect.top - containerRect.top;
    
    const x = canvasOffsetX + (signatureRelativePos.percentX / 100) * canvasRect.width;
    const y = canvasOffsetY + (signatureRelativePos.percentY / 100) * canvasRect.height;
    
    signatureOverlay.style.left = x + 'px';
    signatureOverlay.style.top = y + 'px';
}

function setupSignatureDragging() {
    const container = Swal.getHtmlContainer();
    const signatureOverlay = container.querySelector('#signatureOverlay');
    const positionDisplay = container.querySelector('#signaturePosition');
    let isDragging = false;
    let startX, startY;
    let offsetX = 0;
    let offsetY = 0;

    signatureOverlay.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX - signatureOverlay.offsetLeft;
        startY = e.clientY - signatureOverlay.offsetTop;
        signatureOverlay.style.cursor = 'grabbing';
        e.preventDefault();
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        
        e.preventDefault();
        const newX = e.clientX - startX;
        const newY = e.clientY - startY;
        
        // Get PDF canvas boundaries for accurate positioning
        const pdfCanvas = container.querySelector('#pdfCanvas');
        if (!pdfCanvas) return;
        
        const canvasRect = pdfCanvas.getBoundingClientRect();
        const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
        
        // Calculate boundaries relative to container but based on canvas position
        const canvasOffsetX = canvasRect.left - containerRect.left;
        const canvasOffsetY = canvasRect.top - containerRect.top;
        
        const minX = canvasOffsetX;
        const minY = canvasOffsetY;
        const maxX = canvasOffsetX + canvasRect.width - signatureOverlay.offsetWidth;
        const maxY = canvasOffsetY + canvasRect.height - signatureOverlay.offsetHeight;
        
        // Constrain within canvas boundaries
        const constrainedX = Math.max(minX, Math.min(newX, maxX));
        const constrainedY = Math.max(minY, Math.min(newY, maxY));
        
        signatureOverlay.style.left = constrainedX + 'px';
        signatureOverlay.style.top = constrainedY + 'px';
        
        // Display position relative to canvas
        const relX = Math.round(constrainedX - canvasOffsetX);
        const relY = Math.round(constrainedY - canvasOffsetY);
        positionDisplay.textContent = `X: ${relX}, Y: ${relY}`;
    });

    document.addEventListener('mouseup', () => {
        if (isDragging) {
            isDragging = false;
            signatureOverlay.style.cursor = 'grab';
            
            // Save current position as percentage for repositioning
            const pdfCanvas = container.querySelector('#pdfCanvas');
            if (pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                const overlayRect = signatureOverlay.getBoundingClientRect();
                
                const relativeX = overlayRect.left - canvasRect.left;
                const relativeY = overlayRect.top - canvasRect.top;
                
                signatureRelativePos.percentX = (relativeX / canvasRect.width) * 100;
                signatureRelativePos.percentY = (relativeY / canvasRect.height) * 100;
            }
        }
    });
    
    // Touch events for mobile
    signatureOverlay.addEventListener('touchstart', (e) => {
        isDragging = true;
        const touch = e.touches[0];
        startX = touch.clientX - signatureOverlay.offsetLeft;
        startY = touch.clientY - signatureOverlay.offsetTop;
        e.preventDefault();
    });

    document.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        
        e.preventDefault();
        const touch = e.touches[0];
        const newX = touch.clientX - startX;
        const newY = touch.clientY - startY;
        
        // Get PDF canvas boundaries
        const pdfCanvas = container.querySelector('#pdfCanvas');
        if (!pdfCanvas) return;
        
        const canvasRect = pdfCanvas.getBoundingClientRect();
        const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
        
        const canvasOffsetX = canvasRect.left - containerRect.left;
        const canvasOffsetY = canvasRect.top - containerRect.top;
        
        const minX = canvasOffsetX;
        const minY = canvasOffsetY;
        const maxX = canvasOffsetX + canvasRect.width - signatureOverlay.offsetWidth;
        const maxY = canvasOffsetY + canvasRect.height - signatureOverlay.offsetHeight;
        
        // Constrain within canvas boundaries
        const constrainedX = Math.max(minX, Math.min(newX, maxX));
        const constrainedY = Math.max(minY, Math.min(newY, maxY));
        
        signatureOverlay.style.left = constrainedX + 'px';
        signatureOverlay.style.top = constrainedY + 'px';
        
        const relX = Math.round(constrainedX - canvasOffsetX);
        const relY = Math.round(constrainedY - canvasOffsetY);
        positionDisplay.textContent = `X: ${relX}, Y: ${relY}`;
    });

    document.addEventListener('touchend', () => {
        isDragging = false;
    });
}

async function finalizeApproval(eventId, pin, signatures) {
    try {
        console.log('Finalizing approval with signatures:', signatures);
        
        // Show loading indicator
        Swal.fire({
            title: 'Processing...',
            html: 'Embedding signatures into PDF documents...<br><small>This may take a moment for multiple documents</small>',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const response = await fetch(`/adviser/event-requests/${eventId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                pin: pin,
                signatures: signatures
            })
        });

        const data = await response.json();
        console.log('Approval response:', data);

        if (data.success) {
            let message = `
                <p>All documents have been processed and the event has been approved.</p>
                <p><strong>Total Documents:</strong> ${signatures.length}</p>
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
                        <i class="fas fa-check-circle"></i> All signatures successfully embedded into PDF files using Python
                    </div>
                `;
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Event Approved!',
                html: message,
                confirmButtonColor: '#28a745'
            });
            loadEventRequests();
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    } catch (error) {
        console.error('Error approving event:', error);
        Swal.fire('Error', 'Failed to approve event. Please try again.', 'error');
    }
}

async function rejectEvent(eventId) {
    const { value: reason } = await Swal.fire({
        title: 'Reject Event',
        input: 'textarea',
        inputLabel: 'Rejection Reason',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc3545',
        inputValidator: (value) => {
            if (!value) {
                return 'You must provide a reason for rejection';
            }
        }
    });

    if (reason) {
        try {
            const response = await fetch(`/adviser/event-requests/${eventId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    rejection_reason: reason
                })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire('Rejected!', data.message, 'success');
                loadEventRequests();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error rejecting event:', error);
            Swal.fire('Error', 'Failed to reject event', 'error');
        }
    }
}

// Initialize the adviser dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get stored section or default to home
    const storedSection = localStorage.getItem('activeAdviserSection');
    const currentSection = storedSection || 'home';
    
    // Show the initial section
    showSection(currentSection);
    
    console.log('Adviser dashboard initialized with section:', currentSection);
});

</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync-laravel (ver.3.0.1)\resources\views/dashboards/adviser.blade.php ENDPATH**/ ?>