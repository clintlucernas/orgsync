

<?php $__env->startSection('title', 'Events Hub | OrgSync+'); ?>

<?php
    $dashboardTitle = 'Dashboard';
    if (in_array($userRole ?? '', ['sas', 'admin'])) {
        $dashboardTitle = 'SAS Dashboard';
    } elseif (in_array($userRole ?? '', ['organization_full', 'organization_limited', 'organization'])) {
        $dashboardTitle = 'Student Organization Dashboard';
    } elseif (in_array($userRole ?? '', ['dean', 'college_dean'])) {
        $dashboardTitle = 'College Dean Dashboard';
    } elseif (in_array($userRole ?? '', ['director', 'campus_director'])) {
        $dashboardTitle = 'Campus Director Dashboard';
    } elseif ($userRole === 'adviser') {
        $dashboardTitle = 'Adviser Dashboard';
    }
?>

<?php $__env->startSection('dashboard-title', $dashboardTitle); ?>

<?php $__env->startSection('sidebar'); ?>
    <?php if(in_array($userRole ?? '', ['sas', 'admin'])): ?>
        <?php echo $__env->make('partials.sas-admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif(in_array($userRole ?? '', ['organization_full', 'organization_limited', 'organization'])): ?>
        <?php echo $__env->make('partials.student-organization-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif(in_array($userRole ?? '', ['dean', 'college_dean'])): ?>
        <?php echo $__env->make('partials.dean-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif(in_array($userRole ?? '', ['director', 'campus_director'])): ?>
        <?php echo $__env->make('partials.director-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($userRole === 'adviser'): ?>
        <?php echo $__env->make('partials.adviser-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
        <?php echo $__env->make('partials.sas-admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('head'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style>
/* Ensure consistent layout across all dashboards */
.dashboard-content {
    width: 100%;
    max-width: 100%;
}

.content-section.full-width {
    margin: 0;
    padding: 30px;
    width: 100%;
    max-width: 100%;
}

.events-hub-container {
    padding: 0;
    width: 100%;
    max-width: 100%;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: #007bff;
    margin-bottom: 25px;
}

/* Horizontal Filter Bar */
.filters-bar {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    border: 1px solid #dee2e6;
}

.filters-row {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-item label {
    font-size: 14px;
    color: #495057;
    white-space: nowrap;
    margin: 0;
}

.filter-item select,
.filter-item input[type="date"],
.filter-item input[type="text"] {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
    background: white;
}

.filter-item select {
    min-width: 150px;
}

.filter-item input[type="text"] {
    min-width: 250px;
}

.filter-item input[type="date"] {
    min-width: 140px;
}

.filter-checkbox {
    display: flex;
    align-items: center;
    gap: 6px;
}

.filter-checkbox input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.filter-checkbox label {
    font-size: 14px;
    color: #495057;
    cursor: pointer;
    margin: 0;
}

/* Events List */
.events-list {
    background: white;
}

.event-item {
    padding: 20px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    transition: background 0.2s;
}

.event-item:hover {
    background: #f8f9fa;
}

.event-item:last-child {
    border-bottom: none;
}

.event-content {
    flex: 1;
}

.event-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #007bff;
    margin: 0 0 10px 0;
    cursor: pointer;
}

.event-title:hover {
    text-decoration: underline;
}

.event-description {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 10px;
    line-height: 1.5;
}

.event-info {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 8px;
}

.event-date {
    font-size: 13px;
    color: #495057;
}

.event-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    min-width: 120px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    white-space: nowrap;
}

.status-badge.completed {
    background: #28a745;
    color: white;
}

.status-badge.ongoing {
    background: #007bff;
    color: white;
}

.status-badge.upcoming {
    background: #ffc107;
    color: #212529;
}

.btn-view {
    background: #007bff;
    color: white;
    padding: 8px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}

.btn-view:hover {
    background: #0056b3;
    color: white;
    text-decoration: none;
}

.no-events {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.no-events i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

.pagination-wrapper {
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

@media (max-width: 768px) {
    .filters-row {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-item {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-item select,
    .filter-item input {
        width: 100%;
        min-width: 100%;
    }
    
    .event-item {
        flex-direction: column;
    }
    
    .event-actions {
        flex-direction: row;
        width: 100%;
        justify-content: space-between;
        align-items: center;
    }
}
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    background: #ffffff;
    color: #333;
    transition: all 0.3s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.filter-group select:hover,
.filter-group input:hover {
    border-color: #adb5bd;
}

.filter-group select:focus,
.filter-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    background: #ffffff;
}

.filter-group select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 10px center;
    background-repeat: no-repeat;
    background-size: 20px;
    padding-right: 38px;
}

.date-range-wrapper {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 20px;
}

.date-input-group {
    display: flex;
    flex-direction: column;
}

.date-input-group label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.date-input-group input {
    padding: 11px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
    color: #334155;
    transition: all 0.2s ease;
    font-family: inherit;
}

.date-input-group input:hover {
    border-color: #cbd5e0;
    background: #f8fafc;
}

.date-input-group input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    background: #ffffff;
}

@media (max-width: 768px) {
    .date-range-wrapper {
        grid-template-columns: 1fr;
    }
}

.checkboxes-row {
    display: flex;
    gap: 28px;
    flex-wrap: wrap;
    padding-top: 18px;
    margin-top: 18px;
    border-top: 1.5px solid #e2e8f0;
}

.checkbox-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkbox-wrapper input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #3b82f6;
}

.checkbox-wrapper label {
    font-size: 14px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
    margin: 0;
    user-select: none;
}

.events-content {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
}

.events-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card .stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-card .stat-content h4 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    color: #002b5c;
}

.stat-card .stat-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.event-row {
    padding: 25px 30px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 25px;
    transition: all 0.3s ease;
    background: #ffffff;
}

.event-row:last-child {
    border-bottom: none;
}

.event-row:hover {
    background: #f0f8ff;
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.event-info {
    flex: 1;
    min-width: 0;
}

.event-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #007bff;
    margin-bottom: 10px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    line-height: 1.4;
}

.event-name:hover {
    color: #0056b3;
    text-decoration: none;
    transform: translateX(5px);
}

.event-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 14px;
}

.event-details {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 13px;
    margin-bottom: 10px;
}

.event-detail-item {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #64748b;
}

.event-detail-item strong {
    color: #475569;
    font-weight: 600;
}

.event-detail-item i {
    color: #94a3b8;
    margin-right: 2px;
}

.event-date-info {
    font-size: 13px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}

.event-date-info i {
    color: #94a3b8;
}

.event-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 14px;
    min-width: 150px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    transition: all 0.3s ease;
}

.status-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.status-badge.completed {
    background: #d4edda;
    color: #155724;
}

.status-badge.ongoing {
    background: #cce5ff;
    color: #004085;
}

.status-badge.upcoming {
    background: #fff3cd;
    color: #856404;
}

.btn-view-event {
    background: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
}

.btn-view-event::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-view-event:hover {
    background: #0056b3;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 86, 179, 0.4);
}

.btn-view-event:hover::before {
    width: 300px;
    height: 300px;
}

.btn-view-event:active {
    transform: scale(0.95);
}

.no-events-message {
    padding: 60px 40px;
    text-align: center;
    background: #ffffff;
}

.no-events-message i {
    font-size: 64px;
    color: #6c757d;
    margin-bottom: 20px;
    opacity: 0.5;
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.8); }
    to { opacity: 0.5; transform: scale(1); }
}

