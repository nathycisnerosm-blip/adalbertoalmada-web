<?php
/**
 * Adalberto Almada – Abogado
 */
if (!defined('ABSPATH')) exit;

define('ALMADA_VERSION', '1.0.3');
define('ALMADA_NAME', 'Adalberto Almada');
define('ALMADA_WA', '5491148702560');
define('ALMADA_PHONE', '+54 9 11 4870-2560');
define('ALMADA_MAIL', 'Adalberto.almada@gmail.com');
define('ALMADA_LINKEDIN', 'https://www.linkedin.com/in/orlandoaa');

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'almada-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&display=swap',
        array(),
        null
    );
    wp_enqueue_style('almada-main', get_theme_file_uri('assets/css/main.css'), array('almada-fonts'), ALMADA_VERSION);
    wp_enqueue_script('almada-main', get_theme_file_uri('assets/js/main.js'), array(), ALMADA_VERSION, array('in_footer' => true, 'strategy' => 'defer'));
});

// Íconos del sitio si no hay un "icono del sitio" configurado en WordPress
add_action('wp_head', function () {
    if (!has_site_icon()) {
        echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url(get_theme_file_uri('assets/img/favicon-32.png')) . '">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . esc_url(get_theme_file_uri('assets/img/apple-touch-icon.png')) . '">' . "\n";
    }
}, 5);

// Datos estructurados para buscadores (sólo en la portada)
add_action('wp_head', function () {
    if (!is_front_page()) return;
    $data = array(
        '@context'  => 'https://schema.org',
        '@type'     => 'LegalService',
        'name'      => ALMADA_NAME . ' — Abogado',
        'url'       => home_url('/'),
        'image'     => get_theme_file_uri('assets/img/favicon-512.png'),
        'telephone' => '+5491148702560',
        'email'     => ALMADA_MAIL,
        'areaServed' => 'Ciudad Autónoma de Buenos Aires',
        'address'   => array('@type' => 'PostalAddress', 'addressLocality' => 'Ciudad Autónoma de Buenos Aires', 'addressCountry' => 'AR'),
        'knowsAbout' => array('Derecho laboral', 'Derecho de la salud', 'Amparos', 'ART', 'Accidentes de trabajo', 'Enfermedades profesionales'),
        'sameAs'    => array(ALMADA_LINKEDIN),
    );
    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 6);

// Descripción por defecto para páginas sin plugin de SEO
add_action('wp_head', function () {
    if (defined('AIOSEO_VERSION') || class_exists('AIOSEO\\Plugin\\AIOSEO')) return;
    $desc = '';
    if (is_singular()) {
        $desc = has_excerpt() ? get_the_excerpt() : '';
    }
    if (!$desc) $desc = get_bloginfo('description');
    echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($desc)) . '">' . "\n";
}, 7);

// Quita la barra de "Emoji" y otras cargas innecesarias en el front
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
