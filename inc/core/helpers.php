<?php
defined('ABSPATH') || exit;

function sg_fluide_get_option(string $key, string $default = ''): string
{
    return get_theme_mod($key, $default);
}