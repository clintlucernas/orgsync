@extends('layouts.app')

@section('title', 'All Notifications')

@section('styles')
<style>
    .notifications-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .notifications-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .notifications-header h1 {
        color: #002766;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .notifications-header h1 i {
        color: #007bff;
    }
    
    .header-actions {
        display: flex;
        gap: 12px;
    }
    
    .btn-mark-all {
        background: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-mark-all:hover {
        background: #218838;
        transform: translateY(-1px);
    }
    
    /* Filter Tabs */
    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        background: #f8f9fa;
        padding: 8px;
        border-radius: 12px;
    }
    
    .filter-tab {
        padding: 10px 16px;
        border-radius: 8px;
        background: transparent;
        border: none;
        color: #666;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    
    .filter-tab:hover {
        background: white;
        color: #007bff;
    }
    
    .filter-tab.active {
        background: #007bff;
        color: white;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }
    
    .filter-tab .badge {
        background: rgba(255,255,255,0.2);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
    }
    
    .filter-tab.active .badge {
        background: rgba(255,255,255,0.3);
    }
    
    /* Stats Cards */
    .notification-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    
    .stat-card.emergency {
        border-color: #dc3545;
        background: linear-gradient(135deg, #fff5f5 0%, white 100%);
    }
    
    .stat-card .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #002766;
    }
    
    .stat-card.emergency .stat-number {
        color: #dc3545;
    }
    
    .stat-card .stat-label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Notification Groups */
    .notification-group {
        margin-bottom: 32px;
    }
    
    .group-header {
        font-size: 14px;
        font-weight: 600;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        padding-left: 4px;
    }
    
    /* Notification Cards */
    .notification-card {
        background: white;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border: 1px solid #e9ecef;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        display: flex;
        gap: 16px;
    }
    
    .notification-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        border-color: #007bff;
    }
    
    .notification-card.unread {
        background: linear-gradient(135deg, #f0f8ff 0%, white 100%);
        border-left: 4px solid #007bff;
    }
    
    .notification-card.emergency {
        background: linear-gradient(135deg, #fff5f5 0%, white 100%);
        border-left: 4px solid #dc3545;
        animation: emergencyPulse 2s ease-in-out infinite;
    }
    
    @keyframes emergencyPulse {
        0%, 100% { box-shadow: 0 2px 8px rgba(220, 53, 69, 0.1); }
        50% { box-shadow: 0 4px 16px rgba(220, 53, 69, 0.3); }
    }
    
    .notification-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    
    .notification-icon-wrapper.sas { background: #e3f2fd; }
    .notification-icon-wrapper.cd { background: #f3e5f5; }
    .notification-icon-wrapper.it_admin { background: #fff3e0; }
    .notification-icon-wrapper.student_org { background: #e8f5e9; }
    .notification-icon-wrapper.event { background: #e0f7fa; }
    .notification-icon-wrapper.emergency { background: #ffebee; }
    
    .notification-content {
        flex: 1;
        min-width: 0;
    }
    
    .notification-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 6px;
    }
    
    .notification-title {
        font-weight: 600;
        color: #002766;
        font-size: 15px;
        line-height: 1.4;
    }
    
    .notification-time {
        font-size: 12px;
        color: #888;
        white-space: nowrap;
    }
    
    .notification-preview {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 8px;
    }
    
    .notification-meta {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .source-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .source-badge.sas { background: #e3f2fd; color: #1565c0; }
    .source-badge.cd { background: #f3e5f5; color: #7b1fa2; }
    .source-badge.it_admin { background: #fff3e0; color: #e65100; }
    .source-badge.student_org { background: #e8f5e9; color: #2e7d32; }
    .source-badge.event { background: #e0f7fa; color: #00838f; }
    
    .emergency-badge {
        background: #dc3545;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        animation: blink 1s infinite;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0.7; }
    }
    
    .unread-dot {
        width: 8px;
        height: 8px;
        background: #007bff;
        border-radius: 50%;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }
    
    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .empty-state h3 {
        color: #002766;
        margin-bottom: 8px;
    }
    
    /* Back button */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #666;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 20px;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    .back-btn:hover {
        background: #f8f9fa;
        color: #007bff;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .notifications-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-tabs {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 12px;
        }
        
        .notification-card {
            flex-direction: column;
            gap: 12px;
        }
        
        .notification-icon-wrapper {
            width: 40px;
            height: 40px;
        }
    }
</style>
@endsection

@section('content')
<div class="notifications-page">
    <!-- Back Button -->
    <a href="{{ url()->previous() }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back
    </a>
    
    <!-- Header -->
    <div class="notifications-header">
        <h1>
            <i class="fas fa-bell"></i>
            All Notifications
        </h1>
        <div class="header-actions">
            <button class="btn-mark-all" onclick="markAllAsRead()">
                <i class="fas fa-check-double"></i>
                Mark All as Read
            </button>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="notification-stats">
        <div class="stat-card">
            <div class="stat-number">{{ $counts['all'] ?? 0 }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $counts['unread'] ?? 0 }}</div>
            <div class="stat-label">Unread</div>
        </div>
        <div class="stat-card emergency">
            <div class="stat-number">{{ $counts['emergency'] ?? 0 }}</div>
            <div class="stat-label">🚨 Emergency</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $counts['events'] ?? 0 }}</div>
            <div class="stat-label">Events</div>
        </div>
    </div>
    
    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="{{ route('notifications.page', ['filter' => 'all']) }}" 
           class="filter-tab {{ $currentFilter === 'all' ? 'active' : '' }}">
            <i class="fas fa-inbox"></i>
            All
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'unread']) }}" 
           class="filter-tab {{ $currentFilter === 'unread' ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>
            Unread
            @if(($counts['unread'] ?? 0) > 0)
                <span class="badge">{{ $counts['unread'] }}</span>
            @endif
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'emergency']) }}" 
           class="filter-tab {{ $currentFilter === 'emergency' ? 'active' : '' }}">
            <i class="fas fa-exclamation-triangle"></i>
            Emergency
            @if(($counts['emergency'] ?? 0) > 0)
                <span class="badge">{{ $counts['emergency'] }}</span>
            @endif
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'sas']) }}" 
           class="filter-tab {{ $currentFilter === 'sas' ? 'active' : '' }}">
            📢 SAS
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'cd']) }}" 
           class="filter-tab {{ $currentFilter === 'cd' ? 'active' : '' }}">
            🎓 Campus Director
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'it_admin']) }}" 
           class="filter-tab {{ $currentFilter === 'it_admin' ? 'active' : '' }}">
            🔧 IT/Maintenance
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'student_org']) }}" 
           class="filter-tab {{ $currentFilter === 'student_org' ? 'active' : '' }}">
            🏛️ Student Orgs
        </a>
        <a href="{{ route('notifications.page', ['filter' => 'events']) }}" 
           class="filter-tab {{ $currentFilter === 'events' ? 'active' : '' }}">
            📅 Events
        </a>
    </div>
    
    <!-- Notifications List -->
    @if($notifications->isEmpty())
        <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <h3>No notifications</h3>
            <p>You're all caught up! Check back later for new updates.</p>
        </div>
    @else
        @foreach($groupedNotifications as $group => $items)
            <div class="notification-group">
                <div class="group-header">{{ $group }}</div>
                
                @foreach($items as $notification)
                    <div class="notification-card {{ !$notification['read'] ? 'unread' : '' }} {{ $notification['is_emergency'] ? 'emergency' : '' }}"
                         onclick="viewNotification('{{ $notification['announcement_id'] ?? '' }}', '{{ $notification['id'] }}', '{{ $notification['link'] ?? '' }}')">
                        
                        <div class="notification-icon-wrapper {{ $notification['is_emergency'] ? 'emergency' : ($notification['source'] ?? 'sas') }}">
                            {{ $notification['icon'] ?? '📢' }}
                        </div>
                        
                        <div class="notification-content">
                            <div class="notification-title-row">
                                <span class="notification-title">{{ $notification['title'] }}</span>
                                <span class="notification-time">{{ $notification['time_ago'] }}</span>
                            </div>
                            
                            <div class="notification-preview">{{ $notification['preview'] }}</div>
                            
                            <div class="notification-meta">
                                @if($notification['is_emergency'])
                                    <span class="emergency-badge">🚨 URGENT</span>
                                @endif
                                
                                <span class="source-badge {{ $notification['source'] ?? 'sas' }}">
                                    {{ $notification['source_label'] ?? 'SAS' }}
                                </span>
                                
                                @if(!$notification['read'])
                                    <span class="unread-dot"></span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif
