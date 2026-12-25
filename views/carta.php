<?php
/**
 * Il risultato.
 *
 * L'ordine e' quello di chi apre la carta: prima il disegno e la sintesi, che si
 * vedono senza scorrere; poi un indice che resta in cima; poi le parole; in fondo
 * le tavole, richiudibili, per chi vuole i numeri.
 *
 * @var array<string,mixed> $soggetto
 * @var array<string,mixed> $tema
 * @var string $gettone
 */
$rom = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
$ignota = ($tema['carta']['ora_ignota'] ?? false) === true;
$inatt  = static fn (string $k): bool => in_array($k, $tema['carta']['inattendibili'] ?? [], true);
// Catene di dispositori e manico arrivano come chiavi interne («mercurio»): in
// pagina va il nome, «Mercurio».
$nomeDi = static fn (string $k): string => (string) (\App\Astro\Corpi::elenco()[$k]['nome'] ?? ucfirst($k));

$offsetTesto = sprintf('%s%02d:%02d',
    (int) $soggetto['offset_minuti'] < 0 ? '-' : '+',
    intdiv(abs((int) $soggetto['offset_minuti']), 60),
    abs((int) $soggetto['offset_minuti']) % 60);
?>
<?php
$scheda = $scheda ?? null;
$archivio = $scheda !== null && (int) $scheda['pubblicata'] === 1;
// Una carta d'archivio si rilegge al suo indirizzo pubblico, non al gettone.
$indirizzo = $archivio ? '/archivio/' . $scheda['slug'] : '/carta/' . $gettone;
// Un evento o una fondazione non «nascono»: le frasi sull'ora lo rispettano.
$diCosa = match ($scheda['tipo'] ?? '') {
    'evento'  => 'dell\'evento',
    'nazione' => 'della fondazione',
    default   => 'di nascita',
};
$occhiello = match ($scheda['tipo'] ?? '') {
    'evento'  => 'Carta di evento',
    'nazione' => 'Carta di fondazione',
    default   => 'Tema natale',
};
?>
<article class="cartiglio">
  <p class="occhiello"><?= e($occhiello) ?><?= $archivio ? ' &middot; <a href="' . e(url('/archivio')) . '">archivio</a>' : '' ?></p>
  <h1><?= e($scheda !== null ? (string) $scheda['nome'] : ($soggetto['nome'] !== '' ? $soggetto['nome'] : 'Carta anonima')) ?></h1>
  <div class="filetto"><i></i><span>&#10022;</span><i></i></div>

  <p class="carta-quando">
    <?= e(date('j/n/Y', strtotime((string) $soggetto['data_nascita']))) ?>,
    <?= $soggetto['ora_nascita'] !== null
        ? 'ore ' . e(substr((string) $soggetto['ora_nascita'], 0, 5)) . (($soggetto['precisione_ora'] ?? '') === 'approssimativa' ? ' circa' : '')
        : 'ora ignota' ?>
    &middot; <?= e($soggetto['luogo_nome']) ?>
  </p>

  <?php if (\App\Auth\Auth::amministratore()): ?>
    <p class="nota-piccola"><a href="<?= e(url('/admin/carte/' . $gettone)) ?>"><?= $scheda !== null ? 'Modifica la scheda d\'archivio' : 'Metti questa carta nell\'archivio' ?></a></p>
  <?php endif; ?>

  <?php if ($ignota): ?>
    <p class="lampo lampo-attento">
      <strong>L'ora <?= e($diCosa) ?> non &egrave; nota.</strong>
      Questa &egrave; una <em>carta solare</em>: il Sole in cuspide di prima casa, case per segni
      interi. Ascendente, Medio Cielo, cuspidi, Parte di Fortuna e Vertex
      <strong>non sono attendibili</strong> e sono segnati come tali. Le posizioni dei corpi,
      invece, valgono: sotto trovi di quanto si sono mossi nelle ventiquattro ore.
    </p>
  <?php endif; ?>

  <?php
    $ripiego = (array) ($tema['carta']['effemeride_ripiego'] ?? []);
    $mancanti = array_map(
        static fn (string $k): string => (string) (\App\Astro\Corpi::elenco()[$k]['nome'] ?? $k),
        array_keys((array) ($tema['errori_corpi'] ?? [])),
    );
  ?>
  <?php if ($ripiego !== [] || $mancanti !== []): ?>
    <p class="lampo lampo-attento">
      Questa data sta al margine dell'arco coperto dai file delle effemeridi.
      <?php if ($ripiego !== []): ?>
        Per <?= e(implode(', ', $ripiego)) ?> il calcolo &egrave; passato al modello analitico di
        Moshier: preciso a meno di un secondo d'arco per i pianeti, ma non &egrave; quello delle altre posizioni.
      <?php endif; ?>
      <?php if ($mancanti !== []): ?>
        <?= e(implode(', ', $mancanti)) ?> non <?= count($mancanti) === 1 ? '&egrave; calcolabile' : 'sono calcolabili' ?>
        per questa data, e <?= count($mancanti) === 1 ? 'manca' : 'mancano' ?> dalla carta.
      <?php endif; ?>
    </p>
  <?php endif; ?>

  <?php if (($soggetto['precisione_ora'] ?? '') === 'approssimativa'): ?>
    <p class="lampo lampo-attento">
      <strong>L'ora <?= e($diCosa) ?> &egrave; approssimativa.</strong>
      L'Ascendente si sposta di circa un grado ogni quattro minuti, e le cuspidi con lui:
      un quarto d'ora di incertezza basta a cambiare il segno che sorge o la casa di un pianeta
      vicino a una cuspide. Le posizioni dei corpi restano valide; case e angoli vanno presi con cautela.
    </p>
  <?php endif; ?>

  <?php if (($tema['carta']['case_degeneri'] ?? false) === true): ?>
    <p class="lampo lampo-attento">
      A questa latitudine il sistema di case scelto non ha soluzione &mdash; oltre i circoli
      polari certe cuspidi non esistono. La libreria ha ripiegato su un sistema alternativo:
      per una carta coerente, rifai il calcolo scegliendo <em>Segni Interi</em> o <em>Porfirio</em>.
    </p>
  <?php endif; ?>

  <div class="colpo-d-occhio" id="carta">
  <figure class="ruota-riquadro">
    <?= (new \App\Grafica\RuotaTema($tema))->disegna() ?>
    <?= (new \App\Grafica\RuotaTema($tema, tascabile: true))->disegna() ?>
    <figcaption>
      <span class="solo-largo">Ascendente a sinistra, case in senso antiorario. Il glifo di un pianeta pu&ograve;
      essere spostato per far posto ai vicini: la linea sottile che lo unisce alla tacca dice il grado vero.</span>
      <span class="solo-stretto">Sul telefono la ruota mostra i dieci pianeti e il Nodo Nord, con il grado intero:
      i primi e gli altri punti sono in <a href="#posizioni">Posizioni</a>.</span>
      <a href="<?= e(url('/carta/' . $gettone . '/ruota.svg')) ?>" download>Scarica la ruota completa</a>.
    </figcaption>
  </figure>
  <aside class="sintesi" aria-labelledby="sintesi-titolo">
    <h2 id="sintesi-titolo">In sintesi</h2>
    <dl>
      <?php foreach (\App\Corpus\Sintesi::monta($tema) as $v): ?>
        <div<?= $v['corpo'] !== '' ? ' data-corpo="' . e($v['corpo']) . '"' : '' ?>>
          <dt><?= e($v['eti']) ?></dt>
          <dd><?= $v['glifo'] !== '' ? glifo($v['glifo']) . ' ' : '' ?><?= e($v['valore']) ?>
            <?php if ($v['nota'] !== ''): ?><small><?= e($v['nota']) ?></small><?php endif; ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </aside>
  </div>

  <nav class="indice-carta" aria-label="Indice della carta">
    <ul>
      <li><a href="#carta">Ruota</a></li>
      <?php if (($ritratto ?? null) !== null && count($ritratto['sezioni']) > 1): ?><li><a href="#ritratto">Ritratto</a></li><?php endif; ?>
      <?php if ((($lettura ?? null) !== null && $lettura['sezioni'] !== []) || ($mondana ?? null) !== null): ?><li><a href="#lettura">Lettura</a></li><?php endif; ?>
      <li><a href="#cielo">Cielo</a></li>
      <li><a href="#posizioni">Posizioni</a></li>
      <li><a href="#dignita">Dignit&agrave;</a></li>
      <li><a href="#aspetti">Aspetti</a></li>
      <li><a href="#bilanci">Bilanci</a></li>
      <li><a href="#altre-carte">Altre carte</a></li>
    </ul>
  </nav>

  <?php if ($scheda !== null): ?>
    <div class="scheda-archivio">
      <?php if (trim((string) $scheda['nota']) !== ''): ?>
        <div class="prosa"><?= \App\Support\Markdown::rendi((string) $scheda['nota']) ?></div>
      <?php endif; ?>
      <p class="scheda-fonte">
        <span class="bollino rodden-<?= e(strtolower((string) $scheda['rodden'])) ?>"
              title="<?= e(\App\Archivio\Archivio::RODDEN[$scheda['rodden']][1] ?? '') ?>">Rodden <?= e((string) $scheda['rodden']) ?></span>
        <?= e(\App\Archivio\Archivio::RODDEN[$scheda['rodden']][0] ?? '') ?>
        <?php if ((string) $scheda['fonte'] !== ''): ?>&middot; <?= e((string) $scheda['fonte']) ?><?php endif; ?>
        <?php if ((string) $scheda['url_fonte'] !== ''): ?>
          &middot; <a href="<?= e((string) $scheda['url_fonte']) ?>" rel="noopener noreferrer nofollow">fonte</a>
        <?php endif; ?>
      </p>
      <?php if (in_array($scheda['rodden'], ['C', 'DD'], true)): ?>
        <p class="tenue piccolo">Con un'ora incerta, Ascendente, Medio Cielo e case vanno presi con cautela; i pianeti nei segni no.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <dl class="anagrafe">
    <div><dt>Data</dt><dd><?= e(date('j/n/Y', strtotime((string) $soggetto['data_nascita']))) ?></dd></div>
    <div><dt>Ora locale</dt><dd>
      <?= $soggetto['ora_nascita'] !== null ? e(substr((string) $soggetto['ora_nascita'], 0, 5)) : 'ignota' ?>
      <?php if (($soggetto['precisione_ora'] ?? '') === 'approssimativa'): ?><span class="tenue">circa</span><?php endif; ?>
      <?php if ($soggetto['ora_nascita'] !== null): ?>
        <span class="tenue"><?= e($offsetTesto) ?></span>
      <?php endif; ?>
    </dd></div>
    <div><dt>Luogo</dt><dd><?= e($soggetto['luogo_nome']) ?></dd></div>
    <div><dt>Coordinate</dt><dd class="num"><?= e(number_format(abs((float) $soggetto['lat']), 4, ',', '')) ?>&deg;
      <?= (float) $soggetto['lat'] >= 0 ? 'N' : 'S' ?>
      <?= e(number_format(abs((float) $soggetto['lon']), 4, ',', '')) ?>&deg;
      <?= (float) $soggetto['lon'] >= 0 ? 'E' : 'O' ?></dd></div>
    <div><dt>Fuso</dt><dd><?= e($soggetto['fuso']) ?></dd></div>
    <div><dt>Case</dt><dd><?= e((string) $tema['carta']['sistema_nome']) ?></dd></div>
  </dl>

  <?php if (($ritratto ?? null) !== null && count($ritratto['sezioni']) > 1): ?>
    <section class="ritratto" id="ritratto">
      <h2>Il ritratto</h2>
      <p class="condotto registro-spiega">
        La carta raccontata per intero, come la racconterebbe un astrologo: il temperamento, il
        nucleo, il pianeta che d&agrave; il tono, la forma del cielo. Accanto a ogni paragrafo, in
        piccolo, i fatti della carta da cui viene. Descrive tendenze, non un destino.
      </p>
      <?php foreach ($ritratto['sezioni'] as $s): ?>
        <h3 class="lettura-sezione"><?= e($s['titolo']) ?></h3>
        <?php if ($s['fatti'] !== ''): ?><p class="ritratto-fatti"><?= e($s['fatti']) ?></p><?php endif; ?>
        <?php foreach (explode("\n\n", $s['testo']) as $paragrafo): ?>
          <p class="ritratto-testo"><?= e($paragrafo) ?></p>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>

  <?php if (($lettura ?? null) !== null && $lettura['sezioni'] !== []): ?>
    <section class="lettura" id="lettura">
      <h2>La lettura</h2>
      <div class="linguette" role="tablist" aria-label="Registro interpretativo">
        <?php foreach (['tradizionale' => 'Tradizionale', 'moderno' => 'Moderna'] as $reg => $eti): ?>
          <a class="linguetta" role="tab" href="<?= e(url($indirizzo . '?registro=' . $reg) . '#lettura') ?>"
             aria-selected="<?= $registro === $reg ? 'true' : 'false' ?>"><?= e($eti) ?></a>
        <?php endforeach; ?>
      </div>

      <p class="condotto registro-spiega">
        <?php if ($registro === 'tradizionale'): ?>
          Lettura nel registro <strong>tradizionale</strong>: dignit&agrave;, signorie, qualit&agrave;
          elementari, i sette pianeti visibili in primo piano. Il linguaggio &egrave; quello di Tolomeo
          e di Lilly, e i tre pianeti moderni compaiono come chiose.
        <?php else: ?>
          Lettura nel registro <strong>moderno</strong>: archetipi, processo psicologico, funzioni
          della persona. Il linguaggio &egrave; quello del Novecento, da Rudhyar in avanti.
        <?php endif; ?>
      </p>

      <?php foreach ($lettura['sezioni'] as $sezione): ?>
        <h3 class="lettura-sezione"><?= $sezione['titolo'] ?></h3>
        <?php foreach ($sezione['voci'] as $v): ?>
          <article class="voce voce-<?= e($v->fonte) ?>"
                   <?= $v->soggetti !== [] ? 'data-corpi="' . e(implode(' ', $v->soggetti)) . '"' : '' ?>>
            <h4>
              <?= e($v->titolo) ?>
              <?php if ($v->perche !== ''): ?>
                <span class="voce-perche"><?= e($v->perche) ?></span>
              <?php endif; ?>
            </h4>
            <p><?= e($v->corpo) ?></p>
          </article>
        <?php endforeach; ?>
      <?php endforeach; ?>

      <p class="nota-piccola">
        <?php
        $c = $lettura['conteggio'];
        $tot = $c['scritte'] + $c['composte'];
        ?>
        Di <?= e((string) $tot) ?> passaggi, <?= e((string) $c['scritte']) ?>
        <?= $c['scritte'] === 1 ? '&egrave;' : 'sono' ?> scritt<?= $c['scritte'] === 1 ? 'o' : 'i' ?> a mano
        e <?= e((string) $c['composte']) ?> compost<?= $c['composte'] === 1 ? 'o' : 'i' ?> dai frammenti
        del corpus &mdash; li riconosci dal filetto pi&ugrave; tenue a sinistra.
        Il corpus cresce: le voci pi&ugrave; frequenti vengono scritte per prime.
      </p>
    </section>
  <?php endif; ?>

  <?php if (($mondana ?? null) !== null): ?>
    <div id="lettura"><?= vista('partials/lettura-mondiale', ['lettura' => $mondana]) ?></div>
  <?php endif; ?>

  <h2 id="cielo">Il cielo di quell'istante</h2>
  <?php
  $altSole = (float) ($tema['corpi']['sole']['altezza'] ?? -90);
  $descCielo = \App\Cielo\Volta::cielo($altSole);
  ?>
  <figure class="volta-riquadro">
    <?= (new \App\Grafica\VoltaCeleste($tema))->disegna() ?>
    <figcaption>
      Non lo zodiaco: il cielo vero, visto da <?= e($soggetto['luogo_nome']) ?> in quell'istante.
      Zenit al centro, orizzonte sul bordo, <strong>est a sinistra</strong> &mdash; una carta
      del cielo si guarda tenendola sopra la testa, e rispetto a una mappa del terreno i punti
      cardinali sono specchiati.
      <?php if ($altSole > -6.0): ?>
        <br><strong>Il Sole era a <?= e(number_format($altSole, 0, ',', '')) ?>&deg; sull'orizzonte
        (<?= e($descCielo['nome']) ?>): in cielo non si sarebbe visto quasi nulla di tutto questo.</strong>
        Le stelle sono disegnate ugualmente, molto attenuate, per mostrare dove stavano.
      <?php endif; ?>
      <a href="<?= e(url('/carta/' . $gettone . '/cielo.svg')) ?>" download>Scarica la volta celeste</a>.
    </figcaption>
  </figure>

  <?php if (($tema['fenomeni']['luna'] ?? null) !== null): ?>
    <?php $fl = $tema['fenomeni']['luna']; ?>
    <dl class="anagrafe">
      <div><dt>Fase lunare</dt><dd><?= e((string) $fl['fase_nome']) ?></dd></div>
      <div><dt>Illuminazione</dt><dd class="num"><?= e(number_format((float) $fl['illuminazione'] * 100, 0, ',', '')) ?>%</dd></div>
      <div><dt>Et&agrave; della Luna</dt><dd class="num">
        <?= $fl['eta_vera_giorni'] !== null
            ? e(number_format((float) $fl['eta_vera_giorni'], 1, ',', '')) . ' giorni'
            : e(number_format((float) $fl['eta_media_giorni'], 1, ',', '')) . ' giorni circa' ?>
      </dd></div>
      <?php if (($tema['giorno']['durata_giorno_ore'] ?? null) !== null): ?>
        <div><dt>Durata del giorno</dt><dd class="num">
          <?= e(number_format((float) $tema['giorno']['durata_giorno_ore'], 2, ',', '')) ?> ore</dd></div>
      <?php endif; ?>
      <?php if (($tema['sizigia'] ?? null) !== null): ?>
        <div><dt>Sizigia prenatale</dt><dd><?= e((string) $tema['sizigia']['tipo']) ?>
          a <?= e(\App\Astro\Corpi::formatta((float) $tema['sizigia']['lon'], false)) ?></dd></div>
      <?php endif; ?>
      <div><dt>Cielo</dt><dd><?= e((string) $descCielo['nome']) ?></dd></div>
    </dl>
  <?php endif; ?>

  <section class="tavole" id="tavole">
  <h2>Le tavole</h2>
  <p class="condotto">Tutti i numeri della carta. Ogni tavola si apre e si chiude toccando il titolo.</p>

  <details class="tavola" id="posizioni" open>
    <summary><h3>Posizioni</h3></summary>
  <div class="tabella-scorre">
    <table class="griglia">
      <thead><tr>
        <th></th><th>Corpo</th><th>Posizione</th><th class="destra">Casa</th>
        <th class="destra">Decl.</th><th class="destra">Vel.</th>
      </tr></thead>
      <tbody>
      <?php foreach ($tema['corpi'] as $chiave => $c):
        $iSeg = (int) $c['segno'];
        $el = \App\Astro\Corpi::segni()[$iSeg]['elemento']; ?>
        <tr data-corpo="<?= e($chiave) ?>">
          <td class="g"><?= glifo((string) (\App\Astro\Corpi::elenco()[$chiave]['glifo'] ?? 'stella'), $el) ?></td>
          <td><?= e((string) $c['nome']) ?></td>
          <td class="num"><?= e((string) $c['posizione']) ?>
            <?php if ($c['retrogrado']): ?><span class="retro" title="retrogrado"><?= glifo('retrogrado') ?></span><?php endif; ?>
          </td>
          <td class="num destra<?= $inatt('case') ? ' incerto' : '' ?>"><?= e($rom[(int) $c['casa']]) ?></td>
          <td class="num destra"><?= e(number_format((float) $c['decl'], 2, ',', '')) ?>&deg;</td>
          <td class="num destra"><?= e(number_format((float) $c['vel_lon'], 4, ',', '')) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  </details>

  <?php if ($ignota && isset($tema['arco_giornaliero'])): ?>
  <details class="tavola" id="arco" open>
    <summary><h3>Quanto si sono mossi quel giorno</h3></summary>
    <p class="condotto">
      Senza l'ora esatta, questo &egrave; il dato onesto: l'arco percorso da ogni corpo nelle
      ventiquattro ore. Dove il corpo non cambia segno, la sua posizione &egrave; certa comunque.
    </p>
    <div class="tabella-scorre">
      <table class="griglia">
        <thead><tr><th>Corpo</th><th>A mezzanotte</th><th>A fine giornata</th><th class="destra">Arco</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($tema['arco_giornaliero'] as $chiave => $a):
          if ($chiave === 'asc') { continue; } ?>
          <tr>
            <td><?= e(ucfirst($chiave)) ?></td>
            <td class="num"><?= e((string) $a['da_testo']) ?></td>
            <td class="num"><?= e((string) $a['a_testo']) ?></td>
            <td class="num destra"><?= e(number_format((float) $a['arco'], 2, ',', '')) ?>&deg;</td>
            <td><?= $a['cambia_segno']
                ? '<span class="bollino bollino-attento">cambia segno</span>'
                : '<span class="bollino bollino-bene">resta nel segno</span>' ?></td>
          </tr>
        <?php endforeach; ?>
        <tr class="incerto">
          <td>Ascendente</td><td colspan="3" class="tenue">percorre l'intero zodiaco in ventiquattro ore</td>
          <td><span class="bollino">indeterminabile</span></td>
        </tr>
        </tbody>
      </table>
    </div>
  </details>

  <?php endif; ?>

  <details class="tavola" id="dignita">
    <summary><h3>Dignit&agrave; e punteggi</h3></summary>
  <p class="condotto">
    La tavola di William Lilly (<em>Christian Astrology</em>, 1647) per i sette pianeti che conosceva: a
    sinistra quanto vale il grado in cui si trova, a destra in che condizione &egrave;. Ogni voce ha i suoi punti, e la
    somma &egrave; quella scritta. Non si contano gli aspetti esatti n&eacute; le stelle fisse, che Lilly aggiungeva.
  </p>
  <?php
    $voci = static fn (array $elenco): string => implode('', array_map(
        static fn (array $v): string => '<li>' . e((string) $v['nome'])
            . ' <span class="punteggio">' . e((int) $v['punti'] === 0 ? '0' : sprintf('%+d', (int) $v['punti'])) . '</span></li>',
        $elenco,
    ));
  ?>
  <div class="tabella-scorre">
    <table class="griglia tavola-dignita">
      <thead><tr><th>Pianeta</th><th>Dignit&agrave; essenziali</th><th>Condizione</th><th class="destra">Totale</th></tr></thead>
      <tbody>
      <?php foreach (\App\Astro\Corpi::sette() as $k):
        $c = $tema['corpi'][$k] ?? null;
        if (!isset($c['dignita'], $c['condizione'])) { continue; } ?>
        <tr data-corpo="<?= e($k) ?>">
          <td><?= e((string) $c['nome']) ?></td>
          <td><ul class="voci-punti"><?= $voci($c['dignita']['voci']) ?></ul></td>
          <td><ul class="voci-punti"><?= $voci($c['condizione']['voci']) ?></ul></td>
          <td class="num destra"><strong><?= e(sprintf('%+d', (int) $c['punteggio_totale'])) ?></strong></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($inatt('setta')): ?>
    <p class="nota-piccola">
      Senza l'ora <?= e($diCosa) ?> il punteggio delle dignit&agrave; non conta la casa, e usa i signori di
      triplicit&agrave; del giorno: non si sa se l'istante sia caduto di giorno o di notte.
    </p>
  <?php endif; ?>
  </details>

  <details class="tavola" id="punti">
    <summary><h3>Punti e assi</h3></summary>
  <div class="tabella-scorre">
    <table class="griglia">
      <thead><tr><th>Punto</th><th>Posizione</th><th class="destra">Casa</th></tr></thead>
      <tbody>
      <?php foreach ($tema['punti'] as $chiave => $p): ?>
        <tr class="<?= $inatt($chiave) ? 'incerto' : '' ?>">
          <td><?= e((string) $p['nome']) ?>
            <?php if ($inatt($chiave)): ?><span class="bollino">non attendibile</span><?php endif; ?>
          </td>
          <td class="num"><?= e((string) $p['posizione']) ?></td>
          <td class="num destra"><?= e($rom[(int) $p['casa']]) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  </details>

  <details class="tavola" id="aspetti">
    <summary><h3>Aspetti</h3> <?= '<span class="conteggio">' . e((string) $tema['aspetti']['conteggio']['totale']) . '</span>' ?></summary>
  <div class="tabella-scorre">
    <?= (new \App\Grafica\GrigliaAspetti($tema))->disegna() ?>
  </div>

  <div class="tabella-scorre">
    <table class="griglia fitta">
      <thead><tr>
        <th></th><th>Aspetto</th><th></th><th class="destra">Orbe</th>
        <th class="destra">Forza</th><th>Moto</th>
      </tr></thead>
      <tbody>
      <?php foreach ($tema['aspetti']['elenco'] as $a): ?>
        <tr data-corpi="<?= e($a['a'] . ' ' . $a['b']) ?>">
          <td><?= e((string) $a['nome_a']) ?></td>
          <td class="aspetto-<?= e((string) $a['natura']) ?>">
            <?= glifo((string) $a['glifo']) ?> <?= e((string) $a['aspetto_nome']) ?>
          </td>
          <td><?= e((string) $a['nome_b']) ?></td>
          <td class="num destra"><?= e(number_format((float) $a['orbe'], 2, ',', '')) ?>&deg;</td>
          <td class="num destra"><?= e(number_format((float) $a['forza'] * 100, 0, ',', '')) ?>%</td>
          <td class="tenue piccolo"><?= $a['applicativo'] === true ? 'applicativo'
              : ($a['applicativo'] === false ? 'separativo' : '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  </details>

  <?php
    $specchi = [
        'Paralleli' => (array) ($tema['aspetti']['declinazioni'] ?? []),
        'Antiscia'  => (array) ($tema['aspetti']['antiscia'] ?? []),
    ];
  ?>
  <?php if (array_filter($specchi) !== []): ?>
  <details class="tavola" id="paralleli">
    <summary><h3>Paralleli e antiscia</h3></summary>
    <p class="condotto">
      Legami che la longitudine da sola non mostra, entro un grado. Due corpi sono
      <strong>paralleli</strong> alla stessa declinazione, contro-paralleli a declinazioni opposte;
      sono in <strong>antiscia</strong> a gradi specchiati sull'asse dei solstizi, in contrantiscia
      su quello degli equinozi.
    </p>
    <div class="due">
      <?php foreach ($specchi as $titolo => $righe): ?>
        <div>
          <h4><?= e($titolo) ?> <span class="conteggio"><?= e((string) count($righe)) ?></span></h4>
          <?php if ($righe === []): ?>
            <p class="tenue">Nessuno entro un grado.</p>
          <?php else: ?>
            <div class="tabella-scorre">
              <table class="griglia fitta">
                <thead><tr><th></th><th>Legame</th><th></th><th class="destra">Orbe</th></tr></thead>
                <tbody>
                <?php foreach ($righe as $l): ?>
                  <tr data-corpi="<?= e($l['a'] . ' ' . $l['b']) ?>">
                    <td><?= e((string) $l['nome_a']) ?></td>
                    <td class="tenue"><?= e((string) $l['tipo_nome']) ?></td>
                    <td><?= e((string) $l['nome_b']) ?></td>
                    <td class="num destra"><?= e(number_format((float) $l['orbe'], 2, ',', '')) ?>&deg;</td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </details>
  <?php endif; ?>

  <details class="tavola" id="bilanci">
    <summary><h3>Bilanci, figura e signorie</h3></summary>
  <div class="due">
    <div>
      <h4 class="tavola-parte">Bilanci</h4>
      <?php
      $b = $tema['bilanci']['segni'];
      $massimo = max(max($b['elementi']), max($b['modalita']));
      foreach (['elementi' => $b['elementi'], 'modalit&agrave;' => $b['modalita']] as $titolo => $gruppo): ?>
        <h4><?= $titolo ?></h4>
        <?php foreach ($gruppo as $nome => $valore): ?>
          <div class="barra" data-quota="<?= e((string) (int) round($valore / max(0.001, $massimo) * 100)) ?>">
            <span class="barra-eti el-<?= e($nome) ?>"><?= e(ucfirst($nome)) ?></span>
            <span class="traccia"><i class="riemp riemp-<?= e($nome) ?>"></i></span>
            <span class="barra-val"><?= e(number_format((float) $valore, 1, ',', '')) ?></span>
          </div>
        <?php endforeach;
      endforeach; ?>

      <h4>Emisferi</h4>
      <?php $em = $tema['bilanci']['emisferi'] ?? null; ?>
      <?php if ($em === null): ?>
        <p class="tenue">Non determinabili: senza l'ora <?= e($diCosa) ?> non si sa dove stesse l'orizzonte,
          e quindi quali pianeti fossero sopra o sotto, a oriente o a occidente.</p>
      <?php else: ?>
      <table class="griglia definizioni">
        <tbody>
          <tr><th>Sopra l'orizzonte</th><td class="num"><?= e((string) $em['sopra_orizzonte']) ?> su 10</td></tr>
          <tr><th>A oriente</th><td class="num"><?= e((string) $em['est']) ?> su 10</td></tr>
          <tr><th>Quadranti</th><td class="num">
            <?= e(implode(' · ', array_map(
                static fn (string $r, int $n): string => $r . ' ' . $n,
                ['I', 'II', 'III', 'IV'], array_values($em['quadranti'])))) ?>
          </td></tr>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <div>
      <h4 class="tavola-parte">Figura e signorie</h4>
      <?php $f = $tema['bilanci']['figura']; ?>
      <p class="figura-nome"><?= e((string) $f['nome']) ?></p>
      <p class="condotto"><?= e((string) $f['descrizione']) ?></p>
      <p class="tenue piccolo">
        Ampiezza <?= e(number_format((float) $f['ampiezza'], 1, ',', '')) ?>&deg;,
        vuoto massimo <?= e(number_format((float) $f['vuoto_massimo'], 1, ',', '')) ?>&deg;<?php
        if ($f['manico'] !== null): ?>, manico: <?= e($nomeDi((string) $f['manico'])) ?><?php endif; ?>.
      </p>

      <?php
        $d = $tema['bilanci']['dispositori'];
      ?>
      <h4>Dispositori</h4>
      <?php if ($d['dispositori_finali'] !== []): ?>
        <p>Dispositore finale: <strong><?= e(implode(', ', array_map($nomeDi, $d['dispositori_finali']))) ?></strong>
           &mdash; governa l'intera catena della carta.</p>
      <?php elseif ($d['anelli'] !== []): ?>
        <p>Nessun dispositore finale. La catena si chiude in un anello:
           <strong><?= e(implode(' ↔ ', array_map($nomeDi, $d['anelli'][0]))) ?></strong>,
           pianeti che si governano a vicenda senza che nessuno comandi.</p>
      <?php else: ?>
        <p class="tenue">Catena non determinabile.</p>
      <?php endif; ?>

      <?php if ($tema['configurazioni'] !== []): ?>
        <h4>Configurazioni</h4>
        <ul class="configurazioni">
          <?php foreach ($tema['configurazioni'] as $c): ?>
            <li><strong><?= e((string) $c['nome']) ?></strong>
                &mdash; <?= e(implode(', ', $c['nomi'])) ?>.
                <span class="tenue"><?= e((string) $c['dettaglio']) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
  </details>

  <?php if (($tema['stelle'] ?? []) !== []): ?>
  <details class="tavola" id="stelle">
    <summary><h3>Stelle fisse in congiunzione</h3></summary>
    <p class="condotto">Entro un grado, con le posizioni precessate alla data della carta.</p>
    <div class="tabella-scorre">
      <table class="griglia fitta">
        <thead><tr><th>Stella</th><th>Corpo</th><th class="destra">Orbe</th></tr></thead>
        <tbody>
        <?php foreach ($tema['stelle'] as $s): ?>
          <tr><td><?= e((string) $s['stella']) ?></td>
              <td><?= e(match ((string) $s['corpo']) { 'asc' => 'Ascendente', 'mc' => 'Medio Cielo', default => $nomeDi((string) $s['corpo']) }) ?></td>
              <td class="num destra"><?= e(number_format((float) $s['orbe'], 2, ',', '')) ?>&deg;</td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </details>
  <?php endif; ?>

  </section>

  <nav class="derivati" id="altre-carte">
    <h2>Da questa carta</h2>
    <div class="azioni">
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/transiti')) ?>">Il cielo di oggi sopra questa carta</a>
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/calendario')) ?>">Calendario dei transiti, dodici mesi</a>
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/effemeride')) ?>">Effemeride grafica</a>
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/lunare')) ?>">Rivoluzione lunare, il mese in corso</a>
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/sinastria')) ?>">Confronta con un'altra carta, anche dell'archivio</a>
      <a class="bottone" href="<?= e(url('/carta/' . $gettone . '/derivate')) ?>">Le carte del tempo</a>
    </div>
  </nav>

  <?php if (!$archivio): ?>
  <div class="permalink">
    <h2>Il tuo indirizzo</h2>
    <p class="condotto">
      Questa carta vive qui. Conserva l'indirizzo: &egrave; l'unica chiave, non c'&egrave;
      nessun account da cui recuperarla.
    </p>
    <p class="permalink-url"><code><?= e(rtrim((string) \App\Core\Config::get('app.url_pubblico'), '/') . '/carta/' . $gettone) ?></code></p>
  </div>
  <?php endif; ?>

  <p class="tenue piccolo">
      Calcolata con Swiss Ephemeris <?= e((string) ($tema['meta']['versione_swe'] ?? '')) ?>
      in <?= e((string) ($tema['meta']['durata_ms'] ?? '?')) ?> ms
      &middot; &Delta;T <?= e(number_format((float) $tema['tempo']['delta_t_secondi'], 1, ',', '')) ?> s
      &middot; giorno giuliano <?= e(number_format((float) $tema['tempo']['jd_ut'], 5, ',', '')) ?>
  </p>

  <?php if (!($protetta ?? false) || \App\Auth\Auth::amministratore()): ?>
  <details class="avanzate cancella-carta">
    <summary>Cancella questa carta</summary>
    <form method="post" action="<?= e(url('/carta/' . $gettone . '/elimina')) ?>" class="modulo">
      <?= csrf() ?>
      <p class="aiuto">
        Si cancellano la carta e i dati di nascita. L'indirizzo smetter&agrave; di funzionare per
        chiunque l'abbia ricevuto, e non c'&egrave; modo di recuperarla.
      </p>
      <label class="scelta">
        <input type="checkbox" name="conferma" value="si" required>
        <span class="scelta-corpo"><span class="scelta-titolo">S&igrave;, cancellala per sempre</span></span>
      </label>
      <button type="submit" class="bottone bottone-male">Cancella</button>
    </form>
  </details>
  <?php endif; ?>
</article>
