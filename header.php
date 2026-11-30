<?php if (!defined('ABSPATH')) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#091348">
<script>document.documentElement.className+=' js'</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenido">Saltar al contenido</a>
<header class="site-header">
  <div class="wrap nav-row">
    <a class="brand" href="<?php echo almada_url('/'); ?>" aria-label="<?php echo esc_attr(ALMADA_NAME); ?>, Abogado — Inicio">
      <img src="<?php echo almada_img('monograma-blanco.png'); ?>" alt="" width="46" height="43">
      <span class="brand-text"><span class="brand-name"><?php echo esc_html(ALMADA_NAME); ?></span><span class="brand-role">Abogado</span></span>
    </a>
    <button class="menu-btn" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <nav class="nav" id="nav" aria-label="Principal">
      <?php foreach (almada_nav_items() as $item) :
          list($path, $label, $current) = $item;
          $is_cta = ($path === '/contacto/'); ?>
        <a<?php echo $is_cta ? ' class="btn"' : ''; ?> href="<?php echo almada_url($path); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="contenido">
