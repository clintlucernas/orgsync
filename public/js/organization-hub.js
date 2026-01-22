/**
 * Organization Hub JavaScript Functions
 * Shared across all dashboards
 * 
 * Required: Set ORG_HUB_API_BASE before including this script
 * Example: const ORG_HUB_API_BASE = '/admin';
 */

// Organization Hub Data Store
let organizationHubData = [];

// Show Organization Hub Section
function showOrganizationHubSection() {
    // Hide all other sections first
    if (typeof hideAllSections === 'function') {
        hideAllSections();
    }
    
    const section = document.getElementById('organizationHubSection');
    if (section) {
        section.style.display = 'block';
        loadOrganizationHub();
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Load Organizations from API
async function loadOrganizationHub() {
    const loadingDiv = document.getElementById('orgHubLoading');
    const emptyDiv = document.getElementById('orgHubEmpty');
    const gridDiv = document.getElementById('orgHubGrid');

    if (loadingDiv) loadingDiv.style.display = 'block';
    if (emptyDiv) emptyDiv.style.display = 'none';
    if (gridDiv) gridDiv.style.display = 'none';

    try {
        const apiBase = typeof ORG_HUB_API_BASE !== 'undefined' ? ORG_HUB_API_BASE : '/api';
        // Request include_all=1 so the hub displays every organization
        const response = await fetch(`${apiBase}/organization-hub?include_all=1`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            }
        });

        if (response.status === 419) {
            window.location.href = '/login';
            return;
        }

        const data = await response.json();

        if (loadingDiv) loadingDiv.style.display = 'none';

        if (data.success && data.organizations) {
            organizationHubData = data.organizations;
            
            // Populate college filter
            const collegeFilter = document.getElementById('filterOrgCollege');
            if (collegeFilter && data.colleges) {
                collegeFilter.innerHTML = '<option value="">All Colleges</option>';
                data.colleges.forEach(college => {
                    if (college) {
                        collegeFilter.innerHTML += `<option value="${college}">${college}</option>`;
                    }
                });
            }

            renderOrganizationHub(data.organizations);
        } else {
            if (emptyDiv) emptyDiv.style.display = 'block';
        }
    } catch (error) {
        console.error('Error loading organization hub:', error);
        if (loadingDiv) loadingDiv.style.display = 'none';
        if (emptyDiv) emptyDiv.style.display = 'block';
    }
}

// Filter Organizations
function filterOrganizationHub() {
    const search = document.getElementById('searchOrgHub')?.value?.toLowerCase() || '';
    const college = document.getElementById('filterOrgCollege')?.value || '';
    const orgType = document.getElementById('filterOrgType')?.value || '';
    const sortValue = document.getElementById('sortOrgHub')?.value || 'organization_name-asc';
    const [sortBy, sortDir] = sortValue.split('-');

    let filtered = organizationHubData.filter(org => {
        const matchSearch = !search || 
            org.organization_name?.toLowerCase().includes(search) ||
            org.abbreviation?.toLowerCase().includes(search) ||
            org.college?.toLowerCase().includes(search);
        const matchCollege = !college || org.college === college;
        const matchType = !orgType || org.organization_type === orgType;
        return matchSearch && matchCollege && matchType;
    });

    // Sort
    filtered.sort((a, b) => {
        let aVal = a[sortBy] || '';
        let bVal = b[sortBy] || '';
        if (sortDir === 'desc') {
            return String(bVal).localeCompare(String(aVal));
        }
        return String(aVal).localeCompare(String(bVal));
    });

    renderOrganizationHub(filtered);
}

// Render Organizations Grid
function renderOrganizationHub(organizations) {
    const gridDiv = document.getElementById('orgHubGrid');
    const emptyDiv = document.getElementById('orgHubEmpty');
    const countSpan = document.getElementById('orgHubCountNumber');

    if (countSpan) countSpan.textContent = organizations.length;

    if (organizations.length === 0) {
        if (gridDiv) gridDiv.style.display = 'none';
        if (emptyDiv) emptyDiv.style.display = 'block';
        return;
    }

    if (emptyDiv) emptyDiv.style.display = 'none';
    if (gridDiv) {
        gridDiv.style.display = 'grid';
        gridDiv.innerHTML = organizations.map(org => createOrgHubCard(org)).join('');
    }
}

