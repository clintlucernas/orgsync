
document.addEventListener('DOMContentLoaded', function() {
    // Handle menu collapse functionality
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.org-sidebar');
    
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
            const elements = document.querySelectorAll('.dashboard-stats, .adviser-actions, .dashboard-content, .content-section, .content-section.full-width');
            elements.forEach(element => {
                if (isCollapsed) {
                    element.style.marginLeft = '80px';
                    element.style.width = 'calc(100% - 100px)';
                } else {
                    element.style.marginLeft = '270px';
                    element.style.width = 'calc(100% - 290px)';
                }
            });
            
            console.log('Adviser Sidebar toggled:', isCollapsed ? 'collapsed' : 'expanded');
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

    // Handle menu item clicks and update active state
    const menuLinks = document.querySelectorAll('.nav-link, .submenu-link');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default for external routes
            if (!this.getAttribute('href').startsWith('#')) {
                return;
            }
            
            e.preventDefault();
            
            // Remove active class from all menu links
            menuLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            const section = this.dataset.section;
            
            // Call showSection function to actually display the section
            if (section && typeof showSection === 'function') {
                showSection(section);
            }
            
            // Store active section in localStorage for persistence
            localStorage.setItem('activeAdviserSection', section);
            
            // Trigger custom event for section change
            window.dispatchEvent(new CustomEvent('adviserMenuChanged', {
                detail: { section: section }
            }));
        });
    });

    // Initialize active section from localStorage or default to home
    const storedSection = localStorage.getItem('activeAdviserSection');
    const currentSection = storedSection || 'home';
    
    // Update active menu item
    const activeLink = document.querySelector(`.nav-link[data-section="${currentSection}"], .submenu-link[data-section="${currentSection}"]`);
    if (activeLink) {
        menuLinks.forEach(l => l.classList.remove('active'));
        activeLink.classList.add('active');
        
        // If it's a submenu item, ensure the submenu is open
        if (activeLink.classList.contains('submenu-link')) {
            const submenu = activeLink.closest('.submenu');
            const toggle = submenu.previousElementSibling;
            const arrow = toggle.querySelector('.submenu-arrow');
            
            submenu.classList.add('show');
            arrow.classList.add('rotated');
            toggle.setAttribute('aria-expanded', 'true');
        }
    }
    
    // Store current section
    localStorage.setItem('activeAdviserSection', currentSection);
    
    // Trigger initial event
    window.dispatchEvent(new CustomEvent('adviserMenuChanged', {
        detail: { section: currentSection }
    }));
});

// Function to get current active section
function getCurrentAdviserSection() {
    const storedSection = localStorage.getItem('activeAdviserSection');
    return storedSection || 'home';
}

// Function to check if a specific section is active
function isAdviserSection(sectionName) {
    return getCurrentAdviserSection() === sectionName;
}
