<?php
/**
 * L'effemeride grafica: di tutti (`$carta` nulla) o sopra una carta natale.
 *
 * @var array<string,mixed>|null $carta @var int $modulo @var bool $veloci
 * @var \DateTimeImmutable $inizio @var \DateTimeImmutable $fine @var array<string,float> $punti
 * @var array{tempi:list<float>,lon:array<string,list<float>>,incroci:list<array<string,mixed>>} $dati
 */
use App\Astro\Corpi;
use App\Astro\Effemeride;
use App\Astro\Transiti;
use App\Controllers\TransitiController as T;
use App\Grafica\EffemerideGrafica;
use App\Mondo\Mondo;

$base = $carta !== null ? '/carta/' . $carta['gettone'] . '/effemeride' : '/mondo/effemeride';
$anno = (int) $inizio->format('Y');
$salto = static fn (int $di): string => url($base) . '?' . http_build_query(
    ($carta !== null ? ['da' => $inizio->modify(($di * 12) . ' months')->format('Y-m')] : ['anno' => $anno + $di])
    + ['modulo' => $modulo] + ($veloci ? ['veloci' => '1'] : []));
[$min, $max] = $carta !== null ? [1802, 2396] : [Mondo::ANNO_MIN, Mondo::ANNO_MAX];
$meseAnno = static fn (\DateTimeImmutable $t): string => T::MESI[(int) $t->format('n')] . ' ' . $t->format('Y');
$periodo = $carta !== null ? 'da ' . $meseAnno($inizio) . ' a ' . $meseAnno($fine->modify('-1 day')) : 'del ' . $anno;
$titolo = 'Effemeride grafica ' . $periodo;
$fuso = $inizio->getTimezone()->getName();
$aspetti = Corpi::aspetti();
$disegna = static fn (bool $stretta): string => (new EffemerideGrafica($dati, $modulo, $punti, $veloci, Mondo::jdOra(), $titolo, $stretta, $fuso))->disegna();
$perMese = [];
foreach ($dati['incroci'] as $x) {
    $perMese[Mondo::locale($x['jd'], T::FUSO)->format('Y-m')][] = $x;
}
?>
<article class="cartiglio">
  <p class="occhiello"><?php if ($carta !== null): ?>Il cielo sopra la carta<?php else: ?><a href="<?= e(url('/mondo')) ?>">Astrologia mondiale</a><?php endif; ?></p>
  <h1>Effemeride grafica<?= $carta === null ? ' ' . e((string) $anno) : '' ?></h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <p class="condotto">
    <?php if ($carta !== null): ?>
      Dodici mesi in un foglio, <?= e($periodo) ?>. Le linee colorate sono i pianeti che si muovono; quelle orizzontali,
      ferme, sono i punti della carta<?= $carta['nome'] !== '' ? ' <strong>' . e($carta['nome']) . '</strong>' : '' ?>.
      Dove si toccano c'&egrave; un aspetto esatto: quelli dei cinque pianeti lenti sono segnati da un punto.
    <?php else: ?>
      Il cielo del <?= e((string) $anno) ?> in un foglio: ogni linea &egrave; un pianeta. Dove due linee si toccano,
      i due pianeti sono in aspetto esatto; gli incontri fra i lenti sono segnati da un punto.
    <?php endif; ?>
  </p>

  <?php if ($carta !== null && $carta['ignota']): ?>
    <p class="lampo">L'ora di nascita non &egrave; nota: mancano l'Ascendente, il Medio Cielo e la Luna. Anche per gli altri punti le date sono indicative.</p>
  <?php elseif ($carta !== null && $carta['circa']): ?>
    <p class="lampo">L'ora di nascita &egrave; approssimativa: le linee dell'Ascendente e del Medio Cielo possono stare qualche grado pi&ugrave; in l&agrave;.</p>
  <?php endif; ?>

  <form method="get" action="<?= e(url($base)) ?>" class="filtri">
    <?php if ($carta !== null): ?>
      <label for="da" class="tenue piccolo">Dodici mesi da:</label>
      <input type="month" id="da" name="da" value="<?= e($inizio->format('Y-m')) ?>" min="1802-01" max="2396-12" pattern="[0-9]{4}-[0-9]{2}" placeholder="2027-01">
    <?php else: ?>
      <label for="anno" class="tenue piccolo">Anno:</label>
      <input type="number" id="anno" name="anno" value="<?= $anno ?>" min="<?= $min ?>" max="<?= $max ?>">
    <?php endif; ?>
    <label for="modulo" class="tenue piccolo">Gradi:</label>
    <select id="modulo" name="modulo">
      <?php foreach (array_keys(Effemeride::MODULI) as $m): ?><option value="<?= $m ?>"<?= $m === $modulo ? ' selected' : '' ?>><?= $m ?>&deg;</option><?php endforeach; ?>
    </select>
    <label class="scelta-marte"><input type="checkbox" name="veloci" value="1"<?= $veloci ? ' checked' : '' ?>> anche Sole, Mercurio, Venere e Marte</label>
    <button type="submit" class="bottone">Mostra</button>
  </form>

  <figure class="effemeride-riquadro">
    <?= $disegna(false) ?><?= $disegna(true) ?>
    <figcaption>
      <span class="effemeride-chiave"><?php foreach (Transiti::LENTI as $k): ?><span class="eg-<?= e($k) ?>"><?= glifo($k) ?> <i><?= e(Corpi::elenco()[$k]['nome']) ?></i></span><?php endforeach; ?></span>
      Lo zodiaco &egrave; ripiegato ogni <?= $modulo ?>&deg;: chi esce dal basso rientra dall'alto. Cos&igrave; si vedono insieme
      <?= e(Effemeride::MODULI[$modulo]) ?>. Una linea che scende va avanti, una che sale &egrave; retrograda.
    </figcaption>
  </figure>

  <h2><?= $carta !== null ? 'Gli aspetti esatti' : 'Gli incontri fra i pianeti lenti' ?> <span class="conteggio"><?= count($dati['incroci']) ?></span></h2>
  <?php if ($dati['incroci'] === []): ?>
    <p class="condotto">Nessuno in questi dodici mesi, con i gradi ripiegati ogni <?= $modulo ?>&deg;.</p>
  <?php else: ?>
    <p class="condotto tenue"><?= $carta !== null ? 'I pianeti da Giove a Plutone sui punti della carta. ' : '' ?>Le ore sono italiane.</p>
    <dl class="effemeride-date">
      <?php foreach ($perMese as $chiave => $elenco): ?>
        <div><dt><?= e($meseAnno(new \DateTimeImmutable($chiave . '-01'))) ?></dt>
          <?php foreach ($elenco as $x): $t = Mondo::locale($x['jd'], T::FUSO); ?>
            <dd><span class="num"><?= e($t->format('j')) ?></span>
              <span><span class="aspetto-<?= e($aspetti[$x['aspetto']]['natura']) ?>"><?= glifo($aspetti[$x['aspetto']]['glifo']) ?></span>
              <?= e(Transiti::nome($x)) ?> <span class="tenue piccolo"><?= e($t->format('H:i')) ?></span></span></dd>
          <?php endforeach; ?></div>
      <?php endforeach; ?>
    </dl>
  <?php endif; ?>

  <nav class="azioni calendario-salti" aria-label="Altri periodi">
    <?php if ($anno > $min): ?><a class="bottone" href="<?= e($salto(-1)) ?>">&larr; <?= $carta !== null ? 'i dodici mesi prima' : $anno - 1 ?></a><?php endif; ?>
    <?php if ($anno < $max): ?><a class="bottone" href="<?= e($salto(1)) ?>"><?= $carta !== null ? 'i dodici mesi dopo' : $anno + 1 ?> &rarr;</a><?php endif; ?>
  </nav>

  <p class="nota-piccola">
    <?php if ($carta !== null): ?>
      Trigoni e sestili non sono multipli di 45&deg;: li trovi con il foglio da 30&deg;, o nel
      <a href="<?= e(url('/carta/' . $carta['gettone'] . '/calendario') . '?da=' . $inizio->format('Y-m')) ?>">calendario dei transiti</a>.
      Sono chiavi di lettura, non previsioni. <a href="<?= e(url(\App\Archivio\Archivio::indirizzoDi($carta['gettone']))) ?>">Torna alla carta</a>
    <?php else: ?>
      Il foglio ripiegato ogni 45&deg; l'ha reso popolare Reinhold Ebertin nel Novecento. Per vederci sopra i punti di una
      carta natale, apri la carta e scegli &laquo;Effemeride grafica&raquo;.
    <?php endif; ?>
  </p>
</article>
