

<?php $__env->startSection('title', 'Review Application | CD Approvals'); ?>
<?php $__env->startSection('dashboard-title', 'Campus Director - Application Review'); ?>

<?php $__env->startPush('head'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php $__env->stopPush(); ?>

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
                <a href="<?php echo e(route('director.dashboard')); ?>" class="nav-link" data-section="dashboard">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="organizations" onclick="showSection('organizations')">
                    <i class="nav-icon fas fa-building"></i>
                    <span class="nav-text">Organizations</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('cd.approvals.index')); ?>" class="nav-link active" data-section="approvals">
                    <i class="nav-icon fas fa-check-circle"></i>
                    <span class="nav-text">Approvals</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(url('/reports')); ?>" class="nav-link" data-section="reports" onclick="showSection('reports')">
                    <i class="nav-icon fas fa-file-alt"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="analytics" onclick="showSection('analytics')">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="settings" onclick="showSection('settings')">
                    <i class="nav-icon fas fa-cogs"></i>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tabs manually if needed
    $('.review-tabs a[data-toggle="tab"]').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });
    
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
            
            // Adjust main content margins dynamically for approval show page
            const elements = document.querySelectorAll('.application-header, .application-content, .content-section, .application-review');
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
    
    // Initialize active section from localStorage or default to approvals
    const storedSection = localStorage.getItem('activeCdSection');
    const currentSection = storedSection || 'approvals';
    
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
    return storedSection || 'approvals';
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

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-nav">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('cd.approvals.index')); ?>"><i class="fas fa-check-circle"></i> CD Approvals</a></li>
        <li class="breadcrumb-item active"><?php echo e($application->organization_name); ?></li>
    </ol>
</nav>

<!-- Application Header -->
<div class="application-header">
    <div class="header-content">
        <div class="org-info">
            <h1><?php echo e($application->organization_name); ?></h1>
            <div class="org-details">
                <span class="detail-item">
                    <i class="fas fa-layer-group"></i>
                    <?php echo e(ucfirst($application->organization_type)); ?>

                </span>
                <span class="detail-item">
                    <i class="fas fa-user-tie"></i>
                    <?php echo e($application->adviser_name); ?>

                </span>
                <span class="detail-item">
                    <i class="fas fa-calendar"></i>
                    Submitted: <?php echo e($application->created_at->format('M d, Y')); ?>

                </span>
            </div>
        </div>
        <div class="status-badges">
            <div class="badge badge-success">
                <i class="fas fa-check-circle"></i>
                SAS Approved
            </div>
            <?php if($application->sas_reviewed_at): ?>
                <small class="text-muted d-block mt-1">
                    <?php echo e($application->sas_reviewed_at->format('M d, Y H:i')); ?>

                </small>
            <?php endif; ?>
            
            <?php
                $cdStatusBadges = [
                    'pending' => ['class' => 'badge-warning', 'icon' => 'clock', 'text' => 'Pending Review'],
                    'under_review' => ['class' => 'badge-info', 'icon' => 'eye', 'text' => 'Under Review'],
                    'approved' => ['class' => 'badge-success', 'icon' => 'check-circle', 'text' => 'Finally Approved'],
                    'rejected' => ['class' => 'badge-danger', 'icon' => 'times-circle', 'text' => 'Rejected'],
                    'revision_needed' => ['class' => 'badge-secondary', 'icon' => 'edit', 'text' => 'Revision Needed']
                ];
                $cdBadge = $cdStatusBadges[$application->cd_approval_status] ?? ['class' => 'badge-light', 'icon' => 'question', 'text' => 'Unknown'];
            ?>
            
            <div class="badge <?php echo e($cdBadge['class']); ?> mt-2">
                <i class="fas fa-<?php echo e($cdBadge['icon']); ?>"></i>
                CD: <?php echo e($cdBadge['text']); ?>

            </div>
        </div>
    </div>
</div>

