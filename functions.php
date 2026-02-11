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
    // ============ STYLES ============
    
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
    
    // CRITICAL: Tailwind CSS - This is what's missing in your first image!
    wp_enqueue_script(
        'tailwind-css',
        'https://cdn.tailwindcss.com',
        array(),
        '3.4.1',
        false // Load in head for critical styles
    );
    
    // Custom Tailwind Config
    wp_add_inline_script('tailwind-css', '
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#0056b3",
                        secondary: "#28a745",
                        accent: "#ff6b35",
                        dark: "#1a365d",
                        graytext: "#4a5568",
                        light: "#f7fafc",
                    },
                    fontFamily: {
                        heading: ["Poppins", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                    },
                    animation: {
                        fadeIn: "fadeIn 1.2s ease-in-out",
                        slideUp: "slideUp 0.8s ease-out",
                        pulseGlow: "pulseGlow 2s infinite",
                        float: "float 3s ease-in-out infinite",
                    },
                    keyframes: {
                        fadeIn: {
                            "0%": { opacity: "0" },
                            "100%": { opacity: "1" },
                        },
                        slideUp: {
                            "0%": { transform: "translateY(30px)", opacity: "0" },
                            "100%": { transform: "translateY(0)", opacity: "1" },
                        },
                        pulseGlow: {
                            "0%, 100%": { boxShadow: "0 0 0 0 rgba(0, 86, 179, 0.4)" },
                            "50%": { boxShadow: "0 0 20px 10px rgba(0, 86, 179, 0)" },
                        },
                        float: {
                            "0%, 100%": { transform: "translateY(0)" },
                            "50%": { transform: "translateY(-10px)" },
                        },
                    },
                    boxShadow: {
                        magical: "0 10px 30px -10px rgba(0, 86, 179, 0.5)",
                        card: "0 4px 20px rgba(0, 0, 0, 0.1)",
                        deep: "0 20px 50px -15px rgba(0, 0, 0, 0.2)",
                    },
                },
            },
        };
    ');
    
    // Main stylesheet (your compiled CSS)
    $css_file = get_template_directory() . '/assets/css/output.css';
    if (file_exists($css_file)) {
        wp_enqueue_style(
            'sg-fluide-style',
            get_template_directory_uri() . '/assets/css/output.css',
            array(),
            filemtime($css_file)
        );
    }
    
    // Main theme stylesheet (style.css)
    wp_enqueue_style(
        'sg-fluide-main-style',
        get_stylesheet_uri(),
        array('sg-fluide-style'),
        wp_get_theme()->get('Version')
    );
    
    // ============ SCRIPTS ============
    
    // Custom slider script
    wp_enqueue_script(
        'sg-fluide-slider',
        get_template_directory_uri() . '/assets/js/slider.js',
        array(), // No dependencies
        '1.0.1',
        true // Load in footer
    );
    
    // Custom CSS for animations that might not be in Tailwind
    wp_add_inline_style('sg-fluide-main-style', '
        body {
            background: linear-gradient(to bottom, #f8fafc, #e0f2fe);
            font-family: "Inter", sans-serif;
            color: #4a5568;
        }
        
        .hero-bg {
            background: linear-gradient(135deg, #0056b3, #28a745);
            clip-path: polygon(0 0, 100% 0, 100% 80%, 0 100%);
        }
        
        .animate-slideUp {
            animation: slideUp 0.8s ease-out;
        }
        
        .delay-300 {
            animation-delay: 300ms;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        #after-container {
            clip-path: polygon(0 0, 50% 0, 50% 100%, 0 100%);
            will-change: clip-path;
            transition: clip-path 0.05s cubic-bezier(0.2, 0, 0.2, 1);
        }
        
        .slider-handle {
            z-index: 30;
            will-change: left;
            transition: left 0.05s cubic-bezier(0.2, 0, 0.2, 1);
        }
        
        .slider-handle:focus {
            outline: 2px solid rgba(255, 255, 255, 0.6);
            outline-offset: 4px;
            border-radius: 9999px;
        }
        
        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-15deg); }
            75% { transform: rotate(15deg); }
        }
        
        .slider-handle:hover .fa-arrows-left-right {
            animation: wiggle 0.5s ease-in-out;
        }
    ');
}
add_action('wp_enqueue_scripts', 'sg_fluide_scripts');

/**
 * Add preconnect for external resources
 */
function sg_fluide_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = 'https://cdn.tailwindcss.com';
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = 'https://fonts.gstatic.com';
        $urls[] = 'https://cdnjs.cloudflare.com';
    }
    return $urls;
}
add_filter('wp_resource_hints', 'sg_fluide_resource_hints', 10, 2);

/**
 * Enqueue slider script specifically
 */
function sg_fluide_slider_script() {
    // Only enqueue on pages that need it
    if (is_front_page() || is_page_template('template-parts/hero-section.php')) {
        wp_enqueue_script(
            'sg-fluide-slider',
            get_template_directory_uri() . '/assets/js/slider.js',
            array(), // No dependencies
            '1.0.0',
            true // Load in footer
        );
        
        // Add inline script to initialize slider
        wp_add_inline_script('sg-fluide-slider', '
            document.addEventListener("DOMContentLoaded", function() {
                if (typeof ImageSlider !== "undefined") {
                    new ImageSlider();
                }
            });
        ');
    }
}
add_action('wp_enqueue_scripts', 'sg_fluide_slider_script');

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