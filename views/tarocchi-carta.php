<?php
/** @var array<string,mixed> $carta */
use App\Tarocchi\Mazzo;

$carte = Mazzo::carte();
$i = array_search($carta['chiave'], array_column($carte, 'chiave'), true);
$prima = $i > 0 ? $carte[$i - 1] : null;
$dopo = $i < count($carte) - 1 ? $carte[$i + 1] : null;
?>
<article class="cartiglio tarocchi">
  <p class="occhiello"><a href="<?= e(url('/tarocchi')) ?>">Tarocchi</a> &middot; <a href="<?= e(url('/tarocchi/mazzo')) ?>">il mazzo</a></p>
  <h1><?= e((string) $carta['nome']) ?></h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <div class="tarocco-estratto">
    <figure class="tarocco-figura">
      <img src="<?= e(url(Mazzo::immagine((string) $carta['chiave']))) ?>" width="600" height="1030" alt="<?= e((string) $carta['nome']) ?>">
      <figcaption class="tenue piccolo"><?= e((string) $carta['nome_originale']) ?></figcaption>
    </figure>
    <div class="tarocco-testo">
      <dl class="anagrafe">
        <div><dt>Arcano</dt><dd><?= e($carta['arcano'] === 'maggiore' ? 'maggiore, ' . $carta['numero'] : 'minore, ' . (Mazzo::SEMI[$carta['seme']] ?? '')) ?></dd></div>
        <div><dt>Nel cielo</dt><dd><?= e(ucfirst(Mazzo::corrispondenza($carta))) ?></dd></div>
        <div><dt>Elemento</dt><dd><?= e((string) $carta['elemento']) ?></dd></div>
      </dl>
      <h3 class="lettura-sezione">Diritta</h3>
      <p class="tarocco-parole"><?= e(implode(' · ', (array) $carta['parole'])) ?></p>
      <p><?= e((string) $carta['significato']) ?></p>
      <h3 class="lettura-sezione">Capovolta</h3>
      <p class="tarocco-parole"><?= e(implode(' · ', (array) $carta['parole_rovescio'])) ?></p>
      <p><?= e((string) $carta['rovescio']) ?></p>
    </div>
  </div>

  <nav class="mondo-scorri" aria-label="Carte vicine">
    <?php if ($prima !== null): ?><a href="<?= e(url('/tarocchi/' . $prima['chiave'])) ?>">&larr; <?= e((string) $prima['nome']) ?></a><?php else: ?><span></span><?php endif; ?>
    <?php if ($dopo !== null): ?><a href="<?= e(url('/tarocchi/' . $dopo['chiave'])) ?>"><?= e((string) $dopo['nome']) ?> &rarr;</a><?php endif; ?>
  </nav>
</article>