<!-- Main Content Tabs -->
<div class="content-section">
    <ul class="nav nav-tabs review-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#application-details" role="tab">
                <i class="fas fa-info-circle"></i> Application Details
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#documents" role="tab">
                <i class="fas fa-file-alt"></i> Documents Review
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#sas-review" role="tab">
                <i class="fas fa-clipboard-check"></i> SAS Review
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#final-decision" role="tab">
                <i class="fas fa-gavel"></i> Final Decision
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Application Details Tab -->
        <div class="tab-pane fade show active" id="application-details" role="tabpanel">
            <div class="details-grid">
                <div class="detail-card">
                    <h4><i class="fas fa-building"></i> Organization Information</h4>
                    <div class="detail-row">
                        <strong>Organization Name:</strong>
                        <span><?php echo e($application->organization_name); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Abbreviation:</strong>
                        <span><?php echo e($application->abbreviation ?? 'Not specified'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Organization Email:</strong>
                        <span><?php echo e($application->organization_email ?? 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Type:</strong>
                        <span><?php echo e(ucfirst($application->organization_type ?? 'unified')); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>College Affiliation:</strong>
                        <span><?php echo e($application->college_affiliate ?? ($application->organization_type === 'departmental' ? 'Not specified' : 'N/A - Unified Organization')); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Facebook Account:</strong>
                        <span><?php echo e($application->facebook_account ?? 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Brief Description of the Student Organization:</strong>
                        <p class="description-text" style="margin: 5px 0 0 0; padding: 10px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #007bff;"><?php echo e($application->organization_description ?: ($application->brief_description ?: 'No description provided')); ?></p>
                    </div>
                </div>

                <div class="detail-card">
                    <h4><i class="fas fa-user-tie"></i> Proposed Advisers</h4>
                    <?php
                        // Parse adviser data for display - check both formats
                        $displayAdviserNames = [];
                        $displayAdviserDepartments = [];
                        $displayAdviserEmails = [];
                        
                        // First try the proposed_adviser_X_name format
                        for ($i = 1; $i <= 3; $i++) {
                            $nameField = "proposed_adviser_{$i}_name";
                            $deptField = "proposed_adviser_{$i}_department";
                            $emailField = "proposed_adviser_{$i}_email";
                            
                            if (!empty($application->$nameField)) {
                                $displayAdviserNames[] = $application->$nameField;
                                $displayAdviserDepartments[] = $application->$deptField ?? 'Not specified';
                                $displayAdviserEmails[] = $application->$emailField ?? 'Not provided';
                            }
                        }
                        
                        // If no advisers found in proposed_adviser format, try comma-separated strings
                        if (empty($displayAdviserNames) && !empty($application->adviser_name)) {
                            $displayAdviserNames = array_filter(explode(', ', $application->adviser_name));
                            $displayAdviserDepartments = !empty($application->adviser_department) ? explode(', ', $application->adviser_department) : [];
                            $displayAdviserEmails = !empty($application->adviser_email) ? explode(', ', $application->adviser_email) : [];
                        }
                    ?>
                    
                    <?php if(count($displayAdviserNames) > 0): ?>
                        <?php $__currentLoopData = $displayAdviserNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $advName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="detail-row" style="background: #f8f9fa; padding: 10px; border-radius: 8px; margin-bottom: 10px;">
                            <strong>Proposed Adviser <?php echo e($idx + 1); ?>:</strong>
                            <div style="margin-left: 10px;">
                                <p style="margin: 3px 0;"><i class="fas fa-user text-primary"></i> <?php echo e($advName); ?></p>
                                <p style="margin: 3px 0; font-size: 0.9em; color: #6c757d;">
                                    <i class="fas fa-building"></i> <?php echo e($displayAdviserDepartments[$idx] ?? 'Not specified'); ?>

                                </p>
                                <p style="margin: 3px 0; font-size: 0.9em; color: #6c757d;">
                                    <i class="fas fa-envelope"></i> <?php echo e($displayAdviserEmails[$idx] ?? 'Not provided'); ?>

                                </p>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> No proposed advisers found in this application.
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-card">
                    <h4><i class="fas fa-user-graduate"></i> President Information</h4>
                    <div class="detail-row">
                        <strong>Full Name:</strong>
                        <span><?php echo e($application->president_name); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Student ID Number:</strong>
                        <span><?php echo e($application->student_id_number ?? 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Email Address:</strong>
                        <span><?php echo e($application->email_address ?? $application->president_email ?? 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Contact Number:</strong>
                        <span><?php echo e($application->contact_number ?: 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Degree Program:</strong>
                        <span><?php echo e($application->degree_program ?? 'Not provided'); ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Year Level:</strong>
                        <span><?php echo e($application->year_level ?? 'Not provided'); ?></span>
                    </div>
                    <?php if($application->president_cor_file_path): ?>
                    <div class="detail-row">
                        <strong>President's COR:</strong>
                        <a href="<?php echo e(route('sas.approvals.download', [$application->id, 'president_cor_file'])); ?>?inline=1" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-file-pdf"></i> View COR
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Officers Information with COR Files -->
                <?php
                    $officersData = $application->officers_data;
                    if (is_string($officersData)) {
                        $officersData = json_decode($officersData, true);
                    }
                ?>
                <?php if(!empty($officersData) && is_array($officersData)): ?>
                <div class="detail-card">
                    <h4><i class="fas fa-users"></i> Officers Information</h4>
                    <div style="display: grid; gap: 12px;">
                        <?php $__currentLoopData = $officersData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $officer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="background: #f8f9fa; padding: 12px 15px; border-radius: 8px; border-left: 4px solid <?php echo e($officer['is_required'] ?? false ? '#007bff' : '#6c757d'); ?>;">
                            <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 10px;">
                                <div style="flex: 1; min-width: 200px;">
                                    <h5 style="margin: 0 0 8px 0; color: #333; font-size: 0.95rem;">
                                        <?php echo e($officer['position'] ?? 'Officer ' . ($index + 1)); ?>

                                        <?php if($officer['is_required'] ?? false): ?>
                                        <span class="badge badge-primary ml-2" style="font-size: 0.65rem;">Required</span>
                                        <?php endif; ?>
                                    </h5>
                                    <p style="margin: 2px 0; font-size: 0.85rem;"><strong>Name:</strong> <?php echo e($officer['name'] ?? 'N/A'); ?></p>
                                    <p style="margin: 2px 0; font-size: 0.85rem;"><strong>Student ID:</strong> <?php echo e($officer['student_id'] ?? 'N/A'); ?></p>
                                    <p style="margin: 2px 0; font-size: 0.85rem;"><strong>Course:</strong> <?php echo e($officer['course'] ?? 'N/A'); ?> | <strong>Year:</strong> <?php echo e($officer['year_level'] ?? 'N/A'); ?></p>
                                    <?php if(!empty($officer['email'])): ?>
                                    <p style="margin: 2px 0; font-size: 0.85rem;"><strong>Email:</strong> <?php echo e($officer['email']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <?php if(!empty($officer['cor_file_path'])): ?>
                                    <a href="<?php echo e(route('sas.approvals.download.officer', [$application->id, $index, 'cor'])); ?>?inline=1" target="_blank" class="btn btn-sm btn-outline-primary" title="View Certificate of Registration">
                                        <i class="fas fa-file-pdf"></i> COR
                                    </a>
                                    <?php endif; ?>
                                    <?php if(!empty($officer['signature_path'])): ?>
                                    <a href="<?php echo e(route('sas.approvals.download.officer', [$application->id, $index, 'signature'])); ?>?inline=1" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Signature">
                                        <i class="fas fa-signature"></i> Signature
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="detail-card">
                    <h4><i class="fas fa-cog"></i> Priority & Status</h4>
                    <div class="detail-row">
                        <strong>Priority Level:</strong>
                        <div class="priority-controls">
                            <select id="prioritySelect" class="form-control d-inline-block w-auto">
                                <option value="low" <?php echo e($application->priority_level === 'low' ? 'selected' : ''); ?>>Low</option>
                                <option value="medium" <?php echo e($application->priority_level === 'medium' ? 'selected' : ''); ?>>Medium</option>
                                <option value="high" <?php echo e($application->priority_level === 'high' ? 'selected' : ''); ?>>High</option>
                                <option value="urgent" <?php echo e($application->priority_level === 'urgent' ? 'selected' : ''); ?>>Urgent</option>
                            </select>
                            <button onclick="updatePriority()" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Review Tab -->
        <div class="tab-pane fade" id="documents" role="tabpanel">
            <div class="documents-grid">
                <?php
                $documents = [
                    'cor_file' => [
                        'name' => 'Certificate of Registration (PDF)',
                        'description' => 'Official certificate of registration document (required if no Student ID photo)',
                        'path' => $application->cor_file_path,
                        'icon' => 'certificate',
                        'required' => false
                    ],
                    'student_id_photo' => [
                        'name' => 'Student ID Photo',
                        'description' => 'Photo of your student ID (required if no COR file)',
                        'path' => $application->student_id_photo_path,
                        'icon' => 'id-card',
                        'required' => false
                    ],
                    'constitution_bylaws' => [
                        'name' => 'Constitution and By-laws (PDF)',
                        'description' => 'Official constitution and by-laws document',
                        'path' => $application->constitution_bylaws_path,
                        'icon' => 'book',
                        'required' => true
                    ],
                    'officers_list' => [
                        'name' => 'List of Officers (PDF)',
                        'description' => 'Complete list of organization officers with signatures',
                        'path' => $application->officers_list_path,
                        'icon' => 'users-cog',
                        'required' => true
                    ],
                    'members_list' => [
                        'name' => 'List of Members (PDF)',
                        'description' => 'Complete membership roster with signatures',
                        'path' => $application->members_list_path,
                        'icon' => 'users',
                        'required' => true
                    ],
                    'activity_plan' => [
                        'name' => 'Activity Plan/Calendar (PDF)',
                        'description' => 'Annual activity plan and calendar',
                        'path' => $application->activity_plan_path,
                        'icon' => 'calendar-alt',
                        'required' => true
                    ],
                    'endorsement_letter' => [
                        'name' => 'Adviser\'s Endorsement Letter (PDF)',
                        'description' => 'Letter of endorsement from faculty adviser',
                        'path' => $application->endorsement_letter_path,
                        'icon' => 'user-check',
                        'required' => true
                    ]
                ];
                ?>

                <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="document-card">
                    <div class="doc-header">
                        <div class="doc-info">
                            <i class="fas fa-<?php echo e($doc['icon']); ?>"></i>
                            <h5>
                                <?php echo e($doc['name']); ?>

                                <?php if($doc['required']): ?>
                                    <span class="text-danger">*</span>
                                <?php endif; ?>
                            </h5>
                            <p class="doc-description"><?php echo e($doc['description']); ?></p>
                        </div>
                        <div class="doc-status">
                            <?php if($doc['path']): ?>
                                <span class="badge badge-success">
                                    <i class="fas fa-check"></i> Available
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger">
                                    <i class="fas fa-times"></i> Missing
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($doc['path']): ?>
                        <div class="doc-actions">
                            <a href="<?php echo e(route('cd.approvals.download', [$application->id, $type])); ?>" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </a>
                            <button type="button" class="btn btn-outline-secondary btn-sm ml-2"
                                    onclick="openPreview('<?php echo e(route('cd.approvals.download', [$application->id, $type])); ?>?inline=1', '<?php echo e(addslashes($doc['name'])); ?>')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="doc-missing">
                            <p class="text-muted mb-0">Document not uploaded</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- SAS Review Tab -->
        <div class="tab-pane fade" id="sas-review" role="tabpanel">
            <div class="review-section">
                <h4><i class="fas fa-clipboard-check"></i> SAS Administrative Review</h4>
                
                <div class="review-card">
                    <div class="review-status">
                        <div class="badge badge-success">
                            <i class="fas fa-check-circle"></i> Approved by SAS
                        </div>
                        <?php if($application->sas_reviewed_at): ?>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-calendar-check"></i> Reviewed on <?php echo e($application->sas_reviewed_at->format('F d, Y \a\t H:i')); ?>

                            </small>
                        <?php endif; ?>
                        <?php if($application->sas_reviewed_by): ?>
                            <small class="text-muted d-block">
                                <i class="fas fa-user-check"></i> Reviewed by: <strong><?php echo e($application->sas_reviewed_by); ?></strong>
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    
                    <?php if($application->sas_notes): ?>
                        <div class="sas-notes-section mt-4">
                            <div class="alert alert-info" style="border-left: 4px solid #667eea; background: linear-gradient(135deg, #e8f4f8, #f0f8ff);">
                                <h6 class="mb-2" style="color: #1e40af;">
                                    <i class="fas fa-sticky-note"></i> SAS Review Notes & Comments
                                </h6>
                                <div class="notes-content p-3" style="background: white; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div class="mb-2">
                                        <strong><i class="fas fa-comment-dots text-primary"></i> Comments:</strong>
                                        <p class="mb-0 mt-1" style="white-space: pre-wrap;"><?php echo e($application->sas_notes); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary mt-3">
                            <i class="fas fa-info-circle"></i> No additional notes or comments from SAS review.
                        </div>
                    <?php endif; ?>
                    
                    
                    <?php if($application->all_documents_verified): ?>
                        <div class="document-verification mt-3">
                            <div class="alert alert-success">
                                <i class="fas fa-file-check"></i> <strong>All Documents Verified</strong>
                                <p class="mb-0 small">All required documents have been reviewed and verified by SAS.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($application->document_review_status && is_array($application->document_review_status)): ?>
                        <div class="document-review mt-3">
                            <h6><i class="fas fa-folder-open"></i> Document Review Details:</h6>
                            <div class="row">
                                <?php $__currentLoopData = $application->document_review_status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docType => $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="card <?php echo e($status === 'approved' ? 'border-success' : ($status === 'rejected' ? 'border-danger' : 'border-warning')); ?>">
                                            <div class="card-body py-2 px-3">
                                                <small class="text-muted"><?php echo e(ucfirst(str_replace('_', ' ', $docType))); ?></small>
                                                <div class="badge badge-<?php echo e($status === 'approved' ? 'success' : ($status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                    <i class="fas fa-<?php echo e($status === 'approved' ? 'check' : ($status === 'rejected' ? 'times' : 'clock')); ?>"></i>
                                                    <?php echo e(ucfirst($status)); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Final Decision Tab -->
        <div class="tab-pane fade" id="final-decision" role="tabpanel">
            <div class="decision-section">
                <h4><i class="fas fa-gavel"></i> Campus Director Final Decision</h4>
                
                <?php if(in_array($application->cd_approval_status, ['pending', 'under_review'])): ?>
                    <div class="decision-actions">
                        <div class="action-buttons">
                            <!-- Campus Director Final Approval - Select Adviser & Grant full OrgSync+ access -->
                            <?php if($application->sas_approval_status === 'approved'): ?>
                                <button onclick="showApprovalModal()" class="btn btn-lg final-approval-btn" 
                                        style="background: linear-gradient(135deg, #4c51bf, #553c9a); color: white; border: none; box-shadow: 0 4px 15px rgba(76, 81, 191, 0.4);">
                                    <i class="fas fa-crown"></i> Final Approval - Select Adviser & Grant Full Access
                                </button>
                            <?php endif; ?>
                            <button onclick="showRejectionModal()" class="btn btn-danger btn-lg">
                                <i class="fas fa-times-circle"></i> Reject
                            </button>
                            <button onclick="showRevisionModal()" class="btn btn-warning btn-lg">
                                <i class="fas fa-edit"></i> Request Revision
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="decision-made">
                        <div class="alert alert-info">
                            <h5>
                                <?php if($application->cd_approval_status === 'approved'): ?>
                                    <i class="fas fa-check-circle text-success"></i> Application Finally Approved
                                <?php elseif($application->cd_approval_status === 'rejected'): ?>
                                    <i class="fas fa-times-circle text-danger"></i> Application Rejected
                                <?php elseif($application->cd_approval_status === 'revision_needed'): ?>
                                    <i class="fas fa-edit text-warning"></i> Revision Requested
                                <?php endif; ?>
                            </h5>
                            <?php if($application->cd_reviewed_at): ?>
                                <p class="mb-0">Decision made on <?php echo e($application->cd_reviewed_at->format('F d, Y \a\t H:i')); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($application->cd_comments): ?>
                            <div class="mt-3">
                                <h6>Campus Director Notes:</h6>
                                <div class="notes-display"><?php echo e($application->cd_comments); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($application->final_approval_notes): ?>
                            <div class="mt-3">
                                <h6>Final Approval Notes:</h6>
                                <div class="notes-display"><?php echo e($application->final_approval_notes); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($application->rejection_reason): ?>
                            <div class="mt-3">
                                <h6>Rejection Reason:</h6>
                                <div class="notes-display"><?php echo e($application->rejection_reason); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($application->internal_notes): ?>
                            <div class="mt-3">
                                <h6>Revision Notes:</h6>
                                <div class="notes-display"><?php echo e($application->internal_notes); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Document Preview Modal -->
<div class="modal fade" id="documentPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95vw;">
        <div class="modal-content" style="height: 95vh;">
            <div class="modal-header">
                <h5 class="modal-title" id="documentPreviewTitle">Document Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0" id="documentPreviewBody" style="height: calc(95vh - 120px); overflow: hidden;">
                <!-- Preview content injected here -->
                <div class="text-center text-muted" style="padding: 50px;">Loading preview...</div>
            </div>
            <div class="modal-footer">
                <a id="documentPreviewDownload" href="#" class="btn btn-outline-primary" target="_blank"><i class="fas fa-download"></i> Open / Download</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Step 1: Adviser Selection Modal -->
<div class="modal fade" id="adviserSelectionModal" tabindex="-1" role="dialog" aria-labelledby="adviserSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="adviserSelectionModalLabel">
                    <i class="fas fa-user-tie"></i> Select Organization Adviser
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle"></i> Adviser Selection Required</h6>
                    <p>Please select one adviser from the three proposed candidates. The selected adviser will receive their OrgSync+ login credentials via email.</p>
                </div>
                
                <?php
                    // Parse adviser data - check both formats
                    // Format 1: proposed_adviser_X_name fields (newer format)
                    // Format 2: comma-separated strings (accreditation portal format)
                    
                    $adviserNames = [];
                    $adviserDepartments = [];
                    $adviserEmails = [];
                    
                    // First try the proposed_adviser_X_name format
                    for ($i = 1; $i <= 3; $i++) {
                        $nameField = "proposed_adviser_{$i}_name";
                        $deptField = "proposed_adviser_{$i}_department";
                        $emailField = "proposed_adviser_{$i}_email";
                        
                        if (!empty($application->$nameField)) {
                            $adviserNames[] = $application->$nameField;
                            $adviserDepartments[] = $application->$deptField ?? 'Department not specified';
                            $adviserEmails[] = $application->$emailField ?? '';
                        }
                    }
                    
                    // If no advisers found in proposed_adviser format, try comma-separated strings
                    if (empty($adviserNames) && !empty($application->adviser_name)) {
                        $adviserNames = array_filter(explode(', ', $application->adviser_name));
                        $adviserDepartments = !empty($application->adviser_department) ? explode(', ', $application->adviser_department) : [];
                        $adviserEmails = !empty($application->adviser_email) ? explode(', ', $application->adviser_email) : [];
                    }
                    
                    $hasAdvisers = count($adviserNames) > 0;
                ?>
                
                <?php if(!$hasAdvisers): ?>
                <div class="alert alert-danger">
                    <h6><i class="fas fa-exclamation-triangle"></i> No Advisers Found</h6>
                    <p><strong>This application has no proposed advisers!</strong></p>
                    <p>The organization needs to have submitted at least one proposed adviser. Please check the application details or contact the organization to provide adviser information.</p>
                </div>
                <?php endif; ?>
                
                <div class="proposed-advisers">
                    <?php $__currentLoopData = $adviserNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $adviserName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="adviser-option">
                        <label class="adviser-radio-label">
                            <input type="radio" name="selected_adviser" value="<?php echo e($index + 1); ?>" required>
                            <div class="adviser-card">
                                <div class="adviser-header">
                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                    <div class="adviser-info">
                                        <h6 class="mb-0"><?php echo e($adviserName); ?></h6>
                                        <small class="text-muted"><?php echo e($adviserDepartments[$index] ?? 'Department not specified'); ?></small>
                                    </div>
                                </div>
                                <?php if(isset($adviserEmails[$index]) && !empty($adviserEmails[$index])): ?>
                                <div class="adviser-email">
                                    <i class="fas fa-envelope text-muted"></i>
                                    <?php echo e($adviserEmails[$index]); ?>

                                </div>
                                <?php endif; ?>
                            </div>
                        </label>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <div id="adviserSelectionError" class="alert alert-danger mt-3" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i> Please select an adviser to continue.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="proceedToConfirmation()">
                    <i class="fas fa-arrow-right"></i> Continue
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Step 2: Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="confirmationModalLabel">
                    <i class="fas fa-exclamation-triangle"></i> Confirm Final Approval
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="confirmation-content">
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-info-circle"></i> Important Notice</h6>
                        <p>You are about to give <strong>FINAL APPROVAL</strong> to this organization application. This action will:</p>
                        <ul>
                            <li>Create user accounts for the organization</li>
                            <li>Send login credentials to their email</li>
                            <li>Grant them access to the OrgSync+ system</li>
                            <li>Complete the approval process</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <label for="cdNotesConfirm">Campus Director Notes (Optional)</label>
                        <textarea class="form-control" id="cdNotesConfirm" name="cd_comments" rows="3" 
                                  placeholder="Add any notes about your decision..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="finalApprovalNotesConfirm">Final Approval Comments</label>
                        <textarea class="form-control" id="finalApprovalNotesConfirm" name="final_approval_notes" rows="3"
                                  placeholder="Comments for the organization about the final approval..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-warning" onclick="proceedToPinVerification()">
                    <i class="fas fa-arrow-right"></i> Proceed to PIN Verification
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Step 2: PIN Verification Modal -->
<div class="modal fade" id="pinVerificationModal" tabindex="-1" role="dialog" aria-labelledby="pinVerificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="pinVerificationModalLabel">
                    <i class="fas fa-lock"></i> PIN Verification Required
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="pin-verification-content">
                    <div class="security-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-danger"></i>
                    </div>
                    
                    <h6 class="mb-3">Enter your Campus Director PIN</h6>
                    <p class="text-muted mb-4">Please enter your secure PIN to authorize this final approval.</p>
                    
                    <div class="pin-input-container">
                        <div class="pin-input-group">
                            <input type="password" class="form-control pin-input" id="pin1" maxlength="1" pattern="[0-9]">
                            <input type="password" class="form-control pin-input" id="pin2" maxlength="1" pattern="[0-9]">
                            <input type="password" class="form-control pin-input" id="pin3" maxlength="1" pattern="[0-9]">
                            <input type="password" class="form-control pin-input" id="pin4" maxlength="1" pattern="[0-9]">
                            <input type="password" class="form-control pin-input" id="pin5" maxlength="1" pattern="[0-9]">
                            <input type="password" class="form-control pin-input" id="pin6" maxlength="1" pattern="[0-9]">
                        </div>
                        <small class="form-text text-muted mt-2">Enter your 6-digit secure PIN</small>
                    </div>
                    
                    <div class="pin-error mt-3" id="pinError" style="display: none;">
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <span id="pinErrorMessage">Invalid PIN. Please try again.</span>
                        </div>
                    </div>
                    
                    <div class="pin-attempts mt-2" id="pinAttempts" style="display: none;">
                        <small class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Attempts remaining: <span id="attemptsLeft">3</span>
                        </small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cancelPinVerification()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="button" class="btn btn-danger" id="verifyPinBtn" onclick="verifyPinAndApprove()">
                    <i class="fas fa-check-circle"></i> Verify & Approve
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Legacy Approval Modal (keeping for backward compatibility) -->
<div class="modal fade" id="approvalModal" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Final Approval
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="approvalForm">
                    <div class="form-group">
                        <label for="cdNotes">Campus Director Notes (Optional)</label>
                        <textarea class="form-control" id="cdNotes" name="cd_comments" rows="3" 
                                  placeholder="Add any notes about your decision..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="finalApprovalNotes">Final Approval Comments</label>
                        <textarea class="form-control" id="finalApprovalNotes" name="final_approval_notes" rows="3"
                                  placeholder="Comments for the organization about the final approval..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" onclick="submitApproval()" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Grant Final Approval
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle"></i> Reject Application
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="rejectionForm">
                    <div class="form-group">
                        <label for="rejectionCdNotes">Campus Director Notes <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejectionCdNotes" name="cd_comments" rows="3" required
                                  placeholder="Internal notes about this rejection..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="rejectionReason">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejectionReason" name="rejection_reason" rows="4" required
                                  placeholder="Detailed reason for rejection that will be shared with the organization..."></textarea>
                        <small class="form-text text-muted">This reason will be sent to the organization.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" onclick="submitRejection()" class="btn btn-danger">
                    <i class="fas fa-times-circle"></i> Reject Application
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Revision Modal -->
<div class="modal fade" id="revisionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit"></i> Request Revision
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="revisionForm">
                    <div class="form-group">
                        <label for="revisionCdNotes">Campus Director Notes <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="revisionCdNotes" name="cd_comments" rows="3" required
                                  placeholder="Internal notes about this revision request..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="revisionNotes">Revision Instructions <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="revisionNotes" name="internal_notes" rows="4" required
                                  placeholder="Detailed instructions for what needs to be revised..."></textarea>
                        <small class="form-text text-muted">These instructions will be sent to the organization.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" onclick="submitRevision()" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Request Revision
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --primary: #0a567f;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
}

/* Modal z-index fixes */
.modal {
    z-index: 1050 !important;
}

.modal-backdrop {
    z-index: 1040 !important;
}

#pinVerificationModal {
    z-index: 1060 !important;
}

#pinVerificationModal .modal-dialog {
    z-index: 1070 !important;
    position: relative;
}

#pinVerificationModal .modal-content {
    z-index: 1080 !important;
    position: relative;
    background: white !important;
}

/* Rejection and Revision Modal fixes */
#rejectionModal {
    z-index: 1060 !important;
}

#rejectionModal .modal-dialog {
    z-index: 1070 !important;
    position: relative;
}

#rejectionModal .modal-content {
    z-index: 1080 !important;
    position: relative;
    background: white !important;
}

