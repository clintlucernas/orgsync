@extends('layouts.app')@extends('layouts.app')@extends('layouts.app')



@section('title', 'Organizations Management | SAS Dashboard')



@push('styles')@section('title', 'Organizations Management | SAS Dashboard')@section('title', 'Organizations Management | SAS Dashboard')

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>@push('styles')@push('styles')

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"><link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

body {

    font-family: 'Inter', sans-serif;<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet"><link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    position: relative;

    min-height: 100vh;<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    margin: 0;

    color: #2a2a2a;<style><style>

    background: url('{{ asset('images/CTU_BG.jpg') }}') no-repeat center center fixed;

    background-size: cover;@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    line-height: 1.5;

}



body::before {body {body {

    content: "";

    position: absolute;    font-family: 'Inter', sans-serif;    font-family: 'Inter', sans-serif;

    top: 0; left: 0; width: 100%; height: 100%;

    background: rgba(181, 199, 239, 0.55);    position: relative;    position: relative;

    z-index: 0;

}    min-height: 100vh;    min-height: 100vh;



.container-fluid {    margin: 0;    margin: 0;

    position: relative;

    z-index: 1;    color: #2a2a2a;    color: #2a2a2a;

}

    background: url('{{ asset('images/CTU_BG.jpg') }}') no-repeat center center fixed;    background: url('{{ asset('images/CTU_BG.jpg') }}') no-repeat center center fixed;

.page-header {

    background: rgba(255, 255, 255, 0.95);    background-size: cover;    background-size: cover;

    backdrop-filter: blur(10px);

    border-radius: 15px;    line-height: 1.5;    line-height: 1.5;

    padding: 2rem;

    margin-bottom: 2rem;}}

    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);

}



.page-header h1 {body::before {body::before {

    color: #2c5282;

    font-weight: 700;    content: "";    content: "";

    margin: 0;

    display: flex;    position: absolute;    position: absolute;

    align-items: center;

    gap: 15px;    top: 0; left: 0; width: 100%; height: 100%;    top: 0; left: 0; width: 100%; height: 100%;

}

    background: rgba(181, 199, 239, 0.55);    background: rgba(181, 199, 239, 0.55);

.stats-container {

    margin-bottom: 2rem;    z-index: 0;    z-index: 0;

}

}}

.stat-card {

    background: rgba(255, 255, 255, 0.9);

    backdrop-filter: blur(10px);

    border-radius: 12px;.container-fluid {.page-header {

    padding: 1.5rem;

    text-align: center;    position: relative;    background: rgba(255, 255, 255, 0.95);

    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);

    transition: transform 0.3s ease, box-shadow 0.3s ease;    z-index: 1;    backdrop-filter: blur(10px);

    border: 1px solid rgba(255, 255, 255, 0.2);

}}    border-radius: 15px;



.stat-card:hover {    padding: 2rem;

    transform: translateY(-5px);

    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);.page-header {    margin-bottom: 2rem;

}

    background: rgba(255, 255, 255, 0.95);    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);

.stat-number {

    font-size: 2.5rem;    backdrop-filter: blur(10px);}

    font-weight: 700;

    color: #2c5282;    border-radius: 15px;

    margin-bottom: 0.5rem;

}    padding: 2rem;.page-header h1 {



.stat-label {    margin-bottom: 2rem;    color: #2c5282;

    color: #666;

    font-size: 0.9rem;    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);

    font-weight: 500;

    text-transform: uppercase;}        font-weight: 700;}

    letter-spacing: 0.5px;

}



.main-card {.page-header h1 {        margin-bottom: 0.5rem;

    background: rgba(255, 255, 255, 0.95);

    backdrop-filter: blur(10px);    color: #2c5282;

    border-radius: 15px;

    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);    font-weight: 700;    }.container {

    border: 1px solid rgba(255, 255, 255, 0.2);

    overflow: hidden;    margin: 0;

}

    display: flex;  position: relative;

.card-header {

    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);    align-items: center;

    color: white;

    padding: 1.5rem 2rem;    gap: 15px;    .page-header p {  z-index: 1;

    border: none;

    display: flex;}

    justify-content: space-between;

    align-items: center;        color: #6c757d;  max-width: 1150px;

}

.stats-container {

.card-body {

    padding: 2rem;    margin-bottom: 2rem;        margin-bottom: 0;  margin: 48px auto;

}

}

.control-panel {

    display: flex;    }  background: #fff;

    gap: 1rem;

    flex-wrap: wrap;.stat-card {

    align-items: center;

}    background: rgba(255, 255, 255, 0.9);  border-radius: 20px;



.control-btn {    backdrop-filter: blur(10px);

    padding: 8px 16px;

    border-radius: 8px;    border-radius: 12px;    .stats-container {  box-shadow: 0 6px 24px rgba(0,0,0,0.1);

    border: none;

    color: #fff;    padding: 1.5rem;

    background: #0056b3;

    transition: background 0.2s;    text-align: center;        margin-bottom: 2rem;  overflow: hidden;

    text-decoration: none;

    font-size: 0.875rem;    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);

}

    transition: transform 0.3s ease, box-shadow 0.3s ease;    }  padding-bottom: 24px;

.control-btn:hover {

    background: #004085;    border: 1px solid rgba(255, 255, 255, 0.2);

    color: #fff;

}}}



.table-responsive {

    margin-top: 1rem;

}.stat-card:hover {    .stat-card {



.table {    transform: translateY(-5px);

    background: rgba(255, 255, 255, 0.9);

    backdrop-filter: blur(5px);    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);        background: rgba(255, 255, 255, 0.95);/* Header (card style like your picture) */

    border-radius: 8px;

    overflow: hidden;}

    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);

}        backdrop-filter: blur(10px);.org-header {



.table thead th {.stat-number {

    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

    color: white;    font-size: 2.5rem;        border-radius: 15px;  background: linear-gradient(135deg, #ff7a00, #ff9800);

    border: none;

    font-weight: 600;    font-weight: 700;

    padding: 1rem;

    text-transform: uppercase;    color: #2c5282;        padding: 1.5rem;  color: white;

    font-size: 0.8rem;

    letter-spacing: 0.5px;    margin-bottom: 0.5rem;

}

}        text-align: center;  padding: 24px 32px;

.table tbody td {

    padding: 1rem;

    border-color: rgba(0, 0, 0, 0.05);

    vertical-align: middle;.stat-label {        border: none;  font-size: 1.8rem;

}

    color: #666;

.table tbody tr:hover {

    background: rgba(102, 126, 234, 0.05);    font-size: 0.9rem;        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);  font-weight: 700;

}

    font-weight: 500;

.btn {

    border-radius: 6px;    text-transform: uppercase;        transition: transform 0.3s ease, box-shadow 0.3s ease;  display: flex;

    font-weight: 500;

    transition: all 0.3s ease;    letter-spacing: 0.5px;

}

}    }  align-items: center;

