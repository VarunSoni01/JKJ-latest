<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?> - Jeevan Ka Jal</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <style>
        :root {
            --bg-1: #fffaf5;
            --bg-2: #fff8ee;
            --card: #ffffff;
            --text: #0b1420;
            --muted: #6b7280;
            --accent-gold: #ffbf3b;
            --accent-orange: #ff8a00;
            --accent-deep: #ff6a00;
            --success: #10b981;
            --radius: 12px;
            --shadow: 0 12px 30px rgba(14, 18, 26, 0.08);
        }

        html,
        body {
            height: 100%;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?php echo base_url("assets/images/bg-image.png"); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.3;
            z-index: -1;
            pointer-events: none;
        }

        body {
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            margin: 0;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: linear-gradient(180deg, var(--bg-1) 0%, var(--bg-2) 100%);
        }

        /* Header */
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            /* margin: 28px auto; */
            margin: 28px 28px;
            border-radius: 12px;
            /* max-width: 1100px; */
            background: #fff;
            box-shadow: 0 6px 18px rgba(18, 24, 32, 0.06);
            border: 1px solid rgba(18, 24, 32, 0.04)
        }

        .brand-sub {
            display: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand-accent {
            width: 72px;
            height: 72px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 72px;
            box-shadow: 0 8px 20px rgba(255, 160, 50, 0.06);
            background: linear-gradient(180deg, var(--accent-gold), var(--accent-orange))
        }

        .logo-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: contain
        }

        .brand-text {
            line-height: 1
        }

        .brand-name {
            font-weight: 800;
            color: var(--text);
            font-size: 18px
        }

        .brand-sub {
            font-size: 12px;
            color: var(--muted)
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .site-nav {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .nav-link {
            color: var(--muted);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: color .18s ease;
            position: relative;
            overflow: visible;
            white-space: nowrap;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 6px;
            height: 3px;
            background: transparent;
            border-radius: 999px;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform .18s ease, background .18s ease, opacity .18s;
            opacity: 0;
        }

        .nav-active:hover {
            color: #ffffff;
            transform: none;
        }

        .nav-link:hover::after {
            transform: scaleX(1);
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
            opacity: 1;
        }

        .nav-active {
            background: linear-gradient(90deg, rgba(255, 203, 80, 1), rgba(255, 138, 0, 0.95));
            color: #2b1b00;
            box-shadow: 0 6px 18px rgba(255, 160, 50, 0.08)
        }

        .logout-btn {
            background: transparent;
            color: var(--muted);
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: all .18s ease;
            border: 1px solid rgba(18, 24, 32, 0.1);
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.05);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.2);
            text-decoration: none;
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background .18s ease;
        }

        .hamburger:hover {
            background: rgba(255, 191, 59, 0.1);
        }

        .hamburger span {
            width: 24px;
            height: 3px;
            background: var(--accent-orange);
            border-radius: 3px;
            transition: all .3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(7px, 7px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        /* Mobile Menu Overlay */
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            opacity: 0;
            transition: opacity .3s ease;
        }

        .mobile-menu-overlay.active {
            display: block;
            opacity: 1;
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            max-width: 85%;
            height: 100vh;
            background: white;
            box-shadow: -4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 999;
            transition: right .3s ease;
            overflow-y: auto;
            padding: 20px;
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(18, 24, 32, 0.08);
        }

        .mobile-menu-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text);
        }

        .close-menu {
            background: transparent;
            border: none;
            font-size: 28px;
            color: var(--muted);
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: background .18s ease;
        }

        .close-menu:hover {
            background: rgba(18, 24, 32, 0.05);
        }

        .mobile-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mobile-nav .nav-link {
            padding: 12px 16px;
            font-size: 16px;
            border-radius: 8px;
            display: block;
        }

        .mobile-nav .logout-btn {
            margin-top: 16px;
            padding: 12px 16px;
            font-size: 16px;
            justify-content: center;
        }

        .wrap {
            /* max-width: 1100px; */
            margin: 0 auto 48px;
            padding: 28px;
        }

        .container {
            background: var(--card);
            border-radius: var(--radius);
            padding: 40px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            box-shadow: var(--shadow);
            animation: slideUp 0.4s ease-out;
            max-width: 100% !important;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Call Support Box */
        .call-box {
            background: linear-gradient(90deg, var(--success), #20c997);
            padding: 35px 30px;
            border-radius: var(--radius);
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.2);
            overflow: hidden;
            max-width: 100%;
            box-sizing: border-box;
        }

        .call-box h2 {
            color: white;
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .call-box p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .phone-button {
            background: white;
            color: var(--success);
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform .18s ease, box-shadow .18s ease;
            letter-spacing: 0.5px;
            max-width: 100%;
            box-sizing: border-box;
            word-break: break-word;
        }

        .phone-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: var(--success);
        }

        .phone-icon {
            display: inline-block;
            animation: ring 2s infinite;
            margin-right: 8px;
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(-15deg);
            }

            20%,
            40% {
                transform: rotate(15deg);
            }
        }

        .support-hours {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 20px;
        }

        /* Info Section */
        .info-section {
            background: linear-gradient(135deg, #fff9e6 0%, #ffe6cc 100%);
            padding: 35px 30px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            border: 2px solid var(--accent-gold);
            box-shadow: 0 12px 40px rgba(255, 191, 59, 0.15);
        }

        .info-section h3 {
            color: var(--text);
            font-size: 26px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 800;
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .info-section p {
            color: var(--text);
            font-size: 16px;
            line-height: 1.9;
            text-align: center;
            margin: 0;
        }

        .info-highlight {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid var(--accent-gold);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .feature-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            color: var(--text);
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* Steps */
        .steps {
            margin-top: 30px;
        }

        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 20px;
            background: #fbfaf7;
            border-radius: var(--radius);
            border: 1px solid rgba(18, 24, 32, 0.04);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .step:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(18, 24, 32, 0.06);
        }

        .step-number {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
            color: #291900;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .step-text {
            flex: 1;
        }

        .step-text strong {
            color: var(--text);
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .step-text p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        /* User Type Cards */
        .user-type-section {
            margin-bottom: 30px;
        }

        .user-type-section h2 {
            color: var(--text);
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 700;
        }

        .user-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .user-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 30px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform .18s ease, box-shadow .18s ease;
            overflow: hidden;
            max-width: 100%;
            box-sizing: border-box;
        }

        .user-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(18, 24, 32, 0.1);
        }

        .user-card-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .user-card-icon.existing {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .user-card-icon.new {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
        }

        .user-card h3 {
            color: var(--text);
            font-size: 20px;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .user-card p {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .user-card-btn {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
            color: #291900;
            padding: 16px 32px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(255, 150, 50, 0.08);
            transition: transform .18s ease, box-shadow .18s ease;
            font-size: 18px;
            max-width: 100%;
            box-sizing: border-box;
            word-break: break-word;
        }

        .user-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255, 150, 50, 0.15);
            text-decoration: none;
            color: #291900;
        }

        .user-card-btn.secondary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .user-card-btn.secondary:hover {
            color: white;
        }

        .divider {
            text-align: center;
            margin: 40px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            background: rgba(18, 24, 32, 0.1);
        }

        .divider span {
            background: var(--bg-1);
            padding: 0 20px;
            position: relative;
            color: var(--muted);
            font-weight: 600;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .site-header {
                flex-direction: row;
                align-items: center;
                margin: 15px;
                padding: 15px;
            }

            .brand-accent {
                width: 60px;
                height: 60px;
                flex: 0 0 60px;
            }

            .logo-img {
                width: 40px;
                height: 40px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-sub {
                font-size: 11px;
            }

            .header-right {
                margin-left: auto;
            }

            .site-nav {
                display: none;
            }

            .logout-btn {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            .nav-link {
                padding: 6px 10px;
                font-size: 14px;
            }

            .wrap {
                padding: 15px;
                margin-bottom: 30px;
            }

            .container {
                padding: 25px 15px;
            }

            .user-type-section h2 {
                font-size: 20px;
            }

            .user-type-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .user-card {
                padding: 25px 15px;
            }

            .user-card h3 {
                font-size: 18px;
            }

            .user-card p {
                font-size: 15px;
            }

            .user-card-btn {
                font-size: 16px !important;
                padding: 14px 28px !important;
                width: 100%;
            }

            .call-box {
                padding: 25px 20px;
            }

            .call-box h2 {
                font-size: 18px;
            }

            .call-box p {
                font-size: 15px;
            }

            .phone-button {
                font-size: 18px !important;
                padding: 14px 28px !important;
                display: block;
                text-align: center;
            }

            .support-hours {
                font-size: 14px;
            }

            .info-section {
                padding: 25px 20px;
            }

            .info-section h3 {
                font-size: 20px;
            }

            .info-section p {
                font-size: 15px;
            }

            .info-highlight p {
                font-size: 16px !important;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .feature-item {
                font-size: 12px;
                padding: 10px 8px;
            }

            .step {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 15px;
            }

            .step-number {
                margin-right: 0;
                margin-bottom: 12px;
            }

            .divider {
                margin: 30px 0;
            }
        }

        @media (max-width: 576px) {
            .site-header {
                margin: 10px;
                padding: 12px;
            }

            .wrap {
                padding: 10px;
                margin-bottom: 20px;
            }

            .container {
                padding: 20px 12px;
            }

            .brand-accent {
                width: 50px;
                height: 50px;
                flex: 0 0 50px;
            }

            .logo-img {
                width: 35px;
                height: 35px;
            }

            .brand-name {
                font-size: 14px;
            }

            .brand-sub {
                font-size: 10px;
            }

            .user-type-section p {
                font-size: 15px !important;
                padding: 0 10px;
            }

            .user-card-icon {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }

            .call-box h2 {
                font-size: 16px;
            }

            .phone-button {
                font-size: 16px !important;
                padding: 12px 20px !important;
            }

            .info-section h3 {
                font-size: 18px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Site header / branding -->
    <header class="site-header">
        <div class="brand">
            <div class="brand-accent">
                <img src="<?php echo base_url('assets/images/jkj-logo.png'); ?>" alt="Jeevan Ka Jal" class="logo-img" />
            </div>
            <div class="brand-text">
                <div class="brand-name">Jeevan Ka Jal</div>
                <div class="brand-sub">Water for life — donations &amp; plans</div>
            </div>
        </div>
        <div class="header-right">
            <nav class="site-nav">
                <a href="<?php echo site_url(); ?>" class="nav-link <?php echo (uri_string() == '' || uri_string() == 'campaigns') ? 'nav-active' : ''; ?>">Home</a>
                <a href="<?php echo site_url('plans'); ?>" class="nav-link <?php echo (uri_string() == 'plans') ? 'nav-active' : ''; ?>">Plans</a>
                <!-- <a href="#" class="nav-link">About</a> -->
            </nav>
            <a href="<?php echo site_url('user/logout'); ?>" class="logout-btn" id="logoutBtn" style="display: none;">
                <span>🚪</span>
                Logout
            </a>
            <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <div class="mobile-menu-title">Menu</div>
            <button class="close-menu" id="closeMenuBtn" aria-label="Close Menu">&times;</button>
        </div>
        <nav class="mobile-nav">
            <a href="<?php echo site_url(); ?>" class="nav-link <?php echo (uri_string() == '') ? 'nav-active' : ''; ?>">🏠 Home</a>
            <a href="<?php echo site_url('plans'); ?>" class="nav-link <?php echo (uri_string() == 'plans') ? 'nav-active' : ''; ?>">📋 Plans</a>
            <!-- <a href="#" class="nav-link">ℹ️ About</a> -->
            <a href="<?php echo site_url('user/logout'); ?>" class="logout-btn" id="mobileLogoutBtn" style="display: none;">
                <span>🚪</span>
                Logout
            </a>
        </nav>
    </div>

    <script>
        // Mobile Menu Toggle
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const closeMenuBtn = document.getElementById('closeMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');

        function openMobileMenu() {
            hamburgerBtn.classList.add('active');
            mobileMenu.classList.add('active');
            mobileMenuOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            hamburgerBtn.classList.remove('active');
            mobileMenu.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        hamburgerBtn.addEventListener('click', openMobileMenu);
        closeMenuBtn.addEventListener('click', closeMobileMenu);
        mobileMenuOverlay.addEventListener('click', closeMobileMenu);

        // Close menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                closeMobileMenu();
            }
        });

        // Check if user is verified and show/hide logout buttons
        function checkUserVerification() {
            try {
                const isVerified = localStorage.getItem('isVerified');
                const expiryTime = localStorage.getItem('expiryTime');
                const userToken = localStorage.getItem('userToken');
                const logoutBtn = document.getElementById('logoutBtn');
                const mobileLogoutBtn = document.getElementById('mobileLogoutBtn');

                // Check if user is verified, has valid token and session hasn't expired
                let isValid = false;

                if (isVerified === 'true' && userToken && expiryTime) {
                    const expiryDate = new Date(expiryTime);
                    const currentDate = new Date();

                    // Check if session is still valid (not expired)
                    if (currentDate < expiryDate) {
                        isValid = true;
                        console.log('User session is valid');
                    } else {
                        // Session expired, clear localStorage
                        console.log('User session expired, clearing data');
                        localStorage.removeItem('isVerified');
                        localStorage.removeItem('userToken');
                        localStorage.removeItem('userNumber');
                        localStorage.removeItem('expiryTime');
                        localStorage.removeItem('verificationTime');
                    }
                }

                if (isValid) {
                    if (logoutBtn) logoutBtn.style.display = 'inline-flex';
                    if (mobileLogoutBtn) mobileLogoutBtn.style.display = 'inline-flex';
                } else {
                    if (logoutBtn) logoutBtn.style.display = 'none';
                    if (mobileLogoutBtn) mobileLogoutBtn.style.display = 'none';
                }
            } catch (error) {
                console.error('Error checking verification status:', error);
            }
        }

        // Run on page load
        checkUserVerification();

        // Check expiry every minute
        setInterval(checkUserVerification, 60000);

        // Listen for storage changes (when verification status changes in other tabs)
        window.addEventListener('storage', (e) => {
            if (e.key === 'isVerified' || e.key === 'expiryTime' || e.key === 'userToken') {
                checkUserVerification();
            }
        });
    </script>

    <div class="wrap">
        <div class="container">