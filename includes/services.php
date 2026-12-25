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
            <?php if (!empty($service['slug'])): ?>
            <a href="<?php echo get_url('/service?slug=' . urlencode($service['slug'])); ?>" class="block h-full group">
                <div class="service-card bg-white p-8 rounded-2xl shadow-lg relative overflow-hidden h-full" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <!-- Animated Background Gradient -->
                    <div class="absolute inset-0 bg-gradient-to-br from-brand-red/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Content -->
                    <div class="relative z-10">
                        <!-- Animated Icon -->
                        <div class="service-icon w-20 h-20 bg-brand-red rounded-2xl flex items-center justify-center mb-6 transform transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-xl">
                            <svg class="w-10 h-10 text-white transform transition-transform duration-500 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?php if (!empty($service['icon_svg'])): ?>
                                    <?php echo $service['icon_svg']; ?>
                                <?php else: ?>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                <?php endif; ?>
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-brand-black mb-4 group-hover:text-brand-red transition-colors duration-300">
                            <?php echo htmlspecialchars($service['title']); ?>
                        </h3>
                        
                        <p class="text-brand-grey mb-6 leading-relaxed">
                            <?php echo htmlspecialchars($service['description']); ?>
                        </p>
                        
                        <?php if (!empty($features)): ?>
                        <ul class="space-y-3 text-brand-grey mb-6">
                            <?php foreach (array_slice($features, 0, 4) as $idx => $feature): ?>
                            <li class="flex items-start feature-item opacity-0 translate-x-4" style="animation: slideInLeft 0.5s ease forwards <?php echo 0.1 + ($idx * 0.1); ?>s;">
                                <span class="text-brand-red mr-3 mt-1 font-bold text-lg">✓</span> 
                                <span><?php echo htmlspecialchars($feature); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                        
                        <!-- Learn More Link with Arrow Animation -->
                        <span class="inline-flex items-center text-brand-red font-semibold group-hover:text-opacity-80 transition-all duration-300">
                            Learn More
                            <svg class="w-5 h-5 ml-2 transform transition-transform duration-300 group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </span>
                    </div>
                    
                    <!-- Decorative Corner Element -->
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-brand-red/5 rounded-full transform transition-all duration-700 group-hover:scale-150 group-hover:bg-brand-red/10"></div>
                </div>
            </a>
            <?php else: ?>
            <div class="service-card bg-white p-8 rounded-2xl shadow-lg relative overflow-hidden h-full" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <!-- Same content without link wrapper for services without slugs -->
                <div class="absolute inset-0 bg-gradient-to-br from-brand-red/5 to-transparent opacity-0 transition-opacity duration-500"></div>
                
                <div class="relative z-10">
                    <div class="service-icon w-20 h-20 bg-brand-red rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <?php if (!empty($service['icon_svg'])): ?>
                                <?php echo $service['icon_svg']; ?>
                            <?php else: ?>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            <?php endif; ?>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-brand-black mb-4">
                        <?php echo htmlspecialchars($service['title']); ?>
                    </h3>
                    
                    <p class="text-brand-grey mb-6 leading-relaxed">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>
                    
                    <?php if (!empty($features)): ?>
                    <ul class="space-y-3 text-brand-grey mb-6">
                        <?php foreach (array_slice($features, 0, 4) as $feature): ?>
                        <li class="flex items-start">
                            <span class="text-brand-red mr-3 mt-1 font-bold text-lg">✓</span> 
                            <span><?php echo htmlspecialchars($feature); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-span-full text-center py-12">
                <p class="text-brand-grey text-lg">No services available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- View All Services Button -->
        <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="500">
            <a href="<?php echo get_url('/services-page'); ?>" class="inline-flex items-center bg-brand-red text-white px-8 py-3 rounded-lg font-semibold hover:bg-opacity-90 transition-all transform hover:scale-105">
                View All Services
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
    /* Service Card Hover Effects */
    .service-card {
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(221, 16, 27, 0.25);
    }
    
    /* Feature List Animation */
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .service-card:hover .feature-item {
        animation: slideInLeft 0.5s ease forwards;
    }
    
    /* Icon Pulse Animation on Hover */
    .service-icon {
        position: relative;
    }
    
    .service-icon::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 1rem;
        background: var(--color-red);
        opacity: 0;
        animation: pulse-ring 2s ease-out infinite;
    }
    
    .service-card:hover .service-icon::before {
        animation: pulse-ring 1.5s ease-out infinite;
    }
    
    @keyframes pulse-ring {
        0% {
            transform: scale(0.95);
            opacity: 0.5;
        }
        50% {
            opacity: 0.3;
        }
        100% {
            transform: scale(1.3);
            opacity: 0;
        }
    }
</style>