.badge {

    font-size: 0.75rem;

    padding: 0.4rem 0.8rem;

    border-radius: 20px;.main-card {  gap: 18px;

    font-weight: 600;

}    background: rgba(255, 255, 255, 0.95);



.alert {    backdrop-filter: blur(10px);    .stat-card:hover {  letter-spacing: 0.5px;

    border-radius: 10px;

    border: none;    border-radius: 15px;

    backdrop-filter: blur(10px);

}    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);        transform: translateY(-5px);  border-radius: 16px;



.modal-content {    border: 1px solid rgba(255, 255, 255, 0.2);

    border-radius: 15px;

    border: none;    overflow: hidden;        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);  margin-bottom: 28px;

    backdrop-filter: blur(20px);

    background: rgba(255, 255, 255, 0.95);}

}

    }  justify-content: space-between;

.modal-header {

    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);.card-header {

    color: white;

    border-radius: 15px 15px 0 0;    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);  box-shadow: 0 4px 12px rgba(0,0,0,0.1);

}

    color: white;

.org-card {

    background: white;    padding: 1.5rem 2rem;    .stat-card .stat-number {}

    border-radius: 12px;

    padding: 1rem;    border: none;

    margin-bottom: 1rem;

    box-shadow: 0 2px 8px rgba(0,0,0,0.1);    display: flex;        font-size: 2rem;

    transition: transform 0.2s ease;

}    justify-content: space-between;



.org-card:hover {    align-items: center;        font-weight: 700;.org-header .title {

    transform: translateY(-2px);

    box-shadow: 0 4px 12px rgba(0,0,0,0.15);}

}

        color: #2c5282;  flex: 1;

.org-logo {

    width: 50px;.card-body {

    height: 50px;

    border-radius: 8px;    padding: 2rem;        margin-bottom: 0.5rem;  text-align: center;

    object-fit: cover;

}}



.org-name {    }  font-size: 1.6rem;

    font-weight: 600;

    color: #2c5282;.control-panel {

}

    display: flex;}

.org-status {

    padding: 4px 12px;    gap: 1rem;

    border-radius: 20px;

    font-size: 0.75rem;    flex-wrap: wrap;    .stat-card .stat-label {

    font-weight: 600;

}    align-items: center;



.org-status.active {}        color: #6c757d;.org-header button {

    background: #d4edda;

    color: #155724;

}

.control-btn {        font-weight: 500;  background:#142c6e; 

.org-status.inactive {

    background: #f8d7da;    padding: 8px 16px;

    color: #721c24;

}    border-radius: 8px;    }  border:none; 

</style>

@endpush    border: none;



@section('content')    color: #fff;  border-radius:50%; 

