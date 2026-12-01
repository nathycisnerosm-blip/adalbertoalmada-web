<?php
/**
 * Configuración inicial: se ejecuta una sola vez al activar el tema.
 * Crea páginas, categorías y artículos de ejemplo, y deja la portada y el blog configurados.
 */
if (!defined('ABSPATH')) exit;

function almada_run_setup() {
    if (get_option('almada_setup_version') === ALMADA_VERSION) return;
    if (get_transient('almada_setup_lock')) return;
    set_transient('almada_setup_lock', 1, 120);

    $first = !get_option('almada_setup_version');
    if ($first) update_option('blogname', 'Adalberto Almada — Abogado');
    if ($first) update_option('blogdescription', 'Derecho laboral, ART, accidentes de trabajo, enfermedades profesionales y amparos de salud en la Ciudad de Buenos Aires');

    // Enlaces permanentes con el título de la página
    global $wp_rewrite;
    if (get_option('permalink_structure') === '' && is_object($wp_rewrite)) {
        $wp_rewrite->set_permalink_structure('/%postname%/');
    }

    $admins = get_users(array('role' => 'administrator', 'number' => 1, 'fields' => 'ID'));
    $author = $admins ? (int) $admins[0] : 1;

    $about = '<p>Soy Adalberto Almada, abogado, y me dedico al derecho laboral y al derecho de la salud. Acompaño a trabajadores y pacientes en situaciones donde el tiempo y la claridad son fundamentales: accidentes de trabajo, enfermedades profesionales, rechazos de la ART, despidos y negativas de cobertura de obras sociales y prepagas.</p>'
           . '<p>Mi forma de trabajar es simple: escuchar con atención, explicar cada paso en un lenguaje claro y definir la estrategia más conveniente para cada caso, sea una negociación, un reclamo administrativo o una acción judicial.</p>';

    $pages = array(
        'inicio'   => array('Inicio', ''),
        'areas'    => array('Áreas de práctica', ''),
        'sobre-mi' => array('Sobre mí', $about),
        'blog'     => array('Blog', ''),
        'contacto' => array('Contacto', ''),
    );
    $ids = array();
    foreach ($pages as $slug => $p) {
        $existing = get_page_by_path($slug);
        if ($existing) { $ids[$slug] = (int) $existing->ID; continue; }
        $id = wp_insert_post(wp_slash(array(
            'post_title'     => $p[0],
            'post_name'      => $slug,
            'post_content'   => $p[1],
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_author'    => $author,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        )));
        if (!is_wp_error($id) && $id) $ids[$slug] = (int) $id;
    }
    // Una página por cada especialidad, dentro de "Áreas de práctica"
    if (isset($ids['areas'])) {
        foreach (almada_areas() as $a) {
            if (get_page_by_path('areas/' . $a['slug'])) continue;
            wp_insert_post(wp_slash(array(
                'post_title'     => $a['title'],
                'post_name'      => $a['slug'],
                'post_content'   => $a['intro'],
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'post_parent'    => $ids['areas'],
                'post_author'    => $author,
                'comment_status' => 'closed',
                'ping_status'    => 'closed',
            )));
        }
    }
    if ($first && isset($ids['inicio'], $ids['blog'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['inicio']);
        update_option('page_for_posts', $ids['blog']);
    }

    // Categorías y artículos de ejemplo
    $cat_ids = array();
    foreach (array('ART y accidentes', 'Enfermedades profesionales', 'Salud y amparos') as $name) {
        $t = term_exists($name, 'category');
        if (!$t) $t = wp_insert_term($name, 'category');
        if (is_array($t)) $cat_ids[$name] = (int) $t['term_id'];
        elseif (is_numeric($t)) $cat_ids[$name] = (int) $t;
    }
    $samples = require get_template_directory() . '/inc/sample-posts.php';
    foreach ($samples as $s) {
        if (get_page_by_path($s['slug'], OBJECT, 'post')) continue;
        $args = array(
            'post_title'   => $s['title'],
            'post_name'    => $s['slug'],
            'post_content' => $s['content'],
            'post_excerpt' => $s['excerpt'],
            'post_status'  => isset($s['status']) ? $s['status'] : 'publish',
            'post_type'    => 'post',
            'post_author'  => $author,
            'post_date'    => $s['date'],
        );
        if (isset($cat_ids[$s['category']])) $args['post_category'] = array($cat_ids[$s['category']]);
        wp_insert_post(wp_slash($args));
    }

    // Elimina el contenido de ejemplo que trae WordPress, si sigue intacto
    $p1 = get_post(1);
    if ($p1 && $p1->post_type === 'post' && in_array($p1->post_name, array('hello-world', 'hola-mundo'), true)) wp_delete_post(1, true);
    $p2 = get_post(2);
    if ($p2 && $p2->post_type === 'page' && in_array($p2->post_name, array('sample-page', 'pagina-de-ejemplo'), true)) wp_delete_post(2, true);

    update_option('almada_setup_version', ALMADA_VERSION);
    delete_transient('almada_setup_lock');
    flush_rewrite_rules(false);
}

add_action('after_switch_theme', 'almada_run_setup');
// Respaldo: si el tema se activó por otra vía (línea de comandos, API), se completa en la primera carga.
add_action('init', function () {
    if (strpos(get_stylesheet(), 'adalberto-almada') === 0 && get_option('almada_setup_version') !== ALMADA_VERSION) {
        almada_run_setup();
    }
}, 99);
