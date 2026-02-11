<?php
defined('ABSPATH') || exit;

$core_files = [
    'custom-nav-walker',
    'setup',
    'theme-support',
    'enqueue',
    'nav-menus',
    'helpers',
    'customizer',
];

foreach ($core_files as $file) {
    require_once THEME_INC . "/core/{$file}.php";
}