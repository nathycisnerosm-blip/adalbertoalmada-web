(function () {
  'use strict';
  var WA = '5491148702560';
  var MAIL = 'Adalberto.almada@gmail.com';

  // Menú móvil
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') { nav.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
    });
  }

  // Sombra del header al hacer scroll
  var header = document.querySelector('.site-header');
  function onScroll() { if (header) header.classList.toggle('scrolled', window.scrollY > 8); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Filtro del blog
  var chips = document.querySelectorAll('.chip[data-filter]');
  var cards = document.querySelectorAll('.post-card[data-category]');
  var empty = document.getElementById('empty');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      var f = chip.getAttribute('data-filter');
      chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
      var shown = 0;
      cards.forEach(function (card) {
        var ok = f === 'all' || card.getAttribute('data-category') === f;
        card.hidden = !ok;
        if (ok) shown++;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });

  // Formulario de contacto → WhatsApp o correo
  var form = document.getElementById('contact-form');
  if (form) {
    var status = document.getElementById('form-status');
    function compose() {
      var d = new FormData(form);
      var nombre = (d.get('nombre') || '').toString().trim();
      var tel = (d.get('telefono') || '').toString().trim();
      var tema = (d.get('tema') || '').toString().trim();
      var msg = (d.get('mensaje') || '').toString().trim();
      var lines = ['Hola Dr. Almada, quiero hacer una consulta.'];
      if (nombre) lines.push('Nombre: ' + nombre);
      if (tel) lines.push('Teléfono: ' + tel);
      if (tema) lines.push('Tema: ' + tema);
      if (msg) lines.push('', msg);
      return { text: lines.join('\n'), tema: tema, nombre: nombre };
    }
    function valid() {
      if (!form.reportValidity()) return false;
      return true;
    }
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!valid()) return;
      var c = compose();
      window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(c.text), '_blank', 'noopener');
      if (status) status.textContent = 'Se abrió WhatsApp con tu mensaje listo para enviar.';
    });
    var mailBtn = document.getElementById('send-mail');
    if (mailBtn) {
      mailBtn.addEventListener('click', function () {
        if (!valid()) return;
        var c = compose();
        var subject = 'Consulta' + (c.tema ? ' – ' + c.tema : '') + (c.nombre ? ' – ' + c.nombre : '');
        window.location.href = 'mailto:' + MAIL + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(c.text);
        if (status) status.textContent = 'Se abrió tu programa de correo con el mensaje armado.';
      });
    }
  }

  // Año del pie
  var y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();

  // WebMCP: herramientas para agentes que operan dentro del navegador
  var mc = navigator.modelContext;
  if (mc && typeof mc.registerTool === 'function') {
    var cfg = window.ALMADA_AGENT || {};
    var endpoint = cfg.mcp || '/wp-json/almada/v1/mcp';
    var rpcId = 0;
    function asText(v) { return { content: [{ type: 'text', text: typeof v === 'string' ? v : JSON.stringify(v, null, 2) }] }; }
    function callServer(name, args) {
      return fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json, text/event-stream' },
        body: JSON.stringify({ jsonrpc: '2.0', id: ++rpcId, method: 'tools/call', params: { name: name, arguments: args || {} } })
      }).then(function (r) { return r.json(); }).then(function (j) {
        if (j.error) throw new Error(j.error.message);
        return j.result;
      });
    }
    var readOnly = { readOnlyHint: true };
    var tools = [
      {
        name: 'get_contact_info',
        description: 'Datos de contacto de Adalberto Almada, abogado laboral y de salud en CABA: WhatsApp, teléfono, correo, LinkedIn y zona de atención.',
        inputSchema: { type: 'object', properties: {} },
        annotations: readOnly,
        execute: function () { return callServer('get_contact_info'); }
      },
      {
        name: 'list_practice_areas',
        description: 'Lista las áreas de práctica del estudio (laboral, ART, enfermedades profesionales, salud, amparos, derecho digital) con un resumen y la URL de cada una.',
        inputSchema: { type: 'object', properties: {} },
        annotations: readOnly,
        execute: function () { return callServer('list_practice_areas'); }
      },
      {
        name: 'search_articles',
        description: 'Busca artículos del blog por palabra clave, en español. Sin consulta devuelve los más recientes.',
        inputSchema: { type: 'object', properties: { query: { type: 'string', description: 'Palabras a buscar, por ejemplo "ART" o "amparo".' }, limit: { type: 'integer', minimum: 1, maximum: 20 } } },
        annotations: readOnly,
        execute: function (args) { return callServer('search_articles', args); }
      },
      {
        name: 'get_page_markdown',
        description: 'Devuelve en Markdown el contenido de una página o artículo de este sitio, a partir de su URL o su ruta.',
        inputSchema: { type: 'object', properties: { url: { type: 'string', description: 'URL o ruta dentro del sitio, por ejemplo "/areas/derecho-laboral/".' } }, required: ['url'] },
        annotations: readOnly,
        execute: function (args) { return callServer('get_page_markdown', args); }
      },
      {
        name: 'prepare_consultation_message',
        description: 'Arma un mensaje de consulta para el Dr. Almada y devuelve el enlace de WhatsApp o de correo para que la persona lo revise y lo envíe ella misma. No envía nada.',
        inputSchema: {
          type: 'object',
          properties: {
            nombre: { type: 'string', description: 'Nombre y apellido de quien consulta.' },
            telefono: { type: 'string', description: 'Teléfono de contacto (opcional).' },
            tema: { type: 'string', enum: ['Derecho laboral', 'ART y accidentes de trabajo', 'Enfermedades profesionales', 'Salud (obra social / prepaga)', 'Amparo', 'Derecho digital y privacidad', 'Otro'] },
            mensaje: { type: 'string', description: 'Breve descripción de lo ocurrido, sin datos médicos sensibles.' },
            canal: { type: 'string', enum: ['whatsapp', 'email'], description: 'Por dónde enviarlo. Por defecto, WhatsApp.' }
          },
          required: ['nombre', 'mensaje']
        },
        annotations: readOnly,
        execute: function (a) {
          a = a || {};
          var lines = ['Hola Dr. Almada, quiero hacer una consulta.'];
          if (a.nombre) lines.push('Nombre: ' + a.nombre);
          if (a.telefono) lines.push('Teléfono: ' + a.telefono);
          if (a.tema) lines.push('Tema: ' + a.tema);
          if (a.mensaje) lines.push('', a.mensaje);
          var text = lines.join('\n');
          var link = a.canal === 'email'
            ? 'mailto:' + MAIL + '?subject=' + encodeURIComponent('Consulta' + (a.tema ? ' – ' + a.tema : '') + (a.nombre ? ' – ' + a.nombre : '')) + '&body=' + encodeURIComponent(text)
            : 'https://wa.me/' + WA + '?text=' + encodeURIComponent(text);
          return asText({ mensaje: text, enlace: link, nota: 'Abrí el enlace para revisar y enviar el mensaje.' });
        }
      }
    ];
    tools.forEach(function (t) {
      try { mc.registerTool(t); } catch (err) { if (window.console) console.warn('WebMCP: no se pudo registrar ' + t.name, err); }
    });
  }
})();
