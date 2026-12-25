<!-- Contact Section -->
<section id="contact" class="py-12 sm:py-16 md:py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">
                Have questions? Need a quote? Our team is here to help you find the perfect corporate supply solutions.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 md:gap-12 max-w-6xl mx-auto">
            <!-- Contact Information -->
            <div data-aos="fade-right">
                <div class="bg-brand-black text-white rounded-2xl p-6 sm:p-8 md:p-10 h-full">
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-4 sm:mb-6">Contact Information</h3>
                    <p class="text-sm sm:text-base text-gray-300 mb-6 sm:mb-8 md:mb-10">
                        Fill out the form and our team will get back to you within 24 hours.
                    </p>
                    
                    <div class="space-y-5 sm:space-y-6">
                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-brand-red rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-gray-400 text-xs sm:text-sm mb-1">Email</div>
                                <a href="mailto:<?php echo $config['contact_email']; ?>" class="text-white text-sm sm:text-base font-semibold hover:text-brand-red transition-colors break-all">
                                    <?php echo $config['contact_email']; ?>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="flex items-start">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-brand-red rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-gray-400 text-xs sm:text-sm mb-1">Phone</div>
                                <a href="tel:<?php echo $config['phone']; ?>" class="text-white text-sm sm:text-base font-semibold hover:text-brand-red transition-colors">
                                    <?php echo $config['phone']; ?>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Address -->
                        <div class="flex items-start">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-brand-red rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-gray-400 text-xs sm:text-sm mb-1">Office Address</div>
                                <p class="text-white text-sm sm:text-base font-semibold">
                                    <?php echo $config['address']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Business Hours -->
                    <div class="mt-6 sm:mt-8 md:mt-10 pt-6 sm:pt-8 border-t border-gray-700">
                        <h4 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Business Hours</h4>
                        <div class="space-y-2 text-sm sm:text-base text-gray-300">
                            <div class="flex justify-between gap-2">
                                <span>Monday - Friday</span>
                                <span class="font-semibold">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span>Saturday</span>
                                <span class="font-semibold">10:00 AM - 4:00 PM</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span>Sunday</span>
                                <span class="font-semibold">Closed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div data-aos="fade-left">
                <div class="bg-white rounded-2xl p-6 sm:p-8 md:p-10 shadow-lg">
                    <form id="contactForm" action="process_contact.php" method="POST" class="space-y-4 sm:space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Full Name *</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                required 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors"
                                placeholder="John Doe">
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Email Address *</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                required 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors"
                                placeholder="john@company.com">
                        </div>
                        
                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Phone Number</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors"
                                placeholder="+1 (555) 123-4567">
                        </div>
                        
                        <!-- Company -->
                        <div>
                            <label for="company" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Company Name</label>
                            <input 
                                type="text" 
                                id="company" 
                                name="company" 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors"
                                placeholder="Your Company">
                        </div>
                        
                        <!-- Service Interest -->
                        <div>
                            <label for="service" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Service Interest</label>
                            <select 
                                id="service" 
                                name="service" 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors">
                                <option value="">Select a service</option>
                                <option value="bulk_orders">Bulk Orders</option>
                                <option value="corporate_gifting">Corporate Gifting</option>
                                <option value="office_supplies">Office Supplies</option>
                                <option value="custom_branding">Custom Branding</option>
                                <option value="consultation">Consultation</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-brand-black text-sm sm:text-base font-semibold mb-2">Message *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                required 
                                rows="5" 
                                class="w-full px-3 py-2 sm:px-4 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-lg focus:border-brand-red focus:outline-none transition-colors resize-none"
                                placeholder="Tell us about your requirements..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            id="submitBtn" 
                            class="w-full btn-primary flex items-center justify-center relative">
                            <span id="btnText">Send Message</span>
                            <svg id="btnArrow" class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                            <!-- Loader (Hidden by default) -->
                            <svg id="btnLoader" class="hidden w-5 h-5 ml-2 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </form>
                    
                    <!-- Success Message (Hidden by default) -->
                    <div id="successMessage" class="hidden mt-6 p-4 bg-green-100 text-green-800 rounded-lg">
                        <p class="font-semibold">Thank you for contacting us!</p>
                        <p class="text-sm">We'll get back to you within 24 hours.</p>
                    </div>
                    
                    <!-- Error Message (Hidden by default) -->
                    <div id="errorMessage" class="hidden mt-6 p-4 bg-red-100 text-red-800 rounded-lg">
                        <p class="font-semibold">Something went wrong!</p>
                        <p class="text-sm">Please try again or contact us directly at <?php echo $config['contact_email']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Contact Form Submission with Loader
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnArrow = document.getElementById('btnArrow');
    const btnLoader = document.getElementById('btnLoader');
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
    
    // Show loader, disable button
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
    btnText.textContent = 'Sending...';
    btnArrow.classList.add('hidden');
    btnLoader.classList.remove('hidden');
    
    // Hide previous messages
    successMessage.classList.add('hidden');
    errorMessage.classList.add('hidden');
    
    // Prepare form data
    const formData = new FormData(form);
    
    // Submit form via fetch
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        btnText.textContent = 'Send Message';
        btnArrow.classList.remove('hidden');
        btnLoader.classList.add('hidden');
        
        if (data.success) {
            // Show success message
            successMessage.classList.remove('hidden');
            form.reset();
            
            // Scroll to success message
            successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            // Show error message
            errorMessage.classList.remove('hidden');
            if (data.message) {
                errorMessage.querySelector('p:last-child').textContent = data.message;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Reset button
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        btnText.textContent = 'Send Message';
        btnArrow.classList.remove('hidden');
        btnLoader.classList.add('hidden');
        
        // Show error message
        errorMessage.classList.remove('hidden');
    });
});
</script>
