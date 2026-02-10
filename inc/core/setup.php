<?php
/**
 * Theme Setup Functions
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Theme Setup
 */
function sg_fluide_setup() {
    // Make theme available for translation
    load_theme_textdomain(THEME_TEXT_DOMAIN, THEME_DIR . '/languages');

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    
    // Set default thumbnail size
    set_post_thumbnail_size(800, 600, true);
    
    // Add additional image sizes
    add_image_size('sg-fluide-hero', 1920, 1080, true);
    add_image_size('sg-fluide-card', 600, 400, true);
    add_image_size('sg-fluide-thumbnail', 300, 300, true);

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 150,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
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
        'navigation-widgets',
    ));

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for wide and full alignment
    add_theme_support('align-wide');

    // Set content width
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'sg_fluide_setup');

/**
 * Set the content width in pixels
 */
function sg_fluide_content_width() {
    $GLOBALS['content_width'] = apply_filters('sg_fluide_content_width', 1200);
}
add_action('after_setup_theme', 'sg_fluide_content_width', 0);