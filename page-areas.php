<?php
if (!defined('ABSPATH')) exit;
get_header();
almada_page_head('Áreas de práctica', 'Ejercicio profesional dedicado al derecho laboral, al derecho de la salud y al derecho digital.', '<a href="' . almada_url('/') . '">Inicio</a> / Áreas de práctica');
?>
<section class="section"><div class="wrap">
  <?php foreach (almada_areas() as $a) : ?>
    <article class="area reveal" id="<?php echo esc_attr($a['id']); ?>">
      <div>
        <div class="icon"><?php echo almada_icon($a['icon']); ?></div>
        <h2><a href="<?php echo almada_area_url($a); ?>"><?php echo esc_html($a['title']); ?></a></h2>
      </div>
      <div>
        <p class="intro"><?php echo esc_html($a['intro']); ?></p>
        <h4>Puedo ayudarte con</h4>
        <ul class="checks">
          <?php foreach ($a['items'] as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
        </ul>
        <a class="btn btn-slate" href="<?php echo almada_area_url($a); ?>">Ver más sobre este tema</a>
        <a class="btn btn-outline-slate" href="<?php echo almada_wa('Hola Dr. Almada, quiero consultar sobre: ' . $a['title']); ?>" target="_blank" rel="noopener">Consultar sobre este tema</a>
      </div>
    </article>
  <?php endforeach; ?>
</div></section>
<?php almada_cta_band(); ?>
<?php get_footer(); ?>
