<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title>Middleman Corporates | Premium Corporate Supplies & Brand Solutions</title>
    <meta name="description" content="<?php echo $config['site_description']; ?>">
    <meta name="keywords" content="corporate supplies, business supplies, corporate gifting, branded products, wholesale corporate supplies">
    <meta name="author" content="Middleman Corporates">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>">
    <meta property="og:title" content="Middleman Corporates | Premium Corporate Supplies">
    <meta property="og:description" content="<?php echo $config['site_description']; ?>">
    <meta property="og:image" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/middleman'; ?>/logo/middleman_horizontal.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>">
    <meta property="twitter:title" content="Middleman Corporates | Premium Corporate Supplies">
    <meta property="twitter:description" content="<?php echo $config['site_description']; ?>">
    <meta property="twitter:image" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/middleman'; ?>/logo/middleman_horizontal.png">
    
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
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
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
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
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
            padding-bottom: 20px;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }
        
        @media (min-width: 640px) {
            .section-title {
                font-size: 1.875rem;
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
            margin-bottom: 3rem;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.625;
            font-weight: 400;
            text-align: center;
        }
        
        @media (min-width: 640px) {
            .section-subtitle {
                font-size: 1rem;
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

<!-- Navigation -->
<nav id="navbar" class="fixed w-full top-0 z-50 transition-all duration-300 bg-white shadow-md">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="#home" class="flex items-center">
                <img src="logo/middleman_horizontal.svg" alt="Middleman Corporates" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto transition-all duration-300">
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex space-x-6 xl:space-x-8 items-center">
                <a href="#home" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Home</a>
                <a href="#about" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">About</a>
                <a href="#services" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Services</a>
                <a href="#brands" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Brands</a>
                <a href="#products" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Products</a>
                <a href="#contact" class="bg-brand-red text-white px-4 xl:px-6 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-all text-sm xl:text-base">Contact Us</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden text-brand-black focus:outline-none">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden mt-4 pb-4 space-y-2">
            <a href="#home" class="block py-2 text-brand-black hover:text-brand-red transition-colors font-medium">Home</a>
            <a href="#about" class="block py-2 text-brand-black hover:text-brand-red transition-colors font-medium">About</a>
            <a href="#services" class="block py-2 text-brand-black hover:text-brand-red transition-colors font-medium">Services</a>
            <a href="#brands" class="block py-2 text-brand-black hover:text-brand-red transition-colors font-medium">Brands</a>
            <a href="#products" class="block py-2 text-brand-black hover:text-brand-red transition-colors font-medium">Products</a>
            <a href="#contact" class="block py-2 text-brand-red hover:text-brand-black transition-colors font-semibold">Contact Us</a>
        </div>
    </div>
</nav>
