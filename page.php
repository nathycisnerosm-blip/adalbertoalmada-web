<?php
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
    almada_page_head(get_the_title(), '', '<a href="' . almada_url('/') . '">Inicio</a> / ' . esc_html(get_the_title()));
    ?>
<article class="article">
  <?php the_content(); ?>
</article>
<div style="height:48px"></div>
<?php
endwhile;
almada_cta_band();
get_footer();
