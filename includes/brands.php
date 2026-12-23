<!-- Brands Section -->
<section id="brands" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Trusted Brand Partners</h2>
            <p class="section-subtitle">
                We collaborate with leading brands to bring you the best corporate supplies in the market.
            </p>
        </div>
        
        <!-- Brand Categories -->
        <div class="mb-12" data-aos="fade-up">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="brand-filter-btn active px-6 py-3 rounded-lg font-semibold transition-all" data-category="all">
                    All Brands
                </button>
                <button class="brand-filter-btn px-6 py-3 rounded-lg font-semibold transition-all" data-category="office">
                    Office Supplies
                </button>
                <button class="brand-filter-btn px-6 py-3 rounded-lg font-semibold transition-all" data-category="tech">
                    Technology
                </button>
                <button class="brand-filter-btn px-6 py-3 rounded-lg font-semibold transition-all" data-category="apparel">
                    Apparel
                </button>
                <button class="brand-filter-btn px-6 py-3 rounded-lg font-semibold transition-all" data-category="gifting">
                    Corporate Gifting
                </button>
            </div>
        </div>
        
        <!-- Brand Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8" id="brands-grid">
            <!-- Brand logos would go here -->
            <?php
            $brands = [
                ['name' => 'Parker', 'category' => 'office', 'image' => 'parker.png'],
                ['name' => 'Montblanc', 'category' => 'office', 'image' => 'montblanc.png'],
                ['name' => 'Pilot', 'category' => 'office', 'image' => 'pilot.png'],
                ['name' => 'HP', 'category' => 'tech', 'image' => 'hp.png'],
                ['name' => 'Dell', 'category' => 'tech', 'image' => 'dell.png'],
                ['name' => 'Lenovo', 'category' => 'tech', 'image' => 'lenovo.png'],
                ['name' => 'Canon', 'category' => 'tech', 'image' => 'canon.png'],
                ['name' => 'Epson', 'category' => 'tech', 'image' => 'epson.png'],
                ['name' => 'Nike', 'category' => 'apparel', 'image' => 'nike.png'],
                ['name' => 'Adidas', 'category' => 'apparel', 'image' => 'adidas.png'],
                ['name' => 'Uniqlo', 'category' => 'apparel', 'image' => 'uniqlo.png'],
                ['name' => 'Moleskine', 'category' => 'gifting', 'image' => 'moleskine.png'],
                ['name' => 'Swarovski', 'category' => 'gifting', 'image' => 'swarovski.png'],
                ['name' => 'Godiva', 'category' => 'gifting', 'image' => 'godiva.png'],
                ['name' => 'Tumi', 'category' => 'gifting', 'image' => 'tumi.png'],
            ];
            
            foreach ($brands as $index => $brand) {
                $delay = ($index % 5) * 100;
                echo "
                <div class='brand-card bg-gray-50 p-8 rounded-xl card-hover flex items-center justify-center' 
                     data-category='{$brand['category']}' 
                     data-aos='fade-up' 
                     data-aos-delay='{$delay}'>
                    <div class='text-center'>
                        <div class='w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md'>
                            <span class='text-2xl font-bold text-brand-black'>{$brand['name'][0]}</span>
                        </div>
                        <h4 class='text-lg font-semibold text-brand-black'>{$brand['name']}</h4>
                    </div>
                </div>
                ";
            }
            ?>
        </div>
        
        <!-- CTA -->
        <div class="text-center mt-16" data-aos="fade-up">
            <p class="text-xl text-brand-grey mb-6">
                Want to see our complete brand catalogue?
            </p>
            <a href="#contact" class="btn-primary inline-block">Request Full Catalogue</a>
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