#revisionModal {
    z-index: 1060 !important;
}

#revisionModal .modal-dialog {
    z-index: 1070 !important;
    position: relative;
}

#revisionModal .modal-content {
    z-index: 1080 !important;
    position: relative;
    background: white !important;
}

/* Confirmation Modal fixes */
#confirmationModal {
    z-index: 1060 !important;
}

#confirmationModal .modal-dialog {
    z-index: 1070 !important;
    position: relative;
}

#confirmationModal .modal-content {
    z-index: 1080 !important;
    position: relative;
    background: white !important;
}

/* Adviser Selection Modal */
#adviserSelectionModal {
    z-index: 1050 !important;
}

#adviserSelectionModal .modal-dialog {
    z-index: 1060 !important;
    position: relative;
}

#adviserSelectionModal .modal-content {
    z-index: 1070 !important;
    position: relative;
    background: white !important;
}

.proposed-advisers {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.adviser-option {
    width: 100%;
}

.adviser-radio-label {
    display: block;
    cursor: pointer;
    margin-bottom: 0;
    position: relative;
}

.adviser-radio-label input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.adviser-card {
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s ease;
    background: #f8f9fa;
    position: relative;
}

.adviser-card::before {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 24px;
    height: 24px;
    border: 2px solid #ccc;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.adviser-card::after {
    content: '';
    position: absolute;
    top: 21px;
    right: 21px;
    width: 12px;
    height: 12px;
    background: #007bff;
    border-radius: 50%;
    opacity: 0;
    transition: all 0.3s ease;
}

.adviser-radio-label input[type="radio"]:checked + .adviser-card {
    border-color: #007bff;
    background: #e7f3ff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.adviser-radio-label input[type="radio"]:checked + .adviser-card::before {
    border-color: #007bff;
}

.adviser-radio-label input[type="radio"]:checked + .adviser-card::after {
    opacity: 1;
}

.adviser-card:hover {
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.adviser-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 10px;
}

.adviser-info h6 {
    font-weight: 600;
    color: #333;
}

.adviser-info small {
    font-size: 13px;
}

.adviser-email {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #666;
}

/* Breadcrumb */
.breadcrumb-nav {
    margin: 0 20px 20px 270px;
    padding: 15px 0;
}

.breadcrumb {
    background: white;
    border-radius: 8px;
    padding: 12px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 0;
}

.breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
}

