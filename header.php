<?php
/**
 * The header for SG Fluide theme
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php if (is_singular() && pings_open()): ?>
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <?php endif; ?>

    <!-- Preconnect to external domains for better performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <?php wp_head(); ?>
</head>

<body <?php body_class('font-body text-graytext antialiased min-h-screen'); ?>>
    <?php wp_body_open(); ?>

    <!-- Skip to content link for accessibility -->
    <a class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-primary focus:text-white focus:rounded"
        href="#main-content">
        <?php esc_html_e('Skip to content', 'sg-fluide'); ?>
    </a>

    <!-- Modern Navigation Header -->
    <header id="main-header"
        class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md shadow-sm" role="banner"
        aria-label="<?php esc_attr_e('Site header', 'sg-fluide'); ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">

                <!-- Logo -->
                <div class="site-branding">
                    <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                    <?php else: ?>
                    <h1 class="font-heading text-2xl md:text-3xl font-bold text-primary m-0">
                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"
                            class="no-underline hover:opacity-80 transition-opacity">
                            <?php bloginfo('name'); ?>
                        </a>
                    </h1>
                    <?php endif; ?>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8" role="navigation"
                    aria-label="<?php esc_attr_e('Main navigation', 'sg-fluide'); ?>">
                    <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'flex items-center space-x-8',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'link_before'    => '<span>',
                    'link_after'     => '</span>',
                ));
                ?>
                </nav>

                <!-- CTA and Mobile Menu Toggle -->
                <div class="flex items-center space-x-4">
                    <a href="#contact"
                        class="hidden md:inline-flex bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition-all shadow-soft font-medium"
                        aria-label="<?php esc_attr_e('Request a quote', 'sg-fluide'); ?>">
                        <?php esc_html_e('Demander un Devis', 'sg-fluide'); ?>
                    </a>

                    <button id="menu-toggle" class="md:hidden focus:outline-none hamburger p-2"
                        aria-label="<?php esc_attr_e('Toggle mobile menu', 'sg-fluide'); ?>" aria-expanded="false"
                        aria-controls="mobile-menu">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white border-t py-4" role="navigation"
                aria-label="<?php esc_attr_e('Mobile navigation', 'sg-fluide'); ?>">
                <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'flex flex-col space-y-4 px-4',
                'container'      => false,
                'fallback_cb'    => false,
                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'link_before'    => '<span>',
                'link_after'     => '</span>',
            ));
            ?>
                <a href="#contact"
                    class="bg-primary text-white px-6 py-3 rounded-lg text-center hover:bg-blue-700 transition-all mobile-nav-link block mx-4 mt-4 font-medium">
                    <?php esc_html_e('Demander un Devis', 'sg-fluide'); ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Wrapper -->
    <main id="main-content" class="site-main" role="main">