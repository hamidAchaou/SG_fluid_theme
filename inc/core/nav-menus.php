<?php
/**
 * Navigation Menus
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Register navigation menus
 */
function sg_fluide_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'sg-fluide'),
        'footer'  => __('Footer Menu', 'sg-fluide'),
        'legal'   => __('Legal Menu', 'sg-fluide'),
    ));
}
add_action('after_setup_theme', 'sg_fluide_register_menus');

/**
 * Add custom classes to navigation menu items
 */
function sg_fluide_nav_menu_css_class($classes, $item, $args, $depth) {
    if (isset($args->theme_location)) {
        switch ($args->theme_location) {
            case 'primary':
                $classes[] = 'text-dark hover:text-primary transition-colors duration-300';
                break;
            case 'footer':
                $classes[] = 'text-gray-400 hover:text-secondary transition-colors flex items-center';
                $classes[] = 'before:content-[""] before:inline-block before:w-1 before:h-1 before:bg-accent before:rounded-full before:mr-2';
                break;
            case 'legal':
                $classes[] = 'text-gray-400 hover:text-secondary transition-colors text-sm';
                break;
        }
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'sg_fluide_nav_menu_css_class', 10, 4);