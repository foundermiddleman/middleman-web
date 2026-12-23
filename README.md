# Middleman Corporates Website

Official website for Middleman Corporates - Your Trusted Partner for Corporate Supplies

## 🌐 Live Site
https://middlemancorporates.com

## 📋 Features

- **Responsive Design** - Works perfectly on all devices
- **Contact Form** - Integrated with Hostinger SMTP
- **Newsletter Subscription** - Email notifications for new subscribers
- **Professional Email Templates** - HTML emails with company branding
- **SEO Optimized** - Sitemap, robots.txt, meta tags
- **Modern UI** - Tailwind CSS with AOS animations
- **Brand Assets** - Complete logo suite (SVG, PNG, favicons)

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS (Tailwind CSS), JavaScript
- **Backend:** PHP 7.4+
- **Email:** PHPMailer with Hostinger SMTP
- **Server:** Apache with mod_rewrite
- **Animations:** AOS (Animate On Scroll)

## 📂 Project Structure

```
├── index.php                   # Main homepage
├── config.php                  # Site configuration
├── mailer_config.php          # Email configuration
├── process_contact.php        # Contact form handler
├── process_newsletter.php     # Newsletter handler
├── 404.php                    # Error page
├── .htaccess                  # Apache configuration
├── robots.txt                 # SEO - Search engines
├── sitemap.xml                # SEO - Site structure
├── includes/                  # Template components
│   ├── header.php
│   ├── hero.php
│   ├── about.php
│   ├── services.php
│   ├── brands.php
│   ├── products.php
│   ├── cta.php
│   ├── contact.php
│   └── footer.php
├── logo/                      # Brand assets
├── logs/                      # Application logs
└── vendor/                    # PHPMailer library
```

## 🚀 Deployment

### Requirements
- PHP 7.4 or higher
- Apache with mod_rewrite
- SSL certificate
- Hostinger SMTP access

### Quick Deploy to cPanel

1. **Upload Files**
   ```bash
   # Upload all files to public_html/
   ```

2. **Edit config.php**
   ```php
   define('ENVIRONMENT', 'production');
   define('DEBUG_MODE', false);
   ```

3. **Set Permissions**
   ```bash
   chmod 755 logs/ logo/ includes/ vendor/
   chmod 644 *.php .htaccess
   ```

4. **Enable SSL**
   - cPanel → Security → SSL/TLS Status → Run AutoSSL

5. **Configure DNS Records**
   - SPF: `v=spf1 include:_spf.hostinger.com ~all`
   - DKIM: Get from Hostinger Email settings
   - DMARC: `v=DMARC1; p=none; rua=mailto:sales@middlemancorporates.com`

## 📧 Email Configuration

SMTP credentials are configured in `mailer_config.php`:
- Host: smtp.hostinger.com
- Port: 465 (SSL)
- Username: sales@middlemancorporates.com

Emails are sent using PHPMailer with professional HTML templates.

## 🔧 Configuration

Main settings in `config.php`:
- Site name, URL, contact info
- Email addresses
- Business hours
- Debug mode
- Logging settings

## 🎨 Customization

### Colors (Brand)
- Black: #0A0B0B
- Red: #DD101B
- Grey: #6E6E6E

### Fonts
- Primary: Poppins (Google Fonts)

## 📱 Sections

1. **Hero** - Main banner with CTA buttons
2. **About** - Company features and benefits
3. **Services** - 6 service cards
4. **Brands** - Partner brands showcase with filters
5. **Products** - 9 product categories
6. **CTA** - Call to action with stats
7. **Contact** - Contact form with info and map
8. **Footer** - Links, newsletter, social media

## 🧪 Testing

Test the contact form:
1. Visit the website
2. Fill out the contact form
3. Check email at sales@middlemancorporates.com
4. Verify email not in spam (after DNS setup)

## 📊 SEO

- Sitemap: https://middlemancorporates.com/sitemap.xml
- Robots.txt: https://middlemancorporates.com/robots.txt
- Meta tags configured for all pages
- Open Graph tags for social media
- Schema markup ready

## 🔒 Security

- `.htaccess` protection for sensitive files
- Input sanitization and validation
- CSRF protection available
- SQL injection prevention (no database yet)
- XSS protection headers
- HTTPS enforced

## 📝 License

Proprietary - © 2024 Middleman Corporates. All rights reserved.

## 🤝 Support

For issues or questions:
- Email: sales@middlemancorporates.com
- Website: https://middlemancorporates.com

## 🎯 Roadmap

- [ ] Admin dashboard
- [ ] Product catalog with database
- [ ] User authentication
- [ ] Quote request system
- [ ] Order tracking
- [ ] Blog section
- [ ] Multi-language support

---

**Built with ❤️ for Middleman Corporates**
