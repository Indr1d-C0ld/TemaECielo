<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove dell'effemeride grafica e della rivoluzione lunare.
 *
 *   php tests/test_effemeride_lunare.php
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Astro\Corpi;
use App\Astro\Effemeride;
use App\Astro\Motore;
use App\Astro\Transiti;
use App\Controllers\EffemerideController;
use App\Controllers\LunareController;
use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Vista;
use App\Corpus\Lunare;
use App\Grafica\EffemerideGrafica;
use App\Mondo\Mondo;

$GLOBALS['__project_root'] = dirname(__DIR__);
Config::load(dirname(__DIR__));
Vista::percorso(dirname(__DIR__) . '/views');

// Un avviso di PHP dentro una pagina e' un difetto: qui diventa un errore.
set_error_handler(static function (int $n, string $m, string $f, int $r): bool {
    if ((error_reporting() & $n) === 0) { return false; }
    throw new ErrorException($m, 0, $n, $f, $r);
});

$passate = 0;
$fallite = 0;

function prova(string $titolo, callable $f): void
{
    global $passate, $fallite;
    try {
        $e = $f();
        if ($e === true) { $passate++; printf("  \033[0;32mOK \033[0m %s\n", $titolo); }
        else { $fallite++; printf("  \033[1;31mNO \033[0m %s\n        %s\n", $titolo, is_string($e) ? $e : 'falso'); }
    } catch (\Throwable $ex) {
        $fallite++; printf("  \033[1;31mERR\033[0m %s\n        %s\n", $titolo, $ex->getMessage());
    }
}

/** Le pagine scrivono la telemetria: si apre, si guarda, si annulla. */
function apri(callable $f, array $query): object
{
    Database::pdo()->beginTransaction();
    $_GET = $query;
    try {
        return $f(new Request(''));
    } finally {
        $_GET = [];
        Database::pdo()->rollBack();
    }
}

$corpo = static fn (object $r): string => (string) (new ReflectionProperty($r, 'corpo'))->getValue($r);
$annidata = static function (string $html): bool|string {
    foreach (['section', 'div', 'svg', 'g', 'dl', 'ul', 'form', 'article', 'nav', 'table', 'tr', 'td', 'span', 'p'] as $t) {
        $a = preg_match_all('/<' . $t . '[\s>]/', $html); $c = substr_count($html, '</' . $t . '>');
        if ($a !== $c) { return "$t: $a aperti, $c chiusi"; }
    }
    return !str_contains($html, ' style=') ?: 'stile in linea';
};
$jd = static fn (string $d): float => strtotime($d . ' UTC') / 86400.0 + 2440587.5;

echo "\n== L'effemeride, con un cielo inventato ==\n";

$solo = static fn (string $chi, callable $f): callable => static fn (string $c, float $t): float => $c === $chi ? $f($t) : 200.0;
$di = static fn (array $d, string $chi): array => array_values(array_filter($d['incroci'], static fn (array $x): bool => $x['corpo'] === $chi));

prova('Un giro di 180 gradi tocca i cinque aspetti del foglio da 45', static function () use ($solo, $di) {
    $d = $di(Effemeride::calcola($solo('giove', static fn (float $t): float => 5.0 + 0.5 * $t), 0.0, 370.0, 45, ['sole' => 10.0]), 'giove');
    $v = array_column($d, 'aspetto');
    $g = array_map(static fn (array $x): float => round($x['jd'], 3), $d);
    return ($v === ['congiunzione', 'semiquadrato', 'quadrato', 'sesquiquadrato', 'opposizione'] && $g === [10.0, 100.0, 190.0, 280.0, 370.0])
        || ($v === ['congiunzione', 'semiquadrato', 'quadrato', 'sesquiquadrato'] && $g === [10.0, 100.0, 190.0, 280.0]) ?: json_encode([$v, $g]);
});

prova('Con 90 e con 30 gradi gli aspetti sono quelli dichiarati', static function () use ($solo, $di) {
    $f = $solo('giove', static fn (float $t): float => 5.0 + 0.5 * $t);
    $a = array_column($di(Effemeride::calcola($f, 0.0, 365.0, 90, ['sole' => 10.0]), 'giove'), 'aspetto');
    $b = array_column($di(Effemeride::calcola($f, 0.0, 365.0, 30, ['sole' => 10.0]), 'giove'), 'aspetto');
    return ($a === ['congiunzione', 'quadrato'] && $b === ['congiunzione', 'semisestile', 'sestile', 'quadrato', 'trigono', 'quinconce']) ?: json_encode([$a, $b]);
});

