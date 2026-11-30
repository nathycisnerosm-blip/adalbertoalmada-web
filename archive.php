<?php
/** Categorías, etiquetas, búsqueda y archivos por fecha */
if (!defined('ABSPATH')) exit;
get_header();
if (is_search()) {
    $title = 'Resultados de la búsqueda';
    $lead  = 'Búsqueda: ' . get_search_query();
} else {
    $title = wp_strip_all_tags(get_the_archive_title());
    $lead  = wp_strip_all_tags(get_the_archive_description());
}
almada_page_head($title, $lead, '<a href="' . almada_url('/') . '">Inicio</a> / <a href="' . almada_url('blog/') . '">Blog</a>');
$cats = get_categories(array('hide_empty' => true, 'exclude' => array((int) get_option('default_category'))));
$current = is_category() ? get_queried_object_id() : 0;
?>
<section class="section"><div class="wrap">
  <?php if ($cats) : ?>
    <div class="filters" role="navigation" aria-label="Categorías">
      <a class="chip" href="<?php echo almada_url('blog/'); ?>">Todos</a>
      <?php foreach ($cats as $c) : ?>
        <a class="chip" href="<?php echo esc_url(get_category_link($c->term_id)); ?>"<?php echo ((int) $c->term_id === (int) $current) ? ' aria-current="true"' : ''; ?>><?php echo esc_html($c->name); ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (have_posts()) : ?>
    <div class="post-grid">
      <?php while (have_posts()) : the_post(); almada_post_card(get_the_ID()); endwhile; ?>
    </div>
    <div class="pagination"><?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'screen_reader_text' => 'Más artículos')); ?></div>
  <?php else : ?>
    <div class="empty">No encontramos artículos para esta búsqueda.</div>
  <?php endif; ?>
</div></section>
<?php almada_cta_band(); ?>
<?php get_footer(); ?>
