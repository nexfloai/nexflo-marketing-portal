<?php
/**
 * Nexflo WordPress Theme Functions
 * 
 * @package Nexflo
 * @since 1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Include performance and optimization modules
require_once get_template_directory() . '/includes/performance-api.php';
require_once get_template_directory() . '/includes/database-optimization.php';
require_once get_template_directory() . '/includes/admin-interface.php';
require_once get_template_directory() . '/includes/ai-integration.php';

/**
 * Theme Setup
 */
function nexflo_theme_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'nexflo'),
        'footer' => __('Footer Menu', 'nexflo'),
    ));
    
    // Add support for custom backgrounds
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));
}
add_action('after_setup_theme', 'nexflo_theme_setup');

/**
 * Advanced Performance Optimization Functions
 */

// Enable object caching for high-performance operations
function nexflo_enable_object_cache() {
    wp_cache_set_global_groups(array('nexflo_cache', 'performance_metrics', 'ai_responses', 'terminal_commands'));
}
add_action('init', 'nexflo_enable_object_cache');

// Critical CSS inlining for above-the-fold content
function nexflo_inline_critical_css() {
    if (is_front_page()) {
        $critical_css = '
        body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#0a0a0a;color:#fff}
        .hero{min-height:100vh;display:flex;align-items:center;background:linear-gradient(135deg,#0a0a0a 0%,#1a1a1a 100%)}
        .terminal{background:#1a1a1a;border-radius:12px;padding:24px;font-family:"SF Mono",Monaco,monospace;border:1px solid #333;box-shadow:0 20px 40px rgba(0,0,0,0.3)}
        .terminal-line{margin:8px 0;opacity:0;animation:fadeInStagger 0.6s ease-out forwards}
        .terminal-prompt{color:#00ff88}
        .terminal-command{color:#fff}
        .terminal-output{color:#88ff88;margin-left:20px}
        @keyframes fadeInStagger{from{opacity:0;transform:translateX(-8px)}to{opacity:1;transform:translateX(0)}}
        .performance-metric{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:8px;transition:all 0.3s ease}
        ';
        echo '<style id="critical-css">' . $critical_css . '</style>';
    }
}
add_action('wp_head', 'nexflo_inline_critical_css', 1);

// Preload critical resources for optimal loading
function nexflo_preload_resources() {
    echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/js/advanced-terminal.js" as="script">';
    echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/js/main.js" as="script">';
    echo '<link rel="preconnect" href="https://api.openai.com">';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link rel="dns-prefetch" href="//cdnjs.cloudflare.com">';
}
add_action('wp_head', 'nexflo_preload_resources', 2);

// Optimized script and style enqueuing with intelligent loading
function nexflo_scripts() {
    $css_version = filemtime(get_template_directory() . '/style-mcp-openai.css');
    $js_version = filemtime(get_template_directory() . '/assets/js/advanced-terminal.js');
    $main_js_version = filemtime(get_template_directory() . '/assets/js/main.js');

    // Enqueue Combined MCP-OpenAI CSS framework with cache busting
    wp_enqueue_style('nexflo-mcp-openai-style', get_template_directory_uri() . '/style-mcp-openai.css', array(), $css_version);

    // Conditionally load scripts based on page content for performance
    global $post;
    $has_terminal = is_front_page() || (isset($post->post_content) && strpos($post->post_content, 'terminal') !== false);

    if ($has_terminal) {
        wp_enqueue_script('nexflo-advanced-terminal', get_template_directory_uri() . '/assets/js/advanced-terminal.js', array('jquery'), $js_version, true);
        wp_script_add_data('nexflo-advanced-terminal', 'defer', true);
    }

    // Main theme script with performance optimizations
    wp_enqueue_script('nexflo-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), $main_js_version, true);
    wp_script_add_data('nexflo-main', 'defer', true);

    // Enhanced AJAX configuration with performance metrics and caching
    wp_localize_script('nexflo-main', 'nexflo_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('nexflo_nonce'),
        'cache_version' => $css_version,
        'performance_endpoint' => rest_url('nexflo/v1/performance'),
        'ai_endpoint' => rest_url('nexflo/v1/ai/'),
        'terminal_endpoint' => rest_url('nexflo/v1/terminal/'),
        'debug_mode' => WP_DEBUG,
        'cache_enabled' => !WP_DEBUG
    ));
}
add_action('wp_enqueue_scripts', 'nexflo_scripts');

// Advanced caching system for expensive operations
function nexflo_get_cached_data($key, $callback, $expiration = 3600) {
    $cache_key = 'nexflo_' . md5($key);
    $cached_data = wp_cache_get($cache_key, 'nexflo_cache');

    if ($cached_data === false) {
        $start_time = microtime(true);
        $cached_data = call_user_func($callback);
        $execution_time = microtime(true) - $start_time;

        // Store execution time for performance monitoring
        wp_cache_set($cache_key . '_perf', $execution_time, 'performance_metrics', $expiration);
        wp_cache_set($cache_key, $cached_data, 'nexflo_cache', $expiration);
    }

    return $cached_data;
}

// Database query optimization for high performance
function nexflo_optimize_queries() {
    // Remove unnecessary WordPress head elements
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');

    // Optimize post revisions
    if (!defined('WP_POST_REVISIONS')) {
        define('WP_POST_REVISIONS', 3);
    }

    // Enable compression
    if (!defined('COMPRESS_CSS')) {
        define('COMPRESS_CSS', true);
    }
    if (!defined('COMPRESS_SCRIPTS')) {
        define('COMPRESS_SCRIPTS', true);
    }

    // Optimize heartbeat for better performance
    if (!is_admin()) {
        wp_deregister_script('heartbeat');
    }
}
add_action('init', 'nexflo_optimize_queries');

// Asset optimization and intelligent loading
function nexflo_optimize_assets() {
    if (!is_admin()) {
        // Defer non-critical JavaScript for better performance
        add_filter('script_loader_tag', function($tag, $handle) {
            $defer_scripts = array('nexflo-main', 'nexflo-advanced-terminal');
            if (in_array($handle, $defer_scripts)) {
                return str_replace(' src', ' defer src', $tag);
            }
            return $tag;
        }, 10, 2);

        // Optimize CSS loading
        add_filter('style_loader_tag', function($tag, $handle) {
            if ($handle === 'nexflo-mcp-openai-style') {
                // Add media attribute for better loading
                return str_replace('<link ', '<link media="all" ', $tag);
            }
            return $tag;
        }, 10, 2);
    }
}
add_action('wp_enqueue_scripts', 'nexflo_optimize_assets', 999);

// Performance monitoring and metrics collection
function nexflo_performance_monitor() {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $start_time = microtime(true);
        $start_memory = memory_get_usage();

        add_action('wp_footer', function() use ($start_time, $start_memory) {
            $end_time = microtime(true);
            $end_memory = memory_get_usage();

            $execution_time = round(($end_time - $start_time) * 1000, 2);
            $memory_usage = round(($end_memory - $start_memory) / 1024 / 1024, 2);
            $query_count = get_num_queries();

            echo "<!-- Performance Metrics: {$execution_time}ms, Memory: {$memory_usage}MB, Queries: {$query_count} -->";
        });
    }
}
add_action('init', 'nexflo_performance_monitor');

/**
 * Advanced SEO Optimization with Dynamic Content
 */
function nexflo_seo_meta() {
    global $post;

    // Dynamic meta descriptions based on page type
    $meta_description = nexflo_get_dynamic_meta_description();
    $meta_keywords = nexflo_get_dynamic_keywords();
    $og_title = nexflo_get_dynamic_og_title();
    $og_description = nexflo_get_dynamic_og_description();

    // Essential meta tags
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
    echo '<meta name="keywords" content="' . esc_attr($meta_keywords) . '">' . "\n";
    echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";

    // Open Graph optimization
    echo '<meta property="og:type" content="' . (is_single() ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($og_description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url(get_canonical_url()) . '">' . "\n";
    echo '<meta property="og:site_name" content="Nexflo">' . "\n";
    echo '<meta property="og:locale" content="en_US">' . "\n";

    // Dynamic OG image
    $og_image = nexflo_get_dynamic_og_image();
    echo '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";
    echo '<meta property="og:image:width" content="1200">' . "\n";
    echo '<meta property="og:image:height" content="630">' . "\n";
    echo '<meta property="og:image:alt" content="' . esc_attr($og_title) . '">' . "\n";

    // Twitter Card optimization
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:site" content="@nexflo_ai">' . "\n";
    echo '<meta name="twitter:creator" content="@alexlaplante">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($og_description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($og_image) . '">' . "\n";

    // Article-specific meta tags
    if (is_single()) {
        echo '<meta property="article:author" content="Alexander LaPlante">' . "\n";
        echo '<meta property="article:published_time" content="' . get_the_date('c') . '">' . "\n";
        echo '<meta property="article:modified_time" content="' . get_the_modified_date('c') . '">' . "\n";
        echo '<meta property="article:section" content="' . nexflo_get_primary_category() . '">' . "\n";

        // Article tags
        $tags = get_the_tags();
        if ($tags) {
            foreach ($tags as $tag) {
                echo '<meta property="article:tag" content="' . esc_attr($tag->name) . '">' . "\n";
            }
        }
    }

    // Canonical URL
    echo '<link rel="canonical" href="' . esc_url(get_canonical_url()) . '">' . "\n";

    // Preconnect to external domains for performance
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://api.openai.com">' . "\n";
    echo '<link rel="dns-prefetch" href="//www.google-analytics.com">' . "\n";
}
add_action('wp_head', 'nexflo_seo_meta', 1);

// Helper functions for dynamic SEO content
function nexflo_get_dynamic_meta_description() {
    if (is_front_page()) {
        return 'Nexflo designs AI-powered systems of agents that replace bloated marketing teams. Lower ad spend, boost installs, and scale with data + automation (DaaS & SaaS).';
    } elseif (is_page('about')) {
        return 'Meet Alexander LaPlante, Fractional CMO & Agent Systems Architect. Learn how Nexflo replaces marketing departments with AI-powered agent systems.';
    } elseif (is_page('solutions')) {
        return 'Discover Nexflo\'s AI-powered agent systems for contractors. Reduce ad spend by 40-50%, achieve 61%+ close rates, and scale like a 35-person team overnight.';
    } elseif (is_page('contact')) {
        return 'Ready to scale with AI agent systems? Contact Nexflo for a custom demo. Perfect for contractors earning $500K-$7.5M annually.';
    } elseif (is_single()) {
        global $post;
        return wp_trim_words(strip_tags($post->post_content), 25, '...');
    }

    return 'Nexflo: The Agent Systems Company. Replace headcount with AI-powered automation that delivers results.';
}

function nexflo_get_dynamic_keywords() {
    $base_keywords = 'AI agent systems, fractional CMO, contractor marketing, automation, data pipelines, lead generation';

    if (is_page('about')) {
        return $base_keywords . ', Alexander LaPlante, marketing consultant, agent systems architect';
    } elseif (is_page('solutions')) {
        return $base_keywords . ', marketing automation, CRM integration, lead scoring, conversion optimization';
    } elseif (is_page('contact')) {
        return $base_keywords . ', demo, consultation, contractor growth, marketing strategy';
    }

    return $base_keywords;
}

function nexflo_get_dynamic_og_title() {
    if (is_front_page()) {
        return 'Nexflo — Fractional CMO | AI-Powered Agent Systems for Contractors';
    } elseif (is_page('about')) {
        return 'About Alexander LaPlante | Fractional CMO & Agent Systems Architect';
    } elseif (is_page('solutions')) {
        return 'AI Agent Systems for Contractors | Nexflo Solutions';
    } elseif (is_page('contact')) {
        return 'Contact Nexflo | Get Your Custom Agent System Demo';
    } elseif (is_single()) {
        return get_the_title() . ' | Nexflo';
    }

    return get_the_title() . ' | Nexflo';
}

function nexflo_get_dynamic_og_description() {
    return nexflo_get_dynamic_meta_description();
}

function nexflo_get_dynamic_og_image() {
    if (is_single() && has_post_thumbnail()) {
        return get_the_post_thumbnail_url(null, 'large');
    }

    // Default OG image
    return get_template_directory_uri() . '/assets/images/nexflo-og.jpg';
}

function nexflo_get_primary_category() {
    $categories = get_the_category();
    return $categories ? $categories[0]->name : 'General';
}

function get_canonical_url() {
    if (is_front_page()) {
        return home_url('/');
    } elseif (is_singular()) {
        return get_permalink();
    } elseif (is_category()) {
        return get_category_link(get_queried_object_id());
    } elseif (is_tag()) {
        return get_tag_link(get_queried_object_id());
    } elseif (is_author()) {
        return get_author_posts_url(get_queried_object_id());
    }

    return get_pagenum_link(get_query_var('paged') ? get_query_var('paged') : 1);
}

/**
 * Add Schema Markup for Organization
 */
function nexflo_schema_markup() {
    if (is_front_page()) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Nexflo',
            'url' => 'https://nexflo.ai',
            'logo' => get_template_directory_uri() . '/assets/images/nexflo-logo.png',
            'description' => 'Nexflo designs AI-powered systems of agents that replace bloated marketing departments for contractors and service providers.',
            'founder' => array(
                '@type' => 'Person',
                'name' => 'Alexander LaPlante',
                'jobTitle' => 'Fractional CMO & Agent Systems Architect'
            ),
            'sameAs' => array(
                // Add social media URLs here
            )
        );
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'nexflo_schema_markup');

/**
 * Custom Post Types
 */
function nexflo_custom_post_types() {
    // Case Studies Post Type
    register_post_type('case_studies', array(
        'labels' => array(
            'name' => 'Case Studies',
            'singular_name' => 'Case Study',
            'add_new' => 'Add New Case Study',
            'add_new_item' => 'Add New Case Study',
            'edit_item' => 'Edit Case Study',
            'new_item' => 'New Case Study',
            'view_item' => 'View Case Study',
            'search_items' => 'Search Case Studies',
            'not_found' => 'No case studies found',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-chart-line',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'case-studies'),
    ));
    
    // Services Post Type
    register_post_type('services', array(
        'labels' => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new' => 'Add New Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service',
            'new_item' => 'New Service',
            'view_item' => 'View Service',
            'search_items' => 'Search Services',
            'not_found' => 'No services found',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-admin-tools',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'services'),
    ));
}
add_action('init', 'nexflo_custom_post_types');

/**
 * Widget Areas
 */
function nexflo_widgets_init() {
    register_sidebar(array(
        'name' => 'Footer Widget Area 1',
        'id' => 'footer-1',
        'description' => 'Widget area for footer column 1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => 'Footer Widget Area 2',
        'id' => 'footer-2',
        'description' => 'Widget area for footer column 2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => 'Footer Widget Area 3',
        'id' => 'footer-3',
        'description' => 'Widget area for footer column 3',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'nexflo_widgets_init');

/**
 * Contact Form Handler
 */
function nexflo_handle_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nexflo_nonce'], 'nexflo_contact_form')) {
        wp_die('Security check failed');
    }
    
    // Sanitize form data
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $company = sanitize_text_field($_POST['company']);
    $revenue = sanitize_text_field($_POST['revenue']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Email configuration
    $to = get_option('admin_email');
    $subject = 'New Contact Form Submission from ' . $name;
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $name . ' <' . $email . '>',
        'Reply-To: ' . $email
    );
    
    // Email body
    $body = '<h2>New Contact Form Submission</h2>';
    $body .= '<p><strong>Name:</strong> ' . $name . '</p>';
    $body .= '<p><strong>Email:</strong> ' . $email . '</p>';
    $body .= '<p><strong>Company:</strong> ' . $company . '</p>';
    $body .= '<p><strong>Annual Revenue:</strong> ' . $revenue . '</p>';
    $body .= '<p><strong>Message:</strong></p>';
    $body .= '<p>' . nl2br($message) . '</p>';
    
    // Send email
    $sent = wp_mail($to, $subject, $body, $headers);
    
    if ($sent) {
        wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
    } else {
        wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
    }
    exit;
}
add_action('wp_ajax_nexflo_contact_form', 'nexflo_handle_contact_form');
add_action('wp_ajax_nopriv_nexflo_contact_form', 'nexflo_handle_contact_form');

/**
 * Performance Metrics Functions
 */
function nexflo_get_performance_metrics() {
    return array(
        'close_rate' => array(
            'value' => '61%+',
            'label' => 'Close Rate',
            'description' => 'Track record'
        ),
        'retention' => array(
            'value' => '82%',
            'label' => 'Retention',
            'description' => 'Client satisfaction'
        ),
        'speed_to_lead' => array(
            'value' => '<60s',
            'label' => 'Speed-to-Lead',
            'description' => 'SLA guarantee'
        ),
        'ad_spend_reduction' => array(
            'value' => '40-50%',
            'label' => 'Ad Spend ↓',
            'description' => 'With data agents'
        ),
        'installs_month' => array(
            'value' => '115-165',
            'label' => 'Installs/Month',
            'description' => 'Market projection'
        ),
        'net_margin' => array(
            'value' => '~40%',
            'label' => 'Net Margin',
            'description' => 'vs ~30% baseline'
        )
    );
}

/**
 * Terminal Commands Function
 */
function nexflo_get_terminal_commands() {
    return array(
        array(
            'command' => 'whoami',
            'output' => 'Alexander LaPlante — Fractional CMO & Agent Systems Architect'
        ),
        array(
            'command' => 'about',
            'output' => 'I design full-stack systems of agents that replace bloated marketing departments.\nFrom contractors to medspas, I build engines that sync data, automation, and AI into predictable growth.'
        ),
        array(
            'command' => 'business',
            'output' => 'Nexflo delivers AI-powered automation + behavioral data pipelines (DaaS + SaaS).\nFocus: lowering ad spend, boosting installs, and deploying agent systems that scale like a 35-person team overnight.'
        ),
        array(
            'command' => 'stats',
            'output' => 'Ad Spend ↓ 40–50% (target with data agents)\nInstalls/Month: 115–165 (projection by market)\nNet Margin: ~40% (vs ~30% baseline)\nClose Rate: 61%+ (track record)\nRetention: 82% (track record)\nSpeed-to-Lead: <60s (SLA)\nNo-Show Reduction: 20–35% (with automation)\nD2D Throughput: 12 reps × 50–70 doors/day'
        ),
        array(
            'command' => 'demo',
            'output' => 'Type "demo" or press / to see how agent systems can scale your installs.'
        )
    );
}

/**
 * Customize Login Page
 */
function nexflo_custom_login_logo() {
    echo '<style type="text/css">
        .login h1 a {
            background-image: url(' . get_template_directory_uri() . '/assets/images/nexflo-logo.png);
            background-size: contain;
            width: 200px;
            height: 80px;
        }
    </style>';
}
add_action('login_head', 'nexflo_custom_login_logo');

/**
 * Remove WordPress version from head for security
 */
remove_action('wp_head', 'wp_generator');

/**
 * Clean up WordPress head
 */
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

/**
 * Add robots.txt content
 */
function nexflo_robots_txt() {
    return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: https://nexflo.ai/sitemap_index.xml";
}
add_filter('robots_txt', 'nexflo_robots_txt');

?>
