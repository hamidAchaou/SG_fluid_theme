<?php
/**
 * Theme Support Functions
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Register widget areas
 */
function sg_fluide_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'sg-fluide'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'sg-fluide'),
        'before_widget' => '<section id="%1$s" class="widget %2$s mb-8 bg-white p-6 rounded-lg shadow-card">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title font-heading text-xl font-bold text-dark mb-4">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 1', 'sg-fluide'),
        'id'            => 'footer-1',
        'description'   => __('Footer widget area 1', 'sg-fluide'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-heading text-lg font-bold text-white mb-6">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 2', 'sg-fluide'),
        'id'            => 'footer-2',
        'description'   => __('Footer widget area 2', 'sg-fluide'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-heading text-lg font-bold text-white mb-6">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 3', 'sg-fluide'),
        'id'            => 'footer-3',
        'description'   => __('Footer widget area 3', 'sg-fluide'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-heading text-lg font-bold text-white mb-6">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 4', 'sg-fluide'),
        'id'            => 'footer-4',
        'description'   => __('Footer widget area 4', 'sg-fluide'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-heading text-lg font-bold text-white mb-6">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'sg_fluide_widgets_init');