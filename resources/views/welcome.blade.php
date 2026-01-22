<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>OrgSync+</title>
    <link rel="icon" href="{{ asset('images/favicon_io/favicon.ico') }}" type="image/x-icon">
    <!-- League Spartan font -->
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Inline styles for the hero slideshow (keeps file self-contained) -->
    <style>
    :root{--hero-height:100vh;--overlay-color:rgba(0,0,0,0.38);--text-color:#fff;--accent:#ff7a00}
        html { scroll-behavior: smooth; }
        html,body{height:100%;margin:0;font-family:Poppins,Helvetica,sans-serif}
        .hero{position:relative;overflow:hidden;height:var(--hero-height);min-height:420px}
        .slideshow{position:absolute;inset:0}
        .slide{position:absolute;inset:0;opacity:0;transition:opacity 1s ease;will-change:opacity;background-size:cover;background-position:center}
        .slide img{width:100%;height:100%;object-fit:cover;display:block}
        .slide.active{opacity:1;z-index:1}

        /* Center overlay with emblem + brand + copy (match reference image) */
        .hero-overlay{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:2rem;color:var(--text-color);height:100%}
        .hero-overlay::before{content:"";position:absolute;inset:0;background:var(--overlay-color);z-index:1}
        .hero-overlay > *{position:relative;z-index:2;max-width:960px}

    /* Section navigation buttons inside hero */
    .section-nav{display:flex;gap:10px;justify-content:center;margin-top:18px}
    /* smoother interaction for the top-center buttons */
    .section-btn{
        background:rgba(255,255,255,0.12);
        color:#fff;
        border:1px solid rgba(255,255,255,0.12);
        padding:8px 14px;
        text-decoration: none;
        border-radius:999px;
        font-weight:600;
        cursor:pointer;
        -webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);
        transition:background 220ms cubic-bezier(.2,.9,.3,1),transform 220ms cubic-bezier(.2,.9,.3,1),box-shadow 220ms cubic-bezier(.2,.9,.3,1);
        will-change:transform,box-shadow,background;
        outline: none;
    }
    .section-btn:hover, .section-btn:focus-visible{
        background:linear-gradient(210deg,#ff8a00,#ff5e00,#0b2b57,#153e6d);
        transform:translateY(-4px) scale(1.02);
        box-shadow:0 8px 22px rgba(255,122,0,0.18), 0 2px 6px rgba(0,0,0,0.18);
    }
    /* Subtle keyboard focus ring for accessibility */
    .section-btn:focus-visible{box-shadow:0 8px 22px rgba(255,122,0,0.2),0 0 0 3px rgba(255,122,0,0.08)}
    
    /* Student Portal Button Highlight */
    .section-btn.student-portal-btn{
        background:linear-gradient(135deg,#ff7a00,#ff5e00);
        border-color:rgba(255,122,0,0.3);
        display:flex;
        align-items:center;
        gap:6px;
    }
    .section-btn.student-portal-btn:hover{
        background:linear-gradient(135deg,#ff5e00,#ff4500);
        transform:translateY(-4px) scale(1.05);
        box-shadow:0 8px 25px rgba(255,122,0,0.35), 0 2px 8px rgba(0,0,0,0.2);
    }

    /* Fixed top-center section bar */
    .section-bar{position:fixed;top:12px;left:50%;transform:translateX(-50%);z-index:10015;display:flex;gap:10px;padding:6px 10px;border-radius:999px;background:rgba(0,0,0,0.18);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
    @media (max-width:640px){.section-bar{padding:6px;gap:8px}.section-btn{padding:6px 10px;font-size:13px}}

    /* Prevent fixed top bar from covering anchored headings */
    /* The value should match roughly the bar height + some breathing room */
    section.page-section{scroll-margin-top:84px}
    @media (max-width:640px){ section.page-section{scroll-margin-top:64px} }

    /* Page section styles (moved from inline) */
    main.section-wrapper{margin:0}
    /* Make each section behave as one whole 'panel' that fills the viewport */
    section.page-section{
        min-height:calc(100vh - 120px); /* account for fixed bar + breathing room */
        display:flex;align-items:center;/* center content vertically */
        padding:64px 20px;
    }
    section.alt{background:linear-gradient(180deg,rgba(0,0,0,0.02),rgba(0,0,0,0))}
    .container{max-width:960px;margin:0 auto;color:#fff;font-size:18px;line-height:1.7}
    .container h2{font-size:32px;margin-bottom:0.75rem;color:inherit}
    .container p, .container ul, .container li{font-size:18px;color:inherit}
    /* Increase overall readability for lists */
    .container ul{padding-left:1.25rem}
    /* Key Roles section: ensure white text color */
    #key-roles{
        color: #fff;
    }

    /* Background image for About Us section */
    #about-us{
        background-image: url('{{ asset('images/about-bg.jpg') }}');
        background-size:cover;
        background-position:center;
        position:relative;
        z-index:1;
        color: #fff;
    }
    /* Dark overlay to keep copy readable on top of image (match About OrgSync overlay) */
    #about-us::before{
        content:"";
        position:absolute;inset:0;background:linear-gradient(rgba(0,0,0,0.4),rgba(0,0,0,0.6));z-index:0;
    }
    /* Ensure container content sits above overlay */
    #about-us .container{position:relative;z-index:2}

    /* Background image for About OrgSync section */
    #about-orgsync{
        background-image: url('{{ asset('images/orgsync-bg.jpg') }}');
        background-size:cover;
        background-position:center;
        position:relative;
        z-index:1;
        color: #fff;
    }
    /* Dark overlay to keep copy readable on top of image */
    #about-orgsync::before{
        content:"";
        position:absolute;inset:0;background:linear-gradient(rgba(0,0,0,0.4),rgba(0,0,0,0.6));z-index:0;
    }
    /* Ensure container content sits above overlay */
    #about-orgsync .container{position:relative;z-index:2}

    /* Responsive size adjustments so sections remain usable on smaller screens */
    @media (max-width:900px){ section.page-section{min-height:calc(100vh - 100px);padding:48px 18px} }
    @media (max-width:480px){ section.page-section{min-height:calc(100vh - 84px);padding:28px 12px} .container{padding:0 6px} }

    /* Brand group: emblem circle + brand text */
    .hero-brand{display:flex;align-items:center;gap:8px;justify-content:center;margin-bottom:0.5rem}
    .emblem-circle{width:170px;height:170px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:transparent;box-shadow:none}
    .emblem-circle img{width:100px;height:auto;display:block}

        /* Entrance grow (starts small) then gentle breathing loop */
        .emblem-circle, .brand-title{
            transform-origin:center center;
            /* enterGrow runs once to scale up from small; also fade in slightly after start */
            animation: enterGrow 1.8s cubic-bezier(.2,.9,.3,1) both;
        }

    .brand-title{display:inline-block;opacity:0;animation:fadeIn 1.2s ease 0.4s both, glowPulse 2.6s ease 2s both}

        @keyframes enterGrow{
            0%{transform:scale(0.6);filter:drop-shadow(0 0 0 rgba(255,255,255,0));}
            60%{transform:scale(1.06);filter:drop-shadow(0 18px 40px rgba(255,255,255,0.95));}
            100%{transform:scale(1);filter:drop-shadow(0 10px 30px rgba(255,255,255,0.9));}
        }

        @keyframes breath{
            0%{transform:scale(1);}
            50%{transform:scale(1.02);}
            100%{transform:scale(1);}
        }

        @keyframes fadeIn{
            0%{opacity:0}
            100%{opacity:1}
        }

        /* One-shot glow-in then glow-out for title */
        @keyframes glowPulse{
            0%{
                text-shadow:0 6px 12px rgba(0,0,0,0.72), 0 0 8px rgba(255,255,255,0.14);
            }
            35%{
                text-shadow:0 8px 20px rgba(0,0,0,0.72), 0 0 30px rgba(255,255,255,0.6);
            }
            70%{
                text-shadow:0 6px 12px rgba(0,0,0,0.72), 0 0 12px rgba(255,255,255,0.3);
            }
            100%{
                text-shadow:0 6px 12px rgba(0,0,0,0.72), 0 0 8px rgba(255,255,255,0.14);
            }
        }

        /* One-shot glow for emblem image via filter animation */
        @keyframes glowImage{
            0%{filter: drop-shadow(0 6px 12px rgba(0,0,0,0.6)) drop-shadow(0 4px 8px rgba(255,255,255,0.12));}
            35%{filter: drop-shadow(0 8px 18px rgba(0,0,0,0.7)) drop-shadow(0 8px 28px rgba(255,255,255,0.5));}
            70%{filter: drop-shadow(0 6px 12px rgba(0,0,0,0.6)) drop-shadow(0 5px 12px rgba(255,255,255,0.22));}
            100%{filter: drop-shadow(0 6px 12px rgba(0,0,0,0.6)) drop-shadow(0 4px 8px rgba(255,255,255,0.12));}
        }

        /* Respect user preference to reduce motion */
        @media (prefers-reduced-motion: reduce){
            .emblem-circle, .brand-title, .hero-copy{animation:none;}
        }

    /* Reduce white glow for brand title to improve readability (base state) */
    .brand-title{ text-shadow:0 6px 12px rgba(0,0,0,0.72), 0 0 8px rgba(255,255,255,0.14); }

    /* Emblem: subtle white halo plus dark drop shadow for contrast */
    .emblem-circle img{filter: drop-shadow(0 6px 12px rgba(0,0,0,0.6)) drop-shadow(0 4px 8px rgba(255,255,255,0.12)); animation: glowImage 2.6s ease 2s both}

    /* Make the hero copy have a subtle grey drop shadow and fade in */
    .hero-copy{ text-shadow:0 6px 10px rgba(80,80,80,0.45); opacity:0; animation:fadeIn 2.2s ease 1.2s both }

    /* remove background: let the gradient text sit directly on the image; tighten spacing */
    .brand-text{display:flex;flex-direction:column;align-items:center;margin-right:2px;padding:2px 6px;border-radius:6px;background:transparent}
    .brand-title{font-family:'League Spartan',Helvetica,sans-serif; font-size:56px;margin:0;font-weight:800;letter-spacing:0.5px;color:#ffffff}
    /* Org - navy-blue gradient */
    .brand-title .org{background:linear-gradient(180deg,#0b2b57,#153e6d);-webkit-background-clip:text;background-clip:text;color:transparent;display:inline-block}
    /* Sync+ - orange gradient */
    .brand-title .sync{background:linear-gradient(180deg,#ff8a00,#ff5e00);-webkit-background-clip:text;background-clip:text;color:transparent;display:inline-block}
    /* Option B: white glow + stronger dark stroke for contrast; also run entrance/fade/glow animations */
    .brand-title{
        -webkit-text-stroke:1.5px rgba(255, 255, 255, 0.7);
        text-shadow:0 6px 12px rgba(0,0,0,0.72), 0 0 8px rgba(255,255,255,0.14);
        /* grow (enter), fade in, then one-shot glow-in/out */
        animation: enterGrow 1.8s cubic-bezier(.2,.9,.3,1) both, fadeIn 1.2s ease 0.4s both, glowPulse 2.6s ease 2s both;
    }
        .hero-copy{font-size:18px;line-height:1.5;margin:0 1rem;color:#ffffff;font-weight:600;text-shadow:0 1px 4px rgba(0,0,0,0.45)}

        /* Responsive tweaks */
        @media (max-width:1200px){:root{--hero-height:80vh}.brand-title{font-size:48px}.hero-copy{font-size:22px}}
        @media (max-width:900px){:root{--hero-height:60vh}.brand-title{font-size:36px}.hero-copy{font-size:18px}}
    @media (max-width:480px){:root{--hero-height:50vh}.brand-title{font-size:26px}.hero-copy{font-size:16px;padding:0 0.75rem}.emblem-circle{width:120px;height:120px}.emblem-circle img{width:70px}}

    /* Ensure slideshow covers full viewport */
    .slideshow, .slide img{height:100vh}

    /* Key Roles slideshow (crossfade) */
    #key-roles{position:relative;overflow:hidden}
    .key-slideshow{position:absolute;inset:0;z-index:1}
    .key-slide{
        position:absolute;
        inset:0;
        background-size:cover;
        background-position:center;
        background-repeat:no-repeat;
        opacity:0;
        transition:opacity 1200ms ease-in-out;
        z-index:1;
        will-change:opacity;
    }
    .key-slide.active{opacity:1;z-index:2}
    /* Add overlay for Key Roles */
    #key-roles::before{
        content:"";
        position:absolute;inset:0;background:linear-gradient(rgba(0,0,0,0.4),rgba(0,0,0,0.6));z-index:3;
    }
    /* Ensure container content sits above overlay */
    #key-roles .container{position:relative;z-index:4}

     /* User icon (top-right) — show only the icon image (no circular background)
         Keep it clickable and visually prominent with a subtle shadow and scale on hover */
    .user-icon{position:fixed;top:18px;right:20px;display:flex;align-items:center;justify-content:center;padding:6px;background:transparent;border-radius:4px;box-shadow:none;z-index:10010;transition:transform .18s ease,opacity .18s ease}
    .user-icon img{width:100px;height:60px;display:block;filter:drop-shadow(0 4px 10px rgba(0,0,0,0.45));border-radius:0}
    .user-icon:hover{transform:translateY(-2px) scale(1.08);opacity:0.95}
     @media (max-width:480px){.user-icon{top:12px;right:12px;padding:4px}.user-icon img{width:30px;height:30px}}
    
    /* Spin/loading animation for emblem when navigating to login */
    @keyframes emblemSpin {
        0% { transform: rotate(0deg) scale(1); }
        25% { transform: rotate(180deg) scale(0.98); }
        50% { transform: rotate(360deg) scale(1.02); }
        75% { transform: rotate(540deg) scale(0.98); }
        100% { transform: rotate(720deg) scale(1); }
    }
    /* Apply spin to the emblem container so rotation is clearly visible (about 3s) */
    .emblem-circle.spin-loading{animation: emblemSpin 3000ms cubic-bezier(.2,.9,.3,1) both}
    @media (prefers-reduced-motion: reduce){
        .emblem-circle.spin-loading{animation: none !important}
    }

    /* Fullscreen loading overlay that shows the emblem centered as the loading effect */
    .loading-overlay{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.45);opacity:0;visibility:hidden;transition:opacity .18s ease,visibility .18s;z-index:10020}
    .loading-overlay.active{opacity:1;visibility:visible}
    .loading-emblem{width:200px;height:200px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:transparent}
    .loading-emblem img{width:140px;height:auto;display:block;filter:drop-shadow(0 8px 18px rgba(0,0,0,0.5))}
    .loading-emblem.spin{animation: emblemSpin 3000ms cubic-bezier(.2,.9,.3,1) both}
    @media (prefers-reduced-motion: reduce){
        .loading-emblem.spin{animation:none !important}
    }
    .footer {
        position: fixed;
        bottom: 10px;
        width: 100%;
        text-align: center;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.95);
        text-shadow: 0 0 6px rgba(0,0,0,0.6);
        z-index: 10005; /* appear above overlays but below modal overlays */
        pointer-events: auto;
        padding: 8px 0;
        opacity: 0.0; /* start hidden, animate in */
        transform: none;
        animation: footerFade 900ms ease 800ms both;
    }

    /* Footer dark mode when page area underneath is light */
    .footer.footer-dark{ color: #111; text-shadow: none; }
    .footer.footer-dark a{ color: #111 }

    @keyframes footerFade {
        from { opacity: 0; }
        to { opacity: 0.95; }
    }

    @media (prefers-reduced-motion: reduce) {
        .footer { animation: none !important; opacity: 0.95; }
    }
    </style>

</head>
<body>

    {{-- MAINTENANCE MODE OVERLAY - Blocks all access when enabled --}}
    @if(isset($maintenance_mode) && $maintenance_mode)
    <div class="maintenance-fullscreen-overlay" id="maintenanceOverlay">
        <div class="maintenance-content">
            <div class="maintenance-icon-container">
                <div class="maintenance-gear gear-1">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 15.5A3.5 3.5 0 0 1 8.5 12 3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5 3.5 3.5 0 0 1-3.5 3.5m7.43-2.53c.04-.32.07-.64.07-.97 0-.33-.03-.66-.07-1l2.11-1.63c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.31-.61-.22l-2.49 1c-.52-.39-1.06-.73-1.69-.98l-.37-2.65A.506.506 0 0 0 14 2h-4c-.25 0-.46.18-.5.42l-.37 2.65c-.63.25-1.17.59-1.69.98l-2.49-1c-.22-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64L4.57 11c-.04.34-.07.67-.07 1 0 .33.03.65.07.97l-2.11 1.66c-.19.15-.25.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1.01c.52.4 1.06.74 1.69.99l.37 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.37-2.65c.63-.26 1.17-.59 1.69-.99l2.49 1.01c.22.08.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.66z"/>
                    </svg>
                </div>
                <div class="maintenance-gear gear-2">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 15.5A3.5 3.5 0 0 1 8.5 12 3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5 3.5 3.5 0 0 1-3.5 3.5m7.43-2.53c.04-.32.07-.64.07-.97 0-.33-.03-.66-.07-1l2.11-1.63c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.31-.61-.22l-2.49 1c-.52-.39-1.06-.73-1.69-.98l-.37-2.65A.506.506 0 0 0 14 2h-4c-.25 0-.46.18-.5.42l-.37 2.65c-.63.25-1.17.59-1.69.98l-2.49-1c-.22-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64L4.57 11c-.04.34-.07.67-.07 1 0 .33.03.65.07.97l-2.11 1.66c-.19.15-.25.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1.01c.52.4 1.06.74 1.69.99l.37 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.37-2.65c.63-.26 1.17-.59 1.69-.99l2.49 1.01c.22.08.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.66z"/>
                    </svg>
                </div>
            </div>
            
            <div class="maintenance-logo">
                <img src="{{ asset('images/LOGO.png') }}" alt="OrgSync+ Logo">
            </div>
            
            <h1 class="maintenance-title">
                <span class="org">Org</span><span class="sync">Sync+</span>
            </h1>
            
            <div class="maintenance-badge">
                <i class="fas fa-tools"></i> MAINTENANCE MODE
            </div>
            
            <h2 class="maintenance-heading">System Under Maintenance</h2>
            
            <p class="maintenance-message">
                {{ \App\Models\SystemSetting::getMaintenanceMessage() }}
            </p>
            
            <div class="maintenance-info">
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>We're working to improve your experience</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>All transactions are temporarily suspended</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-bell"></i>
                    <span>Please check back later</span>
                </div>
            </div>
            
            <div class="maintenance-contact">
                <p>For urgent matters, please contact:</p>
                <a href="mailto:sas@ctu.edu.ph" class="contact-link">
                    <i class="fas fa-envelope"></i> sas@ctu.edu.ph
                </a>
            </div>
            
            <div class="maintenance-footer-text">
                <small>&copy; {{ date('Y') }} OrgSync+ | Student Activities Section - CTU Main Campus</small>
            </div>
        </div>
    </div>
    
    <style>
        /* Maintenance Mode Full Screen Overlay */
        .maintenance-fullscreen-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: linear-gradient(135deg, #0b2b57 0%, #153e6d 50%, #1a4a7a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
            padding: 20px;
        }
        
        .maintenance-content {
            text-align: center;
            max-width: 600px;
            width: 100%;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Animated Gears */
        .maintenance-icon-container {
            position: relative;
            height: 80px;
            margin-bottom: 20px;
        }
        
        .maintenance-gear {
            position: absolute;
            color: rgba(255, 122, 0, 0.8);
        }
        
        .maintenance-gear svg {
            width: 50px;
            height: 50px;
        }
        
        .gear-1 {
            left: calc(50% - 45px);
            top: 0;
            animation: rotateGear 4s linear infinite;
        }
        
        .gear-2 {
            left: calc(50% + 5px);
            top: 25px;
            animation: rotateGearReverse 4s linear infinite;
        }
        
        .gear-2 svg {
            width: 40px;
            height: 40px;
        }
        
        @keyframes rotateGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes rotateGearReverse {
            from { transform: rotate(0deg); }
            to { transform: rotate(-360deg); }
        }
        
        /* Logo */
        .maintenance-logo {
            margin-bottom: 15px;
        }
        
        .maintenance-logo img {
            width: 120px;
            height: auto;
            filter: drop-shadow(0 8px 20px rgba(0, 0, 0, 0.4));
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Title */
        .maintenance-title {
            font-family: 'League Spartan', sans-serif;
            font-size: 48px;
            font-weight: 800;
            margin: 0 0 15px 0;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.5);
        }
        
        .maintenance-title .org {
            background: linear-gradient(180deg, #ffffff, #e0e0e0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .maintenance-title .sync {
            background: linear-gradient(180deg, #ff8a00, #ff5e00);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Badge */
        .maintenance-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #ff8a00, #ff5e00);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(255, 122, 0, 0.4);
            animation: badgePulse 2s ease-in-out infinite;
        }
        
        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(255, 122, 0, 0.4); }
            50% { box-shadow: 0 4px 25px rgba(255, 122, 0, 0.6); }
        }
        
        /* Heading */
        .maintenance-heading {
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 15px 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        /* Message */
        .maintenance-message {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            line-height: 1.7;
            margin: 0 0 25px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            border-left: 4px solid #ff8a00;
        }
        
        /* Info Items */
        .maintenance-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 14px;
        }
        
        .info-item i {
            color: #ff8a00;
            font-size: 16px;
        }
        
        /* Contact */
        .maintenance-contact {
            margin-bottom: 20px;
        }
        
        .maintenance-contact p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            margin: 0 0 8px 0;
        }
        
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ff8a00;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .contact-link:hover {
            color: #ffaa00;
            transform: translateY(-2px);
        }
        
        /* Footer */
        .maintenance-footer-text {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }
        
        /* Responsive */
        @media (max-width: 600px) {
            .maintenance-title {
                font-size: 36px;
            }
            
            .maintenance-heading {
                font-size: 22px;
            }
            
            .maintenance-message {
                font-size: 14px;
                padding: 15px;
            }
            
            .maintenance-logo img {
                width: 100px;
            }
        }
    </style>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @else

    <!-- Fixed top-center quick links -->
    <nav class="section-bar" role="navigation" aria-label="Quick site sections">
        <a class="section-btn" href="#about-us" aria-label="Scroll to About Us">ABOUT US</a>
        <a class="section-btn" href="#key-roles" aria-label="Scroll to Key Roles">KEY ROLES</a>
        <a class="section-btn" href="#about-orgsync" aria-label="Scroll to About OrgSync">ABOUT ORGSYNC+</a>
        <a class="section-btn student-portal-btn" href="{{ route('portal.home') }}" aria-label="Go to Student Portal">
            <i class="fas fa-users"></i> STUDENT PORTAL
        </a>
    </nav>

    <!-- Top-right user/login icon linking to login page -->
    <a href="{{ route('login') }}" class="user-icon" aria-label="Open login page" title="Login">
        <img src="{{ asset('images/ICONS/USER ICON.png') }}" alt="User login">
    </a>

    <!-- Hero slideshow using SAS IMAGE files and centered logo overlay -->
    <header class="hero" role="banner" aria-label="OrgSync hero slideshow">
        <div class="slideshow" aria-hidden="false">
            <div class="slide active"><img src="{{ asset('images/SAS IMAGE 1.jpg') }}" alt="Event background 1"></div>
            <div class="slide"><img src="{{ asset('images/SAS IMAGE 2.jpg') }}" alt="Event background 2"></div>
            <div class="slide"><img src="{{ asset('images/SAS IMAGE 3.jpg') }}" alt="Event background 3"></div>
            <div class="slide"><img src="{{ asset('images/SAS IMAGE 4.jpg') }}" alt="Event background 4"></div>
            <div class="slide"><img src="{{ asset('images/SAS IMAGE 5.jpg') }}" alt="Event background 5"></div>
        </div>

        <div class="hero-overlay">
            <div class="hero-brand">
                <div class="emblem-circle" aria-hidden="true">
                    <img src="{{ asset('images/LOGO.png') }}" alt="OrgSync emblem">
                </div>
                <div class="brand-text">
                    <div class="brand-title"><span class="org">Org</span><span class="sync">Sync+</span></div>
                </div>
            </div>

            <p class="hero-copy">OrgSync+ is a centralized digital platform designed to streamline student organization management through automation, real-time monitoring, and actionable data insights. The system will digitize paper-based processes through signatory routing, document tracking, and centralized record-keeping.</p>
        </div>
        <!-- controls removed: autoplay-only slideshow -->
    </header>

    <!-- Keep site script tag if present elsewhere; add small slideshow script below -->
    <script>
        (function(){
            const slides = Array.from(document.querySelectorAll('.slide'));
            let idx = 0;
            const delay = 4500; // ms
            let timer = null;

            function show(i){
                slides.forEach(s=>s.classList.remove('active'));
                slides[(i + slides.length) % slides.length].classList.add('active');
                idx = (i + slides.length) % slides.length;
            }

            function next(){ show(idx+1); }
            function start(){ stop(); timer = setInterval(next, delay); }
            function stop(){ if(timer){ clearInterval(timer); timer = null; } }

            // autoplay only (no pause on hover, no controls)
            start();
        })();
    </script>

        <script>
            // Key Roles crossfade slideshow using .key-slide elements
            document.addEventListener('DOMContentLoaded', function(){
                const slides = Array.from(document.querySelectorAll('#key-roles .key-slide'));
                console.log('Key Roles slides found:', slides.length);
                
                if (!slides.length) return;
                
                let idx = 0;
                const delay = 4500;

                function show(i){
                    console.log('Showing Key Roles slide:', i);
                    slides.forEach(s => s.classList.remove('active'));
                    slides[(i + slides.length) % slides.length].classList.add('active');
                    idx = (i + slides.length) % slides.length;
                }

                function next(){ 
                    show(idx + 1); 
                }

                // Ensure first slide is visible
                show(0);
                
                // Start slideshow only if motion is allowed
                if (!window.matchMedia || !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    const slideInterval = setInterval(next, delay);
                    console.log('Key Roles slideshow started');
                    
                    // Optional: pause on hover
                    const keySection = document.getElementById('key-roles');
                    if (keySection) {
                        keySection.addEventListener('mouseenter', () => clearInterval(slideInterval));
                        keySection.addEventListener('mouseleave', () => {
                            clearInterval(slideInterval);
                            setInterval(next, delay);
                        });
                    }
                } else {
                    console.log('Key Roles slideshow disabled due to reduced motion preference');
                }
            });
        </script>

            <!-- Page sections for the quick links -->
            <main class="section-wrapper">
                <section id="about-us" class="page-section alt">
                    <div class="container">
                    <h2>About Us</h2>
                    <p>OrgSync+ is developed to support student organizations by simplifying administrative tasks and centralizing records. We partner with campus units to ensure accurate record keeping and timely routing.</p>
                </div>
            </section>

                <section id="key-roles" class="page-section">
                    <div class="key-slideshow" aria-hidden="true">
                        <div class="key-slide active" style="background-image: url('{{ asset('images/key-roles-image1.jpg') }}')"></div>
                        <div class="key-slide" style="background-image: url('{{ asset('images/key-roles-image2.jpg') }}')"></div>
                        <div class="key-slide" style="background-image: url('{{ asset('images/key-roles-image3.jpg') }}')"></div>
                        <div class="key-slide" style="background-image: url('{{ asset('images/key-roles-image4.jpg') }}')"></div>
                    </div>
                    <div class="container">
                    <h2>Key Roles</h2>
                    <ul>
                        <li>Student Organization Officers</li>
                        <li>Advisers</li>
                        <li>SAS Administrators</li>
                        <li>IT Administrators</li>
                    </ul>
                </div>
            </section>

                <section id="about-orgsync" class="page-section alt">
                    <div class="container">
                    <h2>About OrgSync+</h2>
                    <p>OrgSync+ centralizes processes such as document submission, approval workflows, and event calendars, giving organizations better visibility and automated tracking.</p>
                </div>
            </section>
            </main>

    <!-- Loading overlay used when user requests login -->
    <div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
        <div class="loading-emblem" id="loadingEmblem">
            <img src="{{ asset('images/LOGO.png') }}" alt="Loading emblem">
        </div>
    </div>

    <script>
    // Show centered emblem as a loading effect when the user icon is clicked, then navigate.
    (function(){
        const userIcon = document.querySelector('.user-icon');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const loadingEmblem = document.getElementById('loadingEmblem');
        const loginHref = '{{ route("login") }}';

        if (!userIcon) {
            console.error('User icon not found');
            return;
        }

        if (!loadingOverlay || !loadingEmblem) {
            // If loading elements are missing, fallback to direct navigation
            console.log('Loading overlay elements missing, using direct navigation');
            userIcon.addEventListener('click', function(ev) {
                if (ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.button === 1) {
                    return;
                }
                ev.preventDefault();
                console.log('Direct navigation to login');
                window.location.href = loginHref;
            });
            return;
        }

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        userIcon.addEventListener('click', function(ev){
            console.log('User icon clicked, href:', loginHref);
            
            // allow modifier / ctrl/cmd / middle-click to open in new tab immediately
            if (ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.button === 1) {
                console.log('Modifier key detected, allowing default behavior');
                return; // let browser handle
            }

            ev.preventDefault();

            if (reduce) {
                console.log('Reduced motion, navigating directly');
                window.location.href = loginHref;
                return;
            }

            console.log('Starting loading animation');
            // show overlay
            loadingOverlay.classList.add('active');

            // restart spin animation on the loading emblem
            loadingEmblem.classList.remove('spin');
            void loadingEmblem.offsetWidth;
            loadingEmblem.classList.add('spin');

            let done = false;
            function go(){ 
                if(done) return; 
                done = true; 
                console.log('Navigating to:', loginHref);
                window.location.href = loginHref; 
            }

            // Listen for animationend on the loading emblem
            loadingEmblem.addEventListener('animationend', function handler(){
                console.log('Animation ended, navigating');
                loadingEmblem.removeEventListener('animationend', handler);
                go();
            });

            // Fallback timer - navigate after ~1.5s in case animationend doesn't fire
            setTimeout(function() {
                console.log('Timeout fallback triggered');
                go();
            }, 1500);
        });

        console.log('User icon click handler with loading animation attached');
    })();
    </script>

    <footer class="footer" role="contentinfo">
        <!-- You can use Blade for dynamic year or credits -->
        Developed by: BSIS 4-A &copy; {{ date('Y') }} OrgSync+. All rights reserved.
    </footer>
    
    @endif {{-- End of maintenance mode check --}}
</body>
</html>