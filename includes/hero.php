<!-- Hero Section -->
<section id="home" class="relative pt-24 sm:pt-32 md:pt-40 lg:pt-48 pb-16 sm:pb-24 md:pb-32 lg:pb-40 min-h-screen flex items-center bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 md:gap-12">
            <!-- Text Content -->
            <div class="flex-1 text-center md:text-left w-full" data-aos="fade-right">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-brand-black leading-tight mb-4 sm:mb-6">
                    <span class="block sm:inline">Your Trusted</span>
                    <span class="block sm:inline"> Partner for</span>
                    <span class="text-brand-red block mt-1 sm:mt-2">Corporate Supplies</span>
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
            <div class="flex-1" data-aos="fade-left">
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
</style>

<script>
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