/* Application Header */
.application-header {
    background: linear-gradient(135deg, #002b5c 0%, #1177bb 100%);
    color: white;
    padding: 30px;
    margin: 0 20px 30px 270px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.org-info h1 {
    margin: 0 0 15px 0;
    font-size: 28px;
    font-weight: 700;
}

.org-details {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    opacity: 0.95;
}

.status-badges {
    text-align: right;
}

/* Content Section */
.content-section {
    background: white;
    border-radius: 12px;
    margin: 0 20px 30px 270px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

/* Tabs */
.review-tabs {
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    margin: 0;
    padding: 0 30px;
}

.review-tabs .nav-link {
    border: none;
    padding: 15px 25px;
    color: #6c757d;
    font-weight: 500;
    border-radius: 0;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
}

.review-tabs .nav-link:hover {
    background: rgba(255,255,255,0.5);
    color: var(--primary);
}

.review-tabs .nav-link.active {
    background: white;
    color: var(--primary);
    border-bottom-color: var(--primary);
}

.tab-content {
    padding: 30px;
}

/* Details Grid */
.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.detail-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 25px;
}

.detail-card h4 {
    color: var(--primary);
    margin: 0 0 20px 0;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.detail-row {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.detail-row strong {
    color: #495057;
    font-weight: 600;
    margin-bottom: 5px;
    font-size: 14px;
}

.detail-row span {
    color: #6c757d;
    font-size: 14px;
}

.description-text {
    color: #6c757d;
    line-height: 1.6;
    margin: 0;
}

.priority-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Documents Grid */
.documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.document-card {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 20px;
    transition: box-shadow 0.2s;
}

.document-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.doc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.doc-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.doc-info i {
    font-size: 20px;
    color: var(--primary);
}

.doc-info h5 {
    margin: 0;
    color: #495057;
    font-size: 16px;
}

.doc-description {
    margin: 5px 0 0 0;
    color: #6c757d;
    font-size: 12px;
    font-style: italic;
}

.doc-actions {
    text-align: center;
}

.doc-missing {
    text-align: center;
    padding: 20px 0;
}

/* Review Section */
.review-section {
    max-width: 800px;
}

.review-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 25px;
}

.review-status {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.review-notes h6 {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 10px;
}

.notes-content {
    background: white;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    line-height: 1.6;
}

/* Decision Section */
.decision-section {
    max-width: 800px;
}

.decision-actions {
    text-align: center;
    padding: 40px 0;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.action-buttons .btn {
    padding: 15px 30px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    min-width: 180px;
}

.decision-made {
    max-width: 600px;
}

.notes-display {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    line-height: 1.6;
    margin-top: 10px;
}

/* Badge Styles */
.badge {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.badge-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}

.badge-warning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
}

.badge-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
}

.badge-danger {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
}

.badge-secondary {
    background: linear-gradient(135deg, #e2e3e5, #d6d8db);
    color: #383d41;
}

/* Modal Improvements */
.modal-header {
    border-bottom: 2px solid rgba(255,255,255,0.1);
}

.modal-title {
    font-weight: 600;
}

.form-group label {
    font-weight: 600;
    color: #495057;
}

.form-control {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: border-color 0.2s;
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.1rem rgba(10, 86, 127, 0.25);
}

/* Responsive Design */
@media (max-width: 768px) {
    .breadcrumb-nav,
    .application-header,
    .content-section {
        margin-left: 20px;
        margin-right: 20px;
    }
    
    .header-content {
        flex-direction: column;
        gap: 20px;
    }
    
    .org-details {
        flex-direction: column;
        gap: 10px;
    }
    
    .status-badges {
        text-align: left;
    }
    
    .details-grid,
    .documents-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .action-buttons .btn {
        min-width: 200px;
    }
}
/* PIN Verification Styles */
.pin-input-container {
    max-width: 400px;
    margin: 0 auto;
}

.pin-input-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 10px;
}

.pin-input {
    width: 50px;
    height: 60px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    border: 2px solid #ddd;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.2s ease;
}

.pin-input:focus {
    border-color: #dc3545;
    background: white;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    outline: none;
}

.pin-input.is-invalid {
    border-color: #dc3545;
    background: #fff5f5;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.security-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Confirmation Modal Styles */
.confirmation-content .alert ul {
    margin-bottom: 0;
    padding-left: 20px;
}

.confirmation-content .alert li {
    margin-bottom: 5px;
}

/* PIN Modal specific styles */
#pinVerificationModal .modal-content {
    border: 3px solid #dc3545;
    box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3);
}

#pinVerificationModal .modal-header {
    border-bottom: 2px solid rgba(255,255,255,0.2);
}

/* Enhanced button styles */
.btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    border: none;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800, #d39e00);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border: none;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #bd2130);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(220, 53, 69, 0.6);
}

