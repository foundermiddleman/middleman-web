<!-- Hero Section -->
<section id="home" class="relative pt-24 sm:pt-32 md:pt-40 lg:pt-48 pb-16 sm:pb-24 md:pb-32 lg:pb-40 min-h-screen flex items-center bg-gradient-to-br from-gray-50 to-white">
    <?php
    // Fetch active services for typewriter effect
    require_once __DIR__ . '/../db_config.php';
    $hero_services = db_get_all("SELECT title FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC LIMIT 5");
    $service_names = array_column($hero_services, 'title');
    // Fallback if no services
    if (empty($service_names)) {
        $service_names = ['Corporate Supplies', 'Business Solutions', 'Office Essentials', 'Branded Merchandise'];
    }
    ?>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 md:gap-12">
            <!-- Text Content -->
            <div class="flex-1.20 text-center md:text-left w-full" data-aos="fade-right">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-brand-black leading-tight mb-4 sm:mb-6">
                    <span class="block" data-aos="fade-down" data-aos-delay="100">Your Trusted Partner for</span>
                    <span class="text-brand-red block typewriter-container" data-aos="fade-down" data-aos-delay="300">
                        <span id="typewriter-text" class="typewriter-text"></span>
                        <span class="typewriter-cursor">|</span>
                    </span>
                </h1>
                <p class="text-sm sm:text-base md:text-lg lg:text-xl text-brand-grey mb-6 sm:mb-8 max-w-2xl mx-auto md:mx-0">
                    We connect businesses with premium brands to deliver quality products for all your corporate needs. From office essentials to branded merchandise, we've got you covered.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center md:justify-start mb-8 sm:mb-12">
                    <a href="#contact" class="btn-primary text-center inline-block">Get a Quote</a>
                    <a href="#products" class="btn-secondary text-center inline-block">View Catalogue</a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-3 sm:gap-4 md:gap-6 mt-8 sm:mt-12 pt-6 sm:pt-8 border-t border-gray-200">
                    <div class="text-center md:text-left">
                        <div class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-brand-red mb-1">500+</div>
                        <div class="text-xs sm:text-sm text-brand-grey">Products</div>
                    </div>
                    <div class="text-center md:text-left">
                        <div class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-brand-red mb-1">50+</div>
                        <div class="text-xs sm:text-sm text-brand-grey">Brands</div>
                    </div>
                    <div class="text-center md:text-left">
                        <div class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-brand-red mb-1">1000+</div>
                        <div class="text-xs sm:text-sm text-brand-grey">Happy Clients</div>
                    </div>
                </div>
            </div>
            
            <!-- Image/Illustration -->
            <div class="flex-.80" data-aos="fade-left">
                <div class="relative">
                    <img src="logo/middleman_corporates_transparent.png" alt="Corporate Supplies" class="w-full max-w-lg mx-auto drop-shadow-2xl animate-float">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div id="scrollIndicator" class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10 transition-opacity duration-500 opacity-100">
        <a href="#about" class="flex flex-col items-center text-brand-grey hover:text-brand-red transition-colors animate-bounce">
            <span class="text-sm font-medium mb-2">Scroll Down</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </a>
    </div>
</section>

<style>
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    /* Typewriter Animation */
    .typewriter-container {
        display: inline-block;
    }
    
    .typewriter-text {
        display: inline-block;
        border-right: 0;
    }
    
    .typewriter-cursor {
        display: inline-block;
        animation: blink 0.7s infinite;
        font-weight: 400;
        margin-left: 2px;
    }
    
    @keyframes blink {
        0%, 49% {
            opacity: 1;
        }
        50%, 100% {
            opacity: 0;
        }
    }
</style>

<script>
    // Typewriter effect with rotating service names
    const serviceNames = <?php echo json_encode($service_names); ?>;
    const typewriterElement = document.getElementById('typewriter-text');
    let currentServiceIndex = 0;
    let currentCharIndex = 0;
    let isDeleting = false;
    let typingDelay = 100;
    
    function typeWriter() {
        const currentText = serviceNames[currentServiceIndex];
        
        if (!isDeleting) {
            // Typing
            typewriterElement.textContent = currentText.substring(0, currentCharIndex + 1);
            currentCharIndex++;
            
            if (currentCharIndex === currentText.length) {
                // Finished typing, wait then start deleting
                isDeleting = true;
                typingDelay = 2000; // Pause at the end
            } else {
                typingDelay = 100;
            }
        } else {
            // Deleting
            typewriterElement.textContent = currentText.substring(0, currentCharIndex - 1);
            currentCharIndex--;
            
            if (currentCharIndex === 0) {
                // Finished deleting, move to next service
                isDeleting = false;
                currentServiceIndex = (currentServiceIndex + 1) % serviceNames.length;
                typingDelay = 500; // Pause before typing next word
            } else {
                typingDelay = 50; // Faster deletion
            }
        }
        
        setTimeout(typeWriter, typingDelay);
    }
    
    // Start typewriter after a small delay
    setTimeout(typeWriter, 800);
    
    // Hide scroll indicator when user starts scrolling
    window.addEventListener('scroll', function() {
        const scrollIndicator = document.getElementById('scrollIndicator');
        if (scrollIndicator && window.scrollY > 100) {
            scrollIndicator.classList.add('opacity-0');
        } else if (scrollIndicator && window.scrollY <= 100) {
            scrollIndicator.classList.remove('opacity-0');
        }
    });
</script>
