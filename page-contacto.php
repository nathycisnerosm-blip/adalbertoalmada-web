<?php
if (!defined('ABSPATH')) exit;
get_header();
almada_page_head('Contacto', 'Contame tu situación y coordinamos una consulta.', '<a href="' . almada_url('/') . '">Inicio</a> / Contacto');
?>
<section class="section"><div class="wrap contact-grid">
  <div class="reveal">
    <h2>Consultá por tu caso</h2>
    <p>La forma más rápida de comunicarse es por WhatsApp. También podés escribir por correo o completar el formulario.</p>
    <ul class="info-list">
      <li><span class="ic"><?php echo almada_icon('chat'); ?></span><div><small>WhatsApp</small><a href="<?php echo almada_wa(); ?>" target="_blank" rel="noopener"><?php echo esc_html(ALMADA_PHONE); ?></a></div></li>
      <li><span class="ic"><?php echo almada_icon('mail'); ?></span><div><small>Correo electrónico</small><a href="mailto:<?php echo esc_attr(ALMADA_MAIL); ?>"><?php echo esc_html(ALMADA_MAIL); ?></a></div></li>
      <li><span class="ic"><?php echo almada_icon('pin'); ?></span><div><small>Ubicación</small>Ciudad Autónoma de Buenos Aires<br><span style="color:var(--muted);font-size:.92rem">La dirección se informa al coordinar la consulta.</span></div></li>
      <li><span class="ic"><?php echo almada_icon('in'); ?></span><div><small>LinkedIn</small><a href="<?php echo esc_url(ALMADA_LINKEDIN); ?>" target="_blank" rel="noopener">Ver perfil profesional</a></div></li>
    </ul>
  </div>
  <form class="form reveal" id="contact-form" novalidate toolname="enviar_consulta" tooldescription="Arma una consulta para el Dr. Adalberto Almada, abogado laboral y de salud en CABA, y la abre en WhatsApp para que la persona la revise y la envíe. No guarda datos en el sitio.">
    <div class="row">
      <div class="field"><label for="nombre">Nombre y apellido</label><input id="nombre" name="nombre" type="text" autocomplete="name" required></div>
      <div class="field"><label for="telefono">Teléfono</label><input id="telefono" name="telefono" type="tel" autocomplete="tel"></div>
    </div>
    <div class="field"><label for="tema">Tema de la consulta</label>
      <select id="tema" name="tema">
        <option value="">Seleccioná una opción</option>
        <option>Derecho laboral</option><option>ART y accidentes de trabajo</option><option>Enfermedades profesionales</option>
        <option>Salud (obra social / prepaga)</option><option>Amparo</option><option>Derecho digital y privacidad</option><option>Otro</option>
      </select></div>
    <div class="field"><label for="mensaje">Contanos brevemente qué ocurrió</label><textarea id="mensaje" name="mensaje" required></textarea></div>
    <div class="actions">
      <button class="btn btn-navy" type="submit"><?php echo almada_icon('chat'); ?> Enviar por WhatsApp</button>
      <button class="btn btn-outline" type="button" id="send-mail"><?php echo almada_icon('mail'); ?> Enviar por correo</button>
    </div>
    <div class="status" id="form-status" role="status" aria-live="polite"></div>
    <p class="note">Al enviar, se abre WhatsApp o tu programa de correo con el mensaje ya armado; no se guarda ningún dato en este sitio. No incluyas información médica o documentos sensibles en este primer mensaje.</p>
  </form>
</div></section>
<?php get_footer(); ?>
