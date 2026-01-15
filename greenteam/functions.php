<?php
if (!defined('ABSPATH')) exit;

// Configuration du thème
function greentech_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 100, 'width' => 400, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    register_nav_menus(array('primary' => 'Menu Principal', 'footer' => 'Menu Footer'));
}
add_action('after_setup_theme', 'greentech_theme_setup');

// Styles
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('greentech-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
});

// Widgets
add_action('widgets_init', function() {
    foreach ([
        ['Sidebar Principale', 'sidebar-1', 'h3'],
        ['Widget Projets', 'projects-widget', 'h3'],
        ['Footer', 'footer-1', 'h4']
    ] as $s) {
        register_sidebar([
            'name' => $s[0],
            'id' => $s[1],
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => "<{$s[2]} class='widget-title'>",
            'after_title' => "</{$s[2]}>"
        ]);
    }
});

// Filtres
add_filter('excerpt_length', fn() => 30);
add_filter('excerpt_more', fn() => '...');
add_filter('body_class', fn($c) => !is_singular() ? array_merge($c, ['hfeed']) : $c);
add_filter('widget_text', 'do_shortcode');

// Bandeau promotionnel
add_action('after_header', function() {
    if ($text = get_theme_mod('promo_banner_text')) echo esc_html($text);
});

// Customizer
add_action('customize_register', function($wp_customize) {
    // Bandeau promotionnel
    $wp_customize->add_section('greentech_promo_section', ['title' => 'Bandeau Promotionnel', 'priority' => 30]);
    $wp_customize->add_setting('promo_banner_text', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('promo_banner_text', ['label' => 'Texte du bandeau', 'section' => 'greentech_promo_section', 'type' => 'text']);
    
    // Section Hero
    $wp_customize->add_section('greentech_hero_section', ['title' => 'Section Hero', 'priority' => 31]);
    
    $hero = [
        ['hero_title', 'Titre Hero', 'text', "L'énergie verte pour votre entreprise"],
        ['hero_subtitle', 'Sous-titre Hero', 'textarea', 'Réduisez vos coûts énergétiques de 40% avec nos solutions écologiques sur-mesure'],
        ['hero_cta_text', 'Texte du bouton CTA', 'text', 'Demander un devis gratuit']
    ];
    
    foreach ($hero as $h) {
        $sanitize = $h[2] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field';
        $wp_customize->add_setting($h[0], ['default' => $h[3], 'sanitize_callback' => $sanitize]);
        $wp_customize->add_control($h[0], ['label' => $h[1], 'section' => 'greentech_hero_section', 'type' => $h[2]]);
    }
});

