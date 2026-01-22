@extends('layouts.dashboard')

@section('title', 'Student Organization Dashboard | OrgSync+')

@section('dashboard-title', 'Student Organization Dashboard')

@section('sidebar')
{{-- Student Organization Sidebar with menu items from the image --}}
@php
    $userRole = session('user_role', 'organization');
    // organization_limited OR basic 'organization' role = Limited Access (SAS approved only)
    // organization_full = Full Access (CD approved with adviser selected)
    $isLimitedAccess = in_array(strtolower($userRole), ['organization_limited', 'organization']);
    $isFullAccess = in_array(strtolower($userRole), ['organization_full']);
@endphp
<div class="sidebar" id="orgSidebar">
    <div class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="true">
            <i class="fas fa-bars menu-icon"></i>
            <span class="menu-label">MENU</span>
        </button>
    </div>

    <ul class="menu">
        {{-- Show limited menu items only for organizations with limited access (waiting for CD final approval) --}}
        @if($isLimitedAccess)
            <li class="menu-item">
                <a href="#" data-section="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" data-section="announcement">
                    <i class="fas fa-bullhorn"></i>
                    <span>Announcement</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" data-section="calendar">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Calendar</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('organization.accreditation.status') }}" data-section="accreditation">
                    <i class="fas fa-certificate"></i>
                    <span>Accreditation</span>
                </a>
            </li>
        @else
            {{-- Full access menu items (CD approved organizations) --}}
            <li class="menu-item">
                <a href="#" data-section="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" data-section="announcement">
                    <i class="fas fa-bullhorn"></i>
                    <span>Announcement</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" data-section="calendar">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Calendar</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" data-section="leaderboard">
                    <i class="fas fa-trophy"></i>
                    <span>Leaderboard</span>
                </a>
            </li>
            {{-- Operations menu (contains Accreditation status) - Only for CD approved (Full Access) --}}
            @php
                $isAccreditationRoute = request()->routeIs('organization.accreditation.*');
            @endphp
            <li class="menu-item has-submenu {{ $isAccreditationRoute ? 'active' : '' }}">
                <a href="#" class="submenu-toggle {{ $isAccreditationRoute ? 'active' : '' }}" aria-haspopup="true" aria-expanded="{{ $isAccreditationRoute ? 'true' : 'false' }}">
                    <i class="fas fa-briefcase"></i>
                    <span>Operations</span>
                    <i class="fas fa-chevron-down submenu-arrow" aria-hidden="true"></i>
                </a>
                <ul class="submenu" style="{{ $isAccreditationRoute ? 'max-height: 600px;' : '' }}">
                    <li>
                        <a href="#" data-section="organization">
                            <span>Organization</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('organization.accreditation.status') }}" data-section="accreditation" class="{{ $isAccreditationRoute ? 'active' : '' }}">
                            <span>Accreditation</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="requests">
                            <span>Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="approved-events">
                            <span>Events</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="finance">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
    </ul>
</div>
@endsection

@section('main-content')


{{-- Accreditation Status Section - Full Timeline Display --}}
<div id="accreditationSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        {{-- Header --}}
        <div style="
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 16px 16px 0 0;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        ">
            @if(isset($organization->logo_path) && $organization->logo_path)
                <img src="{{ asset('storage/' . $organization->logo_path) }}" 
                     alt="{{ $organization->organization_name ?? 'Organization' }} Logo" 
                     style="
                         width: 100px;
                         height: 100px;
                         border-radius: 50%;
                         object-fit: cover;
                         border: 4px solid white;
                         margin-bottom: 20px;
                         box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                     ">
            @endif
            <h1 style="margin: 10px 0; font-size: 2rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                {{ $organization->organization_name ?? 'CebuTech Multi-Faith Community' }}
            </h1>
            <p style="font-size: 1.1rem; opacity: 0.9; margin: 5px 0;">
                {{ $organization->abbreviation ?? 'CMFC' }}
            </p>
        </div>

        {{-- Timeline Container --}}
        <div style="
            background: white;
            padding: 40px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        ">
            @php
                $isFullyAccredited = (($organization->status ?? '') === 'approved' || ($organization->final_status ?? '') === 'approved');
            @endphp

            @if($isFullyAccredited)
            {{-- Fully Accredited Congratulations Display --}}
            <div style="text-align: center; padding: 40px 20px;">
                {{-- Organization Logo with Animated Badge --}}
                <div style="
                    width: 150px;
                    height: 150px;
                    margin: 0 auto 30px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 10px 40px rgba(40, 167, 69, 0.4);
                    animation: badgePulse 2s ease-in-out infinite;
                    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                    padding: 8px;
                    position: relative;
                ">
                    @if(isset($organization->logo_path) && $organization->logo_path)
                        <img src="{{ asset('storage/' . $organization->logo_path) }}" 
                             alt="{{ $organization->organization_name ?? 'Organization' }} Logo"
                             style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; background: white;">
                    @else
                        <div style="
                            width: 100%;
                            height: 100%;
                            border-radius: 50%;
                            background: white;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 60px;
                            font-weight: 700;
                            color: #28a745;
                        ">
                            {{ strtoupper(substr($organization->abbreviation ?? $organization->organization_name ?? 'O', 0, 1)) }}
                        </div>
                    @endif
                    {{-- Accredited badge overlay --}}
                    <div style="
                        position: absolute;
                        bottom: 0;
                        right: 0;
                        width: 45px;
                        height: 45px;
                        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 3px solid white;
                        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
                    ">
                        <i class="fas fa-check" style="font-size: 20px; color: white;"></i>
                    </div>
                </div>
                
                <h2 style="
                    color: #28a745;
                    font-size: 2.2rem;
                    margin-bottom: 15px;
                    font-weight: 700;
                ">
                    🎉 Congratulations! 🎉
                </h2>
                
                <p style="
                    font-size: 1.3rem;
                    color: #333;
                    margin-bottom: 10px;
                    font-weight: 600;
                ">
                    You are now a Fully Accredited Organization!
                </p>
                
                <p style="
                    font-size: 1rem;
                    color: #666;
                    max-width: 600px;
                    margin: 0 auto 30px;
                    line-height: 1.6;
                ">
                    Your organization has successfully completed all accreditation requirements and has been officially recognized by the institution.
                </p>

                {{-- Accreditation Details Card --}}
                <div style="
                    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                    border-radius: 16px;
                    padding: 30px;
                    max-width: 500px;
                    margin: 0 auto;
                    border: 2px solid #28a745;
                ">
                    <div style="
                        width: 80px;
                        height: 80px;
                        margin: 0 auto 20px;
                        background: white;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                    ">
                        <i class="fas fa-certificate" style="font-size: 40px; color: #28a745;"></i>
                    </div>
                    
                    <h3 style="color: #155724; margin-bottom: 20px; font-size: 1.3rem;">
                        <i class="fas fa-check-circle"></i> Accreditation Certificate
                    </h3>
                    
                    <div style="text-align: left; color: #155724;">
                        <p style="margin: 10px 0; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 8px;">
                            <strong><i class="fas fa-building" style="width: 20px;"></i> Organization:</strong><br>
                            {{ $organization->organization_name ?? 'N/A' }}
                        </p>
                        <p style="margin: 10px 0; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 8px;">
                            <strong><i class="fas fa-tag" style="width: 20px;"></i> Abbreviation:</strong><br>
                            {{ $organization->abbreviation ?? 'N/A' }}
                        </p>
                        <p style="margin: 10px 0; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 8px;">
                            <strong><i class="fas fa-calendar-check" style="width: 20px;"></i> Status:</strong><br>
                            <span style="color: #28a745; font-weight: 700;">✓ ACCREDITED</span>
                        </p>
                        @if(isset($organization->cd_reviewed_at) && $organization->cd_reviewed_at)
                        <p style="margin: 10px 0; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 8px;">
                            <strong><i class="fas fa-clock" style="width: 20px;"></i> Accredited On:</strong><br>
                            {{ \Carbon\Carbon::parse($organization->cd_reviewed_at)->format('F d, Y') }}
                        </p>
                        @endif
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <button onclick="showOrganizationProfile()" style="
                        padding: 12px 25px;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        border: none;
                        border-radius: 10px;
                        font-size: 1rem;
                        font-weight: 600;
                        cursor: pointer;
                        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
                        transition: transform 0.2s, box-shadow 0.2s;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.5)';"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)';">
                        <i class="fas fa-user-circle"></i> View Organization Profile
                    </button>
                    <button onclick="toggleTimelineDetails()" style="
                        padding: 12px 25px;
                        background: white;
                        color: #667eea;
                        border: 2px solid #667eea;
                        border-radius: 10px;
                        font-size: 1rem;
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.2s;
                    " onmouseover="this.style.background='#667eea'; this.style.color='white';"
                       onmouseout="this.style.background='white'; this.style.color='#667eea';">
                        <i class="fas fa-history"></i> View Approval Timeline
                    </button>
                </div>
            </div>

            {{-- Collapsible Timeline Details (hidden by default for accredited orgs) --}}
            <div id="timelineDetails" style="display: none; margin-top: 30px; padding-top: 30px; border-top: 2px dashed #e5e7eb;">
                <h3 style="margin-bottom: 20px; color: #333; text-align: center; font-size: 1.4rem;">
                    <i class="fas fa-history"></i> Approval Timeline History
                </h3>
            @else
            <h2 style="margin-bottom: 30px; color: #333; text-align: center; font-size: 1.8rem;">
                Application Status Timeline
            </h2>
            @endif
            
            {{-- SAS Approval (Recommending Approval) --}}
            <div class="stage-card {{ ($organization->sas_approval_status ?? 'pending') === 'approved' ? 'approved' : (($organization->sas_approval_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                 style="
                     display: flex;
                     gap: 20px;
                     padding: 25px;
                     margin-bottom: 20px;
                     border-radius: 12px;
                     background: {{ ($organization->sas_approval_status ?? 'pending') === 'approved' ? '#d4edda' : (($organization->sas_approval_status ?? 'pending') === 'rejected' ? '#ffebee' : '#fff3cd') }};
                     border-left: 5px solid {{ ($organization->sas_approval_status ?? 'pending') === 'approved' ? '#28a745' : (($organization->sas_approval_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};
                     box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                 ">
                <div style="
                    font-size: 2.5rem;
                    min-width: 60px;
                    text-align: center;
                    color: {{ ($organization->sas_approval_status ?? 'pending') === 'approved' ? '#28a745' : (($organization->sas_approval_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};
                ">
                    @if(($organization->sas_approval_status ?? 'pending') === 'approved')
                        <i class="fas fa-check-circle"></i>
                    @elseif(($organization->sas_approval_status ?? 'pending') === 'rejected')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-clock loading-pulse"></i>
                    @endif
                </div>
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0; color: #333; font-size: 1.3rem;">SAS Approval</h3>
                    
                    @if(($organization->sas_approval_status ?? 'pending') === 'approved')
                        <div style="
                            background: rgba(40, 167, 69, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #28a745;">
                                <i class="fas fa-check"></i> RECOMMENDED FOR APPROVAL
                            </p>
                            <p style="margin: 5px 0; color: #155724; font-size: 0.9rem;">
                                Your application has been reviewed and recommended for Campus Director approval.
                            </p>
                            @if(isset($organization->sas_reviewed_by) && $organization->sas_reviewed_by)
                                <p style="margin: 5px 0; color: #155724; font-size: 0.95rem;">
                                    <strong>Recommended by:</strong> {{ $organization->sas_reviewed_by }} (SAS Admin)
                                </p>
                            @endif
                            @if(isset($organization->sas_reviewed_at) && $organization->sas_reviewed_at)
                                <p style="margin: 5px 0; color: #155724; font-size: 0.95rem;">
                                    <strong>Date and Time:</strong> {{ \Carbon\Carbon::parse($organization->sas_reviewed_at)->format('F d, Y \a\t h:i A') }}
                                </p>
                            @endif
                        </div>
                    @elseif(($organization->sas_approval_status ?? 'pending') === 'rejected')
                        <div style="
                            background: rgba(220, 53, 69, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #dc3545;">
                                <i class="fas fa-times"></i> REJECTED
                            </p>
                            @if(isset($organization->sas_reviewed_by) && $organization->sas_reviewed_by)
                                <p style="margin: 5px 0; color: #721c24; font-size: 0.95rem;">
                                    <strong>Reviewed by:</strong> {{ $organization->sas_reviewed_by }}
                                </p>
                            @endif
                            @if(isset($organization->sas_reviewed_at) && $organization->sas_reviewed_at)
                                <p style="margin: 5px 0; color: #721c24; font-size: 0.95rem;">
                                    <strong>Date and Time:</strong> {{ \Carbon\Carbon::parse($organization->sas_reviewed_at)->format('F d, Y \a\t h:i A') }}
                                </p>
                            @endif
                        </div>
                    @else
                        <div style="
                            background: rgba(255, 193, 7, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #856404;">
                                <i class="fas fa-hourglass-half loading-spin"></i> PENDING
                            </p>
                            <p style="margin: 5px 0; color: #856404; font-size: 0.9rem;">
                                Your application is waiting for SAS Admin or Co-SAS Staff review.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Campus Director Approval - Grants Full OrgSync+ Access --}}
            <div class="stage-card {{ ($organization->cd_approval_status ?? 'pending') === 'approved' ? 'approved' : (($organization->cd_approval_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                 style="
                     display: flex;
                     gap: 20px;
                     padding: 25px;
                     margin-bottom: 20px;
                     border-radius: 12px;
                     background: {{ ($organization->cd_approval_status ?? 'pending') === 'approved' ? '#d4edda' : (($organization->cd_approval_status ?? 'pending') === 'rejected' ? '#ffebee' : '#fff3cd') }};
                     border-left: 5px solid {{ ($organization->cd_approval_status ?? 'pending') === 'approved' ? '#28a745' : (($organization->cd_approval_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};
                     box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                 ">
                <div style="
                    font-size: 2.5rem;
                    min-width: 60px;
                    text-align: center;
                    color: {{ ($organization->cd_approval_status ?? 'pending') === 'approved' ? '#28a745' : (($organization->cd_approval_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};
                ">
                    @if(($organization->cd_approval_status ?? 'pending') === 'approved')
                        <i class="fas fa-check-circle"></i>
                    @elseif(($organization->cd_approval_status ?? 'pending') === 'rejected')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-clock loading-pulse"></i>
                    @endif
                </div>
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0; color: #333; font-size: 1.3rem;">Campus Director Approval</h3>
                    
                    @if(($organization->cd_approval_status ?? 'pending') === 'approved')
                        <div style="
                            background: rgba(40, 167, 69, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #28a745;">
                                <i class="fas fa-check"></i> APPROVED - Full OrgSync+ Access Granted
                            </p>
                            <p style="margin: 5px 0; color: #155724; font-size: 0.9rem;">
                                Your organization now has full access to OrgSync+ using your Accreditation Portal credentials.
                            </p>
                            @if(isset($organization->cd_reviewed_by) && $organization->cd_reviewed_by)
                                <p style="margin: 5px 0; color: #155724; font-size: 0.95rem;">
                                    <strong>Approved by:</strong> {{ $organization->cd_reviewed_by }} (Campus Director)
                                </p>
                            @endif
                            @if(isset($organization->cd_reviewed_at) && $organization->cd_reviewed_at)
                                <p style="margin: 5px 0; color: #155724; font-size: 0.95rem;">
                                    <strong>Date and Time:</strong> {{ \Carbon\Carbon::parse($organization->cd_reviewed_at)->format('F d, Y \a\t h:i A') }}
                                </p>
                            @endif
                        </div>
                    @elseif(($organization->cd_approval_status ?? 'pending') === 'rejected')
                        <div style="
                            background: rgba(220, 53, 69, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #dc3545;">
                                <i class="fas fa-times"></i> REJECTED
                            </p>
                            @if(isset($organization->cd_reviewed_by) && $organization->cd_reviewed_by)
                                <p style="margin: 5px 0; color: #721c24; font-size: 0.95rem;">
                                    <strong>Reviewed by:</strong> {{ $organization->cd_reviewed_by }}
                                </p>
                            @endif
                            @if(isset($organization->cd_reviewed_at) && $organization->cd_reviewed_at)
                                <p style="margin: 5px 0; color: #721c24; font-size: 0.95rem;">
                                    <strong>Date and Time:</strong> {{ \Carbon\Carbon::parse($organization->cd_reviewed_at)->format('F d, Y \a\t h:i A') }}
                                </p>
                            @endif
                        </div>
                    @else
                        <div style="
                            background: rgba(255, 193, 7, 0.15);
                            padding: 15px;
                            border-radius: 8px;
                            margin-top: 10px;
                        ">
                            <p style="margin: 0 0 8px 0; font-size: 1.2rem; font-weight: bold; color: #856404;">
                                <i class="fas fa-hourglass-half loading-spin"></i> PENDING
                            </p>
                            <p style="margin: 5px 0; color: #856404; font-size: 0.9rem;">
                                Awaiting Campus Director review after SAS approval.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Final Accreditation Status --}}
            <div class="stage-card {{ ($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved' ? 'approved' : 'pending' }}"
                 style="
                     display: flex;
                     gap: 20px;
                     padding: 25px;
                     border-radius: 12px;
                     background: {{ ($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved' ? '#d4edda' : '#fff3cd' }};
                     border-left: 5px solid {{ ($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved' ? '#28a745' : '#ffc107' }};
                     box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                 ">
                <div style="
                    font-size: 2.5rem;
                    min-width: 60px;
                    text-align: center;
                    color: {{ ($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved' ? '#28a745' : '#ffc107' }};
                ">
                    @if(($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved')
                        <i class="fas fa-certificate"></i>
                    @else
                        <i class="fas fa-hourglass-half"></i>
                    @endif
                </div>
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0; color: #333; font-size: 1.3rem;">Final Accreditation Status</h3>
                    <p style="margin: 5px 0; font-size: 1rem;">
                        Status: <strong>{{ ucfirst(str_replace('_', ' ', $organization->status ?? $organization->final_status ?? 'Under_review')) }}</strong>
                    </p>
                    @if(($organization->status ?? 'under_review') === 'approved' || ($organization->final_status ?? '') === 'approved')
                        <div style="
                            margin: 15px 0;
                            padding: 15px;
                            border-radius: 8px;
                            background: rgba(40, 167, 69, 0.1);
                            color: #28a745;
                            font-weight: 500;
                        ">
                            <i class="fas fa-check"></i> Your organization has been accredited!
                        </div>
                    @else
                        <div style="
                            margin: 15px 0;
                            padding: 15px;
                            border-radius: 8px;
                            background: rgba(23, 162, 184, 0.1);
                            color: #17a2b8;
                            font-weight: 500;
                        ">
                            <i class="fas fa-info-circle"></i> Your application is being processed.
                        </div>
                    @endif
                </div>
            </div>

            @if($isFullyAccredited)
            </div>{{-- End of timelineDetails --}}
            @endif
        </div>
    </div>
</div>

<style>
@keyframes badgePulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 40px rgba(40, 167, 69, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 15px 50px rgba(40, 167, 69, 0.6);
    }
}

/* Finance Report Modal - Ensure inputs are interactive */
#financeReportModal {
    z-index: 9999 !important;
}

#financeReportModal .modal-dialog {
    z-index: 10000 !important;
    pointer-events: auto !important;
}

#financeReportModal .modal-content {
    pointer-events: auto !important;
}

#financeReportModal .modal-body {
    pointer-events: auto !important;
}

#financeReportModal input,
#financeReportModal textarea,
#financeReportModal select,
#financeReportModal button,
#financeReportModal .form-control {
    pointer-events: auto !important;
    position: relative;
    z-index: 1;
}

#financeReportModal .modal-backdrop {
    z-index: 9998 !important;
}

/* View Finance Report Modal - Ensure inputs are interactive */
#viewFinanceReportModal {
    z-index: 9999 !important;
}

#viewFinanceReportModal .modal-dialog {
    z-index: 10000 !important;
    pointer-events: auto !important;
}

#viewFinanceReportModal .modal-content {
    pointer-events: auto !important;
}

/* Global modal interaction fix */
.modal {
    pointer-events: auto !important;
}

.modal.show {
    pointer-events: auto !important;
}

.modal-dialog {
    pointer-events: auto !important;
}

.modal-content {
    pointer-events: auto !important;
}

/* Ensure main content is always interactive when no modal is open */
.main-content {
    pointer-events: auto;
}

/* Event Details Modal Scrollable Styles */
#eventDetailsModal {
    z-index: 9999 !important;
}

#eventDetailsModal .modal-dialog {
    max-height: 90vh !important;
    margin: 1.75rem auto;
    z-index: 10000 !important;
    pointer-events: auto !important;
}

#eventDetailsModal .modal-content {
    max-height: 85vh !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    pointer-events: auto !important;
}

#eventDetailsModal .modal-header {
    flex-shrink: 0;
    position: sticky;
    top: 0;
    z-index: 10;
}

#eventDetailsModal .modal-body {
    overflow-y: auto !important;
    flex: 1 1 auto;
    max-height: calc(85vh - 140px) !important;
    pointer-events: auto !important;
}

#eventDetailsModal button,
#eventDetailsModal a,
#eventDetailsModal input {
    pointer-events: auto !important;
}

#eventDetailsModal .modal-footer {
    flex-shrink: 0;
    position: sticky;
    bottom: 0;
    background: white;
}

#eventDetailsModal .modal-body::-webkit-scrollbar {
    width: 8px;
}

#eventDetailsModal .modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

#eventDetailsModal .modal-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

#eventDetailsModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}
</style>

<script>
function toggleTimelineDetails() {
    const timelineDetails = document.getElementById('timelineDetails');
    if (timelineDetails) {
        if (timelineDetails.style.display === 'none') {
            timelineDetails.style.display = 'block';
        } else {
            timelineDetails.style.display = 'none';
        }
    }
}
</script>

{{-- Events Choice Section - Clean Display --}}
<div id="eventsChoiceSection" style="display: none; padding: 60px 20px;">
    <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
        <!-- Events Button -->
        <button onclick="handleEventsChoice('events')" class="events-choice-btn" style="
            background: #fff;
            border: none;
            border-radius: 16px;
            padding: 40px 36px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 240px;
            text-align: center;
        ">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#667eea" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 16px;">
                <rect x="3" y="5" width="18" height="16" rx="4" fill="#e9eafe" stroke="#667eea"/>
                <line x1="16" y1="3" x2="16" y2="7" stroke="#667eea"/>
                <line x1="8" y1="3" x2="8" y2="7" stroke="#667eea"/>
                <rect x="7" y="11" width="2" height="2" rx="0.5" fill="#667eea"/>
                <rect x="11" y="11" width="2" height="2" rx="0.5" fill="#667eea"/>
                <rect x="15" y="11" width="2" height="2" rx="0.5" fill="#667eea"/>
            </svg>
            <h3 style="color: #667eea; font-size: 20px; font-weight: 700; margin: 0;">Events</h3>
            <p style="color: #64748b; font-size: 14px; margin: 8px 0 0 0;">Manage organization events</p>
        </button>
        
        <!-- Other Concerns Button -->
        <button onclick="handleEventsChoice('other-concerns')" class="events-choice-btn" style="
            background: #fff;
            border: none;
            border-radius: 16px;
            padding: 40px 36px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 240px;
            text-align: center;
        ">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#764ba2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 16px;">
                <rect x="4" y="3" width="16" height="18" rx="3" fill="#f3eafe" stroke="#764ba2"/>
                <line x1="8" y1="8" x2="16" y2="8" stroke="#764ba2"/>
                <line x1="8" y1="12" x2="16" y2="12" stroke="#764ba2"/>
                <line x1="8" y1="16" x2="12" y2="16" stroke="#764ba2"/>
                <rect x="14" y="15" width="4" height="4" rx="1" fill="#ffb300" stroke="#764ba2"/>
            </svg>
            <h3 style="color: #764ba2; font-size: 20px; font-weight: 700; margin: 0;">Other Concerns</h3>
            <p style="color: #64748b; font-size: 14px; margin: 8px 0 0 0;">Submit other requests</p>
        </button>
    </div>
</div>

{{-- Event Actions Section --}}
<div id="eventActionsSection" style="display: none; padding: 60px 20px;">
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; flex-direction: column; gap: 20px; align-items: center;">
            <!-- Create an Event Button -->
            <button onclick="handleEventAction('create')" class="event-action-btn" style="
                background: #fff;
                border: 2px solid #667eea;
                border-radius: 12px;
                padding: 24px 32px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 2px 12px rgba(0,0,0,0.06);
                display: flex;
                align-items: center;
                gap: 20px;
                text-align: left;
                width: 100%;
                max-width: 500px;
            ">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#667eea" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" fill="#e9eafe"/>
                    <line x1="12" y1="8" x2="12" y2="16" stroke="#667eea"/>
                    <line x1="8" y1="12" x2="16" y2="12" stroke="#667eea"/>
                </svg>
                <div>
                    <h3 style="color: #667eea; font-size: 18px; font-weight: 700; margin: 0;">Create an Event</h3>
                    <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Add a new event to your organization</p>
                </div>
            </button>
            
            <!-- Update an Event Button -->
            <button onclick="handleEventAction('update')" class="event-action-btn" style="
                background: #fff;
                border: 2px solid #10b981;
                border-radius: 12px;
                padding: 24px 32px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 2px 12px rgba(0,0,0,0.06);
                display: flex;
                align-items: center;
                gap: 20px;
                text-align: left;
                width: 100%;
                max-width: 500px;
            ">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" fill="#d1fae5"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="#10b981"/>
                </svg>
                <div>
                    <h3 style="color: #10b981; font-size: 18px; font-weight: 700; margin: 0;">Update an Event</h3>
                    <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Modify existing event details</p>
                </div>
            </button>
            
            <!-- Cancellation of Event Button -->
            <button onclick="handleEventAction('cancel')" class="event-action-btn" style="
                background: #fff;
                border: 2px solid #ef4444;
                border-radius: 12px;
                padding: 24px 32px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 2px 12px rgba(0,0,0,0.06);
                display: flex;
                align-items: center;
                gap: 20px;
                text-align: left;
                width: 100%;
                max-width: 500px;
            ">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" fill="#fee2e2"/>
                    <line x1="15" y1="9" x2="9" y2="15" stroke="#ef4444"/>
                    <line x1="9" y1="9" x2="15" y2="15" stroke="#ef4444"/>
                </svg>
                <div>
                    <h3 style="color: #ef4444; font-size: 18px; font-weight: 700; margin: 0;">Cancellation of Event</h3>
                    <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Cancel or remove an event</p>
                </div>
            </button>
        </div>
        
        <div style="text-align: center;">
            <button onclick="backToEventsChoice()" style="
                margin-top: 30px;
                background: #f1f5f9;
                border: none;
                color: #475569;
                padding: 12px 28px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 15px;
                font-weight: 600;
                transition: all 0.3s;
            " onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                ← Back to Options
            </button>
        </div>
    </div>
</div>

{{-- My Events Section (List of Organization's Events) --}}
<div id="myEventsSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 1400px; margin: 0 auto;">
        {{-- Header with Create Button --}}
        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        ">
            <div>
                <h2 style="
                    color: #1e293b;
                    font-size: 28px;
                    font-weight: 700;
                    margin: 0 0 8px 0;
                ">My Events</h2>
                <p style="color: #64748b; margin: 0; font-size: 15px;">
                    View and manage your organization's submitted events
                </p>
            </div>
            <button onclick="showCreateEventModal()" style="
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                padding: 14px 28px;
                border-radius: 10px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 10px;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.5)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Create Event
            </button>
        </div>

        {{-- Events Table --}}
        <div id="eventsTableContainer" style="
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
        ">
            {{-- Loading State --}}
            <div id="eventsLoading" style="
                padding: 60px 20px;
                text-align: center;
                color: #64748b;
            ">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: #667eea; margin-bottom: 16px;"></i>
                <p style="margin: 0;">Loading events...</p>
            </div>

            {{-- Empty State --}}
            <div id="eventsEmpty" style="display: none; padding: 60px 20px; text-align: center;">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="2" style="margin: 0 auto 20px;">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <h3 style="color: #64748b; font-size: 20px; margin: 0 0 8px 0;">No Events Yet</h3>
                <p style="color: #94a3b8; margin: 0 0 20px 0;">Create your first event to get started</p>
                <button onclick="showCreateEventModal()" style="
                    background: #667eea;
                    color: white;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 8px;
                    font-size: 15px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                " onmouseover="this.style.background='#5568d3'" onmouseout="this.style.background='#667eea'">
                    Create Your First Event
                </button>
            </div>

            {{-- Error State --}}
            <div id="eventsError" style="display: none; padding: 60px 20px; text-align: center;">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" style="margin: 0 auto 16px;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
                <h3 style="color: #ef4444; font-size: 20px; margin: 0 0 8px 0;">Error Loading Events</h3>
                <p id="eventsErrorMessage" style="color: #64748b; margin: 0 0 20px 0;"></p>
                <button onclick="loadMyEvents()" style="
                    background: #f1f5f9;
                    color: #475569;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 8px;
                    font-size: 15px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                " onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    Try Again
                </button>
            </div>

            {{-- Events Table --}}
            <div id="eventsTable" style="display: none; overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569; font-size: 14px;">Event Name</th>
                            <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569; font-size: 14px;">Location</th>
                            <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569; font-size: 14px;">Date</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600; color: #475569; font-size: 14px;">Status</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600; color: #475569; font-size: 14px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="eventsTableBody">
                        {{-- Events will be loaded here via JavaScript --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- All Approved Events Section --}}
<div id="allEventsSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 1400px; margin: 0 auto;">
        {{-- Header --}}
        <div style="
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 40px;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        ">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0; font-size: 2rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                        <i class="fas fa-calendar-check"></i> Events
                    </h1>
                    <p style="margin: 8px 0 0 0; font-size: 1.1rem; opacity: 0.9;">
                        All approved events from accredited student organizations
                    </p>
                </div>
                <div id="eventsCount" style="
                    background: rgba(255,255,255,0.2);
                    padding: 12px 24px;
                    border-radius: 50px;
                    font-size: 1.2rem;
                    font-weight: 700;
                ">
                    <i class="fas fa-calendar-check"></i> <span id="eventCountNumber">0</span> Events
                </div>
            </div>
        </div>

        {{-- Filters and Search --}}
        <div style="
            background: white;
            padding: 20px 40px;
            border-bottom: 1px solid #e9ecef;
        ">
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <input type="text" id="searchEvents" placeholder="Search events..." style="
                    flex: 1;
                    min-width: 250px;
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                ">
                <select id="filterEventType" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                ">
                    <option value="">All Event Types</option>
                    <option value="inside">Inside Event</option>
                    <option value="outside">Outside Event</option>
                </select>
                <select id="sortEvents" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                ">
                    <option value="date-desc">Newest First</option>
                    <option value="date-asc">Oldest First</option>
                    <option value="name-asc">Event Name (A-Z)</option>
                    <option value="org-asc">Organization (A-Z)</option>
                </select>
            </div>
        </div>

        {{-- Events Container --}}
        <div style="
            background: white;
            padding: 40px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            min-height: 400px;
        ">
            {{-- Loading State --}}
            <div id="eventsLoading" style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-spinner fa-spin fa-3x" style="color: #667eea; margin-bottom: 20px;"></i>
                <p style="color: #64748b; font-size: 1.1rem;">Loading events...</p>
            </div>

            {{-- Empty State --}}
            <div id="eventsEmpty" style="display: none; text-align: center; padding: 60px 20px;">
                <i class="fas fa-calendar-times fa-4x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">No Events Found</h3>
                <p style="color: #64748b; margin: 0;">There are no approved events at the moment.</p>
            </div>

            {{-- Events Grid --}}
            <div id="eventsGrid" style="
                display: none;
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 25px;
            ">
                {{-- Events will be dynamically loaded here --}}
            </div>
        </div>
    </div>
</div>

{{-- Organization Hub Section (SAS Admin Style) --}}
<div id="organizationHubSection" style="display: none; padding: 20px;">
    <div class="content-section full-width" style="max-width: 1400px; margin: 0 auto;">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-building"></i> Student Organization Accounts</h3>
            <div class="header-actions">
                <button id="refreshOrgsHubBtn" class="btn btn-secondary" onclick="loadOrganizationHub()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Organization Statistics -->
        <div class="stats-grid" id="orgHubStats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                        <i class="fas fa-users" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 id="orgHubTotalCount" style="margin: 0; font-size: 28px; font-weight: 700;">0</h4>
                        <p style="margin: 0; opacity: 0.9;">Total Organizations</p>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                        <i class="fas fa-check-circle" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 id="orgHubActiveCount" style="margin: 0; font-size: 28px; font-weight: 700;">0</h4>
                        <p style="margin: 0; opacity: 0.9;">Active Organizations</p>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                        <i class="fas fa-clock" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 id="orgHubPendingCount" style="margin: 0; font-size: 28px; font-weight: 700;">0</h4>
                        <p style="margin: 0; opacity: 0.9;">Pending Approval</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search, Filter, and Sort Controls -->
        <div class="org-controls" style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
            <div class="search-group" style="flex: 1; min-width: 250px; position: relative;">
                <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                <input type="text" id="orgHubSearch" placeholder="Search organizations..." style="width: 100%; padding: 10px 10px 10px 38px; border: 1px solid #ced4da; border-radius: 8px; font-size: 14px;" oninput="filterOrganizationHubTable()">
            </div>
            <div class="filter-group" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <select id="orgHubStatusFilter" style="padding: 10px 15px; border: 1px solid #ced4da; border-radius: 8px; font-size: 14px; cursor: pointer;" onchange="filterOrganizationHubTable()">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                </select>
                <select id="orgHubTypeFilter" style="padding: 10px 15px; border: 1px solid #ced4da; border-radius: 8px; font-size: 14px; cursor: pointer;" onchange="filterOrganizationHubTable()">
                    <option value="">All Colleges</option>
                </select>
                <select id="orgHubSortBy" style="padding: 10px 15px; border: 1px solid #ced4da; border-radius: 8px; font-size: 14px; cursor: pointer;" onchange="filterOrganizationHubTable()">
                    <option value="name-asc">Name (A-Z)</option>
                    <option value="name-desc">Name (Z-A)</option>
                    <option value="college-asc">College (A-Z)</option>
                    <option value="founded-desc">Founded (Newest)</option>
                    <option value="founded-asc">Founded (Oldest)</option>
                </select>
            </div>
        </div>

        <!-- Organizations Table -->
        <div class="table-container" style="background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); overflow: hidden;">
            <div class="table-header" style="padding: 15px 20px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white;">
                <h4 style="margin: 0; font-size: 16px;"><i class="fas fa-building"></i> Student Organizations</h4>
            </div>
            
            <div id="orgHubLoading" style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-spinner fa-spin fa-3x" style="color: #3b82f6; margin-bottom: 20px;"></i>
                <p style="color: #64748b; font-size: 1.1rem;">Loading organizations...</p>
            </div>

            <div id="orgHubEmpty" style="display: none; text-align: center; padding: 60px 20px;">
                <i class="fas fa-building fa-4x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">No Organizations Found</h3>
                <p style="color: #64748b; margin: 0;">There are no accredited organizations matching your criteria.</p>
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table" id="organizationHubTable" style="width: 100%; border-collapse: collapse; display: none;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Organization Name</th>
                            <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Type/College</th>
                            <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Abbreviation</th>
                            <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">President</th>
                            <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Adviser</th>
                            <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Status</th>
                            <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Officers</th>
                            <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Founded</th>
                            <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="organizationHubTableBody">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Officer Management Section --}}
<div id="officerManagementSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 1400px; margin: 0 auto;">
        {{-- Header --}}
        <div style="
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            padding: 30px 40px;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        ">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h1 style="margin: 0; font-size: 2rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                        <i class="fas fa-user-tie"></i> Officer Management
                    </h1>
                    <p style="margin: 8px 0 0 0; font-size: 1.1rem; opacity: 0.9;" id="officerMgmtOrgName">
                        View your organization's officers
                    </p>
                </div>
            </div>
        </div>

        {{-- Filters and Search --}}
        <div style="
            background: white;
            padding: 20px 40px;
            border-bottom: 1px solid #e9ecef;
        ">
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <input type="text" id="searchOfficers" placeholder="Search officers by name, ID, or position..." style="
                    flex: 1;
                    min-width: 250px;
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                " oninput="filterOfficers()">
                <select id="filterPosition" style="
                    padding: 10px 15px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    cursor: pointer;
                " onchange="filterOfficers()">
                    <option value="">All Positions</option>
                    <option value="President">President</option>
                    <option value="Vice President">Vice President</option>
                    <option value="Secretary">Secretary</option>
                    <option value="Treasurer">Treasurer</option>
                    <option value="Auditor">Auditor</option>
                    <option value="P.R.O.">P.R.O.</option>
                    <option value="Business Manager">Business Manager</option>
                </select>
            </div>
        </div>

        {{-- Officers Table Container --}}
        <div style="
            background: white;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            min-height: 400px;
            overflow-x: auto;
        ">
            {{-- Loading State --}}
            <div id="officerMgmtLoading" style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-spinner fa-spin fa-3x" style="color: #10b981; margin-bottom: 20px;"></i>
                <p style="color: #64748b; font-size: 1.1rem;">Loading officers...</p>
            </div>

            {{-- Empty State --}}
            <div id="officerMgmtEmpty" style="display: none; text-align: center; padding: 60px 20px;">
                <i class="fas fa-user-tie fa-4x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">No Officers Found</h3>
                <p style="color: #64748b; margin: 0;">Add officers to your organization using the button above.</p>
            </div>

            {{-- Officers Table --}}
            <table id="officerMgmtTable" style="display: none; width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Name</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Student ID</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Position</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Organization</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Program</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">College</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Section</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Department</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600; color: #475569;">COR</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600; color: #475569;">Signature</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #475569;">Created</th>
                    </tr>
                </thead>
                <tbody id="officerMgmtTableBody">
                    {{-- Officer rows will be dynamically loaded here --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Other Concerns Section --}}
<div id="otherConcernsSection" style="display: none; padding: 40px 20px;">
    <div style="max-width: 900px; margin: 0 auto;">
        {{-- Header --}}
        <div style="
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: white;
            padding: 30px 40px;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        ">
            <h1 style="margin: 0; font-size: 2rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                <i class="fas fa-clipboard-list"></i> Other Concerns
            </h1>
            <p style="margin: 8px 0 0 0; font-size: 1.1rem; opacity: 0.9;">
                Submit requests for organization changes
            </p>
        </div>

        {{-- Request Type Selection --}}
        <div style="
            background: white;
            padding: 40px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        ">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                {{-- Officer Change Request Card --}}
                <div onclick="showOfficerChangeForm()" style="
                    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                    border: 2px solid #3b82f6;
                    border-radius: 16px;
                    padding: 32px;
                    cursor: pointer;
                    transition: all 0.3s;
                    text-align: center;
                " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(59,130,246,0.2)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: #3b82f6;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 20px;
                    ">
                        <i class="fas fa-user-edit" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="margin: 0 0 12px; color: #1e40af; font-size: 20px;">Officer Change Request</h3>
                    <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.6;">
                        Request to add, remove, or update organization officers
                    </p>
                </div>

                {{-- Adviser Change Request Card --}}
                <div onclick="showAdviserChangeForm()" style="
                    background: linear-gradient(135deg, #fdf4ff 0%, #fae8ff 100%);
                    border: 2px solid #a855f7;
                    border-radius: 16px;
                    padding: 32px;
                    cursor: pointer;
                    transition: all 0.3s;
                    text-align: center;
                " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(168,85,247,0.2)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: #a855f7;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 20px;
                    ">
                        <i class="fas fa-chalkboard-teacher" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="margin: 0 0 12px; color: #7c3aed; font-size: 20px;">Adviser Change Request</h3>
                    <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.6;">
                        Request to change your organization's faculty adviser
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Officer Change Request Modal --}}
<div id="officerChangeModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        margin: auto;
    ">
        <div style="
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px 16px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        ">
            <h2 style="margin: 0; font-size: 22px; font-weight: 700;"><i class="fas fa-user-edit"></i> Officer Change Request</h2>
            <button onclick="closeOfficerChangeModal()" style="
                position: absolute;
                right: 20px;
                top: 20px;
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 24px;
                line-height: 1;
            ">×</button>
        </div>
        <form id="officerChangeForm" onsubmit="handleOfficerChangeSubmit(event)" enctype="multipart/form-data">
            @csrf
            <div style="padding: 32px;">
                {{-- Info Banner about Approval Process --}}
                <div style="padding: 16px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 1px solid #bfdbfe; border-radius: 12px; margin-bottom: 24px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fas fa-info-circle" style="color: #3b82f6; font-size: 20px; margin-top: 2px;"></i>
                        <div>
                            <p style="margin: 0 0 8px 0; font-weight: 600; color: #1e40af;">Approval Process</p>
                            <p style="margin: 0; color: #475569; font-size: 13px; line-height: 1.5;">
                                This request will go through: <strong>Adviser → College Dean → SAS → Campus Director</strong> for approval. 
                                Once fully approved, the officer list will be updated automatically.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Hidden field for request type (always update/replace) --}}
                <input type="hidden" name="request_type" value="update">

                {{-- Current Officer Selection --}}
                <div id="currentOfficerSection" style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Select Current Officer <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="current_officer_id" id="currentOfficerSelect" required onchange="onOfficerSelected()" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                        <option value="">Loading officers...</option>
                    </select>
                    <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Select the officer position you want to change</p>
                </div>

                {{-- New Officer Details Section --}}
                <div id="newOfficerSection">
                    <div style="padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                        <h4 style="margin: 0 0 16px 0; color: #1e40af; font-size: 16px;">
                            <i class="fas fa-user-plus"></i> New Officer Information
                        </h4>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                                Full Name <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="officer_name" id="officerNameInput" placeholder="Enter officer's full name" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                                Position <span style="color: #3b82f6;"><i class="fas fa-magic"></i> Auto-detected</span>
                            </label>
                            <input type="text" name="officer_position" id="officerPositionDisplay" readonly placeholder="Select an officer above to auto-detect position" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; background: #f1f5f9; color: #1e40af; font-weight: 600;">
                            <p style="font-size: 12px; color: #64748b; margin-top: 4px;"><i class="fas fa-info-circle"></i> Position is automatically set based on the officer you selected above</p>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                                    Student ID <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="text" name="officer_student_id" id="officerStudentIdInput" placeholder="e.g., 2021-00001" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Program/Course</label>
                                <input type="text" name="officer_program" placeholder="e.g., BSIT" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Email Address</label>
                                <input type="email" name="officer_email" placeholder="email@example.com" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Contact Number</label>
                                <input type="text" name="officer_contact" placeholder="09XX-XXX-XXXX" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Reason for Request <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="reason" required rows="4" placeholder="Explain the reason for this change request (e.g., graduation, resignation, new election results)..." style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; resize: vertical;"></textarea>
                </div>
                
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Supporting Document</label>
                    <input type="file" name="supporting_document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="width: 100%; padding: 12px; border: 2px dashed #cbd5e1; border-radius: 8px; cursor: pointer; background: #fff;">
                    <p style="font-size: 12px; color: #64748b; margin-top: 4px;">
                        <i class="fas fa-paperclip"></i> Attach election results, resignation letter, or other supporting documents (PDF, DOC, JPG - max 10MB)
                    </p>
                </div>
            </div>
            <div style="padding: 24px 32px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px; background: #f8fafc; border-radius: 0 0 16px 16px;">
                <button type="button" onclick="closeOfficerChangeModal()" style="padding: 12px 24px; border: 2px solid #cbd5e1; background: #fff; color: #475569; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" id="submitOfficerChangeBtn" style="padding: 12px 32px; border: none; background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <span id="officerChangeBtnText"><i class="fas fa-paper-plane"></i> Submit Request</span>
                    <span id="officerChangeBtnSpinner" style="display: none;"><i class="fas fa-spinner fa-spin"></i> Submitting...</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Adviser Change Request Modal --}}
<div id="adviserChangeModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        margin: auto;
    ">
        <div style="
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px 16px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        ">
            <h2 style="margin: 0; font-size: 22px; font-weight: 700;"><i class="fas fa-chalkboard-teacher"></i> Adviser Change Request</h2>
            <button onclick="closeAdviserChangeModal()" style="
                position: absolute;
                right: 20px;
                top: 20px;
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 24px;
                line-height: 1;
            ">×</button>
        </div>
        <form id="adviserChangeForm" onsubmit="handleAdviserChangeSubmit(event)" enctype="multipart/form-data">
            @csrf
            <div style="padding: 32px;">
                {{-- Info Banner about Approval Process --}}
                <div style="padding: 16px; background: linear-gradient(135deg, #fdf4ff 0%, #fae8ff 100%); border: 1px solid #e9d5ff; border-radius: 12px; margin-bottom: 24px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fas fa-info-circle" style="color: #a855f7; font-size: 20px; margin-top: 2px;"></i>
                        <div>
                            <p style="margin: 0 0 8px 0; font-weight: 600; color: #7c3aed;">Approval Process</p>
                            <p style="margin: 0; color: #475569; font-size: 13px; line-height: 1.5;">
                                This request will go through: <strong>Adviser → College Dean → SAS → Campus Director</strong> for approval. 
                                Once approved, an invitation email will be sent to the new adviser to create their account.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Current Adviser Section --}}
                <div style="padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                    <h4 style="margin: 0 0 16px 0; color: #475569; font-size: 16px;">
                        <i class="fas fa-user-minus" style="color: #ef4444;"></i> Current Adviser
                    </h4>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Current Adviser Name
                        </label>
                        <input type="text" name="current_adviser_name" id="currentAdviserName" required style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; background: #fff;" readonly>
                    </div>
                    
                    <div style="margin-bottom: 0;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Resignation Letter <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" name="resignation_letter" id="resignationLetter" accept=".pdf,.doc,.docx" required style="width: 100%; padding: 12px; border: 2px dashed #fecaca; border-radius: 8px; cursor: pointer; background: #fef2f2;">
                        <p style="font-size: 12px; color: #ef4444; margin-top: 4px;">
                            <i class="fas fa-exclamation-circle"></i> Required: Upload the previous adviser's signed resignation letter (PDF or DOC, max 10MB)
                        </p>
                    </div>
                </div>

                {{-- New Adviser Section --}}
                <div style="padding: 20px; background: #f0fdf4; border-radius: 12px; border: 1px solid #bbf7d0; margin-bottom: 24px;">
                    <h4 style="margin: 0 0 16px 0; color: #166534; font-size: 16px;">
                        <i class="fas fa-user-plus" style="color: #22c55e;"></i> Proposed New Adviser
                    </h4>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Full Name <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="new_adviser_name" required placeholder="Enter the new adviser's full name" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Email Address <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="email" name="new_adviser_email" required placeholder="email@school.edu.ph" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                        <p style="font-size: 12px; color: #64748b; margin-top: 4px;">
                            <i class="fas fa-envelope"></i> An invitation to create an account will be sent to this email once approved
                        </p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Department/College</label>
                            <select name="new_adviser_department" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; background: #fff;">
                                <option value="">Select College</option>
                                @php
                                    $colleges = \Illuminate\Support\Facades\DB::table('colleges')->where('is_active', 1)->orderBy('college_name')->get();
                                @endphp
                                @foreach($colleges as $college)
                                    <option value="{{ $college->college_id }}">{{ $college->college_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Contact Number</label>
                            <input type="text" name="new_adviser_contact" placeholder="09XX-XXX-XXXX" style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px;">
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Reason for Change <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="reason" required rows="4" placeholder="Explain why you need to change your organization adviser (e.g., adviser resignation, transfer, retirement, etc.)..." style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; resize: vertical;"></textarea>
                </div>
                
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">Additional Supporting Document</label>
                    <input type="file" name="supporting_document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="width: 100%; padding: 12px; border: 2px dashed #cbd5e1; border-radius: 8px; cursor: pointer; background: #fff;">
                    <p style="font-size: 12px; color: #64748b; margin-top: 4px;">
                        <i class="fas fa-paperclip"></i> Optional: Attach additional documents if needed (PDF, DOC, JPG - max 10MB)
                    </p>
                </div>
            </div>
            <div style="padding: 24px 32px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px; background: #f8fafc; border-radius: 0 0 16px 16px;">
                <button type="button" onclick="closeAdviserChangeModal()" style="padding: 12px 24px; border: 2px solid #cbd5e1; background: #fff; color: #475569; border-radius: 8px; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" id="submitAdviserChangeBtn" style="padding: 12px 32px; border: none; background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%); color: white; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <span id="adviserChangeBtnText"><i class="fas fa-paper-plane"></i> Submit Request</span>
                    <span id="adviserChangeBtnSpinner" style="display: none;"><i class="fas fa-spinner fa-spin"></i> Submitting...</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Organization Officers Modal (View Officers for any org in Hub) --}}