<div class="container-fluid py-4">

    <!-- Page Header -->    background: #0056b3;

    <div class="page-header">

        <div class="d-flex justify-content-between align-items-center">    transition: background 0.2s;    .main-card {  width:54px; 

            <div>

                <h1>    text-decoration: none;

                    <i class="fas fa-building text-primary"></i>

                    Organizations Management    font-size: 0.875rem;        background: rgba(255, 255, 255, 0.95);  height:54px; 

                </h1>

                <p class="mb-0 text-muted">Manage student organizations and applications</p>}

            </div>

            <a href="{{ route('dashboard.admin') }}" class="btn btn-outline-primary">        backdrop-filter: blur(10px);  display:flex; 

                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard

            </a>.control-btn:hover {

        </div>

    </div>    background: #004085;        border-radius: 15px;  align-items:center; 



    <!-- Statistics Cards -->    color: #fff;

    <div class="stats-container">

        <div class="row g-4">}        border: none;  justify-content:center; 

            <div class="col-md-3">

                <div class="stat-card">

                    <div class="stat-number" id="totalOrgs">{{ $organizations->count() }}</div>

                    <div class="stat-label">Total Organizations</div>.table-responsive {        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);  box-shadow:0 3px 8px rgba(20,44,110,0.15); 

                </div>

            </div>    margin-top: 1rem;

            <div class="col-md-3">

                <div class="stat-card">}    }  cursor:pointer;

                    <div class="stat-number" id="activeOrgs">{{ $organizations->where('orgs_status', true)->count() }}</div>

                    <div class="stat-label">Active Organizations</div>

                </div>

            </div>.table {  transition: all 0.2s ease-in-out;

            <div class="col-md-3">

                <div class="stat-card">    background: rgba(255, 255, 255, 0.9);

                    <div class="stat-number" id="pendingOrgs">{{ $pendingApplications->count() }}</div>

                    <div class="stat-label">Pending Applications</div>    backdrop-filter: blur(5px);    .card-header {}

                </div>

            </div>    border-radius: 8px;

            <div class="col-md-3">

                <div class="stat-card">    overflow: hidden;        background: linear-gradient(135deg, #2c5282, #38a169);

                    <div class="stat-number" id="inactiveOrgs">{{ $organizations->where('orgs_status', false)->count() }}</div>

                    <div class="stat-label">Inactive</div>    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);

                </div>

            </div>}        color: white;.org-header button:hover {

        </div>

    </div>



    <!-- Success/Error Messages -->.table thead th {        border-radius: 15px 15px 0 0 !important;  background:#0d1f4a;

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            <i class="fas fa-check-circle me-2"></i>

            {{ session('success') }}    color: white;        padding: 1.5rem;  transform: scale(1.05);

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>    border: none;

    @endif

    font-weight: 600;        border: none;}

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show" role="alert">    padding: 1rem;

            <i class="fas fa-exclamation-circle me-2"></i>

            {{ session('error') }}    text-transform: uppercase;    }

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>    font-size: 0.8rem;

    @endif

    letter-spacing: 0.5px;/* Controls */

    <!-- Main Content -->

    <div class="main-card">}

        <div class="card-header">

            <h4 class="mb-0">    .card-header h5 {.controls {

                <i class="fas fa-list me-2"></i>

                Organizations List.table tbody td {

            </h4>

            <div class="control-panel">    padding: 1rem;        margin: 0;  margin: 18px 28px;

                <button class="control-btn" onclick="refreshTable()">

                    <i class="fas fa-sync-alt me-1"></i> Refresh    border-color: rgba(0, 0, 0, 0.05);

                </button>

                <button class="control-btn" onclick="exportData()">    vertical-align: middle;        font-weight: 600;  display: flex;

                    <i class="fas fa-download me-1"></i> Export

                </button>}

            </div>

        </div>    }  gap: 14px;

        <div class="card-body">

            <!-- Organizations Display -->.table tbody tr:hover {

            <div class="row">

                @forelse($organizations as $org)    background: rgba(102, 126, 234, 0.05);  align-items: center;

                    <div class="col-md-6 col-lg-4 mb-3">

                        <div class="org-card">}

                            <div class="d-flex align-items-center">

                                <img src="{{ $org->logo_path ? asset('storage/organization_logos/' . $org->logo_path) : asset('images/default_logo.png') }}"     .table-container {  flex-wrap: wrap;

                                     alt="{{ $org->orgs_name }} logo" class="org-logo me-3">

                                <div class="flex-grow-1">.btn {

                                    <div class="org-name">{{ $org->orgs_name }}</div>

                                    <small class="text-muted">{{ $org->abbreviation ?? 'N/A' }}</small>    border-radius: 6px;        padding: 1.5rem;}

                                </div>

                                <span class="org-status {{ $org->orgs_status ? 'active' : 'inactive' }}">    font-weight: 500;

                                    {{ $org->orgs_status ? 'ACTIVE' : 'INACTIVE' }}

                                </span>    transition: all 0.3s ease;    }

                            </div>

                            <div class="mt-2">}

                                <small class="text-muted">

                                    <i class="fas fa-calendar me-1"></i>input[type="text"],

                                    Founded: {{ $org->orgs_founded_year ?? 'N/A' }}

                                </small>.badge {

                            </div>

                            <div class="mt-2">    font-size: 0.75rem;    .table {select {

                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewOrgDetails('{{ $org->orgs_id }}')">

                                    <i class="fas fa-eye me-1"></i>View    padding: 0.4rem 0.8rem;

                                </button>

                                @if($org->orgs_status)    border-radius: 20px;        background: white;  padding: 10px 14px;

                                    <button class="btn btn-sm btn-outline-warning" onclick="deactivateOrg('{{ $org->orgs_id }}')">

                                        <i class="fas fa-pause me-1"></i>Deactivate    font-weight: 600;

                                    </button>

                                @else}        border-radius: 10px;  font-size: 1rem;

                                    <button class="btn btn-sm btn-outline-success" onclick="activateOrg('{{ $org->orgs_id }}')">

                                        <i class="fas fa-play me-1"></i>Activate

                                    </button>

                                @endif.alert {        overflow: hidden;  border-radius: 8px;

                            </div>

                        </div>    border-radius: 10px;

                    </div>

                @empty    border: none;        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);  border: 1px solid #bbb;

                    <div class="col-12">

                        <div class="text-center py-4">    backdrop-filter: blur(10px);

                            <i class="fas fa-building text-muted" style="font-size: 3rem;"></i>

                            <h4 class="text-muted mt-3">No Organizations Found</h4>}    }  background: #fff;

                            <p class="text-muted">No organizations have been registered yet.</p>

                        </div>

                    </div>

                @endforelse.modal-content {  transition: border 0.2s, box-shadow 0.2s;

            </div>

    border-radius: 15px;

            @if($pendingApplications->count() > 0)

                <!-- Pending Applications Section -->    border: none;    .table thead th {}

                <div class="mt-5">

                    <h5 class="mb-3">    backdrop-filter: blur(20px);

                        <i class="fas fa-clock me-2"></i>

                        Pending Applications ({{ $pendingApplications->count() }})    background: rgba(255, 255, 255, 0.95);        background: #f8f9fa;

                    </h5>

                    <div class="row">}

                        @foreach($pendingApplications as $app)

                            <div class="col-md-6 col-lg-4 mb-3">        border: none;input[type="text"]:focus,

                                <div class="org-card border-warning">

                                    <div class="d-flex align-items-center">.modal-header {

                                        <i class="fas fa-hourglass-half text-warning me-3" style="font-size: 2rem;"></i>

                                        <div class="flex-grow-1">    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);        color: #2c5282;select:focus {

                                            <div class="org-name">{{ $app->organization_name }}</div>

                                            <small class="text-muted">{{ $app->organization_type ?? 'N/A' }}</small>    color: white;

                                        </div>

                                        <span class="badge bg-warning text-dark">PENDING</span>    border-radius: 15px 15px 0 0;        font-weight: 600;  border-color: #ff7a00;

                                    </div>

                                    <div class="mt-2">}

                                        <small class="text-muted">

                                            <i class="fas fa-user me-1"></i></style>        padding: 1rem;  box-shadow: 0 0 0 2px rgba(255,122,0,0.2);

                                            President: {{ $app->president_name ?? 'N/A' }}

                                        </small>@endpush

                                    </div>

                                    <div class="mt-2">    }  outline: none;

                                        <button class="btn btn-sm btn-outline-primary me-1" onclick="viewAppDetails('{{ $app->id }}')">

                                            <i class="fas fa-eye me-1"></i>Review@section('content')

                                        </button>

                                        <button class="btn btn-sm btn-success me-1" onclick="approveApp('{{ $app->id }}')"><div class="container-fluid py-4">}

                                            <i class="fas fa-check me-1"></i>Approve

                                        </button>    <!-- Page Header -->

                                        <button class="btn btn-sm btn-danger" onclick="rejectApp('{{ $app->id }}')">

                                            <i class="fas fa-times me-1"></i>Reject    <div class="page-header">    .table tbody td {

                                        </button>

                                    </div>        <h1>

                                </div>

                            </div>            <i class="fas fa-building text-primary"></i>        padding: 1rem;button {

                        @endforeach

                    </div>            Organizations Management

                </div>

            @endif        </h1>        border-color: #f1f3f4;  cursor: pointer;

        </div>

    </div>        <p class="mb-0 text-muted">Manage student organizations and applications</p>

</div>

    </div>        vertical-align: middle;  font-family: 'Inter', sans-serif;

<!-- Organization Details Modal -->

<div class="modal fade" id="organizationModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">    <!-- Statistics Cards -->    }  font-weight: 600;

            <div class="modal-header">

                <h5 class="modal-title">    <div class="stats-container">

                    <i class="fas fa-building me-2"></i>

                    Organization Details        <div class="row g-4">}

                </h5>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>            <div class="col-md-3">

            </div>

            <div class="modal-body" id="modalContent">                <div class="stat-card">    .table tbody tr:hover {

                <!-- Content will be loaded dynamically -->

            </div>                    <div class="stat-number" id="totalOrgs">{{ $organizations->count() }}</div>

        </div>

    </div>                    <div class="stat-label">Total Organizations</div>        background-color: rgba(44, 82, 130, 0.05);/* Table */

</div>

@endsection                </div>



@push('scripts')            </div>    }.org-table {

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>            <div class="col-md-3">

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>                <div class="stat-card">  width: 95%;

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>                    <div class="stat-number" id="activeOrgs">{{ $organizations->where('status', 'approved')->count() }}</div>



<script>                    <div class="stat-label">Active Organizations</div>    .btn-group .btn {  margin: 0 auto;

$(document).ready(function() {

    // Auto-dismiss alerts after 5 seconds                </div>

    setTimeout(function() {

        $('.alert').fadeOut();            </div>        margin: 0 2px;  border-collapse: separate;

    }, 5000);

});            <div class="col-md-3">



// View organization details                <div class="stat-card">        border-radius: 6px;  border-spacing: 0;

function viewOrgDetails(orgId) {

    $.ajax({                    <div class="stat-number" id="pendingOrgs">{{ $organizations->where('status', 'pending')->count() }}</div>

        url: '{{ route("organizations.show", ":id") }}'.replace(':id', orgId),

        method: 'GET',                    <div class="stat-label">Pending Applications</div>    }  overflow: hidden;

        success: function(response) {

            // Handle the response here - you can redirect or show in modal                </div>

            window.location.href = '{{ route("organizations.show", ":id") }}'.replace(':id', orgId);

        },            </div>}

        error: function() {

            alert('Error loading organization details. Please try again.');            <div class="col-md-3">

        }

    });                <div class="stat-card">    .status-badge {

}

                    <div class="stat-number" id="archivedOrgs">{{ $organizations->where('status', 'archived')->count() }}</div>

// View application details

function viewAppDetails(appId) {                    <div class="stat-label">Archived</div>        padding: 0.25rem 0.75rem;.org-table th {

    alert('Application review feature coming soon!\n\nApplication ID: ' + appId);

}                </div>



// Approve application            </div>        border-radius: 20px;  background: #142c6e;

function approveApp(appId) {

    if (confirm('Are you sure you want to approve this application?')) {        </div>

        alert('Approve functionality coming soon!\n\nApplication ID: ' + appId);

    }    </div>        font-size: 0.8rem;  color: #fff;

}



// Reject application

function rejectApp(appId) {    <!-- Success/Error Messages -->        font-weight: 600;  font-size: 1rem;

    if (confirm('Are you sure you want to reject this application?')) {

        alert('Reject functionality coming soon!\n\nApplication ID: ' + appId);    @if(session('success'))

    }

}        <div class="alert alert-success alert-dismissible fade show" role="alert">    }  font-weight: 600;



// Activate organization            <i class="fas fa-check-circle me-2"></i>

function activateOrg(orgId) {

    if (confirm('Are you sure you want to activate this organization?')) {            {{ session('success') }}  padding: 14px 12px;

        alert('Activate functionality coming soon!\n\nOrganization ID: ' + orgId);

    }            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

}

        </div>    .status-approved {  letter-spacing: 0.5px;

// Deactivate organization

function deactivateOrg(orgId) {    @endif

    if (confirm('Are you sure you want to deactivate this organization?')) {

        alert('Deactivate functionality coming soon!\n\nOrganization ID: ' + orgId);        background: #d4edda;  text-align: left;

    }

}    @if(session('error'))



// Refresh page        <div class="alert alert-danger alert-dismissible fade show" role="alert">        color: #155724;}

function refreshTable() {

    location.reload();            <i class="fas fa-exclamation-circle me-2"></i>

}

            {{ session('error') }}    }

// Export data

function exportData() {            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    alert('Export functionality coming soon!');

}        </div>.org-table th:first-child {



// Show alert function    @endif

function showAlert(type, message) {

    const alertHtml = `    .status-pending {  border-radius: 10px 0 0 0;

        <div class="alert alert-${type} alert-dismissible fade show" role="alert">

            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>    <!-- Main Content -->

            ${message}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>    <div class="main-card">        background: #fff3cd;}

        </div>

    `;        <div class="card-header">

    

    // Remove existing alerts            <h4 class="mb-0">        color: #856404;.org-table th:last-child {

    $('.alert').remove();

                    <i class="fas fa-list me-2"></i>

    // Add new alert at the top of the page

    $('.container-fluid').prepend(alertHtml);                Organizations List    }  border-radius: 0 10px 0 0;

    

    // Auto-dismiss after 5 seconds            </h4>

    setTimeout(function() {

        $('.alert').fadeOut();            <div class="control-panel">  text-align: center;

    }, 5000);

}                <button class="control-btn" onclick="refreshTable()">

</script>

@endpush                    <i class="fas fa-sync-alt me-1"></i> Refresh    .status-archived {}

                </button>

                <button class="control-btn" onclick="exportData()">        background: #f8d7da;

                    <i class="fas fa-download me-1"></i> Export

                </button>        color: #721c24;.org-row {

            </div>

        </div>    }  background: #f7faff;

        <div class="card-body">

            <div class="table-responsive">  transition: background 0.25s, box-shadow 0.25s;

                <table id="organizationsTable" class="table table-hover">

                    <thead>    .status-active {}

                        <tr>

                            <th>Organization Name</th>        background: #d1ecf1;

                            <th>Type</th>

                            <th>President</th>        color: #0c5460;.org-row:hover {

                            <th>Adviser</th>

                            <th>Status</th>
                            <th>Access</th>    }  background: #edf4ff;

                            <th>Actions</th>

                        </tr>  box-shadow: 0 2px 12px rgba(20,44,110,0.08);

                    </thead>

                    <tbody>    /* DataTables Customization */}

                        <!-- Data will be loaded via AJAX -->

                    </tbody>    div.dataTables_wrapper div.dataTables_filter {

                </table>

            </div>        text-align: right;.org-cell {

        </div>

    </div>        margin-bottom: 1rem;  padding: 18px 16px;

</div>

    }  font-size: 1rem;

<!-- Organization Details Modal -->

<div class="modal fade" id="organizationModal" tabindex="-1">  vertical-align: middle;

    <div class="modal-dialog modal-lg">

        <div class="modal-content">    div.dataTables_wrapper div.dataTables_filter input {}

            <div class="modal-header">

                <h5 class="modal-title">        border-radius: 10px;

                    <i class="fas fa-building me-2"></i>

                    Organization Details        border: 1px solid #ddd;.org-cell.org-info {

                </h5>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>        padding: 0.5rem 1rem;  display: flex;

            </div>

            <div class="modal-body" id="modalContent">    }  align-items: center;

                <!-- Content will be loaded dynamically -->

            </div>  gap: 18px;

        </div>

    </div>    div.dataTables_wrapper div.dataTables_length select {}

