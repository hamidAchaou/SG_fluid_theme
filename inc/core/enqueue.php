<?php

defined('ABSPATH') || exit;

function sg_fluide_enqueue_assets(): void
{
    /**
     * ==============================
     * Main Tailwind CSS (Compiled)
     * ==============================
     */
    $css_file = THEME_DIR . '/assets/css/output.css';

    wp_enqueue_style(
        'sg-fluide-style',
        THEME_ASSETS . '/css/output.css',
        [],
        file_exists($css_file) ? filemtime($css_file) : THEME_VERSION
    );

    /**
     * ==============================
     * Font Awesome (Icons)
     * ==============================
     */
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        [],
        '6.5.1'
    );

    /**
     * ==============================
     * Front Page Only Assets
     * ==============================
     */
    if (is_front_page()) {

        /**
         * Slider CSS
         */
        wp_enqueue_style(
            'sg-fluide-slider',
            THEME_ASSETS . '/css/slider.css',
            [],
            THEME_VERSION
        );

        /**
         * Slider JS
         */
        wp_enqueue_script(
            'sg-fluide-slider',
            THEME_ASSETS . '/js/slider.js',
            [],
            THEME_VERSION,
            true
        );

        /**
         * Services Section CSS
         */
        wp_enqueue_style(
            'sg-fluide-services',
            THEME_ASSETS . '/css/sections/services.css',
            [],
            THEME_VERSION
        );

        /**
         * About Section CSS
         */
        wp_enqueue_style(
            'sg-fluide-about',
            THEME_ASSETS . '/css/sections/about.css',
            [],
            THEME_VERSION
        );
        
        /**
         * Projects Section CSS
         */
        wp_enqueue_style(
            'sg-fluide-projects',
            THEME_ASSETS . '/css/sections/projects.css',
            [],
            THEME_VERSION
        );
        
        /**
         * contact Section CSS
         */
        wp_enqueue_style(
            'sg-fluide-contact',
            THEME_ASSETS . '/css/sections/contact.css',
            [],
            THEME_VERSION
        );

        /**
         * Services Section JS
         */
        wp_enqueue_script(
            'sg-fluide-services',
            THEME_ASSETS . '/js/sections/services.js',
            [],
            THEME_VERSION,
            true
        );

        /**
         * About Section JS (Optional)
         */
        wp_enqueue_script(
            'sg-fluide-about',
            THEME_ASSETS . '/js/sections/about.js',
            [],
            THEME_VERSION,
            true
        );

        /**
         * Projects Section JS (Optional)
         */
        wp_enqueue_script(
            'sg-fluide-projects',
            THEME_ASSETS . '/js/sections/projects.js',
            [],
            THEME_VERSION,
            true
        );

        /**
         * contact Section JS (Optional)
         */
        wp_enqueue_script(
            'sg-fluide-contact',
            THEME_ASSETS . '/js/sections/contact.js',
            [],
            THEME_VERSION,
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'sg_fluide_enqueue_assets');