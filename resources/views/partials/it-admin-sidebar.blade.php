{{-- IT Admin Sidebar Navigation --}}
<aside class="sas-sidebar it-sidebar" aria-label="IT Admin Sidebar Navigation">
    <div class="sidebar-header">
        <button class="menu-toggle" id="menuToggle" aria-controls="sidebar" aria-expanded="false">
            <span class="menu-label">MENU</span>
            <i class="fas fa-bars menu-icon" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="sidebar-nav" role="navigation">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active" data-section="dashboard">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="users">
                    <i class="nav-icon fas fa-users-cog"></i>
                    <span class="nav-text">User Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="organizations">
                    <i class="nav-icon fas fa-building"></i>
                    <span class="nav-text">Organizations</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="system-logs">
                    <i class="nav-icon fas fa-history"></i>
                    <span class="nav-text">System Logs</span>
                </a>
            </li>
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link submenu-toggle" data-section="maintenance">
                    <i class="nav-icon fas fa-tools"></i>
                    <span class="nav-text">Maintenance</span>
                    <i class="fas fa-chevron-down submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="database">
                            <span>Database</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="backups">
                            <span>Backups</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="cache">
                            <span>Cache Management</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="#" class="submenu-link" data-section="announcements">
                            <span>System Announcements</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="reports">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle menu collapse functionality
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.it-sidebar');
    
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
            const elements = document.querySelectorAll('.dashboard-content');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
        });
    }

    // Handle submenu toggles
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            const submenu = this.nextElementSibling;
            const arrow = this.querySelector('.submenu-arrow');
            
            if (submenu && submenu.classList.contains('submenu')) {
                submenu.classList.toggle('show');
                arrow.classList.toggle('rotated');
                
                // Update ARIA expanded
                const isExpanded = submenu.classList.contains('show');
                this.setAttribute('aria-expanded', isExpanded);
            }
        });
    });

    // Handle menu item clicks and section switching
    const menuLinks = document.querySelectorAll('.nav-link, .submenu-link');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const section = this.dataset.section;
            if (!section || section === 'maintenance') return;
            
            // Update active states
            menuLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Hide all sections
            document.querySelectorAll('.dashboard-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Show selected section
            const targetSection = document.getElementById(section);
            if (targetSection) {
                targetSection.style.display = 'block';
            }
            
            // Save to localStorage
            localStorage.setItem('activeItSection', section);
            
            console.log('IT Section switched to:', section);
        });
    });

    // Restore active section from localStorage
    const savedSection = localStorage.getItem('activeItSection') || 'dashboard';
    const savedLink = document.querySelector(`[data-section="${savedSection}"]`);
    if (savedLink) {
        savedLink.click();
    }
});
</script>