prova('Il punto a cavallo dello zero dell\'Ariete non si perde e non si ripete', static function () use ($solo, $di) {
    $d = $di(Effemeride::calcola($solo('saturno', static fn (float $t): float => Corpi::norma(359.0 + 0.05 * $t)), 0.0, 60.0, 45, ['sole' => 0.2]), 'saturno');
    return (count($d) === 1 && abs($d[0]['jd'] - 24.0) < 1e-4) ?: json_encode($d);
});

prova('Un modulo inventato torna a 45', static fn () => isset(Effemeride::calcola(static fn (): float => 1.0, 0.0, 10.0, 7)['tempi']));

echo "\n== Il cielo vero ==\n";

$carta = (string) Database::valore("SELECT c.gettone FROM archivio a JOIN calcoli c ON c.id = a.calcolo_id WHERE a.slug = 'victor-hugo'");
$tema  = json_decode((string) Database::valore('SELECT esito FROM calcoli WHERE gettone = ?', [$carta]), true);
$ignota = (string) Database::valore("SELECT c.gettone FROM calcoli c WHERE JSON_EXTRACT(c.esito, '$.carta.ora_ignota') = true
    AND c.id IN (SELECT calcolo_id FROM archivio) LIMIT 1");
$m = new Motore();
[$da, $a] = [$jd('2027-01-01'), $jd('2028-01-01')];
$b = Transiti::bersagli($tema);

prova('Effemeride e calendario dicono le stesse date per gli aspetti che hanno in comune', static function () use ($m, $b, $da, $a) {
    $comuni = ['congiunzione', 'quadrato', 'opposizione'];
    $chiave = static fn (array $x, float $jd): string => $x['corpo'] . ' ' . $x['aspetto'] . ' ' . $x['bersaglio'] . ' ' . gmdate('Y-m-d H:i', Mondo::unix(round($jd * 720) / 720));
    $p = array_map(static fn (array $x): string => $chiave($x, $x['jd']), array_filter(
        $m->effemeride(['jd_da' => $da, 'jd_a' => $a, 'modulo' => 45, 'bersagli' => $b])['incroci'], static fn (array $x): bool => in_array($x['aspetto'], $comuni, true)));
    $q = array_map(static fn (array $x): string => $chiave($x, $x['esatto']['jd']), array_filter(
        Transiti::date($m->transiti(['corpi' => Transiti::LENTI, 'bersagli' => $b, 'jd_da' => $da, 'jd_a' => $a])['transiti'], $da, $a),
        static fn (array $x): bool => in_array($x['aspetto'], $comuni, true)));
    sort($p); sort($q);
    return ($p === $q && count($p) > 5) ?: json_encode([array_diff($p, $q), array_diff($q, $p)]);
});

prova('Saturno e Nettuno si uniscono il 20 febbraio 2026, come pubblicato', static function () use ($m, $jd) {
    $d = array_values(array_filter($m->effemeride(['jd_da' => $jd('2026-01-01'), 'jd_a' => $jd('2027-01-01'), 'modulo' => 45])['incroci'],
        static fn (array $x): bool => $x['corpo'] === 'saturno' && $x['bersaglio'] === 'nettuno' && $x['aspetto'] === 'congiunzione'));
    return (count($d) === 1 && gmdate('Y-m-d', Mondo::unix($d[0]['jd'])) === '2026-02-20') ?: json_encode($d);
});

$dove = ['lat' => (float) $tema['luogo']['lat'], 'lon' => (float) $tema['luogo']['lon']];
$lunari = $m->lunari(['longitudine' => $tema['corpi']['luna']['lon'], 'jd_da' => $da, 'jd_a' => $a] + $dove)['lunari'];

prova('In un anno tredici o quattordici ritorni, distanti un mese siderale', static function () use ($lunari) {
    for ($i = 1; $i < count($lunari); $i++) {
        $d = $lunari[$i]['jd'] - $lunari[$i - 1]['jd'];
        if ($d < 26.9 || $d > 27.9) { return "distanza $d"; }
    }
    return in_array(count($lunari), [13, 14], true) ?: (string) count($lunari);
});

prova('A ogni ritorno la Luna e\' sul grado natale, e l\'Ascendente e\' quello della carta', static function () use ($m, $lunari, $tema, $dove) {
    foreach (array_slice($lunari, 0, 3) as $l) {
        $q = new DateTimeImmutable('@' . Mondo::unix($l['jd']));
        $t = $m->tema(['anno' => (int) $q->format('Y'), 'mese' => (int) $q->format('n'), 'giorno' => (int) $q->format('j'),
            'ora_ut' => (int) $q->format('G') + (int) $q->format('i') / 60 + (int) $q->format('s') / 3600, 'alt' => 0, 'sistema_case' => 'placido'] + $dove, false, false);
        if (Corpi::distanza((float) $t['corpi']['luna']['lon'], (float) $tema['corpi']['luna']['lon']) > 0.0005) { return 'Luna altrove'; }
        if (Corpi::distanza((float) $t['punti']['asc']['lon'], $l['asc']) > 0.02) { return 'Ascendente ' . $t['punti']['asc']['lon'] . ' e ' . $l['asc']; }
    }
    return true;
});

echo "\n== Il disegno ==\n";

prova('Le etichette non si coprono, restano in ordine e dentro il foglio', static function () {
    foreach ([[5, 6, 7, 8], [595, 598, 599], [100, 300, 301, 302, 500], array_fill(0, 12, 20.0)] as $v) {
        $k = array_map(static fn (int $i): string => 'p' . $i, array_keys($v));
        $r = array_values(EffemerideGrafica::distanzia(array_combine($k, array_map(floatval(...), $v)), 17.0, 30.0, 590.0));
        if (min($r) < 30.0 || max($r) > 590.0) { return 'fuori: ' . json_encode($r); }
        for ($i = 1; $i < count($r); $i++) { if ($r[$i] - $r[$i - 1] < 16.9) { return json_encode($r); } }
    }
    return true;
});

prova('Nessuna linea attraversa il foglio quando il pianeta passa il bordo', static function () use ($m, $da, $a) {
    $svg = (new EffemerideGrafica($m->effemeride(['jd_da' => $da, 'jd_a' => $a, 'modulo' => 45]), 45, [], true))->disegna();
    preg_match_all('/points="([^"]+)"/', $svg, $p);
    foreach ($p[1] as $linea) {
        $y = array_map(static fn (string $x): float => (float) explode(',', $x)[1], explode(' ', $linea));
        for ($i = 1; $i < count($y); $i++) { if (abs($y[$i] - $y[$i - 1]) > 70 || $y[$i] < 27.9 || $y[$i] > 630.1) { return "salto a $y[$i]"; } }
    }
    return count($p[1]) > 9;
});

echo "\n== Le pagine ==\n";

$eff = new EffemerideController();
$lun = new LunareController();

prova('Effemeride della carta: ben annidata, tanti punti quante date', static function () use ($eff, $carta, $corpo, $annidata) {
    $h = $corpo(apri(static fn (Request $r) => $eff->carta($r, ['gettone' => $carta]), ['da' => '2027-01', 'veloci' => '1']));
    $n = substr_count($h, '<dd><span class="num">');
    // Due fogli, largo e stretto: due punti per data.
    if ($n === 0 || substr_count($h, 'class="eg-incrocio') !== 2 * $n) { return "$n date, " . substr_count($h, 'class="eg-incrocio') . ' punti'; }
    return $annidata($h);
});

prova('Effemeride di tutti: primo e ultimo anno, tutti i moduli', static function () use ($eff, $corpo, $annidata) {
    foreach ([['1800', '45'], ['2399', '90'], ['2027', '30']] as [$anno, $modulo]) {
        $h = $corpo(apri(static fn (Request $r) => $eff->mondo($r), ['anno' => $anno, 'modulo' => $modulo]));
        if (!str_contains($h, "Effemeride grafica $anno")) { return "$anno: titolo"; }
        if (($e = $annidata($h)) !== true) { return "$anno: $e"; }
    }
    return true;
});

prova('Rivoluzione lunare: ben annidata, con la ruota e la lettura', static function () use ($lun, $carta, $corpo, $annidata) {
    $h = $corpo(apri(static fn (Request $r) => $lun->pagina($r, ['gettone' => $carta]), ['data' => '2027-03-01']));
    return (str_contains($h, 'rivoluzione lunare del ') && str_contains($h, 'Ascendente in ')) ? $annidata($h) : 'manca un pezzo';
});

prova('Il giorno di un ritorno mostra la lunare che comincia quel giorno', static function () use ($lun, $carta, $corpo, $lunari) {
    $g = Mondo::locale($lunari[4]['jd'], 'Europe/Paris');
    $h = $corpo(apri(static fn (Request $r) => $lun->pagina($r, ['gettone' => $carta]), ['data' => $g->format('Y-m-d')]));
    return str_contains($h, 'rivoluzione lunare del ' . $g->format('j/n/Y')) ?: $g->format('j/n/Y');
});

prova('Altrove cambia l\'Ascendente; un luogo che non esiste si dice', static function () use ($lun, $carta, $corpo) {
    $f = static fn (string $l): string => $corpo(apri(static fn (Request $r) => $lun->pagina($r, ['gettone' => $carta]), ['data' => '2027-03-01', 'luogo' => $l]));
    $asc = static fn (string $h): string => preg_match('#<td>Ascendente</td><td class="num">([^<]+)#', $h, $x) === 1 ? $x[1] : '';
    [$casa, $tokyo, $perso] = [$f(''), $f('Tokyo'), $f('Xqzzyw')];
    return ($asc($casa) !== $asc($tokyo) && $asc($casa) !== '' && $asc($casa) === $asc($perso) && str_contains($perso, 'Non trovo')
        && str_contains($tokyo, 'luogo=Tokyo')) ?: json_encode([$asc($casa), $asc($tokyo), $asc($perso)]);
});

prova('Con l\'ora ignota solo le date: niente ruota, niente Ascendente', static function () use ($lun, $eff, $ignota, $corpo, $annidata) {
    $h = $corpo(apri(static fn (Request $r) => $lun->pagina($r, ['gettone' => $ignota]), []));
    $e = $corpo(apri(static fn (Request $r) => $eff->carta($r, ['gettone' => $ignota]), []));
    return (!str_contains($h, 'ruota-riquadro') && !str_contains($h, '<th>Ascendente') && str_contains($h, 'indicative') && preg_match('/intorno a [1-9]\d?&deg; [A-Z]/', $h) === 1
        && !str_contains($e, 'class="eg-asse"')) ? $annidata($h) : 'c\'e\' qualcosa di troppo';
});

prova('Una carta che non c\'e\' risponde 404 da tutte e due', static fn () =>
    apri(static fn (Request $r) => $lun->pagina($r, ['gettone' => str_repeat('0', 32)]), [])->stato() === 404
    && apri(static fn (Request $r) => $eff->carta($r, ['gettone' => str_repeat('0', 32)]), [])->stato() === 404);

prova('Date impossibili, prima della nascita o fuori dalle effemeridi tornano a oggi', static function () use ($tema) {
    foreach (['2027-02-30', '9999-01-01', '1700-01-01', '1802-02-27', 'ciao', ''] as $x) {
        if (LunareController::momento($x, 'Europe/Rome', (float) $tema['tempo']['jd_ut'])[1] !== '') { return $x; }
    }
    return LunareController::momento('2027-02-03', 'Europe/Rome', (float) $tema['tempo']['jd_ut'])[1] === '2027-02-03';
});

prova('La lettura ha parole per ogni segno e ogni casa', static function () use ($tema) {
    foreach (range(0, 11) as $i) {
        $l = $tema;
        $l['punti']['asc']['lon'] = $i * 30.0 + 1.0;
        $l['corpi']['luna']['casa'] = $i + 1;
        $l['corpi']['sole']['casa'] = 12 - $i;
        foreach (Lunare::monta($tema, $l) as $v) { if ($v['titolo'] === '' || $v['corpo'] === '') { return (string) $i; } }
    }
    return true;
});

printf("\n%d passate, %d fallite\n", $passate, $fallite);
exit($fallite > 0 ? 1 : 0);
