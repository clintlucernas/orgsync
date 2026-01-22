@extends('student-portal.layout')

@section('title', 'Organizations')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="page-header-bg">
        <div class="page-header-overlay"></div>
    </div>
    <div class="container">
        <nav class="breadcrumb-nav">
            <a href="{{ route('portal.home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Organizations</span>
        </nav>
        <h1 class="page-title">Student Organizations</h1>
        <p class="page-subtitle">Discover and connect with accredited student organizations at CTU Main Campus</p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <form action="{{ route('portal.organizations') }}" method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group search-group">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search organizations..." value="{{ request('search') }}" class="filter-input">
                </div>
                
                <div class="filter-group">
                    <select name="type" class="filter-select">
                        <option value="all">All Types</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <select name="college" class="filter-select">
                        <option value="all">All Colleges</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college }}" {{ request('college') == $college ? 'selected' : '' }}>
                                {{ $college }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary filter-btn">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
                
                @if(request()->hasAny(['search', 'type', 'college']))
                    <a href="{{ route('portal.organizations') }}" class="btn btn-outline clear-btn">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Organizations Grid -->
<section class="section">
    <div class="container">
        @if($organizations->count() > 0)
            <div class="results-info">
                <p>Showing {{ $organizations->firstItem() ?? 0 }} - {{ $organizations->lastItem() ?? 0 }} of {{ $organizations->total() }} organizations</p>
            </div>
            
            <div class="org-grid">
                @foreach($organizations as $org)
                <div class="org-card">
                    <div class="org-card-header">
                        <div class="org-logo">
                            @if($org->logo_path)
                                <img src="{{ asset('storage/' . $org->logo_path) }}" alt="{{ $org->organization_name }}">
                            @else
                                <div class="org-logo-placeholder">
                                    <i class="fas fa-users"></i>
                                </div>
                            @endif
                        </div>
                        <div class="org-type-badge {{ strtolower($org->organization_type ?? 'unified') }}">
                            {{ ucfirst($org->organization_type ?? 'Organization') }}
                        </div>
                    </div>
                    <div class="org-card-body">
                        <h3 class="org-name">{{ $org->organization_name }}</h3>
                        @if($org->abbreviation)
                            <p class="org-abbrev">{{ $org->abbreviation }}</p>
                        @endif
                        @if($org->organization_college)
                            <p class="org-college">
                                <i class="fas fa-graduation-cap"></i>
                                {{ $org->organization_college }}
                            </p>
                        @endif
                        <p class="org-description">
                            {{ \Illuminate\Support\Str::limit($org->organization_description ?? 'A student organization at CTU Main Campus.', 100) }}
                        </p>
                        @if($org->final_approved_at)
                            <p class="org-accredited">
                                <i class="fas fa-certificate"></i>
                                Accredited {{ \Carbon\Carbon::parse($org->final_approved_at)->format('M Y') }}
                            </p>
                        @endif
                    </div>
                    <div class="org-card-footer">
                        <a href="{{ route('portal.organizations.show', $org->id) }}" class="btn btn-view">
                            View Details
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $organizations->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state large">
                <i class="fas fa-search"></i>
                <h3>No Organizations Found</h3>
                <p>We couldn't find any organizations matching your criteria. Try adjusting your filters.</p>
                <a href="{{ route('portal.organizations') }}" class="btn btn-primary">
                    <i class="fas fa-redo"></i>
                    Reset Filters
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
    .results-info {
        margin-bottom: 1.5rem;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
</style>
@endpush
