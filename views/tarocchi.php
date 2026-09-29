<?php
/**
 * La carta del giorno.
 *
 * @var string $giorno @var bool $scoperta @var array<string,mixed> $carta @var bool $rovesciata
 * @var array{messaggio:string,significato:string,cielo:list<string>,parole:list<string>}|null $lettura
 * @var string|null $nomeNatale @var string|null $gettone
 */
use App\Tarocchi\Mazzo;

$data = implode('/', array_map('intval', array_reverse(explode('-', $giorno))));
?>
<article class="cartiglio tarocchi">
  <p class="occhiello">Tarocchi &middot; <?= e($data) ?></p>
  <h1>La carta del giorno</h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <?php if (!$scoperta): ?>
    <div class="tarocco-rito">
      <?= vista('partials/tarocco-retro') ?>
      <div>
        <p class="condotto">
          Una carta al giorno, dai 78 del mazzo di Rider-Waite-Smith. Chi la chiede di nuovo, nella
          stessa giornata, ritrova la stessa carta: domani ce ne sarà un'altra.
        </p>
        <?php if ($nomeNatale !== null): ?>
          <p class="condotto">La lettura terrà conto della carta di <strong><?= e($nomeNatale !== '' ? $nomeNatale : 'questa sessione') ?></strong>:
            dove cade la carta nel tema, e il cielo di oggi sopra di esso.</p>
        <?php else: ?>
          <p class="condotto tenue">Se prima apri la tua carta natale, la lettura terrà conto anche del tuo tema.</p>
        <?php endif; ?>
        <form method="get" action="<?= e(url('/tarocchi')) ?>">
          <input type="hidden" name="scopri" value="1">
          <button type="submit" class="bottone bottone-primo">Scopri la carta</button>
        </form>
      </div>
    </div>
  <?php else: ?>
    <div class="tarocco-estratto">
      <figure class="tarocco-figura<?= $rovesciata ? ' rovesciata' : '' ?>">
        <img src="<?= e(url(Mazzo::immagine((string) $carta['chiave']))) ?>" width="600" height="1030"
             alt="<?= e((string) $carta['nome']) ?><?= $rovesciata ? ', capovolta' : '' ?>">
      </figure>
      <div class="tarocco-testo">
        <h2><?= e((string) $carta['nome']) ?><?php if ($rovesciata): ?> <span class="bollino">capovolta</span><?php endif; ?></h2>
        <p class="tarocco-parole"><?= e(implode(' · ', $lettura['parole'])) ?></p>
        <p class="tarocco-messaggio"><?= e($lettura['messaggio']) ?></p>

        <h3 class="lettura-sezione">La carta</h3>
        <p><?= e($lettura['significato']) ?></p>

        <?php if ($lettura['cielo'] !== []): ?>
          <h3 class="lettura-sezione">Il legame col cielo</h3>
          <?php foreach ($lettura['cielo'] as $riga): ?><p><?= e($riga) ?></p><?php endforeach; ?>
        <?php endif; ?>

        <?php if ($nomeNatale !== null && $gettone !== null): ?>
          <p class="nota-piccola">Letta sulla <a href="<?= e(url('/carta/' . $gettone)) ?>">carta <?= e(\App\Corpus\Lingua::inserisci('di %s', $nomeNatale !== '' ? $nomeNatale : 'questa sessione')) ?></a>.</p>
        <?php else: ?>
          <p class="nota-piccola">Per una lettura legata al tuo tema, <a href="<?= e(url('/calcola')) ?>">calcola</a> o apri la tua carta, poi torna qui.</p>
        <?php endif; ?>
        <p class="nota-piccola">
          <a href="<?= e(url('/tarocchi/' . $carta['chiave'])) ?>">La scheda della carta</a> &middot;
          <a href="<?= e(url('/tarocchi/mazzo')) ?>">Tutto il mazzo</a> &middot; Domani, un'altra carta.
        </p>
      </div>
    </div>
  <?php endif; ?>

  <p class="nota-piccola tenue">
    Immagini: il mazzo Rider-Waite-Smith (1909) di Arthur Edward Waite e Pamela Colman Smith, di
    pubblico dominio. Le corrispondenze astrologiche sono quelle della Golden Dawn. I tarocchi sono
    uno strumento di riflessione, non di previsione.
  </p>
</article>