</div>

@endsection        border-radius: 10px;



@push('scripts')        border: 1px solid #ddd;.org-logo {

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>        padding: 0.25rem 0.5rem;  width: 52px;

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>    }  height: 52px;

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>  border-radius: 50%;



<script>    .dataTables_paginate .paginate_button {  object-fit: cover;

$(document).ready(function() {

    // Initialize DataTable        border-radius: 6px !important;  border: 2px solid #fff;

    var table = $('#organizationsTable').DataTable({

        processing: true,        margin: 0 2px;  box-shadow: 0 2px 6px rgba(0,0,0,0.12);

        serverSide: true,

        ajax: {    }}

            url: '{{ route('sas.organizations.data') }}',

            type: 'GET'

        },

        columns: [    .dt-buttons {.org-name a {

            { data: 'name', name: 'name' },

            { data: 'type', name: 'type' },        margin-bottom: 1rem;  font-weight: 600;

            { data: 'president', name: 'president' },

            { data: 'adviser', name: 'adviser' },    }  color: #142c6e;

            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'access', name: 'access', orderable: false, searchable: false },

            { data: 'actions', name: 'actions', orderable: false, searchable: false }  text-decoration: none;

        ],

        dom: 'Bfrtip',    .dt-button {  font-size: 1.05rem;

        buttons: [

            {        background: linear-gradient(135deg, #2c5282, #38a169) !important;  transition: color 0.2s;

                extend: 'excel',

                text: '<i class="fas fa-file-excel"></i> Excel',        color: white !important;}

                className: 'btn btn-success btn-sm'

            },        border: none !important;

            {

                extend: 'csv',        border-radius: 10px !important;.org-name a:hover {

                text: '<i class="fas fa-file-csv"></i> CSV',

                className: 'btn btn-info btn-sm'        padding: 0.5rem 1rem !important;  color: #ff7a00;

            }

        ],        margin: 0 5px !important;  text-decoration: underline;

        pageLength: 10,

        responsive: true,        font-weight: 500 !important;}

        language: {

            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',        transition: all 0.3s ease !important;

            emptyTable: "No organizations found",

            info: "Showing _START_ to _END_ of _TOTAL_ organizations",    }.org-status-cell {

            infoEmpty: "Showing 0 to 0 of 0 organizations",

            lengthMenu: "Show _MENU_ organizations per page",  text-align: center;

            search: "Search organizations:",

            paginate: {    .dt-button:hover {}

                first: "First",

                last: "Last",        transform: translateY(-2px) !important;

                next: "Next",

                previous: "Previous"        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2) !important;.org-status {

            }

        },    }  display: inline-block;

        drawCallback: function(settings) {

            // Re-initialize tooltips after each draw  font-weight: 600;

            $('[data-bs-toggle="tooltip"]').tooltip();

        }    /* Modal Styles */  color: #fff;

    });

    .modal-content {  background: #10c200;

    // Auto-dismiss alerts after 5 seconds

    setTimeout(function() {        border-radius: 15px;  border-radius: 6px;

        $('.alert').fadeOut();

    }, 5000);        border: none;  padding: 6px 16px;

});

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);  font-size: 0.9rem;

