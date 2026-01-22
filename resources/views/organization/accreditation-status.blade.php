@extends('layouts.app')

@section('title', 'Accreditation Status')

@section('content')
<div class="accreditation-status-page">
    <div class="container">
        <div class="status-header">
            @if(isset($organization->logo_path) && $organization->logo_path)
                <img src="{{ asset('storage/' . $organization->logo_path) }}" alt="{{ $organization->organization_name ?? 'Organization' }} Logo" class="org-logo">
            @endif
            <h1>{{ $organization->organization_name ?? 'Organization' }}</h1>
            <p class="org-abbrev">{{ $organization->abbreviation ?? '' }}</p>
        </div>

        <div class="status-timeline">
            <h2>Application Status Timeline</h2>
            
            <!-- SAS Approval -->
            <div class="stage-card {{ ($organization->sas_approval_status ?? 'pending') === 'approved' ? 'approved' : (($organization->sas_approval_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}">
                <div class="stage-icon">
                    @if(($organization->sas_approval_status ?? 'pending') === 'approved')
                        <i class="fas fa-check-circle"></i>
                    @elseif(($organization->sas_approval_status ?? 'pending') === 'rejected')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-clock"></i>
                    @endif
                </div>
                <div class="stage-content">
                    <h3>SAS Approval</h3>
                    <p class="stage-status">
                        Status: <strong>{{ ucfirst($organization->sas_approval_status ?? 'pending') }}</strong>
                    </p>
                    @if($organization->sas_reviewed_at)
                        <p class="stage-date">Reviewed: {{ \Carbon\Carbon::parse($organization->sas_reviewed_at)->format('F d, Y') }}</p>
                    @endif
                    @if($organization->sas_reviewed_by)
                        <p class="stage-reviewer">Reviewed by: {{ $organization->sas_reviewed_by }}</p>
                    @endif
                    @if($organization->sas_notes)
                        <p class="stage-notes">Notes: {{ $organization->sas_notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Campus Director Final Approval -->
            <div class="stage-card {{ ($organization->cd_approval_status ?? 'pending') === 'approved' ? 'approved' : (($organization->cd_approval_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}">
                <div class="stage-icon">
                    @if(($organization->cd_approval_status ?? 'pending') === 'approved')
                        <i class="fas fa-check-circle"></i>
                    @elseif(($organization->cd_approval_status ?? 'pending') === 'rejected')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-clock"></i>
                    @endif
                </div>
                <div class="stage-content">
                    <h3>Campus Director Final Approval</h3>
                    <p class="stage-status">
                        Status: <strong>{{ ucfirst($organization->cd_approval_status ?? 'pending') }}</strong>
                    </p>
                    @if($organization->cd_reviewed_at)
                        <p class="stage-date">Reviewed: {{ \Carbon\Carbon::parse($organization->cd_reviewed_at)->format('F d, Y') }}</p>
                    @endif
                    @if($organization->cd_reviewed_by)
                        <p class="stage-reviewer">Reviewed by: {{ $organization->cd_reviewed_by }}</p>
                    @endif
                    @if($organization->cd_notes)
                        <p class="stage-notes">Notes: {{ $organization->cd_notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Final Status -->
            <div class="stage-card {{ ($organization->status ?? 'pending') === 'approved' || ($organization->final_status ?? '') === 'approved' ? 'approved' : 'pending' }}">
                <div class="stage-icon">
                    @if(($organization->status ?? 'pending') === 'approved' || ($organization->final_status ?? '') === 'approved')
                        <i class="fas fa-certificate"></i>
                    @else
                        <i class="fas fa-hourglass-half"></i>
                    @endif
                </div>
                <div class="stage-content">
                    <h3>Final Accreditation Status</h3>
                    <p class="stage-status">
                        Status: <strong>{{ ucfirst($organization->status ?? $organization->final_status ?? 'pending') }}</strong>
                    </p>
                    @if(($organization->status ?? 'pending') === 'approved' || ($organization->final_status ?? '') === 'approved')
                        <p class="success-message">
                            <i class="fas fa-check"></i> Your organization has been accredited!
                        </p>
                        @if($organization->final_approved_at)
                            <p class="stage-date">Approved: {{ \Carbon\Carbon::parse($organization->final_approved_at)->format('F d, Y') }}</p>
                        @endif
                    @else
                        <p class="info-message">
                            <i class="fas fa-info-circle"></i> Your application is being processed.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('logout') }}" class="btn btn-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
</div>

<style>
.accreditation-status-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 20px;
}

.container {
    max-width: 900px;
    margin: 0 auto;
}

.status-header {
    text-align: center;
    color: white;
    margin-bottom: 40px;
}

.org-logo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.status-header h1 {
    font-size: 2.5rem;
    margin: 10px 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.org-abbrev {
    font-size: 1.2rem;
    opacity: 0.9;
}

.status-timeline {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.status-timeline h2 {
    margin-bottom: 30px;
    color: #333;
    text-align: center;
}

.stage-card {
    display: flex;
    gap: 20px;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 10px;
    border-left: 5px solid #ddd;
    background: #f8f9fa;
}

.stage-card.pending {
    border-left-color: #ffc107;
    background: #fff9e6;
}

.stage-card.approved {
    border-left-color: #28a745;
    background: #e8f5e9;
}

.stage-card.rejected {
    border-left-color: #dc3545;
    background: #ffebee;
}

.stage-icon {
    font-size: 2.5rem;
    min-width: 60px;
    text-align: center;
}

.stage-card.pending .stage-icon {
    color: #ffc107;
}

.stage-card.approved .stage-icon {
    color: #28a745;
}

.stage-card.rejected .stage-icon {
    color: #dc3545;
}

.stage-content {
    flex: 1;
}

.stage-content h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 1.3rem;
}

.stage-status {
    margin: 5px 0;
    font-size: 1rem;
}

.stage-date, .stage-reviewer {
    margin: 5px 0;
    color: #666;
    font-size: 0.9rem;
}

.stage-notes {
    margin: 10px 0 0 0;
    padding: 10px;
    background: rgba(255,255,255,0.7);
    border-radius: 5px;
    font-size: 0.9rem;
    font-style: italic;
}

.success-message, .info-message {
    margin: 15px 0;
    padding: 15px;
    border-radius: 5px;
    font-weight: 500;
}

.success-message {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.info-message {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.action-buttons {
    text-align: center;
}

.btn {
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-secondary {
    background: white;
    color: #667eea;
    border: 2px solid white;
}

.btn-secondary:hover {
    background: rgba(255,255,255,0.9);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
</style>
@endsection
