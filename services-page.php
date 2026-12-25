<?php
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

<!-- Services Hero Section -->
<section class="pt-32 pb-16 sm:pt-40 sm:pb-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-brand-black mb-6">
                Our Services
            </h1>
            <p class="text-lg sm:text-xl text-brand-grey mb-8 max-w-3xl mx-auto">
                Comprehensive corporate supply solutions tailored to your business needs.
            </p>
        </div>
    </div>
</section>

<!-- Services Content -->
<?php include 'includes/services.php'; ?>

<!-- Contact CTA Section -->
<section class="py-16 sm:py-20 bg-brand-red">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6">
                Need a Custom Solution?
            </h2>
            <p class="text-lg sm:text-xl text-white opacity-90 mb-8 max-w-2xl mx-auto">
                Contact us today to discuss your specific requirements and get a tailored quote.
            </p>
            <a href="<?php echo get_url('/contact.php'); ?>" class="inline-block bg-white text-brand-red px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all transform hover:scale-105">
                Request a Quote
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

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
