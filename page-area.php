<?php
/**
 * Página de una especialidad (hija de "Áreas de práctica").
 */
if (!defined('ABSPATH')) exit;
get_header();
$a = almada_current_area();
$others = array_filter(almada_areas(), function ($x) use ($a) { return $x['slug'] !== $a['slug']; });
$related = new WP_Query(array(
    'posts_per_page' => 3,
    'ignore_sticky_posts' => true,
    'post_status' => 'publish',
    'category_name' => $a['cat'],
));
?>
<section class="page-head"><div class="wrap">
  <div class="crumbs"><a href="<?php echo almada_url('/'); ?>">Inicio</a> / <a href="<?php echo almada_url('areas/'); ?>">Áreas de práctica</a> / <?php echo esc_html($a['title']); ?></div>
  <h1 class="h1-long"><?php echo esc_html($a['h1']); ?></h1>
  <p><?php echo esc_html($a['intro']); ?></p>
</div></section>

<section class="section"><div class="wrap area-page">
  <article class="area-main">
    <?php foreach ($a['sections'] as $sec) : ?>
      <h2><?php echo esc_html($sec[0]); ?></h2>
      <?php foreach ($sec[1] as $para) : ?><p><?php echo esc_html($para); ?></p><?php endforeach; ?>
    <?php endforeach; ?>

    <h2>Puedo ayudarte con</h2>
    <ul class="checks">
      <?php foreach ($a['items'] as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
    </ul>

    <?php if (!empty($a['faq'])) : ?>
    <h2>Preguntas frecuentes</h2>
    <div class="faq">
      <?php foreach ($a['faq'] as $f) : ?>
        <details>
          <summary><?php echo esc_html($f[0]); ?></summary>
          <p><?php echo esc_html($f[1]); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p class="note">Esta información es general y no reemplaza el asesoramiento legal sobre tu caso particular.</p>
  </article>

  <aside class="area-side">
    <div class="side-card">
      <h3>Consultá por tu caso</h3>
      <p>Contame qué pasó y te explico las opciones y los plazos.</p>
      <a class="btn btn-light" href="<?php echo almada_wa('Hola Dr. Almada, quiero consultar sobre: ' . $a['title']); ?>" target="_blank" rel="noopener"><?php echo almada_icon('chat'); ?> WhatsApp</a>
      <a class="side-mail" href="mailto:<?php echo esc_attr(ALMADA_MAIL); ?>"><?php echo esc_html(ALMADA_MAIL); ?></a>
    </div>
    <div class="side-links">
      <h4>Otras áreas</h4>
      <ul>
        <?php foreach ($others as $o) : ?><li><a href="<?php echo almada_area_url($o); ?>"><?php echo esc_html($o['title']); ?></a></li><?php endforeach; ?>
      </ul>
    </div>
  </aside>
</div></section>

<?php if ($related->have_posts()) : ?>
<section class="section alt"><div class="wrap">
  <div class="section-head"><h2>Artículos relacionados</h2></div>
  <div class="post-grid">
    <?php while ($related->have_posts()) : $related->the_post(); almada_post_card(get_the_ID()); endwhile; wp_reset_postdata(); ?>
  </div>
</div></section>
<?php endif; ?>
<?php almada_cta_band(); ?>
<?php get_footer(); ?>