// Create Organization Card HTML
function createOrgHubCard(org) {
    const logoUrl = org.logo_path ? `/storage/${org.logo_path}` : null;
    const orgName = org.organization_name || 'Unknown Organization';
    const escapedName = orgName.replace(/'/g, "\\'").replace(/"/g, '&quot;');
    const typeLabel = org.organization_type || 'N/A';
    const typeBadgeColor = typeLabel === 'Not Affiliated' ? '#6b7280' : '#3b82f6';
    
    return `
        <div class="org-hub-card" style="
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        " onclick="viewOrganizationDetails('${org.orgsync_organization_id}', '${escapedName}')" 
           onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)';this.style.transform='translateY(-2px)'" 
           onmouseout="this.style.boxShadow='none';this.style.transform='translateY(0)'">
            <div style="display: flex; gap: 16px; align-items: flex-start;">
                ${logoUrl ? 
                    `<img src="${logoUrl}" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                     <div style="display: none; width: 60px; height: 60px; border-radius: 10px; background: linear-gradient(135deg, #3b82f6, #1e40af); align-items: center; justify-content: center; color: white; font-size: 24px;"><i class="fas fa-building"></i></div>` :
                    `<div style="width: 60px; height: 60px; border-radius: 10px; background: linear-gradient(135deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;"><i class="fas fa-building"></i></div>`
                }
                <div style="flex: 1; min-width: 0;">
                    <h3 style="margin: 0 0 4px; font-size: 16px; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${orgName}">${orgName}</h3>
                    <p style="margin: 0 0 8px; font-size: 13px; color: #3b82f6; font-weight: 600;">${org.abbreviation || ''}</p>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <span style="background: #dbeafe; color: ${typeBadgeColor}; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">${typeLabel}</span>
                        <span style="background: #f0fdf4; color: #059669; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;"><i class="fas fa-check-circle"></i> Accredited</span>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 13px; color: #64748b;"><i class="fas fa-graduation-cap"></i> ${org.college || 'N/A'}</span>
                    <span style="font-size: 13px; color: #64748b;"><i class="fas fa-users"></i> ${org.officer_count || 0} Officers</span>
                </div>
                <div style="display: flex; gap: 8px; margin-top: 12px;">
                    <button onclick="event.stopPropagation(); viewOrganizationOfficers('${org.orgsync_organization_id}', '${escapedName}')" style="
                        flex: 1;
                        padding: 8px 12px;
                        background: #eff6ff;
                        color: #1e40af;
                        border: 1px solid #bfdbfe;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 12px;
                        font-weight: 600;
                    ">
                        <i class="fas fa-users"></i> View Officers
                    </button>
                    <button onclick="event.stopPropagation(); viewOrganizationDetails('${org.orgsync_organization_id}', '${escapedName}')" style="
                        flex: 1;
                        padding: 8px 12px;
                        background: #f0fdf4;
                        color: #059669;
                        border: 1px solid #bbf7d0;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 12px;
                        font-weight: 600;
                    ">
                        <i class="fas fa-info-circle"></i> Details
                    </button>
                </div>
            </div>
        </div>
    `;
}

