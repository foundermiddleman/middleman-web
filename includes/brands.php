<?php
// Fetch active brands from database
require_once __DIR__ . '/../db_config.php';
$brands = db_get_all("SELECT * FROM brands WHERE is_active = 1 ORDER BY display_order ASC, name ASC");

// Get unique categories
$categories = [];
foreach ($brands as $brand) {
    if (!empty($brand['category']) && !in_array($brand['category'], $categories)) {
        $categories[] = $brand['category'];
    }
}
?>

<!-- Brands Section -->
<section id="brands" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Trusted Brand Partners</h2>
            <p class="section-subtitle">
                We collaborate with leading brands to bring you the best corporate supplies in the market.
            </p>
        </div>
        
        <?php if (!empty($categories)): ?>
        <!-- Brand Categories -->
        <div class="mb-12" data-aos="fade-up">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="brand-filter-btn active px-6 py-3 rounded-lg font-semibold transition-all" data-category="all">
                    All Brands
                </button>
                <?php foreach ($categories as $cat): ?>
                <button class="brand-filter-btn px-6 py-3 rounded-lg font-semibold transition-all" data-category="<?php echo htmlspecialchars($cat); ?>">
                    <?php echo ucfirst(htmlspecialchars($cat)); ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Brand Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8" id="brands-grid">
            <?php 
            if (!empty($brands)):
                foreach ($brands as $index => $brand):
                    $delay = ($index % 5) * 100;
                    $category = htmlspecialchars($brand['category'] ?? 'other');
            ?>
            <div class='brand-card bg-gray-50 p-8 rounded-xl card-hover flex items-center justify-center' 
                 data-category='<?php echo $category; ?>' 
                 data-aos='fade-up' 
                 data-aos-delay='<?php echo $delay; ?>'>
                <div class='text-center'>
                    <?php if (!empty($brand['logo_url'])): ?>
                        <div class='w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md p-4'>
                            <img src='<?php echo htmlspecialchars($brand['logo_url']); ?>' 
                                 alt='<?php echo htmlspecialchars($brand['name']); ?>' 
                                 class='max-w-full max-h-full object-contain'
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'text-2xl font-bold text-brand-black\'><?php echo htmlspecialchars(substr($brand['name'], 0, 1)); ?></span>';">
                        </div>
                    <?php else: ?>
                        <div class='w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md'>
                            <span class='text-2xl font-bold text-brand-black'><?php echo htmlspecialchars(substr($brand['name'], 0, 1)); ?></span>
                        </div>
                    <?php endif; ?>
                    <h4 class='text-lg font-semibold text-brand-black'><?php echo htmlspecialchars($brand['name']); ?></h4>
                    <?php if (!empty($brand['description'])): ?>
                    <p class='text-xs text-brand-grey mt-2'><?php echo htmlspecialchars(substr($brand['description'], 0, 50)) . (strlen($brand['description']) > 50 ? '...' : ''); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-span-full text-center py-12">
                <p class="text-brand-grey text-lg">No brands available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- CTA -->
        <div class="text-center mt-16" data-aos="fade-up">
            <p class="text-xl text-brand-grey mb-6">
                Want to see our complete brand catalogue?
            </p>
            <a href="<?php echo get_url('/brands'); ?>" class="inline-flex items-center bg-brand-red text-white px-8 py-3 rounded-lg font-semibold hover:bg-opacity-90 transition-all transform hover:scale-105">
                View All Brands
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
    .brand-filter-btn {
        background-color: #f9fafb;
        color: var(--color-grey);
    }
    
    .brand-filter-btn:hover {
        background-color: var(--color-black);
        color: white;
    }
    
    .brand-filter-btn.active {
        background-color: var(--color-red);
        color: white;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.brand-filter-btn');
    const brandCards = document.querySelectorAll('.brand-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.getAttribute('data-category');
            
            brandCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
