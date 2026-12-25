<?php
// Load configuration
require_once 'path_config.php';
require_once 'config.php';
require_once 'db_config.php';
require_once 'seo_config.php';

// Get blog slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: ' . get_url('/blogs.php'));
    exit;
}

// Fetch blog post
$blog = db_get_row("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1", [$slug]);

if (!$blog) {
    header('Location: ' . get_url('/blogs.php'));
    exit;
}

// Set dynamic SEO for this blog post
$blog_title = htmlspecialchars($blog['title']) . ' | Middleman Corporates Blog';
$blog_description = !empty($blog['excerpt']) ? htmlspecialchars(strip_tags($blog['excerpt'])) : htmlspecialchars(strip_tags(substr($blog['content'], 0, 160))) . '...';
$blog_keywords = !empty($blog['tags']) ? htmlspecialchars($blog['tags']) . ', corporate blog, business insights' : 'corporate blog, business insights';
set_dynamic_seo($blog_title, $blog_description, $blog_keywords, 'BlogPosting');

// Increment view count
db_query("UPDATE blog_posts SET views = views + 1 WHERE id = ?", [$blog['id']]);

// Get related posts (same category, exclude current)
$related = [];
if (!empty($blog['category'])) {
    $related = db_get_all("SELECT * FROM blog_posts WHERE category = ? AND id != ? AND is_published = 1 ORDER BY published_at DESC LIMIT 3", [$blog['category'], $blog['id']]);
}

// Legacy config array
$config = [
    'site_name' => SITE_NAME,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'phone' => SITE_PHONE,
    'address' => SITE_ADDRESS
];

// Parse tags
$tags = !empty($blog['tags']) ? explode(',', $blog['tags']) : [];