.no-events-message h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 10px;
}

.no-events-message p {
    font-size: 1rem;
    color: #6c757d;
}

.pagination-wrapper {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}

@media (max-width: 1024px) {
    .event-row {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .event-right {
        flex-direction: row;
        width: 100%;
        justify-content: space-between;
        align-items: center;
    }
}

@media (max-width: 768px) {
    .events-hub-container {
        padding: 20px;
    }
    
    .page-header,
    .filters-container,
    .events-content {
        border-radius: 6px;
    }
    
    .event-row {
        padding: 20px;
    }
    
    .event-details {
        flex-direction: column;
        gap: 10px;
    }
    
    .event-right {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .btn-view-event {
        width: 100%;
        text-align: center;
    }
}

/* Override dashboard-specific styles for consistent Events Hub layout */
.events-hub-wrapper {
    position: relative !important;
    z-index: 1 !important;
}

.events-hub-wrapper .page-title {
    color: #002b5c !important;
    font-size: 24px !important;
    font-weight: 600 !important;
    margin-bottom: 20px !important;
}

.events-hub-wrapper .filters-bar,
.events-hub-wrapper .events-list,
.events-hub-wrapper .pagination-wrapper {
    position: relative !important;
    z-index: 2 !important;
}

/* Modal styles - ensure modal appears above all dashboard elements */
#eventModal {
    z-index: 10500 !important;
}

#eventModal .modal-backdrop {
    z-index: 10499 !important;
}

