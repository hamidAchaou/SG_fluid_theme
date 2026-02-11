<?php
defined('ABSPATH') || exit;

function sg_fluide_register_menus(): void
{
    register_nav_menus([
        'primary' => __('Primary Menu', 'sg-fluide'),
        'footer'  => __('Footer Menu', 'sg-fluide'),
    ]);
}

add_action('after_setup_theme', 'sg_fluide_register_menus');