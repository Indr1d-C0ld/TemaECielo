/* ===========================================================================
   Tema e Cielo — l'ora della domanda: il completamento del luogo.

   Lo stesso di quello del modulo di nascita (luoghi.js), senza la mappa. La
   scelta riempie il campo con il nome per esteso e mette da parte l'id del
   luogo; il server lo usa finche' il testo resta quello scelto (luogo_era).
   Senza JavaScript il campo e' un campo di testo, e il server cerca il nome
   da se'.
   =========================================================================== */
(function () {
  'use strict';

  var campo = document.getElementById('luogo');
  if (!campo || !window.TEC || !window.TEC.autocompletaLuoghi) { return; }
  var id = document.getElementById('luogo_id');

  var ricerca = window.TEC.autocompletaLuoghi({
    campo: campo,
    lista: document.getElementById('risultati-luogo'),
    base: document.body.getAttribute('data-base') || '',
    prefisso: 'domanda-luogo',
    era: document.getElementById('luogo_era'),
    vuoto: 'Nessun luogo trovato. Prova con un nome diverso.',
    onScelta: function (r) {
      campo.value = r.nome + (r.contesto ? ', ' + r.contesto : '');
      id.value = r.id;
      ricerca.sincronizza();
    }
  });
}());
