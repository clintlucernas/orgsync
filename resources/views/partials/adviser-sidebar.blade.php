{{-- Adviser Sidebar Navigation --}}
<aside class="org-sidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            {{-- Dashboard tab --}}
            <li class="nav-item">
                <a href="{{ url('/dashboard/adviser') }}" class="nav-link" data-section="dashboard">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            {{-- Home tab --}}
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="home">
                    <i class="nav-icon fas fa-home"></i>
                    <span class="nav-text">Home</span>
                </a>
            </li>
            
            {{-- Announcement tab --}}
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="announcement">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span class="nav-text">Announcement</span>
                </a>
            </li>
            
            {{-- Calendar tab --}}
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="calendar">
                    <i class="nav-icon fas fa-calendar-alt"></i>
                    <span class="nav-text">Calendar</span>
                </a>
            </li>
            
            {{-- Leaderboard tab --}}
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="leaderboard" onclick="showSection('leaderboard'); return false;">
                    <i class="nav-icon fas fa-trophy"></i>
                    <span class="nav-text">Leaderboard</span>
                </a>
            </li>

            {{-- Requests tab --}}
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="requests">
                    <i class="nav-icon fas fa-clipboard-list"></i>
                    <span class="nav-text">Requests</span>
                    <span class="badge badge-warning" id="pendingRequestsCount" style="display:none; margin-left: auto; background: #ffc107; color: #000; padding: 2px 8px; border-radius: 10px; font-size: 11px;">0</span>
                </a>
            </li>

            {{-- Operations submenu --}}
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link submenu-toggle" data-section="operations">
                    <i class="nav-icon fas fa-briefcase"></i>
                    <span class="nav-text">Operations</span>
                    <i class="fas fa-chevron-down submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="personnel">
                            <span>Personnel</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="organizations">
                            <span>Organizations</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="accreditation">
                            <span>Accreditation</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="letters">
                            <span>Letters</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="document-approvals">
                            <span>Document Approvals</span>
                            <span class="badge badge-pending" id="adviserPendingDocsCount" style="display:none;">0</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ url('/events-hub') }}" class="submenu-link" data-section="events">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('finance.reports.index') }}" class="submenu-link {{ request()->is('finance/reports*') ? 'active' : '' }}">
                            <span>Finance</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="igp">
                            <span>IGP</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="requirements">
                            <span>Requirements</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="reports">
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</aside>
