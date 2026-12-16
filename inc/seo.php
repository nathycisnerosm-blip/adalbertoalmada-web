<?php
/**
 * SEO básico del tema: títulos, descripciones, Open Graph y datos estructurados.
 * Se desactiva solo si hay un plugin de SEO instalado (Yoast, Rank Math, AIOSEO, SEOPress).
 */
if (!defined('ABSPATH')) exit;

function almada_has_seo_plugin() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION');
}

function almada_area_url($a) {
    return almada_url('areas/' . $a['slug'] . '/');
}

/** Devuelve los datos del área si la página actual es una página de especialidad. */
function almada_current_area() {
    static $cache = array();
    if (!is_page()) return null;
    $p = get_queried_object();
    if (!$p || empty($p->post_parent)) return null;
    $parent = get_post($p->post_parent);
    if (!$parent || $parent->post_name !== 'areas') return null;
    foreach (almada_areas() as $a) {
        if ($a['slug'] === $p->post_name) return $a;
    }
    return null;
}

// Las páginas hijas de "Áreas" usan su propia plantilla
add_filter('template_include', function ($template) {
    if (almada_current_area()) {
        $t = locate_template('page-area.php');
        if ($t) return $t;
    }
    return $template;
});

/** Título y descripción para la página actual. null = dejar el predeterminado de WordPress. */
function almada_seo_meta() {
    $brand = ' | ' . ALMADA_NAME;
    if (is_front_page()) {
        return array(
            'title' => 'Abogado laboral y de salud en CABA' . $brand,
            'desc'  => 'Abogado en la Ciudad de Buenos Aires especializado en derecho laboral, ART, accidentes de trabajo, enfermedades profesionales y amparos de salud. Consultá por WhatsApp.',
            'type'  => 'website',
        );
    }
    $area = almada_current_area();
    if ($area) {
        return array('title' => $area['seo_title'], 'desc' => $area['seo_desc'], 'type' => 'website');
    }
    if (is_page()) {
        $map = array(
            'areas'    => array('Áreas de práctica: laboral, ART y salud' . $brand, 'Derecho laboral, ART y accidentes de trabajo, enfermedades profesionales, derecho de la salud y amparos. Abogado en la Ciudad de Buenos Aires.'),
            'sobre-mi' => array('Sobre mí, abogado en Buenos Aires' . $brand, 'Soy Adalberto Almada, abogado en la Ciudad de Buenos Aires. Acompaño a trabajadores y pacientes en reclamos laborales, de ART y de salud.'),
            'contacto' => array('Contacto y consultas' . $brand, 'Consultá por WhatsApp o por correo con Adalberto Almada, abogado laboral y de salud en la Ciudad de Buenos Aires.'),
        );
        $slug = get_queried_object()->post_name;
        if (isset($map[$slug])) return array('title' => $map[$slug][0], 'desc' => $map[$slug][1], 'type' => 'website');
    }
    if (is_home()) {
        return array(
            'title' => 'Blog: derechos laborales, ART y salud' . $brand,
            'desc'  => 'Artículos sobre accidentes de trabajo, ART, enfermedades profesionales, obras sociales, prepagas y amparos de salud, escritos por un abogado.',
            'type'  => 'website',
        );
    }
    if (is_singular('post')) {
        $desc = has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_the_content()), 28);
        // Título SEO propio del artículo, si tiene uno; si no, el título completo
        $seo = get_post_meta(get_queried_object_id(), '_almada_seo_title', true);
        return array('title' => ($seo ? $seo : get_the_title()) . $brand, 'desc' => wp_strip_all_tags($desc), 'type' => 'article');
    }
    return null;
}

add_filter('pre_get_document_title', function ($title) {
    if (almada_has_seo_plugin()) return $title;
    $m = almada_seo_meta();
    return $m ? $m['title'] : $title;
}, 20);

// Con All in One SEO activo, se le entregan los títulos y descripciones del tema
add_filter('aioseo_title', function ($t) { $m = almada_seo_meta(); return $m ? $m['title'] : $t; });
add_filter('aioseo_description', function ($d) { $m = almada_seo_meta(); return $m ? $m['desc'] : $d; });
add_filter('aioseo_facebook_tags', function ($tags) {
    $m = almada_seo_meta();
    if ($m && is_array($tags)) { $tags['og:title'] = $m['title']; $tags['og:description'] = $m['desc']; }
    return $tags;
});
add_filter('aioseo_twitter_tags', function ($tags) {
    $m = almada_seo_meta();
    if ($m && is_array($tags)) { $tags['twitter:title'] = $m['title']; $tags['twitter:description'] = $m['desc']; }
    return $tags;
});

// Descripción, Open Graph y Twitter
add_action('wp_head', function () {
    if (almada_has_seo_plugin()) return;
    $m = almada_seo_meta();
    $desc = $m ? $m['desc'] : get_bloginfo('description');
    $title = $m ? $m['title'] : wp_get_document_title();
    $url = is_singular() ? get_permalink() : trailingslashit(home_url($GLOBALS['wp']->request));
    $img = get_theme_file_uri('assets/img/favicon-512.png');
    if (is_singular() && has_post_thumbnail()) $img = get_the_post_thumbnail_url(null, 'large');
    echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($desc)) . '">' . "\n";
    echo '<meta property="og:locale" content="es_AR">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(ALMADA_NAME . ' — Abogado') . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($m ? $m['type'] : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr(wp_strip_all_tags($desc)) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary">' . "\n";
}, 7);

// Datos estructurados: especialidades (Service + FAQ + migas) y artículos
add_action('wp_head', function () {
    $plugin = almada_has_seo_plugin();
    $graph = array();
    $area = almada_current_area();
    if ($area) {
        $graph[] = array(
            '@type' => 'Service',
            'name' => $area['h1'],
            'serviceType' => $area['title'],
            'description' => $area['seo_desc'],
            'areaServed' => 'Ciudad Autónoma de Buenos Aires',
            'provider' => array('@type' => 'LegalService', 'name' => ALMADA_NAME . ' — Abogado', 'url' => home_url('/'), 'telephone' => '+5491148702560'),
            'url' => almada_area_url($area),
        );
        $faq = array();
        foreach ($area['faq'] as $f) {
            $faq[] = array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1]));
        }
        if ($faq) $graph[] = array('@type' => 'FAQPage', 'mainEntity' => $faq);
        if (!$plugin) $graph[] = array('@type' => 'BreadcrumbList', 'itemListElement' => array(
            array('@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => home_url('/')),
            array('@type' => 'ListItem', 'position' => 2, 'name' => 'Áreas de práctica', 'item' => almada_url('areas/')),
            array('@type' => 'ListItem', 'position' => 3, 'name' => $area['title'], 'item' => almada_area_url($area)),
        ));
    } elseif (!$plugin && is_singular('post')) {
        $graph[] = array(
            '@type' => 'Article',
            'headline' => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array('@type' => 'Person', 'name' => ALMADA_NAME, 'sameAs' => ALMADA_LINKEDIN),
            'publisher' => array('@type' => 'Organization', 'name' => ALMADA_NAME . ' — Abogado', 'logo' => array('@type' => 'ImageObject', 'url' => get_theme_file_uri('assets/img/favicon-512.png'))),
            'mainEntityOfPage' => get_permalink(),
            'inLanguage' => 'es-AR',
        );
    }
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 6);
