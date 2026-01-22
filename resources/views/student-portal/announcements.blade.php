@extends('student-portal.layout')

@section('title', 'Announcements')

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
            <span>Announcements</span>
        </nav>
        <h1 class="page-title">Announcements</h1>
        <p class="page-subtitle">Stay updated with the latest news and important information</p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <form action="{{ route('portal.announcements') }}" method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-checkbox">
                        <input type="checkbox" name="emergency" value="1" {{ request('emergency') == '1' ? 'checked' : '' }}>
                        <span>Emergency Only</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary filter-btn">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
                
                @if(request()->has('emergency'))
                    <a href="{{ route('portal.announcements') }}" class="btn btn-outline clear-btn">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Announcements List -->
<section class="section">
    <div class="container">
        @if($announcements->count() > 0)
            <div class="announcements-list full">
                @foreach($announcements as $announcement)
                <div class="announcement-card-full {{ $announcement->is_emergency ? 'emergency' : '' }}">
                    @if($announcement->is_emergency)
                        <div class="pinned-ribbon emergency">
                            <i class="fas fa-exclamation-triangle"></i>
                            Emergency
                        </div>
                    @endif
                    
                    <div class="announcement-card-header">
                        <div class="announcement-icon-wrapper {{ $announcement->is_emergency ? 'emergency' : 'general' }}">
                            @if($announcement->is_emergency)
                                <i class="fas fa-exclamation-circle"></i>
                            @else
                                <i class="fas fa-bullhorn"></i>
                            @endif
                        </div>
                        <div class="announcement-header-info">
                            <div class="announcement-tags">
                                <span class="tag type {{ $announcement->is_emergency ? 'emergency' : 'general' }}">
                                    {{ $announcement->is_emergency ? 'Emergency' : 'General' }}
                                </span>
                            </div>
                            <span class="announcement-date">
                                <i class="fas fa-clock"></i>
                                {{ $announcement->published_at ? \Carbon\Carbon::parse($announcement->published_at)->format('M d, Y \a\t h:i A') : 'Recently' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="announcement-card-body">
                        <h3 class="announcement-title">{{ $announcement->ANN_TITLE }}</h3>
                        <div class="announcement-content">
                            {!! nl2br(e($announcement->ANN_MESSAGE ?? '')) !!}
                        </div>
                        
                        @if($announcement->organization)
                            <div class="announcement-source">
                                <i class="fas fa-building"></i>
                                From: {{ $announcement->organization->organization_name ?? 'Organization' }}
                            </div>
                        @endif
                        
                        @if($announcement->expires_at)
                            <div class="announcement-expires">
                                <i class="fas fa-hourglass-end"></i>
                                Expires: {{ \Carbon\Carbon::parse($announcement->expires_at)->format('M d, Y') }}
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $announcements->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state large">
                <i class="fas fa-bell-slash"></i>
                <h3>No Announcements Found</h3>
                <p>There are no announcements matching your criteria at the moment.</p>
                <a href="{{ route('portal.announcements') }}" class="btn btn-primary">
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
    .announcements-list.full {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .announcement-card-full {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        overflow: hidden;
        position: relative;
        border-left: 4px solid var(--border-color);
        transition: all 0.3s ease;
    }
    
    .announcement-card-full:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .announcement-card-full.pinned {
        border-left-color: var(--primary);
        background: linear-gradient(135deg, rgba(255, 122, 0, 0.02), transparent);
    }
    
    .announcement-card-full.important,
    .announcement-card-full.urgent {
        border-left-color: #ef4444;
    }
    
    .announcement-card-full.event {
        border-left-color: #3b82f6;
    }
    
    .announcement-card-full.maintenance {
        border-left-color: #f59e0b;
    }
    
    .pinned-ribbon {
        position: absolute;
        top: 12px;
        right: 12px;
        background: var(--primary);
        color: #fff;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .announcement-card-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px 20px 0;
    }
    
    .announcement-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    .announcement-icon-wrapper.general {
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.1), rgba(107, 114, 128, 0.05));
        color: #6b7280;
    }
    
    .announcement-icon-wrapper.event {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(59, 130, 246, 0.05));
        color: #3b82f6;
    }
    
    .announcement-icon-wrapper.important {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
        color: #ef4444;
    }
    
    .announcement-icon-wrapper.maintenance {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
        color: #f59e0b;
    }
    
    .announcement-header-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .announcement-tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .tag {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .tag.type.general { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
    .tag.type.event { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .tag.type.important { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .tag.type.maintenance { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    
    .tag.priority.urgent { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .tag.priority.high { background: rgba(249, 115, 22, 0.1); color: #f97316; }
    .tag.priority.low { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    
    .announcement-date {
        font-size: 0.8rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .announcement-card-body {
        padding: 15px 20px 20px;
    }
    
    .announcement-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 12px;
        line-height: 1.4;
    }
    
    .announcement-content {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 15px;
    }
    
    .announcement-source,
    .announcement-expires {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
    }
    
    .announcement-expires {
        color: #f59e0b;
    }
    
    @media (max-width: 768px) {
        .announcement-card-header {
            flex-direction: column;
        }
        
        .announcement-icon-wrapper {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
</style>
@endpush
