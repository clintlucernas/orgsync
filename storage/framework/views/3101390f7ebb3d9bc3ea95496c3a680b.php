
<style>
.announcements-container {
    max-width: 1200px;
    margin: 0 auto;
}

.announcements-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px 40px;
    border-radius: 16px 16px 0 0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.announcements-header h1 {
    margin: 0;
    font-size: 2rem;
    display: flex;
    align-items: center;
    gap: 12px;
}

.announcements-header p {
    margin: 8px 0 0 0;
    opacity: 0.9;
}

.announcements-body {
    background: white;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    min-height: 400px;
}

.announcement-card {
    padding: 24px 30px;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s ease;
    cursor: pointer;
}

.announcement-card:hover {
    background: #f8f9fa;
}

.announcement-card:last-child {
    border-bottom: none;
}

.announcement-card.pinned {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    border-left: 4px solid #667eea;
}

.announcement-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.announcement-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.announcement-badge.type-important { background: #fee2e2; color: #dc2626; }
.announcement-badge.type-event { background: #e0e7ff; color: #4f46e5; }
.announcement-badge.type-maintenance { background: #fef3c7; color: #d97706; }
.announcement-badge.type-general { background: #f3f4f6; color: #4b5563; }

.announcement-badge.priority-urgent { background: #dc2626; color: white; }
.announcement-badge.priority-high { background: #f97316; color: white; }
.announcement-badge.priority-normal { background: #3b82f6; color: white; }
.announcement-badge.priority-low { background: #9ca3af; color: white; }

.announcement-badge.new-badge { background: #10b981; color: white; animation: pulse 2s infinite; }

.announcement-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.announcement-title .pin-icon {
    color: #667eea;
}

.announcement-content {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.announcement-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
    font-size: 12px;
    color: #9ca3af;
}

.announcement-stats {
    display: flex;
    align-items: center;
    gap: 16px;
}

.announcement-stats span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.empty-announcements {
    text-align: center;
    padding: 80px 40px;
    color: #6b7280;
}

.empty-announcements i {
    font-size: 64px;
    color: #d1d5db;
    margin-bottom: 20px;
}

.empty-announcements h3 {
    color: #374151;
    margin: 0 0 8px 0;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

/* Modal Styles */
.announcement-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.announcement-modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

.announcement-modal {
    background: white;
    border-radius: 16px;
    max-width: 700px;
    width: 90%;
    max-height: 80vh;
    overflow: hidden;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.announcement-modal-overlay.active .announcement-modal {
    transform: translateY(0);
}

.announcement-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 24px 30px;
    position: relative;
}

.announcement-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    transition: background 0.3s;
}

.announcement-modal-close:hover {
    background: rgba(255,255,255,0.3);
}

.announcement-modal-body {
    padding: 30px;
    max-height: 50vh;
    overflow-y: auto;
}

.announcement-modal-body .content {
    color: #374151;
    font-size: 15px;
    line-height: 1.8;
}
</style>

<div class="announcements-container">
    <div class="announcements-header">
        <h1><i class="fas fa-bullhorn"></i> Announcements</h1>
        <p>Stay updated with the latest news and updates</p>
    </div>
    
    <div class="announcements-body">
        <?php if(isset($announcements) && count($announcements) > 0): ?>
            <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="announcement-card <?php echo e($announcement->is_pinned ? 'pinned' : ''); ?>" onclick="showAnnouncementDetails(<?php echo e($announcement->id); ?>)">
                    <div class="announcement-meta">
                        <?php if($announcement->is_pinned): ?>
                            <span class="announcement-badge" style="background: #667eea; color: white;">
                                <i class="fas fa-thumbtack"></i> Pinned
                            </span>
                        <?php endif; ?>
                        <span class="announcement-badge type-<?php echo e($announcement->type); ?>">
                            <?php echo e(ucfirst($announcement->type)); ?>

                        </span>
                        <span class="announcement-badge priority-<?php echo e($announcement->priority); ?>">
                            <?php echo e(ucfirst($announcement->priority)); ?>

                        </span>
                        <?php if($announcement->isNew()): ?>
                            <span class="announcement-badge new-badge">
                                <i class="fas fa-star"></i> New
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <h3 class="announcement-title">
                        <?php if($announcement->is_pinned): ?>
                            <i class="fas fa-thumbtack pin-icon"></i>
                        <?php endif; ?>
                        <?php echo e($announcement->title); ?>

                    </h3>
                    
                    <p class="announcement-content"><?php echo e(strip_tags($announcement->content)); ?></p>
                    
                    <div class="announcement-footer">
                        <span>
                            <i class="fas fa-clock"></i>
                            <?php echo e($announcement->published_at ? $announcement->published_at->diffForHumans() : 'Just now'); ?>

                        </span>
                        <div class="announcement-stats">
                            <span><i class="fas fa-eye"></i> <?php echo e($announcement->views_count ?? 0); ?> views</span>
                            <?php if($announcement->attachment_path): ?>
                                <span><i class="fas fa-paperclip"></i> Attachment</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="empty-announcements">
                <i class="fas fa-bell-slash"></i>
                <h3>No Announcements</h3>
                <p>There are no announcements at this time. Check back later for updates!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Announcement Detail Modal -->
<div class="announcement-modal-overlay" id="announcementModal">
    <div class="announcement-modal">
        <div class="announcement-modal-header">
            <button class="announcement-modal-close" onclick="closeAnnouncementModal()">&times;</button>
            <div class="announcement-meta" id="modalMeta"></div>
            <h2 id="modalTitle" style="margin: 12px 0 0 0; font-size: 1.5rem;"></h2>
        </div>
        <div class="announcement-modal-body">
            <div class="content" id="modalContent"></div>
            <div id="modalAttachment" style="margin-top: 20px; display: none;">
                <a href="#" id="attachmentLink" class="btn btn-outline-primary" target="_blank">
                    <i class="fas fa-download"></i> Download Attachment
                </a>
            </div>
            <div class="announcement-footer" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e9ecef;">
                <span id="modalDate"></span>
                <span id="modalViews"></span>
            </div>
        </div>
    </div>
</div>

<script>
// Cache for announcement data
let announcementCache = {};

function showAnnouncementDetails(id) {
    const modal = document.getElementById('announcementModal');
    
    // Show loading state
    document.getElementById('modalTitle').textContent = 'Loading...';
    document.getElementById('modalContent').innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i></div>';
    modal.classList.add('active');
    
    // Fetch announcement details
    fetch(`/announcements/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.announcement) {
            const ann = data.announcement;
            
            // Update modal content
            let metaHtml = '';
            if (ann.is_pinned) {
                metaHtml += '<span class="announcement-badge" style="background: rgba(255,255,255,0.3); color: white;"><i class="fas fa-thumbtack"></i> Pinned</span>';
            }
            metaHtml += `<span class="announcement-badge" style="background: rgba(255,255,255,0.2); color: white;">${ann.type.charAt(0).toUpperCase() + ann.type.slice(1)}</span>`;
            metaHtml += `<span class="announcement-badge" style="background: rgba(255,255,255,0.2); color: white;">${ann.priority.charAt(0).toUpperCase() + ann.priority.slice(1)} Priority</span>`;
            
            document.getElementById('modalMeta').innerHTML = metaHtml;
            document.getElementById('modalTitle').textContent = ann.title;
            document.getElementById('modalContent').innerHTML = ann.content.replace(/\n/g, '<br>');
            
            // Format date
            const pubDate = new Date(ann.published_at);
            document.getElementById('modalDate').innerHTML = `<i class="fas fa-calendar"></i> ${pubDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}`;
            document.getElementById('modalViews').innerHTML = `<i class="fas fa-eye"></i> ${ann.views_count || 0} views`;
            
            // Handle attachment
            if (ann.attachment_path) {
                document.getElementById('modalAttachment').style.display = 'block';
                document.getElementById('attachmentLink').href = `/storage/${ann.attachment_path}`;
            } else {
                document.getElementById('modalAttachment').style.display = 'none';
            }
        }
    })
    .catch(error => {
        console.error('Error loading announcement:', error);
        document.getElementById('modalContent').innerHTML = '<div class="alert alert-danger">Failed to load announcement details.</div>';
    });
}

function closeAnnouncementModal() {
    document.getElementById('announcementModal').classList.remove('active');
}

// Close modal on overlay click
document.getElementById('announcementModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAnnouncementModal();
    }
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAnnouncementModal();
    }
});
</script>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/announcements/partial.blade.php ENDPATH**/ ?>