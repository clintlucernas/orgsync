@extends('layouts.app')@extends('layouts.app')



@section('title', 'Organization Details | SAS Dashboard')@section('title', 'Organization Details')



@push('styles')@section('content')

<style><div class="container-fluid py-4">

/* ==== GENERAL PAGE STYLES ==== */    <div class="row">

body {        <div class="col-md-12">

    font-family: 'Segoe UI', Arial, sans-serif;            <div class="card shadow-sm">

    background: #f5f6fa;                <div class="card-header bg-primary text-white">

    margin: 0;                    <h4 class="mb-0">

    color: #222;                        <i class="fas fa-building me-2"></i>

}                        Organization Details

                    </h4>

.container {                </div>

    max-width: 1200px;                <div class="card-body">

    margin: 40px auto;                    <div class="row">

    background: #fff;                        <div class="col-md-6">

    border-radius: 16px;                            <h5>Basic Information</h5>

    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);                            <table class="table table-borderless">

    padding: 32px;                                <tr>

}                                    <td><strong>Name:</strong></td>

                                    <td>{{ $organization->name ?? 'N/A' }}</td>

/* ==== HEADER BAR ==== */                                </tr>

.org-header {                                <tr>

    display: flex;                                    <td><strong>Type:</strong></td>

    align-items: center;                                    <td>{{ $organization->type ?? 'N/A' }}</td>

    justify-content: space-between;                                </tr>

    background: #ff7f32;                                <tr>

    padding: 12px 18px;                                    <td><strong>President:</strong></td>

    border-radius: 10px;                                    <td>{{ $organization->president ?? 'N/A' }}</td>

    margin-bottom: 20px;                                </tr>

    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);                                <tr>

}                                    <td><strong>Adviser:</strong></td>

                                    <td>{{ $organization->adviser ?? 'N/A' }}</td>

.org-header .title {                                </tr>

    flex: 1;                                <tr>

    text-align: center;                                    <td><strong>Status:</strong></td>

    font-size: 1.6rem;                                    <td>

    font-weight: 700;                                        <span class="badge bg-{{ $organization->is_archived ? 'secondary' : 'success' }}">

    color: #fff;                                            {{ $organization->is_archived ? 'Archived' : 'Active' }}

    letter-spacing: 0.5px;                                        </span>

}                                    </td>

                                </tr>

.org-header .back-btn {                            </table>

    background: #142c6e;                        </div>

    border: none;                        <div class="col-md-6">

    border-radius: 50%;                            <h5>Additional Information</h5>

    width: 54px;                            <table class="table table-borderless">

    height: 54px;                                <tr>

    display: flex;                                    <td><strong>Created:</strong></td>

    align-items: center;                                    <td>{{ $organization->created_at ? $organization->created_at->format('M d, Y') : 'N/A' }}</td>

    justify-content: center;                                </tr>

    cursor: pointer;                                <tr>

    transition: all 0.2s ease-in-out;                                    <td><strong>Last Updated:</strong></td>

}                                    <td>{{ $organization->updated_at ? $organization->updated_at->format('M d, Y') : 'N/A' }}</td>

                                </tr>

.org-header .back-btn:hover {                                <tr>

    background: #0d1f4a;                                    <td><strong>Description:</strong></td>

    transform: scale(1.05);                                    <td>{{ $organization->description ?? 'No description available' }}</td>

}                                </tr>

                            </table>

/* ==== VIEW HISTORY BUTTON ==== */                        </div>

.org-header .history-btn {                    </div>

    display: flex;                    

    align-items: center;                    <div class="mt-4">

    background: #ffffff;                        <a href="{{ route('organizations.index') }}" class="btn btn-secondary">

    color: #142c6e;                            <i class="fas fa-arrow-left me-2"></i>Back to Organizations

    border: none;                        </a>

    padding: 8px 14px;                        <a href="{{ route('organizations.edit', $organization->id) }}" class="btn btn-primary">

    border-radius: 6px;                            <i class="fas fa-edit me-2"></i>Edit Organization

    font-weight: 600;                        </a>

    cursor: pointer;                    </div>

    transition: all 0.3s ease;                </div>

}            </div>

        </div>

.org-header .history-btn:hover {    </div>

    background: #142c6e;</div>

    color: #fff;@endsection
}

.org-header .history-btn svg {
    margin-right: 6px;
}

