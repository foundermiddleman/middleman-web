<?php
// Load configuration
require_once 'path_config.php';
require_once 'config.php';
require_once 'db_config.php';
require_once 'seo_config.php';

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = ['is_published = 1'];
$params = [];

if (!empty($category)) {
    $where_conditions[] = 'category = ?';
    $params[] = $category;
}

if (!empty($search)) {
    $where_conditions[] = '(title LIKE ? OR excerpt LIKE ? OR content LIKE ?)';
    $search_param = '%' . $search . '%';
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
}

$where_clause = implode(' AND ', $where_conditions);

// Fetch published blogs
$blogs = db_get_all("SELECT * FROM blog_posts WHERE $where_clause ORDER BY published_at DESC, created_at DESC", $params);

// Get categories
$categories = db_get_all("SELECT DISTINCT category FROM blog_posts WHERE is_published = 1 AND category IS NOT NULL AND category != '' ORDER BY category");

// Legacy config array
$config = [
    'site_name' => SITE_NAME,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'phone' => SITE_PHONE,
    'address' => SITE_ADDRESS
];
?>
<?php include 'includes/header.php'; ?>      gtag('js', new Date());
      gtag('config', 'GTM-PG8LK42W');
    </script>
    <!-- End Google Tag Manager -->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title>Blog | Middleman Corporates</title>
    <meta name="description" content="Read the latest insights, tips, and news about corporate supplies and business solutions from Middleman Corporates.">
    <meta name="keywords" content="corporate blog, business insights, industry news, corporate supplies">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Blog | Middleman Corporates">
    <meta property="og:description" content="Read the latest insights, tips, and news about corporate supplies and business solutions.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="logo/favicon.ico">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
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
        
        html { scroll-behavior: smooth; }
        
        .btn-primary {
            background-color: var(--color-red);
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-primary:hover {
            background-color: #c20d16;
            transform: translateY(-2px);
        }
        
        .blog-card {
            transition: all 0.3s ease;
        }
        
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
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
                <a href="<?php echo get_url('/#services'); ?>" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm xl:text-base">Services</a>
                <a href="<?php echo get_url('/blogs.php'); ?>" class="text-brand-red font-semibold text-sm xl:text-base">Blog</a>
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

<!-- Hero Section -->
<section class="pt-32 pb-16 sm:pt-40 sm:pb-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-brand-black mb-6">
                Our Blog
            </h1>
            <p class="text-lg sm:text-xl text-brand-grey mb-8 max-w-2xl mx-auto">
                Insights, tips, and news about corporate supplies, business solutions, and industry trends.
            </p>
            
            <!-- Search Bar -->
            <form method="GET" class="max-w-2xl mx-auto">
                <div class="flex gap-2">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search blog posts..." 
                           class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none">
                    <button type="submit" class="btn-primary">Search</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3 justify-center">
            <a href="blogs.php" class="<?php echo empty($category) ? 'bg-brand-red text-white' : 'bg-gray-100 text-brand-black hover:bg-gray-200'; ?> px-4 py-2 rounded-full text-sm font-medium transition-colors">
                All Posts
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="?category=<?php echo urlencode($cat['category']); ?>" 
               class="<?php echo $category === $cat['category'] ? 'bg-brand-red text-white' : 'bg-gray-100 text-brand-black hover:bg-gray-200'; ?> px-4 py-2 rounded-full text-sm font-medium transition-colors">
                <?php echo htmlspecialchars($cat['category']); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="py-16 sm:py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($blogs)): ?>
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No blog posts found</h3>
            <p class="text-brand-grey">Try adjusting your search or filters</p>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($blogs as $index => $post): ?>
            <a href="<?php echo get_url('/blog.php?slug=' . urlencode($post['slug'])); ?>" class="block group">
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden blog-card h-full" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <!-- Featured Image -->
                    <?php if (!empty($post['featured_image'])): ?>
                    <div class="h-48 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($post['title']); ?>"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <?php else: ?>
                    <div class="h-48 bg-gradient-to-br from-brand-red to-red-700 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Meta -->
                        <div class="flex items-center gap-3 mb-3">
                            <?php if (!empty($post['category'])): ?>
                            <span class="text-xs font-semibold text-brand-red bg-red-50 px-3 py-1 rounded-full">
                                <?php echo htmlspecialchars($post['category']); ?>
                            </span>
                            <?php endif; ?>
                            <span class="text-xs text-brand-grey">
                                <?php echo date('M j, Y', strtotime($post['published_at'] ?? $post['created_at'])); ?>
                            </span>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-brand-black mb-3 line-clamp-2 group-hover:text-brand-red transition-colors">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h3>
                        
                        <!-- Excerpt -->
                        <p class="text-brand-grey text-sm mb-4 line-clamp-3">
                            <?php echo htmlspecialchars($post['excerpt'] ?: strip_tags(substr($post['content'], 0, 150)) . '...'); ?>
                        </p>
                        
                        <!-- Footer -->
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center text-brand-red font-semibold group-hover:text-opacity-80 transition-colors text-sm">
                                Read More
                                <svg class="w-4 h-4 ml-1 transform transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </span>
                            <span class="text-xs text-brand-grey flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <?php echo number_format($post['views']); ?>
                            </span>
                        </div>
                    </div>
                </article>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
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
