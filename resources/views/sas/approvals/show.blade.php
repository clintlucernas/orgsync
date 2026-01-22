@extends('layouts.dashboard')

@section('title', 'Review Application | OrgSync+')
@section('dashboard-title', 'Application Review - ' . $application->organization_name)

@section('sidebar')
@include('partials.sas-admin-sidebar')
@endsection

@section('main-content')
<div class="review-header">
    <div class="back-nav">
        <a href="{{ route('dashboard.admin') }}?section=approvals" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Approvals
        </a>
        <div class="application-status">
            <span class="status-badge {{ $application->sas_approval_status }}">
                {{ ucfirst(str_replace('_', ' ', $application->sas_approval_status)) }}
            </span>
        </div>
    </div>
    
    <div class="application-header">
        <div class="org-info">
            <h1>{{ $application->organization_name }}</h1>
            <p class="org-type">{{ $application->organization_type ?? 'Student Organization' }}</p>
        </div>
        <div class="priority-actions">
            <select id="prioritySelect" onchange="updatePriority({{ $application->id }})">
                <option value="low" {{ $application->priority_level === 'low' ? 'selected' : '' }}>Low Priority</option>
                <option value="normal" {{ $application->priority_level === 'normal' ? 'selected' : '' }}>Normal Priority</option>
                <option value="high" {{ $application->priority_level === 'high' ? 'selected' : '' }}>High Priority</option>
                <option value="urgent" {{ $application->priority_level === 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>
    </div>
</div>

<div class="review-content">
    <div class="review-tabs">
        <button class="tab-btn active" onclick="showTab('basic-info')">Basic Information</button>
        <button class="tab-btn" onclick="showTab('documents')">Documents</button>
        <button class="tab-btn" onclick="showTab('review-history')">Review History</button>
        <button class="tab-btn" onclick="showTab('notes')">Internal Notes</button>
    </div>

    <!-- Basic Information Tab -->
    <div id="basic-info" class="tab-content active">
        <div class="info-grid">
            <div class="info-section">
                <h3>Organization Details</h3>
                <div class="info-row">
                    <label>Organization Name:</label>
                    <span>{{ $application->organization_name }}</span>
                </div>
                <div class="info-row">
                    <label>Abbreviation:</label>
                    <span>{{ $application->abbreviation ?? 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <label>Organization Type:</label>
                    <span>{{ ucfirst($application->organization_type ?? 'unified') }}</span>
                </div>
                <div class="info-row">
                    <label>College Affiliation:</label>
                    <span>{{ $application->college_affiliate ?? 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <label>Organization Email:</label>
                    <span>{{ $application->organization_email ?? 'Not provided' }}</span>
                </div>
                <div class="info-row">
                    <label>Facebook Account:</label>
                    <span>{{ $application->facebook_account ?? 'Not provided' }}</span>
                </div>
                <div class="info-row">
                    <label>Brief Description of the Student Organization:</label>
                    <p style="margin: 5px 0 0 0; padding: 10px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #007bff;">{{ $application->organization_description ?? ($application->brief_description ?? 'No description provided') }}</p>
                </div>
            </div>

            <div class="info-section">
                <h3>President Information</h3>
                <div class="info-row">
                    <label>Full Name:</label>
                    <span>{{ $application->president_name }}</span>
                </div>
                <div class="info-row">
                    <label>Contact Number:</label>
                    <span>{{ $application->contact_number }}</span>
                    @if($application->phone_verified)
                        <span class="verified-badge">✓ Verified</span>
                    @endif
                </div>
                <div class="info-row">
                    <label>Email Address:</label>
                    <span>{{ $application->email_address }}</span>
                </div>
                <div class="info-row">
                    <label>Student ID:</label>
                    <span>{{ $application->student_id_number }}</span>
                </div>
                <div class="info-row">
                    <label>Degree Program:</label>
                    <span>{{ $application->degree_program }}</span>
                </div>
                <div class="info-row">
                    <label>Year Level:</label>
                    <span>{{ $application->year_level }}</span>
                </div>
                @if($application->president_cor_file_path)
                <div class="info-row">
                    <label>President's COR:</label>
                    <a href="{{ route('sas.approvals.download', [$application->id, 'president_cor_file']) }}?inline=1" target="_blank" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-pdf"></i> View COR
                    </a>
                </div>
                @endif
            </div>

            <!-- Officers Information with COR Files -->
            @php
                $officersData = $application->officers_data;
                if (is_string($officersData)) {
                    $officersData = json_decode($officersData, true);
                }
            @endphp
            @if(!empty($officersData) && is_array($officersData))
            <div class="info-section">
                <h3><i class="fas fa-users"></i> Officers Information</h3>
                <div style="display: grid; gap: 15px;">
                    @foreach($officersData as $index => $officer)
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; border-left: 4px solid {{ $officer['is_required'] ?? false ? '#007bff' : '#6c757d' }};">
                        <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 10px;">
                            <div style="flex: 1; min-width: 200px;">
                                <h5 style="margin: 0 0 8px 0; color: #333; font-size: 1rem;">
                                    {{ $officer['position'] ?? 'Officer ' . ($index + 1) }}
                                    @if($officer['is_required'] ?? false)
                                    <span class="badge badge-primary ml-2" style="font-size: 0.7rem;">Required</span>
                                    @endif
                                </h5>
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Name:</strong> {{ $officer['name'] ?? 'N/A' }}</p>
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Student ID:</strong> {{ $officer['student_id'] ?? 'N/A' }}</p>
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Course:</strong> {{ $officer['course'] ?? 'N/A' }}</p>
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Year Level:</strong> {{ $officer['year_level'] ?? 'N/A' }}</p>
                                @if(!empty($officer['section']))
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Section:</strong> {{ $officer['section'] }}</p>
                                @endif
                                @if(!empty($officer['contact_number']))
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Contact:</strong> {{ $officer['contact_number'] }}</p>
                                @endif
                                @if(!empty($officer['email']))
                                <p style="margin: 3px 0; font-size: 0.9rem;"><strong>Email:</strong> {{ $officer['email'] }}</p>
                                @endif
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                @if(!empty($officer['cor_file_path']))
                                <a href="{{ route('sas.approvals.download.officer', [$application->id, $index, 'cor']) }}?inline=1" target="_blank" class="btn btn-sm btn-outline-primary" title="View Certificate of Registration">
                                    <i class="fas fa-file-pdf"></i> COR
                                </a>
                                @endif
                                @if(!empty($officer['signature_path']))
                                <a href="{{ route('sas.approvals.download.officer', [$application->id, $index, 'signature']) }}?inline=1" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Signature">
                                    <i class="fas fa-signature"></i> Signature
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="info-section">
                <h3>Application Details</h3>
                <div class="info-row">
                    <label>Submitted Date:</label>
                    <span>{{ $application->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="info-row">
                    <label>Application Status:</label>
                    <span class="status-badge">{{ ucfirst($application->status) }}</span>
                </div>
                <div class="info-row">
                    <label>Final Status:</label>
                    <span class="status-badge">{{ ucfirst(str_replace('_', ' ', $application->final_status)) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Tab -->
    <div id="documents" class="tab-content">
        <div class="documents-grid">
            @php
                $documents = [
                    'cor_file' => [
                        'title' => 'Certificate of Registration (PDF)',
                        'description' => 'Official certificate of registration document',
                        'required' => true
                    ],
                    'constitution_bylaws' => [
                        'title' => 'Constitution and By-laws (PDF)',
                        'description' => 'Official constitution and by-laws document',
                        'required' => true
                    ],
                    'officers_list' => [
                        'title' => 'List of Officers (PDF)',
                        'description' => 'Complete list of organization officers with signatures',
                        'required' => true
                    ],
                    'members_list' => [
                        'title' => 'List of Members (PDF)',
                        'description' => 'Complete membership roster with signatures',
                        'required' => true
                    ],
                    'activity_plan' => [
                        'title' => 'Activity Plan/Calendar (PDF)',
                        'description' => 'Annual activity plan and calendar',
                        'required' => true
                    ],
                    'endorsement_letter' => [
                        'title' => 'Adviser\'s Endorsement Letter (PDF)',
                        'description' => 'Letter of endorsement from faculty adviser',
                        'required' => true
                    ]
                ];
                
                $documentReview = json_decode($application->document_review_status, true) ?? [];
            @endphp

            @foreach($documents as $key => $docInfo)
                <div class="document-card">
                    <div class="document-header">
                        <h4>
                            {{ $docInfo['title'] }}
                            @if($docInfo['required'])
                                <span class="text-danger">*</span>
                            @endif
                        </h4>
                        <p class="document-description">{{ $docInfo['description'] }}</p>
                        @if($application->{$key . '_path'})
                            <div class="document-status">
                                @if(isset($documentReview[$key]))
                                    <span class="review-badge {{ $documentReview[$key]['status'] }}">
                                        {{ ucfirst($documentReview[$key]['status']) }}
                                    </span>
                                @else
                                    <span class="review-badge pending">Pending Review</span>
                                @endif
                            </div>
                        @else
                            <span class="review-badge missing">Not Submitted</span>
                        @endif
                    </div>

                    @if($application->{$key . '_path'})
                        <div class="document-actions">
                            <a href="{{ route('sas.approvals.download', [$application->id, $key]) }}" 
                               class="btn btn-sm btn-primary" target="_blank">
                                <i class="fas fa-download"></i> Download
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-secondary ml-2"
                                    onclick="openPreview('{{ route('sas.approvals.download', [$application->id, $key]) }}?inline=1', '{{ addslashes($docInfo['title']) }}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>

                        @if(isset($documentReview[$key]) && $documentReview[$key]['comments'])
                            <div class="review-comments">
                                <strong>Review Comments:</strong>
                                <p>{{ $documentReview[$key]['comments'] }}</p>
                                <small>
                                    Reviewed by {{ $documentReview[$key]['reviewed_by'] ?? 'Unknown' }} 
                                    on {{ isset($documentReview[$key]['reviewed_at']) ? \Carbon\Carbon::parse($documentReview[$key]['reviewed_at'])->format('M d, Y h:i A') : 'Unknown date' }}
                                </small>
                            </div>
                        @endif
                    @else
                        <div class="document-missing">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>This document was not submitted</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Review History Tab -->
    <div id="review-history" class="tab-content">
        <div class="history-timeline">
            <div class="timeline-item">
                <div class="timeline-marker submitted"></div>
                <div class="timeline-content">
                    <h4>Application Submitted</h4>
                    <p>Organization application was submitted for review</p>
                    <small>{{ $application->created_at->format('M d, Y h:i A') }}</small>
                </div>
            </div>

            @if($application->sas_reviewed_at)
                <div class="timeline-item">
                    <div class="timeline-marker sas-review"></div>
                    <div class="timeline-content">
                        <h4>SAS Review Completed</h4>
                        <p>Status: <strong>{{ ucfirst($application->sas_approval_status) }}</strong></p>
                        @if($application->sas_comments)
                            <p class="comments">{{ $application->sas_comments }}</p>
                        @endif
                        <small>
                            Reviewed by {{ $application->sas_reviewed_by }} 
                            on {{ $application->sas_reviewed_at->format('M d, Y h:i A') }}
                        </small>
                    </div>
                </div>
            @endif

            @if($application->cd_reviewed_at)
                <div class="timeline-item">
                    <div class="timeline-marker cd-review"></div>
                    <div class="timeline-content">
                        <h4>Campus Director Review</h4>
                        <p>Status: <strong>{{ ucfirst($application->cd_approval_status) }}</strong></p>
                        @if($application->cd_comments)
                            <p class="comments">{{ $application->cd_comments }}</p>
                        @endif
                        <small>
                            Reviewed by {{ $application->cd_reviewed_by }} 
                            on {{ $application->cd_reviewed_at->format('M d, Y h:i A') }}
                        </small>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Internal Notes Tab -->
    <div id="notes" class="tab-content">
        <div class="notes-section">
            <div class="add-note">
                <h3>Add Internal Note</h3>
                <form id="notesForm">
                    <textarea id="notesTextarea" placeholder="Add internal notes for this application..." rows="4"></textarea>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Note
                    </button>
                </form>
            </div>

            <div class="existing-notes">
                <h3>Previous Notes</h3>
                @if($application->internal_notes)
                    <div class="notes-content">
                        <pre>{{ $application->internal_notes }}</pre>
                    </div>
                @else
                    <p class="no-notes">No internal notes yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Review Actions -->
<div class="review-actions">
    @if($application->sas_approval_status === 'under_review' || $application->sas_approval_status === 'pending')
        <!-- SAS Recommending Approval - Forward to College Dean -->
        <button onclick="sasRecommendApproval()" class="btn btn-success btn-lg">
            <i class="fas fa-thumbs-up"></i> Recommend for Approval & Forward to College Dean
        </button>
        
        <button onclick="rejectApplication()" class="btn btn-danger btn-lg">
            <i class="fas fa-times"></i> Reject Application
        </button>
    @elseif($application->sas_approval_status === 'approved')
        <div class="phase-info" style="margin-top: 15px; padding: 15px; background: #e8f4fd; border-radius: 8px; color: #0c4a6e;">
            <i class="fas fa-info-circle"></i>
            <strong>SAS Recommending Approval Complete:</strong> Application forwarded to College Dean for endorsement. OrgSync+ access will be granted after Campus Director final approval.
        </div>
    @else
        <div class="review-completed">
            <i class="fas fa-check-circle" style="color: #28a745;"></i>
            @if($application->cd_approval_status === 'approved')
                <strong>Fully Accredited!</strong> Organization has complete OrgSync+ access.
            @else
                This application has been reviewed.
                @if($application->sas_approval_status === 'approved')
                    Awaiting Campus Director final approval.
                @endif
            @endif
        </div>
    @endif
</div>

<!-- SAS Recommending Approval Confirmation Modal -->
<div id="sasRecommendModal" class="modal phase1-modal" style="display:none;">
    <div class="modal-content phase1-modal-content" style="max-width:600px; margin:10% auto;">
        <div class="modal-header" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: white; padding: 20px; border-radius: 12px 12px 0 0; box-shadow: 0 4px 6px rgba(23,162,184,0.2);">
            <h3 style="margin: 0; color: white; font-size: 20px;"><i class="fas fa-thumbs-up" style="margin-right: 10px;"></i> SAS Recommending Approval</h3>
            <span class="close" onclick="closeSasRecommendModal()" style="color: white; font-size: 28px; line-height: 1; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='rotate(90deg)'" onmouseout="this.style.transform='rotate(0deg)'">&times;</span>
        </div>
        <div class="modal-body" style="padding: 30px;">
            <div style="background: linear-gradient(135deg, #e8f8f5 0%, #d1f2eb 100%); padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(23,162,184,0.1);">
                <h4 style="margin-top: 0; color: #002b5c; font-size: 18px; font-weight: 600;">Recommend "{{ $application->organization_name }}" for approval?</h4>
            </div>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #17a2b8; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <p style="margin: 0 0 15px 0; font-weight: 600; color: #002b5c; font-size: 16px;">This will:</p>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li class="phase1-list-item" style="padding: 10px 0; display: flex; align-items: start; opacity: 0; animation: slideInLeft 0.4s ease forwards; animation-delay: 0.1s;">
                        <i class="fas fa-check-circle" style="color: #28a745; margin-right: 12px; margin-top: 3px; font-size: 18px;"></i>
                        <span style="line-height: 1.6;">Mark application as SAS recommended for approval</span>
                    </li>
                    <li class="phase1-list-item" style="padding: 10px 0; display: flex; align-items: start; opacity: 0; animation: slideInLeft 0.4s ease forwards; animation-delay: 0.2s;">
                        <i class="fas fa-forward" style="color: #007bff; margin-right: 12px; margin-top: 3px; font-size: 18px;"></i>
                        <span style="line-height: 1.6;">Forward application to College Dean for endorsement, then to Campus Director for final approval</span>
                    </li>
                    <li class="phase1-list-item" style="padding: 10px 0; display: flex; align-items: start; opacity: 0; animation: slideInLeft 0.4s ease forwards; animation-delay: 0.3s;">
                        <i class="fas fa-envelope" style="color: #17a2b8; margin-right: 12px; margin-top: 3px; font-size: 18px;"></i>
                        <span style="line-height: 1.6;">Send notification email to organization about progress</span>
                    </li>
                    <li class="phase1-list-item" style="padding: 10px 0; display: flex; align-items: start; opacity: 0; animation: slideInLeft 0.4s ease forwards; animation-delay: 0.4s;">
                        <i class="fas fa-search" style="color: #6c757d; margin-right: 12px; margin-top: 3px; font-size: 18px;"></i>
                        <span style="line-height: 1.6;">Organization can track status in Accreditation Portal</span>
                    </li>
                </ul>
                
                <div style="margin-top: 15px; padding: 12px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                    <p style="margin: 0; font-size: 14px; color: #856404;">
                        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                        <strong>Note:</strong> OrgSync+ access will only be granted after Campus Director approval (following College Dean endorsement). The organization will use their Accreditation Portal credentials to login.
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="padding: 20px; border-top: 1px solid #e9ecef; display: flex; justify-content: flex-end; gap: 12px;">
            <button class="btn btn-secondary" onclick="closeSasRecommendModal()" type="button" style="transition: all 0.3s ease; padding: 10px 20px;">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button class="btn btn-info" onclick="confirmSasRecommendApproval()" type="button" style="transition: all 0.3s ease; padding: 10px 20px; box-shadow: 0 2px 8px rgba(23,162,184,0.3);">
                <i class="fas fa-thumbs-up"></i> Recommend for Approval
            </button>
        </div>
    </div>
</div>

<!-- Document Preview Modal -->
<div id="documentPreviewModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width:1200px; margin:3% auto;">
        <div class="modal-header">
            <h3 id="documentPreviewTitle">Document Preview</h3>
            <span class="close" onclick="closePreview()">&times;</span>
        </div>
        <div class="modal-body" id="documentPreviewBody" style="min-height:400px;">
            <div class="text-center text-muted">Loading preview...</div>
        </div>
        <div class="modal-footer">
            <a id="documentPreviewDownload" class="btn btn-primary" href="#" target="_blank"><i class="fas fa-download"></i> Open / Download</a>
            <button class="btn btn-secondary" onclick="closePreview()">Close</button>
        </div>
    </div>
</div>

<!-- Document Review Modal -->
<div id="documentReviewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Review Document</h3>
            <span class="close" onclick="closeDocumentModal()">&times;</span>
        </div>
        <form id="documentReviewForm">
            <div class="modal-body">
                <div class="form-group">
                    <label>Review Status</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="needs_revision">Needs Revision</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Comments</label>
                    <textarea name="comments" rows="4" placeholder="Add comments about this document..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeDocumentModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Review</button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
/* Review Header */
.review-header {
    margin: 20px 20px 0 270px;
    background: white;
    border-radius: 12px 12px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.back-nav {
    padding: 15px 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-back {
    color: #6c757d;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: color 0.2s;
}

.btn-back:hover {
    color: #007bff;
}

.application-header {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.org-info h1 {
    margin: 0 0 5px 0;
    color: #002b5c;
    font-size: 24px;
}

.org-type {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
}

#prioritySelect {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

/* Status Badges */
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}

.status-badge.pending { background: #fff3cd; color: #856404; }
.status-badge.under_review { background: #cce5ff; color: #004085; }
.status-badge.approved { background: #d4edda; color: #155724; }
.status-badge.rejected { background: #f8d7da; color: #721c24; }

.verified-badge {
    background: #d4edda;
    color: #155724;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 11px;
    margin-left: 8px;
}

/* Review Content */
.review-content {
    margin: 0 20px 0 270px;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.review-tabs {
    display: flex;
    border-bottom: 1px solid #e9ecef;
    background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);
}

.tab-btn {
    padding: 15px 20px;
    background: none;
    border: none;
    color: #6c757d;
    font-weight: 500;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.tab-btn::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: #007bff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    transform: translateX(-50%);
}

.tab-btn.active {
    color: #007bff;
    background: white;
    border-bottom-color: transparent;
}

.tab-btn.active::before {
    width: 100%;
}

.tab-btn:hover {
    color: #007bff;
    background: rgba(0, 123, 255, 0.05);
    transform: translateY(-2px);
}

.tab-content {
    padding: 30px;
    display: none;
    animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.tab-content.active {
    display: block;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.info-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) backwards;
}

.info-section:nth-child(1) { animation-delay: 0.1s; }
.info-section:nth-child(2) { animation-delay: 0.2s; }
.info-section:nth-child(3) { animation-delay: 0.3s; }

.info-section:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    border-color: #007bff;
}

.info-section h3 {
    margin: 0 0 20px 0;
    color: #002b5c;
    font-size: 18px;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
    background: linear-gradient(90deg, #007bff 0%, #0056b3 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.info-row {
    display: grid;
    grid-template-columns: 140px 1fr;
    gap: 15px;
    padding: 10px 0;
    border-bottom: 1px solid #f1f3f4;
    transition: all 0.2s ease;
}

.info-row:hover {
    background: rgba(0, 123, 255, 0.03);
    padding-left: 8px;
    border-left: 3px solid #007bff;
}

.info-row label {
    font-weight: 600;
    color: #495057;
}

.tracking-number {
    font-family: monospace;
    background: #f8f9fa;
    padding: 2px 6px;
    border-radius: 4px;
}

/* Documents Grid */
.documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 20px;
}

.document-card {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    background: #f8f9fa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.document-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    border-color: #007bff;
}

.document-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.document-header h4 {
    margin: 0;
    color: #002b5c;
    font-size: 16px;
}

.document-description {
    margin: 5px 0 0 0;
    color: #6c757d;
    font-size: 12px;
    font-style: italic;
}

.review-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    text-transform: uppercase;
}

.review-badge.approved { background: #d4edda; color: #155724; }
.review-badge.rejected { background: #f8d7da; color: #721c24; }
.review-badge.needs_revision { background: #fff3cd; color: #856404; }
.review-badge.pending { background: #e2e3e5; color: #383d41; }
.review-badge.missing { background: #f8d7da; color: #721c24; }

.document-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.review-comments {
    background: white;
    padding: 15px;
    border-radius: 6px;
    margin-top: 15px;
}

.review-comments strong {
    color: #002b5c;
}

.review-comments p {
    margin: 8px 0;
    color: #495057;
}

.review-comments small {
    color: #6c757d;
}

.document-missing {
    text-align: center;
    padding: 20px;
    color: #6c757d;
}

.document-missing i {
    font-size: 24px;
    margin-bottom: 10px;
    color: #ffc107;
}

/* Timeline */
.history-timeline {
    max-width: 600px;
}

.timeline-item {
    display: flex;
    margin-bottom: 30px;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 15px;
    top: 40px;
    width: 2px;
    height: calc(100% + 10px);
    background: #e9ecef;
}

.timeline-marker {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    margin-right: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    position: relative;
}

.timeline-marker.submitted { background: #17a2b8; }
.timeline-marker.sas-review { background: #007bff; }
.timeline-marker.cd-review { background: #28a745; }

.timeline-marker::after {
    content: '';
    width: 8px;
    height: 8px;
    background: white;
    border-radius: 50%;
}

.timeline-content h4 {
    margin: 0 0 5px 0;
    color: #002b5c;
}

.timeline-content p {
    margin: 5px 0;
    color: #495057;
}

.timeline-content .comments {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 6px;
    font-style: italic;
}

.timeline-content small {
    color: #6c757d;
}

/* Notes Section */
.notes-section {
    max-width: 800px;
}

.add-note {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.add-note h3 {
    margin: 0 0 15px 0;
    color: #002b5c;
}

#notesTextarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    resize: vertical;
    font-family: inherit;
    margin-bottom: 15px;
}

.existing-notes h3 {
    margin: 0 0 15px 0;
    color: #002b5c;
}

.notes-content {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.notes-content pre {
    white-space: pre-wrap;
    margin: 0;
    font-family: inherit;
    color: #495057;
}

.no-notes {
    color: #6c757d;
    font-style: italic;
}

/* Review Actions */
.review-actions {
    margin: 0 20px 20px 270px;
    padding: 20px;
    background: white;
    border-radius: 0 0 12px 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 1px solid #e9ecef;
}

.review-actions .btn {
    margin: 0 10px;
    padding: 12px 30px;
    font-size: 16px;
}

.review-completed {
    color: #6c757d;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background: white;
    margin: 5% auto;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #002b5c;
}

.close {
    font-size: 24px;
    cursor: pointer;
    color: #999;
}

.close:hover {
    color: #333;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-family: inherit;
}

.form-group textarea {
    resize: vertical;
}

/* Buttons */
.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-sm { padding: 6px 12px; font-size: 14px; }
.btn-lg { padding: 12px 24px; font-size: 16px; }

.btn-primary { background: #007bff; color: white; }
.btn-success { background: #28a745; color: white; }
.btn-danger { background: #dc3545; color: white; }
.btn-secondary { background: #6c757d; color: white; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 768px) {
    .review-header,
    .review-content,
    .review-actions {
        margin-left: 80px;
    }
    
    .info-grid,
    .documents-grid {
        grid-template-columns: 1fr;
    }
    
    .application-header {
        flex-direction: column;
        gap: 15px;
    }
    
    .info-row {
        grid-template-columns: 1fr;
        gap: 5px;
    }
}

/* Sidebar collapsed adjustments handled by uniform sidebar */
</style>
@endpush

@push('scripts')
<script>
let currentDocumentType = null;

// Tab functionality with smooth animations
function showTab(tabName) {
    // Get current active tab
    const currentTab = document.querySelector('.tab-content.active');
    
    // Fade out current tab
    if (currentTab) {
        currentTab.style.opacity = '0';
        currentTab.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
                content.style.opacity = '';
                content.style.transform = '';
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab content
            const selectedTab = document.getElementById(tabName);
            selectedTab.classList.add('active');
            
            // Trigger reflow for animation
            selectedTab.offsetHeight;
            
            // Fade in new tab
            selectedTab.style.opacity = '0';
            selectedTab.style.transform = 'translateY(10px)';
            requestAnimationFrame(() => {
                selectedTab.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                selectedTab.style.opacity = '1';
                selectedTab.style.transform = 'translateY(0)';
            });
            
            // Add active class to clicked tab button
            event.target.classList.add('active');
        }, 200);
    } else {
        // First time load - no animation needed
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.getElementById(tabName).classList.add('active');
        event.target.classList.add('active');
    }
}

// Priority update
function updatePriority(applicationId) {
    const priority = document.getElementById('prioritySelect').value;
    
    fetch(`/sas/approvals/${applicationId}/priority`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ priority: priority })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Priority updated successfully!');
        } else {
            showNotification('error', 'Error updating priority');
        }
    });
}

// Document review
function reviewDocument(documentType, documentTitle) {
    currentDocumentType = documentType;
    document.getElementById('modalTitle').textContent = `Review: ${documentTitle}`;
    document.getElementById('documentReviewModal').style.display = 'block';
}

function closeDocumentModal() {
    document.getElementById('documentReviewModal').style.display = 'none';
    currentDocumentType = null;
    document.getElementById('documentReviewForm').reset();
}

// Handle document review form
document.getElementById('documentReviewForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentDocumentType) return;
    
    const formData = new FormData(this);
    const data = {
        document_type: currentDocumentType,
        status: formData.get('status'),
        comments: formData.get('comments')
    };
    
    fetch(`/sas/approvals/{{ $application->id }}/document-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Document review saved successfully!');
            closeDocumentModal();
            location.reload(); // Reload to show updated status
        } else {
            showNotification('error', 'Error saving document review');
        }
    });
});

// Notes functionality
document.getElementById('notesForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const notes = document.getElementById('notesTextarea').value;
    if (!notes.trim()) return;
    
    fetch(`/sas/approvals/{{ $application->id }}/notes`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Note added successfully!');
            document.getElementById('notesTextarea').value = '';
            location.reload(); // Reload to show updated notes
        } else {
            showNotification('error', 'Error adding note');
        }
    });
});

// SAS Recommending Approval - Forward to Campus Director
function sasRecommendApproval() {
    // Show custom modal with smooth animation
    const modal = document.getElementById('sasRecommendModal');
    modal.style.display = 'block';
    modal.classList.remove('closing');
    // Prevent body scroll when modal is open
    document.body.style.overflow = 'hidden';
}

function closeSasRecommendModal() {
    // Close modal with smooth animation
    const modal = document.getElementById('sasRecommendModal');
    modal.classList.add('closing');
    setTimeout(() => {
        modal.style.display = 'none';
        modal.classList.remove('closing');
        // Restore body scroll
        document.body.style.overflow = '';
    }, 300);
}

function confirmSasRecommendApproval() {
    // Close the modal
    closeSasRecommendModal();
    
    // Show loading state
    showNotification('info', 'Processing recommending approval...');
    
    fetch(`/admin/applications/{{ $application->id }}/recommend-approval`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ comments: '' })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', '✅ SAS Recommending Approval Complete! Application forwarded to College Dean for endorsement.');
            setTimeout(() => {
                location.reload(); // Reload to show updated status
            }, 2000);
        } else {
            showNotification('error', 'Error: ' + (data.message || 'Failed to process recommending approval'));
        }
    })
    .catch(error => {
        console.error('SAS Recommending Approval error:', error);
        showNotification('error', 'Network error occurred. Please try again.');
    });
}

function rejectApplication() {
    const comments = prompt('Please provide a reason for rejection (required):');
    
    if (!comments || !comments.trim()) {
        showNotification('error', 'Rejection reason is required');
        return;
    }
    
    fetch(`/sas/approvals/{{ $application->id }}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ comments: comments })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Application rejected successfully!');
            setTimeout(() => {
                window.location.href = '{{ route("sas.approvals.index") }}';
            }, 2000);
        } else {
            showNotification('error', 'Error rejecting application');
        }
    });
}

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    const iconMap = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    const bgMap = {
        success: '#28a745',
        error: '#dc3545',
        warning: '#ffc107',
        info: '#17a2b8'
    };
    
    const icon = iconMap[type] || iconMap.info;
    const bg = bgMap[type] || bgMap.info;
    
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${icon}"></i>
            <span>${message}</span>
        </div>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        background: ${bg};
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            if (notification.parentNode) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 4000);
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
        currentDocumentType = null;
    }
}

// Menu toggle functionality handled by uniform sidebar

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
    @keyframes scaleIn {
        from { 
            transform: scale(0.7) translateY(-20px); 
            opacity: 0; 
        }
        to { 
            transform: scale(1) translateY(0); 
            opacity: 1; 
        }
    }
    @keyframes scaleOut {
        from { 
            transform: scale(1) translateY(0); 
            opacity: 1; 
        }
        to { 
            transform: scale(0.7) translateY(-20px); 
            opacity: 0; 
        }
    }
    @keyframes slideInLeft {
        from { 
            transform: translateX(-30px); 
            opacity: 0; 
        }
        to { 
            transform: translateX(0); 
            opacity: 1; 
        }
    }
    @keyframes fadeInUp {
        from { 
            opacity: 0;
            transform: translateY(20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    .phase1-modal {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        background-color: rgba(0, 0, 0, 0.5) !important;
        animation: fadeIn 0.3s ease;
    }
    .phase1-modal.closing {
        animation: fadeOut 0.3s ease;
    }
    .phase1-modal-content {
        animation: scaleIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        border-radius: 12px;
        overflow: hidden;
    }
    .phase1-modal.closing .phase1-modal-content {
        animation: scaleOut 0.3s ease;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    .btn:active {
        transform: translateY(0);
    }
    .document-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .document-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }
    .status-badge {
        transition: all 0.2s ease;
    }
    .status-badge:hover {
        transform: scale(1.05);
    }
`;
document.head.appendChild(style);

// Preview helper for SAS page
async function openPreview(url, title) {
    const modal = document.getElementById('documentPreviewModal');
    const body = document.getElementById('documentPreviewBody');
    const titleEl = document.getElementById('documentPreviewTitle');
    const downloadEl = document.getElementById('documentPreviewDownload');

    titleEl.textContent = title || 'Document Preview';
    body.innerHTML = '<div class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Loading preview...</div>';
    downloadEl.setAttribute('href', url.replace('?inline=1',''));

    try {
        const resp = await fetch(url, { credentials: 'same-origin' });
        if (!resp.ok) {
            const txt = await resp.text().catch(() => 'Document not available');
            body.innerHTML = `<div class="alert alert-warning">${txt}</div>`;
            modal.style.display = 'block';
            return;
        }

        const contentType = resp.headers.get('Content-Type') || '';
        const blob = await resp.blob();
        const objUrl = URL.createObjectURL(blob);

        // store for cleanup
        modal._previewObjectUrl = objUrl;

        let html = '';
        if (contentType.includes('pdf') || url.toLowerCase().endsWith('.pdf')) {
            html = `<iframe src="${objUrl}" style="width:100%;height:80vh;border:0;" allowfullscreen></iframe>`;
        } else if (contentType.startsWith('image/') || /\.(png|jpe?g|gif|bmp|webp)$/i.test(url)) {
            html = `<div style="text-align:center"><img src="${objUrl}" alt="${title}" style="max-width:100%;height:auto;" /></div>`;
        } else {
            html = `<iframe src="${objUrl}" style="width:100%;height:80vh;border:0;" allowfullscreen></iframe>`;
        }

        body.innerHTML = html;
        modal.style.display = 'block';

    } catch (err) {
        console.error('Preview load error', err);
        body.innerHTML = '<div class="alert alert-danger">Failed to load preview. Try downloading the file.</div>';
        modal.style.display = 'block';
    }
}

function closePreview() {
    const modal = document.getElementById('documentPreviewModal');
    const body = document.getElementById('documentPreviewBody');
    const titleEl = document.getElementById('documentPreviewTitle');
    const downloadEl = document.getElementById('documentPreviewDownload');

    // cleanup blob url if any
    if (modal._previewObjectUrl) {
        try { URL.revokeObjectURL(modal._previewObjectUrl); } catch(e) {}
        modal._previewObjectUrl = null;
    }

    body.innerHTML = '<div class="text-center text-muted">Preview closed</div>';
    titleEl.textContent = 'Document Preview';
    downloadEl.setAttribute('href', '#');
    modal.style.display = 'none';
}
</script>
@endpush
@endsection