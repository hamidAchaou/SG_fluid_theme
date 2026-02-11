<?php
defined('ABSPATH') || exit;

function sg_fluide_enqueue_assets(): void
{
    /**
     * Main CSS (Tailwind Compiled)
     */
    $css_file = THEME_DIR . '/assets/css/output.css';

    wp_enqueue_style(
        'sg-fluide-style',
        THEME_ASSETS . '/css/output.css',
        [],
        file_exists($css_file) ? filemtime($css_file) : THEME_VERSION
    );

    wp_enqueue_style(
        'sg-fluide-slider',
        THEME_ASSETS . '/css/slider.css',
        [],
        THEME_VERSION
    );
    /**
     * Font Awesome
     */
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        [],
        '6.5.1'
    );

    /**
     * Slider Script (ONLY when needed)
     */
    if (is_front_page()) {
        wp_enqueue_script(
            'sg-fluide-slider',
            THEME_ASSETS . '/js/slider.js',
            [],
            THEME_VERSION,
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'sg_fluide_enqueue_assets');