.modal-backdrop.show {
    z-index: 10499 !important;
    opacity: 0.5 !important;
}

.modal.show {
    z-index: 10500 !important;
}

.modal-dialog {
    z-index: 10501 !important;
}

.modal-content {
    background: white !important;
    border-radius: 8px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
}

.modal-header {
    border-bottom: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-radius: 8px 8px 0 0;
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #002b5c;
}

.modal-body {
    padding: 1.5rem;
    max-height: 70vh;
    overflow-y: auto;
}

.btn-close {
    background: transparent;
    border: none;
    font-size: 1.5rem;
    opacity: 0.5;
    cursor: pointer;
}

.btn-close:hover {
    opacity: 1;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('main-content'); ?>
<!-- Events Hub Section -->
<div class="content-section full-width events-hub-wrapper" style="background: white !important; padding: 30px !important; margin: 20px 20px 20px 220px !important; border-radius: 8px !important; box-shadow: 0 4px 20px rgba(3,10,24,0.08) !important; grid-column: 1 / -1 !important;">
    <div class="events-hub-container">
        <h1 class="page-title">Events Hub</h1>

        <!-- Filters Bar -->
        <div class="filters-bar">
                <form id="filterForm" method="GET" action="<?php echo e(url('/events-hub')); ?>">
                    <div class="filters-row">
                        <div class="filter-item">
                            <select name="college" id="college">
                                <option value="">All Colleges</option>
                                <option value="Unified" <?php echo e(request('college') == 'Unified' ? 'selected' : ''); ?>>Unified</option>
                                <?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($college); ?>" <?php echo e(request('college') == $college ? 'selected' : ''); ?>>
                                        <?php echo e($college); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="filter-item">
                            <select name="status" id="status">
                                <option value="">All Status</option>
                                <option value="upcoming" <?php echo e(request('status') == 'upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                                <option value="ongoing" <?php echo e(request('status') == 'ongoing' ? 'selected' : ''); ?>>Ongoing</option>
                                <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>From:</label>
                            <input type="date" name="date_from" id="date_from" value="<?php echo e(request('date_from')); ?>">
                        </div>

                        <div class="filter-item">
                            <label>To:</label>
                            <input type="date" name="date_to" id="date_to" value="<?php echo e(request('date_to')); ?>">
                        </div>

                        <div class="filter-checkbox">
                            <input type="checkbox" name="igp_only" id="igp_only" value="1" <?php echo e(request('igp_only') ? 'checked' : ''); ?>>
                            <label for="igp_only">IGP Events Only</label>
                        </div>

                        <div class="filter-checkbox">
                            <input type="checkbox" name="sdg_only" id="sdg_only" value="1" <?php echo e(request('sdg_only') ? 'checked' : ''); ?>>
                            <label for="sdg_only">SDG Events Only</label>
                        </div>

                        <div class="filter-item">
                            <select name="sort" id="sort">
                                <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Newest First</option>
                                <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest First</option>
                                <option value="name_asc" <?php echo e(request('sort') == 'name_asc' ? 'selected' : ''); ?>>Name (A-Z)</option>
                                <option value="name_desc" <?php echo e(request('sort') == 'name_desc' ? 'selected' : ''); ?>>Name (Z-A)</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <input type="text" name="search" id="search" placeholder="Search events..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Events List -->
            <?php if($events->count() > 0): ?>
            <div class="events-list">
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="event-item">
                    <div class="event-content">
                        <h2 class="event-title" onclick="viewEvent('<?php echo e($event->event_id); ?>')">
                            <?php echo e($event->event_name); ?>

                        </h2>
                        <p class="event-description">
                            <?php echo e(\Illuminate\Support\Str::limit($event->description, 150)); ?>

                        </p>
                        <div class="event-info">
                            Organization: <?php echo e($event->organization_name); ?> | Location: <?php echo e($event->location); ?>

                            <?php if($event->selected_sdgs && is_array($event->selected_sdgs)): ?>
                                | SDG: SDG<?php echo e(implode(', SDG', $event->selected_sdgs)); ?>

                            <?php endif; ?>
                            <?php if($event->is_igp_event): ?>
                                | IGP: Yes
                            <?php endif; ?>
                        </div>
                        <div class="event-date">
                            Date: <?php echo e($event->start_date->format('Y-m-d')); ?> to <?php echo e($event->end_date->format('Y-m-d')); ?>

                        </div>
                    </div>
                    <div class="event-actions">
                        <span class="status-badge <?php echo e(strtolower($event->event_status)); ?>">
                            <?php echo e($event->event_status); ?>

                        </span>
                        <button class="btn-view" onclick="viewEvent('<?php echo e($event->event_id); ?>')">
                            View
                        </button>
                        <?php if(strtoupper($event->event_status) == 'COMPLETED' && in_array(strtolower($userRole), ['organization', 'organization_full'])): ?>
                        <a href="<?php echo e(route('events.post-reports.create', $event->event_id)); ?>" class="btn-view" style="background: #28a745; text-decoration: none; margin-left: 5px;">
                            Post-Event Report
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <div class="no-events">
                <i class="fas fa-calendar-times"></i>
                <h3>No Events Found</h3>
                <p>No events match your current filters.</p>
            </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if($events->hasPages()): ?>
            <div class="pagination-wrapper">
                <?php echo e($events->links()); ?>

            </div>
            <?php endif; ?>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalTitle">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Auto-submit form on filter change
document.querySelectorAll('#filterForm select, #filterForm input[type="checkbox"]').forEach(element => {
    element.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});

// Submit on date change
document.getElementById('date_from')?.addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});

document.getElementById('date_to')?.addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});

// Search with debounce
let searchTimeout;
document.getElementById('search')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 500);
});

// View event details
function viewEvent(eventId) {
    const modalElement = document.getElementById('eventModal');
    const modal = new bootstrap.Modal(modalElement, {
        backdrop: true,
        keyboard: true,
        focus: true
    });
    const modalBody = document.getElementById('eventModalBody');
    
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    modal.show();
    
    // Ensure modal and backdrop have correct z-index after showing
    setTimeout(() => {
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.style.zIndex = '10499';
        }
        modalElement.style.zIndex = '10500';
    }, 50);
    
    fetch(`/events-hub/${eventId}`)
        .then(response => response.text())
        .then(html => {
            modalBody.innerHTML = html;
        })
        .catch(error => {
            modalBody.innerHTML = '<div class="alert alert-danger">Error loading event details.</div>';
        });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/sas/events-hub/index.blade.php ENDPATH**/ ?>