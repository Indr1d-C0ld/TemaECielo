<?php
/**
 * L'ora della domanda: la risposta.
 *
 * @var string $domanda @var string $argomento @var array<string,mixed> $luogo @var float $jd
 * @var array<string,mixed> $tema @var array<string,mixed> $giudizio @var bool $ripetuta
 */
use App\Grafica\Icosaedro;
use App\Grafica\RuotaTema;
use App\Mondo\Mondo;
use App\Oraria\Argomenti;

$locale = Mondo::locale($jd, (string) $luogo['fuso']);
$faccia = $giudizio['faccia'];
// La carta completa per lo stesso luogo: la capitale per chiave, gli altri per
// id (il nome da solo puo' portare altrove: c'e' un Castelnuovo in Montenegro).
$carta  = ['jd' => (string) $jd, 'tipo' => 'istante']
        + (($luogo['chiave'] ?? '') !== '' ? ['luogo' => (string) $luogo['chiave']]
            : ['altrove' => (string) $luogo['nome'], 'altrove_era' => (string) $luogo['nome'], 'id' => (int) ($luogo['id'] ?? 0)]);
$dove   = (string) $luogo['nome'] . (($luogo['contesto'] ?? '') !== '' ? ', ' . $luogo['contesto'] : '');
?>
<article class="cartiglio domanda">
  <p class="occhiello"><a href="<?= e(url('/domanda')) ?>">L'ora della domanda</a>
    &middot; <?= e($locale->format('j/n/Y H:i')) ?> &middot; <?= e((string) $luogo['nome']) ?></p>

  <figure class="sfera sfera-<?= e($faccia['tono']) ?>">
    <?= (new Icosaedro($faccia['testo'], $faccia['faccia']))->disegna() ?>
  </figure>

  <h1 class="responso"><?= e($faccia['testo']) ?></h1>
  <p class="domanda-posta">
    <span class="tenue">alla domanda</span> &laquo;<?= e($domanda) ?>&raquo;
    <span class="tenue">&middot; <?= e(Argomenti::elenco()[$argomento]['etichetta']) ?></span>
  </p>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <?php if ($ripetuta): ?>
    <p class="lampo">
      Questa domanda l'hai gi&agrave; posta, alle <?= e($locale->format('H:i')) ?> del <?= e($locale->format('j/n')) ?>.
      &laquo;Chi ripete la domanda tenta il cielo&raquo;: la risposta resta quella della prima volta,
      con il cielo di allora.
    </p>
  <?php endif; ?>

  <h2>Il perch&eacute;</h2>
  <?php foreach ($giudizio['perche'] as $riga): ?>
    <p><?= e($riga) ?></p>
  <?php endforeach; ?>
  <p class="nota-piccola tenue">
    Regola: <?= e($giudizio['regola']) ?> &mdash; William Lilly, <cite>Christian Astrology</cite> (1647), libro II.
  </p>

  <?php if ($giudizio['avvertenze'] !== []): ?>
    <h3 class="lettura-sezione">Da tenere a mente</h3>
    <ul class="domanda-avvertenze">
      <?php foreach ($giudizio['avvertenze'] as $riga): ?><li><?= e($riga) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <figure class="ruota-riquadro">
    <?= (new RuotaTema($tema))->disegna() ?>
    <figcaption>Il cielo del minuto della domanda, per <?= e($dove) ?>: case di Regiomontano,
      quelle di Lilly.</figcaption>
  </figure>

  <p class="domanda-seguito">
    <a class="bottone bottone-primo" href="<?= e(url('/domanda')) ?>">Un'altra domanda</a>
    <a class="bottone" href="<?= e(url('/mondo/carta?' . http_build_query($carta))) ?>">Tutte le posizioni di quell'istante</a>
  </p>

  <p class="nota-piccola tenue">
    L'astronomia di questa pagina &egrave; vera: le posizioni sono quelle della Swiss Ephemeris, per quel
    minuto e quel luogo. Il giudizio &egrave; il linguaggio di una tradizione, e come tale va preso.
  </p>
</article>
