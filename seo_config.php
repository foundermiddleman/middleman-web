<?php
/**
 * SEO Configuration
 * Contains meta titles, descriptions, and schema markup for all pages
 */

// Get current page name
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// SEO data for each page
$seo_data = [
    'index' => [
        'title' => 'Middleman Corporates | Premium Corporate Supplies & Brand Solutions',
        'description' => 'Leading corporate supply provider connecting businesses with premium brands. Specializing in bulk orders, corporate gifting, office supplies, and custom branding solutions for UAE companies.',
        'keywords' => 'corporate supplies UAE, business supplies Dubai, corporate gifting, branded products, wholesale corporate supplies, office supplies, bulk orders',
        'schema_type' => 'Organization'
    ],
    'about' => [
        'title' => 'About Us - Middleman Corporates | Your Trusted Corporate Supply Partner',
        'description' => 'Learn about Middleman Corporates - your trusted partner in corporate supply solutions. Discover our mission, values, and commitment to connecting businesses with premium brands.',
        'keywords' => 'about middleman corporates, corporate supply company, business solutions UAE, company profile',
        'schema_type' => 'AboutPage'
    ],
    'services-page' => [
        'title' => 'Our Services - Bulk Orders, Corporate Gifting & Custom Branding | Middleman',
        'description' => 'Explore our comprehensive corporate services: bulk orders, corporate gifting, office supplies, custom branding, inventory management, and business consultation services.',
        'keywords' => 'corporate services, bulk orders, corporate gifting services, office supplies, custom branding, inventory management',
        'schema_type' => 'Service'
    ],
    'brands' => [
        'title' => 'Brand Partners - Premium Corporate Brands | Middleman Corporates',
        'description' => 'Discover our extensive network of premium brand partnerships. Access leading corporate brands for all your business supply needs through Middleman Corporates.',
        'keywords' => 'corporate brands, brand partners, premium brands, business brands, corporate suppliers',
        'schema_type' => 'CollectionPage'
    ],
    'products' => [
        'title' => 'Corporate Products - Office Supplies & Business Essentials | Middleman',
        'description' => 'Browse our comprehensive range of corporate products, office supplies, and business essentials. Quality products from trusted brands for your corporate needs.',
        'keywords' => 'corporate products, office supplies, business essentials, corporate merchandise, office equipment',
        'schema_type' => 'CollectionPage'
    ],
    'blogs' => [
        'title' => 'Blog - Corporate Insights & Industry News | Middleman Corporates',
        'description' => 'Stay informed with expert insights on corporate supplies, business trends, gifting ideas, and industry best practices from Middleman Corporates.',
        'keywords' => 'corporate blog, business insights, corporate gifting ideas, office supplies tips, industry news',
        'schema_type' => 'Blog'
    ],
    'blog' => [
        'title' => 'Blog Article | Middleman Corporates',
        'description' => 'Read expert insights and advice on corporate supplies, business solutions, and industry trends from Middleman Corporates.',
        'keywords' => 'corporate article, business insights, corporate tips',
        'schema_type' => 'BlogPosting',
        'dynamic' => true // This page can have dynamic SEO
    ],
    'contact' => [
        'title' => 'Contact Us - Get in Touch | Middleman Corporates',
        'description' => 'Contact Middleman Corporates for all your corporate supply needs. Get in touch with our team for quotes, inquiries, and business partnerships.',
        'keywords' => 'contact middleman, corporate inquiry, business contact, get quote, corporate supplier contact',
        'schema_type' => 'ContactPage'
    ],
    'service' => [
        'title' => 'Service Details | Middleman Corporates',
        'description' => 'Detailed information about our corporate services. Learn how Middleman Corporates can support your business supply needs.',
        'keywords' => 'corporate service, business solutions, corporate supply service',
        'schema_type' => 'Service'
    ],
    '404' => [
        'title' => 'Page Not Found - 404 | Middleman Corporates',
        'description' => 'The page you are looking for could not be found. Return to Middleman Corporates homepage to explore our corporate supply solutions.',
        'keywords' => '404, page not found',
        'schema_type' => 'WebPage'
    ]
];

// Get SEO data for current page
$page_seo = isset($seo_data[$current_page]) ? $seo_data[$current_page] : $seo_data['index'];

