<?php
// Load configuration
require_once 'path_config.php';
require_once 'config.php';
require_once 'db_config.php';
require_once 'seo_config.php';

// Get service slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: ' . get_url('/'));
    exit;
}

// Fetch service from database
$service = db_get_row("SELECT * FROM services WHERE slug = ? AND is_active = 1", [$slug]);

if (!$service) {
    header('Location: ' . get_url('/'));
    exit;
}

// Set dynamic SEO for this service
$service_title = htmlspecialchars($service['title']) . ' | Middleman Corporates Services';
$service_description = !empty($service['short_description']) ? htmlspecialchars(strip_tags($service['short_description'])) : 'Professional ' . htmlspecialchars($service['title']) . ' services from Middleman Corporates.';
set_dynamic_seo($service_title, $service_description, 'corporate services, ' . strtolower($service['title']), 'Service');

// Decode JSON data
$features = !empty($service['features']) ? json_decode($service['features'], true) : [];

// Legacy config array for backward compatibility
$config = [
    'site_name' => SITE_NAME,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'phone' => SITE_PHONE,
    'address' => SITE_ADDRESS
];
?>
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
    <title><?php echo htmlspecialchars($service['title']); ?> | Middleman Corporates</title>
    <meta name="description" content="<?php echo htmlspecialchars($service['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($service['title']); ?>, corporate services, business solutions">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($service['title']); ?> | Middleman Corporates">
    <meta property="og:description" content="<?php echo htmlspecialchars($service['description']); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="logo/favicon.ico">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Typography Plugin for Rich Content -->
    <style>
        @import url('https://cdn.jsdelivr.net/npm/@tailwindcss/typography@0.5.10/src/styles.css');
    </style>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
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
        
        html { scroll-behavior: smooth; }
        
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
            .btn-primary { padding: 1rem 2rem; font-size: 1rem; }
        }
        
        .btn-primary:hover {
            background-color: #c20d16;
            box-shadow: 0 10px 25px rgba(221, 16, 27, 0.3);
            transform: translateY(-2px);
        }
        
        /* Prose Styles for Rich Content */
        .prose {
            color: var(--color-grey);
            font-family: 'Poppins', sans-serif;
        }
        
        .prose * {
            font-family: 'Poppins', sans-serif !important;
        }
        
        .prose h2 {
            color: var(--color-black);
            font-weight: 700;
            margin-top: 2em;
            margin-bottom: 1em;
            line-height: 1.3;
            font-size: 2em;
        }
        
        .prose h3 {
            color: var(--color-black);
            font-weight: 600;
            margin-top: 1.6em;
            margin-bottom: 0.6em;
            font-size: 1.5em;
        }
        
        .prose h4 {
            color: var(--color-black);
            font-weight: 600;
            margin-top: 1.5em;
            margin-bottom: 0.5em;
            font-size: 1.25em;
        }
        
        .prose p {
            margin-bottom: 1.25em;
            line-height: 1.75;
            font-size: 1em;
        }
        
        .prose ul, .prose ol {
            margin-top: 1.25em;
            margin-bottom: 1.25em;
            padding-left: 1.625em;
        }
        
        .prose li {
            margin-top: 0.5em;
            margin-bottom: 0.5em;
            line-height: 1.7;
        }
        
        .prose a {
            color: var(--color-red);
            text-decoration: underline;
            font-weight: 500;
        }
        
        .prose a:hover {
            color: #c20d16;
        }
        
        .prose strong {
            color: var(--color-black);
            font-weight: 600;
        }
        
        .prose em {
            font-style: italic;
        }
        
        .prose blockquote {
            border-left: 4px solid var(--color-red);
            padding-left: 1em;
            font-style: italic;
            margin: 1.5em 0;
            color: var(--color-grey);
        }
        
        .prose code {
            background-color: #f3f4f6;
            padding: 0.2em 0.4em;
            border-radius: 0.25em;
            font-size: 0.875em;
            color: var(--color-black);
            font-family: 'Courier New', monospace !important;
        }
        
        .prose pre {
            background-color: #1f2937;
            color: #f9fafb;
            padding: 1em;
            border-radius: 0.5em;
            overflow-x: auto;
            margin: 1.5em 0;
            font-family: 'Courier New', monospace !important;
        }
        
        .prose img {
            border-radius: 0.5em;
            margin: 2em 0;
            max-width: 100%;
            height: auto;
        }
        
        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 2em 0;
        }
        
        .prose th, .prose td {
            border: 1px solid #e5e7eb;
            padding: 0.75em;
            text-align: left;
        }
        
        .prose th {
            background-color: #f9fafb;
            font-weight: 600;
            color: var(--color-black);
        }
        
        .prose hr {
            border: none;
            border-top: 2px solid #e5e7eb;
            margin: 2em 0;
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
            <a href="<?php echo get_url('/'); ?>" class="flex items-center">
                <img src="<?php echo asset_url('logo/middleman_horizontal.svg'); ?>" alt="Middleman Corporates" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto">
            </a>
            
            <div class="hidden lg:flex space-x-6 xl:space-x-8 items-center">
                <a href="<?php echo get_url('/#home'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Home</a>
                <a href="<?php echo get_url('/#about'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">About</a>
                <a href="<?php echo get_url('/#services'); ?>" class="text-brand-red font-semibold text-sm xl:text-base">Services</a>
                <a href="<?php echo get_url('/blogs.php'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Blog</a>
                <a href="<?php echo get_url('/#brands'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Brands</a>
                <a href="<?php echo get_url('/#products'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Products</a>
                <a href="<?php echo get_url('/#contact'); ?>" class="bg-brand-red text-white px-4 xl:px-6 py-2 rounded-lg font-semibold hover:bg-opacity-90 transition-all text-sm xl:text-base">Contact Us</a>
            </div>
            
            <a href="<?php echo get_url('/'); ?>" class="lg:hidden text-brand-black hover:text-brand-red">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
        </div>
    </div>
</nav>

<!-- Service Hero Section -->
<section class="pt-32 pb-16 sm:pt-40 sm:pb-24 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <!-- Icon -->
            <?php if (!empty($service['icon_svg'])): ?>
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-brand-red bg-opacity-10 rounded-full mb-6">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <?php echo $service['icon_svg']; ?>
                </svg>
            </div>
            <?php endif; ?>
            
            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-brand-black mb-6">
                <?php echo htmlspecialchars($service['title']); ?>
            </h1>
            
            <!-- Description -->
            <p class="text-base sm:text-lg md:text-xl text-brand-grey mb-8 max-w-3xl mx-auto">
                <?php echo htmlspecialchars($service['description']); ?>
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo get_url('/#contact'); ?>" class="btn-primary text-center">Get Started</a>
                <a href="<?php echo get_url('/#services'); ?>" class="bg-transparent border-2 border-brand-black text-brand-black px-6 py-3 rounded-lg font-semibold hover:bg-brand-black hover:text-white transition-all text-center">View All Services</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<?php if (!empty($features)): ?>
<section class="py-16 sm:py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-brand-black mb-4">
                    What We Offer
                </h2>
                <p class="text-base sm:text-lg text-brand-grey max-w-2xl mx-auto">
                    Comprehensive solutions tailored to meet your business needs
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <?php foreach ($features as $index => $feature): ?>
                <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-brand-red bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-red" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-base sm:text-lg font-medium text-brand-black">
                                <?php echo htmlspecialchars($feature); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Service Content Section -->
<?php if (!empty($service['content'])): ?>
<section class="py-16 sm:py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 md:p-12" data-aos="fade-up">
                <div class="prose prose-lg max-w-none prose-headings:text-brand-black prose-h2:text-3xl prose-h3:text-2xl prose-h4:text-xl prose-p:text-brand-grey prose-a:text-brand-red prose-strong:text-brand-black prose-ul:text-brand-grey prose-ol:text-brand-grey">
                    <?php echo $service['content']; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-16 sm:py-20 bg-brand-red">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Get Started?
            </h2>
            <p class="text-lg sm:text-xl text-white opacity-90 mb-8 max-w-2xl mx-auto">
                Contact us today to learn more about our <?php echo htmlspecialchars($service['title']); ?> and how we can help your business succeed.
            </p>
            <a href="<?php echo get_url('/#contact'); ?>" class="inline-block bg-white text-brand-red px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all transform hover:scale-105">
                Contact Us Now
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
</script>

</body>
</html>