// View Organization Officers Modal
async function viewOrganizationOfficers(orgsId, orgName) {
    const modal = document.getElementById('viewOrgOfficersModal');
    const title = document.getElementById('viewOrgOfficersTitle');
    const content = document.getElementById('viewOrgOfficersContent');

    if (title) title.innerHTML = `<i class="fas fa-users"></i> ${orgName} - Officers`;
    if (content) content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #3b82f6;"></i><p style="color: #64748b; margin-top: 16px;">Loading officers...</p></div>';
    if (modal) modal.style.display = 'flex';

    try {
        const apiBase = typeof ORG_HUB_API_BASE !== 'undefined' ? ORG_HUB_API_BASE : '/api';
        const response = await fetch(`${apiBase}/organization-hub/${orgsId}/officers`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success && data.officers && data.officers.length > 0) {
            content.innerHTML = `
                <div style="padding: 0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Name</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Student ID</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Position</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Program</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">College</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Section</th>
                                <th style="padding: 14px 20px; text-align: left; font-weight: 600; color: #475569;">Department</th>
                                <th style="padding: 14px 20px; text-align: center; font-weight: 600; color: #475569;">COR</th>
                                <th style="padding: 14px 20px; text-align: center; font-weight: 600; color: #475569;">Signature</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.officers.map((officer, index) => `
                                <tr style="border-bottom: 1px solid #e2e8f0; ${index % 2 === 0 ? 'background: white;' : 'background: #fafafa;'}">
                                    <td style="padding: 14px 20px; color: #1e293b; font-weight: 500;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: 600;">
                                                ${(officer.stud_full_name || officer.offi_det_full_name || 'N').charAt(0).toUpperCase()}
                                            </div>
                                            ${officer.stud_full_name || officer.offi_det_full_name || 'N/A'}
                                        </div>
                                    </td>
                                    <td style="padding: 14px 20px; color: #64748b; font-family: monospace;">${officer.stud_id_number || 'N/A'}</td>
                                    <td style="padding: 14px 20px;">
                                        <span style="background: ${getPositionColor(officer.offi_det_position)}; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                            ${officer.offi_det_position || 'N/A'}
                                        </span>
                                    </td>
                                    <td style="padding: 14px 20px; color: #64748b;">${officer.offi_det_program || 'N/A'}</td>
                                    <td style="padding: 14px 20px; color: #64748b;">${officer.offi_det_college || 'N/A'}</td>
                                    <td style="padding: 14px 20px; color: #64748b;">${officer.offi_det_section || 'N/A'}</td>
                                    <td style="padding: 14px 20px; color: #64748b;">${officer.offi_det_department || 'N/A'}</td>
                                    <td style="padding: 14px 20px; text-align: center; color: #64748b;">${officer.offi_det_cor_path ? `<a href="/storage/${officer.offi_det_cor_path}" target="_blank" style="color:#3b82f6;"><i class="fas fa-file-pdf"></i></a>` : 'N/A'}</td>
                                    <td style="padding: 14px 20px; text-align: center; color: #64748b;">${officer.offi_det_signature_path ? `<img src="/storage/${officer.offi_det_signature_path}" alt="signature" style="height:28px; border-radius:4px;">` : 'N/A'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        } else {
            content.innerHTML = `
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-user-slash fa-4x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                    <h3 style="color: #475569; margin: 0 0 10px 0;">No Officers Found</h3>
                    <p style="color: #64748b; margin: 0;">This organization has no registered officers yet.</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading officers:', error);
        content.innerHTML = `
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-exclamation-triangle fa-4x" style="color: #ef4444; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">Failed to Load Officers</h3>
                <p style="color: #64748b; margin: 0;">Please try again later.</p>
            </div>
        `;
    }
}

// Get position badge color
function getPositionColor(position) {
    const colors = {
        'President': '#dbeafe; color: #1e40af',
        'Vice President': '#e0e7ff; color: #4338ca',
        'Secretary': '#fef3c7; color: #b45309',
        'Treasurer': '#d1fae5; color: #065f46',
        'Auditor': '#fce7f3; color: #be185d',
        'P.R.O.': '#e0f2fe; color: #0369a1',
        'Business Manager': '#f3e8ff; color: #7c3aed'
    };
    return colors[position] || '#f1f5f9; color: #475569';
}

// View Organization Details Modal
async function viewOrganizationDetails(orgsId, orgName) {
    const modal = document.getElementById('viewOrgDetailsModal');
    const title = document.getElementById('viewOrgDetailsTitle');
    const content = document.getElementById('viewOrgDetailsContent');

    if (title) title.innerHTML = `<i class="fas fa-building"></i> ${orgName}`;
    if (content) content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #10b981;"></i><p style="color: #64748b; margin-top: 16px;">Loading organization details...</p></div>';
    if (modal) modal.style.display = 'flex';

    try {
        const apiBase = typeof ORG_HUB_API_BASE !== 'undefined' ? ORG_HUB_API_BASE : '/api';
        const response = await fetch(`${apiBase}/organization-hub/${orgsId}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success && data.organization) {
            const org = data.organization;
            const logoUrl = org.logo_path ? `/storage/${org.logo_path}` : null;
            
            content.innerHTML = `
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        ${logoUrl ? 
                            `<img src="${logoUrl}" style="width: 120px; height: 120px; border-radius: 16px; object-fit: cover; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">` :
                            `<div style="width: 120px; height: 120px; border-radius: 16px; background: linear-gradient(135deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);"><i class="fas fa-building"></i></div>`
                        }
                    </div>
                    <div style="flex: 1; min-width: 300px;">
                        <h2 style="margin: 0 0 8px; color: #1e293b; font-size: 1.5rem;">${org.organization_name || 'N/A'}</h2>
                        <p style="margin: 0 0 16px; color: #3b82f6; font-size: 1.1rem; font-weight: 600;">${org.abbreviation || ''}</p>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                            <div style="background: #f8fafc; padding: 12px 16px; border-radius: 8px;">
                                <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Type</label>
                                <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.organization_type || 'N/A'}</p>
                            </div>
                            <div style="background: #f8fafc; padding: 12px 16px; border-radius: 8px;">
                                <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">College</label>
                                <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.organization_college || org.college || 'N/A'}</p>
                            </div>
                            <div style="background: #f8fafc; padding: 12px 16px; border-radius: 8px;">
                                <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Email</label>
                                <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.organization_email || org.email || 'N/A'}</p>
                            </div>
                            <div style="background: #f8fafc; padding: 12px 16px; border-radius: 8px;">
                                <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Facebook</label>
                                <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.organization_facebook ? `<a href="${org.organization_facebook}" target="_blank" style="color: #3b82f6;">${org.organization_facebook}</a>` : 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr style="margin: 24px 0; border: none; border-top: 1px solid #e2e8f0;">
                
                <h3 style="margin: 0 0 16px; color: #1e293b; font-size: 1rem;"><i class="fas fa-user-tie" style="color: #059669;"></i> Adviser Information</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <div style="background: #f0fdf4; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #10b981;">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Adviser Name</label>
                        <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.adviser_name || 'N/A'}</p>
                    </div>
                    <div style="background: #f0fdf4; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #10b981;">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Adviser Email</label>
                        <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.adviser_email || 'N/A'}</p>
                    </div>
                </div>
                
                <hr style="margin: 24px 0; border: none; border-top: 1px solid #e2e8f0;">
                
                <h3 style="margin: 0 0 16px; color: #1e293b; font-size: 1rem;"><i class="fas fa-crown" style="color: #f59e0b;"></i> President Information</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <div style="background: #fffbeb; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #f59e0b;">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">President Name</label>
                        <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.president_name || 'N/A'}</p>
                    </div>
                    <div style="background: #fffbeb; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #f59e0b;">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">President Email</label>
                        <p style="margin: 4px 0 0; color: #1e293b; font-weight: 500;">${org.president_email || 'N/A'}</p>
                    </div>
                </div>
                
                <div style="margin-top: 24px; text-align: center;">
                    <button onclick="closeViewOrgDetailsModal(); viewOrganizationOfficers('${orgsId}', '${orgName.replace(/'/g, "\\'")}')" style="
                        padding: 12px 24px;
                        background: linear-gradient(135deg, #3b82f6, #1e40af);
                        color: white;
                        border: none;
                        border-radius: 8px;
                        cursor: pointer;
                        font-weight: 600;
                        font-size: 14px;
                    ">
                        <i class="fas fa-users"></i> View All Officers
                    </button>
                </div>
            `;
        } else {
            content.innerHTML = `
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-exclamation-circle fa-4x" style="color: #ef4444; margin-bottom: 20px;"></i>
                    <h3 style="color: #475569; margin: 0 0 10px 0;">Organization Not Found</h3>
                    <p style="color: #64748b; margin: 0;">Unable to load organization details.</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading organization details:', error);
        content.innerHTML = `
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-exclamation-triangle fa-4x" style="color: #ef4444; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">Failed to Load Details</h3>
                <p style="color: #64748b; margin: 0;">Please try again later.</p>
            </div>
        `;
    }
}

// Close modals
function closeViewOrgOfficersModal() {
    const modal = document.getElementById('viewOrgOfficersModal');
    if (modal) modal.style.display = 'none';
}

function closeViewOrgDetailsModal() {
    const modal = document.getElementById('viewOrgDetailsModal');
    if (modal) modal.style.display = 'none';
}

// Close modals on outside click
document.addEventListener('click', function(event) {
    const officersModal = document.getElementById('viewOrgOfficersModal');
    const detailsModal = document.getElementById('viewOrgDetailsModal');
    
    if (event.target === officersModal) {
        closeViewOrgOfficersModal();
    }
    if (event.target === detailsModal) {
        closeViewOrgDetailsModal();
    }
});

// Close modals on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeViewOrgOfficersModal();
        closeViewOrgDetailsModal();
    }
});
// Auto-load Organization Hub when section becomes visible
document.addEventListener('DOMContentLoaded', function() {
    // Listen for clicks on organization-hub navigation items
    document.querySelectorAll('[data-section="organization-hub"]').forEach(function(link) {
        link.addEventListener('click', function() {
            // Small delay to allow section to become visible
            setTimeout(function() {
                loadOrganizationHub();
            }, 300);
        });
    });
    
    // Also check if organization-hub is the initial section (from URL params)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('section') === 'organization-hub') {
        setTimeout(function() {
            loadOrganizationHub();
        }, 500);
    }
});