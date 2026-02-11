<?php
defined('ABSPATH') || exit;

function sg_fluide_setup(): void
{
    load_theme_textdomain(
        THEME_TEXT_DOMAIN,
        THEME_DIR . '/languages'
    );

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');

    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 180,
        'flex-width'  => true,
        'flex-height' => true,
    ]);

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'gallery',
        'caption',
        'script',
        'style',
    ]);

    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
}

add_action('after_setup_theme', 'sg_fluide_setup');