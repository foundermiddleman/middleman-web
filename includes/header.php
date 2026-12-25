<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PG8LK42W"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'GTM-PG8LK42W');
    </script>
    <!-- End Google Tag Manager -->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?php echo $page_seo['title']; ?></title>
    <meta name="description" content="<?php echo $page_seo['description']; ?>">
    <meta name="keywords" content="<?php echo $page_seo['keywords']; ?>">
    <meta name="author" content="Middleman Corporates">
    <link rel="canonical" href="<?php echo $current_url; ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $current_url; ?>">
    <meta property="og:title" content="<?php echo $page_seo['title']; ?>">
    <meta property="og:description" content="<?php echo $page_seo['description']; ?>">
    <meta property="og:image" content="<?php echo FULL_URL; ?>/logo/middleman_horizontal.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $current_url; ?>">
    <meta property="twitter:title" content="<?php echo $page_seo['title']; ?>">
    <meta property="twitter:description" content="<?php echo $page_seo['description']; ?>">
    <meta property="twitter:image" content="<?php echo FULL_URL; ?>/logo/middleman_horizontal.png">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    <?php echo json_encode($schemas['organization'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
    </script>
    <script type="application/ld+json">
    <?php echo json_encode($schemas['page'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
    </script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="logo/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="logo/favicon_16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="logo/favicon_32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="logo/app_icon_180.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style id="main-styles-v2">
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        
        :root {
            --color-black: #0A0B0B;
            --color-red: #DD101B;
            --color-grey: #6E6E6E;
            --color-white: #FFFFFF;
        }
        
        .text-brand-black { color: var(--color-black); }
        .text-brand-red { color: var(--color-red); }
        .text-brand-grey { color: var(--color-grey); }
        .bg-brand-black { background-color: var(--color-black); }
        .bg-brand-red { background-color: var(--color-red); }
        .bg-brand-grey { background-color: var(--color-grey); }
        .border-brand-red { border-color: var(--color-red); }
        
        .btn-primary {
            background-color: var(--color-red);
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9375rem;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
        }
        
        @media (min-width: 640px) {
            .btn-primary {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
        }
        
        .btn-primary:hover {
            background-color: #c20d16;
            box-shadow: 0 10px 25px rgba(221, 16, 27, 0.3);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: transparent;
            border: 2px solid var(--color-black);
            color: var(--color-black);
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9375rem;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
        }
        
        @media (min-width: 640px) {
            .btn-secondary {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
        }
        
        .btn-secondary:hover {
            background-color: var(--color-black);
            color: white;
            transform: translateY(-2px);
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--color-black);
            line-height: 1.25;
            text-align: center;
            position: relative;
            padding-bottom: 16px;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
            max-width: 100%;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        @media (min-width: 640px) {
            .section-title {
                font-size: 1.875rem;
                padding-bottom: 20px;
                margin-bottom: 24px;
                padding-left: 0;
                padding-right: 0;
            }
        }
        
        @media (min-width: 768px) {
            .section-title {
                font-size: 2.25rem;
            }
        }
        
        @media (min-width: 1024px) {
            .section-title {
                font-size: 3rem;
            }
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--color-red);
            border-radius: 2px;
        }
        
        .section-subtitle {
            font-size: 0.875rem;
            color: var(--color-grey);
            margin-bottom: 2rem;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.625;
            font-weight: 400;
            text-align: center;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        @media (min-width: 640px) {
            .section-subtitle {
                font-size: 1rem;
                margin-bottom: 3rem;
                padding-left: 0;
                padding-right: 0;
            }
        }
        
        @media (min-width: 768px) {
            .section-subtitle {
                font-size: 1.125rem;
            }
        }
        
        @media (min-width: 1024px) {
            .section-subtitle {
                font-size: 1.25rem;
            }
        }
        
        .section-header {
            margin-bottom: 4rem;
            text-align: center;
        }
        
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Navbar scroll effect */
        .navbar-scrolled {
            @apply bg-white shadow-lg;
        }
        
        /* Card hover effect */
        .card-hover {
            @apply transition-all duration-300 hover:shadow-xl hover:-translate-y-2;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-black': '#0A0B0B',
                        'brand-red': '#DD101B',
                        'brand-grey': '#6E6E6E',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-brand-black">

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PG8LK42W"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- Navigation -->
<nav id="navbar" class="fixed w-full top-0 z-50 transition-all duration-300 bg-white shadow-md">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="<?php echo get_url('index.php'); ?>" class="flex items-center z-40">
                <img src="<?php echo asset_url('logo/middleman_horizontal.svg'); ?>" alt="Middleman Corporates" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto transition-all duration-300">
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex space-x-6 xl:space-x-8 items-center">
                <a href="<?php echo get_url('index.php'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Home</a>
                <a href="<?php echo get_url('/about'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">About</a>
                <a href="<?php echo get_url('/services-page'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Services</a>
                <a href="<?php echo get_url('/brands'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Brands</a>
                <a href="<?php echo get_url('/products'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Products</a>
                <a href="<?php echo get_url('/blogs'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Blog</a>
                <a href="<?php echo get_url('/contact'); ?>" class="bg-brand-red text-white px-4 xl:px-6 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-all text-sm xl:text-base">Contact Us</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden text-brand-black focus:outline-none z-50 relative w-10 h-10 flex items-center justify-center">
                <div class="hamburger-icon">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </div>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 opacity-0 invisible transition-all duration-300 lg:hidden z-40"></div>
    
    <!-- Mobile Menu Full Screen -->
    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-full bg-brand-black transform translate-x-full transition-transform duration-500 ease-in-out lg:hidden z-40 overflow-y-auto">
        <div class="flex flex-col h-full">
            <!-- Menu Header with Logo -->
            <div class="px-6 py-8 border-b border-gray-700">
                <img src="logo/middleman_horizontal.svg" alt="Middleman Corporates" class="h-10 w-auto filter brightness-0 invert">
            </div>
            
            <!-- Menu Items -->
            <div class="flex-1 flex flex-col justify-center px-6 py-8 space-y-2">
                <a href="<?php echo get_url('index.php'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Home</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/about'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>About</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/services-page'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Services</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/brands'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Brands</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/products'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Products</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/blogs'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Blog</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/contact'); ?>" class="mobile-menu-item text-white hover:text-brand-red transition-all duration-300 font-semibold text-2xl py-4 border-b border-gray-700 flex items-center justify-between group">
                    <span>Contact</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            
            <!-- Menu Footer -->
            <div class="px-6 py-8 border-t border-gray-700">
                <a href="<?php echo get_url('/contact'); ?>" class="block w-full bg-brand-red text-white text-center px-6 py-4 rounded-lg font-bold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105">
                    Get a Quote
                </a>
                <div class="mt-6 text-center text-gray-400 text-sm">
                    <p>© <?php echo date('Y'); ?> Middleman Corporates</p>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Hamburger Icon Animation */
    .hamburger-icon {
        width: 24px;
        height: 18px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .hamburger-line {
        width: 100%;
        height: 2px;
        background-color: var(--color-black);
        border-radius: 2px;
        transition: all 0.3s ease;
        transform-origin: center;
    }
    
    /* Hamburger to X animation */
    #mobile-menu-btn.active .hamburger-line:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
        background-color: white;
    }
    
    #mobile-menu-btn.active .hamburger-line:nth-child(2) {
        opacity: 0;
        transform: translateX(-10px);
    }
    
    #mobile-menu-btn.active .hamburger-line:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
        background-color: white;
    }
    
    /* Mobile menu items animation */
    .mobile-menu-item {
        opacity: 0;
        transform: translateX(50px);
        transition: all 0.5s ease;
    }
    
    #mobile-menu.active .mobile-menu-item {
        opacity: 1;
        transform: translateX(0);
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(1) {
        transition-delay: 0.1s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(2) {
        transition-delay: 0.15s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(3) {
        transition-delay: 0.2s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(4) {
        transition-delay: 0.25s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(5) {
        transition-delay: 0.3s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(6) {
        transition-delay: 0.35s;
    }
    
    #mobile-menu.active .mobile-menu-item:nth-child(7) {
        transition-delay: 0.4s;
    }
    
    /* Prevent body scroll when menu is open */
    body.menu-open {
        overflow: hidden;
    }
</style>

<script>
    // Mobile menu functionality
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const body = document.body;
    
    function toggleMobileMenu() {
        mobileMenuBtn.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        body.classList.toggle('menu-open');
        
        if (mobileMenu.classList.contains('active')) {
            mobileMenu.style.transform = 'translateX(0)';
            mobileMenuOverlay.classList.remove('invisible', 'opacity-0');
            mobileMenuOverlay.classList.add('opacity-100');
        } else {
            mobileMenu.style.transform = 'translateX(100%)';
            mobileMenuOverlay.classList.add('invisible', 'opacity-0');
            mobileMenuOverlay.classList.remove('opacity-100');
        }
    }
    
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    mobileMenuOverlay.addEventListener('click', toggleMobileMenu);
    
    // Close menu when clicking on a menu item
    const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');
    mobileMenuItems.forEach(item => {
        item.addEventListener('click', () => {
            setTimeout(toggleMobileMenu, 200);
        });
    });
    
    // Prevent menu from staying open on resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024 && mobileMenu.classList.contains('active')) {
            toggleMobileMenu();
        }
    });
</script>