// View organization details

function viewDetails(id, source) {    }  letter-spacing: 0.5px;

    $.ajax({

        url: '{{ route("sas.organizations.details", ":id") }}'.replace(':id', id),  box-shadow: 0 1px 6px rgba(16,194,0,0.12);

        method: 'GET',

        data: { source: source },    .modal-header {  min-width: 100px;

        success: function(response) {

            if (response.success) {        background: linear-gradient(135deg, #2c5282, #38a169);}

                let details = response.data;

                let content = `        color: white;

                    <div class="row">

                        <div class="col-md-6">        border-radius: 15px 15px 0 0;.org-status.inactive {

                            <h6>Basic Information</h6>

                            <table class="table table-borderless">        border: none;  background: #c21d00;

                                <tr><td><strong>Name:</strong></td><td>${details.name}</td></tr>

                                <tr><td><strong>Type:</strong></td><td>${details.type}</td></tr>    }}

                                <tr><td><strong>President:</strong></td><td>${details.president}</td></tr>

                                <tr><td><strong>Adviser:</strong></td><td>${details.adviser}</td></tr>

                                <tr><td><strong>Status:</strong></td><td><span class="badge bg-primary">${details.status}</span></td></tr>

                            </table>    /* Loading Spinner */.org-status.pending {

                        </div>

                        <div class="col-md-6">    .loading-spinner {  background: #ffa500;

                            <h6>Additional Information</h6>

                            <table class="table table-borderless">        display: none;}

                                <tr><td><strong>Created:</strong></td><td>${details.created_at}</td></tr>

                                <tr><td><strong>Updated:</strong></td><td>${details.updated_at}</td></tr>        text-align: center;

                                <tr><td><strong>Description:</strong></td><td>${details.description}</td></tr>

                            </table>        padding: 2rem;/* Buttons */

                        </div>

                    </div>    }.action-btn {

                `;

                $('#modalContent').html(content);  margin-left: 8px;

                $('#organizationModal').modal('show');

            } else {    .spinner-border {  padding: 6px 12px;

                alert('Error loading organization details: ' + response.message);

            }        color: #2c5282;  font-size: 0.9rem;

        },

        error: function() {    }  border-radius: 6px;

            alert('Error loading organization details. Please try again.');

        }  border: none;

    });

}    /* Alert Styles */  transition: all 0.2s;



// Archive organization    .alert {  cursor: pointer;

function archiveOrganization(id, source) {

    if (confirm('Are you sure you want to archive this organization?')) {        border-radius: 10px;}

        $.ajax({

            url: '{{ route("sas.organizations.archive", ":id") }}'.replace(':id', id),        border: none;

            method: 'POST',

            data: {        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);.archive-btn {

                _token: '{{ csrf_token() }}',

                source: source    }  background: #dc3545;

            },

            success: function(response) {  color: #fff;

                if (response.success) {

                    $('#organizationsTable').DataTable().ajax.reload();    .alert-success {}

                    showAlert('success', response.message);

                } else {        background: linear-gradient(135deg, #d4edda, #c3e6cb);

                    showAlert('danger', response.message);

                }        color: #155724;.archive-btn:hover {

            },

            error: function() {    }  background: #c82333;

                showAlert('danger', 'Error archiving organization. Please try again.');

            }}

        });

    }    .alert-danger {

}

        background: linear-gradient(135deg, #f8d7da, #f5c6cb);.approve-btn {

// Unarchive organization

function unarchiveOrganization(id, source) {        color: #721c24;  background: #28a745;

    if (confirm('Are you sure you want to unarchive this organization?')) {

        $.ajax({    }  color: #fff;

            url: '{{ route("sas.organizations.unarchive", ":id") }}'.replace(':id', id),

            method: 'POST',</style>}

            data: {

                _token: '{{ csrf_token() }}',@endpush

                source: source

            },.approve-btn:hover {

            success: function(response) {

                if (response.success) {@section('content')  background: #218838;

                    $('#organizationsTable').DataTable().ajax.reload();

                    showAlert('success', response.message);<div class="container-fluid py-4">}

                } else {

                    showAlert('danger', response.message);    <!-- Page Header -->

                }

            },    <div class="page-header">.reject-btn {

            error: function() {

                showAlert('danger', 'Error unarchiving organization. Please try again.');        <div class="row align-items-center">  background: #6c757d;

            }

        });            <div class="col-md-8">  color: #fff;

    }

}                <h1><i class="fas fa-building me-3"></i>Organizations Management</h1>}



// Refresh table                <p>Manage student organizations, view details, and control access permissions</p>

