<?php
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
    $cats = get_the_category();
    $cat  = $cats ? $cats[0] : null;
    $words = str_word_count(wp_strip_all_tags(get_the_content()));
    $minutes = max(1, (int) round($words / 200));
    ?>
<section class="page-head"><div class="wrap">
  <div class="crumbs"><a href="<?php echo almada_url('/'); ?>">Inicio</a> / <a href="<?php echo almada_url('blog/'); ?>">Blog</a><?php if ($cat) : ?> / <?php echo esc_html($cat->name); ?><?php endif; ?></div>
  <h1 style="max-width:18em"><?php the_title(); ?></h1>
  <div class="meta">
    <?php if ($cat) : ?><span><?php echo esc_html($cat->name); ?></span><?php endif; ?>
    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j \d\e F \d\e Y')); ?></time>
    <span><?php echo (int) $minutes; ?> min de lectura</span>
  </div>
</div></section>
<div class="wrap article-art"><img src="<?php echo almada_post_art(get_the_ID()); ?>" alt="" width="600" height="400"></div>
<article class="article">
  <?php the_content(); ?>
</article>
<div class="wrap" style="max-width:788px;padding-bottom:72px"><a class="btn btn-outline" href="<?php echo almada_url('blog/'); ?>">← Volver al blog</a></div>
<?php
    $related = new WP_Query(array('posts_per_page' => 3, 'post__not_in' => array(get_the_ID()), 'ignore_sticky_posts' => true));
    if ($related->have_posts()) : ?>
<section class="section alt"><div class="wrap">
  <div class="section-head"><h2>Otros artículos</h2></div>
  <div class="post-grid">
    <?php while ($related->have_posts()) : $related->the_post(); almada_post_card(get_the_ID()); endwhile; wp_reset_postdata(); ?>
  </div>
</div></section>
<?php endif;
endwhile;
almada_cta_band();
get_footer();
