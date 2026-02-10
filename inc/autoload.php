<?php
/**
 * Theme Autoloader
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Load Core Files - IMPORTANT: Order matters!
 */
$core_files = [
    'custom-nav-walker',  // Load this FIRST before menus
    'setup',              // Theme setup
    'theme-support',      // Theme supports
    'enqueue',            // Scripts and styles
    'helpers',            // Helper functions
    'customizer',         // Theme customizer
    'nav-menus',          // Navigation menus
];

foreach ($core_files as $file) {
    $file_path = THEME_INC . "/core/{$file}.php";
    if (file_exists($file_path)) {
        require_once $file_path;
    } else {
        error_log("SG Fluide Theme Error: Core file not found: {$file_path}");
    }
}

/**
 * Load Feature Modules (Optional)
 */
$features = [
    'services',
    'contact-navigation',
    'performance',
    'security',
    'seo',
    'admin',
];

foreach ($features as $feature) {
    $feature_path = THEME_INC . "/features/{$feature}/index.php";
    if (file_exists($feature_path)) {
        require_once $feature_path;
    }
}

/**
 * Load Template Functions
 */
$template_files = [
    'template-tags',
    'template-functions',
];

foreach ($template_files as $file) {
    $file_path = THEME_INC . "/templates/{$file}.php";
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}