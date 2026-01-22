{{-- Notification Bell Component --}}
<div class="notification-bell-container">
    <button class="notification-bell" id="notificationBell" onclick="toggleNotificationDropdown()">
        <i class="fas fa-bell"></i>
        <span class="notification-badge" id="notificationBadge" 
              style="display: {{ ($unread_count ?? 0) > 0 ? 'block' : 'none' }}">
            {{ $unread_count ?? 0 }}
        </span>
        @if(($emergency_count ?? 0) > 0)
            <span class="emergency-indicator" id="emergencyIndicator"></span>
        @endif
    </button>
    
    <!-- Notification Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <h4>Notifications</h4>
            <div class="notification-header-actions">
                <button class="mark-all-read" onclick="markAllNotificationsRead()" title="Mark all as read">
                    <i class="fas fa-check-double"></i>
                </button>
                <button class="refresh-notifications" onclick="refreshNotifications()" title="Refresh">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        
        <div class="notification-list" id="notificationList">
            <div class="notification-loading">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Loading notifications...</span>
            </div>
        </div>
        
        <div class="notification-footer">
            <a href="{{ route('notifications.page') }}" class="view-all-btn">
                <i class="fas fa-bell"></i>
                See all notifications
            </a>
        </div>
    </div>
</div>

{{-- Notification Bell Styles --}}
<style>
.notification-bell-container {
    position: relative;
    display: inline-block;
    z-index: 9999;
}

.notification-bell {
    position: relative;
    background: none;
    border: none;
    font-size: 18px;
    color: #666;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
}

.notification-bell:hover {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
}

.notification-bell.active {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
}

.notification-badge {
    position: absolute;
    top: -2px;
    right: -2px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
    animation: pulse 2s infinite;
}

.emergency-indicator {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 8px;
    height: 8px;
    background: #ff4444;
    border-radius: 50%;
    animation: blink 1s infinite;
    z-index: 2;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes blink {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0; }
}

.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 350px;
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    z-index: 9999 !important;
    display: none;
    max-height: 500px;
    overflow: hidden;
}

