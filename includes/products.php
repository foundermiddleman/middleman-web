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
            $products = [
                [
                    'title' => 'Writing Instruments',
                    'description' => 'Premium pens, pencils, markers and writing accessories from top brands.',
                    'items' => ['Ballpoint Pens', 'Fountain Pens', 'Markers', 'Highlighters'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>'
                ],
                [
                    'title' => 'Office Stationery',
                    'description' => 'Complete range of stationery essentials for daily office operations.',
                    'items' => ['Notebooks', 'Folders', 'Staplers', 'Paper Products'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>'
                ],
                [
                    'title' => 'Technology Products',
                    'description' => 'Computers, printers, and tech accessories for modern workplaces.',
                    'items' => ['Laptops', 'Printers', 'Keyboards', 'Monitors'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>'
                ],
                [
                    'title' => 'Corporate Apparel',
                    'description' => 'Professional clothing and accessories with custom branding options.',
                    'items' => ['Shirts', 'Polo T-shirts', 'Jackets', 'Accessories'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>'
                ],
                [
                    'title' => 'Office Furniture',
                    'description' => 'Ergonomic and stylish furniture solutions for your workspace.',
                    'items' => ['Desks', 'Chairs', 'Storage', 'Meeting Tables'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>'
                ],
                [
                    'title' => 'Corporate Gifts',
                    'description' => 'Premium gift items perfect for clients, employees, and special occasions.',
                    'items' => ['Gift Hampers', 'Branded Items', 'Premium Accessories', 'Luxury Goods'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>'
                ],
                [
                    'title' => 'Pantry Supplies',
                    'description' => 'Tea, coffee, snacks, and beverages for your office pantry.',
                    'items' => ['Coffee', 'Tea', 'Snacks', 'Water Dispensers'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>'
                ],
                [
                    'title' => 'Cleaning Supplies',
                    'description' => 'Professional cleaning products and hygiene essentials.',
                    'items' => ['Sanitizers', 'Cleaning Agents', 'Tissues', 'Dispensers'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
                ],
                [
                    'title' => 'Branding Materials',
                    'description' => 'Marketing and promotional materials with custom branding.',
                    'items' => ['Banners', 'Brochures', 'Business Cards', 'Signage'],
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>'
                ],
            ];
            
            foreach ($products as $index => $product) {
                $delay = ($index % 3) * 100;
                echo "
                <div class='bg-white p-8 rounded-2xl shadow-lg card-hover' data-aos='fade-up' data-aos-delay='{$delay}'>
                    <div class='w-16 h-16 bg-brand-red bg-opacity-10 rounded-xl flex items-center justify-center mb-6'>
                        <svg class='w-8 h-8 text-brand-red' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                            {$product['icon']}
                        </svg>
                    </div>
                    <h3 class='text-2xl font-bold text-brand-black mb-4'>{$product['title']}</h3>
                    <p class='text-brand-grey mb-6'>{$product['description']}</p>
                    <ul class='space-y-2 mb-6'>
                ";
                
                foreach ($product['items'] as $item) {
                    echo "<li class='flex items-center text-brand-grey'>
                            <span class='text-brand-red mr-2'>•</span> {$item}
                          </li>";
                }
                
                echo "
                    </ul>
                    <a href='#contact' class='text-brand-red font-semibold hover:text-brand-black transition-colors inline-flex items-center'>
                        Request Catalogue
                        <svg class='w-4 h-4 ml-2' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5l7 7-7 7'></path>
                        </svg>
                    </a>
                </div>
                ";
            }
            ?>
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
                <a href="#contact" class="bg-brand-red text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 hover:bg-opacity-90 hover:shadow-lg hover:scale-105">
                    Request Catalogue
                </a>
                <a href="#contact" class="bg-white text-brand-black px-8 py-4 rounded-lg font-semibold transition-all duration-300 hover:bg-gray-100">
                    Get Custom Quote
                </a>
            </div>
        </div>
    </div>
</section>