/* Loading state for buttons */
.btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
}

/* Toast notification styles */
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    animation: slideInRight 0.3s ease;
    max-width: 400px;
}

.toast-notification.toast-success {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.toast-notification.toast-error {
    background: linear-gradient(135deg, #dc3545, #fd7e14);
}

.toast-notification.toast-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

/* Final Approval Button Styles */
.final-approval-btn {
    background: linear-gradient(135deg, #4c51bf, #553c9a) !important;
    color: white !important;
    border: none !important;
    box-shadow: 0 4px 15px rgba(76, 81, 191, 0.4) !important;
    transition: all 0.3s ease !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    padding: 15px 30px !important;
    font-size: 16px !important;
    border-radius: 8px !important;
    position: relative !important;
    overflow: hidden !important;
}

.final-approval-btn:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.final-approval-btn:hover:before {
    left: 100%;
}

.final-approval-btn:hover {
    background: linear-gradient(135deg, #553c9a, #6b46c1) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(76, 81, 191, 0.6) !important;
}

.final-approval-btn:active {
    transform: translateY(0) !important;
}

.final-approval-btn i {
    margin-right: 10px;
    font-size: 18px;
}

/* Responsive PIN input */
@media (max-width: 576px) {
    .pin-input {
        width: 40px;
        height: 50px;
        font-size: 20px;
    }
    
    .pin-input-group {
        gap: 8px;
    }
    
    .final-approval-btn {
        padding: 12px 20px !important;
        font-size: 14px !important;
    }
}

</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function updatePriority() {
    const newPriority = $('#prioritySelect').val();
    
    $.post('<?php echo e(route("cd.approvals.priority", $application->id)); ?>', {
        _token: '<?php echo e(csrf_token()); ?>',
        priority_level: newPriority
    })
    .done(function(response) {
        if (response.success) {
            showToast('Priority updated successfully', 'success');
        }
    })
    .fail(function() {
        showToast('Failed to update priority', 'error');
    });
}

// PIN verification variables
let pinAttempts = 3;
let currentCdNotes = '';
let currentFinalApprovalNotes = '';
let selectedAdviserIndex = null;

function showApprovalModal() {
    console.log('showApprovalModal() called - showing adviser selection modal first');
    
    // Clean up any existing modals
    $('.modal').modal('hide');
    
    // Show the modal using Bootstrap's native modal API
    setTimeout(() => {
        $('#adviserSelectionModal').modal({
            backdrop: 'static',  // Prevent closing by clicking backdrop
            keyboard: false,      // Prevent closing with ESC key
            show: true
        });
    }, 200);
}

function proceedToConfirmation() {
    console.log('proceedToConfirmation() called');
    
    // Check if an adviser is selected - try multiple methods
    const selectedRadio = document.querySelector('input[name="selected_adviser"]:checked');
    const allRadios = document.querySelectorAll('input[name="selected_adviser"]');
    
    console.log('Total radio buttons found:', allRadios.length);
    console.log('Selected radio:', selectedRadio);
    
    // Debug: log all radio states
    allRadios.forEach((radio, index) => {
        console.log(`Radio ${index + 1}: value=${radio.value}, checked=${radio.checked}`);
    });
    
    if (!selectedRadio) {
        console.log('No adviser selected - showing error');
        $('#adviserSelectionError').show();
        return;
    }
    
    selectedAdviserIndex = selectedRadio.value;
    console.log('✓ Selected adviser index SET TO:', selectedAdviserIndex);
    console.log('✓ Type:', typeof selectedAdviserIndex);
    console.log('✓ Value persisted in variable:', selectedAdviserIndex);
    
    // Hide error and close adviser selection modal
    $('#adviserSelectionError').hide();
    $('#adviserSelectionModal').modal('hide');
    
    // Show confirmation modal (step 2 of 3)
    setTimeout(() => {
        console.log('Opening confirmation modal...');
        $('#confirmationModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('#cdNotesConfirm').focus();
    }, 300);
}

function proceedToPinVerification() {
    console.log('proceedToPinVerification() called');
    
    // Store the form data
    currentCdNotes = $('#cdNotesConfirm').val();
    currentFinalApprovalNotes = $('#finalApprovalNotesConfirm').val();
    
    console.log('CD Notes:', currentCdNotes);
    console.log('Final Approval Notes:', currentFinalApprovalNotes);
    
    // Hide confirmation modal and show PIN modal
    console.log('Hiding confirmation modal...');
    $('#confirmationModal').modal('hide');
    
    setTimeout(() => {
        console.log('Showing PIN verification modal...');
        $('#pinVerificationModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('#pin1').focus();
    }, 300);
}

function cancelPinVerification() {
    // Go back to confirmation modal
    $('#pinVerificationModal').modal('hide');
    
    setTimeout(() => {
        $('#confirmationModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    }, 300);
}

function verifyPinAndApprove() {
    const pin = getPinValue();
    
    if (!pin || pin.length !== 6) {
        showPinError('Please enter a complete 6-digit PIN');
        return;
    }
    
    // Validate PIN format (numbers only)
    if (!/^\d{6}$/.test(pin)) {
        showPinError('PIN must contain only numbers');
        return;
    }
    
    // Show loading state
    $('#verifyPinBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Verifying...');
    
    // Verify PIN with backend
    $.ajax({
        url: '/cd/verify-pin',
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            pin: pin
        },
        success: function(response) {
            if (response.success) {
                // PIN verified, proceed with approval
                finalizeApproval();
            } else {
                handlePinError(response.message || 'Invalid PIN');
            }
        },
        error: function(xhr) {
            console.error('PIN verification error:', xhr);
            handlePinError('PIN verification failed. Please try again.');
        },
        complete: function() {
            $('#verifyPinBtn').prop('disabled', false).html('<i class="fas fa-check-circle"></i> Verify & Approve');
        }
    });
}

function getPinValue() {
    let pin = '';
    for (let i = 1; i <= 6; i++) {
        pin += $('#pin' + i).val();
    }
    return pin;
}

function showPinError(message) {
    $('#pinErrorMessage').text(message);
    $('#pinError').show();
    
    // Clear PIN inputs
    $('.pin-input').val('').removeClass('is-invalid');
    $('#pin1').focus();
    
    // Hide error after 5 seconds
    setTimeout(() => {
        $('#pinError').hide();
    }, 5000);
}

function handlePinError(message) {
    pinAttempts--;
    
    if (pinAttempts <= 0) {
        // Lock out after 3 failed attempts
        $('#pinError').show();
        $('#pinErrorMessage').text('Too many failed attempts. Please contact system administrator.');
        $('#verifyPinBtn').prop('disabled', true);
        $('.pin-input').prop('disabled', true);
        
        // Auto-close modal after 3 seconds
        setTimeout(() => {
            $('#pinVerificationModal').modal('hide');
            showToast('PIN verification locked due to multiple failed attempts.', 'error');
        }, 3000);
    } else {
        showPinError(message);
        $('#pinAttempts').show();
        $('#attemptsLeft').text(pinAttempts);
    }
}

function finalizeApproval() {
    // Close PIN modal
    $('#pinVerificationModal').modal('hide');
    
    // Show success and process approval
    showToast('PIN verified successfully! Processing final approval...', 'success');
    
    // Call the final approval function instead of standard approval
    finalApproveForFullAccess();
}

// PIN input handling
$(document).ready(function() {
    // Add modal event listeners for state cleanup
    $('#adviserSelectionModal').on('hidden.bs.modal', function(e) {
        console.log('Adviser selection modal closed');
        console.log('Current selectedAdviserIndex before cleanup:', selectedAdviserIndex);
        
        // Only reset if we're actually canceling (not proceeding to next step)
        // Check if confirmation modal is about to open
        const isProgressing = selectedAdviserIndex !== null;
        
        if (!isProgressing) {
            console.log('Resetting selection (user canceled)');
            $('input[name="selected_adviser"]').prop('checked', false);
            $('#adviserSelectionError').hide();
            selectedAdviserIndex = null;
        } else {
            console.log('Keeping selection (user is progressing):', selectedAdviserIndex);
        }
    });
    
    $('#confirmationModal').on('hidden.bs.modal', function() {
        console.log('Confirmation modal closed');
        // Clear form fields
        $('#cdNotesConfirm').val('');
        $('#finalApprovalNotesConfirm').val('');
    });
    
    // Handle adviser card clicks to ensure radio button selection
    $('.adviser-radio-label').on('click', function(e) {
        const radio = $(this).find('input[type="radio"]');
        radio.prop('checked', true);
        console.log('Adviser selected:', radio.val());
        $('#adviserSelectionError').hide();
        
        // Visual feedback - remove checked style from all cards
        $('.adviser-card').removeClass('selected');
        // Add checked style to this card
        $(this).find('.adviser-card').addClass('selected');
    });
    
    // Handle direct radio button clicks
    $('input[name="selected_adviser"]').on('change', function() {
        console.log('Radio changed to:', $(this).val());
        $('#adviserSelectionError').hide();
        
        // Update visual state
        $('.adviser-card').removeClass('selected');
        $(this).siblings('.adviser-card').addClass('selected');
    });
    
    // Handle PIN input navigation
    $('.pin-input').on('input', function() {
        const current = $(this);
        const currentIndex = $('.pin-input').index(current);
        
        // Move to next input if digit entered
        if (current.val().length === 1 && currentIndex < 5) {
            $('.pin-input').eq(currentIndex + 1).focus();
        }
        
        // Clear error state when user starts typing
        $('#pinError').hide();
        current.removeClass('is-invalid');
    });
    
    // Handle backspace
    $('.pin-input').on('keydown', function(e) {
        const current = $(this);
        const currentIndex = $('.pin-input').index(current);
        
        if (e.key === 'Backspace') {
            if (current.val() === '' && currentIndex > 0) {
                // Move to previous input if current is empty
                $('.pin-input').eq(currentIndex - 1).focus();
            } else {
                // Clear current input
                current.val('');
            }
        }
    });
    
    // Handle Enter key in PIN inputs
    $('.pin-input').on('keypress', function(e) {
        if (e.key === 'Enter') {
            verifyPinAndApprove();
        }
    });
    
    // Reset PIN modal when it's shown
    $('#pinVerificationModal').on('shown.bs.modal', function() {
        pinAttempts = 3;
        $('.pin-input').val('').prop('disabled', false).removeClass('is-invalid');
        $('#verifyPinBtn').prop('disabled', false);
        $('#pinError, #pinAttempts').hide();
        $('#pin1').focus();
    });
});

function showRejectionModal() {
    console.log('showRejectionModal() called');
    
    // Ensure any existing modals are hidden first
    $('.modal').modal('hide');
    
    // Small delay to ensure clean modal state
    setTimeout(() => {
        $('#rejectionModal').modal({
            backdrop: true,
            keyboard: true,
            focus: true,
            show: true
        });
        
        // Focus on first textarea after modal is shown
        $('#rejectionModal').on('shown.bs.modal', function () {
            $('#rejectionCdNotes').focus();
        });
    }, 200);
}

function showRevisionModal() {
    console.log('showRevisionModal() called');
    
    // Ensure any existing modals are hidden first
    $('.modal').modal('hide');
    
    // Small delay to ensure clean modal state
    setTimeout(() => {
        $('#revisionModal').modal({
            backdrop: true,
            keyboard: true,
            focus: true,
            show: true
        });
        
        // Focus on first textarea after modal is shown
        $('#revisionModal').on('shown.bs.modal', function () {
            $('#revisionCdNotes').focus();
        });
    }, 200);
}

function submitApproval() {
    const formData = {
        _token: '<?php echo e(csrf_token()); ?>',
        cd_comments: $('#cdNotes').val(),
        final_approval_notes: $('#finalApprovalNotes').val()
    };
    
    $.post('<?php echo e(route("cd.approvals.approve", $application->id)); ?>', formData)
    .done(function(response) {
        if (response.success) {
            $('#approvalModal').modal('hide');
            showToast(response.message, 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        }
    })
    .fail(function() {
        showToast('Failed to approve application', 'error');
    });
}

function submitRejection() {
    console.log('submitRejection() called');
    
    const cdNotes = $('#rejectionCdNotes').val().trim();
    const rejectionReason = $('#rejectionReason').val().trim();
    
    console.log('CD Notes:', cdNotes);
    console.log('Rejection Reason:', rejectionReason);
    
    if (!cdNotes || !rejectionReason) {
        console.log('Validation failed - missing required fields');
        showToast('Please fill in all required fields', 'error');
        return;
    }
    
    console.log('Sending rejection request...');
    
    const formData = {
        _token: '<?php echo e(csrf_token()); ?>',
        cd_comments: cdNotes,
        rejection_reason: rejectionReason
    };
    
    // Disable button to prevent double submission
    $('button[onclick="submitRejection()"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.post('<?php echo e(route("cd.approvals.reject", $application->id)); ?>', formData)
    .done(function(response) {
        console.log('Rejection response:', response);
        if (response.success) {
            $('#rejectionModal').modal('hide');
            showToast(response.message, 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showToast(response.message || 'Failed to reject application', 'error');
        }
    })
    .fail(function(xhr, status, error) {
        console.error('Rejection failed:', xhr, status, error);
        showToast('Failed to reject application', 'error');
    })
    .always(function() {
        // Re-enable button
        $('button[onclick="submitRejection()"]').prop('disabled', false).html('<i class="fas fa-times-circle"></i> Reject Application');
    });
}

function submitRevision() {
    console.log('submitRevision() called');
    
    const cdNotes = $('#revisionCdNotes').val().trim();
    const revisionNotes = $('#revisionNotes').val().trim();
    
    console.log('CD Notes:', cdNotes);
    console.log('Revision Notes:', revisionNotes);
    
    if (!cdNotes || !revisionNotes) {
        console.log('Validation failed - missing required fields');
        showToast('Please fill in all required fields', 'error');
        return;
    }
    
    console.log('Sending revision request...');
    
    const formData = {
        _token: '<?php echo e(csrf_token()); ?>',
        cd_comments: cdNotes,
        internal_notes: revisionNotes
    };
    
    // Disable button to prevent double submission
    $('button[onclick="submitRevision()"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.post('<?php echo e(route("cd.approvals.revision", $application->id)); ?>', formData)
    .done(function(response) {
        console.log('Revision response:', response);
        if (response.success) {
            $('#revisionModal').modal('hide');
            showToast(response.message, 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showToast(response.message || 'Failed to request revision', 'error');
        }
    })
    .fail(function(xhr, status, error) {
        console.error('Revision failed:', xhr, status, error);
        showToast('Failed to request revision', 'error');
    })
    .always(function() {
        // Re-enable button
        $('button[onclick="submitRevision()"]').prop('disabled', false).html('<i class="fas fa-edit"></i> Request Revision');
    });
}

// Campus Director Final Approval - Select Adviser & Grant full OrgSync+ access
function finalApproveForFullAccess() {
    // This function is now called from finalizeApproval() after PIN verification
    // It sends to the final-approve endpoint instead of the standard approval endpoint
    
    console.log('finalApproveForFullAccess() called');
    console.log('selectedAdviserIndex value:', selectedAdviserIndex);
    console.log('Type of selectedAdviserIndex:', typeof selectedAdviserIndex);
    
    if (!selectedAdviserIndex || selectedAdviserIndex === null || selectedAdviserIndex === 'null') {
        console.error('No adviser selected! selectedAdviserIndex is:', selectedAdviserIndex);
        showToast('Error: No adviser selected. Please start the approval process again.', 'error');
        return;
    }
    
    console.log('Proceeding with selected adviser:', selectedAdviserIndex);
    
    fetch(`/cd/approvals/<?php echo e($application->id); ?>/final-approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            comments: currentCdNotes,
            final_approval_notes: currentFinalApprovalNotes,
            pin_verified: 1,
            selected_adviser_number: selectedAdviserIndex
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('🏆 Approved! Organization is now FULLY ACCREDITED with complete OrgSync+ access!', 'success');
            setTimeout(() => {
                location.reload(); // Reload to show completion status
            }, 2000);
        } else {
            showToast('Error: ' + (data.message || 'Failed to grant final approval'), 'error');
        }
    })
    .catch(error => {
        console.error('Final approval error:', error);
        showToast('Network error occurred during final approval. Please try again.', 'error');
    });
}

// Toast notification system
function showToast(message, type = 'success') {
    const toast = $(`
        <div class="toast-notification toast-${type}" style="
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 300px;
        ">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
            <span>${message}</span>
        </div>
    `);
    
    $('body').append(toast);
    
    setTimeout(() => {
        toast.css({
            opacity: 1,
            transform: 'translateX(0)'
        });
    }, 100);
    
    setTimeout(() => {
        toast.css({
            opacity: 0,
            transform: 'translateX(100%)'
        });
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
async function openPreview(url, title) {
    // set title and initial UI
    $('#documentPreviewTitle').text(title || 'Document Preview');
    $('#documentPreviewBody').html('<div class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Loading preview...</div>');
    // set download link (original file without inline param)
    const downloadHref = url.replace('?inline=1','');
    $('#documentPreviewDownload').attr('href', downloadHref);

    // fetch the file so we can handle 404s cleanly and create an object URL
    try {
        const resp = await fetch(url, { credentials: 'same-origin' });

        if (!resp.ok) {
            // show friendly error inside modal instead of loading parent HTML
            const text = await resp.text().catch(() => 'Document not available');
            $('#documentPreviewBody').html(`<div class="alert alert-warning" role="alert">${text}</div>`);
            $('#documentPreviewModal').modal('show');
            return;
        }

        const contentType = resp.headers.get('Content-Type') || '';
        const blob = await resp.blob();
        const objectUrl = URL.createObjectURL(blob);

        // remember to revoke when modal is closed
        $('#documentPreviewModal').data('previewObjectUrl', objectUrl);

        let contentHtml = '';
        if (contentType.includes('pdf') || downloadHref.toLowerCase().endsWith('.pdf')) {
            contentHtml = `<iframe src="${objectUrl}" style="width:100%;height:100%;border:0;" allowfullscreen></iframe>`;
        } else if (contentType.startsWith('image/') || /\.(png|jpe?g|gif|bmp|webp)$/i.test(downloadHref)) {
            contentHtml = `<div style="text-align:center;height:100%;display:flex;align-items:center;justify-content:center;background:#f5f5f5;"><img src="${objectUrl}" alt="${title}" style="max-width:100%;max-height:100%;object-fit:contain;" /></div>`;
        } else {
            // fallback to iframe for other types
            contentHtml = `<iframe src="${objectUrl}" style="width:100%;height:100%;border:0;" allowfullscreen></iframe>`;
        }

        $('#documentPreviewBody').html(contentHtml);
        $('#documentPreviewModal').modal('show');

    } catch (err) {
        console.error('Preview error', err);
        $('#documentPreviewBody').html('<div class="alert alert-danger">Failed to load preview. Please try downloading the file.</div>');
        $('#documentPreviewModal').modal('show');
    }
}

// Ensure modal content is cleared on hide to free memory and revoke object URL
$('#documentPreviewModal').on('hidden.bs.modal', function () {
    const obj = $(this).data('previewObjectUrl');
    if (obj) {
        URL.revokeObjectURL(obj);
        $(this).removeData('previewObjectUrl');
    }
    $('#documentPreviewBody').html('<div class="text-center text-muted">Preview closed</div>');
    $('#documentPreviewTitle').text('Document Preview');
    $('#documentPreviewDownload').attr('href', '#');
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/cd/approvals/show.blade.php ENDPATH**/ ?>