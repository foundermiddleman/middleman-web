-- Sample Data for Middleman Corporates
-- Run this after creating the database schema

USE middleman_db;

-- Clear existing data (optional - remove if you want to keep existing data)
-- DELETE FROM products;
-- DELETE FROM brands;
-- DELETE FROM services;

-- Insert Services
INSERT INTO services (title, description, icon_svg, features, display_order, is_active) VALUES
('Corporate Gifting Solutions', 'Elevate your corporate relationships with our curated gifting services. We handle everything from selection to delivery, ensuring your brand makes a lasting impression.', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />', '["Personalized gift curation", "Bulk order management", "Timely delivery across India", "Custom branding options"]', 1, 1),

('Branded Merchandise', 'Transform your brand identity into tangible products. From office supplies to tech accessories, we offer comprehensive branding solutions for all your corporate needs.', '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />', '["Logo printing & embroidery", "Wide product selection", "Quality assurance", "Competitive pricing"]', 2, 1),

('Employee Engagement Programs', 'Boost workplace morale with our employee recognition and engagement solutions. We help you celebrate milestones and appreciate your team effectively.', '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />', '["Milestone celebrations", "Recognition programs", "Welcome kits for new joiners", "Team building gift sets"]', 3, 1),

('Bulk Procurement Services', 'Streamline your corporate procurement with our efficient sourcing solutions. Access a vast network of suppliers and get the best deals on bulk orders.', '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />', '["Vendor management", "Cost optimization", "Quality control", "Flexible payment terms"]', 4, 1);

-- Insert Brands
INSERT INTO brands (name, category, logo_url, description, display_order, is_active) VALUES
('Parker', 'office', '/assets/brands/parker.png', 'Premium writing instruments for corporate professionals', 1, 1),
('Montblanc', 'office', '/assets/brands/montblanc.png', 'Luxury pens and leather goods for executive gifting', 2, 1),
('Moleskine', 'office', '/assets/brands/moleskine.png', 'Iconic notebooks and planners for creative professionals', 3, 1),
('Samsonite', 'office', '/assets/brands/samsonite.png', 'Premium luggage and business bags', 4, 1),

('Apple', 'tech', '/assets/brands/apple.png', 'Premium technology products and accessories', 5, 1),
('Samsung', 'tech', '/assets/brands/samsung.png', 'Wide range of electronics and mobile devices', 6, 1),
('JBL', 'tech', '/assets/brands/jbl.png', 'Professional audio equipment and speakers', 7, 1),
('Logitech', 'tech', '/assets/brands/logitech.png', 'Computer peripherals and accessories', 8, 1),

('Nike', 'apparel', '/assets/brands/nike.png', 'Premium sportswear and corporate apparel', 9, 1),
('Adidas', 'apparel', '/assets/brands/adidas.png', 'Sports clothing and lifestyle products', 10, 1),
('Puma', 'apparel', '/assets/brands/puma.png', 'Athletic wear and casual apparel', 11, 1),
('Van Heusen', 'apparel', '/assets/brands/vanheusen.png', 'Formal wear and corporate attire', 12, 1),

('Godiva', 'gifting', '/assets/brands/godiva.png', 'Premium chocolates for corporate gifting', 13, 1),
('L''Occitane', 'gifting', '/assets/brands/loccitane.png', 'Luxury bath and body products', 14, 1),
('Swarovski', 'gifting', '/assets/brands/swarovski.png', 'Crystal jewelry and decorative items', 15, 1),
('Ferrero Rocher', 'gifting', '/assets/brands/ferrero.png', 'Premium chocolate confections', 16, 1);

-- Insert Products
INSERT INTO products (title, description, icon_svg, items, category, display_order, is_active) VALUES
('Executive Writing Instruments', 'Premium pens and writing sets perfect for corporate gifting and executive desk essentials.', '<path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />', '["Parker Jotter Pens", "Montblanc Meisterstück", "Cross Classic Century", "Waterman Hemisphere", "Sheaffer Gift Sets"]', 'office', 1, 1),

('Premium Notebooks & Planners', 'High-quality notebooks and planners for professional documentation and planning.', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />', '["Moleskine Classic Notebooks", "Leuchtturm1917 Journals", "Rhodia Notepads", "Personalized Corporate Diaries", "Executive Planners"]', 'office', 2, 1),

('Tech Accessories Bundle', 'Essential technology accessories for the modern workplace.', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />', '["Wireless Power Banks", "USB Flash Drives (branded)", "Bluetooth Speakers", "Wireless Mouse & Keyboard Sets", "Laptop Sleeves", "Phone Stands"]', 'tech', 3, 1),

('Corporate Apparel Collection', 'Professional branded clothing for teams and events.', '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />', '["Polo T-Shirts (custom branded)", "Formal Shirts", "Hoodies & Sweatshirts", "Caps & Hats", "Jackets", "Ties & Pocket Squares"]', 'apparel', 4, 1),

('Premium Gift Hampers', 'Curated gift hampers for festivals, celebrations, and corporate occasions.', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />', '["Diwali Special Hampers", "Chocolate & Dry Fruit Boxes", "Wellness Gift Sets", "Gourmet Food Baskets", "Eco-Friendly Gift Boxes", "Luxury Spa Sets"]', 'gifting', 5, 1),

('Office Desk Essentials', 'Complete desk organization and productivity tools.', '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />', '["Desk Organizers", "Letter Trays", "Business Card Holders", "Pen Stands", "Mouse Pads (branded)", "Desk Name Plates"]', 'office', 6, 1),

('Welcome Kit Essentials', 'Complete onboarding kits for new employees.', '<path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />', '["Branded Backpacks", "Welcome Letters", "Company Merchandise", "Notebooks & Stationery", "Water Bottles", "ID Card Holders"]', 'promotional', 7, 1),

('Promotional Items', 'High-impact promotional products for marketing campaigns and events.', '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />', '["Branded Tote Bags", "Custom Keychains", "Fridge Magnets", "Lanyards", "Badges & Pins", "Coasters", "Stress Balls"]', 'promotional', 8, 1);

-- Success message
SELECT 'Sample data inserted successfully!' AS message;
SELECT COUNT(*) AS services_count FROM services;
SELECT COUNT(*) AS brands_count FROM brands;
SELECT COUNT(*) AS products_count FROM products;