</div>
@endsection

@section('scripts')
<script>
    function viewNotification(announcementId, notificationId, link) {
        // Mark as read first
        if (notificationId) {
            fetch('/notifications/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    notification_id: notificationId,
                    user_type: '{{ session("user_role", "student") }}',
                    user_id: '{{ session("user_id", session("STUD_ID_NUMBER", "guest")) }}'
                })
            }).then(() => {
                // Navigate to the link
                if (link) {
                    window.location.href = link;
                } else if (announcementId) {
                    window.location.href = `/announcements/${announcementId}?from=notification`;
                }
            });
        } else if (link) {
            window.location.href = link;
        }
    }
    
    function markAllAsRead() {
        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_type: '{{ session("user_role", "student") }}',
                user_id: '{{ session("user_id", session("STUD_ID_NUMBER", "guest")) }}'
            })
        }).then(response => response.json())
          .then(data => {
              if (data.success) {
                  // Remove unread styling from all cards
                  document.querySelectorAll('.notification-card.unread').forEach(card => {
                      card.classList.remove('unread');
                  });
                  document.querySelectorAll('.unread-dot').forEach(dot => {
                      dot.remove();
                  });
                  // Show success message
                  if (typeof Swal !== 'undefined') {
                      Swal.fire({
                          icon: 'success',
                          title: 'Done!',
                          text: 'All notifications marked as read',
                          timer: 1500,
                          showConfirmButton: false
                      });
                  } else {
                      alert('All notifications marked as read');
                  }
              }
          });
    }
</script>
@endsection
