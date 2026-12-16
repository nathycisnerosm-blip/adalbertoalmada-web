<?php
if (!defined('ABSPATH')) exit;
get_header();
almada_page_head('Sobre mí', 'Abogado con ejercicio en la Ciudad Autónoma de Buenos Aires.', '<a href="' . almada_url('/') . '">Inicio</a> / Sobre mí');
?>
<section class="section alt"><div class="wrap about-grid">
  <div class="about-art reveal"><img src="<?php echo almada_img('balanza.svg'); ?>" alt="Ilustración de una balanza de la justicia" width="600" height="720"></div>
  <div class="reveal">
    <h2>Compromiso con quien necesita ser escuchado</h2>
    <div class="entry-about">
      <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
    </div>
    <ul class="checks">
      <li>Derecho laboral y de la seguridad social</li>
      <li>ART, accidentes de trabajo y enfermedades profesionales</li>
      <li>Derecho de la salud y amparos</li>
      <li>Derecho digital, privacidad y protección de datos personales</li>
    </ul>
    <div class="hero-actions" style="margin-top:0">
      <a class="btn btn-slate" href="<?php echo almada_url('contacto/'); ?>">Contactarme</a>
      <a class="btn btn-outline-slate" href="<?php echo esc_url(ALMADA_LINKEDIN); ?>" target="_blank" rel="noopener"><?php echo almada_icon('in'); ?> Ver LinkedIn</a>
    </div>
  </div>
</div></section>
<?php almada_cta_band(); ?>
<?php get_footer(); ?>
