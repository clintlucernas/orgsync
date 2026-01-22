@extends('layouts.dashboard')

@section('title', 'Announcement Management | OrgSync+ SAS Admin')
@section('dashboard-title', 'Announcement Management')

@section('sidebar')
<div class="sidebar" id="adminSidebar">
    <div class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="true">
            <i class="fas fa-bars menu-icon"></i>
            <span class="menu-label">HIDE MENU</span>
        </button>
    </div>
    <ul class="menu">
        <li>
            <a href="{{ route('dashboard.admin') }}" data-section="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="active">
            <a href="#" data-section="announcements">
                <i class="fas fa-bullhorn"></i>
                <span>Announcements</span>
            </a>
        </li>
        <li>
            <a href="{{ route('sas.approvals.index') }}">
                <i class="fas fa-check-circle"></i>
                <span>Approvals</span>
            </a>
        </li>
    </ul>
</div>
@endsection

@section('content')
<div class="main-content" id="mainContent">
    <!-- Statistics Cards -->
    <div class="stats-container mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-content">
                <h3 id="totalAnnouncements">0</h3>
                <p>Total Announcements</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-alt" style="color: #6c757d;"></i>
            </div>
            <div class="stat-content">
                <h3 id="draftAnnouncements">0</h3>
                <p>Draft Announcements</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
            </div>
            <div class="stat-content">
                <h3 id="emergencyAnnouncements">0</h3>
                <p>Emergency</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-eye" style="color: #17a2b8;"></i>
            </div>
            <div class="stat-content">
                <h3 id="totalViews">0</h3>
                <p>Total Views</p>
            </div>
        </div>
    </div>

    <!-- Controls Section -->
    <div class="controls-section">
        <div class="page-header">
            <h2><i class="fas fa-bullhorn"></i> Announcement Management</h2>
            <div>
                <a href="{{ route('sas.announcements.drafts') }}" class="btn btn-outline-secondary me-2" title="View Drafts">
                    <i class="fas fa-file-alt"></i> Drafts
                </a>
                <button class="btn btn-success" id="createAnnouncementBtn">
                    <i class="fas fa-plus"></i> Create Announcement
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <div class="filter-group">
                <label for="statusFilter">Status:</label>
                <select id="statusFilter" class="form-control">
                    <option value="">All</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="emergencyFilter">Type:</label>
                <select id="emergencyFilter" class="form-control">
                    <option value="">All</option>
                    <option value="1">Emergency</option>
                    <option value="0">Normal</option>
                </select>
            </div>
            <button class="btn btn-secondary" id="resetFilters">
                <i class="fas fa-undo"></i> Reset
            </button>
        </div>
    </div>

    <!-- Announcements Table -->
    <div class="table-section">
        <div class="table-responsive">
            <table id="announcementsTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Audience</th>
                        <th>Views</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Announcement Modal -->
<div class="modal fade" id="announcementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Create Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="announcementForm">
                <div class="modal-body">
                    <input type="hidden" id="announcementId">
                    <input type="hidden" id="isActiveInput" name="is_active" value="1">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                        <div class="form-text">You can use basic HTML formatting</div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="isEmergency" name="is_emergency">
                                <label class="form-check-label text-danger" for="isEmergency">
                                    <i class="fas fa-exclamation-triangle"></i> Emergency Announcement
                                </label>
                            </div>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle"></i> Announcements will be visible to all users
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label for="publishedAt" class="form-label">Publish Date</label>
                            <input type="datetime-local" class="form-control" id="publishedAt" name="published_at">
                            <div class="form-text">Leave empty to publish immediately</div>
                        </div>
                        <div class="col-md-6">
                            <label for="expiresAt" class="form-label">Expiry Date</label>
                            <input type="datetime-local" class="form-control" id="expiresAt" name="expires_at">
                            <div class="form-text">Optional expiration date</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveAnnouncementBtn">
                        <i class="fas fa-save"></i> Publish Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    border-radius: 12px;
    color: white;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    font-size: 2.5rem;
    opacity: 0.8;
}

.stat-content h3 {
    margin: 0;
    font-size: 2rem;
    font-weight: bold;
}

.stat-content p {
    margin: 0;
    opacity: 0.9;
}

.controls-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.page-header h2 {
    color: #002766;
    margin: 0;
    font-weight: bold;
}

.filters-section {
    display: flex;
    gap: 20px;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    min-width: 150px;
}

.filter-group label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
}

.table-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

#announcementsTable {
    width: 100% !important;
}

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.btn-group .btn {
    margin: 0 2px;
}

.modal-content {
    border: none;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px 12px 0 0;
}