// Function to update SEO data dynamically (for blog posts, etc.)
function set_dynamic_seo($title, $description, $keywords = '', $schema_type = null) {
    global $page_seo;
    $page_seo['title'] = $title;
    $page_seo['description'] = $description;
    if (!empty($keywords)) {
        $page_seo['keywords'] = $keywords;
    }
    if ($schema_type !== null) {
        $page_seo['schema_type'] = $schema_type;
    }
}

// Schema markup generator
function generate_schema($type, $page_url) {
    $base_url = FULL_URL;
    
    // Organization Schema (for all pages)
    $organization_schema = [
        "@context" => "https://schema.org",
        "@type" => "Organization",
        "name" => "Middleman Corporates",
        "url" => $base_url,
        "logo" => $base_url . "/logo/middleman_horizontal.png",
        "description" => "Premium corporate supplies and brand solutions provider",
        "address" => [
            "@type" => "PostalAddress",
            "addressCountry" => "AE"
        ],
        "email" => CONTACT_EMAIL,
        "sameAs" => [
            // Add social media URLs here when available
        ]
    ];
    
    // Page-specific schema
    $page_schema = [];
    
    switch($type) {
        case 'Organization':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "WebSite",
                "name" => "Middleman Corporates",
                "url" => $base_url,
                "description" => "Premium corporate supplies and brand solutions",
                "publisher" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => $base_url . "/logo/middleman_horizontal.png"
                    ]
                ],
                "potentialAction" => [
                    "@type" => "SearchAction",
                    "target" => $base_url . "/search?q={search_term_string}",
                    "query-input" => "required name=search_term_string"
                ]
            ];
            break;
            
        case 'AboutPage':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "AboutPage",
                "name" => "About Middleman Corporates",
                "url" => $page_url,
                "description" => "Learn about Middleman Corporates and our mission",
                "mainEntity" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "description" => "Leading corporate supply provider"
                ]
            ];
            break;
            
        case 'Service':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "Service",
                "name" => "Corporate Supply Services",
                "provider" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "url" => $base_url
                ],
                "serviceType" => "Corporate Supplies",
                "areaServed" => [
                    "@type" => "Country",
                    "name" => "United Arab Emirates"
                ],
                "description" => "Comprehensive corporate supply solutions including bulk orders, corporate gifting, and custom branding"
            ];
            break;
            
        case 'CollectionPage':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "CollectionPage",
                "name" => basename($_SERVER['PHP_SELF'], '.php') == 'brands' ? "Brand Partners" : "Corporate Products",
                "url" => $page_url,
                "description" => "Browse our collection",
                "isPartOf" => [
                    "@type" => "WebSite",
                    "url" => $base_url
                ]
            ];
            break;
            
        case 'Blog':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "Blog",
                "name" => "Middleman Corporates Blog",
                "url" => $page_url,
                "description" => "Expert insights on corporate supplies and business solutions",
                "publisher" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => $base_url . "/logo/middleman_horizontal.png"
                    ]
                ]
            ];
            break;
            
        case 'BlogPosting':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "BlogPosting",
                "headline" => "Article from Middleman Corporates",
                "url" => $page_url,
                "publisher" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => $base_url . "/logo/middleman_horizontal.png"
                    ]
                ],
                "mainEntityOfPage" => [
                    "@type" => "WebPage",
                    "@id" => $page_url
                ]
            ];
            break;
            
        case 'ContactPage':
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "ContactPage",
                "name" => "Contact Middleman Corporates",
                "url" => $page_url,
                "description" => "Get in touch with Middleman Corporates",
                "mainEntity" => [
                    "@type" => "Organization",
                    "name" => "Middleman Corporates",
                    "email" => CONTACT_EMAIL,
                    "url" => $base_url
                ]
            ];
            break;
            
        default:
            $page_schema = [
                "@context" => "https://schema.org",
                "@type" => "WebPage",
                "name" => "Middleman Corporates",
                "url" => $page_url
            ];
    }
    
    // Return both schemas as array
    return [
        'organization' => $organization_schema,
        'page' => $page_schema
    ];
}

// Get current page URL
$current_url = FULL_URL . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Generate schema for current page
$schemas = generate_schema($page_seo['schema_type'], $current_url);
?>
