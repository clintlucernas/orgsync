@extends('layouts.app')

@section('title', 'Organizations Management | SAS Dashboard')

@push('styles')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

body {
    font-family: 'Inter', sans-serif;
    position: relative;
    min-height: 100vh;
    margin: 0;
    color: #2a2a2a;
    background: url('{{ asset('images/CTU_BG.jpg') }}') no-repeat center center fixed;
    background-size: cover;
    line-height: 1.5;
}

body::before {
    content: "";
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(181, 199, 239, 0.55);
    z-index: 0;
}

.container {
    position: relative;
    z-index: 1;
    max-width: 1150px;
    margin: 48px auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.1);
    overflow: hidden;
    padding-bottom: 24px;
}

/* Header */
.org-header {
    background: linear-gradient(135deg, #ff7a00, #ff9800);
    color: white;
    padding: 24px 32px;
    font-size: 1.8rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: space-between;
    letter-spacing: 0.5px;
    border-radius: 16px;
    margin-bottom: 28px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.org-header .left-group {
    display: flex;
    align-items: center;
    gap: 18px;
}

.org-header .title {
    flex: 1;
    font-size: 1.6rem;
    text-align: center;
}

.org-header .view-archived {
    background: #142c6e;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    font-size: 0.95rem;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
}

.org-header .view-archived:hover {
    background: #0d1f4a;
    transform: scale(1.05);
}

.back-btn {
    background: #142c6e;
    border: none;
    border-radius: 50%;
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.back-btn:hover {
    background: #0d1f4a;
    transform: scale(1.05);
}

/* Right-aligned search controls */
.controls {
    display: flex;
    justify-content: flex-end;
    gap: 14px;
    align-items: center;
    margin: 0 28px 24px 28px;
}

input[type="text"], select {
    padding: 10px 14px;
    font-size: 1rem;
    border-radius: 8px;
    border: 1px solid #bbb;
    transition: 0.2s;
}

input[type="text"]:focus, select:focus {
    border-color: #ff7a00;
    box-shadow: 0 0 0 2px rgba(255,122,0,0.2);
    outline: none;
}

/* Table */
.org-table {
    width: 95%;
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0;
}

.org-table th {
    background: #142c6e;
    color: #fff;
    font-weight: 600;
    padding: 14px 12px;
    text-align: left;
}

.org-table th:first-child { 
    border-radius: 10px 0 0 0; 
}

.org-table th:last-child { 
    border-radius: 0 10px 0 0; 
    text-align: center; 
}

.org-row {
    background: #f7faff;
    transition: 0.25s;
    cursor: pointer;
}

.org-row:hover {
    background: #edf4ff;
    box-shadow: 0 2px 12px rgba(20,44,110,0.08);
}

.org-cell {
    padding: 18px 16px;
    font-size: 1rem;
}

.org-info {
    display: flex;
    align-items: center;
    gap: 18px;
}

.org-logo {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    animation: spin 6s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.org-name a {
    font-weight: 600;
    color: #142c6e;
    text-decoration: none;
    font-size: 1.05rem;
    transition: 0.2s;
}

.org-name a:hover {
    color: #ff7a00;
    text-decoration: underline;
}

.org-status-cell {
    text-align: center;
}

.org-status {
    display: inline-block;
    font-weight: 600;
    color: #fff;
    background: #10c200;
    border-radius: 6px;
    padding: 6px 16px;
    font-size: 0.9rem;
}

.org-status.inactive { 
    background: #c21d00; 
}

button.archive-btn {
    margin-left: 10px;
    padding: 6px 12px;
    font-size: 0.9rem;
    border-radius: 6px;
    background: #ff7a00;
    color: #fff;
    border: none;
    transition: 0.2s;
    cursor: pointer;
}

button.archive-btn:hover { 
    background: #142c6e; 
    color: #fff; 
}

/* Modal */
#archiveModal {
    display: none;
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.35);
    z-index: 99;
    align-items: center;
    justify-content: center;
}

#archiveModal > div {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.2);
    padding: 28px 34px;
    min-width: 340px;
    max-width: 90vw;
}

#archiveModal button {
    margin-top: 12px;
    padding: 8px 18px;
    border-radius: 6px;
    background: #142c6e;
    color: #fff;
    border: none;
    transition: 0.2s;
    cursor: pointer;
}