.notification-dropdown.show {
    display: block;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.notification-header {
    padding: 15px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notification-header h4 {
    margin: 0;
    color: #002766;
    font-size: 16px;
}

.notification-header-actions {
    display: flex;
    gap: 8px;
}

.mark-all-read, .refresh-notifications {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.mark-all-read:hover, .refresh-notifications:hover {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
}

.notification-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-loading {
    padding: 40px 20px;
    text-align: center;
    color: #666;
}

.notification-loading i {
    font-size: 20px;
    margin-bottom: 10px;
    display: block;
}

.notification-item {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: background 0.2s ease;
    position: relative;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: #f0f8ff;
    border-left: 3px solid #007bff;
}

.notification-item.emergency {
    border-left: 3px solid #dc3545;
    background: #fff5f5;
}

.notification-item-header {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 4px;
}

.notification-icon {
    font-size: 14px;
    margin-top: 2px;
}

.notification-title {
    font-weight: 600;
    color: #002766;
    font-size: 14px;
    line-height: 1.3;
    flex: 1;
}

.notification-time {
    font-size: 11px;
    color: #666;
    white-space: nowrap;
}

.notification-preview {
    color: #666;
    font-size: 13px;
    line-height: 1.4;
    margin: 4px 0 0 22px;
}

.notification-meta {
    margin: 6px 0 0 22px;
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.notification-type-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
}

.notification-type-badge.event-badge {
    background: #e3f2fd;
    color: #1976d2;
}

.notification-type-badge.org-badge {
    background: #f3e5f5;
    color: #7b1fa2;
}

.notification-type-badge.emergency-badge {
    background: #dc3545;
    color: white;
    animation: emergencyBlink 1s infinite;
}

@keyframes emergencyBlink {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0.8; }
}

.notification-type-badge.source-badge {
    font-size: 9px;
    padding: 2px 6px;
}

/* Source-specific notification styles */
.notification-item.maintenance-notification {
    border-left: 3px solid #fd7e14;
}

.notification-item.maintenance-notification:hover {
    background: #fff3e0;
}

.notification-item.event-notification {
    border-left: 3px solid #1976d2;
}

.notification-item.event-notification:hover {
    background: #e3f2fd;
}

.notification-footer {
    padding: 12px 15px;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
}

.view-all-btn {
    display: block;
    text-align: center;
    color: #007bff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    padding: 6px;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.view-all-btn:hover {
    background: rgba(0, 123, 255, 0.1);
    color: #0056b3;
}

.no-notifications {
    padding: 40px 20px;
    text-align: center;
    color: #666;
}

.no-notifications i {
    font-size: 32px;
    color: #ddd;
    margin-bottom: 15px;
    display: block;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .notification-dropdown {
        width: 300px;
        right: -50px;
    }
}

@media (max-width: 480px) {
    .notification-dropdown {
        width: 280px;
        right: -100px;
    }
}
</style>

{{-- Notification Bell JavaScript --}}
<script>
let notificationDropdownOpen = false;
let notificationRefreshInterval;

// Toggle notification dropdown
function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdown');
    const bell = document.getElementById('notificationBell');
    
    if (notificationDropdownOpen) {
        dropdown.classList.remove('show');
        bell.classList.remove('active');
        notificationDropdownOpen = false;
        clearInterval(notificationRefreshInterval);
    } else {
        dropdown.classList.add('show');
        bell.classList.add('active');
        notificationDropdownOpen = true;
        loadNotifications();
        // Auto refresh every 30 seconds while open
        notificationRefreshInterval = setInterval(loadNotifications, 30000);
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const container = document.querySelector('.notification-bell-container');
    if (!container.contains(event.target) && notificationDropdownOpen) {
        toggleNotificationDropdown();
    }
});

// Load notifications
async function loadNotifications() {
    const notificationList = document.getElementById('notificationList');
    const userType = '{{ session("user_role", "student") }}';
    const userId = '{{ session("user_id", session("STUD_ID_NUMBER", "guest")) }}';
    
    try {
        const response = await fetch(`/notifications?user_type=${userType}&user_id=${userId}&limit=10`);
        const data = await response.json();
        
        if (data.success && data.notifications.length > 0) {
            displayNotifications(data.notifications);
            updateNotificationBadge(data.unread_count, data.emergency_count);
        } else {
            notificationList.innerHTML = `
                <div class="no-notifications">
                    <i class="fas fa-bell-slash"></i>
                    <p>No notifications</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
        notificationList.innerHTML = `
            <div class="no-notifications">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error loading notifications</p>
            </div>
        `;
    }
}

// Display notifications in dropdown
function displayNotifications(notifications) {
    const notificationList = document.getElementById('notificationList');
    
    const notificationsHtml = notifications.map(notification => {
        const isEvent = notification.notification_type === 'event' || notification.type === 'event';
        const isMaintenance = notification.notification_type === 'maintenance';
        const source = notification.source || 'sas';
        
        // Build item class with source-specific styling
        let itemClass = `notification-item ${notification.read ? '' : 'unread'}`;
        if (notification.is_emergency) {
            itemClass += ' emergency';
        } else if (isEvent) {
            itemClass += ' event-notification';
        } else if (isMaintenance) {
            itemClass += ' maintenance-notification';
        }
        
        // Determine the onclick action based on notification type
        let onclickAction = '';
        if (isEvent && notification.link) {
            onclickAction = `window.location.href='${notification.link}'`;
        } else if (notification.announcement_id) {
            onclickAction = `viewNotification(${notification.announcement_id}, ${notification.id})`;
        } else if (notification.link) {
            onclickAction = `window.location.href='${notification.link}'`;
        }
        
        // Create source badge based on notification source
        let sourceBadge = '';
        if (notification.is_emergency) {
            sourceBadge = `<span class="notification-type-badge emergency-badge">🚨 URGENT</span>`;
        }
        
        // Add source-specific badge
        const sourceLabel = notification.source_label || '';
        const sourceColor = notification.source_color || '#007bff';
        if (sourceLabel) {
            sourceBadge += `<span class="notification-type-badge source-badge" style="background: ${sourceColor}20; color: ${sourceColor};">${sourceLabel}</span>`;
        } else if (isEvent) {
            sourceBadge += `<span class="notification-type-badge event-badge">Event</span>`;
        } else if (notification.organization_name) {
            sourceBadge += `<span class="notification-type-badge org-badge">${notification.organization_name}</span>`;
        }
        
        return `
            <div class="${itemClass}" onclick="${onclickAction}">
                <div class="notification-item-header">
                    <span class="notification-icon">${notification.icon}</span>
                    <span class="notification-title">${notification.title}</span>
                    <span class="notification-time">${notification.time_ago}</span>
                </div>
                <div class="notification-preview">${notification.preview}</div>
                ${sourceBadge ? `<div class="notification-meta">${sourceBadge}</div>` : ''}
            </div>
        `;
    }).join('');
    
    notificationList.innerHTML = notificationsHtml;
}

// View specific notification
async function viewNotification(announcementId, notificationId) {
    // Mark as read
    if (notificationId) {
        await markNotificationAsRead(notificationId);
    }
    
    // Navigate to announcement (mark origin as notification)
    window.location.href = `/announcements/${announcementId}?from=notification`;
}

// Mark notification as read
async function markNotificationAsRead(notificationId) {
    try {
        await fetch('/notifications/mark-read', {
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
        });
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
}

// Mark all notifications as read
async function markAllNotificationsRead() {
    try {
        const response = await fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_type: '{{ session("user_role", "student") }}',
                user_id: '{{ session("user_id", session("STUD_ID_NUMBER", "guest")) }}'
            })
        });
        
        if (response.ok) {
            updateNotificationBadge(0, 0);
            loadNotifications();
        }
    } catch (error) {
        console.error('Error marking all notifications as read:', error);
    }
}

// Refresh notifications
function refreshNotifications() {
    const refreshBtn = document.querySelector('.refresh-notifications i');
    refreshBtn.classList.add('fa-spin');
    
    loadNotifications().finally(() => {
        setTimeout(() => {
            refreshBtn.classList.remove('fa-spin');
        }, 500);
    });
}

// Update notification badge
function updateNotificationBadge(unreadCount, emergencyCount) {
    const badge = document.getElementById('notificationBadge');
    const emergencyIndicator = document.getElementById('emergencyIndicator');
    
    if (unreadCount > 0) {
        badge.style.display = 'block';
        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
    } else {
        badge.style.display = 'none';
    }
    
    if (emergencyCount > 0) {
        if (emergencyIndicator) emergencyIndicator.style.display = 'block';
    } else {
        if (emergencyIndicator) emergencyIndicator.style.display = 'none';
    }
}

// Auto-load notification count on page load
document.addEventListener('DOMContentLoaded', function() {
    // Load notification count without opening dropdown
    fetch(`/notifications/counts?user_type={{ session("user_role", "student") }}&user_id={{ session("user_id", session("STUD_ID_NUMBER", "guest")) }}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateNotificationBadge(data.unread_count, data.emergency_count);
            }
        })
        .catch(error => console.error('Error loading notification counts:', error));
});
</script>