// Generate schemas after setting dynamic SEO
$current_url = FULL_URL . $_SERVER['REQUEST_URI'];
$schemas = generate_schema($page_seo['schema_type'], $current_url);
?>
<?php include 'includes/header.php'; ?>      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'GTM-PG8LK42W');
    </script>
    <!-- End Google Tag Manager -->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?php echo htmlspecialchars($blog['title']); ?> | Middleman Corporates Blog</title>
    <meta name="description" content="<?php echo htmlspecialchars($blog['meta_description'] ?: $blog['excerpt'] ?: strip_tags(substr($blog['content'], 0, 160))); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($blog['tags']); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($blog['author']); ?>">
    
    <!-- Open Graph -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?php echo htmlspecialchars($blog['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($blog['excerpt'] ?: strip_tags(substr($blog['content'], 0, 200))); ?>">
    <?php if (!empty($blog['featured_image'])): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($blog['featured_image']); ?>">
    <?php endif; ?>
    <meta property="article:published_time" content="<?php echo date('c', strtotime($blog['published_at'] ?? $blog['created_at'])); ?>">
    <meta property="article:author" content="<?php echo htmlspecialchars($blog['author']); ?>">
    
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
        }
        
        .text-brand-black { color: var(--color-black); }
        .text-brand-red { color: var(--color-red); }
        .text-brand-grey { color: var(--color-grey); }
        .bg-brand-black { background-color: var(--color-black); }
        .bg-brand-red { background-color: var(--color-red); }
        
        html { scroll-behavior: smooth; }
        
        /* Blog Content Styling */
        .blog-content {
            font-family: 'Poppins', sans-serif;
            color: var(--color-grey);
            line-height: 1.8;
        }
        
        .blog-content * {
            font-family: 'Poppins', sans-serif !important;
        }
        
        .blog-content h2 {
            color: var(--color-black);
            font-weight: 700;
            font-size: 2em;
            margin-top: 2em;
            margin-bottom: 0.75em;
            line-height: 1.3;
        }
        
        .blog-content h3 {
            color: var(--color-black);
            font-weight: 600;
            font-size: 1.5em;
            margin-top: 1.5em;
            margin-bottom: 0.5em;
        }
        
        .blog-content h4 {
            color: var(--color-black);
            font-weight: 600;
            font-size: 1.25em;
            margin-top: 1.25em;
            margin-bottom: 0.5em;
        }
        
        .blog-content p {
            margin-bottom: 1.5em;
            font-size: 1.0625rem;
        }
        
        .blog-content strong {
            color: var(--color-black);
            font-weight: 600;
        }
        
        .blog-content a {
            color: var(--color-red);
            text-decoration: underline;
            font-weight: 500;
        }
        
        .blog-content a:hover {
            color: #c20d16;
        }
        
        .blog-content ul, .blog-content ol {
            margin: 1.5em 0;
            padding-left: 2em;
        }
        
        .blog-content li {
            margin: 0.75em 0;
        }
        
        .blog-content blockquote {
            border-left: 4px solid var(--color-red);
            padding-left: 1.5em;
            margin: 2em 0;
            font-style: italic;
            color: var(--color-grey);
        }
        
        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 2em 0;
        }
        
        .blog-content code {
            background-color: #f3f4f6;
            padding: 0.2em 0.4em;
            border-radius: 0.25em;
            font-size: 0.875em;
            font-family: 'Courier New', monospace !important;
        }
        
        .blog-content pre {
            background-color: #1f2937;
            color: #f9fafb;
            padding: 1.5em;
            border-radius: 0.5em;
            overflow-x: auto;
            margin: 2em 0;
            font-family: 'Courier New', monospace !important;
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
            <a href="/middleman/" class="flex items-center">
                <img src="logo/middleman_horizontal.svg" alt="Middleman Corporates" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto">
            </a>
            
            <div class="flex items-center gap-4">
                <a href="/middleman/blogs.php" class="text-brand-black hover:text-brand-red transition-colors font-medium text-sm">
                    ← Back to Blog
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Blog Header -->
<article class="pt-32 pb-16 sm:pt-40">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <div class="mb-6" data-aos="fade-up">
                <nav class="flex text-sm">
                    <a href="/middleman/" class="text-brand-grey hover:text-brand-red">Home</a>
                    <span class="mx-2 text-brand-grey">/</span>
                    <a href="/middleman/blogs.php" class="text-brand-grey hover:text-brand-red">Blog</a>
                    <span class="mx-2 text-brand-grey">/</span>
                    <span class="text-brand-black"><?php echo htmlspecialchars($blog['title']); ?></span>
                </nav>
            </div>
            
            <!-- Category & Date -->
            <div class="flex flex-wrap items-center gap-3 mb-6" data-aos="fade-up" data-aos-delay="100">
                <?php if (!empty($blog['category'])): ?>
                <span class="text-sm font-semibold text-brand-red bg-red-50 px-4 py-2 rounded-full">
                    <?php echo htmlspecialchars($blog['category']); ?>
                </span>
                <?php endif; ?>
                <span class="text-sm text-brand-grey">
                    <?php echo date('F j, Y', strtotime($blog['published_at'] ?? $blog['created_at'])); ?>
                </span>
                <span class="text-sm text-brand-grey flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <?php echo number_format($blog['views']); ?> views
                </span>
                <span class="text-sm text-brand-grey">
                    By <?php echo htmlspecialchars($blog['author']); ?>
                </span>
            </div>
            
            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-brand-black mb-6" data-aos="fade-up" data-aos-delay="200">
                <?php echo htmlspecialchars($blog['title']); ?>
            </h1>
            
            <!-- Excerpt -->
            <?php if (!empty($blog['excerpt'])): ?>
            <p class="text-lg sm:text-xl text-brand-grey mb-8" data-aos="fade-up" data-aos-delay="300">
                <?php echo htmlspecialchars($blog['excerpt']); ?>
            </p>
            <?php endif; ?>
            
            <!-- Featured Image -->
            <?php if (!empty($blog['featured_image'])): ?>
            <div class="mb-12 rounded-2xl overflow-hidden shadow-xl" data-aos="fade-up" data-aos-delay="400">
                <img src="<?php echo htmlspecialchars($blog['featured_image']); ?>" 
                     alt="<?php echo htmlspecialchars($blog['title']); ?>"
                     class="w-full h-auto">
            </div>
            <?php endif; ?>
        </div>
    </div>
</article>

<!-- Blog Content -->
<section class="pb-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 md:p-12 blog-content" data-aos="fade-up">
                <?php echo $blog['content']; ?>
            </div>
            
            <!-- Tags -->
            <?php if (!empty($tags)): ?>
            <div class="mt-8 flex flex-wrap gap-2" data-aos="fade-up">
                <span class="text-sm font-medium text-brand-grey">Tags:</span>
                <?php foreach ($tags as $tag): ?>
                <span class="text-sm text-brand-black bg-gray-100 px-3 py-1 rounded-full">
                    <?php echo htmlspecialchars(trim($tag)); ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Related Posts -->
<?php if (!empty($related)): ?>
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-brand-black mb-8" data-aos="fade-up">Related Posts</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($related as $index => $post): ?>
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <?php if (!empty($post['featured_image'])): ?>
                    <div class="h-40 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($post['title']); ?>"
                             class="w-full h-full object-cover">
                    </div>
                    <?php endif; ?>
                    
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-brand-black mb-2 line-clamp-2">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h3>
                        <p class="text-sm text-brand-grey mb-4 line-clamp-2">
                            <?php echo htmlspecialchars($post['excerpt'] ?: strip_tags(substr($post['content'], 0, 100))); ?>
                        </p>
                        <a href="/middleman/blog.php?slug=<?php echo urlencode($post['slug']); ?>" 
                           class="inline-flex items-center text-brand-red font-semibold hover:text-opacity-80 text-sm">
                            Read More
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-16 bg-brand-red">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">
                Need Corporate Supply Solutions?
            </h2>
            <p class="text-lg text-white opacity-90 mb-8">
                Contact us today to learn how we can help your business succeed.
            </p>
            <a href="/middleman/#contact" class="inline-block bg-white text-brand-red px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all transform hover:scale-105">
                Get In Touch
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