#archiveModal button:hover { 
    background: #0d1f4a; 
}

.add-org-btn {
    background: #10c200;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    font-size: 0.95rem;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
}

.add-org-btn:hover {
    background: #0ea600;
    transform: scale(1.05);
}

/* Statistics Cards */
.stats-section {
    display: flex;
    gap: 20px;
    margin: 0 28px 24px 28px;
}

.stat-card {
    flex: 1;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
@endpush

@section('content')
<div class="container">
    <div class="org-header">
        <div class="left-group">
            <button onclick="window.location.href='{{ url('/sas/dashboard') }}'" class="back-btn">
                <svg width="28" height="28" viewBox="0 0 28 28">
                    <polyline points="18,7 11,14 18,21" style="fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"/>
                </svg>
            </button>
            <span class="title">ORGANIZATIONS MANAGEMENT</span>
        </div>
        <div style="display: flex; gap: 12px;">
            <button class="add-org-btn" onclick="showAddOrgModal()">
                <i class="fas fa-plus me-2"></i>Add Organization
            </button>
            <button class="view-archived" onclick="showArchiveModal()">View Archived</button>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="stat-card">
            <div class="stat-number">{{ $organizations->count() }}</div>
            <div class="stat-label">Total Organizations</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $organizations->where('orgs_status', 1)->count() }}</div>
            <div class="stat-label">Active Organizations</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $pendingApplications->count() }}</div>
            <div class="stat-label">Pending Applications</div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search Controls -->
    <div class="controls">
        <input type="text" id="searchInput" placeholder="Search organization...">
        <select id="sortSelect">
            <option value="name">Sort by Name</option>
            <option value="status">Sort by Status</option>
            <option value="year">Sort by Founded Year</option>
        </select>
        <select id="filterSelect">
            <option value="all">All Organizations</option>
            <option value="active">Active Only</option>
            <option value="inactive">Inactive Only</option>
        </select>
    </div>

    <!-- Organizations Table -->
    <table class="org-table" id="orgTable">
        <thead>
            <tr>
                <th style="width: 80px;">Logo</th>
                <th>Organization Name</th>
                <th>Type</th>
                <th>Adviser</th>
                <th>Founded Year</th>
                <th>Status</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody id="orgTableBody">
            @forelse($organizations as $org)
            @php
                // Determine organization logo path
                $logoPath = 'images/logos/logo_default.png';
                if (!empty($org->orgs_logo)) {
                    // Check if it's a full path or just filename
                    if (Str::startsWith($org->orgs_logo, ['http://', 'https://'])) {
                        $logoPath = $org->orgs_logo;
                    } elseif (Str::contains($org->orgs_logo, '/')) {
                        // It's already a path from accreditation portal
                        $logoPath = $org->orgs_logo;
                    } else {
                        // Just a filename, look in images/logos
                        $logoPath = 'images/logos/' . $org->orgs_logo;
                    }
                }
            @endphp
            <tr class="org-row" data-org-id="{{ $org->orgs_id }}">
                <td class="org-cell" style="width:80px;">
                    <img src="{{ asset($logoPath) }}" 
                         alt="logo" class="org-logo" 
                         onerror="this.src='{{ asset('images/logos/logo_default.png') }}'">
                </td>
                <td class="org-cell org-name">
                    <a href="{{ route('sas.organization.details', $org->orgs_id) }}">
                        {{ $org->orgs_displayed_name ?? $org->orgs_name }}
                    </a>
                </td>
                <td class="org-cell">{{ $org->orgs_type ?? 'N/A' }}</td>
                <td class="org-cell">{{ $org->orgs_adviser ?? 'N/A' }}</td>
                <td class="org-cell">{{ $org->orgs_founded_year ?? 'N/A' }}</td>
                <td class="org-cell org-status-cell">
                    <span class="org-status {{ $org->orgs_status == 1 ? '' : 'inactive' }}">
                        {{ $org->orgs_status == 1 ? 'ACTIVE' : 'INACTIVE' }}
                    </span>
                </td>
                <td class="org-cell" style="text-align: center;">
                    <button class="archive-btn" onclick="event.stopPropagation(); archiveOrg('{{ $org->orgs_id }}')">
                        <i class="fas fa-archive me-1"></i>Archive
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-university fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No organizations found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Archive Modal -->
<div id="archiveModal">
    <div>
        <h2 style="margin-top:0; color:#142c6e;">Archived Organizations</h2>
        <ul id="archivedList" style="list-style:none; padding:0; margin:0 0 18px 0;"></ul>
        <button onclick="closeArchiveModal()">Close</button>
    </div>
