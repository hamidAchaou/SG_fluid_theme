<?php
/**
 * Theme Customizer
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Customizer settings
 */
function sg_fluide_customize_register($wp_customize) {
    
    // ===== Contact Information Section =====
    $wp_customize->add_section('sg_fluide_contact', array(
        'title'    => __('Contact Information', 'sg-fluide'),
        'priority' => 30,
    ));
    
    // Phone
    $wp_customize->add_setting('sg_fluide_phone', array(
        'default'           => DEFAULT_PHONE,
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('sg_fluide_phone', array(
        'label'   => __('Phone Number', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('sg_fluide_email', array(
        'default'           => DEFAULT_EMAIL,
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('sg_fluide_email', array(
        'label'   => __('Email Address', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('sg_fluide_address', array(
        'default'           => DEFAULT_ADDRESS,
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('sg_fluide_address', array(
        'label'   => __('Address', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'textarea',
    ));
    
    // WhatsApp
    $wp_customize->add_setting('sg_fluide_whatsapp', array(
        'default'           => DEFAULT_WHATSAPP,
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('sg_fluide_whatsapp', array(
        'label'   => __('WhatsApp Number', 'sg-fluide'),
        'section' => 'sg_fluide_contact',
        'type'    => 'text',
    ));
    
    // ===== Social Media Section =====
    $wp_customize->add_section('sg_fluide_social', array(
        'title'    => __('Social Media', 'sg-fluide'),
        'priority' => 31,
    ));
    
    foreach (SOCIAL_NETWORKS as $network => $label) {
        $wp_customize->add_setting('sg_fluide_' . $network, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('sg_fluide_' . $network, array(
            'label'       => $label . ' ' . __('URL', 'sg-fluide'),
            'section'     => 'sg_fluide_social',
            'type'        => 'url',
            'description' => sprintf(__('Enter your %s profile URL', 'sg-fluide'), $label),
        ));
    }
    
    // ===== Display Options Section =====
    $wp_customize->add_section('sg_fluide_display', array(
        'title'    => __('Display Options', 'sg-fluide'),
        'priority' => 32,
    ));
    
    // Show Certifications
    $wp_customize->add_setting('sg_fluide_show_certifications', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('sg_fluide_show_certifications', array(
        'label'   => __('Show Certification Badges', 'sg-fluide'),
        'section' => 'sg_fluide_display',
        'type'    => 'checkbox',
    ));
}
add_action('customize_register', 'sg_fluide_customize_register');