/* ==== ORGANIZATION DETAILS ==== */
.org-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #142c6e;
    margin-bottom: 10px;
}

.org-status {
    font-weight: bold;
    color: #fff;
    background: #10c200;
    border-radius: 8px;
    padding: 6px 16px;
    font-size: 0.95rem;
    margin-left: 14px;
    display: inline-block;
}

.org-status.inactive {
    background: #e74c3c;
}

.info-box {
    background: #f2f7ff;
    border-radius: 10px;
    padding: 16px 20px;
    margin: 12px 0;
    width: 380px;
    min-height: 130px;
    border: 1.5px solid #c8daf8;
    color: #142c6e;
    font-weight: 500;
    line-height: 1.4;
}

/* ==== ORG INFO TABLE ==== */
.org-info-table {
    border-collapse: collapse;
    margin-top: 4px;
    font-size: 0.95rem;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.org-info-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #f0f4f8;
}

.org-label {
    font-weight: 600;
    width: 180px;
    background: #f8fafc;
}

/* Highlight the Information title row */
.info-title-row {
    background: #142c6e !important;
    color: #fff !important;
    font-weight: 700 !important;
    text-align: center;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-title-row td {
    padding: 14px 16px;
    border-bottom: none;
    color: #fff !important;
}

/* ==== OFFICERS TABLE ==== */
#officersTable {
    width: 100%;
    border-collapse: collapse;
    margin-top: 18px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

#officersTable th {
    background: #142c6e;
    color: white;
    text-align: left;
    padding: 10px 14px;
    font-weight: 600;
    font-size: 0.95rem;
}

#officersTable td {
    padding: 10px 14px;
    border-bottom: 1px solid #e6e6e6;
    font-size: 0.95rem;
    color: #333;
}

#officersTable tr:hover {
    background-color: #f7f9ff;
}

.id-col {
    width: 90px;
}

/* ==== SORT BAR ==== */
.sort-bar, 
div[style*="justify-content: flex-end"] {
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 14px;
    justify-content: flex-end;
}

.sort-bar label {
    font-weight: 600;
    color: #142c6e;
}

/* ==== MODALS ==== */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.25s ease-in-out;
}

