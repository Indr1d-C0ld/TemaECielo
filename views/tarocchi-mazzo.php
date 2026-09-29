<?php
/** @var list<array<string,mixed>> $carte */
use App\Tarocchi\Mazzo;

$gruppi = ['maggiore' => []];
foreach (Mazzo::SEMI as $k => $n) { $gruppi[$k] = []; }
foreach ($carte as $c) { $gruppi[$c['arcano'] === 'maggiore' ? 'maggiore' : (string) $c['seme']][] = $c; }
$titoli = ['maggiore' => 'Arcani maggiori'] + array_map(static fn (string $n): string => $n, Mazzo::SEMI);
?>
<article class="cartiglio tarocchi">
  <p class="occhiello"><a href="<?= e(url('/tarocchi')) ?>">Tarocchi</a></p>
  <h1>Il mazzo</h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>
  <p class="condotto">
    Le 78 carte del Rider-Waite-Smith: i 22 arcani maggiori e i quattro semi degli arcani minori.
    Ogni carta ha la sua corrispondenza nel cielo &mdash; un pianeta, un segno, un decano o un
    elemento &mdash; secondo la tradizione della Golden Dawn.
  </p>
  <?php foreach ($gruppi as $k => $lista): if ($lista === []) { continue; } ?>
    <h2><?= e($titoli[$k] ?? $k) ?></h2>
    <ul class="mazzo">
      <?php foreach ($lista as $c): ?>
        <li><a href="<?= e(url('/tarocchi/' . $c['chiave'])) ?>">
          <img src="<?= e(url(Mazzo::immagine((string) $c['chiave'], true))) ?>" width="180" height="309" loading="lazy" alt="">
          <span><?= e((string) $c['nome']) ?></span></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</article>
