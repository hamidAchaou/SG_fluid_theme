<?php
/**
 * SG Fluide Theme Functions
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function sg_fluide_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    
    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 150,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'sg-fluide'),
        'footer'  => __('Footer Menu', 'sg-fluide'),
        'legal'   => __('Legal Menu', 'sg-fluide'),
    ));
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));
}
add_action('after_setup_theme', 'sg_fluide_setup');

/**
 * Enqueue scripts and styles
 */
function sg_fluide_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'sg-fluide-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap',
        array(),
        null
    );
    
    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );
    
    // Main stylesheet
    wp_enqueue_style(
        'sg-fluide-style',
        get_template_directory_uri() . '/assets/css/output.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/output.css')
    );
    
    // Main theme stylesheet (style.css)
    wp_enqueue_style(
        'sg-fluide-main-style',
        get_stylesheet_uri(),
        array('sg-fluide-style'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'sg_fluide_scripts');

/**
 * Customizer settings
 */
function sg_fluide_customize_register($wp_customize) {
    // Contact Information Section
    $wp_customize->add_section('sg_fluide_contact', array(
        'title'    => __('Contact Information', 'sg-fluide'),
        'priority' => 30,
    ));
    
    // Phone
    $wp_customize->add_setting('sg_fluide_phone', array(
        'default'           => '+212 522 31 23 45',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sg_fluide_phone', array(
        'label'   => __('Phone Number', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('sg_fluide_email', array(
        'default'           => 'contact@sgfluide.ma',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('sg_fluide_email', array(
        'label'   => __('Email Address', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('sg_fluide_address', array(
        'default'           => 'Zone Industrielle Sidi Bernoussi<br>Casablanca, Maroc',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('sg_fluide_address', array(
        'label'   => __('Address', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'textarea',
    ));
    
    // WhatsApp
    $wp_customize->add_setting('sg_fluide_whatsapp', array(
        'default'           => '+212 661 23 45 67',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sg_fluide_whatsapp', array(
        'label'   => __('WhatsApp Number', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'text',
    ));
    
    // Social Media Section
    $wp_customize->add_section('sg_fluide_social', array(
        'title'    => __('Social Media', 'sg-fluide'),
        'priority' => 31,
    ));
    
    $social_networks = array('facebook', 'instagram', 'linkedin', 'youtube');
    foreach ($social_networks as $network) {
        $wp_customize->add_setting('sg_fluide_' . $network, array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control('sg_fluide_' . $network, array(
            'label'   => ucfirst($network) . ' URL',
            'section' => 'sg_fluide_social',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'sg_fluide_customize_register');

/**
 * Add custom classes to navigation menu items
 */
function sg_fluide_nav_menu_css_class($classes, $item, $args, $depth) {
    if ($args->theme_location === 'primary') {
        $classes[] = 'text-dark hover:text-primary transition-colors duration-300';
    }
    if ($args->theme_location === 'footer') {
        $classes[] = 'text-gray-400 hover:text-secondary transition-colors flex items-center';
    }
    if ($args->theme_location === 'legal') {
        $classes[] = 'text-gray-400 hover:text-secondary transition-colors text-sm';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'sg_fluide_nav_menu_css_class', 10, 4);