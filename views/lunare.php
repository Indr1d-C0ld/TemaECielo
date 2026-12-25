<?php
/**
 * La rivoluzione lunare in corso, o quella di un giorno scelto, e le prossime.
 *
 * @var array<string,mixed> $carta @var array<string,mixed> $luogo @var array<string,string> $altrove @var string $perso
 * @var list<array{jd:float,asc:float}> $lunari @var int $attuale @var float $quando @var string $scelta
 * @var array<string,mixed>|null $tema @var list<array<string,mixed>> $lettura @var list<array<string,mixed>> $incrociati
 */
use App\Astro\Corpi;
use App\Controllers\TransitiController as T;
use App\Grafica\RuotaTema;
use App\Mondo\Mondo;

$rom = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
$base = '/carta/' . $carta['gettone'] . '/lunare';
$ora = static fn (float $jd): \DateTimeImmutable => Mondo::locale($jd, $luogo['fuso']);
$giorno = static fn (float $jd): string => $ora($jd)->format('j') . ' ' . T::MESI[(int) $ora($jd)->format('n')] . ' ' . $ora($jd)->format('Y');
$link = static fn (float $jd): string => url($base) . '?' . http_build_query(['data' => $ora($jd)->format('Y-m-d')] + $altrove);
$questa = $lunari[$attuale];
$poi = $lunari[$attuale + 1] ?? null;
$chi = $carta['nome'] !== '' ? $carta['nome'] : 'questa carta';
?>
<article class="cartiglio">
  <p class="occhiello">Come la carta si muove nel tempo</p>
  <h1>Rivoluzione lunare</h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <p class="condotto">
    Ogni ventisette giorni la Luna torna sul grado che aveva alla nascita: per <strong><?= e($chi) ?></strong>,
    <?php $lunaNatale = $carta['tema']['corpi']['luna']; ?>
    <?= $carta['ignota'] ? 'intorno a ' . (int) fmod((float) $lunaNatale['lon'], 30.0) . '&deg; ' . e(Corpi::segni()[(int) $lunaNatale['segno']]['nome']) : e((string) $lunaNatale['posizione']) ?>.
    <?php if (!$carta['ignota']): ?>La carta di quell'istante si legge come il tono del mese che comincia.<?php endif; ?>
  </p>

  <?php if ($perso !== ''): ?>
    <p class="lampo lampo-attento">Non trovo &laquo;<?= e($perso) ?>&raquo;. La carta resta eretta per il luogo di nascita: prova con il nome di un comune.</p>
  <?php endif; ?>
  <?php if ($carta['ignota']): ?>
    <p class="lampo">
      L'ora di nascita non &egrave; nota, e in un giorno la Luna fa tredici gradi: il ritorno pu&ograve; cadere mezza giornata
      prima o dopo. Le date qui sotto sono indicative; la carta e il suo Ascendente non si possono calcolare.
    </p>
  <?php elseif ($carta['circa']): ?>
    <p class="lampo">
      L'ora di nascita &egrave; approssimativa. Un'ora di differenza alla nascita sposta il ritorno di circa un'ora, e
      l'Ascendente di mezzo segno o pi&ugrave;: prendi con cautela Ascendente e case.
    </p>
  <?php endif; ?>

  <form method="get" action="<?= e(url($base)) ?>" class="filtri lunare-modulo">
    <label for="data" class="tenue piccolo">Un altro giorno:</label>
    <input type="date" id="data" name="data" value="<?= e($scelta) ?>" min="<?= e($carta['nascita']) ?>" max="2397-12-31">
    <?php if (!$carta['ignota']): ?>
      <label for="luogo" class="tenue piccolo">Dove:</label>
      <div class="cerca">
        <input type="search" id="luogo" name="luogo" maxlength="120" autocomplete="off" role="combobox"
               aria-expanded="false" aria-controls="risultati-luogo" aria-autocomplete="list"
               placeholder="<?= e($carta['luogo']) ?>" value="<?= e($altrove['luogo'] ?? '') ?>">
        <input type="hidden" id="luogo_era" name="luogo_era" value="<?= e($altrove['luogo_era'] ?? '') ?>">
        <input type="hidden" id="luogo_id" name="luogo_id" value="<?= e($altrove['luogo_id'] ?? '') ?>">
        <ul class="risultati" id="risultati-luogo" role="listbox" hidden></ul>
      </div>
    <?php endif; ?>
    <button type="submit" class="bottone">Mostra</button>
    <?php if ($scelta !== '' || $altrove !== []): ?><a class="bottone" href="<?= e(url($base)) ?>">Torna a oggi</a><?php endif; ?>
  </form>

  <?php if ($tema !== null): ?>
    <h2><?= $scelta === '' ? 'Il mese in corso' : 'Il mese scelto' ?></h2>
    <p class="condotto">
      Comincia il <strong><?= e($giorno($questa['jd'])) ?></strong> alle <strong><?= e($ora($questa['jd'])->format('H:i')) ?></strong><?php
      if ($poi !== null): ?> e dura fino al <?= e($giorno($poi['jd'])) ?><?php endif; ?>.
      La carta &egrave; eretta per <?= e($luogo['nome']) ?>, con l'ora di l&igrave;<?= $altrove === [] ? '' : ' (' . e($ora($questa['jd'])->format('P')) . ')' ?>.
      <?php if ($altrove === []): ?><span class="tenue">Se vivi altrove, scrivi dove: cambiano l'Ascendente e le case.</span><?php endif; ?>
    </p>

    <section class="lettura">
      <?php foreach ($lettura as $v): ?>
        <article class="voce<?= $v['perche'] === 'angolare' ? ' voce-angolare' : '' ?>" data-corpi="<?= e(implode(' ', $v['corpi'])) ?>">
          <h3><?= e($v['titolo']) ?> <span class="voce-perche"><?= e($v['perche']) ?></span></h3>
          <p><?= e($v['corpo']) ?></p>
        </article>
      <?php endforeach; ?>
    </section>

    <figure class="ruota-riquadro">
      <?= (new RuotaTema($carta['tema'], false, null, $tema, $incrociati))->disegna() ?>
      <figcaption>Al centro la carta natale, nella corona esterna la rivoluzione lunare del <?= e($ora($questa['jd'])->format('j/n/Y')) ?>.</figcaption>
    </figure>

    <div class="tabella-scorre">
      <table class="griglia fitta">
        <thead><tr><th>Corpo</th><th>Nella lunare</th><th class="destra">Casa</th></tr></thead>
        <tbody>
        <?php foreach (Corpi::dieci() as $k): if (!isset($tema['corpi'][$k])) { continue; } $c = $tema['corpi'][$k]; ?>
          <tr><td><?= glifo($k) ?> <?= e((string) $c['nome']) ?></td>
            <td class="num"><?= e((string) $c['posizione']) ?><?= $c['retrogrado'] ? ' ℞' : '' ?></td>
            <td class="num destra"><?= e($rom[(int) $c['casa']]) ?></td></tr>
        <?php endforeach; ?>
        <?php foreach (['asc' => 'Ascendente', 'mc' => 'Medio Cielo'] as $k => $nome): ?>
          <tr><td><?= e($nome) ?></td><td class="num"><?= e((string) $tema['punti'][$k]['posizione']) ?></td><td></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <h2>I contatti pi&ugrave; stretti con la carta natale</h2>
    <?php if ($incrociati === []): ?>
      <p class="condotto tenue">Nessuno entro gli orbi.</p>
    <?php else: ?>
      <div class="tabella-scorre">
        <table class="griglia fitta">
          <thead><tr><th>Nella lunare</th><th>Aspetto</th><th>Natale</th><th class="destra">Orbe</th></tr></thead>
          <tbody>
          <?php foreach (array_slice($incrociati, 0, 10) as $a): ?>
            <tr><td><?= e((string) $a['nome_b']) ?></td>
              <td class="aspetto-<?= e((string) $a['natura']) ?>"><?= glifo((string) $a['glifo']) ?> <?= e((string) $a['aspetto_nome']) ?></td>
              <td><?= e((string) $a['nome_a']) ?></td>
              <td class="num destra"><?= e(number_format((float) $a['orbe'], 2, ',', '')) ?>&deg;</td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <h2>I ritorni della Luna</h2>
  <div class="tabella-scorre">
    <table class="griglia fitta">
      <thead><tr><th>Giorno</th><?php if (!$carta['ignota']): ?><th>Ora</th><th>Ascendente</th><?php endif; ?></tr></thead>
      <tbody>
      <?php foreach ($lunari as $i => $l): if ($i < $attuale) { continue; } ?>
        <tr<?= $i === $attuale ? ' class="riga-attuale"' : '' ?>>
          <?php if ($carta['ignota']): ?>
            <td><?= e($giorno($l['jd'])) ?></td>
          <?php else: ?>
            <td><?php if ($i === $attuale): ?><strong><?= e($giorno($l['jd'])) ?></strong><?php else: ?><a href="<?= e($link($l['jd'])) ?>" rel="nofollow"><?= e($giorno($l['jd'])) ?></a><?php endif; ?></td>
            <td class="num"><?= e($ora($l['jd'])->format('H:i')) ?></td>
            <td><?= e(Corpi::formatta($l['asc'], false)) ?></td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <p class="nota-piccola">
    Sono chiavi di lettura, non previsioni.
    <a href="<?= e(url('/carta/' . $carta['gettone'] . '/derivate')) ?>">Rivoluzione solare e altre carte del tempo</a> &middot;
    <a href="<?= e(url(\App\Archivio\Archivio::indirizzoDi($carta['gettone']))) ?>">torna alla carta</a>
  </p>
</article>
