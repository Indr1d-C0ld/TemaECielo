<?php
/**
 * Il calendario dei transiti: a colpo d'occhio una riga per transito, poi le
 * date mese per mese, poi quelli in corso che in questi mesi non sono esatti.
 *
 * @var string $gettone @var string $nome @var bool $marte @var bool $ignota @var bool $circa
 * @var \DateTimeImmutable $inizio @var \DateTimeImmutable $fine @var float $jdDa @var float $jdA
 * @var list<array<string,mixed>> $transiti @var list<array<string,mixed>> $date
 * @var \App\Corpus\Corpus $corpus
 */
use App\Astro\Corpi;
use App\Astro\Transiti;
use App\Controllers\TransitiController as T;
use App\Mondo\Mondo;

$base = '/carta/' . $gettone . '/calendario';
$indirizzo = static fn (\DateTimeImmutable $da, bool $m, string $b): string
    => url($b) . '?da=' . $da->format('Y-m') . ($m ? '&marte=1' : '');
$meseAnno = static fn (\DateTimeImmutable $t): string => T::MESI[(int) $t->format('n')] . ' ' . $t->format('Y');
$aspetti = Corpi::aspetti();

// Le righe del colpo d'occhio: i tratti dello stesso transito stanno insieme,
// dal pianeta piu' lento, che pesa di piu', al piu' veloce.
$ordine = array_flip(['plutone', 'nettuno', 'urano', 'saturno', 'giove', 'marte']);
$righe = [];
foreach ($transiti as $x) {
    $righe[$x['corpo'] . '|' . $x['aspetto'] . '|' . $x['bersaglio']][] = $x;
}
uasort($righe, static fn (array $p, array $q): int
    => [$ordine[$p[0]['corpo']], $p[0]['da'] ?? 0.0] <=> [$ordine[$q[0]['corpo']], $q[0]['da'] ?? 0.0]);

$perMese = [];
foreach ($date as $x) {
    $perMese[Mondo::locale($x['esatto']['jd'], T::FUSO)->format('Y-m')][] = $x;
}
$senzaData = array_values(array_filter($transiti, static fn (array $x): bool
    => array_filter($x['esatti'], static fn (array $e): bool => $e['jd'] >= $jdDa && $e['jd'] < $jdA) === []));
usort($senzaData, static fn (array $p, array $q): int => $ordine[$p['corpo']] <=> $ordine[$q['corpo']]);

