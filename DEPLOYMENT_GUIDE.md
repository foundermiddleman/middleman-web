# Middleman Corporates - Deployment Guide for cPanel

## 📋 Pre-Deployment Checklist

### 1. Files to Upload
Upload all files EXCEPT:
- `.env` (create new on server)
- `logs/` directory contents
- `uploads/` directory contents (keep structure)
- Any local test files

### 2. Files to Create/Update on Server

#### `.env` File
Create a new `.env` file on your server with production database credentials:

```env
# Database Configuration
DB_HOST=localhost
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASS=your_database_password
DB_CHARSET=utf8mb4

# Site Configuration
SITE_NAME="Middleman Corporates"
SITE_URL=https://yourdomain.com
SITE_EMAIL=sales@yourdomain.com
SITE_PHONE="+1 (555) 123-4567"
SITE_ADDRESS="Your Business Address"

# Email Configuration
CONTACT_EMAIL=sales@yourdomain.com
NEWSLETTER_EMAIL=newsletter@yourdomain.com

# Environment
APP_ENV=production
APP_DEBUG=false

# Logging
LOG_DIRECTORY=logs/
ENABLE_LOGGING=true
```

## 🚀 Deployment Steps

### Step 1: Upload Files via cPanel File Manager or FTP

1. **Compress your project** (optional but faster):
   ```bash
   zip -r middleman.zip . -x "*.git*" -x "logs/*" -x "*.env"
   ```

2. **Upload to cPanel**:
   - Go to cPanel → File Manager
   - Navigate to `public_html/`
   - Upload the zip file
   - Extract it

3. **Or use FTP**:
   - Connect via FTP client (FileZilla, etc.)
   - Upload all files to `public_html/`

### Step 2: Set File Permissions

Set correct permissions via cPanel File Manager:

```
Directories: 755
Files: 644
uploads/ directory: 755 or 777
uploads/blog/ directory: 755 or 777
logs/ directory: 755 or 777
```

### Step 3: Create Database

1. Go to **cPanel → MySQL Databases**
2. Create new database: `middleman_db`
3. Create new user with strong password
4. Add user to database with ALL PRIVILEGES
5. Note down:
   - Database name
   - Database user
   - Database password
   - Database host (usually `localhost`)

### Step 4: Configure Database

1. Create `.env` file in root directory
2. Add your database credentials (see template above)
3. Update `SITE_URL` to your actual domain

### Step 5: Run Database Migration

Visit these URLs in your browser to set up tables:

1. **Create all tables**:
   ```
   https://yourdomain.com/admin/setup.php
   ```
   
2. **Create blog table**:
   ```
   https://yourdomain.com/admin/migrate_blog.php
   ```

3. **IMPORTANT**: Delete or rename `setup.php` and `migrate_blog.php` after running!

### Step 6: Test Admin Login

1. Go to: `https://yourdomain.com/admin/`
2. Login with:
   - Username: `admin`
   - Password: `sales@mmc2026`
3. **IMPORTANT**: Change password immediately after first login!

### Step 7: Test Website

Visit your website and test:
- ✅ Homepage loads
- ✅ All sections work (About, Services, Brands, Products, Contact)
- ✅ Blog page loads
- ✅ Navigation works
- ✅ Contact form submits
- ✅ Admin panel accessible

## 🔧 Troubleshooting Common Issues

### Issue: 500 Internal Server Error

**Causes & Solutions:**

1. **Database not connected**:
   - Check `.env` file has correct credentials
   - Verify database exists in cPanel
   - Check database user has permissions

2. **File permissions wrong**:
   ```
   Set directories to 755
   Set files to 644
   Set uploads/ to 777
   ```

3. **PHP version incompatible**:
   - Go to cPanel → Select PHP Version
   - Set to PHP 7.4 or higher
   - Enable required extensions: mysqli, pdo_mysql

4. **Missing .env file**:
   - Create `.env` file in root
   - Add all configuration values

### Issue: Blank Page / White Screen

1. Enable error reporting temporarily in `config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

2. Check error logs:
   - cPanel → Error Log
   - Or check `logs/` directory

3. After fixing, disable error display:
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

### Issue: Images Not Loading

1. **Check image paths** are relative, not absolute
2. **Verify file uploaded** to correct location
3. **Check file permissions** (644 for files, 755 for directories)

### Issue: Blog Posts Not Showing

1. **Run migration**:
   ```
   https://yourdomain.com/admin/migrate_blog.php
   ```

2. **Check database**:
   - cPanel → phpMyAdmin
   - Verify `blog_posts` table exists
   - Check if posts are marked as `is_published = 1`

### Issue: Contact Form Not Sending

1. **Check email configuration** in `.env`
2. **Verify server allows mail()** function
3. **Check spam folder** for test emails
4. **Consider using SMTP** instead of mail()

## 🔐 Security Checklist

After deployment:

- [ ] Change admin password
- [ ] Delete or rename `setup.php`
- [ ] Delete or rename `migrate_blog.php`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set proper file permissions
- [ ] Enable HTTPS/SSL certificate
- [ ] Test all forms with CSRF protection
- [ ] Regular database backups via cPanel

## 📝 Important URLs

- **Website**: `https://yourdomain.com`
- **Blog**: `https://yourdomain.com/blogs.php`
- **Admin Panel**: `https://yourdomain.com/admin/`
- **Admin Login**: `https://yourdomain.com/admin/login.php`

## 🆘 Still Having Issues?

1. Check PHP error logs in cPanel
2. Check `.htaccess` file exists and is correct
3. Verify all files uploaded successfully
4. Check database connection in `db_config.php`
5. Enable debug mode temporarily to see errors

## ✅ Post-Deployment Tasks

1. Add content:
   - Services
   - Products
   - Brands
   - Blog posts

2. Configure:
   - Contact form email
   - Google Analytics (GTM already added)
   - Social media links
   - Company information

3. SEO:
   - Submit sitemap to Google Search Console
   - Verify meta descriptions
   - Test page load speed
   - Check mobile responsiveness

4. Backup:
   - Set up automatic backups in cPanel
   - Export database regularly
   - Keep local copy of files

---

**Need Help?** Check error logs and refer to this guide for solutions.
