<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Home'); ?> | OrgSync+</title>
    <link rel="icon" href="<?php echo e(asset('images/favicon_io/favicon.ico')); ?>" type="image/x-icon">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Portal Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/student-portal.css')); ?>">
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="portal-nav" id="portalNav">
        <div class="nav-container">
            <a href="<?php echo e(route('portal.home')); ?>" class="nav-logo">
                <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="OrgSync+" class="logo-img" onerror="this.style.display='none'">
                <span class="logo-text">OrgSync<span class="logo-plus">+</span></span>
            </a>
            
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="<?php echo e(route('portal.home')); ?>" class="nav-link <?php echo e(request()->routeIs('portal.home') ? 'active' : ''); ?>">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('portal.organizations')); ?>" class="nav-link <?php echo e(request()->routeIs('portal.organizations*') ? 'active' : ''); ?>">
                        <i class="fas fa-building"></i>
                        <span>Organizations</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('portal.events')); ?>" class="nav-link <?php echo e(request()->routeIs('portal.events*') ? 'active' : ''); ?>">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Events</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('portal.announcements')); ?>" class="nav-link <?php echo e(request()->routeIs('portal.announcements') ? 'active' : ''); ?>">
                        <i class="fas fa-bullhorn"></i>
                        <span>Announcements</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('portal.about')); ?>" class="nav-link <?php echo e(request()->routeIs('portal.about') ? 'active' : ''); ?>">
                        <i class="fas fa-info-circle"></i>
                        <span>About</span>
                    </a>
                </li>
                <li class="nav-item nav-login">
                    <a href="<?php echo e(route('login')); ?>" class="nav-link login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="portal-main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="portal-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="OrgSync+" onerror="this.style.display='none'">
                        <span>OrgSync<span class="logo-plus">+</span></span>
                    </div>
                    <p class="footer-desc">
                        Empowering student organizations at CTU Main Campus through seamless digital management and collaboration.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('portal.home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('portal.organizations')); ?>">Organizations</a></li>
                        <li><a href="<?php echo e(route('portal.events')); ?>">Events</a></li>
                        <li><a href="<?php echo e(route('portal.announcements')); ?>">Announcements</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Resources</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('portal.about')); ?>">About OrgSync+</a></li>
                        <li><a href="<?php echo e(route('login')); ?>">Organization Login</a></li>
                        <li><a href="#">Help & Support</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>CTU Main Campus, Cebu City</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>sas@ctu.edu.ph</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>(032) 402-4060</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo e(date('Y')); ?> OrgSync+ | Student Affairs Services - CTU Main Campus. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Loading overlay used when navigating to login -->
    <div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
        <div class="loading-emblem" id="loadingEmblem">
            <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="Loading emblem">
        </div>
    </div>

    <style>
        /* Spin/loading animation for emblem when navigating to login */
        @keyframes emblemSpin {
            0% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(180deg) scale(0.98); }
            50% { transform: rotate(360deg) scale(1.02); }
            75% { transform: rotate(540deg) scale(0.98); }
            100% { transform: rotate(720deg) scale(1); }
        }
        
        /* Fullscreen loading overlay that shows the emblem centered as the loading effect */
        .loading-overlay {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity .18s ease, visibility .18s;
            z-index: 10020;
        }
        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .loading-emblem {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }
        .loading-emblem img {
            width: 140px;
            height: auto;
            display: block;
            filter: drop-shadow(0 8px 18px rgba(0,0,0,0.5));
        }
        .loading-emblem.spin {
            animation: emblemSpin 3000ms cubic-bezier(.2,.9,.3,1) both;
        }
        @media (prefers-reduced-motion: reduce) {
            .loading-emblem.spin { animation: none !important; }
        }
    </style>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileMenuToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('show');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-times');
        });

        // Sticky Navigation
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('portalNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Back to Top Button
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const nav = document.getElementById('navMenu');
            const toggle = document.getElementById('mobileMenuToggle');
            if (!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('show')) {
                nav.classList.remove('show');
                toggle.querySelector('i').classList.add('fa-bars');
                toggle.querySelector('i').classList.remove('fa-times');
            }
        });

        // Login button loading animation
        (function() {
            const loginLinks = document.querySelectorAll('a[href*="login"]');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const loadingEmblem = document.getElementById('loadingEmblem');
            
            if (!loadingOverlay || !loadingEmblem) return;
            
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            
            loginLinks.forEach(function(link) {
                link.addEventListener('click', function(ev) {
                    // Allow modifier / ctrl/cmd / middle-click to open in new tab immediately
                    if (ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.button === 1) {
                        return;
                    }
                    
                    ev.preventDefault();
                    const href = this.href;
                    
                    if (reduce) {
                        window.location.href = href;
                        return;
                    }
                    
                    // Show loading overlay with spinning emblem
                    loadingOverlay.classList.add('active');
                    loadingEmblem.classList.add('spin');
                    
                    // Navigate after animation starts
                    setTimeout(function() {
                        window.location.href = href;
                    }, 800);
                });
            });
        })();
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/student-portal/layout.blade.php ENDPATH**/ ?>