<div id="viewOrgOfficersModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        margin: auto;
    ">
        <div style="
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px 16px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        ">
            <h2 id="viewOrgOfficersTitle" style="margin: 0; font-size: 22px; font-weight: 700;"><i class="fas fa-users"></i> Organization Officers</h2>
            <button onclick="closeViewOrgOfficersModal()" style="
                position: absolute;
                right: 20px;
                top: 20px;
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 24px;
                line-height: 1;
            ">×</button>
        </div>
        <div id="viewOrgOfficersContent" style="padding: 32px;">
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: #3b82f6;"></i>
                <p style="color: #64748b; margin-top: 16px;">Loading officers...</p>
            </div>
        </div>
    </div>
</div>

{{-- Leaderboard Section --}}
<div id="leaderboardSection" style="display: none; padding: 40px 20px;">
    <div id="standalone-leaderboard-container" class="standalone-leaderboard-container" style="max-width: 1400px; margin: 0 auto;">
        <div style="text-align: center; padding: 50px;">
            <i class="fas fa-spinner fa-spin fa-3x text-purple-500"></i>
            <p class="text-gray-500 mt-3">Loading leaderboard...</p>
        </div>
    </div>
</div>

{{-- Create Event Modal --}}
<div id="createEventModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        position: relative;
        margin: auto;
    ">
        {{-- Modal Header --}}
        <div style="
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px 16px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        ">
            <h2 style="margin: 0; font-size: 24px; font-weight: 700;">Create an Event</h2>
            <button onclick="closeCreateEventModal()" style="
                position: absolute;
                right: 20px;
                top: 20px;
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 24px;
                line-height: 1;
                transition: all 0.3s;
            " onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                ×
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="createEventForm" onsubmit="handleCreateEventSubmit(event)" enctype="multipart/form-data">
            @csrf
            <div style="padding: 32px;">
                
                {{-- Event Name --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Name of the Event <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="event_name" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='#e2e8f0'">
                </div>

                {{-- Location --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Location <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="location" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='#e2e8f0'">
                </div>

                {{-- Brief Description --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Brief Description of the Event <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="description" required rows="4" style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        font-family: inherit;
                        resize: vertical;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                </div>

                {{-- Date Range --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div>
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Start Date <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="start_date" required min="{{ \Carbon\Carbon::today()->toDateString() }}" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e2e8f0;
                            border-radius: 8px;
                            font-size: 15px;
                            transition: all 0.3s;
                        " onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            End Date <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="end_date" required min="{{ \Carbon\Carbon::today()->toDateString() }}" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e2e8f0;
                            border-radius: 8px;
                            font-size: 15px;
                            transition: all 0.3s;
                        " onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                </div>

                {{-- SDG Alignment --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 12px;">
                        Is this SDG-Aligned Event? <span style="color: #ef4444;">*</span>
                    </label>
                    <div style="display: flex; gap: 16px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="radio" name="sdg_aligned" value="yes" onchange="toggleSDGAlignment('yes')" style="margin-right: 8px;">
                            <span style="font-size: 15px; color: #475569;">Yes</span>
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="radio" name="sdg_aligned" value="no" onchange="toggleSDGAlignment('no')" style="margin-right: 8px;">
                            <span style="font-size: 15px; color: #475569;">No</span>
                        </label>
                    </div>
                </div>

                {{-- SDG Icons Grid --}}
                <div id="sdgIconsContainer" style="display: none; margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 12px;">
                        Select SDG Goals (click to select/deselect)
                    </label>
                    <div style="
                        display: grid;
                        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                        gap: 12px;
                        padding: 16px;
                        background: #f8fafc;
                        border-radius: 8px;
                    ">
                        @for($i = 1; $i <= 17; $i++)
                            <img 
                                id="sdg-{{ $i }}" 
                                src="{{ asset('images/SDG ICONS/E-WEB-Goal-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '.png') }}" 
                                alt="SDG {{ $i }}"
                                onclick="toggleSDG({{ $i }})"
                                style="
                                    width: 100%;
                                    height: auto;
                                    cursor: pointer;
                                    border: 2px solid transparent;
                                    border-radius: 8px;
                                    transition: all 0.3s;
                                    transform: scale(1);
                                "
                                onmouseover="if(!this.style.border.includes('4px')) this.style.opacity='0.7'"
                                onmouseout="this.style.opacity='1'"
                            >
                        @endfor
                    </div>
                </div>

                {{-- Event Type Buttons --}}
                <div id="eventTypeContainer" style="display: none; margin-bottom: 32px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 12px;">
                        Event Type <span style="color: #ef4444;">*</span>
                    </label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <button 
                            type="button" 
                            id="insideEventBtn"
                            onclick="selectEventType('inside')" 
                            style="
                                padding: 20px;
                                border: 2px solid #667eea;
                                border-radius: 12px;
                                background: #fff;
                                color: #475569;
                                font-size: 16px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: all 0.3s;
                            "
                            onmouseover="if(this.style.color!=='rgb(255, 255, 255)') this.style.background='#f8fafc'"
                            onmouseout="if(this.style.color!=='rgb(255, 255, 255)') this.style.background='#fff'"
                        >
                            INSIDE EVENT
                        </button>
                        <button 
                            type="button"
                            id="outsideEventBtn"
                            onclick="selectEventType('outside')" 
                            style="
                                padding: 20px;
                                border: 2px solid #667eea;
                                border-radius: 12px;
                                background: #fff;
                                color: #475569;
                                font-size: 16px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: all 0.3s;
                            "
                            onmouseover="if(this.style.color!=='rgb(255, 255, 255)') this.style.background='#f8fafc'"
                            onmouseout="if(this.style.color!=='rgb(255, 255, 255)') this.style.background='#fff'"
                        >
                            OUTSIDE EVENT
                        </button>
                    </div>
                </div>

                {{-- Inside Event Documents --}}
                <div id="insideEventDocuments" style="display: none; margin-bottom: 24px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #334155; margin-bottom: 16px;">Required Documents (Inside Event)</h3>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Letter of Intent <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="letter_of_intent_inside" name="letter_of_intent" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Letter for the Venue <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="letter_for_venue" name="letter_for_venue" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Letter for Participation from Outside <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="letter_for_participation" name="letter_for_participation" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Other Pertaining Documents <span style="font-size: 13px; color: #64748b;">(Multiple files allowed, max 100MB total)</span>
                        </label>
                        <input type="file" name="other_documents_inside[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>
                </div>

                {{-- Outside Event Documents --}}
                <div id="outsideEventDocuments" style="display: none; margin-bottom: 24px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #334155; margin-bottom: 16px;">Required Documents (Outside Event)</h3>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Letter of Intent <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="letter_of_intent_outside" name="letter_of_intent" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Outside Event Form <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="outside_event_form" name="outside_event_form" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Recommending Approval for Outside Event <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" id="recommending_approval" name="recommending_approval" accept=".pdf,.doc,.docx" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Other Pertaining Documents <span style="font-size: 13px; color: #64748b;">(Multiple files allowed, max 100MB total)</span>
                        </label>
                        <input type="file" name="other_documents_outside[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="
                            width: 100%;
                            padding: 12px;
                            border: 2px dashed #cbd5e1;
                            border-radius: 8px;
                            cursor: pointer;
                        ">
                    </div>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div style="
                padding: 24px 32px;
                border-top: 1px solid #e2e8f0;
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                background: #f8fafc;
                border-radius: 0 0 16px 16px;
            ">
                <button type="button" onclick="closeCreateEventModal()" style="
                    padding: 12px 24px;
                    border: 2px solid #cbd5e1;
                    background: #fff;
                    color: #475569;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                " onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#fff'">
                    Cancel
                </button>
                <button type="submit" id="submitEventBtn" style="
                    padding: 12px 32px;
                    border: none;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                    position: relative;
                " onmouseover="if(!this.disabled) this.style.opacity='0.9'" onmouseout="if(!this.disabled) this.style.opacity='1'">
                    <span id="submitBtnText">Submit Event</span>
                    <span id="submitBtnSpinner" style="display: none;">
                        <i class="fas fa-spinner fa-spin"></i> Submitting...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Event Modal --}}
<div id="editEventModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        position: relative;
        margin: auto;
    ">
        {{-- Modal Header --}}
        <div style="
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px 16px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        ">
            <h2 style="margin: 0; font-size: 24px; font-weight: 700;">Edit Event</h2>
            <button onclick="closeEditEventModal()" style="
                position: absolute;
                right: 20px;
                top: 20px;
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 24px;
                line-height: 1;
                transition: all 0.3s;
            " onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                ×
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="editEventForm" onsubmit="handleEditEventSubmit(event)">
            @csrf
            <input type="hidden" id="edit_event_id" name="event_id">
            <div style="padding: 32px;">
                
                {{-- Event Name --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Name of the Event <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="edit_event_name" name="event_name" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                </div>

                {{-- Location --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Location <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="edit_location" name="location" required style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                </div>

                {{-- Description --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Description <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea id="edit_description" name="description" required rows="4" style="
                        width: 100%;
                        padding: 12px 16px;
                        border: 2px solid #e2e8f0;
                        border-radius: 8px;
                        font-size: 15px;
                        resize: vertical;
                        transition: all 0.3s;
                    " onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                </div>

                {{-- Date Range --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div>
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            Start Date <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" id="edit_start_date" name="start_date" required min="{{ \Carbon\Carbon::today()->toDateString() }}" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e2e8f0;
                            border-radius: 8px;
                            font-size: 15px;
                            transition: all 0.3s;
                        ">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                            End Date <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" id="edit_end_date" name="end_date" required min="{{ \Carbon\Carbon::today()->toDateString() }}" style="
                            width: 100%;
                            padding: 12px 16px;
                            border: 2px solid #e2e8f0;
                            border-radius: 8px;
                            font-size: 15px;
                            transition: all 0.3s;
                        ">
                    </div>
                </div>

                {{-- SDG Alignment --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px;">
                        Is the event aligned with SDGs?
                    </label>
                    <div style="display: flex; gap: 20px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" id="edit_sdg_yes" name="sdg_aligned" value="yes" onchange="toggleEditSDGList(true)">
                            <span>Yes</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" id="edit_sdg_no" name="sdg_aligned" value="no" checked onchange="toggleEditSDGList(false)">
                            <span>No</span>
                        </label>
                    </div>
                </div>

                {{-- SDG List (Hidden by default) --}}
                <div id="edit_sdg_list" style="display: none; margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 12px;">
                        Select SDGs <span style="color: #ef4444;">*</span>
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px;">
                        @php
                        $sdgs = [
                            1 => 'No Poverty',
                            2 => 'Zero Hunger',
                            3 => 'Good Health',
                            4 => 'Quality Education',
                            5 => 'Gender Equality',
                            6 => 'Clean Water',
                            7 => 'Clean Energy',
                            8 => 'Economic Growth',
                            9 => 'Industry & Innovation',
                            10 => 'Reduced Inequalities',
                            11 => 'Sustainable Cities',
                            12 => 'Responsible Consumption',
                            13 => 'Climate Action',
                            14 => 'Life Below Water',
                            15 => 'Life on Land',
                            16 => 'Peace & Justice',
                            17 => 'Partnerships'
                        ];
                        @endphp
                        @foreach($sdgs as $num => $name)
                        <label style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                            <input type="checkbox" name="edit_sdgs[]" value="{{ $num }}" class="edit-sdg-checkbox">
                            <span style="font-size: 13px;">{{ $num }}. {{ $name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div style="padding: 16px; background: #fef3c7; border-radius: 8px; margin-bottom: 24px;">
                    <p style="margin: 0; color: #92400e; font-size: 14px;">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Note:</strong> Documents cannot be changed after submission. Only event details can be edited.
                    </p>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div style="
                padding: 24px 32px;
                border-top: 1px solid #e2e8f0;
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                background: #f8fafc;
                border-radius: 0 0 16px 16px;
            ">
                <button type="button" onclick="closeEditEventModal()" style="
                    padding: 12px 24px;
                    border: 2px solid #cbd5e1;
                    background: #fff;
                    color: #475569;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                " onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#fff'">
                    Cancel
                </button>
                <button type="submit" id="updateEventBtn" style="
                    padding: 12px 32px;
                    border: none;
                    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                    color: white;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                    position: relative;
                " onmouseover="if(!this.disabled) this.style.opacity='0.9'" onmouseout="if(!this.disabled) this.style.opacity='1'">
                    <span id="updateBtnText">Update Event</span>
                    <span id="updateBtnSpinner" style="display: none;">
                        <i class="fas fa-spinner fa-spin"></i> Updating...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Cancel Event Confirmation Modal --}}
<div id="cancelEventModal" style="
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10001;
    align-items: center;
    justify-content: center;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
    ">
        <div style="padding: 32px; text-align: center;">
            <div style="
                width: 60px;
                height: 60px;
                background: #fee2e2;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
            ">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <h3 style="margin: 0 0 12px; color: #1e293b; font-size: 20px;">Cancel Event?</h3>
            <p style="margin: 0 0 8px; color: #64748b; font-size: 15px;">
                Are you sure you want to cancel this event?
            </p>
            <p id="cancelEventName" style="margin: 0; color: #1e293b; font-weight: 600; font-size: 16px;"></p>
            <input type="hidden" id="cancelEventId">
        </div>
        <div style="
            padding: 16px 32px 24px;
            display: flex;
            gap: 12px;
            justify-content: center;
        ">
            <button onclick="closeCancelEventModal()" style="
                padding: 12px 24px;
                border: 2px solid #cbd5e1;
                background: #fff;
                color: #475569;
                border-radius: 8px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
            " onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#fff'">
                Keep Event
            </button>
            <button onclick="executeCancelEvent()" id="confirmCancelBtn" style="
                padding: 12px 24px;
                border: none;
                background: #ef4444;
                color: white;
                border-radius: 8px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
            " onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                <span id="cancelBtnText">Yes, Cancel Event</span>
                <span id="cancelBtnSpinner" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i> Cancelling...
                </span>
            </button>
        </div>
    </div>
</div>

{{-- Dashboard content cleared - blank functional state --}}
{{-- Content sections can be added here as needed --}}

@push('styles')
<style>
:root {
    --accent: #1177bb;
    --bg: #f7fbfd;
    --primary: #0a567f;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
    --submenu-bg: #5B9BD5;
}

body {
    background: var(--bg);
    color: #333;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    padding: 0;
}

/* Header */
.main-header {
    background: linear-gradient(90deg, #002b5c, #1177bb);
    color: #fff;
    padding: 15px 20px;
    margin: -20px -20px 20px -20px;
    border-radius: 0 0 10px 10px;
}

.topbar {
    position: sticky;
    top: 0;
    background: #002b5c;
    padding: 10px;
    z-index: 1001;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-logo {
    height: 44px;
    width: auto;
}

.header-text h1 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
}

.header-text p {
    font-size: 13px;
    opacity: 0.9;
    margin: 0;
}

.header-clock {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    color: rgba(255,255,255,0.95);
}

#org-clock {
    font-weight: 700;
    font-size: 16px;
}

#org-date {
    font-size: 12px;
    opacity: 0.95;
}

.logout-btn {
    background: transparent;
    color: #fff;
    border: none;
    padding: 8px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, transform 0.12s;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.08);
    transform: scale(1.03);
}

/* Sidebar - Fixed/Sticky with Toggle */
.sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    height: calc(100vh - 80px) !important;
    width: 200px !important;
    background: linear-gradient(180deg, #1e4a8a 0%, #0d2d5e 100%) !important;
    box-shadow: 2px 0 10px rgba(0,0,0,0.2) !important;
    z-index: 1000 !important;
    transition: width 0.3s ease !important;
    overflow-y: auto !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.sidebar.collapsed {
    width: 60px !important;
}

.sidebar .topbar {
    position: sticky !important;
    top: 0 !important;
    background: #0d2d5e !important;
    padding: 12px 15px !important;
    z-index: 1001 !important;
    border-bottom: 1px solid rgba(255,255,255,0.15) !important;
    display: block !important;
}

.menu-toggle {
    background: none;
    border: none;
    color: #fff;
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    justify-content: flex-start;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.menu-toggle:hover {
    background: rgba(255,255,255,0.1);
}

.menu-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    transition: opacity 0.3s ease;
}

.menu-icon {
    font-size: 16px;
}

.sidebar.collapsed .menu-label {
    display: none !important;
}

.sidebar.collapsed .menu-toggle {
    justify-content: center !important;
    padding: 15px 8px !important;
}

/* Menu Styles */
.sidebar .menu {
    list-style: none !important;
    padding: 10px 0 !important;
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu li {
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu .menu-item > a,
.sidebar .menu > li > a {
    display: flex !important;
    align-items: center !important;
    padding: 14px 16px !important;
    color: rgba(255,255,255,0.95) !important;
    text-decoration: none !important;
    transition: all 0.2s !important;
    border-left: 0 !important;
    white-space: nowrap !important;
    position: relative;
    margin: 2px 0;
}

.sidebar .menu .menu-item > a:hover,
.sidebar .menu > li > a:hover {
    background: rgba(255,255,255,0.08);
    color: #fff;
}

.sidebar .menu .menu-item > a.active,
.sidebar .menu > li > a.active,
.sidebar .menu > li.has-submenu.active > a {
    background: rgba(255,255,255,0.12);
    color: #fff;
}

.sidebar .menu .menu-item > a i:first-child,
.sidebar .menu > li > a i:first-child {
    width: 24px;
    margin-right: 12px;
    font-size: 18px;
    text-align: center;
    flex-shrink: 0;
}

.sidebar .menu .menu-item > a span,
.sidebar .menu > li > a span {
    font-weight: 500;
    font-size: 14px;
    opacity: 1;
    transition: opacity 0.3s ease;
    flex: 1;
}

/* Submenu Arrow */
.submenu-arrow {
    margin-left: auto;
    font-size: 12px;
    transition: transform 0.3s ease;
}

.submenu-toggle.active .submenu-arrow {
    transform: rotate(180deg);
}

/* Submenu Styles */
.submenu {
    list-style: none;
    padding: 0;
    margin: 0;
    background: rgba(0,0,0,0.15);
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.has-submenu.active .submenu {
    max-height: 600px;
}

.submenu li {
    margin: 0 !important;
}

.submenu li a {
    display: block !important;
    padding: 12px 16px 12px 52px !important;
    color: rgba(255,255,255,0.85) !important;
    text-decoration: none !important;
    transition: all 0.2s !important;
    font-size: 14px !important;
    border-left: 0 !important;
    font-weight: 400;
}

.submenu li a.active {
    background: rgba(255,255,255,0.12) !important;
    color: #fff !important;
    font-weight: 500;
}

.submenu li a:hover {
    background: rgba(255,255,255,0.08);
    color: #fff !important;
}

/* Collapsed Sidebar States */
.sidebar.collapsed .menu .menu-item > a span,
.sidebar.collapsed .menu > li > a span,
.sidebar.collapsed .submenu-arrow {
    display: none !important;
}

.sidebar.collapsed .menu .menu-item > a,
.sidebar.collapsed .menu > li > a {
    justify-content: center !important;
    padding: 15px 8px !important;
    border-left: none !important;
}

.sidebar.collapsed .menu .menu-item > a i:first-child,
.sidebar.collapsed .menu > li > a i:first-child {
    margin-right: 0 !important;
}

.sidebar.collapsed .submenu {
    display: none !important;
}

/* Dashboard Stats */
.dashboard-stats {
    display: grid;
    margin: 100px 20px 20px 220px;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    display: flex;
    margin-left: auto;
    margin-right: auto;
    align-items: center;
    gap: 50px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--accent), #1488cc);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 20px;
    color: #fff;
}

.stat-content h3 {
    font-size: 1.8rem;
    color: #002b5c;
    margin: 0;
    font-weight: 700;
}

.stat-content p {
    color: #666;
    margin: 5px 0 0 0;
    font-weight: 500;
    font-size: 13px;
}

/* Organization Actions */
.org-actions {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    margin: 20px 20px 20px 220px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.org-actions h3 {
    margin: 0 0 20px 0;
    color: #002b5c;
    font-size: 18px;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    background: #fff;
    border: 2px solid #e9ecef;
    padding: 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-align: center;
}

.action-btn:hover {
    border-color: var(--accent);
    background: #f8f9fa;
    transform: translateY(-1px);
}

.action-btn i {
    font-size: 24px;
    color: var(--accent);
}

.action-btn span {
    font-weight: 500;
    color: #333;
}

/* Content Sections */
.dashboard-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin: 20px 20px 20px 220px;
}

.content-section {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.content-section.large {
    grid-row: span 2;
}

.content-section.full-width {
    grid-column: 1 / -1;
    background: #fff;
    padding: 20px;
    margin: 20px 10px 20px 0;
    width: calc(100vw - 40px);
    min-height: calc(100vh - 200px);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.08);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8f9fa;
}

.section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 18px;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input, .filter-select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

/* Tables */
.table-container {
    overflow-x: auto;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

.data-table th, .data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
}

.data-table tbody tr:hover {
    background: #f8f9fa;
}

/* Badges */
.status-badge, .action-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

/* Buttons */
.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-xs { padding: 6px 10px; font-size: 12px; }
.btn-sm { padding: 8px 12px; font-size: 14px; }

.btn-primary { background: var(--primary); color: white; }
.btn-secondary { background: var(--secondary); color: white; }
.btn-success { background: var(--success); color: white; }
.btn-info { background: var(--info); color: white; }
.btn-warning { background: var(--warning); color: #212529; }
.btn-danger { background: var(--danger); color: white; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.action-buttons {
    display: flex;
    gap: 6px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 15px;
}

/* Responsive layout adjustments for collapsed sidebar */
.sidebar.collapsed ~ .main-content .dashboard-stats,
.sidebar.collapsed ~ .main-content .org-actions,
.sidebar.collapsed ~ .main-content .dashboard-content,
.sidebar.collapsed ~ .main-content .content-section.full-width {
    margin-left: 80px !important;
    transition: margin-left 0.3s ease;
}

/* Adjust main content when sidebar is collapsed */
body:has(.sidebar.collapsed) .dashboard-stats,
body:has(.sidebar.collapsed) .org-actions,
body:has(.sidebar.collapsed) .dashboard-content,
body:has(.sidebar.collapsed) .content-section.full-width {
    margin-left: 80px !important;
    transition: margin-left 0.3s ease;
}

/* Scrollbar styling for sidebar */
.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.1);
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.3);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,0.5);
}

/* Events Choice Section Styles */
.events-choice-btn {
    position: relative;
    overflow: hidden;
    will-change: transform, box-shadow;
    backface-visibility: hidden;
    -webkit-font-smoothing: antialiased;
    transform: translateZ(0);
}

.events-choice-btn:hover {
    transform: translateY(-4px) translateZ(0);
    box-shadow: 0 12px 32px rgba(0,0,0,0.12) !important;
}

.events-choice-btn:active {
    transform: translateY(-2px) translateZ(0);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1) !important;
}

.events-choice-btn svg {
    display: block;
    margin: 0 auto 16px;
}

.events-choice-btn h3,
.events-choice-btn p {
    pointer-events: none;
    user-select: none;
}

/* Event Action Buttons */
.event-action-btn {
    position: relative;
    overflow: hidden;
    will-change: transform, box-shadow;
    backface-visibility: hidden;
    -webkit-font-smoothing: antialiased;
}

.event-action-btn:hover {
    transform: translateX(8px);
    box-shadow: 0 6px 24px rgba(0,0,0,0.12) !important;
}

.event-action-btn:active {
    transform: translateX(4px);
}

.event-action-btn h3,
.event-action-btn p {
    pointer-events: none;
    user-select: none;
}

.event-action-btn svg {
    flex-shrink: 0;
}

/* Loading Animations for Accreditation Status */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.6;
        transform: scale(0.95);
    }
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.loading-pulse {
    animation: pulse 2s ease-in-out infinite;
}

.loading-spin {
    animation: spin 2s linear infinite;
    display: inline-block;
}

/* Accreditation Status Enhancements */
.stage-card {
    transition: all 0.3s ease;
}

.stage-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.12) !important;
}

</style>
@endpush

@push('scripts')
<!-- QR Code Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // Global variable to track current section for Student Org dashboard
    var currentOrgSection = 'home';
    
    // Function to get current section (used by layout for user icon visibility)
    function getCurrentOrgSection() {
        return currentOrgSection;
    }
    
    // Function to set current section and update user icon visibility
    function setCurrentOrgSection(section) {
        currentOrgSection = section;
        console.log('Section changed to:', section);
        
        // Update user icon visibility (call the layout function if available)
        if (typeof handleUserIconVisibility === 'function') {
            handleUserIconVisibility();
        }
    }
    
    // Update clock and date
    function updateDateTime() {
        const now = new Date();
        const timeElement = document.getElementById('org-clock');
        const dateElement = document.getElementById('org-date');

        if (timeElement && dateElement) {
            const timeOptions = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            const dateOptions = { 
                weekday: 'long',
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };

            timeElement.textContent = now.toLocaleTimeString('en-US', timeOptions);
            dateElement.textContent = now.toLocaleDateString('en-US', dateOptions);
        }
    }

    // Check session validity to prevent 419 errors
    function checkSessionValidity() {
        // Verify CSRF token exists
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken || !csrfToken.content) {
            console.warn('CSRF token missing, redirecting to login...');
            window.location.href = '/login';
            return;
        }
        
        // Test session with a lightweight request
        fetch('/csrf-token', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.status === 419) {
                console.log('Session expired on page load, redirecting to login...');
                window.location.href = '/login';
            } else if (response.ok) {
                return response.json();
            }
        })
        .then(data => {
            if (data && data.csrf_token) {
                // Update token if we got a fresh one
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag) {
                    metaTag.content = data.csrf_token;
                }
                console.log('Session is valid');
            }
        })
        .catch(error => {
            console.error('Session check failed:', error);
        });
    }

    // Initialize clock update and menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        // CRITICAL: Clean up any leftover modal backdrops that might block interaction
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.body.style.pointerEvents = '';
        
        // Ensure main content is interactive
        const mainContent = document.querySelector('.main-content');
        if (mainContent) {
            mainContent.style.pointerEvents = 'auto';
        }
        
        // Check session validity on page load
        checkSessionValidity();
        
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Check URL parameters and show appropriate section
        const urlParams = new URLSearchParams(window.location.search);
        const section = urlParams.get('section');
        
        if (section === 'all-events') {
            showAllEventsSection();
        } else if (section === 'accreditation') {
            showAccreditationSection();
        } else if (section === 'requests') {
            showEventsChoice();
        } else if (section === 'finance') {
            showFinanceSection();
        } else if (section === 'reports') {
            showReportsSection();
        } else if (section === 'calendar') {
            showCalendarSection();
        } else if (section === 'leaderboard') {
            showLeaderboardSection();
        } else if (section === 'announcement' || section === 'announcements') {
            showAnnouncementsSection();
        }

        // Menu toggle functionality with dynamic content adjustment
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                menuToggle.setAttribute('aria-expanded', !isCollapsed);

                // Update toggle label
                const menuLabel = menuToggle.querySelector('.menu-label');
                // Keep the top label fixed as `MENU` (matching screenshot) — do not change dynamically.

                // Adjust main content margins dynamically
                const elements = document.querySelectorAll('.dashboard-stats, .org-actions, .dashboard-content, .content-section.full-width');
                elements.forEach(element => {
                    if (isCollapsed) {
                        element.style.marginLeft = '80px';
                    } else {
                        element.style.marginLeft = '220px';
                    }
                });
            });
        }

        // Sidebar navigation - functional with role-based active states
        const sidebarLinks = document.querySelectorAll('.sidebar .menu > li > a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const section = this.getAttribute('data-section');

                // Check if this is a submenu toggle
                if (this.classList.contains('submenu-toggle')) {
                    e.preventDefault();
                    const parentLi = this.closest('li');
                    parentLi.classList.toggle('active');
                    this.classList.toggle('active');
                    // Toggle aria-expanded for screen readers
                    const expanded = parentLi.classList.contains('active');
                    this.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                } else {
                    e.preventDefault();
                    // Phase access validation (Phase 1 allows dashboard, accreditation, announcement, calendar)
                    const userRole = '{{ session("user_role", "organization") }}';
                    const isLimited = ['organization_limited'].includes(userRole.toLowerCase());
                    const allowedForLimited = ['dashboard', 'accreditation', 'announcement', 'calendar'];
                    if (isLimited && section && !allowedForLimited.includes(section)) {
                        // Show message and prevent navigation
                        showAccessDeniedMessage(section);
                        return;
                    }

                    // Remove active class from all main links
                    sidebarLinks.forEach(l => {
                        if (!l.classList.contains('submenu-toggle')) {
                            l.classList.remove('active');
                        }
                    });
                    // Add active class to clicked link
                    this.classList.add('active');

                    console.log('Navigating to section:', section);
                    // Navigation logic can be implemented here
                    // For simple redirects we map sections to routes (Home -> dashboard)
                    if (section === 'accreditation') {
                        // Show accreditation section within dashboard
                        showAccreditationSection();
                    } else if (section === 'all-events') {
                        // Show all approved events section
                        showAllEventsSection();
                    } else if (section === 'home' || section === 'dashboard') {
                        window.location.href = '{{ route("dashboard.student-organization") }}';
                    } else {
                        // For other sections not yet implemented show placeholder
                        showSection(section);
                    }
                }
            });
        });

        // Submenu links
        const submenuLinks = document.querySelectorAll('.sidebar .submenu a');
        submenuLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const section = this.getAttribute('data-section');

                // Remove active class from all submenu links
                submenuLinks.forEach(l => l.classList.remove('active'));
                // Add active class to clicked link
                this.classList.add('active');

                console.log('Navigating to subsection:', section);
                // Phase 1 blocks certain submenu items
                const userRoleSub = '{{ session("user_role", "organization") }}';
                const isLimitedSub = ['organization_limited'].includes(userRoleSub.toLowerCase());
                if (isLimitedSub && section !== 'accreditation') {
                    showAccessDeniedMessage(section);
                    return;
                }

                // Navigation logic for submenu items
                if (section === 'accreditation') {
                    // Show accreditation section within dashboard
                    showAccreditationSection();
                } else if (section === 'requests') {
                    // Show requests section (Events + Other Concerns)
                    showEventsChoice();
                } else {
                    showSection(section);
                }
            });
        });
    });

    function showAccreditationSection() {
        // Update current section tracker
        setCurrentOrgSection('accreditation');
        
        // Hide all other sections
        hideAllSections();
        
        const accreditationSection = document.getElementById('accreditationSection');
        if (accreditationSection) {
            accreditationSection.style.display = 'block';
            // Smooth scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function hideAccreditationSection() {
        const accreditationSection = document.getElementById('accreditationSection');
        if (accreditationSection) {
            accreditationSection.style.display = 'none';
        }
    }

    function showEventsChoice() {
        // Update current section tracker
        setCurrentOrgSection('requests');
        
        // Hide all other sections first
        hideAllSections();
        
        const eventsSection = document.getElementById('eventsChoiceSection');
        if (eventsSection) {
            eventsSection.style.display = 'block';
            // Smooth scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function hideEventsChoice() {
        const eventsSection = document.getElementById('eventsChoiceSection');
        const eventActionsSection = document.getElementById('eventActionsSection');
        if (eventsSection) {
            eventsSection.style.display = 'none';
        }
        if (eventActionsSection) {
            eventActionsSection.style.display = 'none';
        }
    }

    function backToEventsChoice() {
        const eventsSection = document.getElementById('eventsChoiceSection');
        const eventActionsSection = document.getElementById('eventActionsSection');
        if (eventsSection) {
            eventsSection.style.display = 'block';
        }
        if (eventActionsSection) {
            eventActionsSection.style.display = 'none';
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function handleEventsChoice(choice) {
        console.log('Selected:', choice);
        
        if (choice === 'events') {
            // Navigate directly to My Events section (list of organization's events)
            hideEventsChoice();
            showMyEventsSection();
        } else if (choice === 'other-concerns') {
            // Hide events choice and navigate to other concerns
            hideEventsChoice();
            showOtherConcernsSection();
        }
    }

    function handleEventAction(action) {
        console.log('Event action:', action);
        
        if (action === 'create') {
            showCreateEventModal();
            return;
        }
        
        let title = '';
        let message = '';
        let color = '#667eea';
        
        switch(action) {
            case 'update':
                title = 'Update an Event';
                message = 'Event update form - Coming soon!';
                color = '#10b981';
                break;
            case 'cancel':
                title = 'Cancellation of Event';
                message = 'Event cancellation form - Coming soon!';
                color = '#ef4444';
                break;
        }
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: message,
                icon: 'info',
                confirmButtonText: 'OK',
                confirmButtonColor: color
            });
        } else {
            alert(title + '\n\n' + message);
        }
    }

    function showCreateEventModal() {
        document.getElementById('createEventModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCreateEventModal() {
        document.getElementById('createEventModal').style.display = 'none';
        document.body.style.overflow = 'auto';
        // Reset form
        document.getElementById('createEventForm').reset();
        document.getElementById('sdgIconsContainer').style.display = 'none';
        document.getElementById('eventTypeContainer').style.display = 'none';
        document.getElementById('insideEventDocuments').style.display = 'none';
        document.getElementById('outsideEventDocuments').style.display = 'none';
        selectedSDGs = [];
        selectedEventType = null;
        updateSDGSelection();
        // Reset button styles
        const insideBtn = document.getElementById('insideEventBtn');
        const outsideBtn = document.getElementById('outsideEventBtn');
        insideBtn.style.background = '#fff';
        insideBtn.style.color = '#475569';
        outsideBtn.style.background = '#fff';
        outsideBtn.style.color = '#475569';
    }

    let selectedSDGs = [];
    let selectedEventType = null;

    function toggleSDGAlignment(value) {
        const sdgContainer = document.getElementById('sdgIconsContainer');
        if (value === 'yes') {
            sdgContainer.style.display = 'block';
        } else {
            sdgContainer.style.display = 'none';
            selectedSDGs = [];
            updateSDGSelection();
        }
        
        // Show event type buttons after SDG choice
        document.getElementById('eventTypeContainer').style.display = 'block';
    }

    function toggleSDG(sdgNumber) {
        const index = selectedSDGs.indexOf(sdgNumber);
        if (index > -1) {
            selectedSDGs.splice(index, 1);
        } else {
            selectedSDGs.push(sdgNumber);
        }
        updateSDGSelection();
    }

    function updateSDGSelection() {
        for (let i = 1; i <= 17; i++) {
            const icon = document.getElementById(`sdg-${i}`);
            if (icon) {
                if (selectedSDGs.includes(i)) {
                    icon.style.border = '4px solid #667eea';
                    icon.style.transform = 'scale(1.05)';
                } else {
                    icon.style.border = '2px solid transparent';
                    icon.style.transform = 'scale(1)';
                }
            }
        }
    }

    function selectEventType(type) {
        selectedEventType = type;
        
        // Hide both document sections first
        document.getElementById('insideEventDocuments').style.display = 'none';
        document.getElementById('outsideEventDocuments').style.display = 'none';
        
        // Clear and disable file inputs from the hidden section
        if (type === 'inside') {
            document.getElementById('insideEventDocuments').style.display = 'block';
            
            // Enable inside event file inputs
            document.getElementById('letter_of_intent_inside').disabled = false;
            document.getElementById('letter_for_venue').disabled = false;
            document.getElementById('letter_for_participation').disabled = false;
            
            // Clear and disable outside event file inputs
            const outsideInputs = ['letter_of_intent_outside', 'outside_event_form', 'recommending_approval'];
            outsideInputs.forEach(id => {
                const input = document.getElementById(id);
                input.value = '';
                input.disabled = true;
            });
        } else {
            document.getElementById('outsideEventDocuments').style.display = 'block';
            
            // Enable outside event file inputs
            document.getElementById('letter_of_intent_outside').disabled = false;
            document.getElementById('outside_event_form').disabled = false;
            document.getElementById('recommending_approval').disabled = false;
            
            // Clear and disable inside event file inputs
            const insideInputs = ['letter_of_intent_inside', 'letter_for_venue', 'letter_for_participation'];
            insideInputs.forEach(id => {
                const input = document.getElementById(id);
                input.value = '';
                input.disabled = true;
            });
        }
        
        // Update button styles
        const insideBtn = document.getElementById('insideEventBtn');
        const outsideBtn = document.getElementById('outsideEventBtn');
        
        if (type === 'inside') {
            insideBtn.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            insideBtn.style.color = '#fff';
            outsideBtn.style.background = '#fff';
            outsideBtn.style.color = '#475569';
        } else {
            outsideBtn.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            outsideBtn.style.color = '#fff';
            insideBtn.style.background = '#fff';
            insideBtn.style.color = '#475569';
        }
    }

    function handleCreateEventSubmit(event) {
        event.preventDefault();
        
        console.log('Form submission started');
        
        // Get submit button elements
        const submitBtn = document.getElementById('submitEventBtn');
        const submitBtnText = document.getElementById('submitBtnText');
        const submitBtnSpinner = document.getElementById('submitBtnSpinner');
        
        // Validate SDG alignment
        const sdgAligned = document.querySelector('input[name="sdg_aligned"]:checked');
        console.log('SDG aligned value:', sdgAligned?.value);
        
        if (!sdgAligned) {
            console.log('Validation failed: SDG alignment not selected');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Validation Error',
                    text: 'Please specify if this is an SDG-Aligned Event',
                    icon: 'warning',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('Please specify if this is an SDG-Aligned Event');
            }
            return;
        }

        // Validate dates (prevent past start date and ensure end >= start)
        const createStart = document.querySelector('#createEventForm input[name="start_date"]');
        const createEnd = document.querySelector('#createEventForm input[name="end_date"]');
        const todayStr = new Date().toISOString().split('T')[0];

        if (createStart && createStart.value && createStart.value < todayStr) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ title: 'Validation Error', text: 'Start date cannot be in the past', icon: 'error', confirmButtonColor: '#667eea' });
            } else {
                alert('Start date cannot be in the past');
            }
            return;
        }

        if (createStart && createEnd && createStart.value && createEnd.value && createEnd.value < createStart.value) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ title: 'Validation Error', text: 'End date cannot be before the start date', icon: 'error', confirmButtonColor: '#667eea' });
            } else {
                alert('End date cannot be before the start date');
            }
            return;
        }
        
        if (sdgAligned.value === 'yes' && selectedSDGs.length === 0) {
            console.log('Validation failed: No SDG goals selected');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Validation Error',
                    text: 'Please select at least one SDG goal',
                    icon: 'warning',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('Please select at least one SDG goal');
            }
            return;
        }
        
        // Validate event type
        console.log('Selected event type:', selectedEventType);
        if (!selectedEventType) {
            console.log('Validation failed: Event type not selected');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Validation Error',
                    text: 'Please select event type (Inside or Outside Event)',
                    icon: 'warning',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('Please select event type (Inside or Outside Event)');
            }
            return;
        }
        
        // Validate required documents based on event type
        const requiredDocs = selectedEventType === 'inside' 
            ? ['letter_of_intent_inside', 'letter_for_venue', 'letter_for_participation']
            : ['letter_of_intent_outside', 'outside_event_form', 'recommending_approval'];
        
        console.log('Selected event type:', selectedEventType);
        console.log('Required docs:', requiredDocs);
            
        for (const docId of requiredDocs) {
            const fileInput = document.getElementById(docId);
            console.log(`Checking ${docId}:`, fileInput, fileInput?.files?.length);
            
            if (!fileInput || !fileInput.files || !fileInput.files.length) {
                const docLabel = fileInput ? fileInput.closest('div')?.querySelector('label')?.textContent.trim().replace('*', '').trim() : docId;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Missing Document',
                        html: `Please upload: <strong>${docLabel || 'all required documents'}</strong>`,
                        icon: 'warning',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert(`Please upload: ${docLabel || 'all required documents'}`);
                }
                return;
            }
        }
        
        // Validate total file size (100MB limit)
        const allFiles = [];
        const fileInputs = document.querySelectorAll('#createEventForm input[type="file"]');
        fileInputs.forEach(input => {
            if (input.files.length) {
                allFiles.push(...input.files);
            }
        });
        
        const totalSize = allFiles.reduce((sum, file) => sum + file.size, 0);
        const maxSize = 100 * 1024 * 1024; // 100MB in bytes
        
        if (totalSize > maxSize) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'File Size Error',
                    text: 'Total file size exceeds 100MB limit',
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('Total file size exceeds 100MB limit');
            }
            return;
        }
        
        // Prepare form data
        const formData = new FormData(event.target);
        formData.append('selected_sdgs', JSON.stringify(selectedSDGs));
        formData.append('event_type', selectedEventType);
        
        // Show submitting effect on button
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        submitBtn.style.cursor = 'not-allowed';
        submitBtnText.style.display = 'none';
        submitBtnSpinner.style.display = 'inline';
        
        // Show loading
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Creating Event...',
                text: 'Please wait while we process your request',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
        }
        
        // Submit via AJAX
        fetch('/student-org/events/create', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => {
            // Handle 419 Page Expired error
            if (response.status === 419) {
                console.log('CSRF token expired, refreshing and retrying...');
                return fetch('/csrf-token')
                    .then(res => res.json())
                    .then(csrfData => {
                        // Update CSRF token
                        const metaTag = document.querySelector('meta[name="csrf-token"]');
                        if (metaTag) metaTag.content = csrfData.csrf_token;
                        
                        // Retry the request with new token
                        return fetch('/student-org/events/create', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfData.csrf_token
                            },
                            body: formData
                        });
                    });
            }
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(JSON.stringify(err));
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Close the modal first
                closeCreateEventModal();
                
                // Show success popup
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Event created successfully and submitted for approval!',
                        icon: 'success',
                        confirmButtonColor: '#667eea',
                        timer: 3000,
                        showConfirmButton: true
                    }).then(() => {
                        // Reload events if we're on the my events section
                        const myEventsSection = document.getElementById('myEventsSection');
                        if (myEventsSection && myEventsSection.style.display !== 'none') {
                            loadMyEvents();
                        }
                    });
                } else {
                    alert('Event created successfully and submitted for approval!');
                    // Reload events if we're on the my events section
                    const myEventsSection = document.getElementById('myEventsSection');
                    if (myEventsSection && myEventsSection.style.display !== 'none') {
                        loadMyEvents();
                    }
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to create event',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert(data.message || 'Failed to create event');
                }
            }
        })
        .catch(error => {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            submitBtnText.style.display = 'inline';
            submitBtnSpinner.style.display = 'none';
            
            console.error('Error:', error);
            let errorMessage = 'An error occurred while creating the event';
            
            try {
                const errorData = JSON.parse(error.message);
                if (errorData.errors) {
                    errorMessage = Object.values(errorData.errors).flat().join('\\n');
                } else if (errorData.message) {
                    errorMessage = errorData.message;
                }
            } catch (e) {
                errorMessage = error.message || errorMessage;
            }
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    html: errorMessage.replace(/\n/g, '<br>'),
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert(errorMessage);
            }
        });
    }

    // Function to show My Events section
    function showMyEventsSection() {
        // Hide all other sections
        hideAllSections();
        
        // Show my events section
        const myEventsSection = document.getElementById('myEventsSection');
        if (myEventsSection) {
            myEventsSection.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            loadMyEvents(); // Load events when section is shown
        }
    }

    // Function to load organization's events
    function loadMyEvents() {
        const loadingDiv = document.getElementById('eventsLoading');
        const emptyDiv = document.getElementById('eventsEmpty');
        const errorDiv = document.getElementById('eventsError');
        const tableDiv = document.getElementById('eventsTable');

        // Show loading
        if (loadingDiv) loadingDiv.style.display = 'block';
        if (emptyDiv) emptyDiv.style.display = 'none';
        if (errorDiv) errorDiv.style.display = 'none';
        if (tableDiv) tableDiv.style.display = 'none';

        fetch('/student-org/events', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            // Handle 419 Page Expired error
            if (response.status === 419) {
                console.log('CSRF token expired during events load, refreshing page...');
                window.location.href = '/login';
                return Promise.reject('Session expired');
            }
            return response.json();
        })
        .then(data => {
            if (loadingDiv) loadingDiv.style.display = 'none';

            if (data.success && data.events) {
                if (data.events.length === 0) {
                    // Show empty state
                    if (emptyDiv) emptyDiv.style.display = 'block';
                } else {
                    // Show table with events
                    const tbody = document.getElementById('eventsTableBody');
                    if (tbody) {
                        tbody.innerHTML = '';
                        data.events.forEach(event => {
                            const row = createEventRow(event);
                            tbody.appendChild(row);
                        });
                    }
                    if (tableDiv) tableDiv.style.display = 'block';
                }
            } else {
                // Show error
                if (errorDiv) {
                    errorDiv.style.display = 'block';
                    const errorMessage = document.getElementById('eventsErrorMessage');
                    if (errorMessage) {
                        errorMessage.textContent = data.message || 'Failed to load events';
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error loading events:', error);
            if (loadingDiv) loadingDiv.style.display = 'none';
            if (errorDiv) {
                errorDiv.style.display = 'block';
                const errorMessage = document.getElementById('eventsErrorMessage');
                if (errorMessage) {
                    errorMessage.textContent = 'An error occurred while loading events';
                }
            }
        });
    }

    // Function to create a table row for an event
    function createEventRow(event) {
        const tr = document.createElement('tr');
        tr.style.borderBottom = '1px solid #e2e8f0';
        tr.style.transition = 'background 0.2s';
        tr.onmouseover = function() { this.style.background = '#f8fafc'; };
        tr.onmouseout = function() { this.style.background = 'white'; };

        // Format dates
        const startDate = new Date(event.start_date).toLocaleDateString();
        const endDate = new Date(event.end_date).toLocaleDateString();
        const dateRange = startDate === endDate ? startDate : `${startDate} - ${endDate}`;

        // Status badge (handle both uppercase and lowercase)
        const statusKey = (event.status || '').toUpperCase();
        const statusColors = {
            'PENDING': { bg: '#fef3c7', text: '#92400e', label: 'Pending' },
            'APPROVED': { bg: '#d1fae5', text: '#065f46', label: 'Approved' },
            'REJECTED': { bg: '#fee2e2', text: '#991b1b', label: 'Rejected' },
            'CANCELLED': { bg: '#f3f4f6', text: '#6b7280', label: 'Cancelled' },
            'IN_REVIEW': { bg: '#dbeafe', text: '#1e40af', label: 'In Review' }
        };
        const status = statusColors[statusKey] || { bg: '#f3f4f6', text: '#374151', label: event.status };

        // Determine if event is editable (only PENDING events can be edited/cancelled)
        const isPending = statusKey === 'PENDING';
        // Respect server-provided view-only flag (event.can_edit === true means editable)
        const isEditable = (event.can_edit === true || event.can_edit === 1) && isPending;
        
        // Build action buttons
        let actionButtons = `
            <button onclick="viewEvent('${event.event_id}')" style="
                background: #f1f5f9;
                border: none;
                color: #475569;
                padding: 8px 16px;
                border-radius: 6px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
            " onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                View
            </button>
        `;
        
        if (isEditable) {
            actionButtons += `
                <button onclick="showEditEventModal('${event.event_id}')" style="
                    background: #dbeafe;
                    border: none;
                    color: #1e40af;
                    padding: 8px 16px;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.2s;
                    margin-left: 8px;
                " onmouseover="this.style.background='#bfdbfe'" onmouseout="this.style.background='#dbeafe'">
                    Edit
                </button>
                <button onclick="confirmCancelEvent('${event.event_id}', '${event.name.replace(/'/g, "\\'")}')" style="
                    background: #fee2e2;
                    border: none;
                    color: #991b1b;
                    padding: 8px 16px;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.2s;
                    margin-left: 8px;
                " onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                    Cancel
                </button>
            `;
        }

        tr.innerHTML = `
            <td style="padding: 16px;">
                <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">${event.name}</div>
                <div style="font-size: 13px; color: #64748b;">${event.description.substring(0, 60)}${event.description.length > 60 ? '...' : ''}</div>
            </td>
            <td style="padding: 16px; color: #475569;">${event.location}</td>
            <td style="padding: 16px; color: #475569;">${dateRange}</td>
            <td style="padding: 16px; text-align: center;">
                <span style="
                    background: ${status.bg};
                    color: ${status.text};
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-size: 13px;
                    font-weight: 600;
                    display: inline-block;
                ">${status.label}</span>
            </td>
            <td style="padding: 16px; text-align: center;">
                <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 4px;">
                    ${actionButtons}
                </div>
            </td>
        `;

        return tr;
    }

    // Function to view event details
    async function viewEvent(eventId) {
        try {
            // Show loading
            Swal.fire({
                title: 'Loading...',
                text: 'Fetching event details',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => { Swal.showLoading(); }
            });

            const response = await fetch(`/student-org/events/${eventId}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            
            // Handle 419 Page Expired error
            if (response.status === 419) {
                console.log('Session expired, redirecting to login...');
                window.location.href = '/login';
                return;
            }
            
            const data = await response.json();
            
            if (data.success && data.event) {
                const event = data.event;
                
                // Map status to display format (handle both upper and lowercase)
                const statusKey = (event.status || '').toUpperCase();
                const statusMap = {
                    'PENDING': { label: 'Pending', bg: '#fef3c7', text: '#92400e' },
                    'APPROVED': { label: 'Approved', bg: '#d1fae5', text: '#065f46' },
                    'REJECTED': { label: 'Rejected', bg: '#fee2e2', text: '#991b1b' },
                    'CANCELLED': { label: 'Cancelled', bg: '#f3f4f6', text: '#6b7280' }
                };
                const status = statusMap[statusKey] || { label: event.status || 'Unknown', bg: '#f3f4f6', text: '#6b7280' };
                
                // Format dates
                const startDate = event.start_date ? new Date(event.start_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A';
                const endDate = event.end_date ? new Date(event.end_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A';
                const dateRange = startDate === endDate ? startDate : `${startDate} - ${endDate}`;
                
                // Build SDG Icons HTML
                let sdgIconsHtml = '';
                if (event.sdg_aligned == 1 || event.sdg_aligned === true) {
                    let selectedSDGs = [];
                    if (event.selected_sdgs) {
                        try {
                            selectedSDGs = typeof event.selected_sdgs === 'string' ? JSON.parse(event.selected_sdgs) : event.selected_sdgs;
                        } catch (e) {
                            console.log('Error parsing SDGs:', e);
                        }
                    }
                    
                    if (selectedSDGs && selectedSDGs.length > 0) {
                        sdgIconsHtml = `
                            <div style="margin-top: 16px; padding: 16px; background: #f0fdf4; border-radius: 12px; border: 1px solid #bbf7d0;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                    <svg width="20" height="20" fill="#16a34a" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                    <span style="font-weight: 700; color: #16a34a; font-size: 15px;">SDG Aligned Event</span>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center;">
                                    ${selectedSDGs.map(sdgNum => `
                                        <img src="/images/SDG ICONS/E-WEB-Goal-${String(sdgNum).padStart(2, '0')}.png" 
                                             alt="SDG ${sdgNum}" 
                                             style="width: 60px; height: 60px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                             title="SDG Goal ${sdgNum}">
                                    `).join('')}
                                </div>
                            </div>
                        `;
                    }
                }
                
                // Build documents HTML - check individual document fields
                let documentsHtml = '';
                const docs = [];
                
                if (event.letter_of_intent) {
                    docs.push({ type: 'letter_of_intent', label: 'Letter of Intent', icon: '📄' });
                }
                if (event.letter_for_venue) {
                    docs.push({ type: 'letter_for_venue', label: 'Letter for Venue', icon: '📄' });
                }
                if (event.letter_for_participation) {
                    docs.push({ type: 'letter_for_participation', label: 'Letter for Participation', icon: '📄' });
                }
                if (event.outside_event_form) {
                    docs.push({ type: 'outside_event_form', label: 'Outside Event Form', icon: '📄' });
                }
                if (event.recommending_approval) {
                    docs.push({ type: 'recommending_approval', label: 'Recommending Approval', icon: '📄' });
                }
                
                if (docs.length > 0) {
                    documentsHtml = `
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            ${docs.map(doc => `
                                <a href="/student-org/events/${eventId}/document/${doc.type}" target="_blank" 
                                   style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; 
                                          background: #f1f5f9; border-radius: 6px; color: #3b82f6; 
                                          text-decoration: none; font-size: 13px; transition: all 0.2s;"
                                   onmouseover="this.style.background='#e2e8f0'" 
                                   onmouseout="this.style.background='#f1f5f9'">
                                    ${doc.icon} ${doc.label}
                                </a>
                            `).join('')}
                        </div>
                    `;
                } else {
                    documentsHtml = '<p style="color: #94a3b8; font-style: italic; margin: 0;">No documents uploaded</p>';
                }

                // Build approvals HTML (approval timeline)
                let approvalsHtml = '';
                if (data.approvals && data.approvals.length) {
                    approvalsHtml = `<div style="display: flex; flex-direction: column; gap: 8px;">`;
                    data.approvals.forEach(a => {
                        const status = (a.status || '').toLowerCase();
                        let bg = '#f3f4f6'; let color = '#374151';
                        if (status === 'approved') { bg = '#d1fae5'; color = '#065f46'; }
                        if (status === 'rejected') { bg = '#fee2e2'; color = '#991b1b'; }
                        if (status === 'pending' || status === 'under_review') { bg = '#fef3c7'; color = '#92400e'; }

                        approvalsHtml += `
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; background:#ffffff; border-radius:8px; border:1px solid #e6edf3;">
                                <div style="display:flex; gap:12px; align-items:center;">
                                    <div style="font-weight:700; color:#0f172a; min-width:120px;">${a.role}</div>
                                    <div style="font-size:13px; color:#475569;">${a.remarks ? a.remarks : ''}</div>
                                </div>
                                <div style="text-align:right; min-width:220px;">
                                    <div style="display:inline-block; background:${bg}; color:${color}; padding:6px 10px; border-radius:16px; font-weight:600; font-size:12px;">${a.status ? a.status.charAt(0).toUpperCase()+a.status.slice(1) : 'N/A'}</div>
                                    <div style="font-size:12px; color:#64748b; margin-top:6px;">${a.approved_at ? a.approved_at : ''} ${a.approved_by ? '<span style="display:block; color:#334155;">by ' + (a.approved_by || '') + '</span>' : ''}</div>
                                </div>
                            </div>
                        `;
                    });
                    approvalsHtml += `</div>`;
                } else {
                    approvalsHtml = '<p style="color:#94a3b8; font-style:italic; margin:0;">No approvals yet</p>';
                }

                // Build document routing progress HTML
                let docRoutingsHtml = '';
                if (data.document_routings && data.document_routings.length) {
                    docRoutingsHtml = `<div style="display:flex; flex-direction:column; gap:12px;">`;
                    data.document_routings.forEach(doc => {
                        let signRows = '';
                        (doc.signatories || []).forEach(s => {
                            const sstatus = (s.status || '').toLowerCase();
                            let sBg = '#f3f4f6'; let sColor = '#374151';
                            if (sstatus === 'approved') { sBg = '#d1fae5'; sColor = '#065f46'; }
                            if (sstatus === 'rejected') { sBg = '#fee2e2'; sColor = '#991b1b'; }
                            if (sstatus === 'pending') { sBg = '#fef3c7'; sColor = '#92400e'; }

                            signRows += `
                                <tr>
                                    <td style="padding:8px; border-bottom:1px solid #eef2f7;">${s.role}</td>
                                    <td style="padding:8px; border-bottom:1px solid #eef2f7;">${s.user_name ?? 'Unassigned'}</td>
                                    <td style="padding:8px; border-bottom:1px solid #eef2f7;"><span style="background:${sBg}; color:${sColor}; padding:4px 8px; border-radius:12px; font-weight:600; font-size:12px;">${s.status || ''}</span></td>
                                    <td style="padding:8px; border-bottom:1px solid #eef2f7;">${s.acted_at || ''}</td>
                                    <td style="padding:8px; border-bottom:1px solid #eef2f7;">${s.signature_hash ? '<code style="font-size:11px;">' + s.signature_hash.substr(0,8) + '</code>' : ''}</td>
                                </tr>
                            `;
                        });

                        docRoutingsHtml += `
                            <div style="background:#fff; border:1px solid #e6edf3; border-radius:8px; padding:12px;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                    <div style="font-weight:700; color:#0f172a;">${doc.document_type}</div>
                                    <div style="font-size:13px; color:#64748b;">
                                        ${doc.signed_file_path ? '<a href="/storage/' + doc.signed_file_path + '" target="_blank">View signed file</a>' : (doc.original_file_path ? '<a href="/storage/' + doc.original_file_path + '" target="_blank">View file</a>' : '')}
                                    </div>
                                </div>
                                <div style="overflow:auto; max-height:220px;">
                                    <table style="width:100%; border-collapse:collapse; font-size:13px;">
                                        <thead style="background:#f8fafc; font-weight:700; color:#334155;">
                                            <tr>
                                                <th style="text-align:left; padding:8px;">Role</th>
                                                <th style="text-align:left; padding:8px;">Signatory</th>
                                                <th style="text-align:left; padding:8px;">Status</th>
                                                <th style="text-align:left; padding:8px;">Timestamp</th>
                                                <th style="text-align:left; padding:8px;">Signature</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${signRows}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        `;
                    });
                    docRoutingsHtml += `</div>`;
                } else {
                    docRoutingsHtml = '<p style="color:#94a3b8; font-style:italic; margin:0;">No document signing progress yet</p>';
                }

                Swal.fire({
                    title: '',
                    html: `
                        <div style="text-align: left;">
                            <!-- Event Header -->
                            <div style="margin-bottom: 20px;">
                                <h2 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">${event.name || 'Event Details'}</h2>
                                <span style="
                                    display: inline-block;
                                    background: ${status.bg};
                                    color: ${status.text};
                                    padding: 6px 14px;
                                    border-radius: 20px;
                                    font-size: 13px;
                                    font-weight: 600;
                                ">${status.label}</span>
                            </div>
                            
                            <!-- Event Info Grid -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                                <div style="padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">📍 Location</div>
                                    <div style="font-weight: 600; color: #334155;">${event.location || 'N/A'}</div>
                                </div>
                                <div style="padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">📅 Date</div>
                                    <div style="font-weight: 600; color: #334155;">${dateRange}</div>
                                </div>
                                <div style="padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">🏷️ Event Type</div>
                                    <div style="font-weight: 600; color: #334155; text-transform: capitalize;">${event.event_type || 'N/A'}</div>
                                </div>
                                <div style="padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">🕐 Submitted</div>
                                    <div style="font-weight: 600; color: #334155;">${event.submitted_at || 'N/A'}</div>
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <div style="margin-bottom: 20px;">
                                <div style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 8px;">📝 Description</div>
                                <div style="padding: 12px; background: #f8fafc; border-radius: 8px; color: #475569; line-height: 1.6;">
                                    ${event.description || 'No description provided'}
                                </div>
                            </div>
                            
                            <!-- SDG Icons -->
                            ${sdgIconsHtml}
                            
                            <!-- Documents Section -->
                            <div style="margin-top: 20px;">
                                <div style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 12px;">📎 Attached Documents</div>
                                ${documentsHtml}
                            </div>

                            <!-- Approval Progress -->
                            <div style="margin-top: 20px;">
                                <div style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 12px;">🔁 Approval Progress</div>
                                ${approvalsHtml}
                            </div>

                            <!-- Document Signing Progress -->
                            <div style="margin-top: 20px;">
                                <div style="font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 12px;">🖋 Document Signing Progress</div>
                                ${docRoutingsHtml}
                            </div>
                        </div>
                    `,
                    width: '650px',
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#667eea',
                    customClass: {
                        popup: 'event-details-modal'
                    }
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to load event details',
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            }
        } catch (error) {
            console.error('Error loading event details:', error);
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while loading event details',
                icon: 'error',
                confirmButtonColor: '#667eea'
            });
        }
    }

    // ============== EDIT EVENT FUNCTIONS ==============
    
    // Show Edit Event Modal
    async function showEditEventModal(eventId) {
        try {
            // Show loading
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Loading Event...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
            }

            const response = await fetch(`/student-org/events/${eventId}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (data.success && data.event) {
                const event = data.event;
                
                // Close loading
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }

                // Populate the form
                document.getElementById('edit_event_id').value = eventId;
                document.getElementById('edit_event_name').value = event.name || '';
                document.getElementById('edit_location').value = event.location || '';
                document.getElementById('edit_description').value = event.description || '';
                
                // Format dates for input fields (YYYY-MM-DD)
                if (event.start_date) {
                    document.getElementById('edit_start_date').value = event.start_date.split(' ')[0];
                }
                if (event.end_date) {
                    document.getElementById('edit_end_date').value = event.end_date.split(' ')[0];
                }

                // Handle SDG alignment
                const sdgAligned = event.sdg_aligned === 1 || event.sdg_aligned === true;
                document.getElementById('edit_sdg_yes').checked = sdgAligned;
                document.getElementById('edit_sdg_no').checked = !sdgAligned;
                toggleEditSDGList(sdgAligned);

                // If SDG aligned, check the boxes
                if (sdgAligned && event.selected_sdgs) {
                    let sdgs = event.selected_sdgs;
                    if (typeof sdgs === 'string') {
                        try {
                            sdgs = JSON.parse(sdgs);
                        } catch (e) {
                            sdgs = sdgs.split(',').map(s => s.trim());
                        }
                    }
                    
                    // Clear all checkboxes first
                    document.querySelectorAll('.edit-sdg-checkbox').forEach(cb => cb.checked = false);
                    
                    // Check the selected ones
                    if (Array.isArray(sdgs)) {
                        sdgs.forEach(sdg => {
                            const checkbox = document.querySelector(`.edit-sdg-checkbox[value="${sdg}"]`);
                            if (checkbox) checkbox.checked = true;
                        });
                    }
                }

                // Show the modal
                const modal = document.getElementById('editEventModal');
                modal.style.display = 'flex';
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to load event details',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert(data.message || 'Failed to load event details');
                }
            }
        } catch (error) {
            console.error('Error loading event:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while loading event details',
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('An error occurred while loading event details');
            }
        }
    }

    // Close Edit Event Modal
    function closeEditEventModal() {
        const modal = document.getElementById('editEventModal');
        modal.style.display = 'none';
        document.getElementById('editEventForm').reset();
    }

    // Toggle SDG List visibility in edit modal
    function toggleEditSDGList(show) {
        const sdgList = document.getElementById('edit_sdg_list');
        sdgList.style.display = show ? 'block' : 'none';
    }

    // Handle Edit Event Form Submit
    async function handleEditEventSubmit(e) {
        e.preventDefault();

        const eventId = document.getElementById('edit_event_id').value;
        const form = document.getElementById('editEventForm');
        const updateBtn = document.getElementById('updateEventBtn');
        const updateBtnText = document.getElementById('updateBtnText');
        const updateBtnSpinner = document.getElementById('updateBtnSpinner');

        // Validate dates (prevent past start date and ensure end >= start)
        const editStart = document.getElementById('edit_start_date');
        const editEnd = document.getElementById('edit_end_date');
        const todayStr = new Date().toISOString().split('T')[0];

        if (editStart && editStart.value && editStart.value < todayStr) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ title: 'Validation Error', text: 'Start date cannot be in the past', icon: 'error', confirmButtonColor: '#667eea' });
            } else {
                alert('Start date cannot be in the past');
            }
            return;
        }

        if (editStart && editEnd && editStart.value && editEnd.value && editEnd.value < editStart.value) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ title: 'Validation Error', text: 'End date cannot be before the start date', icon: 'error', confirmButtonColor: '#667eea' });
            } else {
                alert('End date cannot be before the start date');
            }
            return;
        }

        // Disable button and show spinner
        updateBtn.disabled = true;
        updateBtnText.style.display = 'none';
        updateBtnSpinner.style.display = 'inline';

        // Gather form data
        const sdgAligned = document.getElementById('edit_sdg_yes').checked;
        let selectedSdgs = [];
        if (sdgAligned) {
            document.querySelectorAll('.edit-sdg-checkbox:checked').forEach(cb => {
                selectedSdgs.push(cb.value);
            });
        }

        const formData = {
            event_name: document.getElementById('edit_event_name').value,
            location: document.getElementById('edit_location').value,
            description: document.getElementById('edit_description').value,
            start_date: document.getElementById('edit_start_date').value,
            end_date: document.getElementById('edit_end_date').value,
            sdg_aligned: sdgAligned ? 'yes' : 'no',
            selected_sdgs: sdgAligned ? JSON.stringify(selectedSdgs) : null
        };

        try {
            const response = await fetch(`/student-org/events/${eventId}/update`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (data.success) {
                closeEditEventModal();
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Event updated successfully!',
                        icon: 'success',
                        confirmButtonColor: '#667eea',
                        timer: 2000
                    }).then(() => {
                        loadMyEvents();
                    });
                } else {
                    alert('Event updated successfully!');
                    loadMyEvents();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to update event',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert(data.message || 'Failed to update event');
                }
            }
        } catch (error) {
            console.error('Error updating event:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while updating the event',
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('An error occurred while updating the event');
            }
        } finally {
            // Reset button state
            updateBtn.disabled = false;
            updateBtnText.style.display = 'inline';
            updateBtnSpinner.style.display = 'none';
        }
    }

    // ============== CANCEL EVENT FUNCTIONS ==============
    
    // Show Cancel Event Confirmation Modal
    function confirmCancelEvent(eventId, eventName) {
        document.getElementById('cancelEventId').value = eventId;
        document.getElementById('cancelEventName').textContent = eventName;
        document.getElementById('cancelEventModal').style.display = 'flex';
    }

    // Close Cancel Event Modal
    function closeCancelEventModal() {
        document.getElementById('cancelEventModal').style.display = 'none';
    }

    // Execute Cancel Event
    async function executeCancelEvent() {
        const eventId = document.getElementById('cancelEventId').value;
        const cancelBtn = document.getElementById('confirmCancelBtn');
        const cancelBtnText = document.getElementById('cancelBtnText');
        const cancelBtnSpinner = document.getElementById('cancelBtnSpinner');

        // Disable button and show spinner
        cancelBtn.disabled = true;
        cancelBtnText.style.display = 'none';
        cancelBtnSpinner.style.display = 'inline';

        try {
            const response = await fetch(`/student-org/events/${eventId}/cancel`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (data.success) {
                closeCancelEventModal();
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Event has been cancelled successfully',
                        icon: 'success',
                        confirmButtonColor: '#667eea',
                        timer: 2000
                    }).then(() => {
                        loadMyEvents();
                    });
                } else {
                    alert('Event has been cancelled successfully');
                    loadMyEvents();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to cancel event',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert(data.message || 'Failed to cancel event');
                }
            }
        } catch (error) {
            console.error('Error cancelling event:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while cancelling the event',
                    icon: 'error',
                    confirmButtonColor: '#667eea'
                });
            } else {
                alert('An error occurred while cancelling the event');
            }
        } finally {
            // Reset button state
            cancelBtn.disabled = false;
            cancelBtnText.style.display = 'inline';
            cancelBtnSpinner.style.display = 'none';
        }
    }

    // Master function to hide all dashboard sections
    function hideAllSections() {
        const allSections = [
            'accreditationSection', 
            'eventsChoiceSection', 
            'eventActionsSection', 
            'createEventModal', 
            'myEventsSection', 
            'allEventsSection', 
            'leaderboardSection', 
            'calendarSection', 
            'financeSection', 
            'reportsSection',
            'announcementsSection',
            'profileSection',
            'orgProfileSection',
            'organizationHubSection',
            'officerManagementSection',
            'otherConcernsSection',
            'approvedEventsSection'
        ];
        allSections.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.style.display = 'none';
        });
    }

    function showSection(section) {
        // Update current section tracker
        setCurrentOrgSection(section);
        
        // Ensure sidebar is visible and expanded
        const sidebar = document.querySelector('.sidebar, aside');
        if (sidebar) {
            sidebar.style.display = 'block';
            sidebar.style.visibility = 'visible';
            sidebar.style.opacity = '1';
            sidebar.classList.remove('collapsed');
            console.log('Student org sidebar visibility ensured');
        }
        
        console.log('Showing section:', section);
        
        // Handle all-events section specially
        if (section === 'all-events') {
            showAllEventsSection();
            return;
        }
        
        // Handle calendar section
        if (section === 'calendar') {
            showCalendarSection();
            return;
        }
        
        // Handle leaderboard section
        if (section === 'leaderboard') {
            showLeaderboardSection();
            return;
        }
        
        // Handle finance section
        if (section === 'finance') {
            showFinanceSection();
            return;
        }
        
        // Handle reports section
        if (section === 'reports') {
            showReportsSection();
            return;
        }
        
        // Handle announcements section
        if (section === 'announcement' || section === 'announcements') {
            showAnnouncementsSection();
            return;
        }
        
        // Handle organization profile section
        if (section === 'organization') {
            showOrganizationSubMenu();
            return;
        }
        
        // Handle organization hub section
        if (section === 'organization-hub') {
            showOrganizationHubSection();
            return;
        }
        
        // Handle officer management section
        if (section === 'officer-management') {
            showOfficerManagementSection();
            return;
        }
        
        // Handle approved events section
        if (section === 'approved-events') {
            showApprovedEventsSection();
            return;
        }
        
        alert(section.charAt(0).toUpperCase() + section.slice(1) + ' section - Coming soon!');
    }
    
    // Function to show organization sub-menu (Organization Hub + Officer Management)
    function showOrganizationSubMenu() {
        // Update current section tracker
        setCurrentOrgSection('organization');
        
        // Hide all other sections
        hideAllSections();
        
        // Show a selection screen for Organization Hub vs Officer Management
        let orgMenuSection = document.getElementById('orgProfileSection');
        if (!orgMenuSection) {
            orgMenuSection = document.createElement('div');
            orgMenuSection.id = 'orgProfileSection';
            orgMenuSection.style.cssText = 'display: none; padding: 40px 20px;';
            document.querySelector('.main-content, main').appendChild(orgMenuSection);
        }
        
        orgMenuSection.innerHTML = `
            <div style="max-width: 900px; margin: 0 auto;">
                <!-- Header -->
                <div style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 30px 40px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center;">
                    <h1 style="margin: 0; font-size: 2rem;"><i class="fas fa-building"></i> Organization</h1>
                    <p style="margin: 8px 0 0 0; opacity: 0.9;">View organizations and manage officers</p>
                </div>
                
                <!-- Selection Cards -->
                <div style="background: white; padding: 40px; border-radius: 0 0 16px 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                        <!-- Organization Hub Card -->
                        <div onclick="showOrganizationHubSection()" style="
                            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                            border: 2px solid #3b82f6;
                            border-radius: 16px;
                            padding: 32px;
                            cursor: pointer;
                            transition: all 0.3s;
                            text-align: center;
                        " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(59,130,246,0.2)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                            <div style="width: 80px; height: 80px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i class="fas fa-building" style="font-size: 32px; color: white;"></i>
                            </div>
                            <h3 style="margin: 0 0 12px; color: #1e40af; font-size: 20px;">Organization Hub</h3>
                            <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.6;">
                                View all accredited organizations and their officers
                            </p>
                        </div>

                        <!-- Officer Management Card -->
                        <div onclick="showOfficerManagementSection()" style="
                            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
                            border: 2px solid #10b981;
                            border-radius: 16px;
                            padding: 32px;
                            cursor: pointer;
                            transition: all 0.3s;
                            text-align: center;
                        " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(16,185,129,0.2)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                            <div style="width: 80px; height: 80px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i class="fas fa-user-tie" style="font-size: 32px; color: white;"></i>
                            </div>
                            <h3 style="margin: 0 0 12px; color: #059669; font-size: 20px;">Officer Management</h3>
                            <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.6;">
                                Manage your organization's officers list
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        orgMenuSection.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    // Function to show organization profile (called from older UI elements)
    function showOrganizationProfile() {
        // Update current section tracker
        setCurrentOrgSection('organization');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create organization profile section
        let orgProfileSection = document.getElementById('orgProfileSection');
        if (!orgProfileSection) {
            orgProfileSection = document.createElement('div');
            orgProfileSection.id = 'orgProfileSection';
            orgProfileSection.style.cssText = 'display: none; padding: 40px 20px;';
            orgProfileSection.innerHTML = `
                <div style="max-width: 1200px; margin: 0 auto;">
                    <!-- Header -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 40px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        <h1 style="margin: 0; font-size: 2rem;"><i class="fas fa-building"></i> Organization Profile</h1>
                        <p style="margin: 8px 0 0 0; opacity: 0.9;">View and manage your organization's information</p>
                    </div>
                    
                    <!-- Main Content -->
                    <div style="background: white; padding: 30px 40px; border-radius: 0 0 16px 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        <!-- Organization Header Card -->
                        <div style="display: flex; gap: 30px; align-items: flex-start; margin-bottom: 30px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0;">
                            <div style="flex-shrink: 0;">
                                @if(isset($organization->logo_path) && $organization->logo_path)
                                    <img src="{{ asset('storage/' . $organization->logo_path) }}" 
                                         alt="Organization Logo" 
                                         style="width: 120px; height: 120px; border-radius: 16px; object-fit: cover; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                @else
                                    <div style="width: 120px; height: 120px; border-radius: 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                                        <i class="fas fa-building"></i>
                                    </div>
                                @endif
                            </div>
                            <div style="flex: 1;">
                                <h2 style="margin: 0 0 8px 0; font-size: 1.8rem; color: #2d3748;">{{ $organization->organization_name ?? $organization->orgs_name ?? 'Organization Name' }}</h2>
                                <p style="margin: 0 0 15px 0; color: #667eea; font-weight: 600; font-size: 1.1rem;">{{ $organization->abbreviation ?? 'N/A' }}</p>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <span style="padding: 6px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; background: {{ ($organization->status ?? 'pending') === 'accredited' ? '#d4edda' : '#fff3cd' }}; color: {{ ($organization->status ?? 'pending') === 'accredited' ? '#155724' : '#856404' }};">
                                        <i class="fas fa-{{ ($organization->status ?? 'pending') === 'accredited' ? 'check-circle' : 'clock' }}"></i>
                                        {{ ucfirst($organization->status ?? 'Pending') }}
                                    </span>
                                    @if(isset($organization->orgs_type))
                                    <span style="padding: 6px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; background: #e8f4fd; color: #0369a1;">
                                        <i class="fas fa-tag"></i>
                                        {{ $organization->orgs_type }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Information Grid -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                            <!-- President Info -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
                                <h4 style="margin: 0 0 15px 0; color: #667eea; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-user-tie"></i> President
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->president_name ?? $organization->president ?? 'Not specified' }}</p>
                            </div>
                            
                            <!-- Contact Email -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981;">
                                <h4 style="margin: 0 0 15px 0; color: #10b981; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-envelope"></i> Email
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->organization_email ?? $organization->email ?? $organization->email_address ?? 'Not specified' }}</p>
                            </div>
                            
                            <!-- Contact Number -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #f59e0b;">
                                <h4 style="margin: 0 0 15px 0; color: #f59e0b; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-phone"></i> Contact Number
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->contact_number ?? $organization->contact ?? 'Not specified' }}</p>
                            </div>
                            
                            <!-- Student ID -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #8b5cf6;">
                                <h4 style="margin: 0 0 15px 0; color: #8b5cf6; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-id-card"></i> Student ID
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->student_id_number ?? 'Not specified' }}</p>
                            </div>
                            
                            <!-- Degree Program -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #ec4899;">
                                <h4 style="margin: 0 0 15px 0; color: #ec4899; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-graduation-cap"></i> Degree Program
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->degree_program ?? 'Not specified' }}</p>
                            </div>
                            
                            <!-- Year Level -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #06b6d4;">
                                <h4 style="margin: 0 0 15px 0; color: #06b6d4; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fas fa-layer-group"></i> Year Level
                                </h4>
                                <p style="margin: 0; font-size: 1.1rem; color: #2d3748; font-weight: 600;">{{ $organization->year_level ?? 'Not specified' }}</p>
                            </div>
                        </div>
                        
                        <!-- Description Section -->
                        @if(isset($organization->description) || isset($organization->org_description))
                        <div style="margin-top: 30px; padding: 25px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px;">
                            <h4 style="margin: 0 0 15px 0; color: #374151; font-size: 1rem;">
                                <i class="fas fa-info-circle"></i> About the Organization
                            </h4>
                            <p style="margin: 0; color: #4b5563; line-height: 1.7;">{{ $organization->description ?? $organization->org_description ?? 'No description available.' }}</p>
                        </div>
                        @endif
                        
                        <!-- Social Media -->
                        @if(isset($organization->facebook_account) && $organization->facebook_account)
                        <div style="margin-top: 25px;">
                            <h4 style="margin: 0 0 15px 0; color: #374151; font-size: 1rem;">
                                <i class="fas fa-share-alt"></i> Social Media
                            </h4>
                            <a href="{{ $organization->facebook_account }}" target="_blank" 
                               style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 20px; background: #1877f2; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fab fa-facebook"></i> Facebook Page
                            </a>
                        </div>
                        @endif
                        
                        <!-- Adviser Section -->
                        <div style="margin-top: 30px; padding: 25px; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; border-left: 4px solid #f59e0b;">
                            <h4 style="margin: 0 0 20px 0; color: #92400e; font-size: 1.1rem;">
                                <i class="fas fa-chalkboard-teacher"></i> Organization Adviser
                            </h4>
                            @if(isset($adviser) && $adviser)
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                                <div>
                                    <span style="font-size: 0.8rem; color: #92400e; text-transform: uppercase;">Name</span>
                                    <p style="margin: 5px 0 0 0; font-weight: 600; color: #78350f;">{{ trim(($adviser->adv_first_name ?? '') . ' ' . ($adviser->adv_last_name ?? '')) ?: 'Not assigned' }}</p>
                                </div>
                                <div>
                                    <span style="font-size: 0.8rem; color: #92400e; text-transform: uppercase;">Email</span>
                                    <p style="margin: 5px 0 0 0; font-weight: 600; color: #78350f;">{{ $adviser->adv_email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <span style="font-size: 0.8rem; color: #92400e; text-transform: uppercase;">Department</span>
                                    <p style="margin: 5px 0 0 0; font-weight: 600; color: #78350f;">{{ $adviser->adv_department ?? 'N/A' }}</p>
                                </div>
                                @if(isset($adviser->adv_contact_number) && $adviser->adv_contact_number)
                                <div>
                                    <span style="font-size: 0.8rem; color: #92400e; text-transform: uppercase;">Contact</span>
                                    <p style="margin: 5px 0 0 0; font-weight: 600; color: #78350f;">{{ $adviser->adv_contact_number }}</p>
                                </div>
                                @endif
                            </div>
                            @else
                            <p style="margin: 0; color: #92400e;"><i class="fas fa-info-circle"></i> No adviser has been assigned yet.</p>
                            @endif
                        </div>
                        
                        <!-- Officers Section -->
                        <div style="margin-top: 30px; padding: 25px; background: #f0f9ff; border-radius: 12px; border-left: 4px solid #3b82f6;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <h4 style="margin: 0; color: #1e40af; font-size: 1.1rem;">
                                    <i class="fas fa-users"></i> Organization Officers
                                </h4>
                                <button onclick="openOfficerModal()" style="padding: 8px 16px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.85rem;">
                                    <i class="fas fa-plus"></i> Add Officer
                                </button>
                            </div>
                            
                            @if(isset($officers) && count($officers) > 0)
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
                                @foreach($officers as $officer)
                                @php
                                    $officerName = $officer->stud_full_name ?? $officer->offi_det_full_name ?? 'N/A';
                                    $officerId = $officer->stud_id_number ?? $officer->offi_det_student_id ?? 'N/A';
                                    $isFromApplication = isset($officer->from_application) && $officer->from_application;
                                @endphp
                                <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: relative;">
                                    @if(!$isFromApplication)
                                    <div style="position: absolute; top: 10px; right: 10px;">
                                        <button onclick="editOfficer('{{ $officer->offi_det_id }}')" style="background: none; border: none; color: #3b82f6; cursor: pointer; padding: 5px;" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteOfficer('{{ $officer->offi_det_id }}')" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px;" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    @endif
                                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                                        <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                            {{ strtoupper(substr($officerName, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p style="margin: 0; font-weight: 600; color: #1e40af;">{{ $officerName }}</p>
                                            <span style="font-size: 0.8rem; color: #3b82f6; font-weight: 500;">{{ $officer->offi_det_position ?? 'Member' }}</span>
                                        </div>
                                    </div>
                                    <div style="font-size: 0.85rem; color: #64748b;">
                                        <p style="margin: 3px 0;"><i class="fas fa-id-card" style="width: 16px;"></i> {{ $officerId }}</p>
                                        <p style="margin: 3px 0;"><i class="fas fa-graduation-cap" style="width: 16px;"></i> {{ $officer->offi_det_program ?? 'N/A' }}</p>
                                        @if($officer->offi_det_email ?? null)
                                        <p style="margin: 3px 0;"><i class="fas fa-envelope" style="width: 16px;"></i> {{ $officer->offi_det_email }}</p>
                                        @endif
                                        @if(isset($officer->offi_det_contact) && $officer->offi_det_contact)
                                        <p style="margin: 3px 0;"><i class="fas fa-phone" style="width: 16px;"></i> {{ $officer->offi_det_contact }}</p>
                                        @elseif(isset($officer->offi_det_contact_number) && $officer->offi_det_contact_number)
                                        <p style="margin: 3px 0;"><i class="fas fa-phone" style="width: 16px;"></i> {{ $officer->offi_det_contact_number }}</p>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div style="text-align: center; padding: 30px; color: #64748b;">
                                <i class="fas fa-users" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                                <p style="margin: 0;">No officers have been added yet.</p>
                                <p style="margin: 5px 0 0 0; font-size: 0.9rem;">Click "Add Officer" to add your organization's officers.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            `;
            document.querySelector('.main-content').appendChild(orgProfileSection);
        }
        
        orgProfileSection.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    // Officer Modal Functions
    function openOfficerModal(officerData = null) {
        const isEdit = officerData !== null;
        const modalHtml = `
            <div id="officerModal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 10000;">
                <div style="background: white; border-radius: 16px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0;"><i class="fas fa-user-plus"></i> ${isEdit ? 'Edit' : 'Add'} Officer</h3>
                    </div>
                    <form id="officerForm" style="padding: 25px;">
                        <input type="hidden" name="offi_det_id" value="${isEdit ? officerData.offi_det_id : ''}">
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Full Name *</label>
                            <input type="text" name="stud_full_name" required value="${isEdit ? officerData.stud_full_name || '' : ''}"
                                   style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Student ID *</label>
                            <input type="text" name="stud_id_number" required value="${isEdit ? officerData.stud_id_number || '' : ''}"
                                   style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Position *</label>
                            <select name="offi_det_position" required style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                                <option value="">Select Position</option>
                                <option value="President" ${isEdit && officerData.offi_det_position === 'President' ? 'selected' : ''}>President</option>
                                <option value="Vice President" ${isEdit && officerData.offi_det_position === 'Vice President' ? 'selected' : ''}>Vice President</option>
                                <option value="Secretary" ${isEdit && officerData.offi_det_position === 'Secretary' ? 'selected' : ''}>Secretary</option>
                                <option value="Treasurer" ${isEdit && officerData.offi_det_position === 'Treasurer' ? 'selected' : ''}>Treasurer</option>
                                <option value="Auditor" ${isEdit && officerData.offi_det_position === 'Auditor' ? 'selected' : ''}>Auditor</option>
                                <option value="P.R.O." ${isEdit && officerData.offi_det_position === 'P.R.O.' ? 'selected' : ''}>P.R.O.</option>
                                <option value="Business Manager" ${isEdit && officerData.offi_det_position === 'Business Manager' ? 'selected' : ''}>Business Manager</option>
                                <option value="Member" ${isEdit && officerData.offi_det_position === 'Member' ? 'selected' : ''}>Member</option>
                                <option value="Other" ${isEdit && officerData.offi_det_position === 'Other' ? 'selected' : ''}>Other</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Program/Course</label>
                            <input type="text" name="offi_det_program" value="${isEdit ? officerData.offi_det_program || '' : ''}"
                                   style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Email</label>
                            <input type="email" name="offi_det_email" value="${isEdit ? officerData.offi_det_email || '' : ''}"
                                   style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #374151;">Contact Number</label>
                            <input type="text" name="offi_det_contact" value="${isEdit ? officerData.offi_det_contact || '' : ''}"
                                   style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" onclick="closeOfficerModal()" style="padding: 10px 20px; background: #e5e7eb; color: #374151; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                Cancel
                            </button>
                            <button type="submit" style="padding: 10px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                <i class="fas fa-save"></i> ${isEdit ? 'Update' : 'Save'} Officer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        document.getElementById('officerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            saveOfficer(new FormData(this));
        });
    }
    
    function closeOfficerModal() {
        const modal = document.getElementById('officerModal');
        if (modal) modal.remove();
    }
    
    function saveOfficer(formData) {
        const data = Object.fromEntries(formData.entries());
        
        fetch('{{ route("officers.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                closeOfficerModal();
                showNotification('success', 'Officer saved successfully!');
                // Reload the page to refresh officers list
                location.reload();
            } else {
                showNotification('error', result.message || 'Failed to save officer');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred while saving');
        });
    }
    
    function editOfficer(offiDetId) {
        // Fetch officer data and open modal
        fetch(`/officers/${offiDetId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    openOfficerModal(data.officer);
                } else {
                    showNotification('error', 'Failed to load officer data');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'An error occurred');
            });
    }
    
    function deleteOfficer(offiDetId) {
        if (!confirm('Are you sure you want to remove this officer?')) return;
        
        fetch(`/officers/${offiDetId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showNotification('success', 'Officer removed successfully!');
                location.reload();
            } else {
                showNotification('error', result.message || 'Failed to remove officer');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred');
        });
    }
    
    // Function to show finance section
    function showFinanceSection() {
        // Update current section tracker
        setCurrentOrgSection('finance');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create finance section
        let financeSection = document.getElementById('financeSection');
        if (!financeSection) {
            financeSection = document.createElement('div');
            financeSection.id = 'financeSection';
            financeSection.style.cssText = 'display: none; padding: 40px 20px;';
            financeSection.innerHTML = `
                <div style="max-width: 1400px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 30px 40px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                            <div>
                                <h1 style="margin: 0; font-size: 2rem;"><i class="fas fa-wallet"></i> Finance Reports</h1>
                                <p style="margin: 8px 0 0 0; opacity: 0.9;">Submit finance reports for completed events</p>
                            </div>
                            <div style="display: flex; gap: 12px;">
                                <select id="finance-status-filter" onchange="loadFinanceEvents()" 
                                    style="padding: 10px 16px; border: none; border-radius: 8px; background: rgba(255,255,255,0.2); color: white; cursor: pointer;">
                                    <option value="" style="color: #333;">All Status</option>
                                    <option value="pending" style="color: #333;">Pending</option>
                                    <option value="submitted" style="color: #333;">Submitted</option>
                                    <option value="approved" style="color: #333;">Approved</option>
                                    <option value="rejected" style="color: #333;">Rejected</option>
                                    <option value="delayed" style="color: #333;">Delayed</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Finance Stats -->
                    <div id="finance-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; padding: 24px 30px; background: #f8f9fa; border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                        <div style="text-align: center; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <div id="stat-total-events" style="font-size: 2rem; font-weight: bold; color: #667eea;">-</div>
                            <div style="color: #666; font-size: 0.9rem;">Total Events</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <div id="stat-pending-reports" style="font-size: 2rem; font-weight: bold; color: #f59e0b;">-</div>
                            <div style="color: #666; font-size: 0.9rem;">Pending Reports</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <div id="stat-submitted-reports" style="font-size: 2rem; font-weight: bold; color: #10b981;">-</div>
                            <div style="color: #666; font-size: 0.9rem;">Submitted</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <div id="stat-total-expenses" style="font-size: 1.5rem; font-weight: bold; color: #ef4444;">-</div>
                            <div style="color: #666; font-size: 0.9rem;">Total Expenses</div>
                        </div>
                    </div>
                    
                    <div id="finance-container" style="background: white; padding: 30px; border-radius: 0 0 16px 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                        <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance data...</p>
                    </div>
                </div>
            `;
            document.querySelector('.main-content').appendChild(financeSection);
        }
        
        financeSection.style.display = 'block';
        loadFinanceEvents();
    }
    
    // Function to show Approved Events section
    function showApprovedEventsSection() {
        // Update current section tracker
        setCurrentOrgSection('approved-events');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create approved events section
        let approvedEventsSection = document.getElementById('approvedEventsSection');
        if (!approvedEventsSection) {
            approvedEventsSection = document.createElement('div');
            approvedEventsSection.id = 'approvedEventsSection';
            approvedEventsSection.style.cssText = 'display: none; padding: 40px 20px;';
            approvedEventsSection.innerHTML = `
                <div style="max-width: 1400px; margin: 0 auto;">
                    <!-- Header -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 40px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                            <div>
                                <h1 style="margin: 0; font-size: 2rem;"><i class="fas fa-calendar-check"></i> Approved Events</h1>
                                <p style="margin: 8px 0 0 0; opacity: 0.9;">View and manage your approved events, track attendance, and submit finance reports</p>
                            </div>
                            <div style="display: flex; gap: 12px;">
                                <select id="approved-events-status-filter" onchange="loadApprovedEvents()" 
                                    style="padding: 10px 16px; border: none; border-radius: 8px; background: rgba(255,255,255,0.2); color: white; cursor: pointer;">
                                    <option value="" style="color: #333;">All Status</option>
                                    <option value="APPROVED" style="color: #333;">Approved</option>
                                    <option value="ONGOING" style="color: #333;">Ongoing</option>
                                    <option value="COMPLETED" style="color: #333;">Completed</option>
                                </select>
                                <input type="text" id="approved-events-search" placeholder="Search events..." 
                                    style="padding: 10px 16px; border: none; border-radius: 8px; min-width: 200px;"
                                    onkeyup="debounce(loadApprovedEvents, 300)()">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Events Container -->
                    <div id="approved-events-container" style="background: white; padding: 30px; border-radius: 0 0 16px 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                        <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading approved events...</p>
                    </div>
                </div>
            `;
            document.querySelector('.main-content').appendChild(approvedEventsSection);
        }
        
        approvedEventsSection.style.display = 'block';
        loadApprovedEvents();
    }
    
    // Check for pending awards form
    function checkForPendingAwardsForm(events) {
        // Find first completed event with pending awards form
        const pendingEvent = events.find(event => 
            event.ev_status === 'COMPLETED' && 
            event.post_event_form_status === 'pending'
        );
        
        if (pendingEvent) {
            // Show awards modal after a brief delay
            setTimeout(() => {
                showAwardsFormModal(pendingEvent.event_id);
            }, 500);
        }
    }
    
    // Load Approved Events
    function loadApprovedEvents() {
        const container = document.getElementById('approved-events-container');
        if (!container) return;
        
        const search = document.getElementById('approved-events-search')?.value || '';
        const status = document.getElementById('approved-events-status-filter')?.value || '';
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading events...</p></div>';
        
        fetch(`/student-org/approved-events?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Approved events response:', data);
            if (data.success && data.events && data.events.length > 0) {
                let html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 24px;">';
                
                data.events.forEach(event => {
                    const statusColor = getStatusColor(event.ev_status || event.status);
                    const financeStatus = getFinanceStatusBadge(event.finance_report_status, event.is_finance_delayed);
                    const startDate = new Date(event.start_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    const endDate = new Date(event.end_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    
                    html += `
                        <div style="
                            background: white;
                            border-radius: 16px;
                            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                            border: 1px solid #e5e7eb;
                            overflow: hidden;
                            transition: all 0.3s;
                        " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
                            <!-- Event Header -->
                            <div style="background: ${statusColor}; padding: 20px; color: white;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <h3 style="margin: 0; font-size: 18px; font-weight: 600;">${event.name}</h3>
                                    <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                                        ${event.ev_status || event.status}
                                    </span>
                                </div>
                                <p style="margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">
                                    <i class="fas fa-calendar"></i> ${startDate} - ${endDate}
                                </p>
                            </div>
                            
                            <!-- Event Body -->
                            <div style="padding: 20px;">
                                <p style="margin: 0 0 16px; color: #64748b; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-map-marker-alt"></i> ${event.location || 'No location specified'}
                                </p>
                                
                                <!-- Stats Row -->
                                <div style="display: flex; justify-content: space-between; padding: 16px 0; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; margin: 16px 0;">
                                    <div style="text-align: center;">
                                        <p style="margin: 0; font-size: 24px; font-weight: 600; color: #3b82f6;">${event.attendee_count || 0}</p>
                                        <p style="margin: 4px 0 0; font-size: 12px; color: #64748b;">Attendees</p>
                                    </div>
                                    <div style="text-align: center;">
                                        <p style="margin: 0; font-size: 24px; font-weight: 600; color: #f59e0b;">
                                            ${event.avg_rating ? event.avg_rating + '<i class="fas fa-star" style="font-size: 14px; margin-left: 4px;"></i>' : '-'}
                                        </p>
                                        <p style="margin: 4px 0 0; font-size: 12px; color: #64748b;">${event.rating_count} ratings</p>
                                    </div>
                                </div>
                                
                                <!-- Finance Status -->
                                ${event.status === 'COMPLETED' ? `
                                    <div style="margin-bottom: 16px;">
                                        <span style="font-size: 12px; color: #64748b;">Finance Report:</span>
                                        ${financeStatus}
                                    </div>
                                ` : ''}
                                
                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 8px;">
                                    <button onclick="viewEventDetails('${event.event_id}')" 
                                        style="flex: 1; padding: 12px; border: none; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; cursor: pointer; font-weight: 500; transition: all 0.3s;"
                                        onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                    ${event.status === 'COMPLETED' && (!event.finance_report_status || event.finance_report_status === 'pending' || event.finance_report_status === 'delayed' || event.finance_report_status === 'rejected') ? `
                                        <button onclick="openFinanceReportModal('${event.event_id}')" 
                                            style="flex: 1; padding: 12px; border: 2px solid #10b981; border-radius: 8px; background: white; color: #10b981; cursor: pointer; font-weight: 500; transition: all 0.3s;"
                                            onmouseover="this.style.background='#10b981';this.style.color='white'" onmouseout="this.style.background='white';this.style.color='#10b981'">
                                            <i class="fas fa-file-invoice-dollar"></i> Finance Report
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                container.innerHTML = html;
                
                // Check for events requiring awards form
                checkForPendingAwardsForm(data.events);
            } else {
                container.innerHTML = `
                    <div style="text-align: center; padding: 60px 20px;">
                        <i class="fas fa-calendar-xmark" style="font-size: 64px; color: #cbd5e1; margin-bottom: 20px;"></i>
                        <h3 style="margin: 0 0 10px; color: #64748b;">No Approved Events Found</h3>
                        <p style="color: #94a3b8;">Your approved events will appear here once they are processed.</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading approved events:', error);
            container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;">Error loading events. Please try again.</div>';
        });
    }
    
    // Get status color
    function getStatusColor(status) {
        const statusUpper = (status || '').toUpperCase();
        const colors = {
            'APPROVED': 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
            'ONGOING': 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
            'COMPLETED': 'linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%)',
            'PENDING': 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
            'CANCELLED': 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)'
        };
        return colors[statusUpper] || 'linear-gradient(135deg, #64748b 0%, #475569 100%)';
    }
    
    // Get finance status badge
    function getFinanceStatusBadge(status, isDelayed) {
        const badges = {
            'pending': `<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; background: ${isDelayed ? '#fef2f2' : '#fffbeb'}; color: ${isDelayed ? '#dc2626' : '#d97706'}; font-size: 12px; font-weight: 500;">
                <i class="fas fa-${isDelayed ? 'exclamation-triangle' : 'clock'}"></i> ${isDelayed ? 'Delayed' : 'Pending'}
            </span>`,
            'delayed': '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; background: #fef2f2; color: #dc2626; font-size: 12px; font-weight: 500;"><i class="fas fa-exclamation-triangle"></i> Delayed</span>',
            'submitted': '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; background: #eff6ff; color: #3b82f6; font-size: 12px; font-weight: 500;"><i class="fas fa-paper-plane"></i> Submitted</span>',
            'approved': '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; background: #ecfdf5; color: #10b981; font-size: 12px; font-weight: 500;"><i class="fas fa-check-circle"></i> Approved</span>',
            'rejected': '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; background: #fef2f2; color: #dc2626; font-size: 12px; font-weight: 500;"><i class="fas fa-times-circle"></i> Rejected</span>'
        };
        return badges[status] || badges['pending'];
    }
    
    // View Event Details
    function viewEventDetails(eventId) {
        // Show event details modal
        openEventDetailsModal(eventId);
    }
    
    // Open Event Details Modal
    function openEventDetailsModal(eventId) {
        // Create modal if doesn't exist
        let modal = document.getElementById('eventDetailsModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'eventDetailsModal';
            modal.className = 'modal fade';
            modal.setAttribute('tabindex', '-1');
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered" style="max-height: 90vh;">
                    <div class="modal-content" style="border-radius: 16px; overflow: hidden; max-height: 85vh; display: flex; flex-direction: column;">
                        <div id="eventDetailsModalContent">
                            <div class="text-center p-5">
                                <i class="fas fa-spinner fa-spin fa-2x"></i>
                                <p class="mt-3">Loading event details...</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }
        
        // Show modal
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        // Load event details
        loadEventDetailsContent(eventId);
    }
    
    // Load Event Details Content
    function loadEventDetailsContent(eventId) {
        const container = document.getElementById('eventDetailsModalContent');
        
        fetch(`/student-org/approved-events/${eventId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const event = data.event;
                const stats = data.stats;
                const qrUrl = data.qr_url;
                
                console.log('Event details loaded:', event);
                console.log('Event status:', event.status);
                console.log('Event ev_status:', event.ev_status);
                console.log('Post event form status:', event.post_event_form_status);
                
                const startDate = new Date(event.start_date).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
                const endDate = new Date(event.end_date).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
                
                container.innerHTML = `
                    <!-- Modal Header -->
                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; flex-shrink: 0;">
                        <div>
                            <h4 class="modal-title" style="margin: 0;">${event.name}</h4>
                            <small style="opacity: 0.9;">${event.status}</small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <!-- Modal Body - Scrollable -->
                    <div class="modal-body" style="padding: 0; overflow-y: auto; max-height: calc(85vh - 140px); flex: 1 1 auto;">
                        <!-- Event Info -->
                        <div style="padding: 24px; background: #f8fafc;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-calendar text-primary"></i>
                                    </div>
                                    <div>
                                        <small style="color: #64748b;">Date</small>
                                        <p style="margin: 0; font-weight: 500;">${startDate} - ${endDate}</p>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; background: #fef3c7; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-map-marker-alt text-warning"></i>
                                    </div>
                                    <div>
                                        <small style="color: #64748b;">Location</small>
                                        <p style="margin: 0; font-weight: 500;">${event.location || 'Not specified'}</p>
                                    </div>
                                </div>
                            </div>
                            ${event.description ? `<p style="margin: 20px 0 0; color: #475569;">${event.description}</p>` : ''}
                        </div>
                        
                        <!-- QR Code Section -->
                        <div style="padding: 24px; text-align: center; border-bottom: 1px solid #e5e7eb;">
                            <h5 style="margin: 0 0 16px; color: #1e293b;"><i class="fas fa-qrcode"></i> Attendance QR Code</h5>
                            <div id="qr-code-container" style="display: inline-block; padding: 16px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                <div id="qr-code-${eventId}"></div>
                            </div>
                            <p style="margin: 16px 0 8px; color: #64748b; font-size: 14px;">Scan to register attendance</p>
                            <button onclick="downloadQrCode(${eventId})" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download"></i> Download QR
                            </button>
                            <button onclick="copyAttendanceLink('${qrUrl}')" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-link"></i> Copy Link
                            </button>
                        </div>
                        
                        <!-- Stats Section -->
                        <div style="padding: 24px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; border-bottom: 1px solid #e5e7eb;">
                            <div style="text-align: center; padding: 16px; background: #eff6ff; border-radius: 12px;">
                                <p style="margin: 0; font-size: 28px; font-weight: 700; color: #3b82f6;">${stats.total_attendees}</p>
                                <small style="color: #64748b;">Total Attendees</small>
                            </div>
                            <div style="text-align: center; padding: 16px; background: #ecfdf5; border-radius: 12px;">
                                <p style="margin: 0; font-size: 28px; font-weight: 700; color: #10b981;">${stats.member_count}</p>
                                <small style="color: #64748b;">Members</small>
                            </div>
                            <div style="text-align: center; padding: 16px; background: #fef3c7; border-radius: 12px;">
                                <p style="margin: 0; font-size: 28px; font-weight: 700; color: #f59e0b;">${stats.guest_count}</p>
                                <small style="color: #64748b;">Guests</small>
                            </div>
                            <div style="text-align: center; padding: 16px; background: #fce7f3; border-radius: 12px;">
                                <p style="margin: 0; font-size: 28px; font-weight: 700; color: #ec4899;">
                                    ${stats.avg_rating ? stats.avg_rating + '<i class="fas fa-star" style="font-size: 16px;"></i>' : '-'}
                                </p>
                                <small style="color: #64748b;">${stats.total_ratings} Ratings</small>
                            </div>
                        </div>
                        
                        <!-- Rating Distribution -->
                        ${stats.total_ratings > 0 ? `
                        <div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
                            <h6 style="margin: 0 0 16px; color: #1e293b;"><i class="fas fa-chart-bar"></i> Rating Distribution</h6>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                ${[5,4,3,2,1].map(star => {
                                    const count = stats.rating_distribution[star] || 0;
                                    const percentage = stats.total_ratings > 0 ? (count / stats.total_ratings * 100) : 0;
                                    return `
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <span style="width: 40px; font-size: 14px; color: #64748b;">${star} <i class="fas fa-star text-warning"></i></span>
                                            <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                                <div style="width: ${percentage}%; height: 100%; background: #f59e0b; border-radius: 4px;"></div>
                                            </div>
                                            <span style="width: 50px; font-size: 12px; color: #64748b; text-align: right;">${count}</span>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                        ` : ''}
                        
                        <!-- Attendees List Preview -->
                        <div style="padding: 24px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                <h6 style="margin: 0; color: #1e293b;"><i class="fas fa-users"></i> Recent Attendees</h6>
                                <button onclick="showAllAttendees(${eventId})" class="btn btn-sm btn-outline-primary">
                                    View All
                                </button>
                            </div>
                            <div id="attendees-preview-${eventId}">
                                ${data.attendees && data.attendees.length > 0 ? 
                                    data.attendees.slice(0, 5).map(a => `
                                        <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border-bottom: 1px solid #f1f5f9;">
                                            <div style="width: 40px; height: 40px; background: ${a.attendee_type === 'member' ? '#eff6ff' : '#fef3c7'}; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user" style="color: ${a.attendee_type === 'member' ? '#3b82f6' : '#f59e0b'}"></i>
                                            </div>
                                            <div style="flex: 1;">
                                                <p style="margin: 0; font-weight: 500;">${a.full_name}</p>
                                                <small style="color: #64748b;">${a.attendee_type === 'member' ? 'Member' : 'Guest'} • ${a.checked_in_at ? new Date(a.checked_in_at).toLocaleString() : 'N/A'}</small>
                                            </div>
                                        </div>
                                    `).join('') : 
                                    '<p style="text-align: center; color: #64748b; padding: 20px;">No attendees yet</p>'
                                }
                            </div>
                        </div>
                        
                        <!-- Awards Section (for completed events) -->
                        <div id="awards-section-${eventId}" style="padding: 24px; border-top: 1px solid #e5e7eb; background: #fefce8;">
                            <div style="text-align: center; padding: 20px;">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p style="color: #64748b; margin-top: 8px;">Loading awards...</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer" style="border-top: 1px solid #e5e7eb; flex-shrink: 0; background: white;">
                        ${event.status === 'APPROVED' || event.status === 'ONGOING' ? `
                            <button onclick="markEventCompleted(${eventId})" class="btn btn-success">
                                <i class="fas fa-check-circle"></i> Mark as Completed
                            </button>
                        ` : ''}
                        ${(event.ev_status === 'COMPLETED' || event.status === 'COMPLETED') && event.post_event_form_status === 'pending' ? `
                            <button onclick="openAwardsFormFromDetails(${eventId})" class="btn btn-warning">
                                <i class="fas fa-trophy"></i> Submit Post-Event Awards
                            </button>
                        ` : ''}
                        ${(event.ev_status === 'COMPLETED' || event.status === 'COMPLETED') && event.post_event_form_status === 'completed' ? `
                            <span class="badge bg-success" style="padding: 8px 12px; font-size: 14px;">
                                <i class="fas fa-check-circle"></i> Awards Form Completed
                            </span>
                        ` : ''}
                        ${(event.ev_status === 'COMPLETED' || event.status === 'COMPLETED') && event.post_event_form_status === 'skipped' ? `
                            <span class="badge bg-secondary" style="padding: 8px 12px; font-size: 14px;">
                                <i class="fas fa-info-circle"></i> No Awards Received
                            </span>
                        ` : ''}
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                `;
                
                // Generate QR code using a JS library
                generateQrCode(eventId, qrUrl);
                
                // Load awards if event is completed
                if (event.ev_status === 'COMPLETED' || event.status === 'COMPLETED') {
                    loadEventAwards(eventId);
                } else {
                    // Hide awards section for non-completed events
                    const awardsSection = document.getElementById(`awards-section-${eventId}`);
                    if (awardsSection) {
                        awardsSection.style.display = 'none';
                    }
                }
            } else {
                container.innerHTML = '<div class="alert alert-danger m-4">Failed to load event details</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div class="alert alert-danger m-4">Error loading event details. Please try again.</div>';
        });
    }
    
    // Generate QR Code using JS
    function generateQrCode(eventId, url) {
        const container = document.getElementById(`qr-code-${eventId}`);
        if (container && typeof QRCode !== 'undefined') {
            container.innerHTML = '';
            new QRCode(container, {
                text: url,
                width: 180,
                height: 180,
                colorDark: '#1e293b',
                colorLight: '#ffffff',
            });
        } else if (container) {
            // Fallback: show link
            container.innerHTML = `
                <div style="padding: 20px; text-align: center;">
                    <p style="color: #64748b; margin-bottom: 10px;">QR Code library not loaded</p>
                    <a href="${url}" target="_blank" class="btn btn-primary btn-sm">
                        <i class="fas fa-external-link-alt"></i> Open Attendance Form
                    </a>
                </div>
            `;
        }
    }
    
    // Load Event Awards
    async function loadEventAwards(eventId) {
        const container = document.getElementById(`awards-section-${eventId}`);
        if (!container) return;
        
        try {
            const response = await fetch(`/student-org/events/${eventId}/awards`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success && data.awards && data.awards.length > 0) {
                const awards = data.awards;
                const hasRealAwards = awards.some(a => a.status !== 'no_awards');
                
                if (!hasRealAwards) {
                    // No awards received
                    container.innerHTML = `
                        <div style="text-align: center; padding: 20px;">
                            <i class="fas fa-trophy" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px;"></i>
                            <h6 style="margin: 0 0 8px; color: #64748b;"><i class="fas fa-info-circle"></i> Post-Event Awards</h6>
                            <p style="color: #94a3b8; margin: 0;">No awards were received for this event.</p>
                        </div>
                    `;
                } else {
                    // Display awards
                    const awardsHtml = awards.filter(a => a.status === 'submitted').map(award => `
                        <div style="padding: 16px; background: white; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: start; gap: 16px;">
                                <div style="flex: 1;">
                                    <h6 style="margin: 0 0 8px; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-trophy text-warning"></i>
                                        ${award.award_title}
                                    </h6>
                                    ${award.award_category ? `
                                        <p style="margin: 4px 0; color: #64748b; font-size: 14px;">
                                            <i class="fas fa-tag"></i> <strong>Category:</strong> ${award.award_category}
                                        </p>
                                    ` : ''}
                                    ${award.awarding_body ? `
                                        <p style="margin: 4px 0; color: #64748b; font-size: 14px;">
                                            <i class="fas fa-building"></i> <strong>Awarded by:</strong> ${award.awarding_body}
                                        </p>
                                    ` : ''}
                                    ${award.award_date ? `
                                        <p style="margin: 4px 0; color: #64748b; font-size: 14px;">
                                            <i class="fas fa-calendar"></i> <strong>Date:</strong> ${new Date(award.award_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}
                                        </p>
                                    ` : ''}
                                    ${award.description ? `
                                        <p style="margin: 8px 0 0; color: #475569; font-size: 14px; font-style: italic;">
                                            ${award.description}
                                        </p>
                                    ` : ''}
                                </div>
                                ${award.certificate_path ? `
                                    <div>
                                        <a href="/storage/${award.certificate_path}" target="_blank" 
                                           class="btn btn-sm btn-outline-primary" title="View Certificate">
                                            <i class="fas fa-file-pdf"></i> View Certificate
                                        </a>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    `).join('');
                    
                    container.innerHTML = `
                        <h6 style="margin: 0 0 16px; color: #1e293b;">
                            <i class="fas fa-trophy text-warning"></i> Post-Event Awards & Recognitions
                            <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; margin-left: 8px;">
                                ${awards.filter(a => a.status === 'submitted').length} Award${awards.filter(a => a.status === 'submitted').length !== 1 ? 's' : ''}
                            </span>
                        </h6>
                        ${awardsHtml}
                    `;
                }
            } else {
                // Hide section if no data
                container.style.display = 'none';
            }
        } catch (error) {
            console.error('Error loading awards:', error);
            container.style.display = 'none';
        }
    }
    
    // Download QR Code
    function downloadQrCode(eventId) {
        const canvas = document.querySelector(`#qr-code-${eventId} canvas`);
        if (canvas) {
            const link = document.createElement('a');
            link.download = `event-${eventId}-qr-code.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        } else {
            showNotification('warning', 'QR code not available for download');
        }
    }
    
    // Copy Attendance Link
    function copyAttendanceLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            showNotification('success', 'Attendance link copied to clipboard!');
        }).catch(() => {
            // Fallback
            const input = document.createElement('input');
            input.value = url;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showNotification('success', 'Attendance link copied to clipboard!');
        });
    }
    
    // Mark Event as Completed
    function markEventCompleted(eventId) {
        if (!confirm('Are you sure you want to mark this event as completed? This will trigger the finance report deadline.')) {
            return;
        }
        
        fetch(`/student-org/approved-events/${eventId}/complete`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message);
                try {
                    const eventModal = document.getElementById('eventDetailsModal');
                    if (eventModal) {
                        const bsModal = bootstrap.Modal.getInstance(eventModal) || bootstrap.Modal.getOrCreateInstance(eventModal);
                        if (bsModal) bsModal.hide();
                    }
                } catch (e) {
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                }
                loadApprovedEvents();
                
                // Show awards form modal after a brief delay
                setTimeout(() => {
                    showAwardsFormModal(eventId);
                }, 500);
            } else {
                showNotification('error', data.message || 'Failed to complete event');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred');
        });
    }
    
    // Open Awards Form from Event Details
    function openAwardsFormFromDetails(eventId) {
        // Close the event details modal first
        const eventModal = document.getElementById('eventDetailsModal');
        if (eventModal) {
            const bsModal = bootstrap.Modal.getInstance(eventModal);
            if (bsModal) {
                bsModal.hide();
            }
        }
        
        // Wait for modal to close, then show awards form
        setTimeout(() => {
            showAwardsFormModal(eventId);
        }, 300);
    }
    
    // Show Post-Event Awards Form Modal
    function showAwardsFormModal(eventId) {
        // Remove existing modal if present
        let existingModal = document.getElementById('awardsFormModal');
        if (existingModal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(existingModal);
                if (bsModal) bsModal.dispose();
            } catch (e) {
                // Fallback: just remove
            }
            existingModal.remove();
        }
        
        // Remove any leftover backdrops
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        const modal = document.createElement('div');
        modal.id = 'awardsFormModal';
        modal.className = 'modal fade';
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('data-bs-backdrop', 'static');
        modal.setAttribute('data-bs-keyboard', 'false');
        modal.style.zIndex = '9999';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-trophy"></i> Post-Event Awards Form</h5>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i> Did your organization receive any awards or recognitions during this event? 
                            Please provide the details below, or skip if no awards were received.
                        </div>
                        
                        <form id="awardsForm">
                            <div id="awardsContainer">
                                <div class="award-item mb-4 p-3 border rounded" style="background: #f8f9fa;">
                                    <h6 class="mb-3">Award #1</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Award Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control award-title" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Award Category</label>
                                            <input type="text" class="form-control award-category" placeholder="e.g., Best Event, First Place">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Awarding Body</label>
                                            <input type="text" class="form-control award-body" placeholder="e.g., University, External Organization">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Award Date</label>
                                            <input type="date" class="form-control award-date">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control award-description" rows="2" placeholder="Brief description of the award"></textarea>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Certificate/Proof (PDF, JPG, PNG - Max 5MB)</label>
                                            <input type="file" class="form-control award-certificate" accept=".pdf,.jpg,.jpeg,.png">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addAwardItem()">
                                <i class="fas fa-plus"></i> Add Another Award
                            </button>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="skipAwardsForm(${eventId})">
                            <i class="fas fa-times"></i> Skip - No Awards Received
                        </button>
                        <button type="button" class="btn btn-primary" onclick="submitAwardsForm(${eventId})">
                            <i class="fas fa-paper-plane"></i> Submit Awards
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
    }
    
    // Add Award Item
    function addAwardItem() {
        const container = document.getElementById('awardsContainer');
        const currentCount = container.querySelectorAll('.award-item').length;
        const newItem = document.createElement('div');
        newItem.className = 'award-item mb-4 p-3 border rounded position-relative';
        newItem.style.background = '#f8f9fa';
        newItem.innerHTML = `
            <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 10px; right: 10px;" 
                    onclick="this.closest('.award-item').remove()">
                <i class="fas fa-trash"></i>
            </button>
            <h6 class="mb-3">Award #${currentCount + 1}</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Award Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control award-title" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Award Category</label>
                    <input type="text" class="form-control award-category" placeholder="e.g., Best Event, First Place">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Awarding Body</label>
                    <input type="text" class="form-control award-body" placeholder="e.g., University, External Organization">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Award Date</label>
                    <input type="date" class="form-control award-date">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control award-description" rows="2" placeholder="Brief description of the award"></textarea>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Certificate/Proof (PDF, JPG, PNG - Max 5MB)</label>
                    <input type="file" class="form-control award-certificate" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
        `;
        container.appendChild(newItem);
    }
    
    // Submit Awards Form
    async function submitAwardsForm(eventId) {
        const awardItems = document.querySelectorAll('.award-item');
        const formData = new FormData();
        let hasEmptyTitle = false;
        
        awardItems.forEach((item, index) => {
            const title = item.querySelector('.award-title').value.trim();
            if (!title) {
                hasEmptyTitle = true;
                return;
            }
            
            formData.append(`awards[${index}][award_title]`, title);
            formData.append(`awards[${index}][award_category]`, item.querySelector('.award-category').value);
            formData.append(`awards[${index}][awarding_body]`, item.querySelector('.award-body').value);
            formData.append(`awards[${index}][award_date]`, item.querySelector('.award-date').value);
            formData.append(`awards[${index}][description]`, item.querySelector('.award-description').value);
            
            const certificate = item.querySelector('.award-certificate').files[0];
            if (certificate) {
                formData.append(`awards[${index}][certificate]`, certificate);
            }
        });
        
        if (hasEmptyTitle) {
            showNotification('error', 'Please fill in all award titles');
            return;
        }
        
        if (awardItems.length === 0) {
            showNotification('error', 'Please add at least one award or skip the form');
            return;
        }
        
        try {
            const response = await fetch(`/student-org/events/${eventId}/awards/submit`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('success', 'Awards submitted successfully!');
                const modal = document.getElementById('awardsFormModal');
                if (modal) {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                    modal.remove();
                }
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                loadApprovedEvents();
            } else {
                showNotification('error', data.message || 'Failed to submit awards');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'An error occurred while submitting awards');
        }
    }
    
    // Skip Awards Form
    async function skipAwardsForm(eventId) {
        if (!confirm('Are you sure you want to skip? This will mark that no awards were received for this event.')) {
            return;
        }
        
        try {
            const response = await fetch(`/student-org/events/${eventId}/awards/skip`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('success', 'Awards form skipped');
                const modal = document.getElementById('awardsFormModal');
                if (modal) {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                    modal.remove();
                }
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                loadApprovedEvents();
            } else {
                showNotification('error', data.message || 'Failed to skip awards form');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'An error occurred');
        }
    }

    
    // Show All Attendees Modal
    function showAllAttendees(eventId) {
        alert('Full attendees list - Coming soon!');
    }
    
    // Open Finance Report Modal
    function openFinanceReportModal(eventId) {
        // Remove existing modal if present
        let existingModal = document.getElementById('financeReportModal');
        if (existingModal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(existingModal) || bootstrap.Modal.getOrCreateInstance(existingModal);
                if (bsModal) {
                    bsModal.dispose();
                }
            } catch (e) {
                // Fallback: just remove
            }
            existingModal.remove();
        }
        
        // Remove any leftover backdrops
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        const modal = document.createElement('div');
        modal.id = 'financeReportModal';
        modal.className = 'modal fade';
        modal.setAttribute('tabindex', '-1');
        modal.style.zIndex = '9999';
        modal.innerHTML = `
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="z-index: 10000; pointer-events: auto; max-width: 1800px !important; width: 95vw !important;">
                <div class="modal-content" style="border-radius: 16px; overflow: hidden; pointer-events: auto; max-width: 1061px; width: 149%; background: white; padding: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; z-index: 10000;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
                        <h5 class="modal-title"><i class="fas fa-file-invoice-dollar"></i> Event Finance Report</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 24px; pointer-events: auto; max-height: 80vh; overflow-y: auto;">
                        <form id="financeReportForm" style="pointer-events: auto;" enctype="multipart/form-data">
                            <input type="hidden" name="event_id" value="${eventId}">
                            
                            <!-- TABLE 1: EXPENSES -->
                            <div class="mb-4 p-4" style="background: #f8f9fa; border-radius: 12px;">
                                <h6 class="mb-3" style="color: #dc3545; font-weight: 600;">
                                    <i class="fas fa-receipt"></i> A. EXPENSES MADE IN THE ACTIVITY
                                </h6>
                                <div id="expenseItems">
                                    <div class="expense-item mb-3">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <label class="form-label small">Particulars</label>
                                                <input type="text" name="expense_particulars[]" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">OR Number</label>
                                                <input type="text" name="expense_or_number[]" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Date of OR</label>
                                                <input type="date" name="expense_date[]" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Amount (₱)</label>
                                                <input type="number" name="expense_amount[]" class="form-control form-control-sm" step="0.01" min="0" required>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger remove-expense" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success mt-2" onclick="addExpenseItem()">
                                    <i class="fas fa-plus"></i> Add Expense
                                </button>
                                <div class="mt-3">
                                    <strong>Total Expenses: ₱<span id="totalExpenses">0.00</span></strong>
                                </div>
                            </div>

                            <!-- TABLE 2: INCOME/SALES -->
                            <div class="mb-4 p-4" style="background: #f0fdf4; border-radius: 12px;">
                                <h6 class="mb-3" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-coins"></i> B. INCOME/SALES
                                </h6>
                                <div id="incomeItems">
                                    <div class="income-item mb-3">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <label class="form-label small">Particulars</label>
                                                <input type="text" name="income_particulars[]" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Quantity</label>
                                                <input type="number" name="income_quantity[]" class="form-control form-control-sm" min="0" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Net Profit (₱)</label>
                                                <input type="number" name="income_net_profit[]" class="form-control form-control-sm" step="0.01" min="0" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Total Amount Earned (₱)</label>
                                                <input type="number" name="income_total[]" class="form-control form-control-sm" step="0.01" min="0" required>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger remove-income" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success mt-2" onclick="addIncomeItem()">
                                    <i class="fas fa-plus"></i> Add Income Item
                                </button>
                                <div class="mt-3">
                                    <strong>Grand Total Amount Earned: ₱<span id="totalIncome">0.00</span></strong>
                                </div>
                            </div>

                            <!-- TABLE 3: SPONSORS (Optional) -->
                            <div class="mb-4 p-4" style="background: #eff6ff; border-radius: 12px;">
                                <h6 class="mb-3" style="color: #3b82f6; font-weight: 600;">
                                    <i class="fas fa-handshake"></i> C. SPONSORSHIPS AND OTHERS (Optional)
                                </h6>
                                <div id="sponsorItems">
                                    <div class="sponsor-item mb-3">
                                        <div class="row g-2">
                                            <div class="col-md-8">
                                                <label class="form-label small">List of Sponsors</label>
                                                <input type="text" name="sponsor_name[]" class="form-control form-control-sm" placeholder="Sponsor name/organization">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Amount (₱)</label>
                                                <input type="number" name="sponsor_amount[]" class="form-control form-control-sm" step="0.01" min="0">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger remove-sponsor" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addSponsorItem()">
                                    <i class="fas fa-plus"></i> Add Sponsor
                                </button>
                                <div class="mt-3">
                                    <strong>Total Sponsorships: ₱<span id="totalSponsors">0.00</span></strong>
                                </div>
                            </div>

                            <!-- Supporting Documents (Required) -->
                            <div class="mb-4 p-4" style="background: #fef3c7; border-radius: 12px;">
                                <h6 class="mb-3" style="color: #f59e0b; font-weight: 600;">
                                    <i class="fas fa-paperclip"></i> D. SUPPORTING DOCUMENTS (Required)
                                </h6>
                                <p class="small text-muted mb-3">Please upload receipts and other supporting documents for verification</p>
                                <input type="file" name="receipt_documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" multiple required>
                                <small class="text-muted">Accepted formats: PDF, JPG, PNG (max 5MB each, multiple files allowed)</small>
                            </div>

                            <!-- Balance Summary -->
                            <div class="p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 12px;">
                                <h6 class="mb-3"><i class="fas fa-calculator"></i> BALANCE SUMMARY</h6>
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div style="font-size: 24px; font-weight: bold;">₱<span id="summaryIncome">0.00</span></div>
                                        <div style="font-size: 14px; opacity: 0.9;">Total Income</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div style="font-size: 24px; font-weight: bold;">₱<span id="summaryExpenses">0.00</span></div>
                                        <div style="font-size: 14px; opacity: 0.9;">Total Expenses</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div style="font-size: 28px; font-weight: bold;">₱<span id="netBalance">0.00</span></div>
                                        <div style="font-size: 14px; opacity: 0.9;">Net Balance</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex gap-2 justify-content-end">
                                <button type="button" class="btn btn-secondary" onclick="closeFinanceModal()">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                                <button type="submit" class="btn btn-success" id="financeSubmitBtn">
                                    <i class="fas fa-paper-plane"></i> Submit Finance Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // Initialize calculation listeners
        initializeFinanceCalculations();
        
        // Add form submit handler
        document.getElementById('financeReportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitFinanceReport(eventId);
        });
        
        // Create and show modal
        const bsModal = new bootstrap.Modal(modal, {
            backdrop: true,
            keyboard: true
        });
        
        // Cleanup on modal hidden
        modal.addEventListener('hidden.bs.modal', function() {
            bsModal.dispose();
            modal.remove();
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }, { once: true });
        
        bsModal.show();
    }
    
    // Initialize Finance Calculations
    function initializeFinanceCalculations() {
        // Add event listeners for all amount inputs
        document.addEventListener('input', function(e) {
            if (e.target.name && (
                e.target.name.includes('expense_amount') ||
                e.target.name.includes('income_total') ||
                e.target.name.includes('sponsor_amount')
            )) {
                calculateTotals();
            }
        });
        
        // Add event listeners for remove buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-expense')) {
                e.target.closest('.expense-item').remove();
                updateRemoveButtons();
                calculateTotals();
            }
            if (e.target.closest('.remove-income')) {
                e.target.closest('.income-item').remove();
                updateRemoveButtons();
                calculateTotals();
            }
            if (e.target.closest('.remove-sponsor')) {
                e.target.closest('.sponsor-item').remove();
                updateRemoveButtons();
                calculateTotals();
            }
        });
        
        calculateTotals();
    }
    
    // Add Expense Item
    function addExpenseItem() {
        const container = document.getElementById('expenseItems');
        const newItem = document.createElement('div');
        newItem.className = 'expense-item mb-3';
        newItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small">Particulars</label>
                    <input type="text" name="expense_particulars[]" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">OR Number</label>
                    <input type="text" name="expense_or_number[]" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Date of OR</label>
                    <input type="date" name="expense_date[]" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Amount (₱)</label>
                    <input type="number" name="expense_amount[]" class="form-control form-control-sm" step="0.01" min="0" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-danger remove-expense">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(newItem);
        updateRemoveButtons();
    }
    
    // Add Income Item
    function addIncomeItem() {
        const container = document.getElementById('incomeItems');
        const newItem = document.createElement('div');
        newItem.className = 'income-item mb-3';
        newItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small">Particulars</label>
                    <input type="text" name="income_particulars[]" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Quantity</label>
                    <input type="number" name="income_quantity[]" class="form-control form-control-sm" min="0" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Net Profit (₱)</label>
                    <input type="number" name="income_net_profit[]" class="form-control form-control-sm" step="0.01" min="0" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Total Amount Earned (₱)</label>
                    <input type="number" name="income_total[]" class="form-control form-control-sm" step="0.01" min="0" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-danger remove-income">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(newItem);
        updateRemoveButtons();
    }
    
    // Add Sponsor Item
    function addSponsorItem() {
        const container = document.getElementById('sponsorItems');
        const newItem = document.createElement('div');
        newItem.className = 'sponsor-item mb-3';
        newItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-8">
                    <label class="form-label small">List of Sponsors</label>
                    <input type="text" name="sponsor_name[]" class="form-control form-control-sm" placeholder="Sponsor name/organization">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Amount (₱)</label>
                    <input type="number" name="sponsor_amount[]" class="form-control form-control-sm" step="0.01" min="0">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-danger remove-sponsor">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(newItem);
        updateRemoveButtons();
    }
    
    // Update Remove Button Visibility
    function updateRemoveButtons() {
        const expenseItems = document.querySelectorAll('.expense-item');
        expenseItems.forEach((item, index) => {
            const btn = item.querySelector('.remove-expense');
            if (btn) btn.style.display = expenseItems.length > 1 ? 'block' : 'none';
        });
        
        const incomeItems = document.querySelectorAll('.income-item');
        incomeItems.forEach((item, index) => {
            const btn = item.querySelector('.remove-income');
            if (btn) btn.style.display = incomeItems.length > 1 ? 'block' : 'none';
        });
        
        const sponsorItems = document.querySelectorAll('.sponsor-item');
        sponsorItems.forEach((item, index) => {
            const btn = item.querySelector('.remove-sponsor');
            if (btn) btn.style.display = sponsorItems.length > 1 ? 'block' : 'none';
        });
    }
    
    // Calculate Totals
    function calculateTotals() {
        // Calculate expenses
        let totalExpenses = 0;
        document.querySelectorAll('input[name="expense_amount[]"]').forEach(input => {
            totalExpenses += parseFloat(input.value) || 0;
        });
        
        // Calculate income
        let totalIncome = 0;
        document.querySelectorAll('input[name="income_total[]"]').forEach(input => {
            totalIncome += parseFloat(input.value) || 0;
        });
        
        // Calculate sponsors
        let totalSponsors = 0;
        document.querySelectorAll('input[name="sponsor_amount[]"]').forEach(input => {
            totalSponsors += parseFloat(input.value) || 0;
        });
        
        // Update displays
        document.getElementById('totalExpenses').textContent = totalExpenses.toFixed(2);
        document.getElementById('totalIncome').textContent = totalIncome.toFixed(2);
        document.getElementById('totalSponsors').textContent = totalSponsors.toFixed(2);
        
        // Update summary
        const grandIncome = totalIncome + totalSponsors;
        const netBalance = grandIncome - totalExpenses;
        
        document.getElementById('summaryIncome').textContent = grandIncome.toFixed(2);
        document.getElementById('summaryExpenses').textContent = totalExpenses.toFixed(2);
        document.getElementById('netBalance').textContent = netBalance.toFixed(2);
    }
    
    // Close Finance Modal
    function closeFinanceModal() {
        const modal = document.getElementById('financeReportModal');
        if (modal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(modal) || bootstrap.Modal.getOrCreateInstance(modal);
                if (bsModal) {
                    bsModal.hide();
                }
            } catch (e) {
                // Fallback: manually hide
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            }
        }
    }
    
    // Submit Finance Report
    function submitFinanceReport(eventId) {
        const form = document.getElementById('financeReportForm');
        const formData = new FormData(form);
        
        const submitBtn = document.getElementById('financeSubmitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        
        fetch(`/student-org/approved-events/${eventId}/finance-report`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message);
                closeFinanceModal();
                // Reload both sections
                if (typeof loadApprovedEvents === 'function') loadApprovedEvents();
                if (typeof loadFinanceEvents === 'function') {
                    financeEventsLoaded = false;
                    loadFinanceEvents();
                }
            } else {
                showNotification('error', data.message || 'Failed to submit report');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Report';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Report';
        });
    }
    
    // View Finance Report
    function viewFinanceReport(eventId) {
        fetch(`/student-org/approved-events/${eventId}/finance-report`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.report) {
                const report = data.report;
                
                // Calculate totals
                let totalExpenses = 0;
                let totalIncome = 0;
                let totalSponsors = 0;
                
                if (report.expense_items) {
                    report.expense_items.forEach(item => totalExpenses += parseFloat(item.amount || 0));
                }
                if (report.income_items) {
                    report.income_items.forEach(item => totalIncome += parseFloat(item.total_amount || 0));
                }
                if (report.sponsor_items) {
                    report.sponsor_items.forEach(item => totalSponsors += parseFloat(item.amount || 0));
                }
                
                const grandIncome = totalIncome + totalSponsors;
                const netAmount = grandIncome - totalExpenses;
                const statusConfig = getFinanceStatusConfig(report.status);
                
                let modal = document.getElementById('viewFinanceReportModal');
                if (!modal) {
                    modal = document.createElement('div');
                    modal.id = 'viewFinanceReportModal';
                    modal.className = 'modal fade';
                    document.body.appendChild(modal);
                }
                
                // Build expense items HTML
                let expenseItemsHtml = '';
                if (report.expense_items && report.expense_items.length > 0) {
                    expenseItemsHtml = `
                        <div class="mb-4 p-3" style="background: #fef2f2; border-radius: 12px;">
                            <h6 class="mb-3" style="color: #dc3545; font-weight: 600;">
                                <i class="fas fa-receipt"></i> A. EXPENSES MADE IN THE ACTIVITY
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead style="background: #dc3545; color: white;">
                                        <tr>
                                            <th>No.</th>
                                            <th>Particulars</th>
                                            <th>OR Number</th>
                                            <th>Date of OR</th>
                                            <th>Amount (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${report.expense_items.map((item, index) => `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${item.particulars}</td>
                                                <td>${item.or_number}</td>
                                                <td>${new Date(item.date).toLocaleDateString()}</td>
                                                <td class="text-end">₱${parseFloat(item.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                            </tr>
                                        `).join('')}
                                        <tr style="background: #f8d7da; font-weight: bold;">
                                            <td colspan="4" class="text-end">TOTAL AMOUNT:</td>
                                            <td class="text-end">₱${totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }
                
                // Build income items HTML
                let incomeItemsHtml = '';
                if (report.income_items && report.income_items.length > 0) {
                    incomeItemsHtml = `
                        <div class="mb-4 p-3" style="background: #f0fdf4; border-radius: 12px;">
                            <h6 class="mb-3" style="color: #059669; font-weight: 600;">
                                <i class="fas fa-coins"></i> B. INCOME/SALES
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead style="background: #059669; color: white;">
                                        <tr>
                                            <th rowspan="2">No.</th>
                                            <th rowspan="2">Particulars</th>
                                            <th rowspan="2">Quantity</th>
                                            <th rowspan="2">Net Profit (₱)</th>
                                            <th rowspan="2">Total Amount Earned (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${report.income_items.map((item, index) => `
                                            <tr>
                                                <td>${String.fromCharCode(97 + index)}.</td>
                                                <td>${item.particulars}</td>
                                                <td class="text-center">${item.quantity}</td>
                                                <td class="text-end">₱${parseFloat(item.net_profit).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                                <td class="text-end">₱${parseFloat(item.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                            </tr>
                                        `).join('')}
                                        <tr style="background: #d1fae5; font-weight: bold;">
                                            <td colspan="4" class="text-end">GRAND TOTAL AMOUNT EARNED:</td>
                                            <td class="text-end">₱${totalIncome.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }
                
                // Build sponsor items HTML
                let sponsorItemsHtml = '';
                if (report.sponsor_items && report.sponsor_items.length > 0) {
                    sponsorItemsHtml = `
                        <div class="mb-4 p-3" style="background: #eff6ff; border-radius: 12px;">
                            <h6 class="mb-3" style="color: #3b82f6; font-weight: 600;">
                                <i class="fas fa-handshake"></i> C. SPONSORSHIPS AND OTHERS
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead style="background: #3b82f6; color: white;">
                                        <tr>
                                            <th>No.</th>
                                            <th>LIST OF SPONSORS</th>
                                            <th>AMOUNT (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${report.sponsor_items.map((item, index) => `
                                            <tr>
                                                <td>${String.fromCharCode(97 + index)}.</td>
                                                <td>${item.sponsor_name}</td>
                                                <td class="text-end">₱${parseFloat(item.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                            </tr>
                                        `).join('')}
                                        <tr style="background: #dbeafe; font-weight: bold;">
                                            <td colspan="2" class="text-end">TOTAL AMOUNT:</td>
                                            <td class="text-end">₱${totalSponsors.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }
                
                // Build receipt documents HTML
                let receiptsHtml = '';
                if (report.receipt_documents && report.receipt_documents.length > 0) {
                    receiptsHtml = `
                        <div class="mb-4 p-3" style="background: #fef3c7; border-radius: 12px;">
                            <h6 class="mb-3" style="color: #f59e0b; font-weight: 600;">
                                <i class="fas fa-paperclip"></i> D. SUPPORTING DOCUMENTS
                            </h6>
                            <div class="row g-2">
                                ${report.receipt_documents.map((doc, index) => {
                                    const fileName = doc.split('/').pop();
                                    const fileExt = fileName.split('.').pop().toLowerCase();
                                    const icon = fileExt === 'pdf' ? 'fa-file-pdf' : (fileExt === 'png' || fileExt === 'jpg' || fileExt === 'jpeg' ? 'fa-file-image' : 'fa-file');
                                    return `
                                        <div class="col-md-4">
                                            <a href="/storage/${doc}" target="_blank" class="btn btn-outline-warning btn-sm w-100" style="text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                <i class="fas ${icon}"></i> ${fileName}
                                            </a>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                }
                
                modal.innerHTML = `
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1400px;">
                        <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); max-width: 1000px; width: 90%; position: relative; z-index: 10000;">
                            <div class="modal-header" style="background: ${statusConfig.gradient}; color: white; border: none;">
                                <h5 class="modal-title"><i class="fas fa-file-invoice-dollar"></i> Finance Report - ${data.event_name || 'Event'}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
                                <!-- Status Badge -->
                                <div style="text-align: center; margin-bottom: 20px;">
                                    <span style="background: ${statusConfig.gradient}; color: white; padding: 8px 20px; border-radius: 20px; font-weight: 600; font-size: 16px;">
                                        <i class="fas fa-check-circle"></i> ${statusConfig.label}
                                    </span>
                                </div>
                                
                                ${expenseItemsHtml}
                                ${incomeItemsHtml}
                                ${sponsorItemsHtml}
                                ${receiptsHtml}
                                
                                <!-- Balance Summary -->
                                <div class="p-4 mb-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 12px;">
                                    <h6 class="mb-3"><i class="fas fa-calculator"></i> BALANCE SUMMARY</h6>
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div style="font-size: 28px; font-weight: bold;">₱${grandIncome.toLocaleString('en-US', {minimumFractionDigits: 2})}</div>
                                            <div style="font-size: 14px; opacity: 0.9;">Total Income + Sponsors</div>
                                        </div>
                                        <div class="col-md-4">
                                            <div style="font-size: 28px; font-weight: bold;">₱${totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2})}</div>
                                            <div style="font-size: 14px; opacity: 0.9;">Total Expenses</div>
                                        </div>
                                        <div class="col-md-4">
                                            <div style="font-size: 32px; font-weight: bold;">₱${netAmount.toLocaleString('en-US', {minimumFractionDigits: 2})}</div>
                                            <div style="font-size: 14px; opacity: 0.9;">Net Balance</div>
                                        </div>
                                    </div>
                                </div>
                                
                                ${report.admin_remarks ? `
                                    <div style="margin-bottom: 20px; background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;">
                                        <h6 style="font-weight: 600; margin-bottom: 10px; color: #856404;">
                                            <i class="fas fa-comment-alt"></i> Admin Remarks
                                        </h6>
                                        <p style="margin: 0; color: #856404;">${report.admin_remarks}</p>
                                    </div>
                                ` : ''}
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #666; padding-top: 15px; border-top: 1px solid #eee;">
                                    <span><i class="fas fa-calendar-plus"></i> Submitted: ${report.submitted_at ? new Date(report.submitted_at).toLocaleString() : 'Not submitted'}</span>
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top: 1px solid #eee;">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // Remove any existing modal instance first
                try {
                    const existingModal = bootstrap.Modal.getInstance(modal) || bootstrap.Modal.getOrCreateInstance(modal);
                    if (existingModal) {
                        existingModal.dispose();
                    }
                } catch (e) {
                    // Fallback: continue
                }
                
                const bsModal = new bootstrap.Modal(modal, {
                    backdrop: true,
                    keyboard: true
                });
                
                // Cleanup on modal hidden
                modal.addEventListener('hidden.bs.modal', function() {
                    bsModal.dispose();
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                }, { once: true });
                
                bsModal.show();
            } else {
                showNotification('error', data.message || 'Finance report not found');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Error loading finance report');
        });
    }
    
    // Close view finance report modal
    function closeViewFinanceReportModal() {
        const modal = document.getElementById('viewFinanceReportModal');
        if (modal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(modal) || bootstrap.Modal.getOrCreateInstance(modal);
                if (bsModal) {
                    bsModal.hide();
                }
            } catch (e) {
                modal.classList.remove('show');
                modal.style.display = 'none';
            }
        }
        // Cleanup any remaining backdrops
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }
    
    // Render breakdown items
    function renderBreakdown(breakdown) {
        if (typeof breakdown === 'string') {
            try {
                breakdown = JSON.parse(breakdown);
            } catch (e) {
                return breakdown;
            }
        }
        
        if (Array.isArray(breakdown)) {
            return breakdown.map(item => `
                <div style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <span>${item.description || item.item || 'Item'}</span>
                    <span style="font-weight: 600;">₱${parseFloat(item.amount || 0).toLocaleString()}</span>
                </div>
            `).join('');
        }
        
        return Object.entries(breakdown).map(([key, value]) => `
            <div style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee;">
                <span>${key}</span>
                <span style="font-weight: 600;">₱${parseFloat(value || 0).toLocaleString()}</span>
            </div>
        `).join('');
    }
    
    // Debounce function for search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Load Finance Events - Shows completed events requiring finance reports
    let financeEventsLoaded = false;
    function loadFinanceEvents() {
        const container = document.getElementById('finance-container');
        if (!container) return;
        
        const statusFilter = document.getElementById('finance-status-filter')?.value || '';
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance data...</p></div>';
        
        fetch(`/student-org/approved-events?status=COMPLETED&finance_status=${encodeURIComponent(statusFilter)}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.events) {
                const events = data.events;
                
                // Update stats
                updateFinanceStats(events);
                
                if (events.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 60px 20px;">
                            <i class="fas fa-file-invoice-dollar" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                            <h3 style="color: #666; margin-bottom: 10px;">No Completed Events Found</h3>
                            <p style="color: #999;">Complete your events first to submit finance reports.</p>
                        </div>
                    `;
                    return;
                }
                
                let html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 24px;">';
                
                events.forEach(event => {
                    const financeStatus = event.finance_report_status || 'pending';
                    const statusConfig = getFinanceStatusConfig(financeStatus);
                    const deadline = event.finance_report_deadline ? new Date(event.finance_report_deadline) : null;
                    const isOverdue = deadline && new Date() > deadline && financeStatus === 'pending';
                    const endDate = new Date(event.end_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    
                    html += `
                        <div style="
                            background: white;
                            border-radius: 16px;
                            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                            border: 1px solid #e5e7eb;
                            overflow: hidden;
                            transition: all 0.3s;
                        " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
                            <!-- Header -->
                            <div style="background: ${statusConfig.gradient}; padding: 20px; color: white;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <h3 style="margin: 0; font-size: 18px; font-weight: 600;">${event.name || event.event_name}</h3>
                                    <span style="background: ${statusConfig.badge}; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ${statusConfig.label}
                                    </span>
                                </div>
                                <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 14px;">
                                    <i class="fas fa-calendar-alt"></i> Completed: ${endDate}
                                </p>
                            </div>
                            
                            <!-- Body -->
                            <div style="padding: 20px;">
                                ${isOverdue ? `
                                    <div style="background: #fef3cd; border: 1px solid #ffc107; color: #856404; padding: 10px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 13px;">
                                        <i class="fas fa-exclamation-triangle"></i> <strong>Overdue!</strong> Deadline was ${deadline.toLocaleDateString()}
                                    </div>
                                ` : ''}
                                
                                ${deadline && !isOverdue && financeStatus === 'pending' ? `
                                    <div style="background: #e7f3ff; border: 1px solid #b6d4fe; color: #0c5460; padding: 10px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 13px;">
                                        <i class="fas fa-clock"></i> Deadline: ${deadline.toLocaleDateString()}
                                    </div>
                                ` : ''}
                                
                                ${event.total_expenses ? `
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                        <div style="text-align: center; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                                            <div style="font-size: 1.2rem; font-weight: bold; color: #ef4444;">₱${parseFloat(event.total_expenses || 0).toLocaleString()}</div>
                                            <div style="font-size: 12px; color: #666;">Expenses</div>
                                        </div>
                                        <div style="text-align: center; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                                            <div style="font-size: 1.2rem; font-weight: bold; color: #10b981;">₱${parseFloat(event.total_income || 0).toLocaleString()}</div>
                                            <div style="font-size: 12px; color: #666;">Income</div>
                                        </div>
                                    </div>
                                ` : ''}
                                
                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                    ${financeStatus === 'submitted' || financeStatus === 'approved' ? `
                                        <button onclick="viewFinanceReport('${event.event_id}')" 
                                            style="flex: 1; padding: 12px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                            <i class="fas fa-eye"></i> View Report
                                        </button>
                                    ` : `
                                        <button onclick="openFinanceReportModal('${event.event_id}')" 
                                            style="flex: 1; padding: 12px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                            <i class="fas fa-edit"></i> ${financeStatus === 'rejected' ? 'Resubmit Report' : 'Submit Report'}
                                        </button>
                                    `}
                                </div>
                                
                                ${event.admin_remarks ? `
                                    <div style="margin-top: 15px; padding: 12px; background: #fff3cd; border-radius: 8px; font-size: 13px;">
                                        <strong><i class="fas fa-comment"></i> Admin Remarks:</strong><br>
                                        ${event.admin_remarks}
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                container.innerHTML = html;
                financeEventsLoaded = true;
            } else {
                container.innerHTML = '<div class="alert alert-warning" style="margin: 20px;">No events data available.</div>';
            }
        })
        .catch(error => {
            console.error('Error loading finance events:', error);
            container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;">Error loading finance data. Please try again.</div>';
        });
    }
    
    // Update finance statistics
    function updateFinanceStats(events) {
        const totalEvents = events.length;
        const pendingReports = events.filter(e => e.finance_report_status === 'pending' || e.finance_report_status === 'delayed').length;
        const submittedReports = events.filter(e => ['submitted', 'approved'].includes(e.finance_report_status)).length;
        const totalExpenses = events.reduce((sum, e) => sum + parseFloat(e.total_expenses || 0), 0);
        
        document.getElementById('stat-total-events').textContent = totalEvents;
        document.getElementById('stat-pending-reports').textContent = pendingReports;
        document.getElementById('stat-submitted-reports').textContent = submittedReports;
        document.getElementById('stat-total-expenses').textContent = '₱' + totalExpenses.toLocaleString();
    }
    
    // Get finance status configuration
    function getFinanceStatusConfig(status) {
        const configs = {
            'pending': {
                label: 'Pending',
                gradient: 'linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%)',
                badge: 'rgba(255,255,255,0.3)'
            },
            'submitted': {
                label: 'Submitted',
                gradient: 'linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%)',
                badge: 'rgba(255,255,255,0.3)'
            },
            'approved': {
                label: 'Approved',
                gradient: 'linear-gradient(135deg, #10b981 0%, #34d399 100%)',
                badge: 'rgba(255,255,255,0.3)'
            },
            'rejected': {
                label: 'Rejected',
                gradient: 'linear-gradient(135deg, #ef4444 0%, #f87171 100%)',
                badge: 'rgba(255,255,255,0.3)'
            },
            'delayed': {
                label: 'Delayed',
                gradient: 'linear-gradient(135deg, #f97316 0%, #fb923c 100%)',
                badge: 'rgba(255,255,255,0.3)'
            }
        };
        return configs[status] || configs['pending'];
    }
    
    // Function to show reports section
    function showReportsSection() {
        // Update current section tracker
        setCurrentOrgSection('reports');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create reports section
        let reportsSection = document.getElementById('reportsSection');
        if (!reportsSection) {
            reportsSection = document.createElement('div');
            reportsSection.id = 'reportsSection';
            reportsSection.style.cssText = 'display: none; padding: 40px 20px;';
            reportsSection.innerHTML = `
                <div style="max-width: 1400px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 40px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        <div>
                            <h1 style="margin: 0; font-size: 2rem;"><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
                            <p style="margin: 8px 0 0 0; opacity: 0.9;">View organization performance and analytics</p>
                        </div>
                    </div>
                    <div id="reports-container" style="background: white; padding: 40px; border-radius: 0 0 16px 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                        <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading reports...</p>
                    </div>
                </div>
            `;
            document.querySelector('.main-content').appendChild(reportsSection);
        }
        
        reportsSection.style.display = 'block';
        loadReports();
    }
    
    // Load Reports Content
    let reportsLoaded = false;
    function loadReports() {
        if (reportsLoaded) return;
        
        const container = document.getElementById('reports-container');
        if (!container) return;
        
        // Fetch events and finance data
        Promise.all([
            fetch('/student-org/approved-events').then(r => r.json()),
            fetch('/student-org/approved-events?status=COMPLETED').then(r => r.json())
        ])
        .then(([eventsData, financeData]) => {
            const events = eventsData.events || [];
            const completedEvents = financeData.events || [];
            
            // Calculate metrics
            const totalEvents = events.length;
            const pendingEvents = events.filter(e => e.ev_status === 'pending').length;
            const ongoingEvents = events.filter(e => e.ev_status === 'ongoing').length;
            const completedEventsCount = events.filter(e => e.ev_status === 'completed').length;
            const cancelledEvents = events.filter(e => e.ev_status === 'cancelled').length;
            
            // SDG-aligned events
            const sdgAlignedEvents = events.filter(e => e.sdg_aligned === 1 || e.sdg_aligned === true).length;
            
            // Finance metrics with late detection
            let totalIncome = 0;
            let totalExpenses = 0;
            let submittedReports = 0;
            let lateReports = 0;
            const now = new Date();
            
            completedEvents.forEach(event => {
                if (event.report_status === 'submitted' || event.report_status === 'approved') {
                    submittedReports++;
                    totalIncome += parseFloat(event.total_income || 0);
                    totalExpenses += parseFloat(event.total_expenses || 0);
                } else if (event.report_status === 'pending' || !event.report_status) {
                    // Check if late (2 days after event end date)
                    const endDate = new Date(event.end_date);
                    const deadline = new Date(endDate);
                    deadline.setDate(deadline.getDate() + 2);
                    
                    if (now > deadline) {
                        lateReports++;
                    }
                }
            });
            
            const netBalance = totalIncome - totalExpenses;
            const pendingReports = completedEventsCount - submittedReports - lateReports;
            
            // Performance metrics
            let totalAttendees = 0;
            let totalRatings = 0;
            let ratingSum = 0;
            const eventsWithPerformance = [];
            
            events.forEach(event => {
                const attendees = event.attendee_count || 0;
                const rating = event.avg_rating || 0;
                const ratingCount = event.rating_count || 0;
                
                totalAttendees += attendees;
                if (rating > 0) {
                    totalRatings += ratingCount;
                    ratingSum += rating * ratingCount;
                }
                
                if (attendees > 0 || rating > 0) {
                    eventsWithPerformance.push({
                        name: event.name,
                        attendees: attendees,
                        rating: rating,
                        ratingCount: ratingCount,
                        date: event.start_date,
                        performanceScore: (attendees * 0.5) + (rating * ratingCount * 0.5)
                    });
                }
            });
            
            const avgOverallRating = totalRatings > 0 ? (ratingSum / totalRatings).toFixed(1) : 0;
            const avgAttendees = events.length > 0 ? Math.round(totalAttendees / events.length) : 0;
            
            // Sort by performance score
            eventsWithPerformance.sort((a, b) => b.performanceScore - a.performanceScore);
            const topPerformingEvents = eventsWithPerformance.slice(0, 5);
            
            // Sort by attendees
            const topByAttendees = [...eventsWithPerformance].sort((a, b) => b.attendees - a.attendees).slice(0, 5);
            
            // Sort by rating
            const topByRating = [...eventsWithPerformance].filter(e => e.rating > 0).sort((a, b) => b.rating - a.rating).slice(0, 5);
            
            container.innerHTML = `
                <!-- Key Metrics Row 1 -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-check fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalEvents}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Total Events</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${pendingEvents}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Pending Events</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-spinner fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${ongoingEvents}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Ongoing Events</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${completedEventsCount}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Completed Events</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Key Metrics Row 2 - SDG & Performance -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-globe fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${sdgAlignedEvents}</h3>
                                <p class="mb-0" style="opacity: 0.9;">SDG-Aligned Events</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalAttendees}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Total Attendees</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-user-friends fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgAttendees}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Avg Attendees/Event</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%); color: white;">
                            <div class="card-body text-center">
                                <i class="fas fa-star fa-3x mb-3" style="opacity: 0.9;"></i>
                                <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgOverallRating}</h3>
                                <p class="mb-0" style="opacity: 0.9;">Avg Overall Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Finance Overview -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
                        <h5 class="mb-0"><i class="fas fa-coins"></i> Financial Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-3">
                                <div class="text-center p-3" style="background: #f0fdf4; border-radius: 12px;">
                                    <h4 style="color: #059669; font-weight: bold; margin: 0;">₱${totalIncome.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                    <p class="text-muted mb-0">Total Income</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3" style="background: #fef2f2; border-radius: 12px;">
                                    <h4 style="color: #dc3545; font-weight: bold; margin: 0;">₱${totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                    <p class="text-muted mb-0">Total Expenses</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3" style="background: ${netBalance >= 0 ? '#f0fdf4' : '#fef2f2'}; border-radius: 12px;">
                                    <h4 style="color: ${netBalance >= 0 ? '#059669' : '#dc3545'}; font-weight: bold; margin: 0;">₱${netBalance.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                    <p class="text-muted mb-0">Net Balance</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3" style="background: #eff6ff; border-radius: 12px;">
                                    <h4 style="color: #3b82f6; font-weight: bold; margin: 0;">${submittedReports}</h4>
                                    <p class="text-muted mb-0">Reports Submitted</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Row -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Event Status Distribution</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="eventStatusChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Finance Report Status</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-check-circle text-success"></i> Submitted Reports</span>
                                        <strong>${submittedReports}</strong>
                                    </div>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: ${completedEventsCount > 0 ? (submittedReports / completedEventsCount * 100) : 0}%">
                                            ${completedEventsCount > 0 ? Math.round(submittedReports / completedEventsCount * 100) : 0}%
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-clock text-warning"></i> Pending Reports</span>
                                        <strong>${pendingReports}</strong>
                                    </div>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-warning" style="width: ${completedEventsCount > 0 ? (pendingReports / completedEventsCount * 100) : 0}%">
                                            ${completedEventsCount > 0 ? Math.round(pendingReports / completedEventsCount * 100) : 0}%
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-exclamation-triangle text-danger"></i> Late Reports</span>
                                        <strong class="text-danger">${lateReports}</strong>
                                    </div>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-danger" style="width: ${completedEventsCount > 0 ? (lateReports / completedEventsCount * 100) : 0}%">
                                            ${completedEventsCount > 0 ? Math.round(lateReports / completedEventsCount * 100) : 0}%
                                        </div>
                                    </div>
                                </div>
                                ${lateReports > 0 ? `
                                    <div class="alert alert-danger mb-0">
                                        <i class="fas fa-exclamation-circle"></i> ${lateReports} finance report${lateReports > 1 ? 's are' : ' is'} <strong>LATE!</strong> Reports must be submitted within 2 days of event completion.
                                    </div>
                                ` : pendingReports > 0 ? `
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle"></i> ${pendingReports} pending report${pendingReports > 1 ? 's' : ''}. Submit within 2 days of event completion.
                                    </div>
                                ` : `
                                    <div class="alert alert-success mb-0">
                                        <i class="fas fa-check-circle"></i> All finance reports submitted on time!
                                    </div>
                                `}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Top Performing Events -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                                <h5 class="mb-0"><i class="fas fa-trophy"></i> Top Events by Attendance</h5>
                            </div>
                            <div class="card-body p-0">
                                ${topByAttendees.length > 0 ? `
                                    <div class="list-group list-group-flush">
                                        ${topByAttendees.map((event, index) => `
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                            ${index + 1}
                                                        </span>
                                                        <div>
                                                            <strong>${event.name}</strong>
                                                            <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <h5 class="mb-0 text-primary">${event.attendees}</h5>
                                                        <small class="text-muted">attendees</small>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : '<p class="text-center text-muted p-4">No attendance data available</p>'}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none;">
                                <h5 class="mb-0"><i class="fas fa-star"></i> Top Events by Rating</h5>
                            </div>
                            <div class="card-body p-0">
                                ${topByRating.length > 0 ? `
                                    <div class="list-group list-group-flush">
                                        ${topByRating.map((event, index) => `
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                            ${index + 1}
                                                        </span>
                                                        <div>
                                                            <strong>${event.name}</strong>
                                                            <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <h5 class="mb-0 text-warning">${event.rating.toFixed(1)} <i class="fas fa-star"></i></h5>
                                                        <small class="text-muted">${event.ratingCount} rating${event.ratingCount > 1 ? 's' : ''}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : '<p class="text-center text-muted p-4">No rating data available</p>'}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Events Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Recent Events</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background: #f8f9fa;">
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Attendees</th>
                                        <th>Rating</th>
                                        <th>Finance Report</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${events.slice(0, 10).map(event => {
                                        let reportStatus = 'N/A';
                                        let reportBadge = 'bg-secondary';
                                        
                                        if (event.ev_status === 'completed') {
                                            if (event.report_status === 'submitted' || event.report_status === 'approved') {
                                                reportStatus = 'Submitted';
                                                reportBadge = 'bg-success';
                                            } else {
                                                const endDate = new Date(event.end_date);
                                                const deadline = new Date(endDate);
                                                deadline.setDate(deadline.getDate() + 2);
                                                const now = new Date();
                                                
                                                if (now > deadline) {
                                                    reportStatus = 'Late';
                                                    reportBadge = 'bg-danger';
                                                } else {
                                                    reportStatus = 'Pending';
                                                    reportBadge = 'bg-warning';
                                                }
                                            }
                                        }
                                        
                                        return `
                                            <tr>
                                                <td><strong>${event.name}</strong></td>
                                                <td>${new Date(event.start_date).toLocaleDateString()} - ${new Date(event.end_date).toLocaleDateString()}</td>
                                                <td>
                                                    <span class="badge" style="background: ${getStatusColor(event.ev_status)}; color: white;">
                                                        ${(event.ev_status || '').toUpperCase()}
                                                    </span>
                                                </td>
                                                <td><strong>${event.attendee_count || 0}</strong></td>
                                                <td>
                                                    ${event.avg_rating ? `<span class="text-warning"><strong>${event.avg_rating}</strong> <i class="fas fa-star"></i></span>` : '-'}
                                                </td>
                                                <td>
                                                    <span class="badge ${reportBadge}">${reportStatus}</span>
                                                </td>
                                            </tr>
                                        `;
                                    }).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            
            // Create pie chart for event status
            setTimeout(() => {
                const ctx = document.getElementById('eventStatusChart');
                if (ctx && window.Chart) {
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Pending', 'Ongoing', 'Completed', 'Cancelled'],
                            datasets: [{
                                data: [pendingEvents, ongoingEvents, completedEventsCount, cancelledEvents],
                                backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#ef4444']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }
            }, 100);
            
            reportsLoaded = true;
        })
        .catch(error => {
            console.error('Error loading reports:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading reports data.</div>';
        });
    }
    
    // Function to show calendar section
    function showCalendarSection() {
        // Update current section tracker
        setCurrentOrgSection('calendar');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create calendar section
        let calendarSection = document.getElementById('calendarSection');
        if (!calendarSection) {
            // Create the calendar section if it doesn't exist
            calendarSection = document.createElement('div');
            calendarSection.id = 'calendarSection';
            calendarSection.style.cssText = 'display: none; padding: 40px 20px;';
            calendarSection.innerHTML = `
                <div class="calendar-container" id="calendar-container">
                    <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>
                </div>
            `;
            document.querySelector('.main-content').appendChild(calendarSection);
        }
        
        calendarSection.style.display = 'block';
        loadCalendar();
    }
    
    // Load Calendar Content
    let calendarLoaded = false;
    function loadCalendar() {
        if (calendarLoaded) return;
        
        const container = document.getElementById('calendar-container');
        if (!container) return;
        
        container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>';
        
        fetch('{{ route("calendar.index") }}?ajax=1')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                calendarLoaded = true;
                
                // Execute scripts that were loaded via AJAX
                const scripts = container.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    if (oldScript.src) {
                        newScript.src = oldScript.src;
                    } else {
                        newScript.textContent = oldScript.textContent;
                    }
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            })
            .catch(error => {
                console.error('Error loading calendar:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading calendar. Please try again.</div>';
            });
    }
    
    // Function to show leaderboard section
    function showLeaderboardSection() {
        // Update current section tracker
        setCurrentOrgSection('leaderboard');
        
        // Hide all other sections
        hideAllSections();
        
        // Show leaderboard section
        const leaderboardSection = document.getElementById('leaderboardSection');
        if (leaderboardSection) {
            leaderboardSection.style.display = 'block';
            loadStandaloneLeaderboard();
        }
    }

    // Function to show announcements section
    function showAnnouncementsSection() {
        // Update current section tracker
        setCurrentOrgSection('announcement');
        
        // Hide all other sections
        hideAllSections();
        
        // Show or create announcements section
        let announcementsSection = document.getElementById('announcementsSection');
        if (!announcementsSection) {
            announcementsSection = document.createElement('div');
            announcementsSection.id = 'announcementsSection';
            announcementsSection.style.cssText = 'display: none; padding: 40px 20px;';
            announcementsSection.innerHTML = `
                <div style="max-width: 1400px; margin: 0 auto;">
                    <div id="announcements-container" style="background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                        <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading announcements...</p>
                    </div>
                </div>
            `;
            document.querySelector('.main-content').appendChild(announcementsSection);
        }
        
        announcementsSection.style.display = 'block';
        loadAnnouncements();
    }
    
    // Load Announcements Content
    let announcementsLoaded = false;
    function loadAnnouncements() {
        if (announcementsLoaded) return;
        
        const container = document.getElementById('announcements-container');
        if (!container) return;
        
        fetch('{{ route("announcements.partial") }}')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                announcementsLoaded = true;
            })
            .catch(error => {
                console.error('Error loading announcements:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading announcements. Please try again.</div>';
            });
    }

    // Function to show all approved events
    function showAllEventsSection() {
        // Update current section tracker
        setCurrentOrgSection('all-events');
        
        // Hide all other sections
        hideAllSections();
        
        // Show all events section
        const allEventsSection = document.getElementById('allEventsSection');
        if (allEventsSection) {
            allEventsSection.style.display = 'block';
            loadAllApprovedEvents();
        }
    }

    // Function to load all approved events (for the public All Events section)
    function loadAllApprovedEvents() {
        console.log('Loading approved events...');
        const loading = document.getElementById('eventsLoading');
        const empty = document.getElementById('eventsEmpty');
        const grid = document.getElementById('eventsGrid');
        
        // Show loading
        loading.style.display = 'block';
        empty.style.display = 'none';
        grid.style.display = 'none';
        
        // Fetch events from API
        fetch('/api/approved-events', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            // Handle 419 Page Expired error
            if (response.status === 419) {
                console.log('Session expired, redirecting to login...');
                window.location.href = '/login';
                return Promise.reject('Session expired');
            }
            return response.json();
        })
        .then(data => {
            console.log('API Response:', data);
            loading.style.display = 'none';
            
            if (data.success && data.events && data.events.length > 0) {
                console.log('Displaying', data.events.length, 'events');
                displayEvents(data.events);
            } else {
                console.log('No events found or empty response');
                empty.style.display = 'block';
                document.getElementById('eventCountNumber').textContent = '0';
            }
        })
        .catch(error => {
            console.error('Error loading events:', error);
            loading.style.display = 'none';
            
            // Show error message
            empty.innerHTML = `
                <i class="fas fa-exclamation-triangle fa-4x" style="color: #ef4444; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; margin: 0 0 10px 0;">Error Loading Events</h3>
                <p style="color: #64748b; margin: 0;">${error.message || 'Failed to load events. Please try again.'}</p>
                <button onclick="loadAllApprovedEvents()" style="
                    margin-top: 20px;
                    padding: 10px 24px;
                    background: #667eea;
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                ">Retry</button>
            `;
            empty.style.display = 'block';
            document.getElementById('eventCountNumber').textContent = '0';
        });
    }

    // Function to display events
    function displayEvents(events) {
        const grid = document.getElementById('eventsGrid');
        const countElement = document.getElementById('eventCountNumber');
        
        grid.innerHTML = '';
        grid.style.display = 'grid';
        countElement.textContent = events.length;
        
        events.forEach(event => {
            const eventCard = createEventCard(event);
            grid.innerHTML += eventCard;
        });
        
        // Setup filter and search handlers
        setupEventFilters(events);
    }

    // Function to create event card HTML
    function createEventCard(event) {
        const startDate = new Date(event.start_date);
        const endDate = new Date(event.end_date);
        const formattedStartDate = startDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const formattedEndDate = endDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        
        const eventTypeColor = event.event_type === 'inside' ? '#3b82f6' : '#f59e0b';
        const eventTypeIcon = event.event_type === 'inside' ? 'building' : 'map-marker-alt';
        
        return `
            <div class="event-card" style="
                background: white;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                transition: all 0.3s ease;
                border: 1px solid #e9ecef;
                cursor: pointer;
            " onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)'">
                <div style="
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    padding: 20px;
                    color: white;
                ">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                        <span style="
                            background: ${eventTypeColor};
                            padding: 4px 12px;
                            border-radius: 20px;
                            font-size: 12px;
                            font-weight: 600;
                            text-transform: uppercase;
                        ">
                            <i class="fas fa-${eventTypeIcon}"></i> ${event.event_type}
                        </span>
                        ${event.is_sdg_aligned ? '<span style="background: rgba(255,255,255,0.3); padding: 4px 10px; border-radius: 20px; font-size: 11px;"><i class="fas fa-leaf"></i> SDG</span>' : ''}
                    </div>
                    <h3 style="
                        margin: 0;
                        font-size: 1.3rem;
                        font-weight: 700;
                        line-height: 1.3;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        display: -webkit-box;
                        -webkit-line-clamp: 2;
                        -webkit-box-orient: vertical;
                    ">${event.event_name}</h3>
                </div>
                
                <div style="padding: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: #64748b;">
                        <i class="fas fa-building" style="color: #667eea; width: 20px;"></i>
                        <strong style="color: #334155;">${event.organization_name}</strong>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: #64748b;">
                        <i class="fas fa-calendar" style="color: #667eea; width: 20px;"></i>
                        <span>${formattedStartDate}${formattedStartDate !== formattedEndDate ? ' - ' + formattedEndDate : ''}</span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: #64748b;">
                        <i class="fas fa-map-marker-alt" style="color: #667eea; width: 20px;"></i>
                        <span style="
                            overflow: hidden;
                            text-overflow: ellipsis;
                            white-space: nowrap;
                        ">${event.location}</span>
                    </div>
                    
                    ${event.description ? `
                    <p style="
                        color: #64748b;
                        font-size: 14px;
                        margin: 15px 0;
                        line-height: 1.5;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        display: -webkit-box;
                        -webkit-line-clamp: 3;
                        -webkit-box-orient: vertical;
                    ">${event.description}</p>
                    ` : ''}
                    
                    <div style="
                        margin-top: 15px;
                        padding-top: 15px;
                        border-top: 1px solid #e9ecef;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    ">
                        <span style="
                            background: #dcfce7;
                            color: #15803d;
                            padding: 5px 12px;
                            border-radius: 20px;
                            font-size: 12px;
                            font-weight: 600;
                        ">
                            <i class="fas fa-check-circle"></i> Approved
                        </span>
                    </div>
                </div>
            </div>
        `;
    }

    // Setup event filters
    function setupEventFilters(allEvents) {
        const searchInput = document.getElementById('searchEvents');
        const typeFilter = document.getElementById('filterEventType');
        const sortSelect = document.getElementById('sortEvents');
        
        function filterAndSortEvents() {
            let filteredEvents = [...allEvents];
            
            // Search filter
            const searchTerm = searchInput.value.toLowerCase();
            if (searchTerm) {
                filteredEvents = filteredEvents.filter(event => 
                    event.event_name.toLowerCase().includes(searchTerm) ||
                    event.organization_name.toLowerCase().includes(searchTerm) ||
                    (event.location && event.location.toLowerCase().includes(searchTerm)) ||
                    (event.description && event.description.toLowerCase().includes(searchTerm))
                );
            }
            
            // Type filter
            const eventType = typeFilter.value;
            if (eventType) {
                filteredEvents = filteredEvents.filter(event => event.event_type === eventType);
            }
            
            // Sort
            const sortBy = sortSelect.value;
            filteredEvents.sort((a, b) => {
                switch(sortBy) {
                    case 'date-desc':
                        return new Date(b.start_date) - new Date(a.start_date);
                    case 'date-asc':
                        return new Date(a.start_date) - new Date(b.start_date);
                    case 'name-asc':
                        return a.event_name.localeCompare(b.event_name);
                    case 'org-asc':
                        return a.organization_name.localeCompare(b.organization_name);
                    default:
                        return 0;
                }
            });
            
            displayEvents(filteredEvents);
        }
        
        searchInput.addEventListener('input', filterAndSortEvents);
        typeFilter.addEventListener('change', filterAndSortEvents);
        sortSelect.addEventListener('change', filterAndSortEvents);
    }

    // Load Leaderboard Content
    let leaderboardLoaded = false;
    function loadStandaloneLeaderboard() {
        if (leaderboardLoaded) return;
        
        const container = document.getElementById('standalone-leaderboard-container');
        if (!container) return;
        
        fetch('{{ route("analytics.leaderboard") }}')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                leaderboardLoaded = true;
            })
            .catch(error => {
                console.error('Error loading leaderboard:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard. Please try again.</div>';
            });
    }

    function showAccessDeniedMessage(section) {
        const sectionName = section ? section.charAt(0).toUpperCase() + section.slice(1) : 'This';
        const message = `Access to ${sectionName} is restricted to fully approved organizations.\n\nYour organization currently has limited access. Please wait for Campus Director final approval to unlock all features.`;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Access Restricted',
                text: message,
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#1177bb'
            });
        } else {
            alert(message);
        }
    }

    function logout() {
        if (typeof confirmLogout === 'function') {
            confirmLogout();
        } else {
            console.error('confirmLogout function not available');
        }
    }

    // ============== ORGANIZATION HUB FUNCTIONS ==============
    
// organizationHubData is defined in public/js/organization-hub.js to avoid duplicate declarations
    
    function showOrganizationHubSection() {
        setCurrentOrgSection('organization-hub');
        hideAllSections();
        
        const section = document.getElementById('organizationHubSection');
        if (section) {
            section.style.display = 'block';
            loadOrganizationHub();
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function loadOrganizationHub() {
        const loadingDiv = document.getElementById('orgHubLoading');
        const emptyDiv = document.getElementById('orgHubEmpty');
        const tableDiv = document.getElementById('organizationHubTable');

        if (loadingDiv) loadingDiv.style.display = 'block';
        if (emptyDiv) emptyDiv.style.display = 'none';
        if (tableDiv) tableDiv.style.display = 'none';

        try {
            // Use the same API endpoint as SAS Admin for consistent data
            const response = await fetch('/admin/organizations/list', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const result = await response.json();

            if (loadingDiv) loadingDiv.style.display = 'none';

            if (result.success && result.data) {
                // Transform data to match expected format
                organizationHubData = result.data.map(org => ({
                    orgsync_organization_id: org.orgs_id || org.id,
                    orgs_id: org.orgs_id || org.id,
                    organization_name: org.orgs_name || org.name,
                    abbreviation: org.abbreviation || org.acronym || org.orgs_acronym,
                    college: org.college || org.department || org.orgs_type,
                    orgs_type: org.orgs_type || org.type,
                    email: org.contact_email || org.email,
                    logo_path: org.logo_path || org.logo,
                    president_name: org.president_name || org.president,
                    adviser_name: org.adviser_name || org.adviser,
                    status: org.orgs_status || org.status,
                    officer_count: org.officers_count || org.officers?.length || 0,
                    founded_year: org.orgs_founded_year,
                    created_at: org.orgs_created_at || org.created_at
                }));
                
                // Update stats from API
                const stats = result.stats || {};
                const total = organizationHubData.length;
                const active = stats.active || organizationHubData.filter(o => o.status === 'active' || o.status === 1 || o.status === '1').length;
                const pending = stats.pending || (total - active);
                
                document.getElementById('orgHubTotalCount').textContent = total;
                document.getElementById('orgHubActiveCount').textContent = active;
                document.getElementById('orgHubPendingCount').textContent = pending;
                
                // Populate college filter from unique colleges
                const colleges = [...new Set(organizationHubData.map(o => o.college).filter(c => c && c !== 'N/A'))].sort();
                const collegeFilter = document.getElementById('orgHubTypeFilter');
                if (collegeFilter) {
                    collegeFilter.innerHTML = '<option value="">All Colleges</option>';
                    colleges.forEach(college => {
                        collegeFilter.innerHTML += `<option value="${college}">${college}</option>`;
                    });
                }

                renderOrganizationHubTable(organizationHubData);
            } else {
                if (emptyDiv) emptyDiv.style.display = 'block';
            }
        } catch (error) {
            console.error('Error loading organization hub:', error);
            if (loadingDiv) loadingDiv.style.display = 'none';
            if (emptyDiv) emptyDiv.style.display = 'block';
        }
    }

    function filterOrganizationHubTable() {
        const search = document.getElementById('orgHubSearch')?.value?.toLowerCase() || '';
        const status = document.getElementById('orgHubStatusFilter')?.value || '';
        const college = document.getElementById('orgHubTypeFilter')?.value || '';
        const sortValue = document.getElementById('orgHubSortBy')?.value || 'name-asc';
        const [sortBy, sortDir] = sortValue.split('-');

        let filtered = organizationHubData.filter(org => {
            const matchSearch = !search || 
                org.organization_name?.toLowerCase().includes(search) ||
                org.abbreviation?.toLowerCase().includes(search) ||
                org.college?.toLowerCase().includes(search) ||
                org.president_name?.toLowerCase().includes(search) ||
                org.adviser_name?.toLowerCase().includes(search);
            const matchCollege = !college || org.college === college;
            
            let matchStatus = true;
            if (status) {
                const orgStatus = org.status === 'active' || org.status === 1 || org.status === '1' ? 'active' : 'pending';
                matchStatus = orgStatus === status;
            }
            
            return matchSearch && matchCollege && matchStatus;
        });

        // Sort
        filtered.sort((a, b) => {
            let aVal, bVal;
            if (sortBy === 'name') {
                aVal = a.organization_name || '';
                bVal = b.organization_name || '';
            } else if (sortBy === 'college') {
                aVal = a.college || '';
                bVal = b.college || '';
            } else if (sortBy === 'founded') {
                aVal = a.founded_year || a.created_at || '';
                bVal = b.founded_year || b.created_at || '';
            } else {
                aVal = a[sortBy] || '';
                bVal = b[sortBy] || '';
            }
            
            if (sortDir === 'desc') {
                return String(bVal).localeCompare(String(aVal));
            }
            return String(aVal).localeCompare(String(bVal));
        });

        renderOrganizationHubTable(filtered);
    }

    function renderOrganizationHubTable(organizations) {
        const tableBody = document.getElementById('organizationHubTableBody');
        const tableDiv = document.getElementById('organizationHubTable');
        const emptyDiv = document.getElementById('orgHubEmpty');

        if (organizations.length === 0) {
            if (tableDiv) tableDiv.style.display = 'none';
            if (emptyDiv) emptyDiv.style.display = 'block';
            return;
        }

        if (emptyDiv) emptyDiv.style.display = 'none';
        if (tableDiv) tableDiv.style.display = 'table';

        let tableHTML = '';
        organizations.forEach(org => {
            // Determine status
            const isActive = org.status === 'active' || org.status === 1 || org.status === '1';
            const statusBadge = isActive 
                ? '<span style="background: #28a745; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">ACTIVE</span>'
                : '<span style="background: #ffc107; color: #333; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;">PENDING</span>';
            
            // Get founded year
            let foundedYear = 'N/A';
            const rawDate = org.founded_year || org.created_at;
            if (rawDate) {
                if (typeof rawDate === 'number') {
                    foundedYear = rawDate;
                } else if (typeof rawDate === 'string') {
                    const yearMatch = rawDate.match(/^(\d{4})/);
                    if (yearMatch) foundedYear = yearMatch[1];
                }
            }

            const logoUrl = org.logo_path ? `/storage/${org.logo_path}` : null;
            
            tableHTML += `
                <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                    <td style="padding: 15px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            ${logoUrl ? 
                                `<img src="${logoUrl}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">` :
                                `<div style="width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 16px;"><i class="fas fa-building"></i></div>`
                            }
                            <div>
                                <strong style="color: #1e293b;">${escapeHtmlStudent(org.organization_name || 'N/A')}</strong>
                                ${org.email ? `<br><small style="color: #64748b;">${escapeHtmlStudent(org.email)}</small>` : ''}
                            </div>
                        </div>
                    </td>
                    <td style="padding: 15px; color: #475569;">${escapeHtmlStudent(org.college || org.orgs_type || 'N/A')}</td>
                    <td style="padding: 15px;"><span style="background: #e2e8f0; color: #475569; padding: 3px 8px; border-radius: 4px; font-weight: 600; font-size: 12px;">${escapeHtmlStudent(org.abbreviation || 'N/A')}</span></td>
                    <td style="padding: 15px; color: #475569;">${escapeHtmlStudent(org.president_name || 'N/A')}</td>
                    <td style="padding: 15px; color: #475569;">${escapeHtmlStudent(org.adviser_name || 'N/A')}</td>
                    <td style="padding: 15px; text-align: center;">${statusBadge}</td>
                    <td style="padding: 15px; text-align: center; color: #475569;">${org.officer_count || 0}</td>
                    <td style="padding: 15px; text-align: center; color: #475569;">${foundedYear}</td>
                    <td style="padding: 15px; text-align: center;">
                        <div style="display:flex; gap:8px; justify-content:center;">
                            <button onclick="viewOrganizationOfficers('${org.orgsync_organization_id || org.orgs_id}', '${(org.organization_name || '').replace(/'/g, "\\'")}')" 
                                style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;"
                                title="View Officers">
                                <i class="fas fa-users"></i> Officers
                            </button>
                            <button onclick="viewOrganizationDetails('${org.orgsync_organization_id || org.orgs_id}', '${(org.organization_name || '').replace(/'/g, "\\'")}')" 
                                style="background: #f0fdf4; color: #059669; border: 1px solid #bbf7d0; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;"
                                title="View Details">
                                <i class="fas fa-info-circle"></i> Details
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        if (tableBody) tableBody.innerHTML = tableHTML;
    }

    function escapeHtmlStudent(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    async function viewOrganizationOfficers(orgsId, orgName) {
        const modal = document.getElementById('viewOrgOfficersModal');
        const title = document.getElementById('viewOrgOfficersTitle');
        const content = document.getElementById('viewOrgOfficersContent');

        if (title) title.innerHTML = `<i class="fas fa-users"></i> ${orgName} - Officers`;
        if (content) content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #3b82f6;"></i><p style="color: #64748b; margin-top: 16px;">Loading officers...</p></div>';
        if (modal) modal.style.display = 'flex';

        try {
            const response = await fetch(`/student-org/organization-hub/${orgsId}/officers`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success && data.officers && data.officers.length > 0) {
                content.innerHTML = `
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #475569;">Name</th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #475569;">Position</th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #475569;">Program</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.officers.map(officer => `
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 12px 16px; color: #1e293b;">${officer.stud_full_name || officer.offi_det_full_name || 'N/A'}</td>
                                    <td style="padding: 12px 16px;"><span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600;">${officer.offi_det_position || 'N/A'}</span></td>
                                    <td style="padding: 12px 16px; color: #64748b;">${officer.offi_det_program || 'N/A'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `;
            } else {
                content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-user-slash fa-3x" style="color: #cbd5e1;"></i><p style="color: #64748b; margin-top: 16px;">No officers found for this organization.</p></div>';
            }
        } catch (error) {
            console.error('Error loading officers:', error);
            content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-exclamation-triangle fa-3x" style="color: #ef4444;"></i><p style="color: #64748b; margin-top: 16px;">Failed to load officers.</p></div>';
        }
    }

    function closeViewOrgOfficersModal() {
        document.getElementById('viewOrgOfficersModal').style.display = 'none';
    }

    // ============== OFFICER MANAGEMENT FUNCTIONS ==============
    
    let officerManagementData = [];

    function showOfficerManagementSection() {
        setCurrentOrgSection('officer-management');
        hideAllSections();
        
        const section = document.getElementById('officerManagementSection');
        if (section) {
            section.style.display = 'block';
            loadOfficerManagement();
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function loadOfficerManagement() {
        const loadingDiv = document.getElementById('officerMgmtLoading');
        const emptyDiv = document.getElementById('officerMgmtEmpty');
        const tableDiv = document.getElementById('officerMgmtTable');

        if (loadingDiv) loadingDiv.style.display = 'block';
        if (emptyDiv) emptyDiv.style.display = 'none';
        if (tableDiv) tableDiv.style.display = 'none';

        try {
            const response = await fetch('/student-org/officer-management', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (loadingDiv) loadingDiv.style.display = 'none';

            if (data.success) {
                officerManagementData = data.officers || [];
                
                // Update org name
                const orgNameEl = document.getElementById('officerMgmtOrgName');
                if (orgNameEl) {
                    if (data.organization) {
                        orgNameEl.textContent = `${data.organization.organization_name} (${data.organization.abbreviation || ''})`;
                    } else {
                        orgNameEl.textContent = 'All Organizations';
                    }
                }

                renderOfficerManagement(officerManagementData);
            } else {
                if (emptyDiv) emptyDiv.style.display = 'block';
            }
        } catch (error) {
            console.error('Error loading officer management:', error);
            if (loadingDiv) loadingDiv.style.display = 'none';
            if (emptyDiv) emptyDiv.style.display = 'block';
        }
    }

    function filterOfficers() {
        const search = document.getElementById('searchOfficers')?.value?.toLowerCase() || '';
        const position = document.getElementById('filterPosition')?.value || '';

        let filtered = officerManagementData.filter(officer => {
            const matchSearch = !search || 
                officer.stud_full_name?.toLowerCase().includes(search) ||
                officer.stud_id_number?.toLowerCase().includes(search) ||
                officer.offi_det_position?.toLowerCase().includes(search) ||
                officer.offi_det_program?.toLowerCase().includes(search);
            const matchPosition = !position || officer.offi_det_position === position;
            return matchSearch && matchPosition;
        });

        renderOfficerManagement(filtered);
    }

    function renderOfficerManagement(officers) {
        const tableDiv = document.getElementById('officerMgmtTable');
        const emptyDiv = document.getElementById('officerMgmtEmpty');
        const tbody = document.getElementById('officerMgmtTableBody');

        if (officers.length === 0) {
            if (tableDiv) tableDiv.style.display = 'none';
            if (emptyDiv) emptyDiv.style.display = 'block';
            return;
        }

        if (emptyDiv) emptyDiv.style.display = 'none';
        if (tableDiv) tableDiv.style.display = 'table';
        if (tbody) {
            tbody.innerHTML = officers.map(officer => createOfficerRow(officer)).join('');
        }
    }

    function createOfficerRow(officer) {
        return `
            <tr style="border-bottom: 1px solid #e2e8f0;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 16px;">
                    <div style="font-weight: 600; color: #1e293b;">${officer.stud_full_name || officer.offi_det_full_name || 'N/A'}</div>
                </td>
                <td style="padding: 16px; color: #475569;">${officer.stud_id_number || officer.offi_det_student_id || 'N/A'}</td>
                <td style="padding: 16px;">
                    <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600;">${officer.offi_det_position || 'N/A'}</span>
                </td>
                <td style="padding: 16px; color: #475569;">${officer.organization_name || (officer.orgs_id ? 'Org ' + officer.orgs_id : 'N/A')}</td>
                <td style="padding: 16px; color: #475569;">${officer.offi_det_program || 'N/A'}</td>
                <td style="padding: 16px; color: #475569;">${officer.offi_det_college || 'N/A'}</td>
                <td style="padding: 16px; color: #475569;">${officer.offi_det_section || 'N/A'}</td>
                <td style="padding: 16px; color: #475569;">${officer.offi_det_department || 'N/A'}</td>
                <td style="padding: 16px; text-align: center; color: #475569;">
                    ${officer.offi_det_cor_path ? `<a href="/storage/${officer.offi_det_cor_path}" target="_blank" style="color:#3b82f6; font-size:13px;"><i class="fas fa-file-pdf"></i></a>` : 'N/A'}
                </td>
                <td style="padding: 16px; text-align: center; color: #475569;">
                    ${officer.offi_det_signature_path ? `<img src="/storage/${officer.offi_det_signature_path}" alt="signature" style="height:28px; border-radius:4px;">` : 'N/A'}
                </td>
                <td style="padding: 16px; color: #475569;">${officer.detail_created_at ? new Date(officer.detail_created_at).toLocaleDateString() : (officer.created_at ? new Date(officer.created_at).toLocaleDateString() : 'N/A')}</td>
            </tr>
        `;
    }

    function showAddOfficerModal() {
        // TODO: Implement add officer modal
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Add Officer',
                text: 'Use the "Officer Change Request" under "Requests > Other Concerns" to add new officers.',
                icon: 'info',
                confirmButtonColor: '#10b981'
            });
        }
    }

    function editOfficer(id) {
        // TODO: Implement edit officer
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Edit Officer',
                text: 'Use the "Officer Change Request" under "Requests > Other Concerns" to update officer information.',
                icon: 'info',
                confirmButtonColor: '#10b981'
            });
        }
    }

    function deleteOfficer(id) {
        // TODO: Implement delete officer
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Remove Officer',
                text: 'Use the "Officer Change Request" under "Requests > Other Concerns" to request officer removal.',
                icon: 'info',
                confirmButtonColor: '#10b981'
            });
        }
    }

    // ============== OTHER CONCERNS FUNCTIONS ==============

    function showOtherConcernsSection() {
        setCurrentOrgSection('other-concerns');
        hideAllSections();
        
        const section = document.getElementById('otherConcernsSection');
        if (section) {
            section.style.display = 'block';
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function showOfficerChangeForm() {
        document.getElementById('officerChangeModal').style.display = 'flex';
        // Reset the form
        document.getElementById('officerChangeForm').reset();
        // Load officers for selection
        await loadOrganizationOfficers();
    }

    async function loadOrganizationOfficers() {
        const select = document.getElementById('currentOfficerSelect');
        if (!select) return;
        
        select.innerHTML = '<option value="">Loading officers...</option>';
        
        try {
            const response = await fetch('/student-org/concerns/officers', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load officers');
            }

            const data = await response.json();
            
            if (data.success && data.officers && data.officers.length > 0) {
                select.innerHTML = '<option value="">-- Select an Officer --</option>';
                data.officers.forEach(officer => {
                    const option = document.createElement('option');
                    option.value = officer.offi_det_id || officer.id || '';
                    option.textContent = `${officer.stud_full_name || officer.offi_det_full_name || ''} - ${officer.offi_det_position || ''}`;
                    option.dataset.name = officer.stud_full_name || officer.offi_det_full_name || '';
                    option.dataset.position = officer.offi_det_position || '';
                    option.dataset.studentId = officer.stud_id_number || officer.offi_det_student_id || '';
                    option.dataset.email = officer.offi_det_email || '';
                    option.dataset.contact = officer.offi_det_contact || '';
                    option.dataset.program = officer.offi_det_program || '';
                    option.dataset.college = officer.offi_det_college || '';
                    option.dataset.section = officer.offi_det_section || '';
                    option.dataset.department = officer.offi_det_department || '';
                    option.dataset.cor = officer.offi_det_cor_path || '';
                    option.dataset.signature = officer.offi_det_signature_path || '';
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">No officers found</option>';
            }
        } catch (error) {
            console.error('Error loading officers:', error);
            select.innerHTML = '<option value="">Failed to load officers</option>';
        }
    }

    function onOfficerSelected() {
        const select = document.getElementById('currentOfficerSelect');
        const positionDisplay = document.getElementById('officerPositionDisplay');
        
        if (select && positionDisplay) {
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.dataset.position) {
                positionDisplay.value = selectedOption.dataset.position;
            } else {
                positionDisplay.value = '';
            }
        }
    }

    function closeOfficerChangeModal() {
        document.getElementById('officerChangeModal').style.display = 'none';
        document.getElementById('officerChangeForm').reset();
        // Clear the position display
        const positionDisplay = document.getElementById('officerPositionDisplay');
        if (positionDisplay) positionDisplay.value = '';
    }

    function showAdviserChangeForm() {
        // Pre-fill current adviser name if available
        const currentAdviser = '{{ $organization->adviser_name ?? "" }}';
        document.getElementById('currentAdviserName').value = currentAdviser || 'Not assigned';
        document.getElementById('adviserChangeModal').style.display = 'flex';
    }

    function closeAdviserChangeModal() {
        document.getElementById('adviserChangeModal').style.display = 'none';
        document.getElementById('adviserChangeForm').reset();
    }

    async function handleOfficerChangeSubmit(e) {
        e.preventDefault();
        
        const form = document.getElementById('officerChangeForm');
        const submitBtn = document.getElementById('submitOfficerChangeBtn');
        const btnText = document.getElementById('officerChangeBtnText');
        const btnSpinner = document.getElementById('officerChangeBtnSpinner');

        submitBtn.disabled = true;
        btnText.style.display = 'none';
        btnSpinner.style.display = 'inline';

        const formData = new FormData(form);

        try {
            const response = await fetch('/student-org/concerns/officer-change', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (data.success) {
                closeOfficerChangeModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Request Submitted!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#3b82f6'
                    });
                } else {
                    alert(data.message);
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to submit request',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                } else {
                    alert(data.message || 'Failed to submit request');
                }
            }
        } catch (error) {
            console.error('Error submitting officer change request:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while submitting your request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } finally {
            submitBtn.disabled = false;
            btnText.style.display = 'inline';
            btnSpinner.style.display = 'none';
        }
    }

    async function handleAdviserChangeSubmit(e) {
        e.preventDefault();
        
        const form = document.getElementById('adviserChangeForm');
        const submitBtn = document.getElementById('submitAdviserChangeBtn');
        const btnText = document.getElementById('adviserChangeBtnText');
        const btnSpinner = document.getElementById('adviserChangeBtnSpinner');

        submitBtn.disabled = true;
        btnText.style.display = 'none';
        btnSpinner.style.display = 'inline';

        const formData = new FormData(form);

        try {
            const response = await fetch('/student-org/concerns/adviser-change', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            if (response.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await response.json();

            if (data.success) {
                closeAdviserChangeModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Request Submitted!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#a855f7'
                    });
                } else {
                    alert(data.message);
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to submit request',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                } else {
                    alert(data.message || 'Failed to submit request');
                }
            }
        } catch (error) {
            console.error('Error submitting adviser change request:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while submitting your request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } finally {
            submitBtn.disabled = false;
            btnText.style.display = 'inline';
            btnSpinner.style.display = 'none';
        }
    }
</script>

<style>
    /* Universal Modal Styling */
    .modal-content {
        background: white !important;
        padding: 30px !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
        max-width: 1000px !important;
        width: 90% !important;
        position: relative;
        z-index: 10000;
        animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    /* Modal dialog sizing */
    .modal-dialog {
        max-width: 1000px !important;
        width: 90% !important;
        margin: 1.75rem auto;
    }

    /* Modal slide-in animation */
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Award item styling */
    .award-item {
        transition: all 0.3s ease;
    }

    .award-item:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Event details modal - override padding for scrollable content */
    #eventDetailsModal .modal-content {
        padding: 0 !important;
    }

    #eventDetailsModal .modal-body {
        padding: 0 !important;
    }
</style>

<script>
    // Organization Hub API Base for Student Organization dashboard
    var ORG_HUB_API_BASE = typeof ORG_HUB_API_BASE !== 'undefined' ? ORG_HUB_API_BASE : '/student-org';
</script>

<!-- Organization Hub script -->
<script src="{{ asset('js/organization-hub.js') }}"></script>

@endpush
@endsection