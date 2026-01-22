// Shared dashboard UI behaviors: notifications, user menu, sidebar dropdowns
(function(){
  'use strict';

  // Toggle notification dropdown
  window.toggleNotif = function(){
    const dropdown = document.getElementById('notifDropdown');
    if(!dropdown) return;
    dropdown.classList.toggle('hidden');
    dropdown.setAttribute('aria-expanded', !dropdown.classList.contains('hidden'));
  };

  window.openNotif = function(url){ window.location.href = url; };

  // User menu toggle
  function initUserMenu(){
    const userToggle = document.querySelector('.user-menu-toggle');
    const userMenu = document.querySelector('.user-menu');
    if(!userToggle || !userMenu) return;
    
    userToggle.addEventListener('click', function(e){
      e.stopPropagation();
      userMenu.classList.toggle('hidden');
      document.body.classList.toggle('user-menu-active', !userMenu.classList.contains('hidden'));
    });
    
    // Handle logout button click specifically
    const logoutBtn = document.querySelector('.logout-btn');
    if(logoutBtn) {
      logoutBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        e.preventDefault();
        console.log('Logout button clicked');
        if(typeof confirmLogout === 'function') {
          confirmLogout();
        } else {
          console.error('confirmLogout function not found');
        }
      });
    }
    
    document.addEventListener('click', function(e){
      // Allow clicks on logout button and menu items
      if(e.target.classList.contains('logout-btn') || 
         e.target.closest('.user-links li') || 
         userMenu.contains(e.target)) {
        return; // Don't close menu
      }
      // Don't close menu if clicking on menu toggle
      if(!userToggle.contains(e.target)){
        userMenu.classList.add('hidden');
        document.body.classList.remove('user-menu-active');
      }
    });
  }

  // Global click handler to close notif panel when clicking outside
  function initNotifClose(){
    window.addEventListener('click', function(event){
      if(!event.target.closest('.notif-wrapper')){
        const dropdown = document.getElementById('notifDropdown');
        if(dropdown){ dropdown.classList.add('hidden'); dropdown.setAttribute('aria-expanded', false); }
      }
    });
  }

  // Sidebar and dropdown buttons
  function initSidebar(){
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');
    const mainSection = document.querySelector('.main-section');
    if(menuToggle && sidebar && mainSection){
      menuToggle.addEventListener('click', function(){
        const isCollapsed = sidebar.classList.toggle('collapsed');
        mainSection.classList.toggle('collapsed');
        menuToggle.setAttribute('aria-expanded', !isCollapsed);
        if(isCollapsed){
          document.querySelectorAll('.dropdown-content.open').forEach(dc => dc.classList.remove('open'));
          document.querySelectorAll('.dropdown-btn[aria-expanded="true"]').forEach(btn => btn.setAttribute('aria-expanded', false));
        }
      });
    }

    document.querySelectorAll('.dropdown-btn').forEach(btn => {
      btn.addEventListener('click', function(e){
        if(sidebar && sidebar.classList.contains('collapsed')){ e.preventDefault(); return; }
        const dropdown = btn.nextElementSibling;
        if(!dropdown) return;
        const isOpen = dropdown.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen);
      });
    });
  }

  // Init: run on DOMContentLoaded, but also run immediately if document already parsed
  function initAll(){ initUserMenu(); initNotifClose(); initSidebar(); }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    // DOM already ready
    initAll();
  }
})();
