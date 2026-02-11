<?php
defined('ABSPATH') || exit;

/**
 * Theme Constants
 */
define('THEME_VERSION', wp_get_theme()->get('Version'));
define('THEME_TEXT_DOMAIN', 'sg-fluide');

/**
 * Paths
 */
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_INC', THEME_DIR . '/inc');
define('THEME_ASSETS', THEME_URI . '/assets');

/**
 * Defaults
 */
define('DEFAULT_PHONE', '+212 522 31 23 45');
define('DEFAULT_EMAIL', 'contact@sgfluide.ma');
define('DEFAULT_ADDRESS', 'Casablanca, Maroc');
define('DEFAULT_WHATSAPP', '+212 661 23 45 67');

/**
 * Social Networks
 */
const SOCIAL_NETWORKS = [
    'facebook'  => 'Facebook',
    'instagram' => 'Instagram',
    'linkedin'  => 'LinkedIn',
    'youtube'   => 'YouTube',
];