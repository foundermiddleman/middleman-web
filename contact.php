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

<!-- Contact Hero Section -->
<section class="pt-32 pb-16 sm:pt-40 sm:pb-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-brand-black mb-6">
                Contact Us
            </h1>
            <p class="text-lg sm:text-xl text-brand-grey mb-8 max-w-3xl mx-auto">
                Get in touch with us for all your corporate supply needs. We're here to help!
            </p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<?php include 'includes/contact.php'; ?>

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
