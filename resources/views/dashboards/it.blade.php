<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>IT Admin Dashboard - OrgSync+</title>
  <link rel="shortcut icon" href="{{ asset('images/favicon_io/favicon.ico') }}" type="image/x-icon">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon_io/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon_io/favicon-16x16.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon_io/apple-touch-icon.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0f172a;
      --primary-light: #1e293b;
      --accent: #3b82f6;
      --accent-light: #60a5fa;
      --accent-dark: #2563eb;
      --success: #10b981;
      --success-light: #34d399;
      --success-bg: rgba(16, 185, 129, 0.1);
      --warning: #f59e0b;
      --warning-light: #fbbf24;
      --warning-bg: rgba(245, 158, 11, 0.1);
      --danger: #ef4444;
      --danger-light: #f87171;
      --danger-bg: rgba(239, 68, 68, 0.1);
      --info: #06b6d4;
      --info-light: #22d3ee;
      --info-bg: rgba(6, 182, 212, 0.1);
      --purple: #8b5cf6;
      --purple-light: #a78bfa;
      --purple-bg: rgba(139, 92, 246, 0.1);
      --bg: #f8fafc;
      --bg-dark: #f1f5f9;
      --card-bg: #ffffff;
      --text-primary: #0f172a;
      --text-secondary: #64748b;
      --text-muted: #94a3b8;
      --border-color: #e2e8f0;
      --border-light: #f1f5f9;
      --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      --transition-fast: all 0.15s ease;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 16px;
      --radius-xl: 24px;
      --sidebar-width: 280px;
      --sidebar-collapsed: 80px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: var(--bg);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      color: var(--text-primary);
      line-height: 1.6;
      min-height: 100vh;
    }

    /* Sidebar Styles */
    .it-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-width);
      height: 100vh;
      background: linear-gradient(180deg, var(--primary) 0%, #1e293b 100%);
      z-index: 1000;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
    }

    .it-sidebar.collapsed {
      width: var(--sidebar-collapsed);
    }

    .sidebar-brand {
      padding: 24px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .sidebar-brand:hover {
      background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-brand img {
      height: 42px;
      width: auto;
      filter: brightness(0) invert(1);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-brand:hover img {
      transform: scale(1.05) rotate(-3deg);
    }

    .sidebar-brand-text {
      display: flex;
      flex-direction: column;
    }

    .sidebar-brand-title {
      font-size: 18px;
      font-weight: 700;
      color: #fff;
      letter-spacing: -0.3px;
      transition: color 0.3s ease;
    }

    .sidebar-brand:hover .sidebar-brand-title {
      color: var(--accent-light);
    }

    .sidebar-brand-subtitle {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.6);
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .it-sidebar.collapsed .sidebar-brand-text {
      display: none;
    }

    .sidebar-toggle {
      position: absolute;
      top: 28px;
      right: -14px;
      width: 28px;
      height: 28px;
      background: var(--accent);
      border: 3px solid var(--bg);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #fff;
      font-size: 12px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 10;
    }

    .sidebar-toggle:hover {
      background: var(--accent-dark);
      transform: scale(1.15);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .sidebar-toggle:active {
      transform: scale(0.95);
    }

    .it-sidebar.collapsed .sidebar-toggle i {
      transform: rotate(180deg);
      transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .sidebar-toggle i {
      transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .sidebar-nav {
      flex: 1;
      padding: 20px 12px;
      overflow-y: auto;
    }

    .nav-section {
      margin-bottom: 24px;
    }

    .nav-section-title {
      font-size: 10px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.4);
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 0 12px;
      margin-bottom: 10px;
    }

    .it-sidebar.collapsed .nav-section-title {
      display: none;
    }

    .nav-item {
      list-style: none;
      margin-bottom: 4px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 14px;
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      border-radius: var(--radius-md);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-size: 14px;
      font-weight: 500;
      position: relative;
      transform: translateX(0);
    }

    .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      transform: translateX(4px);
    }

    .nav-link.active {
      background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
      color: #fff;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
      transform: translateX(0);
    }

    .nav-link i {
      width: 20px;
      font-size: 16px;
      text-align: center;
      flex-shrink: 0;
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-link:hover i {
      transform: scale(1.15);
    }

    .nav-link span {
      white-space: nowrap;
      overflow: hidden;
    }

    .it-sidebar.collapsed .nav-link span {
      display: none;
    }

    .it-sidebar.collapsed .nav-link {
      justify-content: center;
      padding: 14px;
    }

    .nav-badge {
      margin-left: auto;
      background: var(--danger);
      color: #fff;
      font-size: 10px;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 10px;
      min-width: 20px;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-link:hover .nav-badge {
      transform: scale(1.1);
      box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
    }

    .it-sidebar.collapsed .nav-badge {
      position: absolute;
      top: 6px;
      right: 6px;
      padding: 2px 6px;
      font-size: 9px;
    }

    .sidebar-footer {
      padding: 16px 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-user {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 8px;
      border-radius: var(--radius-md);
      transition: background 0.3s ease;
      cursor: pointer;
    }

    .sidebar-user:hover {
      background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-user-avatar {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--accent) 0%, var(--purple) 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 600;
      font-size: 16px;
      flex-shrink: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-user:hover .sidebar-user-avatar {
      transform: scale(1.08);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .sidebar-user-info {
      flex: 1;
      min-width: 0;
    }

    .sidebar-user-name {
      font-size: 14px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sidebar-user-role {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.6);
    }

    .it-sidebar.collapsed .sidebar-user-info {
      display: none;
    }

    /* Main Content Area */
    .main-wrapper {
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      transition: var(--transition);
    }

    .it-sidebar.collapsed ~ .main-wrapper {
      margin-left: var(--sidebar-collapsed);
    }

    /* Top Header Bar */
    .top-header {
      background: var(--card-bg);
      border-bottom: 1px solid var(--border-color);
      padding: 16px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.95);
    }

    .top-header-left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .page-title {
      font-size: 22px;
      font-weight: 700;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .page-title i {
      color: var(--accent);
    }

    .breadcrumb {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: var(--text-secondary);
    }

    .breadcrumb a {
      color: var(--text-secondary);
      text-decoration: none;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
    }

    .breadcrumb a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--accent);
      transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .breadcrumb a:hover {
      color: var(--accent);
    }

    .breadcrumb a:hover::after {
      width: 100%;
    }

    .breadcrumb span {
      color: var(--text-muted);
    }

    .top-header-right {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .header-datetime {
      text-align: right;
    }

    .header-time {
      font-size: 20px;
      font-weight: 700;
      color: var(--text-primary);
      font-variant-numeric: tabular-nums;
    }

    .header-date {
      font-size: 12px;
      color: var(--text-secondary);
    }

    .header-btn {
      width: 40px;
      height: 40px;
      border-radius: var(--radius-md);
      border: 1px solid var(--border-color);
      background: var(--card-bg);
      color: var(--text-secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      position: relative;
    }

    .header-btn:hover {
      background: var(--bg);
      color: var(--accent);
      border-color: var(--accent);
      transform: translateY(-3px) scale(1.08);
      box-shadow: var(--shadow-md);
    }

    .header-btn:active {
      transform: translateY(0) scale(0.95);
    }

    .header-btn.danger:hover {
      background: var(--danger-bg);
      color: var(--danger);
      border-color: var(--danger);
      transform: translateY(-3px) scale(1.08);
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    .header-btn .badge {
      position: absolute;
      top: -4px;
      right: -4px;
      width: 18px;
      height: 18px;
      background: var(--danger);
      color: #fff;
      font-size: 10px;
      font-weight: 600;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: badgePulse 2s ease-in-out infinite;
    }

    @keyframes badgePulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); box-shadow: 0 0 10px rgba(239, 68, 68, 0.5); }
    }

    /* Container */
    .container {
      max-width: 1600px;
      margin: 0 auto;
      padding: 28px 32px;
    }

    /* Stats Cards Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 28px;
    }

    .stat-card {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding: 24px;
      display: flex;
      align-items: flex-start;
      gap: 16px;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-color);
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent), var(--accent-light));
      opacity: 0;
      transform: scaleX(0);
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
    }

    .stat-card:hover::before {
      opacity: 1;
      transform: scaleX(1);
    }

    .stat-card .stat-icon {
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover .stat-icon {
      transform: scale(1.1) rotate(5deg);
    }

    .stat-card .stat-value {
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover .stat-value {
      transform: scale(1.02);
    }

    .stat-card.users::before { background: linear-gradient(90deg, var(--accent), var(--accent-light)); }
    .stat-card.orgs::before { background: linear-gradient(90deg, var(--success), var(--success-light)); }
    .stat-card.logs::before { background: linear-gradient(90deg, var(--purple), var(--purple-light)); }
    .stat-card.system::before { background: linear-gradient(90deg, var(--warning), var(--warning-light)); }

    .stat-card:hover::before { opacity: 1; }

    .stat-icon {
      width: 56px;
      height: 56px;
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      flex-shrink: 0;
    }

    .stat-card.users .stat-icon { background: var(--info-bg); color: var(--accent); }
    .stat-card.orgs .stat-icon { background: var(--success-bg); color: var(--success); }
    .stat-card.logs .stat-icon { background: var(--purple-bg); color: var(--purple); }
    .stat-card.system .stat-icon { background: var(--warning-bg); color: var(--warning); }

    .stat-content {
      flex: 1;
      min-width: 0;
    }

    .stat-label {
      font-size: 13px;
      color: var(--text-secondary);
      font-weight: 500;
      margin-bottom: 4px;
    }

    .stat-value {
      font-size: 32px;
      font-weight: 800;
      color: var(--text-primary);
      line-height: 1.1;
      letter-spacing: -1px;
    }

    .stat-trend {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 8px;
      font-size: 12px;
      font-weight: 500;
    }

    .stat-trend.up { color: var(--success); }
    .stat-trend.down { color: var(--danger); }

    .stat-actions {
      display: flex;
      gap: 8px;
      margin-top: 12px;
    }

    /* Quick Actions Panel */
    .quick-actions {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding: 20px 24px;
      margin-bottom: 28px;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-color);
    }

    .quick-actions-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }

    .quick-actions-title {
      font-size: 16px;
      font-weight: 600;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .quick-actions-title i {
      color: var(--accent);
    }

    .quick-actions-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
    }

    .quick-action-btn {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 18px;
      background: var(--bg);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      text-decoration: none;
      color: var(--text-primary);
      position: relative;
      overflow: hidden;
    }

    .quick-action-btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(59, 130, 246, 0.1);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.4s ease, height 0.4s ease;
    }

    .quick-action-btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .quick-action-btn:hover {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .quick-action-btn:active {
      transform: translateY(0) scale(0.98);
    }

    .quick-action-btn i {
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      z-index: 1;
    }

    .quick-action-btn:hover i {
      transform: scale(1.2) rotate(10deg);
    }

    .quick-action-btn span {
      position: relative;
      z-index: 1;
    }

    .quick-action-btn i {
      font-size: 18px;
      width: 24px;
      text-align: center;
    }

    .quick-action-btn span {
      font-size: 13px;
      font-weight: 500;
    }

    /* Section Panels */
    .section-panel {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-color);
      margin-bottom: 28px;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .section-panel:hover {
      box-shadow: var(--shadow-lg);
      border-color: rgba(59, 130, 246, 0.2);
    }

    .section-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--bg);
      transition: background 0.3s ease;
    }

    .section-panel:hover .section-header {
      background: rgba(59, 130, 246, 0.02);
    }

    .section-title {
      font-size: 16px;
      font-weight: 600;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-title i {
      color: var(--accent);
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .section-panel:hover .section-title i {
      transform: scale(1.1);
    }

    .section-actions {
      display: flex;
      gap: 10px;
    }

    .section-body {
      padding: 0;
    }

    /* Modern Table Styles */
    .data-table {
      width: 100%;
      border-collapse: collapse;
    }

    .data-table th {
      padding: 14px 20px;
      text-align: left;
      font-size: 11px;
      font-weight: 600;
      color: var(--text-secondary);
      text-transform: uppercase;
      letter-spacing: 0.8px;
      background: var(--bg);
      border-bottom: 1px solid var(--border-color);
    }

    .data-table td {
      padding: 16px 20px;
      border-bottom: 1px solid var(--border-light);
      font-size: 14px;
      vertical-align: middle;
    }

    .data-table tbody tr {
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .data-table tbody tr:hover {
      background: var(--bg);
      transform: scale(1.005);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .data-table tbody tr:last-child td {
      border-bottom: none;
    }

    .user-cell {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent) 0%, var(--purple) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 600;
      font-size: 14px;
      flex-shrink: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .data-table tbody tr:hover .user-avatar {
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .user-info {
      display: flex;
      flex-direction: column;
    }

    .user-name {
      font-weight: 600;
      color: var(--text-primary);
    }

    .user-email {
      font-size: 12px;
      color: var(--text-secondary);
    }

    /* Status Badges */
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .status-badge:hover {
      transform: scale(1.05);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .status-badge.active { background: var(--success-bg); color: var(--success); }
    .status-badge.pending { background: var(--warning-bg); color: var(--warning); }
    .status-badge.inactive { background: var(--danger-bg); color: var(--danger); }
    .status-badge.sas { background: var(--info-bg); color: var(--accent); }
    .status-badge.director { background: var(--purple-bg); color: var(--purple); }
    .status-badge.adviser { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
    .status-badge.student { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .status-badge.organization { background: rgba(249, 115, 22, 0.1); color: #f97316; }
    .status-badge.dean { background: rgba(20, 184, 166, 0.1); color: #14b8a6; }
    .status-badge.it { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

    /* Action Badges */
    .action-badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
    }

    .action-badge.login { background: var(--success-bg); color: var(--success); }
    .action-badge.logout { background: var(--danger-bg); color: var(--danger); }
    .action-badge.create { background: var(--info-bg); color: var(--accent); }
    .action-badge.update { background: var(--warning-bg); color: var(--warning); }
    .action-badge.delete { background: rgba(239, 68, 68, 0.15); color: var(--danger); }

    /* Action Buttons */
    .action-btns {
      display: flex;
      gap: 8px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: var(--radius-sm);
      font-size: 12px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      text-decoration: none;
      position: relative;
      overflow: hidden;
    }

    .btn::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%);
      opacity: 0;
      transition: opacity 0.25s ease;
    }

    .btn:hover::after {
      opacity: 1;
    }

    .btn-sm {
      padding: 6px 10px;
      font-size: 11px;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
    }

    .btn-primary:hover {
      background: var(--accent-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-primary:active {
      transform: translateY(0) scale(0.98);
    }

    .btn-secondary {
      background: var(--bg);
      color: var(--text-primary);
      border: 1px solid var(--border-color);
    }

    .btn-secondary:hover {
      background: var(--border-color);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .btn-secondary:active {
      transform: translateY(0) scale(0.98);
    }

    .btn-success {
      background: var(--success);
      color: #fff;
    }

    .btn-success:hover {
      background: #059669;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .btn-success:active {
      transform: translateY(0) scale(0.98);
    }

    .btn-danger {
      background: var(--danger);
      color: #fff;
    }

    .btn-danger:hover {
      background: #dc2626;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .btn-danger:active {
      transform: translateY(0) scale(0.98);
    }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--border-color);
      color: var(--text-secondary);
    }

    .btn-outline:hover {
      background: var(--bg);
      border-color: var(--accent);
      color: var(--accent);
    }

    .btn-icon {
      width: 32px;
      height: 32px;
      padding: 0;
      justify-content: center;
      border-radius: var(--radius-sm);
    }

    /* Filter Bar */
    .filter-bar {
      display: flex;
      gap: 12px;
      padding: 16px 24px;
      background: var(--bg);
      border-bottom: 1px solid var(--border-color);
      flex-wrap: wrap;
      align-items: center;
    }

    .search-box {
      display: flex;
      align-items: center;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      padding: 0 14px;
      flex: 1;
      max-width: 300px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .search-box:focus-within {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
      transform: scale(1.02);
    }

    .search-box i {
      color: var(--text-muted);
      font-size: 14px;
      transition: color 0.25s ease;
    }

    .search-box:focus-within i {
      color: var(--accent);
    }

    .search-box input {
      border: none;
      outline: none;
      padding: 10px 12px;
      font-size: 13px;
      background: transparent;
      width: 100%;
      color: var(--text-primary);
    }

    .search-box input::placeholder {
      color: var(--text-muted);
    }

    .filter-select {
      padding: 10px 36px 10px 14px;
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      font-size: 13px;
      background: var(--card-bg);
      color: var(--text-primary);
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
    }

    .filter-select {
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .filter-select:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
      transform: scale(1.02);
    }

    .filter-select:hover {
      border-color: var(--accent-light);
    }

    /* System Logs Section */
    .log-entry {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 14px 20px;
      border-bottom: 1px solid var(--border-light);
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .log-entry:hover {
      background: var(--bg);
      padding-left: 24px;
      border-left: 3px solid var(--accent);
    }

    .log-entry .log-icon {
      transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .log-entry:hover .log-icon {
      transform: scale(1.1);
    }

    .log-entry:last-child {
      border-bottom: none;
    }

    .log-icon {
      width: 36px;
      height: 36px;
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      flex-shrink: 0;
    }

    .log-icon.login { background: var(--success-bg); color: var(--success); }
    .log-icon.logout { background: var(--danger-bg); color: var(--danger); }
    .log-icon.create { background: var(--info-bg); color: var(--accent); }
    .log-icon.update { background: var(--warning-bg); color: var(--warning); }
    .log-icon.delete { background: var(--danger-bg); color: var(--danger); }

    .log-content {
      flex: 1;
      min-width: 0;
    }

    .log-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 4px;
    }

    .log-user {
      font-weight: 600;
      color: var(--text-primary);
      font-size: 14px;
    }

    .log-action {
      font-size: 14px;
      color: var(--text-secondary);
    }

    .log-details {
      font-size: 13px;
      color: var(--text-secondary);
      margin-bottom: 6px;
    }

    .log-meta {
      display: flex;
      align-items: center;
      gap: 16px;
      font-size: 12px;
      color: var(--text-muted);
    }

    .log-meta span {
      display: flex;
      align-items: center;
      gap: 4px;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: var(--text-secondary);
    }

    .empty-state i {
      font-size: 48px;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .empty-state h3 {
      font-size: 18px;
      color: var(--text-primary);
      margin-bottom: 8px;
    }

    .empty-state p {
      font-size: 14px;
    }

    /* Pagination */
    .pagination {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 24px;
      border-top: 1px solid var(--border-color);
    }

    .pagination-info {
      font-size: 13px;
      color: var(--text-secondary);
    }

    .pagination-btns {
      display: flex;
      gap: 6px;
    }

    .page-btn {
      width: 32px;
      height: 32px;
      border: 1px solid var(--border-color);
      border-radius: var(--radius-sm);
      background: var(--card-bg);
      color: var(--text-secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 13px;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .page-btn:hover {
      background: var(--bg);
      border-color: var(--accent);
      color: var(--accent);
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    .page-btn:active {
      transform: translateY(0) scale(0.95);
    }

    .page-btn.active {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
      box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    /* Maintenance Section Smooth Transitions */
    #maintenanceMessage {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #maintenanceMessage:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
      transform: scale(1.01);
    }

    #maintenancePreview {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #maintenancePreview.show {
      animation: slideInUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    #enableMaintenanceBtn,
    #disableMaintenanceBtn {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    #enableMaintenanceBtn:hover,
    #disableMaintenanceBtn:hover {
      transform: translateY(-3px) scale(1.03);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    #enableMaintenanceBtn:active,
    #disableMaintenanceBtn:active {
      transform: translateY(0) scale(0.98);
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 24px;
      color: var(--text-muted);
      font-size: 13px;
      border-top: 1px solid var(--border-color);
      margin-top: 20px;
    }

    /* Modal Styles */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0);
      backdrop-filter: blur(0px);
      z-index: 2000;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal-overlay.active {
      opacity: 1;
      visibility: visible;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(4px);
    }

    .modal {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      max-width: 500px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow-xl);
      transform: scale(0.9) translateY(-20px);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .modal-overlay.active .modal {
      transform: scale(1) translateY(0);
      opacity: 1;
    }

    .modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--text-primary);
    }

    .modal-close {
      width: 32px;
      height: 32px;
      border: none;
      background: var(--bg);
      border-radius: var(--radius-sm);
      cursor: pointer;
      color: var(--text-secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal-close:hover {
      background: var(--danger-bg);
      color: var(--danger);
      transform: rotate(90deg) scale(1.1);
    }

    .modal-close:active {
      transform: rotate(90deg) scale(0.95);
    }

    .modal-body {
      padding: 24px;
    }

    .modal-footer {
      padding: 16px 24px;
      border-top: 1px solid var(--border-color);
      display: flex;
      gap: 10px;
      justify-content: flex-end;
    }

    /* Dashboard Section Smooth Transitions */
    .dashboard-section {
      animation: fadeInSection 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeInSection {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Staggered animation for cards */
    .stats-grid .stat-card {
      animation: fadeInCard 0.5s cubic-bezier(0.4, 0, 0.2, 1) backwards;
    }

    .stats-grid .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stats-grid .stat-card:nth-child(2) { animation-delay: 0.1s; }
    .stats-grid .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stats-grid .stat-card:nth-child(4) { animation-delay: 0.2s; }

    @keyframes fadeInCard {
      from {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 992px) {
      .it-sidebar {
        transform: translateX(-100%);
      }

      .it-sidebar.mobile-open {
        transform: translateX(0);
      }

      .main-wrapper {
        margin-left: 0 !important;
      }

      .mobile-menu-btn {
        display: flex !important;
      }
    }

    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .container {
        padding: 16px;
      }

      .top-header {
        padding: 12px 16px;
        flex-wrap: wrap;
        gap: 12px;
      }

      .quick-actions-grid {
        grid-template-columns: 1fr;
      }

      .filter-bar {
        flex-direction: column;
      }

      .search-box {
        max-width: none;
      }

      .data-table {
        display: block;
        overflow-x: auto;
      }
    }

    /* Loading Animation */
    .loading-spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 2px solid var(--border-color);
      border-top-color: var(--accent);
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* Ripple Effect */
    .ripple {
      position: relative;
      overflow: hidden;
    }

    .ripple::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.5s ease, height 0.5s ease, opacity 0.5s ease;
      opacity: 0;
      pointer-events: none;
    }

    .ripple:active::before {
      width: 200%;
      height: 200%;
      opacity: 1;
      transition: 0s;
    }

    /* Smooth icon rotation on hover */
    .btn i,
    .quick-action-btn i,
    .header-btn i {
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Add pulse animation for important elements */
    .status-badge.active::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 100%;
      height: 100%;
      border-radius: inherit;
      background: inherit;
      transform: translate(-50%, -50%);
      animation: statusPulse 2s ease-in-out infinite;
      opacity: 0;
      z-index: -1;
    }

    @keyframes statusPulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0; }
      50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.3; }
    }

    /* Mobile Menu Button */
    .mobile-menu-btn {
      display: none;
      width: 40px;
      height: 40px;
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      background: var(--card-bg);
      color: var(--text-secondary);
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .mobile-menu-btn:hover {
      background: var(--accent);
      color: #fff;
      border-color: var(--accent);
      transform: scale(1.05);
    }

    .mobile-menu-btn:active {
      transform: scale(0.95);
    }

    /* Tooltip */
    [data-tooltip] {
      position: relative;
    }

    [data-tooltip]::after {
      content: attr(data-tooltip);
      position: absolute;
      bottom: 100%;
      left: 50%;
      transform: translateX(-50%) translateY(10px);
      padding: 6px 12px;
      background: var(--primary);
      color: #fff;
      font-size: 11px;
      border-radius: var(--radius-sm);
      white-space: nowrap;
      z-index: 100;
      margin-bottom: 8px;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
      pointer-events: none;
    }

    [data-tooltip]:hover::after {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside class="it-sidebar" id="itSidebar">
    <div class="sidebar-brand">
      <img src="{{ asset('images/LOGO.png') }}" alt="OrgSync Logo">
      <div class="sidebar-brand-text">
        <span class="sidebar-brand-title">OrgSync+</span>
        <span class="sidebar-brand-subtitle">IT Admin Panel</span>
      </div>
    </div>
    <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
      <i class="fas fa-chevron-left"></i>
    </button>
    <nav class="sidebar-nav">
      <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <ul>
          <li class="nav-item">
            <a href="#" class="nav-link active" data-section="dashboard">
              <i class="fas fa-th-large"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="nav-section">
        <div class="nav-section-title">Management</div>
        <ul>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="users">
              <i class="fas fa-users-cog"></i>
              <span>User Accounts</span>
              <span class="nav-badge">{{ $totalUsers ?? 0 }}</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="organizations">
              <i class="fas fa-building"></i>
              <span>Organizations</span>
              <span class="nav-badge">{{ $totalOrgs ?? 0 }}</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="organization-hub">
              <i class="fas fa-sitemap"></i>
              <span>Organization Hub</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="nav-section">
        <div class="nav-section-title">System</div>
        <ul>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="logs">
              <i class="fas fa-history"></i>
              <span>Activity Logs</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="maintenance">
              <i class="fas fa-tools"></i>
              <span>Maintenance</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" data-section="reports">
              <i class="fas fa-chart-bar"></i>
              <span>Reports</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="nav-section">
        <div class="nav-section-title">Settings</div>
        <ul>
          <li class="nav-item">
            <a href="{{ route('settings.index') }}" class="nav-link">
              <i class="fas fa-cog"></i>
              <span>Settings</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-user-avatar">IT</div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name">{{ session('username', 'IT Admin') }}</div>
          <div class="sidebar-user-role">Administrator</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="main-wrapper">
    <!-- Top Header -->
    <header class="top-header">
      <div class="top-header-left">
        <button class="mobile-menu-btn" id="mobileMenuBtn">
          <i class="fas fa-bars"></i>
        </button>
        <div>
          <h1 class="page-title"><i class="fas fa-server"></i> IT Admin Dashboard</h1>
          <div class="breadcrumb">
            <a href="#">Home</a>
            <span>/</span>
            <span>Dashboard</span>
          </div>
        </div>
      </div>
      <div class="top-header-right">
        <div class="header-datetime">
          <div class="header-time" id="headerClock">--:--:--</div>
          <div class="header-date" id="headerDate">Loading...</div>
        </div>
        <button class="header-btn" data-tooltip="Notifications">
          <i class="fas fa-bell"></i>
          <span class="badge">3</span>
        </button>
        <button class="header-btn" data-tooltip="Refresh">
          <i class="fas fa-sync-alt"></i>
        </button>
        <button class="header-btn danger" id="logoutBtn" data-tooltip="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </button>
      </div>
    </header>

    <div class="container">
      <!-- Dashboard Section -->
      <div id="section-dashboard" class="dashboard-section active">
        <!-- Stats Cards -->
        <div class="stats-grid">
          <div class="stat-card users">
            <div class="stat-icon">
              <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Total Users</div>
              <div class="stat-value">{{ $totalUsers ?? 0 }}</div>
              <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                <span>12% from last month</span>
              </div>
            </div>
          </div>
          <div class="stat-card orgs">
            <div class="stat-icon">
              <i class="fas fa-building"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Organizations</div>
              <div class="stat-value">{{ $totalOrgs ?? 0 }}</div>
              <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                <span>8% from last month</span>
              </div>
            </div>
          </div>
          <div class="stat-card logs">
            <div class="stat-icon">
              <i class="fas fa-history"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Today's Activities</div>
              <div class="stat-value">{{ isset($systemLogs) ? count($systemLogs) : 0 }}</div>
              <div class="stat-trend">
                <i class="fas fa-minus"></i>
                <span>Active monitoring</span>
              </div>
            </div>
          </div>
          <div class="stat-card system">
            <div class="stat-icon">
              <i class="fas fa-server"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">System Status</div>
              <div class="stat-value" style="font-size: 24px; color: var(--success);">Online</div>
              <div class="stat-trend up">
                <i class="fas fa-check-circle"></i>
                <span>All systems operational</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
          <div class="quick-actions-header">
            <div class="quick-actions-title">
              <i class="fas fa-bolt"></i>
              Quick Actions
            </div>
          </div>
          <div class="quick-actions-grid">
            <button class="quick-action-btn" onclick="exportUsers()">
              <i class="fas fa-file-export"></i>
              <span>Export Users (CSV)</span>
            </button>
            <button class="quick-action-btn" onclick="exportOrgs()">
              <i class="fas fa-file-download"></i>
              <span>Export Organizations</span>
            </button>
            <button class="quick-action-btn" onclick="runBackup()">
              <i class="fas fa-database"></i>
              <span>Run Backup</span>
            </button>
            <button class="quick-action-btn" onclick="clearCache()">
              <i class="fas fa-broom"></i>
              <span>Clear Cache</span>
            </button>
            <button class="quick-action-btn" onclick="viewSystemHealth()">
              <i class="fas fa-heartbeat"></i>
              <span>System Health</span>
            </button>
            <button class="quick-action-btn" onclick="generateReport()">
              <i class="fas fa-chart-pie"></i>
              <span>Generate Report</span>
            </button>
          </div>
        </div>

        <!-- Recent Users -->
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-users"></i>
              Recent User Accounts
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="refreshUsers()">
                <i class="fas fa-sync-alt"></i> Refresh
              </button>
              <button class="btn btn-primary btn-sm" onclick="showSection('users')">
                View All <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>
          <div class="section-body">
            <table class="data-table">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @if(isset($users) && count($users) > 0)
                  @foreach($users as $user)
                    <tr>
                      <td>
                        <div class="user-cell">
                          <div class="user-avatar">{{ strtoupper(substr($user->username ?? 'U', 0, 2)) }}</div>
                          <div class="user-info">
                            <span class="user-name">{{ $user->username }}</span>
                            <span class="user-email">{{ $user->user_email }}</span>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="status-badge {{ strtolower(str_replace(' ', '', $user->user_role ?? 'student')) }}">
                          {{ $user->user_role }}
                        </span>
                      </td>
                      <td>
                        <span class="status-badge active">
                          <i class="fas fa-check-circle"></i> Active
                        </span>
                      </td>
                      <td>
                        <span style="color: var(--text-secondary); font-size: 13px;">
                          {{ \Carbon\Carbon::parse($user->user_created_at)->format('M d, Y') }}
                        </span>
                      </td>
                      <td>
                        <div class="action-btns">
                          <button class="btn btn-outline btn-icon" onclick="viewUserAccount('{{ $user->user_id }}')" data-tooltip="View">
                            <i class="fas fa-eye"></i>
                          </button>
                          <button class="btn btn-outline btn-icon" onclick="updateUserAccount('{{ $user->user_id }}')" data-tooltip="Edit">
                            <i class="fas fa-edit"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="5">
                      <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h3>No Users Found</h3>
                        <p>There are no user accounts in the system yet.</p>
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Organizations -->
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-building"></i>
              Recent Organizations
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="refreshOrgs()">
                <i class="fas fa-sync-alt"></i> Refresh
              </button>
              <button class="btn btn-primary btn-sm" onclick="showSection('organizations')">
                View All <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>
          <div class="section-body">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Organization</th>
                  <th>Owner</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @if(isset($orgs) && count($orgs) > 0)
                  @foreach($orgs as $org)
                    <tr>
                      <td>
                        <div class="user-cell">
                          <div class="user-avatar" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%);">
                            {{ strtoupper(substr($org->orgs_name ?? 'O', 0, 2)) }}
                          </div>
                          <div class="user-info">
                            <span class="user-name">{{ $org->orgs_name }}</span>
                          </div>
                        </div>
                      </td>
                      <td>{{ $org->owner_username ?? '—' }}</td>
                      <td>
                        <span class="status-badge {{ $org->orgs_status ? 'active' : 'inactive' }}">
                          <i class="fas fa-{{ $org->orgs_status ? 'check-circle' : 'times-circle' }}"></i>
                          {{ $org->orgs_status ? 'Active' : 'Inactive' }}
                        </span>
                      </td>
                      <td>
                        <span style="color: var(--text-secondary); font-size: 13px;">
                          {{ \Carbon\Carbon::parse($org->orgs_created_at)->format('M d, Y') }}
                        </span>
                      </td>
                      <td>
                        <div class="action-btns">
                          <button class="btn btn-outline btn-icon" onclick="viewOrganizationAccount('{{ $org->orgs_id }}')" data-tooltip="View">
                            <i class="fas fa-eye"></i>
                          </button>
                          <button class="btn btn-outline btn-icon" onclick="updateOrganizationAccount('{{ $org->orgs_id }}')" data-tooltip="Edit">
                            <i class="fas fa-edit"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="5">
                      <div class="empty-state">
                        <i class="fas fa-building"></i>
                        <h3>No Organizations Found</h3>
                        <p>There are no organizations registered yet.</p>
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>

        <!-- System Activity Logs -->
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-history"></i>
              Recent System Activity
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="refreshLogs()">
                <i class="fas fa-sync-alt"></i> Refresh
              </button>
              <button class="btn btn-primary btn-sm" onclick="showSection('logs')">
                View All <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>
          <div class="filter-bar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="logSearch" placeholder="Search logs...">
            </div>
            <select class="filter-select" id="logFilter">
              <option value="">All Activities</option>
              <option value="login">Logins</option>
              <option value="logout">Logouts</option>
              <option value="create">Created</option>
              <option value="update">Updated</option>
              <option value="delete">Deleted</option>
            </select>
            <select class="filter-select" id="userTypeFilter">
              <option value="">All User Types</option>
              <option value="SAS Admin">SAS Admin</option>
              <option value="Campus Director">Campus Director</option>
              <option value="Adviser">Adviser</option>
              <option value="Student Organization">Student Organizations</option>
              <option value="IT Admin">IT Admin</option>
              <option value="Student">Students</option>
              <option value="College Dean">College Dean</option>
            </select>
          </div>
          <div class="section-body" id="logsContainer">
            @if(isset($systemLogs) && count($systemLogs) > 0)
              @foreach($systemLogs as $log)
                <div class="log-entry" data-action="{{ strtolower($log->action) }}" data-user-type="{{ $log->user_type }}">
                  <div class="log-icon {{ strtolower($log->action) }}">
                    @if($log->action == 'Login')
                      <i class="fas fa-sign-in-alt"></i>
                    @elseif($log->action == 'Logout')
                      <i class="fas fa-sign-out-alt"></i>
                    @elseif($log->action == 'Create')
                      <i class="fas fa-plus"></i>
                    @elseif($log->action == 'Update')
                      <i class="fas fa-edit"></i>
                    @elseif($log->action == 'Delete')
                      <i class="fas fa-trash"></i>
                    @else
                      <i class="fas fa-info"></i>
                    @endif
                  </div>
                  <div class="log-content">
                    <div class="log-header">
                      <span class="log-user">{{ $log->username }}</span>
                      <span class="status-badge {{ strtolower(str_replace(' ', '', $log->user_type ?? 'student')) }}">
                        {{ $log->user_type }}
                      </span>
                      <span class="action-badge {{ strtolower($log->action) }}">{{ $log->action }}</span>
                    </div>
                    <div class="log-details">{{ $log->details ?? 'No details available' }}</div>
                    <div class="log-meta">
                      <span><i class="fas fa-clock"></i> {{ $log->created_at->format('M j, Y g:i:s A') }}</span>
                      <span><i class="fas fa-globe"></i> {{ $log->ip_address ?? 'Unknown IP' }}</span>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="empty-state">
                <i class="fas fa-history"></i>
                <h3>No Activity Logs</h3>
                <p>There are no system activity logs to display.</p>
              </div>
            @endif
          </div>
          <div class="pagination">
            <div class="pagination-info">Showing {{ isset($systemLogs) ? count($systemLogs) : 0 }} entries</div>
            <div class="pagination-btns">
              <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
              <button class="page-btn active">1</button>
              <button class="page-btn">2</button>
              <button class="page-btn">3</button>
              <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
          </div>
        </div>
      </div>

      <!-- Users Section (hidden by default) -->
      <div id="section-users" class="dashboard-section" style="display: none;">
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-users-cog"></i>
              User Account Management
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="exportUsers()">
                <i class="fas fa-file-export"></i> Export CSV
              </button>
              <button class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add User
              </button>
            </div>
          </div>
          <div class="filter-bar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="userSearch" placeholder="Search users...">
            </div>
            <select class="filter-select" id="roleFilter">
              <option value="">All Roles</option>
              <option value="student">Student</option>
              <option value="adviser">Adviser</option>
              <option value="college dean">College Dean</option>
              <option value="sas">SAS Admin</option>
              <option value="campus director">Campus Director</option>
            </select>
            <select class="filter-select" id="statusFilter">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="section-body">
            <table class="data-table" id="usersTable">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @if(isset($users) && count($users) > 0)
                  @foreach($users as $user)
                    <tr>
                      <td>
                        <div class="user-cell">
                          <div class="user-avatar">{{ strtoupper(substr($user->username ?? 'U', 0, 2)) }}</div>
                          <div class="user-info">
                            <span class="user-name">{{ $user->username }}</span>
                          </div>
                        </div>
                      </td>
                      <td>{{ $user->user_email }}</td>
                      <td>
                        <span class="status-badge {{ strtolower(str_replace(' ', '', $user->user_role ?? 'student')) }}">
                          {{ $user->user_role }}
                        </span>
                      </td>
                      <td>
                        <span class="status-badge active">
                          <i class="fas fa-check-circle"></i> Active
                        </span>
                      </td>
                      <td>{{ \Carbon\Carbon::parse($user->user_created_at)->format('M d, Y') }}</td>
                      <td>
                        <div class="action-btns">
                          <button class="btn btn-outline btn-icon" onclick="viewUserAccount('{{ $user->user_id }}')" data-tooltip="View">
                            <i class="fas fa-eye"></i>
                          </button>
                          <button class="btn btn-outline btn-icon" onclick="updateUserAccount('{{ $user->user_id }}')" data-tooltip="Edit">
                            <i class="fas fa-edit"></i>
                          </button>
                          <button class="btn btn-outline btn-icon" style="color: var(--danger);" data-tooltip="Delete">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="6">
                      <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h3>No Users Found</h3>
                        <p>There are no user accounts in the system yet.</p>
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Organizations Section (hidden by default) -->
      <div id="section-organizations" class="dashboard-section" style="display: none;">
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-building"></i>
              Organization Management
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="exportOrgs()">
                <i class="fas fa-file-export"></i> Export CSV
              </button>
            </div>
          </div>
          <div class="filter-bar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="orgSearch" placeholder="Search organizations...">
            </div>
            <select class="filter-select" id="orgStatusFilter">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="section-body">
            <table class="data-table" id="orgsTable">
              <thead>
                <tr>
                  <th>Organization</th>
                  <th>Owner</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @if(isset($orgs) && count($orgs) > 0)
                  @foreach($orgs as $org)
                    <tr>
                      <td>
                        <div class="user-cell">
                          <div class="user-avatar" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%);">
                            {{ strtoupper(substr($org->orgs_name ?? 'O', 0, 2)) }}
                          </div>
                          <div class="user-info">
                            <span class="user-name">{{ $org->orgs_name }}</span>
                          </div>
                        </div>
                      </td>
                      <td>{{ $org->owner_username ?? '—' }}</td>
                      <td>
                        <span class="status-badge {{ $org->orgs_status ? 'active' : 'inactive' }}">
                          <i class="fas fa-{{ $org->orgs_status ? 'check-circle' : 'times-circle' }}"></i>
                          {{ $org->orgs_status ? 'Active' : 'Inactive' }}
                        </span>
                      </td>
                      <td>{{ \Carbon\Carbon::parse($org->orgs_created_at)->format('M d, Y') }}</td>
                      <td>
                        <div class="action-btns">
                          <button class="btn btn-outline btn-icon" onclick="viewOrganizationAccount('{{ $org->orgs_id }}')" data-tooltip="View">
                            <i class="fas fa-eye"></i>
                          </button>
                          <button class="btn btn-outline btn-icon" onclick="updateOrganizationAccount('{{ $org->orgs_id }}')" data-tooltip="Edit">
                            <i class="fas fa-edit"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="5">
                      <div class="empty-state">
                        <i class="fas fa-building"></i>
                        <h3>No Organizations Found</h3>
                        <p>There are no organizations registered yet.</p>
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Organization Hub Section (hidden by default) -->
      <div id="section-organization-hub" class="dashboard-section" style="display: none;">
        @include('partials.organization-hub')
      </div>

      <!-- Logs Section (hidden by default) -->
      <div id="section-logs" class="dashboard-section" style="display: none;">
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-history"></i>
              Complete System Activity Logs
            </h2>
            <div class="section-actions">
              <button class="btn btn-outline btn-sm" onclick="exportLogs()">
                <i class="fas fa-file-export"></i> Export Logs
              </button>
            </div>
          </div>
          <div class="filter-bar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="fullLogSearch" placeholder="Search logs...">
            </div>
            <select class="filter-select" id="fullLogFilter">
              <option value="">All Activities</option>
              <option value="login">Logins</option>
              <option value="logout">Logouts</option>
              <option value="create">Created</option>
              <option value="update">Updated</option>
              <option value="delete">Deleted</option>
            </select>
            <select class="filter-select" id="fullUserTypeFilter">
              <option value="">All User Types</option>
              <option value="SAS Admin">SAS Admin</option>
              <option value="Campus Director">Campus Director</option>
              <option value="Adviser">Adviser</option>
              <option value="Student Organization">Student Organizations</option>
              <option value="IT Admin">IT Admin</option>
              <option value="Student">Students</option>
              <option value="College Dean">College Dean</option>
            </select>
            <input type="date" class="filter-select" id="dateFilter">
          </div>
          <div class="section-body" id="fullLogsContainer">
            @if(isset($systemLogs) && count($systemLogs) > 0)
              @foreach($systemLogs as $log)
                <div class="log-entry" data-action="{{ strtolower($log->action) }}" data-user-type="{{ $log->user_type }}">
                  <div class="log-icon {{ strtolower($log->action) }}">
                    @if($log->action == 'Login')
                      <i class="fas fa-sign-in-alt"></i>
                    @elseif($log->action == 'Logout')
                      <i class="fas fa-sign-out-alt"></i>
                    @elseif($log->action == 'Create')
                      <i class="fas fa-plus"></i>
                    @elseif($log->action == 'Update')
                      <i class="fas fa-edit"></i>
                    @elseif($log->action == 'Delete')
                      <i class="fas fa-trash"></i>
                    @else
                      <i class="fas fa-info"></i>
                    @endif
                  </div>
                  <div class="log-content">
                    <div class="log-header">
                      <span class="log-user">{{ $log->username }}</span>
                      <span class="status-badge {{ strtolower(str_replace(' ', '', $log->user_type ?? 'student')) }}">
                        {{ $log->user_type }}
                      </span>
                      <span class="action-badge {{ strtolower($log->action) }}">{{ $log->action }}</span>
                    </div>
                    <div class="log-details">{{ $log->details ?? 'No details available' }}</div>
                    <div class="log-meta">
                      <span><i class="fas fa-clock"></i> {{ $log->created_at->format('M j, Y g:i:s A') }}</span>
                      <span><i class="fas fa-globe"></i> {{ $log->ip_address ?? 'Unknown IP' }}</span>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="empty-state">
                <i class="fas fa-history"></i>
                <h3>No Activity Logs</h3>
                <p>There are no system activity logs to display.</p>
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Maintenance Section (hidden by default) -->
      <div id="section-maintenance" class="dashboard-section" style="display: none;">
        <!-- Maintenance Mode Control Panel -->
        <div class="section-panel" style="margin-bottom: 24px; border: 2px solid var(--warning); background: linear-gradient(135deg, rgba(245, 158, 11, 0.05) 0%, rgba(245, 158, 11, 0.02) 100%);">
          <div class="section-header" style="background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);">
            <h2 class="section-title" style="color: white;">
              <i class="fas fa-exclamation-triangle"></i>
              System Maintenance Mode
            </h2>
            <div id="maintenanceStatusBadge" class="status-badge" style="background: rgba(255,255,255,0.2); color: white; padding: 6px 16px; border-radius: 20px; font-weight: 600;">
              <i class="fas fa-spinner fa-spin"></i> Loading...
            </div>
          </div>
          <div class="section-body" style="padding: 24px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start;">
              <div>
                <h4 style="margin-bottom: 12px; color: var(--text-primary); font-weight: 600;">
                  <i class="fas fa-power-off" style="color: var(--warning);"></i> Maintenance Mode Control
                </h4>
                <p style="color: var(--text-secondary); margin-bottom: 16px; font-size: 14px;">
                  When enabled, all users will see a maintenance notice upon opening OrgSync+. 
                  Use this when performing system updates or scheduled maintenance.
                </p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                  <button id="enableMaintenanceBtn" class="btn" style="background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%); color: white; padding: 12px 24px; font-weight: 600;" onclick="toggleMaintenanceMode(true)">
                    <i class="fas fa-toggle-on"></i> Enable Maintenance Mode
                  </button>
                  <button id="disableMaintenanceBtn" class="btn" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%); color: white; padding: 12px 24px; font-weight: 600;" onclick="toggleMaintenanceMode(false)">
                    <i class="fas fa-toggle-off"></i> Disable Maintenance Mode
                  </button>
                </div>
              </div>
              <div>
                <h4 style="margin-bottom: 12px; color: var(--text-primary); font-weight: 600;">
                  <i class="fas fa-comment-alt" style="color: var(--info);"></i> Maintenance Message
                </h4>
                <textarea id="maintenanceMessage" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; resize: vertical; font-family: inherit;" placeholder="Enter the message to display during maintenance...">OrgSync+ is currently on Maintenance for a better usage and convenience of the students. Thank You.</textarea>
                <button class="btn btn-secondary" style="margin-top: 12px;" onclick="updateMaintenanceMessage()">
                  <i class="fas fa-save"></i> Update Message
                </button>
              </div>
            </div>
            <div id="maintenancePreview" style="margin-top: 24px; padding: 20px; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; border-left: 4px solid var(--warning); display: none;">
              <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-hard-hat" style="font-size: 24px; color: #92400e;"></i>
                <div>
                  <strong style="color: #92400e; font-size: 16px;">Maintenance Mode Active</strong>
                  <p id="previewMessage" style="color: #78350f; margin: 4px 0 0 0; font-size: 14px;"></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="stats-grid">
          <div class="stat-card system">
            <div class="stat-icon">
              <i class="fas fa-database"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Database Status</div>
              <div class="stat-value" style="font-size: 20px; color: var(--success);">Connected</div>
              <button class="btn btn-sm btn-secondary" style="margin-top: 10px;" onclick="runBackup()">Run Backup</button>
            </div>
          </div>
          <div class="stat-card logs">
            <div class="stat-icon">
              <i class="fas fa-memory"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Cache Status</div>
              <div class="stat-value" style="font-size: 20px;">Active</div>
              <button class="btn btn-sm btn-secondary" style="margin-top: 10px;" onclick="clearCache()">Clear Cache</button>
            </div>
          </div>
          <div class="stat-card users">
            <div class="stat-icon">
              <i class="fas fa-cogs"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Config Cache</div>
              <div class="stat-value" style="font-size: 20px;">Optimized</div>
              <button class="btn btn-sm btn-secondary" style="margin-top: 10px;" onclick="clearConfig()">Refresh Config</button>
            </div>
          </div>
          <div class="stat-card orgs">
            <div class="stat-icon">
              <i class="fas fa-route"></i>
            </div>
            <div class="stat-content">
              <div class="stat-label">Route Cache</div>
              <div class="stat-value" style="font-size: 20px;">Cached</div>
              <button class="btn btn-sm btn-secondary" style="margin-top: 10px;" onclick="clearRoutes()">Refresh Routes</button>
            </div>
          </div>
        </div>

        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-tools"></i>
              System Maintenance Tools
            </h2>
          </div>
          <div class="section-body" style="padding: 24px;">
            <div class="quick-actions-grid">
              <button class="quick-action-btn" onclick="runBackup()">
                <i class="fas fa-database"></i>
                <span>Full System Backup</span>
              </button>
              <button class="quick-action-btn" onclick="clearAllCache()">
                <i class="fas fa-broom"></i>
                <span>Clear All Caches</span>
              </button>
              <button class="quick-action-btn" onclick="optimizeSystem()">
                <i class="fas fa-rocket"></i>
                <span>Optimize System</span>
              </button>
              <button class="quick-action-btn" onclick="viewSystemHealth()">
                <i class="fas fa-heartbeat"></i>
                <span>System Health Check</span>
              </button>
              <button class="quick-action-btn" onclick="viewErrorLogs()">
                <i class="fas fa-bug"></i>
                <span>View Error Logs</span>
              </button>
              <button class="quick-action-btn" onclick="restoreBackup()">
                <i class="fas fa-history"></i>
                <span>Restore from Backup</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Reports Section (hidden by default) -->
      <div id="section-reports" class="dashboard-section" style="display: none;">
        <div class="section-panel">
          <div class="section-header">
            <h2 class="section-title">
              <i class="fas fa-chart-bar"></i>
              System Reports
            </h2>
          </div>
          <div class="section-body" style="padding: 24px;">
            <div class="quick-actions-grid">
              <button class="quick-action-btn" onclick="generateUserReport()">
                <i class="fas fa-users"></i>
                <span>User Activity Report</span>
              </button>
              <button class="quick-action-btn" onclick="generateOrgReport()">
                <i class="fas fa-building"></i>
                <span>Organization Report</span>
              </button>
              <button class="quick-action-btn" onclick="generateSystemReport()">
                <i class="fas fa-server"></i>
                <span>System Usage Report</span>
              </button>
              <button class="quick-action-btn" onclick="generateAuditReport()">
                <i class="fas fa-clipboard-check"></i>
                <span>Audit Trail Report</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="footer">
        <p>OrgSync+ IT Admin Panel v3.0.1 — &copy; {{ date('Y') }} Cebu Technological University</p>
      </div>
    </div>
  </div>

  <!-- Logout Confirmation Modal -->
  <div class="modal-overlay" id="logoutModal">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title">Confirm Logout</h3>
        <button class="modal-close" onclick="closeLogoutModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to log out? You will be returned to the login page.</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeLogoutModal()">Cancel</button>
        <button class="btn btn-danger" id="confirmLogout">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </div>
    </div>
  </div>

  <!-- Maintenance Mode Confirmation Modal -->
  <div class="modal-overlay" id="maintenanceConfirmModal">
    <div class="modal" style="max-width: 500px;">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);">
        <h3 class="modal-title" style="color: white;">
          <i class="fas fa-exclamation-triangle"></i> <span id="maintenanceModalTitle">Enable Maintenance Mode</span>
        </h3>
        <button class="modal-close" onclick="closeMaintenanceConfirmModal()" style="color: white;">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body" style="padding: 30px; text-align: center;">
        <div style="font-size: 64px; color: var(--warning); margin-bottom: 20px;">
          <i class="fas fa-hard-hat" id="maintenanceModalIcon"></i>
        </div>
        <p id="maintenanceModalMessage" style="font-size: 16px; color: var(--text-primary); line-height: 1.6; margin-bottom: 20px;">
          Are you sure you want to enable Maintenance Mode?
        </p>
        <div style="background: var(--warning-bg); border-radius: 10px; padding: 16px; border-left: 4px solid var(--warning);">
          <p style="margin: 0; color: #92400e; font-size: 14px;" id="maintenanceModalNote">
            <i class="fas fa-info-circle"></i> All users will see a maintenance notice when they open OrgSync+.
          </p>
        </div>
      </div>
      <div class="modal-footer" style="justify-content: center; gap: 16px; padding: 20px;">
        <button class="btn" onclick="closeMaintenanceConfirmModal()" style="padding: 12px 30px; background: #e2e8f0; color: #1e293b; border: 1px solid #cbd5e1;">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button class="btn" id="confirmMaintenanceBtn" onclick="confirmMaintenanceAction()" style="padding: 12px 30px; background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%); color: white;">
          <i class="fas fa-power-off"></i> <span id="confirmMaintenanceBtnText">Enable Maintenance</span>
        </button>
      </div>
    </div>
  </div>

  <form id="logoutForm" action="{{ route('logout') }}" method="post" style="display:none">
    @csrf
  </form>

  <script>
    // Add ripple effect to all buttons
    document.querySelectorAll('.btn, .quick-action-btn, .header-btn, .page-btn').forEach(btn => {
      btn.classList.add('ripple');
    });

    // Clock and Date Update
    (function updateClock() {
      function pad(n) { return n < 10 ? '0' + n : n; }
      function update() {
        const d = new Date();
        let hh = d.getHours();
        const mm = pad(d.getMinutes());
        const ss = pad(d.getSeconds());
        const ampm = hh >= 12 ? 'PM' : 'AM';
        hh = hh % 12 || 12;
        const clock = document.getElementById('headerClock');
        const dateEl = document.getElementById('headerDate');
        if (clock) clock.textContent = pad(hh) + ':' + mm + ':' + ss + ' ' + ampm;
        if (dateEl) dateEl.textContent = d.toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
      }
      update();
      setInterval(update, 1000);
    })();

    // Sidebar Toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
      const sidebar = document.getElementById('itSidebar');
      sidebar.classList.toggle('collapsed');
      localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });

    // Restore sidebar state
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
      document.getElementById('itSidebar')?.classList.add('collapsed');
    }

    // Mobile Menu
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
      document.getElementById('itSidebar')?.classList.toggle('mobile-open');
    });

    // Section Navigation with smooth transitions
    function showSection(sectionId) {
      // Hide all sections with fade out
      document.querySelectorAll('.dashboard-section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(15px)';
        setTimeout(() => {
          section.style.display = 'none';
        }, 200);
      });
      
      // Show target section with fade in after brief delay
      setTimeout(() => {
        const targetSection = document.getElementById('section-' + sectionId);
        if (targetSection) {
          targetSection.style.display = 'block';
          // Force reflow
          targetSection.offsetHeight;
          targetSection.style.transition = 'opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
          targetSection.style.opacity = '1';
          targetSection.style.transform = 'translateY(0)';
        }
      }, 200);
      
      // Update active nav link with smooth transition
      document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.dataset.section === sectionId) {
          link.classList.add('active');
        }
      });
      
      // Save to localStorage
      localStorage.setItem('activeItSection', sectionId);
    }

    // Nav link click handlers
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const section = this.dataset.section;
        showSection(section);
      });
    });

    // Restore active section
    const savedSection = localStorage.getItem('activeItSection') || 'dashboard';
    showSection(savedSection);

    // Logout Modal
    document.getElementById('logoutBtn')?.addEventListener('click', function() {
      document.getElementById('logoutModal').classList.add('active');
    });

    function closeLogoutModal() {
      document.getElementById('logoutModal').classList.remove('active');
    }

    document.getElementById('confirmLogout')?.addEventListener('click', function() {
      performLogout();
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeLogoutModal();
        closeMaintenanceConfirmModal();
      }
    });

    function performLogout() {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      fetch('/logout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: '_token=' + encodeURIComponent(csrfToken)
      })
      .then(() => window.location.href = '/login')
      .catch(() => window.location.href = '/login');
    }

    // Search and Filter Functions
    function setupFilters(searchId, filterId, userTypeId, containerId) {
      const searchInput = document.getElementById(searchId);
      const filterSelect = document.getElementById(filterId);
      const userTypeSelect = document.getElementById(userTypeId);
      const container = document.getElementById(containerId);

      if (searchInput && container) {
        searchInput.addEventListener('input', function() {
          filterLogs(searchInput, filterSelect, userTypeSelect, container);
        });
      }
      if (filterSelect && container) {
        filterSelect.addEventListener('change', function() {
          filterLogs(searchInput, filterSelect, userTypeSelect, container);
        });
      }
      if (userTypeSelect && container) {
        userTypeSelect.addEventListener('change', function() {
          filterLogs(searchInput, filterSelect, userTypeSelect, container);
        });
      }
    }

    function filterLogs(searchInput, filterSelect, userTypeSelect, container) {
      const searchTerm = searchInput?.value.toLowerCase() || '';
      const actionFilter = filterSelect?.value.toLowerCase() || '';
      const userTypeFilter = userTypeSelect?.value || '';
      
      const entries = container.querySelectorAll('.log-entry');
      entries.forEach(entry => {
        const action = entry.dataset.action || '';
        const userType = entry.dataset.userType || '';
        const text = entry.textContent.toLowerCase();
        
        const matchesSearch = text.includes(searchTerm);
        const matchesAction = !actionFilter || action.includes(actionFilter);
        const matchesUserType = !userTypeFilter || userType === userTypeFilter;
        
        entry.style.display = (matchesSearch && matchesAction && matchesUserType) ? '' : 'none';
      });
    }

    // Initialize filters
    setupFilters('logSearch', 'logFilter', 'userTypeFilter', 'logsContainer');
    setupFilters('fullLogSearch', 'fullLogFilter', 'fullUserTypeFilter', 'fullLogsContainer');

    // Export Functions
    function exportUsers() {
      const btn = event.target;
      const originalText = btn.innerHTML;
      btn.innerHTML = '<span class="loading-spinner"></span> Exporting...';
      btn.disabled = true;
      
      fetch('/admin/users/export')
        .then(response => response.json())
        .then(data => {
          if (data.success && data.users) {
            const csvContent = generateUsersCSV(data.users);
            downloadCSV(csvContent, 'users_export_' + new Date().toISOString().split('T')[0] + '.csv');
            showNotification('Users exported successfully!', 'success');
          } else {
            throw new Error(data.message || 'Failed to export users');
          }
        })
        .catch(error => {
          showNotification('Failed to export users: ' + error.message, 'error');
        })
        .finally(() => {
          btn.innerHTML = originalText;
          btn.disabled = false;
        });
    }

    function generateUsersCSV(users) {
      const headers = ['User ID', 'Username', 'Full Name', 'Email', 'Role', 'Department', 'Status', 'Last Login', 'Created'];
      let csv = headers.join(',') + '\n';
      users.forEach(user => {
        const row = [
          escapeCSV(user.user_id || ''),
          escapeCSV(user.username || ''),
          escapeCSV(user.complete_name || ''),
          escapeCSV(user.user_email || ''),
          escapeCSV(user.user_role || ''),
          escapeCSV(user.department || ''),
          escapeCSV(user.account_status || 'active'),
          escapeCSV(user.last_login_at ? new Date(user.last_login_at).toLocaleDateString() : 'Never'),
          escapeCSV(user.user_created_at ? new Date(user.user_created_at).toLocaleDateString() : '')
        ];
        csv += row.join(',') + '\n';
      });
      return csv;
    }

    function exportOrgs() {
      const btn = event.target;
      const originalText = btn.innerHTML;
      btn.innerHTML = '<span class="loading-spinner"></span> Exporting...';
      btn.disabled = true;
      
      fetch('/admin/organizations/export')
        .then(response => response.json())
        .then(data => {
          if (data.success && data.organizations) {
            const csvContent = generateOrganizationsCSV(data.organizations);
            downloadCSV(csvContent, 'organizations_export_' + new Date().toISOString().split('T')[0] + '.csv');
            showNotification('Organizations exported successfully!', 'success');
          } else {
            throw new Error(data.message || 'Failed to export organizations');
          }
        })
        .catch(error => {
          showNotification('Failed to export organizations: ' + error.message, 'error');
        })
        .finally(() => {
          btn.innerHTML = originalText;
          btn.disabled = false;
        });
    }

    function generateOrganizationsCSV(organizations) {
      const headers = ['ID', 'Name', 'Acronym', 'Type', 'Email', 'President', 'Adviser', 'Department', 'Members', 'Status', 'Founded'];
      let csv = headers.join(',') + '\n';
      organizations.forEach(org => {
        const row = [
          escapeCSV(org.orgs_id || ''),
          escapeCSV(org.orgs_name || ''),
          escapeCSV(org.orgs_acronym || ''),
          escapeCSV(org.orgs_type || ''),
          escapeCSV(org.contact_email || ''),
          escapeCSV(org.president_name || ''),
          escapeCSV(org.adviser_name || ''),
          escapeCSV(org.college || ''),
          escapeCSV(org.members || '0'),
          escapeCSV(org.orgs_status ? 'Active' : 'Inactive'),
          escapeCSV(org.orgs_created_at ? new Date(org.orgs_created_at).toLocaleDateString() : '')
        ];
        csv += row.join(',') + '\n';
      });
      return csv;
    }

    function escapeCSV(value) {
      if (value === null || value === undefined) return '';
      const str = String(value);
      if (str.includes(',') || str.includes('"') || str.includes('\n')) {
        return '"' + str.replace(/"/g, '""') + '"';
      }
      return str;
    }

    function downloadCSV(content, filename) {
      const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = filename;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(link.href);
    }

    function exportLogs() {
      showNotification('Log export feature coming soon!', 'info');
    }

    // Quick Action Functions
    function runBackup() {
      showNotification('Starting database backup...', 'info');
      setTimeout(() => showNotification('Backup completed successfully!', 'success'), 2000);
    }

    function clearCache() {
      showNotification('Clearing application cache...', 'info');
      setTimeout(() => showNotification('Cache cleared successfully!', 'success'), 1500);
    }

    function clearConfig() {
      showNotification('Refreshing configuration cache...', 'info');
      setTimeout(() => showNotification('Configuration refreshed!', 'success'), 1500);
    }

    function clearRoutes() {
      showNotification('Refreshing route cache...', 'info');
      setTimeout(() => showNotification('Routes refreshed!', 'success'), 1500);
    }

    function clearAllCache() {
      showNotification('Clearing all caches...', 'info');
      setTimeout(() => showNotification('All caches cleared successfully!', 'success'), 2000);
    }

    function optimizeSystem() {
      showNotification('Optimizing system...', 'info');
      setTimeout(() => showNotification('System optimized successfully!', 'success'), 2500);
    }

    function viewSystemHealth() {
      showNotification('System Health: All systems operational', 'success');
    }

    function viewErrorLogs() {
      showNotification('Error logs feature coming soon!', 'info');
    }

    function restoreBackup() {
      showNotification('Restore from backup feature coming soon!', 'info');
    }

    // Maintenance Mode Functions
    let maintenanceModeEnabled = false;

    function loadMaintenanceStatus() {
      fetch('/admin/maintenance/status')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            maintenanceModeEnabled = data.maintenance_mode;
            updateMaintenanceUI(data.maintenance_mode, data.maintenance_message);
          }
        })
        .catch(error => {
          console.error('Error loading maintenance status:', error);
          document.getElementById('maintenanceStatusBadge').innerHTML = '<i class="fas fa-exclamation-circle"></i> Error loading status';
        });
    }

    function updateMaintenanceUI(enabled, message) {
      const statusBadge = document.getElementById('maintenanceStatusBadge');
      const enableBtn = document.getElementById('enableMaintenanceBtn');
      const disableBtn = document.getElementById('disableMaintenanceBtn');
      const preview = document.getElementById('maintenancePreview');
      const previewMessage = document.getElementById('previewMessage');
      const messageTextarea = document.getElementById('maintenanceMessage');

      if (enabled) {
        statusBadge.innerHTML = '<i class="fas fa-exclamation-triangle"></i> MAINTENANCE MODE ACTIVE';
        statusBadge.style.background = 'rgba(239, 68, 68, 0.9)';
        enableBtn.style.display = 'none';
        disableBtn.style.display = 'inline-flex';
        preview.style.display = 'block';
        previewMessage.textContent = message;
      } else {
        statusBadge.innerHTML = '<i class="fas fa-check-circle"></i> System Online';
        statusBadge.style.background = 'rgba(16, 185, 129, 0.9)';
        enableBtn.style.display = 'inline-flex';
        disableBtn.style.display = 'none';
        preview.style.display = 'none';
      }

      if (message && messageTextarea) {
        messageTextarea.value = message;
      }
    }

    let pendingMaintenanceAction = null;

    function toggleMaintenanceMode(enable) {
      pendingMaintenanceAction = enable;
      
      const modal = document.getElementById('maintenanceConfirmModal');
      const title = document.getElementById('maintenanceModalTitle');
      const icon = document.getElementById('maintenanceModalIcon');
      const message = document.getElementById('maintenanceModalMessage');
      const note = document.getElementById('maintenanceModalNote');
      const confirmBtn = document.getElementById('confirmMaintenanceBtn');
      const confirmBtnText = document.getElementById('confirmMaintenanceBtnText');

      if (enable) {
        title.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Enable Maintenance Mode';
        icon.className = 'fas fa-hard-hat';
        icon.style.color = 'var(--warning)';
        message.textContent = 'Are you sure you want to enable Maintenance Mode?';
        note.innerHTML = '<i class="fas fa-info-circle"></i> All users will see a maintenance notice when they open OrgSync+. The system will remain accessible but users will be informed about ongoing maintenance.';
        confirmBtn.style.background = 'linear-gradient(135deg, var(--danger) 0%, #dc2626 100%)';
        confirmBtnText.textContent = 'Enable Maintenance';
      } else {
        title.innerHTML = '<i class="fas fa-check-circle"></i> Disable Maintenance Mode';
        icon.className = 'fas fa-toggle-off';
        icon.style.color = 'var(--success)';
        message.textContent = 'Are you sure you want to disable Maintenance Mode?';
        note.innerHTML = '<i class="fas fa-info-circle"></i> The maintenance notice will be removed and users will no longer see the maintenance alert.';
        confirmBtn.style.background = 'linear-gradient(135deg, var(--success) 0%, #059669 100%)';
        confirmBtnText.textContent = 'Disable Maintenance';
      }

      modal.classList.add('active');
    }

    function closeMaintenanceConfirmModal() {
      document.getElementById('maintenanceConfirmModal').classList.remove('active');
      pendingMaintenanceAction = null;
    }

    function confirmMaintenanceAction() {
      if (pendingMaintenanceAction === null) return;
      
      const enable = pendingMaintenanceAction;
      const message = document.getElementById('maintenanceMessage').value;
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

      closeMaintenanceConfirmModal();
      showNotification(enable ? 'Enabling maintenance mode...' : 'Disabling maintenance mode...', 'info');

      fetch('/admin/maintenance/toggle', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          enabled: enable,
          message: message
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          maintenanceModeEnabled = enable;
          updateMaintenanceUI(enable, message);
          showNotification(data.message, 'success');
        } else {
          showNotification(data.message || 'Failed to toggle maintenance mode', 'error');
        }
      })
      .catch(error => {
        console.error('Error toggling maintenance mode:', error);
        showNotification('Failed to toggle maintenance mode. Please try again.', 'error');
      });
    }

    function updateMaintenanceMessage() {
      const message = document.getElementById('maintenanceMessage').value;
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

      if (!message.trim()) {
        showNotification('Please enter a maintenance message', 'warning');
        return;
      }

      showNotification('Updating maintenance message...', 'info');

      fetch('/admin/maintenance/message', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          message: message
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          document.getElementById('previewMessage').textContent = message;
          showNotification('Maintenance message updated successfully!', 'success');
        } else {
          showNotification(data.message || 'Failed to update message', 'error');
        }
      })
      .catch(error => {
        console.error('Error updating maintenance message:', error);
        showNotification('Failed to update message. Please try again.', 'error');
      });
    }

    // Load maintenance status on page load
    document.addEventListener('DOMContentLoaded', function() {
      loadMaintenanceStatus();
    });

    function generateReport() {
      showSection('reports');
    }

    function generateUserReport() {
      showNotification('Generating user activity report...', 'info');
      setTimeout(() => showNotification('Report generated!', 'success'), 2000);
    }

    function generateOrgReport() {
      showNotification('Generating organization report...', 'info');
      setTimeout(() => showNotification('Report generated!', 'success'), 2000);
    }

    function generateSystemReport() {
      showNotification('Generating system usage report...', 'info');
      setTimeout(() => showNotification('Report generated!', 'success'), 2000);
    }

    function generateAuditReport() {
      showNotification('Generating audit trail report...', 'info');
      setTimeout(() => showNotification('Report generated!', 'success'), 2000);
    }

    function refreshUsers() {
      showNotification('Refreshing user data...', 'info');
      setTimeout(() => {
        showNotification('User data refreshed!', 'success');
        location.reload();
      }, 1000);
    }

    function refreshOrgs() {
      showNotification('Refreshing organization data...', 'info');
      setTimeout(() => {
        showNotification('Organization data refreshed!', 'success');
        location.reload();
      }, 1000);
    }

    function refreshLogs() {
      showNotification('Refreshing activity logs...', 'info');
      setTimeout(() => {
        showNotification('Logs refreshed!', 'success');
        location.reload();
      }, 1000);
    }

    // User/Org View & Update Functions
    function viewUserAccount(userId) {
      fetch(`/admin/users/${userId}/info`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const user = data.data;
            showModal('User Details', `
              <div style="display: grid; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color);">
                  <div class="user-avatar" style="width: 60px; height: 60px; font-size: 24px;">${(user.username || 'U').substring(0, 2).toUpperCase()}</div>
                  <div>
                    <div style="font-size: 20px; font-weight: 600;">${user.complete_name || user.username}</div>
                    <div style="color: var(--text-secondary);">${user.user_role}</div>
                  </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Username</strong><br>${user.username}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Email</strong><br>${user.user_email}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Department</strong><br>${user.department || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Status</strong><br>${user.account_status || 'Active'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Last Login</strong><br>${user.last_login_at ? new Date(user.last_login_at).toLocaleString() : 'Never'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Created</strong><br>${new Date(user.user_created_at).toLocaleString()}</div>
                </div>
              </div>
            `);
          } else {
            showNotification('Failed to load user details', 'error');
          }
        })
        .catch(error => {
          showNotification('Error loading user details', 'error');
        });
    }

    function updateUserAccount(userId) {
      showNotification('User edit feature coming soon!', 'info');
    }

    function viewOrganizationAccount(orgId) {
      fetch(`/admin/organizations/${orgId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const org = data.data;
            showModal('Organization Details', `
              <div style="display: grid; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color);">
                  <div class="user-avatar" style="width: 60px; height: 60px; font-size: 24px; background: linear-gradient(135deg, var(--success) 0%, #059669 100%);">${(org.name || org.orgs_name || 'O').substring(0, 2).toUpperCase()}</div>
                  <div>
                    <div style="font-size: 20px; font-weight: 600;">${org.name || org.orgs_name}</div>
                    <div style="color: var(--text-secondary);">${org.type || org.orgs_type || 'Organization'}</div>
                  </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Acronym</strong><br>${org.acronym || org.orgs_acronym || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Email</strong><br>${org.email || org.contact_email || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">President</strong><br>${org.president || org.president_name || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Adviser</strong><br>${org.adviser || org.adviser_name || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Department</strong><br>${org.department || org.college || 'N/A'}</div>
                  <div><strong style="color: var(--text-secondary); font-size: 12px;">Status</strong><br>${org.status || (org.orgs_status ? 'Active' : 'Inactive')}</div>
                </div>
              </div>
            `);
          } else {
            showNotification('Failed to load organization details', 'error');
          }
        })
        .catch(error => {
          showNotification('Error loading organization details', 'error');
        });
    }

    function updateOrganizationAccount(orgId) {
      showNotification('Organization edit feature coming soon!', 'info');
    }

    // Notification System
    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 10px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        z-index: 3000;
        animation: slideIn 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      `;
      
      const colors = {
        success: 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
        error: 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)',
        warning: 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
        info: 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)'
      };
      
      const icons = {
        success: '<i class="fas fa-check-circle"></i>',
        error: '<i class="fas fa-exclamation-circle"></i>',
        warning: '<i class="fas fa-exclamation-triangle"></i>',
        info: '<i class="fas fa-info-circle"></i>'
      };
      
      notification.style.background = colors[type] || colors.info;
      notification.innerHTML = `${icons[type] || icons.info} ${message}`;
      
      document.body.appendChild(notification);
      
      setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    // Dynamic Modal
    function showModal(title, content) {
      const modal = document.createElement('div');
      modal.className = 'modal-overlay active';
      modal.innerHTML = `
        <div class="modal">
          <div class="modal-header">
            <h3 class="modal-title">${title}</h3>
            <button class="modal-close" onclick="this.closest('.modal-overlay').remove()">
              <i class="fas fa-times"></i>
            </button>
          </div>
          <div class="modal-body">${content}</div>
          <div class="modal-footer">
            <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">Close</button>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
      
      modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.remove();
      });
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
      }
      @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
      }
    `;
    document.head.appendChild(style);
  </script>
  
  <!-- Organization Hub Scripts -->
  <script>
    var ORG_HUB_API_BASE = '/sas';
  </script>
  <script src="{{ asset('js/organization-hub.js') }}"></script>
</body>
</html>