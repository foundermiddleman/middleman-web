<?php
// Fetch active services from database
require_once __DIR__ . '/../db_config.php';
$services = db_get_all("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
?>

<!-- Services Section -->
<section id="services" class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">
                Comprehensive corporate supply solutions tailored to your business needs.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if (!empty($services)):
                foreach ($services as $index => $service):
                    $delay = ($index % 3) * 100 + 100;
                    $features = json_decode($service['features'], true) ?? [];
            ?>
            <div class="bg-white p-8 rounded-2xl shadow-lg card-hover" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                <div class="w-20 h-20 bg-brand-red rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <?php if (!empty($service['icon_svg'])): ?>
                            <?php echo $service['icon_svg']; ?>
                        <?php else: ?>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        <?php endif; ?>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-brand-black mb-4"><?php echo htmlspecialchars($service['title']); ?></h3>
                <p class="text-brand-grey mb-6">
                    <?php echo htmlspecialchars($service['description']); ?>
                </p>
                <?php if (!empty($features)): ?>
                <ul class="space-y-2 text-brand-grey">
                    <?php foreach ($features as $feature): ?>
                    <li class="flex items-center">
                        <span class="text-brand-red mr-2">✓</span> <?php echo htmlspecialchars($feature); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-span-full text-center py-12">
                <p class="text-brand-grey text-lg">No services available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
