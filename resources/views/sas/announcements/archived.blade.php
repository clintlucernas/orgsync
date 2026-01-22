@extends('layouts.dashboard')

@section('title', 'Archived Announcements | OrgSync+ SAS Admin')
@section('dashboard-title', 'Archived Announcements')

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
            <h2><i class="fas fa-archive"></i> Archived Announcements</h2>
            <div>
                <a href="{{ route('sas.announcements.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Back to Announcements
                </a>
            </div>
        </div>
    </div>

    <!-- Archived Table -->
    <div class="table-section">
        <div class="table-responsive">
            <table id="archivedTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Audience</th>
                        <th>Views</th>
                        <th>Created By</th>
                        <th>Archived At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <i class="fas fa-archive fa-2x mb-2"></i>
                            <p>No archived announcements found</p>
                        </td>
                    </tr>
                </tbody>
            </table>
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
    margin-bottom: 0;
}

.page-header h2 {
    color: #002766;
    margin: 0;
    font-weight: bold;
}

.table-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

#archivedTable {
    width: 100% !important;
}

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
</style>
@endpush
