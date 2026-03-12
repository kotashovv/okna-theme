<?php

if (! defined('ABSPATH')) {
    exit;
}

// Подключение класса заявок
require_once get_template_directory() . '/includes/class-okna-leads.php';
require_once get_template_directory() . '/includes/calc-page.php';

function okna_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
}
add_action('after_setup_theme', 'okna_theme_setup');

function okna_theme_enqueue_assets(): void
{
    $theme = wp_get_theme();
    $version = $theme->get('Version') ?: '1.0.0';
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'okna-theme-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'okna-theme-swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        null
    );

    wp_enqueue_style(
        'okna-theme-main',
        $theme_uri . '/css/main.css',
        ['okna-theme-fonts', 'okna-theme-swiper'],
        $version
    );

    wp_enqueue_style(
        'update-css',
        $theme_uri . '/css/update.css',
        [],
        $version
    );

    wp_enqueue_script(
        'okna-theme-swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'okna-theme-main',
        $theme_uri . '/js/main.js',
        ['okna-theme-swiper'],
        $version,
        true
    );
    wp_enqueue_script(
        'app-js',
        $theme_uri . '/js/app.js',
        ['okna-theme-swiper'],
        $version,
        true
    );

    wp_enqueue_script(
        'okna-cta-form',
        $theme_uri . '/js/lead-form.js',
        [],
        $version,
        true
    );

    // Скрипт для отправки заявок калькулятора
    wp_enqueue_script(
        'okna-calc-lead-form',
        $theme_uri . '/js/calc-lead-form.js',
        [],
        $version,
        true
    );

    $lead_form_data = array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('okna_lead_nonce'),
        'success_message' => 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.',
        'error_message' => 'Ошибка отправки. Пожалуйста, попробуйте ещё раз.',
        'fill_required_message' => 'Заполните обязательные поля',
    );

    wp_localize_script('okna-cta-form', 'oknaLead', $lead_form_data);
    wp_localize_script('okna-calc-lead-form', 'oknaLead', $lead_form_data);
}
add_action('wp_enqueue_scripts', 'okna_theme_enqueue_assets');
