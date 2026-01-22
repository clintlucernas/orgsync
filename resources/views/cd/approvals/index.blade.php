@extends('layouts.dashboard')

@section('title', 'CD Approvals | OrgSync+')
@section('dashboard-title', 'Campus Director - Final Approvals')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('sidebar')
{{-- Campus Director Sidebar Navigation --}}
<aside class="cd-sidebar" aria-label="Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('director.dashboard') }}" class="nav-link" data-section="dashboard">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="organizations" onclick="showSection('organizations')">
                    <i class="nav-icon fas fa-building"></i>
                    <span class="nav-text">Organizations</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('cd.approvals.index') }}" class="nav-link active" data-section="approvals">
                    <i class="nav-icon fas fa-check-circle"></i>
                    <span class="nav-text">Approvals</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/reports') }}" class="nav-link" data-section="reports" onclick="showSection('reports')">
                    <i class="nav-icon fas fa-file-alt"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="analytics" onclick="showSection('analytics')">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="settings" onclick="showSection('settings')">
                    <i class="nav-icon fas fa-cogs"></i>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<script>
// Navigate to application detail page for viewing details, adviser selection, and final approval
function viewCdApplication(id) {
    // Redirect to the full detail/review page where all features are available
    window.location.href = `/cd/approvals/${id}`;
}
document.addEventListener('DOMContentLoaded', function() {
    // Handle menu collapse functionality
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.cd-sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            const isCollapsed = sidebar.classList.contains('collapsed');
            menuToggle.setAttribute('aria-expanded', !isCollapsed);
            
            // Update toggle label
            const menuLabel = menuToggle.querySelector('.menu-label');
            if (menuLabel) {
                menuLabel.textContent = isCollapsed ? 'SHOW MENU' : 'MENU';
            }
            
            // Adjust main content margins dynamically
            const elements = document.querySelectorAll('.dashboard-stats, .content-section, .content-section.full-width');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
            
            console.log('CD Sidebar toggled:', isCollapsed ? 'collapsed' : 'expanded');
        });
    }

    // Handle menu item clicks and update active state
    const menuLinks = document.querySelectorAll('.nav-link');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Remove active class from all menu links
            menuLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            const section = this.dataset.section;
            
            // Store active section in localStorage for persistence
            localStorage.setItem('activeCdSection', section);
            
            // Trigger custom event for section change
            window.dispatchEvent(new CustomEvent('cdMenuChanged', {
                detail: { section: section }
            }));
        });
    });
    
    // Initialize active section from localStorage or default to approvals
    const storedSection = localStorage.getItem('activeCdSection');
    const currentSection = storedSection || 'approvals';
    
    // Update active menu item
    const activeLink = document.querySelector(`.nav-link[data-section="${currentSection}"]`);
    if (activeLink) {
        menuLinks.forEach(l => l.classList.remove('active'));
        activeLink.classList.add('active');
    }
    
    // Store current section
    localStorage.setItem('activeCdSection', currentSection);
    
    // Trigger initial event
    window.dispatchEvent(new CustomEvent('cdMenuChanged', {
        detail: { section: currentSection }
    }));
});

// Function to get current active section
function getCurrentCdSection() {
    const storedSection = localStorage.getItem('activeCdSection');
    return storedSection || 'approvals';
}

// Function to check if a specific section is active
function isCdSection(sectionName) {
    return getCurrentCdSection() === sectionName;
}
</script>

<style>
/* Campus Director Sidebar Uniform Design */
.cd-sidebar {
    position: fixed;
    top: 80px;
    left: 0;
    width: 260px;
    height: calc(100vh - 80px);
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    z-index: 999;
    overflow-y: auto;
    overflow-x: hidden;
    transition: all 0.3s ease;
}

/* Collapsed State */
.cd-sidebar.collapsed {
    width: 60px;
}

.cd-sidebar.collapsed .menu-label {
    display: none;
}

.cd-sidebar.collapsed .nav-text {
    display: none;
}

.cd-sidebar.collapsed .nav-link {
    padding: 15px 10px;
    justify-content: center;
}

.cd-sidebar.collapsed .nav-icon {
    margin-right: 0;
}

