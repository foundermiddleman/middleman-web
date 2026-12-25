<?php
// Fetch latest published blogs
require_once __DIR__ . '/../db_config.php';
$latest_blogs = db_get_all("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC, created_at DESC LIMIT 3");
?>

<!-- Blog Section -->
<section id="blog" class="py-16 sm:py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Latest from Our Blog</h2>
            <p class="section-subtitle">
                Stay updated with the latest insights, tips, and news from our corporate supply experts.
            </p>
        </div>
        
        <?php if (!empty($latest_blogs)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-12">
            <?php foreach ($latest_blogs as $index => $post): ?>
            <a href="<?php echo get_url('/blog?slug=' . urlencode($post['slug'])); ?>" class="block group">
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2 h-full" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <!-- Featured Image -->
                    <div class="relative h-48 overflow-hidden">
                        <?php if (!empty($post['featured_image'])): ?>
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($post['title']); ?>"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-brand-red to-red-700 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Category Badge -->
                        <?php if (!empty($post['category'])): ?>
                        <div class="absolute top-4 left-4">
                            <span class="text-xs font-bold text-white bg-brand-red px-3 py-1.5 rounded-full shadow-lg">
                                <?php echo htmlspecialchars($post['category']); ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Date & Views -->
                        <div class="flex items-center gap-4 mb-3 text-xs text-brand-grey">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <?php echo date('M j, Y', strtotime($post['published_at'] ?? $post['created_at'])); ?>
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <?php echo number_format($post['views']); ?>
                            </span>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-brand-black mb-3 line-clamp-2 group-hover:text-brand-red transition-colors">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h3>
                        
                        <!-- Excerpt -->
                        <p class="text-sm text-brand-grey mb-4 line-clamp-3">
                            <?php echo htmlspecialchars($post['excerpt'] ?: strip_tags(substr($post['content'], 0, 120)) . '...'); ?>
                        </p>
                        
                        <!-- Read More -->
                        <span class="inline-flex items-center text-brand-red font-semibold group-hover:text-opacity-80 transition-colors text-sm">
                            Read Full Article
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </span>
                    </div>
                </article>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- View All Button -->
        <div class="text-center" data-aos="fade-up">
            <a href="<?php echo get_url('/blogs'); ?>" class="inline-flex items-center btn-primary">
                View All Blog Posts
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
        <?php else: ?>
        <div class="text-center py-12" data-aos="fade-up">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <p class="text-brand-grey text-lg">No blog posts available yet. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>
