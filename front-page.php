<?php
if (!defined('ABSPATH')) exit;
get_header();
$areas = almada_areas();
$latest = new WP_Query(array('posts_per_page' => 3, 'ignore_sticky_posts' => true, 'post_status' => 'publish'));
?>
<section class="hero">
  <div class="hero-art" aria-hidden="true"><img src="<?php echo almada_img('fachada.svg'); ?>" alt="" width="800" height="560"></div>
  <div class="wrap hero-grid">
    <div>
      <p class="kicker">Abogado en la Ciudad de Buenos Aires</p>
      <h1>Defensa de tus derechos en el trabajo y en la salud</h1>
      <p class="lead">Abogado especializado en derecho laboral, ART, accidentes de trabajo, enfermedades profesionales y amparos de salud. También derecho digital, privacidad y nuevas tecnologías.</p>
      <div class="hero-actions">
        <a class="btn btn-light" href="<?php echo almada_wa(); ?>" target="_blank" rel="noopener"><?php echo almada_icon('chat'); ?> Consultar por WhatsApp</a>
        <a class="btn btn-ghost" href="<?php echo almada_url('areas/'); ?>">Áreas de práctica</a>
      </div>
    </div>
    <div class="hero-mark"><img src="<?php echo almada_img('monograma-blanco.png'); ?>" alt="Monograma de Adalberto Almada, Abogado" width="785" height="735"></div>
  </div>
</section>
<section class="section" id="areas">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Especialidad en derechos del trabajador, de la salud y digitales</h2>
      <p>Un ejercicio profesional enfocado en las situaciones donde una persona necesita respuestas claras y una defensa sólida.</p>
    </div>
    <div class="index">
      <?php foreach ($areas as $a) : ?>
        <a class="index-row" href="<?php echo almada_area_url($a); ?>">
          <h3><?php echo esc_html($a['title']); ?></h3>
          <p><?php echo esc_html($a['short']); ?></p>
          <span class="go">Ver detalle</span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="index-note">
      <p>¿No ves tu caso? Contame lo que pasó.</p>
      <a class="btn btn-slate" href="<?php echo almada_url('contacto/'); ?>">Hacer una consulta</a>
    </div>
  </div>
</section>

<section class="section band-slate" id="como-trabajo">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Un camino claro, desde la primera consulta</h2>
    </div>
    <div class="steps reveal">
      <div class="step"><div class="num">01</div><h3>Consulta</h3><p>Escucho tu situación, revisamos la documentación disponible y te explico qué opciones existen y qué plazos corren.</p></div>
      <div class="step"><div class="num">02</div><h3>Estrategia</h3><p>Definimos juntos el camino más conveniente: negociación, reclamo administrativo o vía judicial, según el caso.</p></div>
      <div class="step"><div class="num">03</div><h3>Acompañamiento</h3><p>Te mantengo informado en cada etapa del proceso.</p></div>
    </div>
  </div>
</section>

<section class="section alt" id="sobre-mi">
  <div class="wrap about-grid">
    <div class="about-art reveal"><img src="<?php echo almada_img('balanza.svg'); ?>" alt="Ilustración de una balanza de la justicia" width="600" height="720" loading="lazy"></div>
    <div class="reveal">
      <h2>Abogado con ejercicio en la Ciudad de Buenos Aires</h2>
      <p>Soy Adalberto Almada. Me dedico al derecho laboral, al derecho de la salud y al derecho digital, acompañando a personas que atraviesan accidentes de trabajo, enfermedades profesionales, rechazos de la ART y negativas de cobertura médica.</p>
      <ul class="checks">
        <li>Atención personalizada y comunicación directa</li>
        <li>Explicación clara de cada paso y de los plazos</li>
        <li>Enfoque en soluciones rápidas cuando hay urgencia</li>
      </ul>
      <a class="btn btn-slate" href="<?php echo almada_url('sobre-mi/'); ?>">Conocé más</a>
    </div>
  </div>
</section>

<section class="section" id="blog">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Información útil sobre tus derechos</h2>
      <p>Artículos claros sobre accidentes de trabajo, ART, enfermedades profesionales, salud y amparos.</p>
    </div>
    <?php if ($latest->have_posts()) : ?>
      <div class="post-grid">
        <?php while ($latest->have_posts()) : $latest->the_post(); almada_post_card(get_the_ID()); endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="empty">Pronto publicaremos los primeros artículos.</div>
    <?php endif; ?>
    <p style="margin-top:36px"><a class="btn btn-outline" href="<?php echo almada_url('blog/'); ?>">Ver todos los artículos</a></p>
  </div>
</section>
<?php almada_cta_band(); ?>
<?php get_footer(); ?>