function refreshTable() {

    $('#organizationsTable').DataTable().ajax.reload();            </div>.reject-btn:hover {

    showAlert('info', 'Table refreshed successfully!');

}            <div class="col-md-4 text-md-end">  background: #5a6268;



// Export data                <div class="d-flex justify-content-end gap-2">}

function exportData() {

    $('#organizationsTable').DataTable().button('.buttons-excel').trigger();                    <button class="btn btn-outline-primary" onclick="refreshTable()">

}

                        <i class="fas fa-sync-alt me-2"></i>Refresh.view-btn {

// Show alert function

function showAlert(type, message) {                    </button>  background: #17a2b8;

    const alertHtml = `

        <div class="alert alert-${type} alert-dismissible fade show" role="alert">                    <button class="btn btn-primary" onclick="exportData()">  color: #fff;

            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>

            ${message}                        <i class="fas fa-download me-2"></i>Export}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>                    </button>

    `;

                    </div>.view-btn:hover {

    // Remove existing alerts

    $('.alert').remove();            </div>  background: #138496;

    

    // Add new alert at the top of the page        </div>}

    $('.container-fluid').prepend(alertHtml);

        </div>

    // Auto-dismiss after 5 seconds

    setTimeout(function() {.control-btn {

        $('.alert').fadeOut();

    }, 5000);    <!-- Statistics Cards -->  padding: 8px 18px;

}

</script>    <div class="stats-container">  font-size: 0.95rem;

@endpush
        <div class="row g-4">  border-radius: 8px;

            <div class="col-md-3">  background: #142c6e;

                <div class="stat-card">  color: #fff;

                    <div class="stat-number" id="totalOrgs">{{ $organizations->count() }}</div>  border: none;

                    <div class="stat-label">Total Organizations</div>  transition: background 0.2s;

                </div>}

            </div>

            <div class="col-md-3">.control-btn:hover {

                <div class="stat-card">  background: #0d1f4a;

                    <div class="stat-number" id="activeOrgs">{{ $organizations->where('status', 'approved')->count() }}</div>}

                    <div class="stat-label">Active Organizations</div>

                </div>/* Tabs */

            </div>.tabs {

            <div class="col-md-3">  display: flex;

                <div class="stat-card">  margin: 20px 28px 0 28px;

                    <div class="stat-number" id="pendingOrgs">{{ $pendingApplications->count() }}</div>  border-bottom: 2px solid #eee;

                    <div class="stat-label">Pending Applications</div>}

                </div>

            </div>.tab {

            <div class="col-md-3">  padding: 12px 24px;

                <div class="stat-card">  background: none;

                    <div class="stat-number" id="archivedOrgs">{{ $organizations->where('status', 'archived')->count() }}</div>  border: none;

                    <div class="stat-label">Archived Organizations</div>  font-size: 1rem;

                </div>  font-weight: 600;

            </div>  color: #666;

        </div>  cursor: pointer;

    </div>  border-bottom: 3px solid transparent;

  transition: all 0.2s;

    <!-- Alert Messages -->}

    <div id="alertContainer"></div>

.tab.active {

    <!-- Main Organizations Table -->  color: #142c6e;

    <div class="main-card">  border-bottom-color: #ff7a00;

        <div class="card-header">}

            <h5><i class="fas fa-table me-2"></i>Organizations Directory</h5>

        </div>.tab:hover {

        <div class="table-container">  color: #142c6e;

            <div class="loading-spinner" id="loadingSpinner">}

                <div class="spinner-border" role="status">

                    <span class="visually-hidden">Loading...</span>.tab-content {

                </div>  display: none;

                <p class="mt-2">Loading organizations data...</p>}

            </div>

            .tab-content.active {

            <table id="organizationsTable" class="table table-striped table-hover" style="width:100%">  display: block;

                <thead>}

                    <tr>

                        <th>ID</th>/* Modal */

                        <th>Organization Name</th>.modal {

                        <th>Abbreviation</th>  display: none;

                        <th>President</th>  position: fixed;

                        <th>Email</th>  top: 0; left: 0; 

                        <th>Status</th>  width: 100%; 

                        <th>Created Date</th>  height: 100%;

                        <th>Actions</th>  background: rgba(0,0,0,0.35);

                    </tr>  z-index: 99;

                </thead>  align-items: center;

                <tbody>  justify-content: center;

                    <!-- Data will be loaded via AJAX -->}

                </tbody>

            </table>.modal.show {

        </div>  display: flex;

    </div>}

</div>

.modal-content {

<!-- Organization Details Modal -->  background: #fff;

<div class="modal fade" id="organizationModal" tabindex="-1" aria-labelledby="organizationModalLabel" aria-hidden="true">  border-radius: 14px;

    <div class="modal-dialog modal-lg">  box-shadow: 0 4px 18px rgba(0,0,0,0.2);

        <div class="modal-content">  padding: 28px 34px;

            <div class="modal-header">  min-width: 340px;

                <h5 class="modal-title" id="organizationModalLabel">  max-width: 90vw;

                    <i class="fas fa-university me-2"></i>Organization Details  max-height: 80vh;

                </h5>  overflow-y: auto;

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>}

            </div>

            <div class="modal-body" id="organizationModalBody">.modal h2 {

                <!-- Organization details will be loaded here -->  margin-top: 0;

            </div>  margin-bottom: 18px;

            <div class="modal-footer">  color: #142c6e;

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  font-size: 1.25rem;

            </div>}

        </div>

    </div>.modal ul {

</div>  list-style: none;

  padding: 0;

<!-- Confirmation Modal -->  margin: 0 0 18px 0;

<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">}

    <div class="modal-dialog">

        <div class="modal-content">.modal ul li {

            <div class="modal-header">  margin-bottom: 15px;

                <h5 class="modal-title" id="confirmationModalLabel">Confirm Action</h5>  font-size: 1rem;

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>  padding: 12px;

            </div>  background: #f8f9fa;

            <div class="modal-body" id="confirmationModalBody">  border-radius: 8px;

                <!-- Confirmation message will be loaded here -->  display: flex;

            </div>  align-items: center;

            <div class="modal-footer">  justify-content: space-between;

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>}

                <button type="button" class="btn btn-primary" id="confirmActionBtn">Confirm</button>

            </div>.org-info-item {

        </div>  display: flex;

    </div>  align-items: center;

</div>  gap: 12px;

@endsection}



@push('scripts')@media (max-width: 768px) {

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>  .controls {

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>    flex-direction: column;

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>    align-items: stretch;

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>  }

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>  

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>  .controls > * {

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>    width: 100%;

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>  }

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>  

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>  .org-cell.org-info {

    flex-direction: column;

<script>    text-align: center;

let organizationsTable;    gap: 8px;

  }

$(document).ready(function() {  

    initializeDataTable();  .action-btn {

});    margin: 2px;

    font-size: 0.8rem;

function initializeDataTable() {    padding: 4px 8px;

    $('#loadingSpinner').show();  }

    }

    organizationsTable = $('#organizationsTable').DataTable({</style>

        ajax: {@endpush

            url: '/sas/organizations/data',

            type: 'GET',@section('content')

            dataSrc: 'data',<div class="container">

            error: function(xhr, error, thrown) {  <div class="org-header">

                console.error('Error loading data:', error);    <button onclick="history.back()" 

                showAlert('Error loading organizations data. Please refresh the page.', 'danger');      style="background:#142c6e; border:none; border-radius:50%; width:54px; height:54px; 

                $('#loadingSpinner').hide();             display:flex; align-items:center; justify-content:center; 

            }             box-shadow:0 2px 8px rgba(20,44,110,0.08); cursor:pointer;">

        },      <svg width="28" height="28" viewBox="0 0 28 28">

        columns: [        <circle cx="14" cy="14" r="14" fill="none"/>

            { data: 'id' },        <polyline points="18,7 11,14 18,21" 

            { data: 'name' },          style="fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"/>

            { data: 'abbreviation' },      </svg>

            { data: 'president' },    </button>

            { data: 'email' },    <span class="title">ORGANIZATIONS MANAGEMENT</span>

            {   </div>

                data: 'status',

                render: function(data, type, row) {  <!-- Tabs -->

                    const statusClass = getStatusClass(data);  <div class="tabs">

                    return `<span class="status-badge ${statusClass}">${data}</span>`;    <button class="tab active" onclick="showTab('organizations')">Organizations</button>

                }    <button class="tab" onclick="showTab('applications')">Pending Applications</button>

            },  </div>

            { 

                data: 'created_at',  <!-- Organizations Tab -->

                render: function(data, type, row) {  <div id="organizations-tab" class="tab-content active">

                    return new Date(data).toLocaleDateString();    <div class="controls">

                }      <input type="text" id="searchInput" placeholder="Search organization..." style="width:220px;">

            },      <select id="sortSelect">

            {         <option value="name">Sort by Name</option>

                data: 'actions',        <option value="status">Sort by Status</option>

                orderable: false,        <option value="date">Sort by Date</option>

                searchable: false      </select>

            }      <select id="filterSelect">

        ],        <option value="all">All Organizations</option>

        order: [[6, 'desc']], // Order by created_at desc        <option value="active">Active</option>

        pageLength: 25,        <option value="archived">Archived</option>

        responsive: true,      </select>

        processing: true,      <button class="control-btn" onclick="showArchiveModal()">View Archived</button>

        language: {    </div>

            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',

            emptyTable: "No organizations found",    <table class="org-table" id="orgTable">

            zeroRecords: "No matching organizations found"      <thead>

        },        <tr>

        dom: 'Bfrtip',          <th style="width:60%">Organization Name</th>

        buttons: [          <th style="width:20%">Status</th>

            {          <th style="width:20%">Actions</th>

                extend: 'excel',        </tr>

                text: '<i class="fas fa-file-excel me-1"></i> Excel',      </thead>

                className: 'btn btn-success'      <tbody id="orgTableBody">

            },        @foreach($organizations as $org)

            {        <tr class="org-row">

                extend: 'pdf',          <td class="org-cell org-info">

                text: '<i class="fas fa-file-pdf me-1"></i> PDF',            <img src="{{ $org->logo_path ? asset('storage/organization_logos/' . $org->logo_path) : asset('images/default_logo.png') }}" 

                className: 'btn btn-danger'                 alt="logo" class="org-logo">

            },            <div class="org-name">

            {              <a href="#" onclick="viewOrgDetails('{{ $org->orgs_id }}')">

                extend: 'print',                {{ $org->orgs_name }}

                text: '<i class="fas fa-print me-1"></i> Print',              </a>

                className: 'btn btn-info'              <div style="font-size: 0.85rem; color: #666;">{{ $org->abbreviation ?? 'N/A' }}</div>

            }            </div>

        ],          </td>

        initComplete: function() {          <td class="org-cell org-status-cell">

            $('#loadingSpinner').hide();            <span class="org-status {{ (($org->status ?? 'active') === 'active' && $org->orgs_status) ? '' : 'inactive' }}">

        }              {{ $org->orgs_status ? 'ACTIVE' : 'INACTIVE' }}

    });            </span>

}          </td>

          <td class="org-cell">

function getStatusClass(status) {            <button class="action-btn view-btn" onclick="viewOrgDetails('{{ $org->orgs_id }}')">View</button>

    switch(status.toLowerCase()) {            @if(($org->status ?? 'active') === 'active' && $org->orgs_status)

        case 'approved': return 'status-approved';              <button class="action-btn archive-btn" onclick="archiveOrg('{{ $org->orgs_id }}')">Archive</button>

        case 'pending': return 'status-pending';            @else

        case 'archived': return 'status-archived';              <button class="action-btn approve-btn" onclick="unarchiveOrg('{{ $org->orgs_id }}')">Restore</button>

        case 'active': return 'status-active';            @endif

        default: return 'status-pending';          </td>

    }        </tr>

}        @endforeach

      </tbody>

function viewOrganization(id) {    </table>

    $.ajax({  </div>

        url: `/sas/organizations/${id}/details`,

        type: 'GET',  <!-- Applications Tab -->

        success: function(response) {  <div id="applications-tab" class="tab-content">

            if (response.success) {    <div class="controls">

                displayOrganizationDetails(response.organization);      <input type="text" id="appSearchInput" placeholder="Search applications..." style="width:220px;">

            } else {      <select id="appSortSelect">

                showAlert('Error loading organization details: ' + response.message, 'danger');        <option value="date">Sort by Date</option>

            }        <option value="name">Sort by Name</option>

        },      </select>

        error: function(xhr) {    </div>

            showAlert('Error loading organization details.', 'danger');

        }    <table class="org-table" id="appTable">

    });      <thead>

}        <tr>

          <th style="width:50%">Organization Name</th>

function displayOrganizationDetails(org) {          <th style="width:20%">Applied Date</th>

    const modalBody = document.getElementById('organizationModalBody');          <th style="width:15%">Status</th>

    modalBody.innerHTML = `          <th style="width:15%">Actions</th>

        <div class="row">        </tr>

            <div class="col-md-6">      </thead>

                <h6><i class="fas fa-university me-2"></i>Basic Information</h6>      <tbody id="appTableBody">

                <table class="table table-borderless">        @foreach($pendingApplications as $app)

                    <tr><td><strong>ID:</strong></td><td>${org.id}</td></tr>        <tr class="org-row">

                    <tr><td><strong>Name:</strong></td><td>${org.name}</td></tr>          <td class="org-cell org-info">

                    <tr><td><strong>Abbreviation:</strong></td><td>${org.abbreviation}</td></tr>            <img src="{{ $app->logo_path ? asset('storage/organization_logos/' . $app->logo_path) : asset('images/default_logo.png') }}" 

                    <tr><td><strong>Email:</strong></td><td>${org.email}</td></tr>                 alt="logo" class="org-logo">

                    <tr><td><strong>Status:</strong></td><td><span class="status-badge ${getStatusClass(org.status)}">${org.status}</span></td></tr>            <div class="org-name">

                </table>              <div style="font-weight: 600;">{{ $app->organization_name }}</div>

            </div>              <div style="font-size: 0.85rem; color: #666;">{{ $app->abbreviation }}</div>

            <div class="col-md-6">            </div>

                <h6><i class="fas fa-user me-2"></i>Contact Information</h6>          </td>

                <table class="table table-borderless">          <td class="org-cell">

                    <tr><td><strong>President:</strong></td><td>${org.president_name}</td></tr>            {{ $app->applied_at ? $app->applied_at->format('M d, Y') : 'N/A' }}

                    <tr><td><strong>Contact:</strong></td><td>${org.contact_number}</td></tr>          </td>

                    <tr><td><strong>Created:</strong></td><td>${new Date(org.created_at).toLocaleDateString()}</td></tr>          <td class="org-cell org-status-cell">

                </table>            <span class="org-status pending">{{ strtoupper($app->status) }}</span>

            </div>          </td>

        </div>          <td class="org-cell">

    `;            <button class="action-btn view-btn" onclick="viewAppDetails('{{ $app->id }}')">View</button>

                <button class="action-btn approve-btn" onclick="approveApp('{{ $app->id }}')">Approve</button>

    const modal = new bootstrap.Modal(document.getElementById('organizationModal'));            <button class="action-btn reject-btn" onclick="rejectApp('{{ $app->id }}')">Reject</button>

    modal.show();          </td>

}        </tr>

        @endforeach

function archiveOrganization(id) {      </tbody>

    showConfirmationModal(    </table>

        'Archive Organization',  </div>

        'Are you sure you want to archive this organization? They will lose access to their dashboard.',</div>

        function() {

            performAction(`/sas/organizations/${id}/archive`, 'POST', 'Organization archived successfully.');<!-- Archive Modal -->

        }<div id="archiveModal" class="modal">

    );  <div class="modal-content">

}    <h2>Archived Organizations</h2>

    <ul id="archivedList"></ul>

function unarchiveOrganization(id) {    <button class="control-btn" onclick="closeArchiveModal()">Close</button>

    showConfirmationModal(  </div>

        'Unarchive Organization',</div>

        'Are you sure you want to unarchive this organization? They will regain access to their dashboard.',

        function() {<!-- Organization Details Modal -->

            performAction(`/sas/organizations/${id}/unarchive`, 'POST', 'Organization unarchived successfully.');<div id="orgDetailsModal" class="modal">

        }  <div class="modal-content" style="min-width: 500px;">

    );    <h2>Organization Details</h2>

}    <div id="orgDetailsContent"></div>

    <button class="control-btn" onclick="closeOrgDetailsModal()">Close</button>

function showConfirmationModal(title, message, callback) {  </div>

    document.getElementById('confirmationModalLabel').textContent = title;</div>

    document.getElementById('confirmationModalBody').textContent = message;

    <!-- Application Details Modal -->

    const confirmBtn = document.getElementById('confirmActionBtn');<div id="appDetailsModal" class="modal">

    confirmBtn.onclick = function() {  <div class="modal-content" style="min-width: 600px;">

        callback();    <h2>Application Details</h2>

        bootstrap.Modal.getInstance(document.getElementById('confirmationModal')).hide();    <div id="appDetailsContent"></div>

    };    <div style="margin-top: 20px; display: flex; gap: 12px; justify-content: center;">

          <button class="action-btn approve-btn" id="approveAppBtn">Approve Application</button>

    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));      <button class="action-btn reject-btn" id="rejectAppBtn">Reject Application</button>

    modal.show();      <button class="control-btn" onclick="closeAppDetailsModal()">Close</button>

}    </div>

  </div>

function performAction(url, method, successMessage) {</div>

    $.ajax({@endsection

        url: url,

        type: method,@push('scripts')

        headers: {<script>

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')// Tab switching

        },function showTab(tabName) {

        success: function(response) {  // Hide all tab contents

            if (response.success) {  document.querySelectorAll('.tab-content').forEach(content => {

                showAlert(successMessage, 'success');    content.classList.remove('active');

                refreshTable();  });

            } else {  

                showAlert('Error: ' + response.message, 'danger');  // Remove active class from all tabs

            }  document.querySelectorAll('.tab').forEach(tab => {

        },    tab.classList.remove('active');

        error: function(xhr) {  });

            showAlert('An error occurred. Please try again.', 'danger');  

        }  // Show selected tab content and activate tab

    });  document.getElementById(tabName + '-tab').classList.add('active');

}  event.target.classList.add('active');

}

function refreshTable() {

    if (organizationsTable) {// Organization management functions

        organizationsTable.ajax.reload(null, false);function archiveOrg(id) {

    }  if (confirm('Are you sure you want to archive this organization?')) {

}    fetch(`/sas/organizations/${id}/archive`, {

      method: 'POST',

function exportData() {      headers: {

    organizationsTable.button('.buttons-excel').trigger();        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),

}        'Content-Type': 'application/json'

      }

function showAlert(message, type) {    })

    const alertContainer = document.getElementById('alertContainer');    .then(response => response.json())

    const alertId = 'alert-' + Date.now();    .then(data => {

          if (data.success) {

    const alertHTML = `        location.reload();

        <div class="alert alert-${type} alert-dismissible fade show" role="alert" id="${alertId}">      } else {

            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>        alert('Error archiving organization');

            ${message}      }

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>    });

        </div>  }

    `;}

    

    alertContainer.innerHTML = alertHTML;function unarchiveOrg(id) {

      if (confirm('Are you sure you want to restore this organization?')) {

    // Auto-remove alert after 5 seconds    fetch(`/sas/organizations/${id}/unarchive`, {

    setTimeout(function() {      method: 'POST',

        const alertElement = document.getElementById(alertId);      headers: {

        if (alertElement) {        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),

            const alert = bootstrap.Alert.getOrCreateInstance(alertElement);        'Content-Type': 'application/json'

            alert.close();      }

        }    })

    }, 5000);    .then(response => response.json())

}    .then(data => {

</script>      if (data.success) {

@endpush        location.reload();
      } else {
        alert('Error restoring organization');
      }
    });
  }
}

function viewOrgDetails(id) {
  fetch(`/sas/organizations/${id}/details`)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const org = data.organization;
        document.getElementById('orgDetailsContent').innerHTML = `
          <div style="display: grid; gap: 15px;">
            <div><strong>Organization ID:</strong> ${org.orgs_id}</div>
            <div><strong>Name:</strong> ${org.name}</div>
            <div><strong>Abbreviation:</strong> ${org.abbreviation || 'N/A'}</div>
            <div><strong>Email:</strong> ${org.email || 'N/A'}</div>
            <div><strong>Status:</strong> ${org.status.toUpperCase()}</div>
            <div><strong>President:</strong> ${org.president_name || 'N/A'}</div>
            <div><strong>Contact:</strong> ${org.contact_number || 'N/A'}</div>
            <div><strong>Created:</strong> ${new Date(org.created_at).toLocaleDateString()}</div>
          </div>
        `;
        document.getElementById('orgDetailsModal').classList.add('show');
      }
    });
}

