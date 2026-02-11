<?php
/**
 * Helper Functions
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Get theme option with default fallback
 */
if (!function_exists('sg_fluide_get_option')) {
    function sg_fluide_get_option($option_name, $default = '') {
        return get_theme_mod($option_name, $default);
    }
}

/**
 * Get contact information
 */
if (!function_exists('sg_fluide_get_contact_info')) {
    function sg_fluide_get_contact_info() {
        return array(
            'phone'    => sg_fluide_get_option('sg_fluide_phone', DEFAULT_PHONE),
            'email'    => sg_fluide_get_option('sg_fluide_email', DEFAULT_EMAIL),
            'address'  => sg_fluide_get_option('sg_fluide_address', DEFAULT_ADDRESS),
            'whatsapp' => sg_fluide_get_option('sg_fluide_whatsapp', DEFAULT_WHATSAPP),
        );
    }
}

/**
 * Get social media links
 */
if (!function_exists('sg_fluide_get_social_links')) {
    function sg_fluide_get_social_links() {
        $social_links = array();
        foreach (SOCIAL_NETWORKS as $network => $label) {
            $url = sg_fluide_get_option('sg_fluide_' . $network, '');
            if ($url && $url !== '#') {
                $social_links[$network] = $url;
            }
        }
        return $social_links;
    }
}

/**
 * Display breadcrumbs
 */
if (!function_exists('sg_fluide_breadcrumbs')) {
    function sg_fluide_breadcrumbs() {
        if (is_front_page()) return;
        
        echo '<nav class="breadcrumbs text-sm text-graytext mb-6" aria-label="Breadcrumb">';
        echo '<ol class="flex flex-wrap items-center space-x-2">';
        echo '<li><a href="' . esc_url(home_url('/')) . '" class="hover:text-primary">' . __('Accueil', 'sg-fluide') . '</a></li>';
        echo '<li><i class="fa-solid fa-chevron-right text-xs"></i></li>';
        
        if (is_category() || is_single()) {
            $category = get_the_category();
            if ($category) {
                echo '<li><a href="' . esc_url(get_category_link($category[0]->term_id)) . '" class="hover:text-primary">' . esc_html($category[0]->name) . '</a></li>';
                if (is_single()) {
                    echo '<li><i class="fa-solid fa-chevron-right text-xs"></i></li>';
                    echo '<li class="text-dark font-medium">' . get_the_title() . '</li>';
                }
            }
        } elseif (is_page()) {
            echo '<li class="text-dark font-medium">' . get_the_title() . '</li>';
        }
        
        echo '</ol>';
        echo '</nav>';
    }
}