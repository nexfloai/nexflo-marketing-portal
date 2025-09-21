<?php
/**
 * Header template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#24292f">
    
    <?php if (is_front_page()): ?>
    <!-- SEO Meta Tags for Homepage -->
    <title>Nexflo — Fractional CMO | AI-Powered Agent Systems for Contractors</title>
    <meta name="description" content="Nexflo designs AI-powered systems of agents that replace bloated marketing teams. Lower ad spend, boost installs, and scale with data + automation (DaaS & SaaS).">
    <meta name="keywords" content="AI agent systems, fractional CMO, contractor marketing, automation, data pipelines, lead generation, DaaS, SaaS">
    
    <!-- Hidden SEO Elements -->
    <h1 class="sr-only">Nexflo — Fractional CMO building AI-powered agent systems for contractors ($500K–$7.5M)</h1>
    <h2 class="sr-only">Reduce ad spend, boost installs, and scale with data + automation (DaaS & SaaS)</h2>
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Nexflo — Fractional CMO | AI-Powered Agent Systems for Contractors">
    <meta property="og:description" content="Replace headcount with agent systems. Lower ad spend, boost installs, and scale with data + automation.">
    <meta property="og:url" content="https://nexflo.ai/">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/nexflo-og.jpg">
    <meta property="og:site_name" content="Nexflo">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nexflo — Fractional CMO | AI-Powered Agent Systems">
    <meta name="twitter:description" content="Replace headcount with agent systems. Lower ad spend, boost installs, and scale with data + automation.">
    <meta name="twitter:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/nexflo-og.jpg">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Nexflo",
        "url": "https://nexflo.ai",
        "logo": "<?php echo get_template_directory_uri(); ?>/assets/images/nexflo-logo.png",
        "description": "Nexflo designs AI-powered systems of agents that replace bloated marketing departments for contractors and service providers.",
        "founder": {
            "@type": "Person",
            "name": "Alexander LaPlante",
            "jobTitle": "Fractional CMO & Agent Systems Architect"
        },
        "sameAs": [
            "https://nexflo.ai"
        ],
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "US"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "customer service",
            "url": "https://nexflo.ai/contact"
        }
    }
    </script>
    <?php endif; ?>
    
    <!-- Preload key resources -->
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/style-mcp-openai.css" as="style">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/js/advanced-terminal.js" as="script">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.ico">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/apple-touch-icon.png">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container">
        <div class="header-content">
            <!-- Site Logo -->
            <a href="<?php echo home_url('/'); ?>" class="site-logo" rel="home">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <strong>nexflo</strong>
                <?php endif; ?>
            </a>

            <!-- Main Navigation -->
            <nav class="main-navigation" role="navigation" aria-label="Primary navigation">
                <?php if (has_nav_menu('primary')): ?>
                    <?php wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class' => 'main-nav',
                        'container' => false,
                        'fallback_cb' => false,
                    )); ?>
                <?php else: ?>
                    <!-- Default menu items with OpenAI-style navigation -->
                    <ul class="main-nav">
                        <li><a href="<?php echo home_url('/'); ?>" <?php if (is_front_page()) echo 'class="current"'; ?>>Home</a></li>
                        <li><a href="<?php echo home_url('/about'); ?>" <?php if (is_page('about')) echo 'class="current"'; ?>>About</a></li>
                        <li><a href="<?php echo home_url('/solutions'); ?>" <?php if (is_page('solutions')) echo 'class="current"'; ?>>Solutions</a></li>
                        <li><a href="<?php echo home_url('/case-studies'); ?>" <?php if (is_post_type_archive('case_studies')) echo 'class="current"'; ?>>Case Studies</a></li>
                        <li><a href="<?php echo home_url('/blog'); ?>" <?php if (is_home() || is_category() || is_single()) echo 'class="current"'; ?>>Blog</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary <?php if (is_page('contact')) echo 'current'; ?>">Get Started</a></li>
                    </ul>
                <?php endif; ?>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" aria-label="Toggle mobile menu" style="display: none;">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<main id="main" class="site-main" role="main">
