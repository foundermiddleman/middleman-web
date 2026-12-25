<?php
http_response_code(404);
require_once 'path_config.php';
require_once 'config.php';
require_once 'seo_config.php';

$config = [
    'site_name' => SITE_NAME,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'phone' => SITE_PHONE,
    'address' => SITE_ADDRESS
];
?>
<?php include 'includes/header.php'; ?>

<!-- 404 Content -->
<div class="min-h-screen flex items-center justify-center px-4 pt-20">
    <div class="max-w-2xl w-full text-center">
            <div class="mb-8">
                <img src="/logo/middleman_horizontal.svg" alt="Middleman Corporates" class="h-12 mx-auto mb-12">
            </div>
            
            <div class="text-9xl font-bold text-brand-red mb-4">404</div>
            <h1 class="text-4xl font-bold text-brand-black mb-4">Page Not Found</h1>
            <p class="text-xl text-brand-grey mb-8">
                Sorry, the page you're looking for doesn't exist or has been moved.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="/" class="bg-brand-red text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 hover:bg-opacity-90 hover:shadow-lg">
                    Go to Homepage
                </a>
                <a href="/#contact" class="bg-transparent border-2 border-brand-black text-brand-black px-8 py-3 rounded-lg font-semibold transition-all duration-300 hover:bg-brand-black hover:text-white">
                    Contact Us
                </a>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h2 class="text-2xl font-bold text-brand-black mb-4">Popular Pages</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <a href="/#about" class="text-brand-grey hover:text-brand-red transition-colors">About Us</a>
                    <a href="/#services" class="text-brand-grey hover:text-brand-red transition-colors">Services</a>
                    <a href="/#brands" class="text-brand-grey hover:text-brand-red transition-colors">Brands</a>
                    <a href="/#products" class="text-brand-grey hover:text-brand-red transition-colors">Products</a>
                    <a href="/#contact" class="text-brand-grey hover:text-brand-red transition-colors">Contact</a>
                    <a href="/" class="text-brand-grey hover:text-brand-red transition-colors">Home</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
