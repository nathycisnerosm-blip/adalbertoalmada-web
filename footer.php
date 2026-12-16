<?php if (!defined('ABSPATH')) exit; ?>
</main>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <img src="<?php echo almada_img('logo-blanco.png'); ?>" alt="<?php echo esc_attr(ALMADA_NAME); ?>, Abogado" width="150" height="154" loading="lazy">
        <p>Derecho laboral y de la salud: accidentes de trabajo, ART, enfermedades profesionales y amparos. Derecho digital y privacidad.</p>
      </div>
      <div>
        <h4>Sitio</h4>
        <ul>
          <?php foreach (almada_nav_items() as $item) : ?>
            <li><a href="<?php echo almada_url($item[0]); ?>"><?php echo esc_html($item[1]); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Contacto</h4>
        <ul>
          <li><a href="<?php echo almada_wa(); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html(ALMADA_PHONE); ?></a></li>
          <li><a href="mailto:<?php echo esc_attr(ALMADA_MAIL); ?>"><?php echo esc_html(ALMADA_MAIL); ?></a></li>
          <li><a href="<?php echo esc_url(ALMADA_LINKEDIN); ?>" target="_blank" rel="noopener">LinkedIn</a></li>
          <li>Ciudad Autónoma de Buenos Aires, Argentina</li>
        </ul>
      </div>
    </div>
    <div class="legal">
      <p>La información publicada en este sitio es de carácter general y no constituye asesoramiento legal. Cada caso requiere un análisis particular.</p>
      <p class="legal-links"><a href="<?php echo almada_url('sobre-mi/'); ?>" rel="author" title="About">Acerca de mí</a> · <a href="<?php echo almada_url('contacto/'); ?>" title="Contact">Contacto</a> · <a href="<?php echo almada_url('terminos-y-condiciones/'); ?>" rel="terms-of-service" title="Terms">Términos y condiciones</a></p>
      <p>© <?php echo esc_html(date_i18n('Y')); ?> <?php echo esc_html(ALMADA_NAME); ?> — Abogado</p>
    </div>
  </div>
</footer>
<a class="wa-float" href="<?php echo almada_wa(); ?>" target="_blank" rel="noopener" aria-label="Consultar por WhatsApp"><?php echo almada_icon('chat'); ?><span>WhatsApp</span></a>
<?php wp_footer(); ?>
</body>
</html>