.modal-content {
    background: #fff;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    padding: 24px 30px;
    position: relative;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.modal-close {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 1.8rem;
    cursor: pointer;
    color: #333;
}

.modal a {
    color: #142c6e;
    font-weight: bold;
    text-decoration: underline;
}

.modal a:hover {
    color: #ff7a00;
}

/* ==== ANIMATION ==== */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
@endpush

@section('content')
<div class="container">
    <div class="org-header">
        <!-- Back Button -->
        <button onclick="window.location.href='{{ route('sas.organizations') }}'" class="back-btn">
            <svg width="28" height="28" viewBox="0 0 28 28">
                <polyline points="17,7 10,14 17,21" style="fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"/>
            </svg>
        </button>

        <!-- Header Title -->
        <span class="title">ORGANIZATION DETAILS</span>

        <!-- History Button -->
        <button class="history-btn" id="viewHistoryBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 3.5a.5.5 0 0 1 .5.5v4.25l3 1.75a.5.5 0 0 1-.5.866l-3.5-2A.5.5 0 0 1 7.5 8V4a.5.5 0 0 1 .5-.5z"/>
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm0-1A7 7 0 1 1 8 1a7 7 0 0 1 0 14z"/>
            </svg>
            View History
        </button>
    </div>

    @if($organization)
        @php
            // Determine organization logo path
            $logoPath = 'images/logos/logo_default.png';
            if (!empty($organization->orgs_logo)) {
                if (Str::startsWith($organization->orgs_logo, ['http://', 'https://'])) {
                    $logoPath = $organization->orgs_logo;
                } elseif (Str::contains($organization->orgs_logo, '/')) {
                    $logoPath = $organization->orgs_logo;
                } else {
                    $logoPath = 'images/logos/' . $organization->orgs_logo;
                }
            }
        @endphp
        <div style="display:flex; align-items:flex-start; gap:32px; margin-top:24px;">
            <img src="{{ asset($logoPath) }}" 
                 alt="logo" 
                 style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.10);background:#eaf2ff;"
                 onerror="this.src='{{ asset('images/logos/logo_default.png') }}'">
            <div>
                <div class="org-title">{{ $organization->orgs_displayed_name ?? $organization->orgs_name }}
                    <span class="org-status {{ $organization->orgs_status ? '' : 'inactive' }}" id="orgStatus">
                        {{ $organization->orgs_status ? 'ACTIVE' : 'INACTIVE' }}
                    </span>
                </div>
                <div class="info-box">{{ $organization->orgs_desc ?? 'No description provided.' }}</div>
            </div>
            <table class="org-info-table">
                <tr class="info-title-row">
                    <td colspan="2">INFORMATION</td>
                </tr>
                <tr>
                    <td class="org-label">Year Founded:</td>
                    <td>{{ $organization->orgs_founded_year ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="org-label">Term Last Accredited:</td>
                    <td>{{ $organization->orgs_term ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="org-label">Type/Department:</td>
                    <td>{{ $organization->orgs_type ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="org-label">Number of Officers:</td>
                    <td>0</td>
                </tr>
                <tr>
                    <td class="org-label">Adviser:</td>
                    <td>{{ $organization->orgs_adviser ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <!-- Sort Controls -->
        <div style="display: flex; align-items: center; justify-content: flex-end; margin-top: 24px; margin-bottom: 8px; gap: 18px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <label for="sortOfficers" style="font-weight:600; color:#142c6e;">Sort by:</label>
                <select id="sortOfficers" style="padding:6px 14px; border-radius:6px; border:1px solid #bbb;">
                    <option value="id">ID</option>
                    <option value="position">Position</option>
                    <option value="name">Name</option>
                </select>
            </div>
        </div>

        <!-- Officers Table -->
        <table id="officersTable">
            <thead>
                <tr>
                    <th class="id-col">ID</th>
                    <th>NAME</th>
                    <th>POSITION</th>
                    <th>PROGRAM</th>
                    <th>YEAR &amp; SECTION</th>
                    <th>COLLEGE</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" style="text-align:center; color:#888; padding: 30px;">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <p>No officers found for this organization.</p>
                        <small class="text-muted">Officer management feature coming soon.</small>
                    </td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="alert alert-danger text-center" style="margin: 50px auto; max-width: 500px;">
            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
            <h4>Organization Not Found</h4>
            <p>The requested organization could not be found.</p>
            <a href="{{ route('sas.organizations') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Organizations
            </a>
        </div>
    @endif
</div>

<!-- History Modal -->
<div class="modal" id="historyModal">
    <div class="modal-content" style="max-width:800px;">
        <span class="modal-close" id="closeModal">&times;</span>
        <h2 style="color:#142c6e;">Organization History</h2>
        <div id="historyContent">Loading...</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// History Modal functionality
document.getElementById('viewHistoryBtn')?.addEventListener('click', function() {
    const modal = document.getElementById('historyModal');
    const content = document.getElementById('historyContent');
    modal.style.display = 'flex';
    content.innerHTML = 'Loading...';

    // For now, show a placeholder message
    // In the future, this can fetch real history data
    setTimeout(() => {
        content.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #888;">
                <i class="fas fa-history fa-3x mb-3"></i>
                <p><strong>History Feature Coming Soon</strong></p>
                <p>Organization history tracking will be available in a future update.</p>
            </div>
        `;
    }, 500);
});

document.getElementById('closeModal').onclick = function() {
    document.getElementById('historyModal').style.display = 'none';
};

window.onclick = function(e) {
    const modal = document.getElementById('historyModal');
    if (e.target === modal) {
        modal.style.display = 'none';
    }
};

// Sort Officers functionality
document.getElementById('sortOfficers').addEventListener('change', function() {
    const rows = Array.from(document.querySelector('#officersTable tbody').rows);
    const sortBy = this.value;
    
    rows.sort((a, b) => {
        const getVal = (cell) => cell.textContent.trim().toLowerCase();
        if (sortBy === 'id') return getVal(a.cells[0]).localeCompare(getVal(b.cells[0]), undefined, {numeric:true});
        if (sortBy === 'name') return getVal(a.cells[1]).localeCompare(getVal(b.cells[1]));
        if (sortBy === 'position') return getVal(a.cells[2]).localeCompare(getVal(b.cells[2]));
        return 0;
    });
    
    const tbody = document.querySelector('#officersTable tbody');
    rows.forEach(r => tbody.appendChild(r));
});
</script>
@endpush