.btn-close {
    filter: brightness(0) invert(1);
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.emergency-indicator {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 768px) {
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    .filters-section {
        flex-direction: column;
        gap: 15px;
    }
    
    .page-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let announcementsTable;
    let editingId = null;

    // Initialize DataTable
    function initializeTable() {
        announcementsTable = $('#announcementsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/sas/announcements/data',
                data: function(d) {
                    d.status_filter = $('#statusFilter').val();
                    d.emergency_filter = $('#emergencyFilter').val();
                }
            },
            columns: [
                { data: 'title', width: '200px' },
                { data: 'message', width: '350px', render: function(data) { return data ? data : ''; } },
                { data: 'status_badge', width: '100px' },
                { data: 'target_audience', width: '120px' },
                { data: 'views_count', width: '80px' },
                { data: 'created_by', width: '120px' },
                { data: 'created_at', width: '150px' },
                { data: 'actions', width: '150px', orderable: false, searchable: false }
            ],
            order: [[6, 'desc']],
            pageLength: 25,
            responsive: true,
            language: {
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...',
                emptyTable: 'No announcements found',
                zeroRecords: 'No matching announcements found'
            }
        });
    }

    // Load statistics
    function loadStatistics() {
        $.get('/sas/announcements/statistics')
            .done(function(data) {
                $('#totalAnnouncements').text((data && data.total) ? data.total : 0);
                const drafts = data && (data.drafts ?? data.draft ?? 0);
                $('#draftAnnouncements').text(drafts);
                $('#emergencyAnnouncements').text((data && data.emergency) ? data.emergency : 0);
                const views = (data && (data.total_views ?? data.views_count)) || 0;
                try {
                    $('#totalViews').text(Number(views).toLocaleString());
                } catch (e) {
                    $('#totalViews').text(views);
                }
                
                // Make stat cards clickable
                $('#draftAnnouncements').css('cursor', 'pointer').off('click').on('click', function() {
                    $('#statusFilter').val('0');
                    $('#emergencyFilter').val('');
                    announcementsTable.ajax.reload();
                });

                $('#emergencyAnnouncements').css('cursor', 'pointer').off('click').on('click', function() {
                    $('#emergencyFilter').val('1');
                    $('#statusFilter').val('');
                    announcementsTable.ajax.reload();
                });

                $('#totalAnnouncements').css('cursor', 'pointer').off('click').on('click', function() {
                    $('#statusFilter').val('');
                    $('#emergencyFilter').val('');
                    announcementsTable.ajax.reload();
                });
            })
            .fail(function() {
                console.error('Failed to load statistics');
            });
    }

    // Create announcement
    $('#createAnnouncementBtn').click(function() {
        editingId = null;
        $('#modalTitle').text('Create Announcement');
        $('#announcementForm')[0].reset();
        $('#announcementId').val('');
        $('#isActiveInput').val('1');
        $('#announcementModal').modal('show');
    });

    // Edit announcement
    $(document).on('click', '.edit-announcement', function() {
        const id = $(this).data('id');
        editingId = id;
        $('#modalTitle').text('Edit Announcement');
        
        $.get(`/sas/announcements/${id}`)
            .done(function(data) {
                $('#announcementId').val(data.id);
                $('#title').val(data.title);
                $('#message').val(data.message);
                $('#isEmergency').prop('checked', data.is_emergency);
                
                if (data.published_at) {
                    $('#publishedAt').val(new Date(data.published_at).toISOString().slice(0, 16));
                }
                if (data.expires_at) {
                    $('#expiresAt').val(new Date(data.expires_at).toISOString().slice(0, 16));
                }
                
                $('#announcementModal').modal('show');
            })
            .fail(function() {
                showNotification('Failed to load announcement data', 'error');
            });
    });

    // Save announcement
    $('#announcementForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const url = editingId ? `/sas/announcements/${editingId}` : '/sas/announcements';
        
        if (editingId) {
            formData.append('_method', 'PUT');
        }

        if (!formData.has('is_active')) {
            formData.append('is_active', $('#isActiveInput').val());
        }

        $('#saveAnnouncementBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            if (response.success) {
                showNotification(response.message, 'success');
                $('#announcementModal').modal('hide');
                announcementsTable.ajax.reload();
                loadStatistics();
            } else {
                showNotification(response.message, 'error');
            }
        })
        .fail(function(xhr) {
            let message = 'An error occurred';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showNotification(message, 'error');
        })
        .always(function() {
            $('#saveAnnouncementBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Publish Announcement');
        });
    });

    // Archive announcement
    $(document).on('click', '.archive-announcement', function() {
        const id = $(this).data('id');

        if (confirm('Are you sure you want to archive this announcement?')) {
            $.ajax({
                url: `/sas/announcements/${id}/archive`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    announcementsTable.ajax.reload();
                    loadStatistics();
                } else {
                    showNotification(response.message || 'Failed to archive announcement', 'error');
                }
            })
            .fail(function() {
                showNotification('Failed to archive announcement', 'error');
            });
        }
    });

    // Delete announcement
    $(document).on('click', '.delete-announcement', function() {
        const id = $(this).data('id');

        if (confirm('Are you sure you want to permanently delete this announcement?')) {
            $.ajax({
                url: `/sas/announcements/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(response) {
                if (response.success) {
                    showNotification(response.message || 'Announcement deleted', 'success');
                    announcementsTable.ajax.reload();
                    loadStatistics();
                } else {
                    showNotification(response.message || 'Failed to delete announcement', 'error');
                }
            })
            .fail(function(xhr) {
                let msg = 'Failed to delete announcement';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showNotification(msg, 'error');
            });
        }
    });

    // Filter handlers
    $('#statusFilter, #emergencyFilter').change(function() {
        announcementsTable.ajax.reload();
    });

    $('#resetFilters').click(function() {
        $('#statusFilter, #emergencyFilter').val('');
        announcementsTable.ajax.reload();
    });

    // Show notification
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show" style="
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
            ">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.alert('close');
        }, 5000);
    }

    // Initialize
    initializeTable();
    loadStatistics();
});
</script>
@endpush
