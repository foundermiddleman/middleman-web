-- Update schema to add SEO fields
USE middleman_db;

-- Add slug and SEO fields to services table
ALTER TABLE services 
ADD COLUMN IF NOT EXISTS slug VARCHAR(255) UNIQUE AFTER title,
ADD COLUMN IF NOT EXISTS short_description VARCHAR(300) AFTER description,
ADD COLUMN IF NOT EXISTS meta_title VARCHAR(200) AFTER short_description,
ADD COLUMN IF NOT EXISTS meta_description VARCHAR(300) AFTER meta_title;

-- Add slug and SEO fields to blog_posts table if it exists
ALTER TABLE blog_posts 
ADD COLUMN IF NOT EXISTS meta_title VARCHAR(200) AFTER excerpt,
ADD COLUMN IF NOT EXISTS meta_description VARCHAR(300) AFTER meta_title;

-- Generate slugs for existing services based on title
UPDATE services SET slug = LOWER(REPLACE(REPLACE(REPLACE(title, ' ', '-'), '&', 'and'), ',', '')) WHERE slug IS NULL OR slug = '';

-- Set short descriptions and meta data for services
UPDATE services 
SET 
    short_description = LEFT(description, 160),
    meta_title = CONCAT(title, ' | Middleman Corporates'),
    meta_description = LEFT(description, 155)
WHERE short_description IS NULL OR short_description = '';

SELECT 'Schema updated successfully!' AS message;
