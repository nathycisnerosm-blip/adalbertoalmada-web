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
})();
