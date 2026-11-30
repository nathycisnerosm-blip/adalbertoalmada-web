<?php
/** Listado del blog (página de entradas) */
if (!defined('ABSPATH')) exit;
get_header();
almada_page_head('Blog', 'Información clara y actualizada sobre tus derechos laborales y de salud.', '<a href="' . almada_url('/') . '">Inicio</a> / Blog');
$cats = get_categories(array('hide_empty' => true, 'exclude' => array((int) get_option('default_category'))));
?>
<section class="section"><div class="wrap">
  <?php if ($cats) : ?>
    <div class="filters" role="navigation" aria-label="Categorías">
      <a class="chip" href="<?php echo almada_url('blog/'); ?>" aria-current="true">Todos</a>
      <?php foreach ($cats as $c) : ?>
        <a class="chip" href="<?php echo esc_url(get_category_link($c->term_id)); ?>"><?php echo esc_html($c->name); ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (have_posts()) : ?>
    <div class="post-grid">
      <?php while (have_posts()) : the_post(); almada_post_card(get_the_ID()); endwhile; ?>
    </div>
    <div class="pagination"><?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'screen_reader_text' => 'Más artículos')); ?></div>
  <?php else : ?>
    <div class="empty">Todavía no hay artículos publicados.</div>
  <?php endif; ?>
</div></section>
<?php almada_cta_band('¿Tu caso necesita una respuesta concreta?', 'Los artículos son información general. Si querés que analicemos tu situación particular, escribime.'); ?>
<?php get_footer(); ?>
