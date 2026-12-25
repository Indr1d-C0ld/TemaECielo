/* ===========================================================================
   Tema e Cielo — JavaScript di comodo.

   Regola di fondo: il portale funziona senza. Il disegno della carta e della
   volta celeste esce gia' fatto dal server, le tabelle sono HTML, i moduli
   sono moduli. Quello che c'e' qui aggiunge comodita', mai contenuto.
   =========================================================================== */
(function () {
  'use strict';

  var CHIAVE = 'temaecielo-veste';
  var radice = document.documentElement;

  /* --- veste notte / pergamena ------------------------------------------- */

  function applica(veste) {
    radice.setAttribute('data-veste', veste);
    try { localStorage.setItem(CHIAVE, veste); } catch (e) { /* navigazione privata */ }
  }

  // La veste salvata la applica gia' veste.js, nel <head>, prima del disegno.

  var tasto = document.getElementById('cambia-veste');
  if (tasto) {
    tasto.addEventListener('click', function () {
      applica(radice.getAttribute('data-veste') === 'pergamena' ? 'notte' : 'pergamena');
    });
  }

  /* --- evidenziazione incrociata carta <-> tabella ------------------------
     Passando su un pianeta nella ruota si accendono i suoi aspetti e si
     evidenzia la riga in tabella; passando sulla riga accade l'inverso.
     E' l'unica animazione prevista, e serve a leggere. Gli agganci esistono
     gia' ora perche' la ruota di F3 li trovi pronti.                        */

  function evidenzia(corpo, acceso) {
    document.querySelectorAll('[data-corpo="' + corpo + '"]').forEach(function (n) {
      n.classList.toggle('acceso', acceso);
      // La riga di tabella intera, non solo la cella che porta l'attributo.
      var tr = n.closest ? n.closest('tr') : null;
      if (tr) { tr.classList.toggle('acceso', acceso); }
    });
    document.querySelectorAll('[data-corpi~="' + corpo + '"]').forEach(function (n) {
      n.classList.toggle('acceso', acceso);
      var tr = n.closest ? n.closest('tr') : null;
      if (tr) { tr.classList.toggle('acceso', acceso); }
    });
    // Spegnendo il resto della tela, le corde accese si leggono davvero.
    document.querySelectorAll('svg.ruota').forEach(function (r) {
      r.classList.toggle('evidenziando', acceso);
    });
  }

  document.addEventListener('mouseover', function (ev) {
    var n = ev.target.closest('[data-corpo]');
    if (n) { evidenzia(n.getAttribute('data-corpo'), true); }
  });
  document.addEventListener('mouseout', function (ev) {
    var n = ev.target.closest('[data-corpo]');
    if (n) { evidenzia(n.getAttribute('data-corpo'), false); }
  });

  /* --- il menu che si richiude sugli schermi stretti ----------------------
     Sette voci in maiuscoletto spaziato occupano tre righe su un telefono: la
     testata arrivava a mangiarsi un terzo dello schermo prima che cominciasse
     il contenuto.

     Il pulsante esiste solo quando c'e' JavaScript, e per questo nel documento
     nasce `hidden`: se lo script non gira, nascondere il menu senza dare modo
     di riaprirlo chiuderebbe fuori il visitatore. Chiudere il menu e' una
     comodita'; poterci entrare non lo e'.                                    */

  var menu = document.getElementById('menu-tasto');
  var navigazione = document.getElementById('navigazione');

  if (menu && navigazione) {
    menu.hidden = false;
    navigazione.classList.add('richiudibile');

    function mostraMenu(aperto) {
      navigazione.classList.toggle('aperta', aperto);
      menu.setAttribute('aria-expanded', aperto ? 'true' : 'false');
    }

    // Si parte chiusi, ma solo dove il pulsante si vede davvero: su un monitor
    // la barra e' sempre distesa e la classe non deve toglierla.
    function stretto() { return getComputedStyle(menu).display !== 'none'; }
    mostraMenu(!stretto());

    menu.addEventListener('click', function () {
      mostraMenu(menu.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true' && stretto()) {
        mostraMenu(false);
        menu.focus();
      }
    });

    // Girando il telefono si passa da stretto a largo: il menu deve tornare
    // disteso, o resta chiuso su una barra che avrebbe spazio da vendere.
    var ultimoStretto = stretto();
    window.addEventListener('resize', function () {
      var ora = stretto();
      if (ora !== ultimoStretto) { ultimoStretto = ora; mostraMenu(!ora); }
    });
  }

  /* --- la pagina della carta ----------------------------------------------
     L'indice e le tavole funzionano anche senza: i collegamenti portano alla
     tavola e <details> si apre da solo. Qui si aggiunge che arrivandoci la
     tavola si trova aperta, che si aprono tutte insieme, che in stampa ci sono
     tutte, e che l'indice dice dove si e'.                                   */

  var tavole = Array.prototype.slice.call(document.querySelectorAll('details.tavola'));
  var indice = document.querySelector('.indice-carta');

  if (tavole.length) {
    var apriPuntata = function (ancora) {
      var n = ancora.length > 1 ? document.getElementById(ancora.slice(1)) : null;
      if (n && n.matches('details.tavola')) { n.open = true; }
    };
    apriPuntata(location.hash);
    window.addEventListener('hashchange', function () { apriPuntata(location.hash); });
    document.addEventListener('click', function (ev) {
      // Anche ripetendo lo stesso collegamento, quando l'indirizzo non cambia.
      var a = ev.target.closest('a[href^="#"]');
      if (a) { apriPuntata(a.getAttribute('href')); }
    });

    var tutte = document.createElement('button');
    tutte.type = 'button';
    tutte.className = 'bottone tavole-tasto';
    var scrivi = function () {
      tutte.textContent = tavole.every(function (t) { return t.open; }) ? 'Chiudi tutte' : 'Apri tutte';
    };
    tutte.addEventListener('click', function () {
      var apri = !tavole.every(function (t) { return t.open; });
      tavole.forEach(function (t) { t.open = apri; });
    });
    tavole.forEach(function (t) { t.addEventListener('toggle', scrivi); });
    scrivi();
    tavole[0].parentNode.insertBefore(tutte, tavole[0]);

    var chiuse = [];
    window.addEventListener('beforeprint', function () {
      chiuse = tavole.filter(function (t) { return !t.open; });
      chiuse.forEach(function (t) { t.open = true; });
    });
    window.addEventListener('afterprint', function () {
      chiuse.forEach(function (t) { t.open = false; });
    });
  }

  if (indice) {
    var voci = Array.prototype.map.call(indice.querySelectorAll('a'), function (a) {
      return { a: a, n: document.getElementById(a.getAttribute('href').slice(1)) };
    }).filter(function (v) { return v.n; });
    var corrente = null;
    var inAttesa = false;
    var segna = function () {
      inAttesa = false;
      var soglia = indice.getBoundingClientRect().bottom + 40;
      var ora = voci[0];
      voci.forEach(function (v) { if (v.n.getBoundingClientRect().top <= soglia) { ora = v; } });
      // In fondo alla pagina l'ultima voce non puo' salire fino all'indice.
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) { ora = voci[voci.length - 1]; }
      if (ora === corrente) { return; }
      if (corrente) { corrente.a.removeAttribute('aria-current'); }
      corrente = ora;
      ora.a.setAttribute('aria-current', 'true');
      // Sul telefono l'indice scorre di lato: la voce corrente resta in vista.
      var riga = ora.a.closest('ul');
      riga.scrollLeft = ora.a.offsetLeft - (riga.clientWidth - ora.a.offsetWidth) / 2;
    };
    window.addEventListener('scroll', function () {
      if (!inAttesa) { inAttesa = true; requestAnimationFrame(segna); }
    }, { passive: true });
    segna();
  }
}());
