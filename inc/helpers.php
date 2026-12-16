<?php
if (!defined('ABSPATH')) exit;

function almada_icon($name, $cls = '') {
    static $paths = array(
        'laboral'    => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'salud'      => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
        'amparo'     => '<path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-3 7a3 3 0 0 0 6 0z"/><path d="M19 7l-3 7a3 3 0 0 0 6 0z"/><path d="M8 21h8"/>',
        'art'        => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'enfermedad' => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'digital'    => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="M12 15v2"/>',
        'chat'       => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
        'pin'        => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'in'         => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 11v5M8 8v.01M12 16v-5M12 13a2.5 2.5 0 0 1 5 0v3"/>',
    );
    $inner = isset($paths[$name]) ? $paths[$name] : '';
    return '<svg viewBox="0 0 24 24" aria-hidden="true" class="' . esc_attr($cls) . '">' . $inner . '</svg>';
}

function almada_img($file) {
    return esc_url(get_theme_file_uri('assets/img/' . $file));
}

function almada_wa($text = 'Hola Dr. Almada, quiero hacer una consulta.') {
    return esc_url('https://wa.me/' . ALMADA_WA . '?text=' . rawurlencode($text));
}

function almada_url($path = '') {
    return esc_url(home_url('/' . ltrim($path, '/')));
}

function almada_areas() {
    static $areas = null;
    if ($areas === null) $areas = require get_template_directory() . '/inc/areas.php';
    return $areas;
}

function almada_nav_items() {
    return array(
        array('/',            'Inicio',            is_front_page()),
        array('/areas/',      'Áreas de práctica', is_page('areas')),
        array('/sobre-mi/',   'Sobre mí',          is_page('sobre-mi')),
        array('/blog/',       'Blog',              is_home() || is_singular('post') || is_category() || is_tag() || is_search()),
        array('/contacto/',   'Contacto',          is_page('contacto')),
    );
}

function almada_page_head($title, $lead = '', $crumbs = '') {
    ?>
<section class="page-head">
  <div class="wrap">
    <?php if ($crumbs) : ?><div class="crumbs"><?php echo wp_kses_post($crumbs); ?></div><?php endif; ?>
    <h1><?php echo esc_html($title); ?></h1>
    <?php if ($lead) : ?><p><?php echo esc_html($lead); ?></p><?php endif; ?>
  </div>
</section>
    <?php
}

function almada_cta_band($title = '¿Tenés una consulta sobre tu caso?', $text = 'Escribime por WhatsApp o por correo y coordinamos una consulta para analizar tu situación y los pasos a seguir.') {
    ?>
<section class="cta-band">
  <div class="wrap reveal">
    <h2><?php echo esc_html($title); ?></h2>
    <p><?php echo esc_html($text); ?></p>
    <div class="hero-actions">
      <a class="btn btn-light" href="<?php echo almada_wa(); ?>" target="_blank" rel="noopener"><?php echo almada_icon('chat'); ?> Escribir por WhatsApp</a>
      <a class="btn btn-ghost" href="mailto:<?php echo esc_attr(ALMADA_MAIL); ?>"><?php echo almada_icon('mail'); ?> <?php echo esc_html(ALMADA_MAIL); ?></a>
    </div>
  </div>
</section>
    <?php
}

function almada_post_art($post_id = null) {
    $post_id = $post_id ? $post_id : get_the_ID();
    if (has_post_thumbnail($post_id)) {
        $u = get_the_post_thumbnail_url($post_id, 'large');
        if ($u) return esc_url($u);
    }
    $file = 'balanza.svg';
    $cats = get_the_category($post_id);
    $slug = $cats ? $cats[0]->slug : '';
    if (strpos($slug, 'art') === 0)              $file = 'art-casco.svg';
    elseif (strpos($slug, 'enfermedad') === 0)   $file = 'art-documento.svg';
    elseif (strpos($slug, 'salud') === 0)        $file = 'art-salud.svg';
    elseif (strpos($slug, 'derecho-digital') === 0) $file = 'art-digital.svg';
    return almada_img($file);
}

function almada_post_card($post_id = null) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $cats = get_the_category($post_id);
    $cat  = $cats ? $cats[0]->name : 'Artículo';
    ?>
<a class="post-card reveal" href="<?php echo esc_url(get_permalink($post_id)); ?>" data-category="<?php echo esc_attr($cat); ?>">
  <div class="post-thumb"><img src="<?php echo almada_post_art($post_id); ?>" alt="" width="600" height="400" loading="lazy"></div>
  <div class="post-top"><span class="tag"><?php echo esc_html($cat); ?></span><time datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html(get_the_date('j \d\e F \d\e Y', $post_id)); ?></time></div>
  <div class="post-body"><h3><?php echo esc_html(get_the_title($post_id)); ?></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($post_id), 28)); ?></p><span class="more">Leer artículo</span></div>
</a>
    <?php
}
