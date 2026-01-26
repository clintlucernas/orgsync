<!-- Events Hub Partial View - for AJAX loading -->
<div class="events-hub-container">
    <h1 class="page-title" style="font-size: 2rem; font-weight: 700; color: #007bff; margin-bottom: 25px;">
        <i class="fas fa-calendar-alt"></i> Events Hub
    </h1>

    <!-- Filters Bar -->
    <div class="filters-bar" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #dee2e6;">
        <form id="filterForm" method="GET" action="<?php echo e(url('/events-hub')); ?>">
            <input type="hidden" name="ajax" value="1">
            <div class="filters-row" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                <div class="filter-item" style="display: flex; align-items: center; gap: 8px;">
                    <select name="college" id="college" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        <option value="">All Colleges</option>
                        <option value="Unified" <?php echo e(request('college') == 'Unified' ? 'selected' : ''); ?>>Unified</option>
                        <?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($college->college_name); ?>" <?php echo e(request('college') == $college->college_name ? 'selected' : ''); ?>>
                                <?php echo e($college->college_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="filter-item" style="display: flex; align-items: center; gap: 8px;">
                    <select name="status" id="status" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        <option value="">All Status</option>
                        <option value="upcoming" <?php echo e(request('status') == 'upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                        <option value="ongoing" <?php echo e(request('status') == 'ongoing' ? 'selected' : ''); ?>>Ongoing</option>
                        <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                    </select>
                </div>

                <div class="filter-item" style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 14px; color: #495057; white-space: nowrap; margin: 0;">From:</label>
                    <input type="date" name="date_from" id="date_from" value="<?php echo e(request('date_from')); ?>" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                </div>

                <div class="filter-item" style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 14px; color: #495057; white-space: nowrap; margin: 0;">To:</label>
                    <input type="date" name="date_to" id="date_to" value="<?php echo e(request('date_to')); ?>" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                </div>

                <div class="filter-checkbox" style="display: flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="igp_only" id="igp_only" value="1" <?php echo e(request('igp_only') ? 'checked' : ''); ?>>
                    <label for="igp_only" style="font-size: 14px; color: #495057; margin: 0; cursor: pointer;">IGP Events Only</label>
                </div>

                <div class="filter-checkbox" style="display: flex; align-items: center; gap: 6px;">
                    <input type="checkbox" name="sdg_only" id="sdg_only" value="1" <?php echo e(request('sdg_only') ? 'checked' : ''); ?>>
                    <label for="sdg_only" style="font-size: 14px; color: #495057; margin: 0; cursor: pointer;">SDG Events Only</label>
                </div>

                <div class="filter-item" style="display: flex; align-items: center; gap: 8px;">
                    <select name="sort" id="sort" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Newest First</option>
                        <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest First</option>
                    </select>
                </div>

                <div class="filter-item" style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" id="search" placeholder="Search events..." value="<?php echo e(request('search')); ?>" style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                </div>
            </div>
        </form>
    </div>

    <!-- Events List -->
    <?php if($events->count() > 0): ?>
    <div class="events-list" style="background: white;">
        <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="event-item" style="padding: 20px; border-bottom: 1px solid #dee2e6; display: flex; gap: 20px; align-items: flex-start;">
            <div class="event-content" style="flex: 1;">
                <h2 class="event-title" onclick="viewEventInDashboard('<?php echo e($event->event_id); ?>')" style="font-size: 1.25rem; font-weight: 700; color: #007bff; margin: 0 0 10px 0; cursor: pointer;">
                    <?php echo e($event->event_name); ?>

                </h2>
                <p class="event-description" style="font-size: 14px; color: #6c757d; margin-bottom: 10px; line-height: 1.5;">
                    <?php echo e(\Illuminate\Support\Str::limit($event->description, 150)); ?>

                </p>
                <div class="event-info" style="font-size: 13px; color: #6c757d; margin-bottom: 8px;">
                    <i class="fas fa-users"></i> <?php echo e($event->organization_name); ?> | 
                    <i class="fas fa-map-marker-alt"></i> <?php echo e($event->location); ?>

                    <?php if($event->selected_sdgs && is_array($event->selected_sdgs)): ?>
                        | <i class="fas fa-leaf"></i> SDG<?php echo e(implode(', SDG', $event->selected_sdgs)); ?>

                    <?php endif; ?>
                    <?php if($event->is_igp_event): ?>
                        | <span class="badge bg-success">IGP</span>
                    <?php endif; ?>
                </div>
                <div class="event-date" style="font-size: 13px; color: #495057;">
                    <i class="fas fa-calendar"></i> <?php echo e($event->start_date->format('M d, Y')); ?> to <?php echo e($event->end_date->format('M d, Y')); ?>

                </div>
            </div>
            <div class="event-actions" style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px; min-width: 120px;">
                <span class="status-badge" style="padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; text-transform: uppercase;
                    <?php echo e(strtoupper($event->event_status) == 'COMPLETED' ? 'background: #28a745; color: white;' : ''); ?>

                    <?php echo e(strtoupper($event->event_status) == 'ONGOING' ? 'background: #ffc107; color: #333;' : ''); ?>

                    <?php echo e(strtoupper($event->event_status) == 'PENDING' ? 'background: #6c757d; color: white;' : ''); ?>

                    <?php echo e(strtoupper($event->event_status) == 'APPROVED' ? 'background: #17a2b8; color: white;' : ''); ?>">
                    <?php echo e($event->event_status); ?>

                </span>
                <button class="btn btn-primary btn-sm" onclick="viewEventInDashboard('<?php echo e($event->event_id); ?>')">
                    <i class="fas fa-eye"></i> View
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div class="no-events" style="text-align: center; padding: 60px 20px; color: #6c757d;">
        <i class="fas fa-calendar-times" style="font-size: 4rem; color: #dee2e6; margin-bottom: 20px;"></i>
        <h3 style="margin-bottom: 10px;">No Events Found</h3>
        <p>No events match your current filters.</p>
    </div>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if($events->hasPages()): ?>
    <div class="pagination-wrapper" style="margin-top: 30px; display: flex; justify-content: center;">
        <?php echo e($events->appends(request()->query())->links()); ?>

    </div>
    <?php endif; ?>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true" style="z-index: 10500;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalTitle">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

<style>
/* Ensure modal backdrop and modal are on top */
#eventModal {
    z-index: 10500 !important;
}
.modal-backdrop {
    z-index: 10400 !important;
}
</style>

<script>
// Auto-submit form on filter change
document.querySelectorAll('#filterForm select, #filterForm input[type="checkbox"]').forEach(element => {
    element.addEventListener('change', function() {
        submitEventsFilter();
    });
});

// Submit on date change
document.getElementById('date_from')?.addEventListener('change', function() {
    submitEventsFilter();
});

document.getElementById('date_to')?.addEventListener('change', function() {
    submitEventsFilter();
});

// Search with debounce
let searchTimeout;
document.getElementById('search')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        submitEventsFilter();
    }, 500);
});

function submitEventsFilter() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    fetch('/events-hub?' + params.toString())
        .then(response => response.text())
        .then(html => {
            document.getElementById('events-hub-container').innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading filtered events:', error);
        });
}

// View event details
function viewEventInDashboard(eventId) {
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
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/sas/events-hub/partial.blade.php ENDPATH**/ ?>