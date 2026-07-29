<?php

if (!defined('ABSPATH')) {
    exit;
}

function coudamy_2026_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => 'Navigation principale',
    ]);
}

add_action('after_setup_theme', 'coudamy_2026_setup');