</div>

<!-- Add Organization Modal -->
<div class="modal fade" id="addOrgModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #ff7a00, #ff9800); color: white;">
                <h5 class="modal-title">Add New Organization</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addOrgForm" action="{{ route('sas.organizations.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="org_id" class="form-label">Organization ID</label>
                            <input type="text" class="form-control" id="org_id" name="org_id" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="org_name" class="form-label">Organization Name</label>
                            <input type="text" class="form-control" id="org_name" name="org_name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="org_status" class="form-label">Status</label>
                            <select class="form-select" id="org_status" name="org_status" required>
                                <option value="1">ACTIVE</option>
                                <option value="0">INACTIVE</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="org_adviser" class="form-label">Adviser</label>
                            <input type="text" class="form-control" id="org_adviser" name="org_adviser">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="org_year" class="form-label">Founded Year</label>
                            <input type="number" class="form-control" id="org_year" name="org_year" min="1900" max="{{ date('Y') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="org_type" class="form-label">Type/Department</label>
                            <input type="text" class="form-control" id="org_type" name="org_type">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="org_description" class="form-label">Description</label>
                        <textarea class="form-control" id="org_description" name="org_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="org_logo" class="form-label">Organization Logo</label>
                        <input type="file" class="form-control" id="org_logo" name="org_logo" accept=".png,.jpg,.jpeg,.gif">
                        <small class="form-text text-muted">Supported formats: PNG, JPG, JPEG, GIF</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addOrgForm" class="btn btn-primary">Add Organization</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script>
// Organizations data for client-side operations
let organizationsData = @json($organizations->map(function($org) {
    return [
        'id' => $org->orgs_id,
        'name' => $org->orgs_displayed_name ?? $org->orgs_name,
        'logo' => $org->orgs_logo ?? 'logo_default.png',
        'status' => ($org->orgs_status == 1) ? 'ACTIVE' : 'INACTIVE',
        'type' => $org->orgs_type ?? 'N/A',
        'adviser' => $org->orgs_adviser ?? 'N/A',
        'year' => $org->orgs_founded_year ?? 'N/A',
        'archived' => false
    ];
})->toArray());

// Archive functionality (client-side for demo)
let archivedOrgs = [];

function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const sort = document.getElementById('sortSelect').value;
    const filter = document.getElementById('filterSelect').value;
    
    let orgs = organizationsData.filter(o => {
        if (filter === 'active') return o.status === 'ACTIVE' && !o.archived;
        if (filter === 'inactive') return o.status === 'INACTIVE' && !o.archived;
        return !o.archived;
    });
    
    if (search) {
        orgs = orgs.filter(o => 
            o.name.toLowerCase().includes(search) || 
            o.type.toLowerCase().includes(search) ||
            o.adviser.toLowerCase().includes(search)
        );
    }
    
    // Sort organizations
    if (sort === 'name') orgs.sort((a,b) => a.name.localeCompare(b.name));
    if (sort === 'status') orgs.sort((a,b) => a.status.localeCompare(b.status));
    if (sort === 'year') orgs.sort((a,b) => (b.year || 0) - (a.year || 0));
    
    const tbody = document.getElementById('orgTableBody');
    tbody.innerHTML = '';
    
    if (orgs.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-search fa-2x text-muted mb-2"></i>
                    <p class="text-muted">No organizations found matching your criteria.</p>
                </td>
            </tr>
        `;
        return;
    }
    
    orgs.forEach(o => {
        const tr = document.createElement('tr');
        tr.className = 'org-row';
        tr.style.cursor = 'pointer';
        tr.onclick = () => goToDetails(o.id);
        tr.innerHTML = `
            <td class="org-cell" style="width:80px;">
                <img src="{{ asset('images/logos/') }}/${o.logo}" alt="logo" class="org-logo" 
                     onerror="this.src='{{ asset('images/logos/logo_default.png') }}'">
            </td>
            <td class="org-cell org-name">
                <a href="{{ url('sas/organizations') }}/${encodeURIComponent(o.id)}/details">${o.name}</a>
            </td>
            <td class="org-cell">${o.type}</td>
            <td class="org-cell">${o.adviser}</td>
            <td class="org-cell">${o.year}</td>
            <td class="org-cell org-status-cell">
                <span class="org-status ${o.status === 'ACTIVE' ? '' : 'inactive'}">${o.status}</span>
            </td>
            <td class="org-cell" style="text-align: center;">
                <button class="archive-btn" onclick="event.stopPropagation(); archiveOrg('${o.id}')">
                    <i class="fas fa-archive me-1"></i>Archive
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function goToDetails(orgId) {
    window.location.href = `{{ url('sas/organizations') }}/${encodeURIComponent(orgId)}/details`;
}

// Event listeners
document.getElementById('searchInput').addEventListener('input', renderTable);
document.getElementById('sortSelect').addEventListener('change', renderTable);
document.getElementById('filterSelect').addEventListener('change', renderTable);

function archiveOrg(id) {
    const org = organizationsData.find(o => o.id === id);
    if (org) {
        org.archived = true;
        archivedOrgs.push(org);
        renderTable();
        showNotification('Organization archived successfully', 'success');
    }
}

function showArchiveModal() {
    document.getElementById('archiveModal').style.display = 'flex';
    const archived = archivedOrgs;
    const list = document.getElementById('archivedList');
    list.innerHTML = '';
    
    if (archived.length === 0) {
        list.innerHTML = '<li style="text-align: center; color: #888; padding: 20px;">No archived organizations</li>';
    } else {
        archived.forEach(o => {
            const li = document.createElement('li');
            li.style.cssText = 'padding: 10px; border-bottom: 1px solid #eee; display: flex; align-items: center; justify-content: space-between;';
            li.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <img src="{{ asset('images/logos/') }}/${o.logo}" alt="logo" 
                         style="width:32px;height:32px;border-radius:50%;"
                         onerror="this.src='{{ asset('images/logos/logo_default.png') }}'">
                    <span style="font-weight:600;color:#142c6e;">${o.name}</span>
                </div>
                <button onclick="unarchiveOrg('${o.id}')" 
                        style="padding:4px 10px;border-radius:5px;background:#10c200;color:#fff;border:none;cursor:pointer;">
                    Unarchive
                </button>
            `;
            list.appendChild(li);
        });
    }
}

function closeArchiveModal() {
    document.getElementById('archiveModal').style.display = 'none';
}

function unarchiveOrg(id) {
    const orgIndex = archivedOrgs.findIndex(o => o.id === id);
    if (orgIndex !== -1) {
        const org = archivedOrgs[orgIndex];
        org.archived = false;
        archivedOrgs.splice(orgIndex, 1);
        showArchiveModal(); // Refresh modal
        renderTable();
        showNotification('Organization unarchived successfully', 'success');
    }
}

function showAddOrgModal() {
    new bootstrap.Modal(document.getElementById('addOrgModal')).show();
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        transition: all 0.3s ease;
        ${type === 'success' ? 'background: #48bb78;' : type === 'error' ? 'background: #f56565;' : 'background: #4299e1;'}
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => document.body.removeChild(notification), 300);
    }, 3000);
}

// Initialize table
renderTable();

// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        if (bsAlert) bsAlert.close();
    });
}, 5000);
</script>
@endpush