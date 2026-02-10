<?php
/**
 * Theme Configuration
 *
 * @package SG_Fluide
 * @since 1.0.0
 */

if (!defined('ABSPATH')) exit;

/**
 * Theme Constants
 */
define('THEME_NAME', 'SG Fluide');
define('THEME_SLUG', 'sg-fluide');
define('THEME_VERSION', '1.0.0');
define('THEME_TEXT_DOMAIN', 'sg-fluide');

/**
 * Paths
 */
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_INC', THEME_DIR . '/inc');
define('THEME_ASSETS', THEME_URI . '/assets');

/**
 * Theme Colors (used across the theme)
 */
define('COLOR_PRIMARY', '#0056b3');
define('COLOR_SECONDARY', '#28a745');
define('COLOR_ACCENT', '#ff6b35');
define('COLOR_DARK', '#1a365d');
define('COLOR_GRAY_TEXT', '#4a5568');
define('COLOR_LIGHT', '#f7fafc');

/**
 * Social Media Networks
 */
define('SOCIAL_NETWORKS', array(
    'facebook'  => 'Facebook',
    'instagram' => 'Instagram',
    'linkedin'  => 'LinkedIn',
    'youtube'   => 'YouTube',
    'twitter'   => 'Twitter',
));

/**
 * Contact Info Default Values
 */
define('DEFAULT_PHONE', '+212 522 31 23 45');
define('DEFAULT_EMAIL', 'contact@sgfluide.ma');
define('DEFAULT_ADDRESS', 'Zone Industrielle Sidi Bernoussi<br>Casablanca, Maroc');
define('DEFAULT_WHATSAPP', '+212 661 23 45 67');