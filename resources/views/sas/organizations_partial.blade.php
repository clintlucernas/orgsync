{{-- Organizations Partial View for Dean Dashboard --}}
<style>
.dean-org-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.95rem;
}

.dean-org-table th {
    background: #142c6e;
    color: #fff;
    font-weight: 600;
    padding: 12px 10px;
    text-align: left;
}

.dean-org-table th:first-child { 
    border-radius: 8px 0 0 0; 
}

.dean-org-table th:last-child { 
    border-radius: 0 8px 0 0; 
    text-align: center; 
}

.dean-org-row {
    background: #f7faff;
    transition: 0.25s;
}

.dean-org-row:hover {
    background: #edf4ff;
    box-shadow: 0 2px 8px rgba(20,44,110,0.08);
}

.dean-org-row:nth-child(even) {
    background: #fff;
}

.dean-org-cell {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
}

.dean-org-logo {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dean-org-name {
    font-weight: 600;
    color: #142c6e;
}

.dean-org-status {
    display: inline-block;
    font-weight: 600;
    color: #fff;
    background: #10c200;
    border-radius: 4px;
    padding: 4px 12px;
    font-size: 0.8rem;
}

.dean-org-status.inactive { 
    background: #c21d00; 
}

.dean-stats-row {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.dean-stat-card {
    flex: 1;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 10px;
    text-align: center;
}

.dean-stat-card.active {
    background: linear-gradient(135deg, #10c200 0%, #0ea600 100%);
}

.dean-stat-card.inactive {
    background: linear-gradient(135deg, #c21d00 0%, #a01800 100%);
}

.dean-stat-number {
    font-size: 1.8rem;
    font-weight: 700;
}

.dean-stat-label {
    font-size: 0.85rem;
    opacity: 0.9;
}

.dean-search-box {
    margin-bottom: 15px;
}

.dean-search-box input {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.95rem;
}

.dean-search-box input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
}
</style>

{{-- Statistics --}}
<div class="dean-stats-row">
    <div class="dean-stat-card">
        <div class="dean-stat-number">{{ $organizations->count() }}</div>
        <div class="dean-stat-label">Total Organizations</div>
    </div>
    <div class="dean-stat-card active">
        <div class="dean-stat-number">{{ $organizations->where('orgs_status', 1)->count() }}</div>
        <div class="dean-stat-label">Active</div>
    </div>
    <div class="dean-stat-card inactive">
        <div class="dean-stat-number">{{ $organizations->where('orgs_status', '!=', 1)->count() }}</div>
        <div class="dean-stat-label">Inactive</div>
    </div>
</div>

{{-- Search --}}
<div class="dean-search-box">
    <input type="text" id="deanOrgSearch" placeholder="Search organizations..." onkeyup="filterDeanOrgs()">
</div>

{{-- Organizations Table --}}
<div style="max-height: 400px; overflow-y: auto;">
    <table class="dean-org-table" id="deanOrgTable">
        <thead style="position: sticky; top: 0; z-index: 1;">
            <tr>
                <th style="width: 60px;">Logo</th>
                <th>Organization Name</th>
                <th>Type</th>
                <th>Adviser</th>
                <th style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($organizations as $org)
            @php
                $logoPath = 'images/logos/logo_default.png';
                if (!empty($org->orgs_logo)) {
                    if (Str::startsWith($org->orgs_logo, ['http://', 'https://'])) {
                        $logoPath = $org->orgs_logo;
                    } elseif (Str::contains($org->orgs_logo, '/')) {
                        $logoPath = $org->orgs_logo;
                    } else {
                        $logoPath = 'images/logos/' . $org->orgs_logo;
                    }
                }
            @endphp
            <tr class="dean-org-row">
                <td class="dean-org-cell">
                    <img src="{{ asset($logoPath) }}" 
                         alt="logo" class="dean-org-logo" 
                         onerror="this.src='{{ asset('images/logos/logo_default.png') }}'">
                </td>
                <td class="dean-org-cell dean-org-name">
                    {{ $org->orgs_displayed_name ?? $org->orgs_name }}
                </td>
                <td class="dean-org-cell">{{ $org->orgs_type ?? 'N/A' }}</td>
                <td class="dean-org-cell">{{ $org->orgs_adviser ?? 'N/A' }}</td>
                <td class="dean-org-cell" style="text-align: center;">
                    <span class="dean-org-status {{ $org->orgs_status == 1 ? '' : 'inactive' }}">
                        {{ $org->orgs_status == 1 ? 'ACTIVE' : 'INACTIVE' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="dean-org-cell text-center" style="padding: 30px;">
                    <i class="fas fa-university" style="font-size: 2rem; color: #ccc; display: block; margin-bottom: 10px;"></i>
                    <span style="color: #999;">@if(!empty($college)) No organizations found in <strong>{{ $college }}</strong>. @else No organizations found. @endif</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function filterDeanOrgs() {
    const input = document.getElementById('deanOrgSearch');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('deanOrgTable');
    const rows = table.getElementsByClassName('dean-org-row');
    
    for (let i = 0; i < rows.length; i++) {
        const orgName = rows[i].getElementsByClassName('dean-org-name')[0];
        if (orgName) {
            const txtValue = orgName.textContent || orgName.innerText;
            rows[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
        }
    }
}
</script>
