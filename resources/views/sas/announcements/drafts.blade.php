@extends('layouts.dashboard')

@section('title', 'Drafts & Scheduled | OrgSync+ SAS Admin')
@section('dashboard-title', 'Drafts & Scheduled Announcements')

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
            <a href="{{ route('sas.announcements.index') }}" data-section="announcements">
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
    <!-- Header -->
    <div class="controls-section">
        <div class="page-header">
            <h2><i class="fas fa-file-alt"></i> Drafts & Scheduled Announcements</h2>
            <div>
                <a href="{{ route('sas.announcements.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Back to Announcements
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <div class="filter-group">
                <label for="typeFilter">Type:</label>
                <select id="typeFilter" class="form-control">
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

    <!-- Drafts Table -->
    <div class="table-section">
        <div class="table-responsive">
            <table id="draftsTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Audience</th>
                        <th>Scheduled For</th>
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

<!-- View Draft Modal -->
<div class="modal fade" id="viewDraftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Draft Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="draftDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="publishDraftBtn">
                    <i class="fas fa-paper-plane"></i> Publish Now
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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

#draftsTable {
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

.draft-detail-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.draft-detail-item:last-child {
    border-bottom: none;
}

.draft-detail-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
}

.draft-detail-value {
    color: #333;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let draftsTable;
    let currentDraftId = null;

    // Initialize DataTable
    function initializeTable() {
        draftsTable = $('#draftsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/sas/announcements/drafts/data',
                data: function(d) {
                    d.type_filter = $('#typeFilter').val();
                }
            },
            columns: [
                { data: 'title', width: '180px' },
                { 
                    data: 'message', 
                    width: '300px',
                    render: function(data) {
                        if (!data) return '(No content)';
                        const stripped = data.replace(/<[^>]*>/g, '');
                        return stripped.length > 100 ? stripped.substring(0, 100) + '...' : stripped;
                    }
                },
                { 
                    data: 'is_emergency',
                    width: '100px',
                    render: function(data) {
                        return data ? '<span class="badge bg-danger">Emergency</span>' : '<span class="badge bg-info">Normal</span>';
                    }
                },
                { data: 'target_audience', width: '120px' },
                { 
                    data: 'scheduled_at',
                    width: '150px',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">Not scheduled</span>';
                        return new Date(data).toLocaleString();
                    }
                },
                { data: 'created_by', width: '120px' },
                { 
                    data: 'created_at',
                    width: '150px',
                    render: function(data) {
                        return new Date(data).toLocaleString();
                    }
                },
                { 
                    data: 'id',
                    width: '150px',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        return `
                            <div class="btn-group">
                                <button class="btn btn-sm btn-info view-draft" data-id="${data}" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-success publish-draft" data-id="${data}" title="Publish">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-draft" data-id="${data}" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        `;
                    }
                }
            ],
            order: [[6, 'desc']],
            pageLength: 25,
            responsive: true,
            language: {
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...',
                emptyTable: 'No drafts found',
                zeroRecords: 'No matching drafts found'
            }
        });
    }

    // View draft
    $(document).on('click', '.view-draft', function() {
        const id = $(this).data('id');
        currentDraftId = id;
        
        $.get(`/sas/announcements/drafts/${id}`)
            .done(function(response) {
                if (response.success) {
                    const draft = response.draft;
                    $('#draftDetails').html(`
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Title</div>
                            <div class="draft-detail-value">${draft.title || '(Untitled)'}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Message</div>
                            <div class="draft-detail-value">${draft.message || '(No content)'}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Type</div>
                            <div class="draft-detail-value">${draft.is_emergency ? '<span class="badge bg-danger">Emergency</span>' : '<span class="badge bg-info">Normal</span>'}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Target Audience</div>
                            <div class="draft-detail-value">${draft.target_audience}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Scheduled For</div>
                            <div class="draft-detail-value">${draft.scheduled_at || 'Not scheduled'}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Created By</div>
                            <div class="draft-detail-value">${draft.created_by}</div>
                        </div>
                        <div class="draft-detail-item">
                            <div class="draft-detail-label">Created At</div>
                            <div class="draft-detail-value">${draft.created_at}</div>
                        </div>
                    `);
                    $('#viewDraftModal').modal('show');
                }
            })
            .fail(function() {
                showNotification('Failed to load draft details', 'error');
            });
    });

    // Publish draft from modal
    $('#publishDraftBtn').click(function() {
        if (currentDraftId) {
            publishDraft(currentDraftId);
            $('#viewDraftModal').modal('hide');
        }
    });

    // Publish draft from table
    $(document).on('click', '.publish-draft', function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to publish this draft?')) {
            publishDraft(id);
        }
    });

    function publishDraft(id) {
        $.ajax({
            url: `/sas/announcements/drafts/${id}/publish`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            if (response.success) {
                showNotification(response.message, 'success');
                draftsTable.ajax.reload();
            } else {
                showNotification(response.message || 'Failed to publish draft', 'error');
            }
        })
        .fail(function() {
            showNotification('Failed to publish draft', 'error');
        });
    }

    // Delete draft
    $(document).on('click', '.delete-draft', function() {
        const id = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this draft?')) {
            $.ajax({
                url: `/sas/announcements/drafts/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    draftsTable.ajax.reload();
                } else {
                    showNotification(response.message || 'Failed to delete draft', 'error');
                }
            })
            .fail(function() {
                showNotification('Failed to delete draft', 'error');
            });
        }
    });

    // Filter handlers
    $('#typeFilter').change(function() {
        draftsTable.ajax.reload();
    });

    $('#resetFilters').click(function() {
        $('#typeFilter').val('');
        draftsTable.ajax.reload();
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
});
</script>
@endpush