function closeOrgDetailsModal() {
  document.getElementById('orgDetailsModal').classList.remove('show');
}

// Application management functions
function approveApp(id) {
  if (confirm('Are you sure you want to approve this application?')) {
    fetch(`/sas/applications/${id}/approve`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error approving application');
      }
    });
  }
}

function rejectApp(id) {
  if (confirm('Are you sure you want to reject this application?')) {
    fetch(`/sas/applications/${id}/reject`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error rejecting application');
      }
    });
  }
}

function viewAppDetails(id) {
  // Implementation for viewing application details
  // This would show all the application information including uploaded files
  console.log('View application details for ID:', id);
}

function closeAppDetailsModal() {
  document.getElementById('appDetailsModal').classList.remove('show');
}

// Archive modal functions
function showArchiveModal() {
  // Show archived organizations
  document.getElementById('archiveModal').classList.add('show');
}

function closeArchiveModal() {
  document.getElementById('archiveModal').classList.remove('show');
}

// Search and filter functionality
document.getElementById('searchInput')?.addEventListener('input', function() {
  // Implement search functionality
});

document.getElementById('sortSelect')?.addEventListener('change', function() {
  // Implement sort functionality
});

document.getElementById('filterSelect')?.addEventListener('change', function() {
  // Implement filter functionality
});
</script>
@endpush