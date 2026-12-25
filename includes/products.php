<?php
// Fetch active products from database
require_once __DIR__ . '/../db_config.php';
$products = db_get_all("SELECT * FROM products WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
?>

<!-- Products Section -->
<section id="products" class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Product Catalogue</h2>
            <p class="section-subtitle">
                Browse our extensive range of corporate supplies across multiple categories.
            </p>
        </div>
        
        <!-- Product Categories -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if (!empty($products)):
                foreach ($products as $index => $product):
                    $delay = ($index % 3) * 100;
                    $items = json_decode($product['items'], true) ?? [];
            ?>
            <div class='bg-white p-8 rounded-2xl shadow-lg card-hover' data-aos='fade-up' data-aos-delay='<?php echo $delay; ?>'>
                <div class='w-16 h-16 bg-brand-red bg-opacity-10 rounded-xl flex items-center justify-center mb-6'>
                    <svg class='w-8 h-8 text-brand-red' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                        <?php if (!empty($product['icon_svg'])): ?>
                            <?php echo $product['icon_svg']; ?>
                        <?php else: ?>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        <?php endif; ?>
                    </svg>
                </div>
                <h3 class='text-2xl font-bold text-brand-black mb-4'><?php echo htmlspecialchars($product['title']); ?></h3>
                <p class='text-brand-grey mb-6'><?php echo htmlspecialchars($product['description']); ?></p>
                
                <?php if (!empty($items)): ?>
                <ul class='space-y-2 mb-6'>
                    <?php foreach ($items as $item): ?>
                    <li class='flex items-center text-brand-grey'>
                        <span class='text-brand-red mr-2'>•</span> <?php echo htmlspecialchars($item); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                
                <a href='<?php echo get_url('/contact'); ?>' class='text-brand-red font-semibold hover:text-brand-black transition-colors inline-flex items-center'>
                    Request Catalogue
                    <svg class='w-4 h-4 ml-2' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5l7 7-7 7'></path>
                    </svg>
                </a>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-span-full text-center py-12">
                <p class="text-brand-grey text-lg">No products available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Download Catalogue CTA -->
        <div class="mt-16 text-center bg-brand-black rounded-2xl p-12" data-aos="zoom-in">
            <h3 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Want to See Our Complete Product Range?
            </h3>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Download our comprehensive product catalogue or get in touch with our team for personalized recommendations.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo get_url('/products'); ?>" class="inline-flex items-center bg-brand-red text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 hover:bg-opacity-90 hover:shadow-lg hover:scale-105">
                    View All Products
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
                <a href="<?php echo get_url('/contact'); ?>" class="bg-white text-brand-black px-8 py-4 rounded-lg font-semibold transition-all duration-300 hover:bg-gray-100">
                    Get Custom Quote
                </a>
            </div>
        </div>
    </div>
</section>
