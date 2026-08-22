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
        'header-menu' => __('Menu principal', 'coudamy2026'), 
    ]);
}

function coudamy_customize_register($wp_customize) {

    $wp_customize->add_section('header_images', [
        'title'    => __('Images du header', 'coudamy2026'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('img_header_right', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'img_header_right',
            [
                'label'    => __('Image Strange Rituals', 'coudamy2026'),
                'section'  => 'header_images',
                'settings' => 'img_header_right',
            ]
        )
    );
}

add_action('customize_register', 'coudamy_customize_register');

function coudamy_2026_enqueue_assets()
{
    $manifest_path = get_template_directory() . '/dist/.vite/manifest.json';

    if (!file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode(
        file_get_contents($manifest_path),
        true
    );

    if (
        !is_array($manifest) ||
        empty($manifest['assets/js/main.js'])
    ) {
        return;
    }

    $entry = $manifest['assets/js/main.js'];

    if (!empty($entry['css'])) {
        foreach ($entry['css'] as $index => $css_file) {
            wp_enqueue_style(
                'coudamy-2026-style-' . $index,
                get_template_directory_uri() . '/dist/' . $css_file,
                [],
                null
            );
        }
    }

    if (!empty($entry['file'])) {
        wp_enqueue_script(
            'coudamy-2026-main',
            get_template_directory_uri() . '/dist/' . $entry['file'],
            [],
            null,
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'coudamy_2026_enqueue_assets');