.cd-sidebar .sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.cd-sidebar .menu-toggle {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 0;
    transition: opacity 0.3s ease;
}

.cd-sidebar .menu-toggle:hover {
    opacity: 0.8;
}

.cd-sidebar .menu-icon {
    font-size: 18px;
}

.cd-sidebar .sidebar-nav {
    padding: 10px 0;
}

.cd-sidebar .nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.cd-sidebar .nav-item {
    margin: 0;
}

.cd-sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    position: relative;
}

.cd-sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    border-left-color: rgba(255, 255, 255, 0.3);
}

.cd-sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: #60a5fa;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
}

.cd-sidebar .nav-icon {
    width: 20px;
    height: 20px;
    margin-right: 15px;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cd-sidebar .nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Responsive Design */
@media (max-width: 768px) {
    .cd-sidebar {
        width: 240px;
        transform: translateX(-100%);
    }
    
    .cd-sidebar.active {
        transform: translateX(0);
    }
    
    .cd-sidebar .nav-link {
        padding: 12px 15px;
        font-size: 13px;
    }
    
    .cd-sidebar .nav-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        font-size: 14px;
    }
}

/* Scrollbar Styling */
.cd-sidebar::-webkit-scrollbar {
    width: 4px;
}

.cd-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.cd-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

.cd-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Animation for active state changes */
.cd-sidebar .nav-link {
    position: relative;
}

.cd-sidebar .nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #60a5fa;
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.cd-sidebar .nav-link.active::before {
    transform: scaleY(1);
}

/* Focus states for accessibility */
.cd-sidebar .nav-link:focus {
    outline: 2px solid #60a5fa;
    outline-offset: -2px;
}

.cd-sidebar .menu-toggle:focus {
    outline: 2px solid #60a5fa;
    outline-offset: 2px;
}
</style>
@endsection

@section('main-content')

<!-- Header Section -->
<div class="approvals-header">
    <div class="header-content">
        <div class="header-info">
            <div class="header-title-wrapper">
                <div class="header-icon-badge">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="header-text-content">
                    <h1>Final Approvals Dashboard</h1>
                    <p>Review and approve SAS-approved applications for final authorization</p>
                </div>
            </div>
        </div>
        <div class="header-stats" id="approvalStats">
            <!-- Stats will be loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="dashboard-stats">
    <div class="stat-card pending" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-badge">New</div>
        </div>
        <div class="stat-content">
            <h3 id="pendingCount">0</h3>
            <p>Pending Review</p>
            <div class="stat-trend">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card under-review" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <i class="fas fa-eye"></i>
            </div>
        </div>
        <div class="stat-content">
            <h3 id="underReviewCount">0</h3>
            <p>Under Review</p>
            <div class="stat-trend">
                <i class="fas fa-minus"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card approved" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-content">
            <h3 id="approvedCount">0</h3>
            <p>Finally Approved</p>
            <div class="stat-trend success">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card high-priority" data-aos="fade-up" data-aos-delay="400">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-pulse"></div>
        </div>
        <div class="stat-content">
            <h3 id="highPriorityCount">0</h3>
            <p>High Priority</p>
            <div class="stat-trend warning">
                <i class="fas fa-exclamation"></i>
            </div>
        </div>
    </div>
</div>

