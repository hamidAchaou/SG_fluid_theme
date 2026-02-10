<?php
/**
 * Enqueue Scripts and Styles
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Enqueue scripts and styles
 */
function sg_fluide_scripts() {
    // Google Fonts - Preconnect for performance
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
    
    // Tailwind CSS Output (compiled)
    $tailwind_file = THEME_DIR . '/assets/css/output.css';
    wp_enqueue_style(
        'sg-fluide-tailwind',
        THEME_ASSETS . '/css/output.css',
        array(),
        file_exists($tailwind_file) ? filemtime($tailwind_file) : THEME_VERSION
    );
    
    // Main theme stylesheet (style.css)
    wp_enqueue_style(
        'sg-fluide-style',
        get_stylesheet_uri(),
        array('sg-fluide-tailwind'),
        THEME_VERSION
    );
    
    // Main theme JavaScript
    $main_js_file = THEME_DIR . '/assets/js/main.js';
    if (file_exists($main_js_file)) {
        wp_enqueue_script(
            'sg-fluide-main',
            THEME_ASSETS . '/js/main.js',
            array(),
            filemtime($main_js_file),
            true
        );
    }
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'sg_fluide_scripts');

/**
 * Add preconnect for external resources
 */
function sg_fluide_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://cdnjs.cloudflare.com',
            'crossorigin',
        );
    }
    return $urls;
}
add_filter('wp_resource_hints', 'sg_fluide_resource_hints', 10, 2);