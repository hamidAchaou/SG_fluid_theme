<?php
defined('ABSPATH') || exit;

function sg_fluide_customize_register($wp_customize): void
{
    $wp_customize->add_section('sg_fluide_contact', [
        'title' => __('Contact Info', 'sg-fluide'),
    ]);

    $fields = [
        'phone'    => DEFAULT_PHONE,
        'email'    => DEFAULT_EMAIL,
        'whatsapp' => DEFAULT_WHATSAPP,
    ];

    foreach ($fields as $key => $default) {
        $wp_customize->add_setting("sg_fluide_$key", [
            'default' => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ]);

        $wp_customize->add_control("sg_fluide_$key", [
            'label'   => ucfirst($key),
            'section' => 'sg_fluide_contact',
            'type'    => 'text',
        ]);
    }
}

add_action('customize_register', 'sg_fluide_customize_register');