<!-- Applications Table Section -->
<div class="content-section full-width" data-aos="fade-up" data-aos-delay="500">
    <div class="section-header">
        <div class="section-title-wrapper">
            <div class="section-icon">
                <i class="fas fa-list"></i>
            </div>
            <h3>SAS Approved Applications</h3>
        </div>
        <div class="header-actions">
            <div class="filter-group">
                <label><i class="fas fa-filter"></i></label>
                <select id="statusFilter" class="filter-select">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="under_review">Under Review</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="revision_needed">Revision Needed</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-flag"></i></label>
                <select id="priorityFilter" class="filter-select">
                    <option value="">All Priorities</option>
                    <option value="urgent">Urgent</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
            
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Search applications...">
            </div>
        </div>
    </div>

    <div class="table-container">
        <table id="approvalsTable" class="data-table">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>SAS Status</th>
                    <th>CD Status</th>
                    <th>Priority</th>
                    <th>Important Dates</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data populated by DataTables -->
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<style>
:root {
    --primary: #0a567f;
    --primary-light: #1177bb;
    --success: #28a745;
    --success-light: #5cb85c;
    --warning: #ffc107;
    --warning-light: #ffd54f;
    --danger: #dc3545;
    --danger-light: #f44336;
    --info: #17a2b8;
    --info-light: #00acc1;
    --secondary: #6c757d;
    --bg: #f0f4f8;
    --card-bg: #ffffff;
    --text-primary: #2c3e50;
    --text-secondary: #6c757d;
    --border-color: #e1e8ed;
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: linear-gradient(135deg, #f0f4f8 0%, #e8eef3 100%);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    color: var(--text-primary);
    line-height: 1.6;
}

/* Header Styles */
.approvals-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
    color: white;
    padding: 40px 30px;
    margin: -20px -20px 40px -20px;
    border-radius: 0 0 24px 24px;
    box-shadow: 0 10px 40px rgba(30, 58, 138, 0.2);
    position: relative;
    overflow: hidden;
}

.approvals-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)" /></svg>');
    opacity: 0.3;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1400px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.header-title-wrapper {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-icon-badge {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    transition: var(--transition);
}

.header-icon-badge:hover {
    transform: scale(1.05) rotate(5deg);
    background: rgba(255, 255, 255, 0.25);
}

.header-text-content h1 {
    margin: 0 0 8px 0;
    font-size: 32px;
    font-weight: 700;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.header-text-content p {
    margin: 0;
    font-size: 15px;
    opacity: 0.95;
    font-weight: 400;
    letter-spacing: 0.2px;
}

/* Dashboard Stats */
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin: 0 20px 40px 270px;
}

.stat-card {
    background: var(--card-bg);
    padding: 28px 24px;
    border-radius: 16px;
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    transition: var(--transition);
    border: 1px solid var(--border-color);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    transition: var(--transition);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: transparent;
}

.stat-card.pending::before {
    background: linear-gradient(180deg, var(--warning), var(--warning-light));
}

.stat-card.under-review::before {
    background: linear-gradient(180deg, var(--info), var(--info-light));
}

.stat-card.approved::before {
    background: linear-gradient(180deg, var(--success), var(--success-light));
}

.stat-card.high-priority::before {
    background: linear-gradient(180deg, var(--danger), var(--danger-light));
}

.stat-icon-wrapper {
    position: relative;
    flex-shrink: 0;
}

.stat-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: white;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
}

.stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(5deg);
}

.stat-card.pending .stat-icon {
    background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
}

.stat-card.under-review .stat-icon {
    background: linear-gradient(135deg, #17a2b8 0%, #00acc1 100%);
}

.stat-card.approved .stat-icon {
    background: linear-gradient(135deg, #28a745 0%, #5cb85c 100%);
}

.stat-card.high-priority .stat-icon {
    background: linear-gradient(135deg, #dc3545 0%, #f44336 100%);
}

.stat-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #ff4757;
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(255, 71, 87, 0.4);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.stat-pulse {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    border-radius: 16px;
    border: 2px solid rgba(220, 53, 69, 0.5);
    transform: translate(-50%, -50%);
    animation: pulseBorder 2s infinite;
}

@keyframes pulseBorder {
    0% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 1;
    }
    100% {
        transform: translate(-50%, -50%) scale(1.3);
        opacity: 0;
    }
}

.stat-content {
    flex: 1;
    position: relative;
}

.stat-content h3 {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0 0 6px 0;
    color: var(--text-primary);
    line-height: 1;
    letter-spacing: -1px;
}

.stat-content p {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 8px;
    padding: 4px 10px;
    background: rgba(108, 117, 125, 0.1);
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    color: var(--text-secondary);
}

.stat-trend.success {
    background: rgba(40, 167, 69, 0.1);
    color: var(--success);
}

.stat-trend.warning {
    background: rgba(255, 193, 7, 0.1);
    color: var(--warning);
}

/* Content Section */
.content-section {
    background: var(--card-bg);
    padding: 32px;
    border-radius: 20px;
    margin: 20px 20px 20px 270px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    transition: var(--transition);
}

.content-section:hover {
    box-shadow: var(--shadow-md);
}

.content-section.full-width {
    margin-left: 270px;
    margin-right: 20px;
    width: calc(100% - 290px);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--border-color);
    flex-wrap: wrap;
    gap: 20px;
}

.section-title-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(10, 86, 127, 0.2);
}