$scala = static fn (float $jd): float => round(max(0.0, min(1200.0, ($jd - $jdDa) / ($jdA - $jdDa) * 1200.0)), 1);
$adesso = time() / 86400.0 + 2440587.5;
?>
<article class="cartiglio">
  <p class="occhiello">Il cielo sopra la carta</p>
  <h1>Calendario dei transiti</h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <p class="condotto">
    Da <strong><?= e($meseAnno($inizio)) ?></strong> a <strong><?= e($meseAnno($fine->modify('-1 day'))) ?></strong>:
    i giorni in cui <?= $marte ? 'Marte e i pianeti lenti fanno' : 'i pianeti lenti, da Giove a Plutone, fanno' ?> un aspetto esatto
    <?= $nome !== '' ? 'alla carta <strong>' . e($nome) . '</strong>' : 'a questa carta' ?>. Le ore sono italiane.
  </p>

  <?php if ($ignota): ?>
    <p class="lampo">
      L'ora di nascita non &egrave; nota: mancano l'Ascendente, il Medio Cielo e la Luna, che in un giorno si sposta di
      tredici gradi. Anche per gli altri punti le date sono indicative.
    </p>
  <?php elseif ($circa): ?>
    <p class="lampo">
      L'ora di nascita &egrave; approssimativa. Le date sull'Ascendente e sul Medio Cielo possono spostarsi di settimane:
      quattro minuti di nascita valgono un grado.
    </p>
  <?php endif; ?>

  <form method="get" action="<?= e(url($base)) ?>" class="filtri">
    <label for="da" class="tenue piccolo">Dodici mesi da:</label>
    <input type="month" id="da" name="da" value="<?= e($inizio->format('Y-m')) ?>" min="1802-01" max="2396-12"
           pattern="[0-9]{4}-[0-9]{2}" placeholder="2027-01">
    <label class="scelta-marte"><input type="checkbox" name="marte" value="1"<?= $marte ? ' checked' : '' ?>> anche Marte</label>
    <button type="submit" class="bottone">Mostra</button>
  </form>

  <?php if ($date !== []): ?>
    <p class="azioni">
      <a class="bottone bottone-primo" href="<?= e($indirizzo($inizio, $marte, '/carta/' . $gettone . '/transiti.ics')) ?>" download>Aggiungi al calendario</a>
    </p>
    <p class="nota-piccola">
      Scarica un file <code>.ics</code> con <?= count($date) === 1 ? 'una data' : e((string) count($date)) . ' date' ?>, da aprire con Google
      Calendar, Apple o Outlook. Contiene le date e il nome, non l'indirizzo della carta.
    </p>
  <?php endif; ?>

  <?php if ($righe === []): ?>
    <p class="condotto">In questi dodici mesi nessun pianeta lento si avvicina a meno di un grado da un aspetto esatto.</p>
  <?php else: ?>
  <h2>A colpo d'occhio</h2>
  <p class="condotto">La striscia &egrave; il tempo in cui il transito sta entro un grado; la tacca &egrave; il giorno esatto.</p>
  <div class="striscia-tempo">
    <div class="striscia-riga striscia-mesi" aria-hidden="true"><span></span>
      <span class="striscia-dodici"><?php for ($i = 0; $i < 12; $i++): $m = $inizio->modify("+{$i} months"); ?><i><?= e(mb_substr(T::MESI[(int) $m->format('n')], 0, 3)) ?></i><?php endfor; ?></span>
    </div>
    <?php foreach ($righe as $tratti): $x = $tratti[0]; $natura = $aspetti[$x['aspetto']]['natura']; ?>
      <div class="striscia-riga">
        <span class="striscia-nome aspetto-<?= e($natura) ?>"><?= glifo($x['corpo']) ?><?= glifo($aspetti[$x['aspetto']]['glifo']) ?>
          <span><?= e(Transiti::nome($x)) ?></span></span>
        <svg class="striscia aspetto-<?= e($natura) ?>" viewBox="0 0 1200 20" preserveAspectRatio="none" aria-hidden="true">
          <?php for ($i = 1; $i < 12; $i++): $g = $scala($inizio->modify("+{$i} months")->getTimestamp() / 86400.0 + 2440587.5); ?><path class="striscia-mese" d="M<?= $g ?> 0V20"/><?php endfor; ?>
          <?php foreach ($tratti as $y): $s = $scala($y['da'] ?? 0.0); $d = $scala($y['a'] ?? INF); ?>
            <rect x="<?= $s ?>" y="6" width="<?= max(3.0, round($d - $s, 1)) ?>" height="8" fill="currentColor" opacity=".45"/>
            <?php foreach ($y['esatti'] as $z): if ($z['jd'] >= $jdDa && $z['jd'] < $jdA): ?><path class="striscia-esatto" d="M<?= $scala($z['jd']) ?> 1V19"/><?php endif; endforeach; ?>
          <?php endforeach; ?>
          <?php if ($adesso >= $jdDa && $adesso < $jdA): ?><path class="striscia-oggi" d="M<?= $scala($adesso) ?> 0V20"/><?php endif; ?>
        </svg>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($perMese !== []): ?>
    <h2>Le date <span class="conteggio"><?= e((string) count($date)) ?></span></h2>
    <?php foreach ($perMese as $chiave => $elenco): ?>
      <h3 class="calendario-mese"><?= e($meseAnno(new \DateTimeImmutable($chiave . '-01'))) ?></h3>
      <ol class="calendario-date">
        <?php foreach ($elenco as $x): $t = Mondo::locale($x['esatto']['jd'], T::FUSO); $e1 = $x['esatto']; ?>
          <li>
            <a class="calendario-giorno" href="<?= e(url('/carta/' . $gettone . '/transiti') . '?data=' . $t->format('Y-m-d')) ?>"
               aria-label="<?= e('Il cielo del ' . $t->format('j/n/Y') . ' sopra la carta') ?>"><strong><?= e($t->format('j')) ?></strong>
              <small><?= e(mb_substr(T::MESI[(int) $t->format('n')], 0, 3)) ?></small></a>
            <div>
              <p class="calendario-nome aspetto-<?= e($aspetti[$x['aspetto']]['natura']) ?>">
                <?= glifo($aspetti[$x['aspetto']]['glifo']) ?> <?= e(Transiti::nome($x)) ?>
                <?php if ($e1['di'] > 1): ?><span class="bollino">passaggio <?= e($e1['n'] . ' di ' . $e1['di']) ?></span><?php endif; ?>
              </p>
              <p><?= e(T::frase($corpus, $x)) ?></p>
              <p class="tenue piccolo">Esatto alle <?= e($t->format('H:i')) ?><?= $e1['retrogrado'] ? ', in moto retrogrado' : '' ?>. Entro un grado <?= e(T::periodo($x)) ?>.</p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($senzaData !== []): ?>
    <h2>In corso, senza giorno esatto <span class="conteggio"><?= e((string) count($senzaData)) ?></span></h2>
    <p class="condotto">In questi mesi stanno entro un grado, ma il momento esatto cade prima o dopo, oppure non arriva: il pianeta si ferma e torna indietro.</p>
    <ul class="calendario-altri">
      <?php foreach ($senzaData as $x): ?>
        <li><span class="aspetto-<?= e($aspetti[$x['aspetto']]['natura']) ?>"><?= glifo($aspetti[$x['aspetto']]['glifo']) ?> <?= e(Transiti::nome($x)) ?></span>
          <span class="tenue piccolo"><?= e(T::periodo($x)) ?>;
            <?php if ($x['vicino'] !== null): ?>al pi&ugrave; vicino, <?= e(number_format($x['vicino']['orbe'], 1, ',', '')) ?>&deg; <?= e(T::il($x['vicino']['jd'])) ?>
            <?php else: ?>esatto <?= e(implode(' e ', array_map(static fn (array $z): string => T::il($z['jd']), $x['esatti']))) ?><?php endif; ?></span></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <nav class="azioni calendario-salti" aria-label="Altri periodi">
    <?php if ((int) $inizio->format('Y') > 1802): ?><a class="bottone" href="<?= e($indirizzo($inizio->modify('-12 months'), $marte, $base)) ?>">&larr; i dodici mesi prima</a><?php endif; ?>
    <?php if ((int) $inizio->format('Y') < 2396): ?><a class="bottone" href="<?= e($indirizzo($fine, $marte, $base)) ?>">i dodici mesi dopo &rarr;</a><?php endif; ?>
  </nav>

  <p class="nota-piccola">
    Aspetti maggiori ai dieci pianeti<?= $ignota ? '' : ', all\'Ascendente e al Medio Cielo' ?>. Il Sole, Mercurio, Venere e la Luna in transito non ci sono:
    farebbero centinaia di date. Sono chiavi di lettura, non previsioni.
    <a href="<?= e(url('/carta/' . $gettone . '/transiti')) ?>">Il cielo di un giorno solo</a> &middot;
    <a href="<?= e(url('/carta/' . $gettone . '/effemeride') . '?da=' . $inizio->format('Y-m')) ?>">gli stessi mesi in un grafico</a> &middot;
    <a href="<?= e(url(\App\Archivio\Archivio::indirizzoDi($gettone))) ?>">torna alla carta</a>
  </p>
</article>
