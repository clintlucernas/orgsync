{{-- Organization Hub Partial - Reusable across all dashboards --}}
{{-- Variables: $apiBaseUrl (the base URL for API calls, e.g., '/admin', '/adviser', '/director', etc.) --}}

@php
    $apiBaseUrl = $apiBaseUrl ?? '/api';
@endphp

<div id="organizationHubSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 1400px; margin: 0 auto;">
        {{-- Header --}}
        <div style="
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 30px 40px;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        ">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h1 style="margin: 0; font-size: 2rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                        <i class="fas fa-building"></i> Organization Hub
                    </h1>
                    <p style="margin: 8px 0 0 0; font-size: 1.1rem; opacity: 0.9;">
                        View all student organizations and their officers
                    </p>
                </div>
                <div id="orgHubCount" style="
                    background: rgba(255,255,255,0.2);
                    padding: 12px 24px;
                    border-radius: 50px;
                    font-size: 1.2rem;
                    font-weight: 700;
                ">
                    <i class="fas fa-users"></i> <span id="orgHubCountNumber">0</span> Organizations
                    <div style="font-size: 11px; opacity: 0.85; margin-top: 6px; font-weight: 600;">Showing all organizations (including inactive/unapproved)</div>
                </div>
            </div>
        </div>

        {{-- Filters and Search --}}
        <div style="
            background: white;
            padding: 20px 40px;
            border-bottom: 1px solid #e9ecef;
        ">
            <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                <input type="text" id="searchOrgHub" placeholder="Search organizations..." style="
                    flex: 1;
                    min-width: 250px;
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                " oninput="filterOrganizationHub()">
                <select id="filterOrgCollege" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                " onchange="filterOrganizationHub()">
                    <option value="">All Colleges</option>
                </select>
                <select id="filterOrgType" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                " onchange="filterOrganizationHub()">
                    <option value="">All Types</option>
                    <option value="CAS">CAS</option>
                    <option value="COE">COE</option>
                    <option value="CME">CME</option>
                    <option value="COT">COT</option>
                    <option value="COED">COED</option>
                    <option value="CCICT">CCICT</option>
                    <option value="Not Affiliated">Not Affiliated</option>
                </select>
                <select id="sortOrgHub" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                " onchange="filterOrganizationHub()">
                    <option value="organization_name-asc">Name (A-Z)</option>
                    <option value="organization_name-desc">Name (Z-A)</option>
                    <option value="college-asc">College (A-Z)</option>
                    <option value="created_at-desc">Newest First</option>
                </select>
                <button onclick="loadOrganizationHub()" style="
                    padding: 10px 20px;
                    background: #3b82f6;
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                ">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        {{-- Organizations Container --}}
        <div style="
            background: white;
            padding: 30px 40px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            min-height: 400px;
        ">
            {{-- Loading State --}}
            <div id="orgHubLoading" style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-spinner fa-spin fa-3x" style="color: #3b82f6; margin-bottom: 20px;"></i>
                <p style="color: #64748b; font-size: 1.1rem;">Loading organizations...</p>
            </div>

            {{-- Empty State --}}
            <div id="orgHubEmpty" style="display: none; text-align: center; padding: 60px 20px;">
                <i class="fas fa-building fa-4x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">No Organizations Found</h3>
                <p style="color: #64748b; margin: 0;">There are no accredited organizations matching your criteria.</p>
            </div>

            {{-- Organizations Grid --}}
            <div id="orgHubGrid" style="
                display: none;
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 25px;
            ">
                {{-- Organization cards will be dynamically loaded here --}}
            </div>
        </div>
    </div>
</div>

{{-- View Organization Officers Modal --}}
<div id="viewOrgOfficersModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
">
    <div style="
        background: white;
        border-radius: 16px;
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    ">
        <div style="
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <h2 id="viewOrgOfficersTitle" style="margin: 0; font-size: 1.3rem;">
                <i class="fas fa-users"></i> Organization Officers
            </h2>
            <button onclick="closeViewOrgOfficersModal()" style="
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 18px;
            ">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="viewOrgOfficersContent" style="padding: 0; max-height: 70vh; overflow-y: auto;">
            {{-- Officers will be loaded here --}}
        </div>
    </div>
</div>

{{-- View Organization Details Modal --}}
<div id="viewOrgDetailsModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
">
    <div style="
        background: white;
        border-radius: 16px;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    ">
        <div style="
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <h2 id="viewOrgDetailsTitle" style="margin: 0; font-size: 1.3rem;">
                <i class="fas fa-building"></i> Organization Details
            </h2>
            <button onclick="closeViewOrgDetailsModal()" style="
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 18px;
            ">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="viewOrgDetailsContent" style="padding: 30px; max-height: 70vh; overflow-y: auto;">
            {{-- Organization details will be loaded here --}}
        </div>
    </div>
</div>