.section-header h3 {
    margin: 0;
    color: var(--text-primary);
    font-size: 22px;
    font-weight: 700;
    flex-shrink: 0;
    letter-spacing: -0.3px;
}

.header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--bg);
    padding: 8px 12px;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    transition: var(--transition);
}

.filter-group:hover {
    border-color: var(--primary);
    background: white;
}

.filter-group label {
    color: var(--text-secondary);
    font-size: 14px;
    margin: 0;
}

.filter-select {
    padding: 8px 12px;
    border: none;
    background: transparent;
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    min-width: 140px;
}

.filter-select:focus {
    outline: none;
}

.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.search-wrapper i {
    position: absolute;
    left: 14px;
    color: var(--text-secondary);
    font-size: 14px;
    pointer-events: none;
}

.search-input {
    padding: 10px 16px 10px 40px;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    font-size: 14px;
    transition: var(--transition);
    min-width: 200px;
    background: white;
    color: var(--text-primary);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(10, 86, 127, 0.1);
}

.search-input::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

/* Table Styles */
.table-container {
    overflow-x: auto;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    width: 100%;
    background: white;
}

#approvalsTable {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
    min-width: 1200px;
}

#approvalsTable th {
    background: linear-gradient(180deg, #f8f9fa 0%, #f1f3f5 100%);
    padding: 18px 16px;
    font-weight: 700;
    color: var(--text-primary);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--border-color);
    text-align: left;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 10;
}

/* Specific column widths for better layout */
#approvalsTable th:nth-child(1) { width: 25%; } /* Organization */
#approvalsTable th:nth-child(2) { width: 12%; } /* SAS Status */
#approvalsTable th:nth-child(3) { width: 12%; } /* CD Status */
#approvalsTable th:nth-child(4) { width: 10%; } /* Priority */
#approvalsTable th:nth-child(5) { width: 25%; } /* Important Dates */
#approvalsTable th:nth-child(6) { width: 16%; } /* Actions */

#approvalsTable td {
    padding: 18px 16px;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
    word-wrap: break-word;
    transition: var(--transition);
}

#approvalsTable tbody tr {
    transition: var(--transition);
}

#approvalsTable tbody tr:hover {
    background: linear-gradient(90deg, rgba(10, 86, 127, 0.02) 0%, rgba(10, 86, 127, 0.04) 100%);
    transform: scale(1.001);
}

#approvalsTable tbody tr:last-child td {
    border-bottom: none;
}

.org-info strong {
    display: block;
    color: var(--text-primary);
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 4px;
    letter-spacing: -0.2px;
}

.org-info small {
    color: var(--text-secondary);
    font-size: 12px;
    line-height: 1.5;
    display: block;
}

.date-info small {
    display: block;
    line-height: 1.4;
    margin-bottom: 2px;
}

/* Badge Styles */
.badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid transparent;
    transition: var(--transition);
}

.badge:hover {
    transform: scale(1.05);
}

.badge-success {
    background: linear-gradient(135deg, #d4edda 0%, #b8e6c0 100%);
    color: #155724;
    border-color: #c3e6cb;
}

.badge-success::before {
    content: '\2713';
    font-weight: bold;
}

.badge-warning {
    background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
    color: #856404;
    border-color: #ffeaa7;
}

.badge-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #b8e1e9 100%);
    color: #0c5460;
    border-color: #bee5eb;
}

.badge-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5b8bd 100%);
    color: #721c24;
    border-color: #f5c6cb;
}

