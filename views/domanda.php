<?php
/**
 * L'ora della domanda: il modulo.
 *
 * @var array{domanda:string,argomento:string,luogo:string,luogo_id:int,luogo_era:string} $valori
 * @var array<string,string> $errori
 * @var array<string,array{casa:int,etichetta:string,quesito:string}> $argomenti
 * @var int $massimo
 */
use App\Grafica\Icosaedro;

$err = static fn (string $k): string => isset($errori[$k])
    ? '<p class="errore-campo">' . e($errori[$k]) . '</p>' : '';
?>
<article class="cartiglio domanda">
  <p class="occhiello">Astrologia oraria</p>
  <h1>L'ora della domanda</h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <div class="domanda-rito">
    <figure class="sfera sfera-chiusa" aria-hidden="true">
      <?= (new Icosaedro('Chiedi al cielo', 0))->disegna() ?>
    </figure>
    <div>
      <p class="condotto">
        Una domanda che si risponde con s&igrave; o con no. Il portale erige il cielo del minuto in
        cui la invii, dal luogo in cui sei, e la giudica con le regole di William Lilly, che nel 1647
        ne fece un libro: chi domanda &egrave; il pianeta che governa l'Ascendente, la cosa chiesta
        quello che governa la sua casa, e la risposta dipende da una cosa sola &mdash; se i due
        si incontreranno.
      </p>
      <p class="condotto tenue">
        La tradizione chiede tre cose: che la domanda sia sentita davvero, che sia una sola, e che
        non la si ripeta per averne un'altra risposta.
      </p>
    </div>
  </div>

  <?php if (isset($errori['generale'])): ?>
    <p class="lampo lampo-male" role="alert"><?= e($errori['generale']) ?></p>
  <?php elseif ($errori !== []): ?>
    <p class="lampo lampo-male" role="alert">Qualcosa non torna: i campi da correggere sono segnati qui sotto.</p>
  <?php endif; ?>

  <form method="post" action="<?= e(url('/domanda')) ?>" class="modulo modulo-domanda">
    <?= csrf() ?>

    <div class="campo">
      <label for="domanda">La domanda</label>
      <textarea id="domanda" name="domanda" rows="2" required maxlength="<?= (int) $massimo ?>"
                placeholder="Otterrò il lavoro per cui ho fatto il colloquio?"><?= e($valori['domanda']) ?></textarea>
      <?= $err('domanda') ?>
    </div>

    <div class="campo">
      <label for="argomento">Di che cosa parla</label>
      <select id="argomento" name="argomento" required>
        <option value="">&mdash; scegli &mdash;</option>
        <?php foreach ($argomenti as $chiave => $a): ?>
          <option value="<?= e($chiave) ?>" <?= $valori['argomento'] === $chiave ? 'selected' : '' ?>><?= e($a['etichetta']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= $err('argomento') ?>
    </div>

    <div class="campo">
      <label for="luogo">Dove sei <span class="facoltativo">(facoltativo)</span></label>
      <div class="cerca">
        <input type="text" id="luogo" name="luogo" maxlength="120" autocomplete="off" role="combobox"
               aria-expanded="false" aria-controls="risultati-luogo" aria-autocomplete="list"
               placeholder="Roma, se lo lasci vuoto" value="<?= e($valori['luogo']) ?>">
        <input type="hidden" id="luogo_era" name="luogo_era" value="<?= e($valori['luogo_era']) ?>">
        <input type="hidden" id="luogo_id" name="luogo_id" value="<?= $valori['luogo_id'] > 0 ? (int) $valori['luogo_id'] : '' ?>">
        <ul class="risultati" id="risultati-luogo" role="listbox" hidden></ul>
      </div>
      <p class="aiuto">Il cielo si erige dove sei tu. La ricerca avviene su questo server: nessun carattere esce da qui.</p>
      <?= $err('luogo') ?>
    </div>

    <button type="submit" class="bottone bottone-primo">Interroga il cielo</button>
  </form>

  <p class="nota-piccola tenue">
    Salute, morte ed eredit&agrave;, nemici nascosti: queste domande il portale non le giudica.
    Per la salute c'&egrave; il medico.
  </p>
  <p class="nota-piccola tenue">
    La domanda non viene conservata: non va nel database e non va nei registri. Resta per un giorno,
    nel tuo browser, un cookie tecnico con la sua impronta &mdash; da cui il testo non si ricava &mdash;
    per riconoscerla se la ripeti.
  </p>
</article>