.badge-secondary {
    background: linear-gradient(135deg, #e2e3e5 0%, #d6d8db 100%);
    color: #383d41;
    border-color: #c8cbcf;
}

.badge-light {
    background: linear-gradient(135deg, #fefefe 0%, #f8f9fa 100%);
    color: #6c757d;
    border: 1px solid var(--border-color);
}

.badge-dark {
    background: linear-gradient(135deg, #343a40 0%, #23272b 100%);
    color: #fff;
    border-color: #1d2124;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* Button group for action buttons in table */
.btn-group {
    display: inline-flex;
    gap: 4px;
}

.btn-group .btn {
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
}

.btn-group .btn-info {
    background: #17a2b8;
    color: white;
}

.btn-group .btn-success {
    background: #28a745;
    color: white;
}

.btn-group .btn-danger {
    background: #dc3545;
    color: white;
}

.btn-group .btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-group .btn:hover {
    opacity: 0.85;
    transform: translateY(-1px);
}

.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn:hover::before {
    width: 300px;
    height: 300px;
}

.btn-info {
    background: linear-gradient(135deg, var(--info) 0%, var(--info-light) 100%);
    color: white;
    border: 1px solid transparent;
}

.btn-info:hover {
    background: linear-gradient(135deg, #138496 0%, var(--info) 100%);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    color: white;
    text-decoration: none;
}

.btn-info:active {
    transform: translateY(0);
}

/* Responsive Adjustments */
@media (max-width: 1200px) {
    .dashboard-stats {
        grid-template-columns: repeat(2, 1fr);
        margin: 0 20px 30px 270px;
    }
    
    .content-section {
        margin: 20px 10px 20px 270px;
    }
    
    .content-section.full-width {
        width: calc(100% - 280px);
    }
}

@media (max-width: 768px) {
    .dashboard-stats {
        grid-template-columns: 1fr;
        margin: 0 20px 30px 80px;
    }
    
    .content-section {
        margin: 20px 10px 20px 80px;
        padding: 20px;
    }
    
    .content-section.full-width {
        margin-left: 80px;
        margin-right: 10px;
        width: calc(100% - 90px);
    }
    
    .section-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .header-actions {
        justify-content: flex-start;
        flex-wrap: wrap;
    }
    
    .search-input, .filter-select {
        min-width: unset;
        flex: 1;
        min-width: 120px;
    }
    
    #approvalsTable {
        min-width: 800px; /* Reduce minimum width for mobile */
    }
    
    /* Stack table information on mobile */
    .org-info, .date-info {
        font-size: 12px;
        line-height: 1.3;
    }
    
    .action-buttons .btn {
        padding: 6px 8px;
        font-size: 11px;
    }
}

@media (max-width: 480px) {
    .dashboard-stats {
        margin: 0 10px 20px 80px;
    }
    
    .content-section {
        margin: 20px 5px 20px 80px;
        padding: 15px;
    }
    
    .content-section.full-width {
        margin-left: 80px;
        margin-right: 5px;
        width: calc(100% - 85px);
    }
    
    #approvalsTable {
        min-width: 600px;
        font-size: 12px;
    }
    
    #approvalsTable th,
    #approvalsTable td {
        padding: 8px 6px;
    }
}

/* DataTables Custom Styling */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    margin-top: 15px;
}

.dataTables_wrapper .dataTables_filter input {
    display: none; /* Hide default search, using custom */
}

.page-link {
    color: var(--primary);
}

.page-item.active .page-link {
    background-color: var(--primary);
    border-color: var(--primary);
}
</style>
@endpush

@push('scripts')
<!-- Include Required Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Initializing CD Approvals Dashboard...');
    
    // Setup CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    // Initialize DataTable
    let table = $('#approvalsTable').DataTable({
        processing: true,
        serverSide: false,
        responsive: true,
        scrollX: true, // Enable horizontal scrolling
        autoWidth: false, // Disable auto width calculation
        ajax: {
            url: '{{ route("cd.approvals.data") }}',
            type: 'GET',
            data: function(d) {
                return {
                    status: $('#statusFilter').val() || 'all',
                    priority: $('#priorityFilter').val() || 'all',
                    search: $('#searchInput').val() || ''
                };
            },
            dataSrc: function(json) {
                console.log('CD Data received:', json);
                if (json.data) {
                    return json.data;
                } else {
                    console.error('No data property in response:', json);
                    return [];
                }
            },
            error: function(xhr, error, code) {
                console.error('DataTable AJAX error:', {xhr, error, code});
                showToast('Error loading applications: ' + error, 'error');
                return [];
            }
        },
        columnDefs: [
            { width: "25%", targets: 0 }, // Organization
            { width: "12%", targets: 1 }, // SAS Status
            { width: "12%", targets: 2 }, // CD Status
            { width: "10%", targets: 3 }, // Priority
            { width: "25%", targets: 4 }, // Important Dates
            { width: "16%", targets: 5, className: "text-center" }, // Actions
        ],
        columns: [
            { 
                data: 'organization_name', 
                name: 'organization_name',
                orderable: true,
                render: function(data, type, row) {
                    return '<div class="org-info">' +
                           '<strong>' + (data || 'N/A') + '</strong><br>' +
                           '<small class="text-muted">' + (row.abbreviation || '') + '</small>' +
                           '</div>';
                }
            },
            { 
                data: 'sas_approval', 
                name: 'sas_approval_status', 
                orderable: false,
                searchable: false
            },
            { 
                data: 'cd_status', 
                name: 'cd_approval_status', 
                orderable: true,
                searchable: false
            },
            { 
                data: 'priority', 
                name: 'priority_level', 
                orderable: true,
                searchable: false
            },
            { 
                data: null,
                name: 'dates',
                orderable: true,
                render: function(data, type, row) {
                    return '<div class="date-info">' +
                           '<small><strong>SAS Approved:</strong><br>' + (row.sas_approved_at || 'N/A') + '</small><br>' +
                           '<small><strong>CD Reviewed:</strong><br>' + (row.cd_reviewed_at || 'Not reviewed') + '</small>' +
                           '</div>';
                }
            },
            { 
                data: 'id',
                name: 'actions',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    return '<button onclick="viewCdApplication(\'' + data + '\')" class="btn btn-sm btn-info" title="View Details"><i class="fas fa-eye"></i> View</button>';
                }
            }
        ],
        order: [[4, 'desc']], // Sort by dates column
        pageLength: 25,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6">>rtip',
        language: {
            processing: '<i class="fas fa-spinner fa-spin"></i> Loading applications...',
            emptyTable: 'No SAS-approved applications found',
            zeroRecords: 'No matching applications found',
            info: 'Showing _START_ to _END_ of _TOTAL_ applications',
            infoEmpty: 'Showing 0 to 0 of 0 applications',
            infoFiltered: '(filtered from _MAX_ total applications)'
        },
        drawCallback: function(settings) {
            console.log('DataTable draw completed. Rows:', settings.aoData.length);
        }
    });

    // Custom search with debounce
    let searchTimer;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            console.log('Reloading table due to search...');
            table.ajax.reload();
        }, 500);
    });

    // Filter handlers
    $('#statusFilter, #priorityFilter').on('change', function() {
        console.log('Reloading table due to filter change...');
        table.ajax.reload();
    });

    // Load statistics immediately
    loadApprovalStatistics();
    
    // Auto-refresh stats every 30 seconds
    setInterval(loadApprovalStatistics, 30000);
    
    console.log('CD Approvals DataTable initialized successfully');
});

function loadApprovalStatistics() {
    console.log('Loading CD approval statistics...');
    
    $.ajax({
        url: '{{ route("cd.approvals.statistics") }}',
        type: 'GET',
        success: function(data) {
            console.log('CD Statistics received:', data);
            $('#pendingCount').text(data.pending || 0);
            $('#underReviewCount').text(data.under_review || 0);
            $('#approvedCount').text(data.approved || 0);
            $('#highPriorityCount').text(data.high_priority || 0);
        },
        error: function(xhr, status, error) {
            console.error('Failed to load CD approval statistics:', {xhr, status, error});
            // Set default values on error
            $('#pendingCount').text('0');
            $('#underReviewCount').text('0');
            $('#approvedCount').text('0');
            $('#highPriorityCount').text('0');
        }
    });
}

// Toast notification system
function showToast(message, type = 'success') {
    const toast = $(`
        <div class="toast-notification toast-${type}">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
            <span>${message}</span>
        </div>
    `);
    
    $('body').append(toast);
    
    setTimeout(() => {
        toast.addClass('show');
    }, 100);
    
    setTimeout(() => {
        toast.removeClass('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
@endpush

@endsection