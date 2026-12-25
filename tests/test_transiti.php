<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove del calendario dei transiti.
 *
 *   php tests/test_transiti.php
 *
 * La ricerca si prova con un cielo inventato, di cui si sa la risposta; poi col
 * cielo vero, contro gli ingressi pubblicati e contro le posizioni del motore.
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Astro\Corpi;
use App\Astro\Motore;
use App\Astro\Transiti;
use App\Controllers\TransitiController;
use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Vista;
use App\Corpus\Corpus;
use App\Mondo\Mondo;
use App\Support\Calendario;

$GLOBALS['__project_root'] = dirname(__DIR__);
Config::load(dirname(__DIR__));
Vista::percorso(dirname(__DIR__) . '/views');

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

/** Solo le congiunzioni, che sono quelle di cui si parla nelle prove. */
function congiunzioni(array $t): array
{
    return array_values(array_filter($t, static fn (array $x): bool => $x['aspetto'] === 'congiunzione'));
}

$jd = static fn (string $d): float => strtotime($d . ' UTC') / 86400.0 + 2440587.5;

echo "\n== La ricerca, con un cielo inventato ==\n";

prova('Moto uniforme: l\'istante esatto e i confini del grado', static function () {
    $t = congiunzioni(Transiti::cerca(static fn (string $c, float $t): float => Corpi::norma(0.05 * $t), ['saturno'], ['sole' => 5.0], 0.0, 365.0));
    return (count($t) === 1 && abs($t[0]['esatti'][0]['jd'] - 100.0) < 1e-4 && abs($t[0]['da'] - 80.0) < 1e-6
        && abs($t[0]['a'] - 120.0) < 1e-6 && $t[0]['esatti'][0]['di'] === 1) ?: json_encode($t);
});

prova('Un punto a cavallo dello zero dell\'Ariete non si perde', static function () {
    $t = congiunzioni(Transiti::cerca(static fn (string $c, float $t): float => Corpi::norma(359.0 + 0.05 * $t), ['saturno'], ['sole' => 0.2], 0.0, 365.0));
    return (count($t) === 1 && abs($t[0]['esatti'][0]['jd'] - 24.0) < 1e-4) ?: json_encode($t);
});

prova('Chi retrocede passa tre volte: uno, due (retrogrado), tre', static function () {
    $f = static fn (string $c, float $t): float => Corpi::norma(0.02 * $t + 5.0 * sin($t * 2 * M_PI / 370.0) + 100.0);
    $e = array_merge(...array_column(congiunzioni(Transiti::cerca($f, ['saturno'], ['sole' => 103.7], 0.0, 365.0)), 'esatti'));
    $v = array_map(static fn (array $x): array => [$x['n'], $x['di'], $x['retrogrado']], $e);
    return $v === [[1, 3, false], [2, 3, true], [3, 3, false]] ?: json_encode($e);
});

prova('Chi si ferma prima di arrivare e\' «al piu\' vicino», senza data esatta', static function () {
    $f = static fn (string $c, float $t): float => 99.5 - (($t - 180.0) / 60.0) ** 2;
    $t = congiunzioni(Transiti::cerca($f, ['saturno'], ['sole' => 100.0], 100.0, 260.0));
    return (count($t) === 1 && $t[0]['esatti'] === [] && abs($t[0]['vicino']['orbe'] - 0.5) < 0.01
        && abs($t[0]['vicino']['jd'] - 180.0) <= 2.0) ?: json_encode($t);
});

prova('Il quadrato si trova da tutti e due i lati', static function () {
    $t = Transiti::cerca(static fn (string $c, float $t): float => Corpi::norma($t), ['marte'], ['sole' => 200.0], 0.0, 360.0);
    $q = array_filter($t, static fn (array $x): bool => $x['aspetto'] === 'quadrato');
    return count($q) === 2 ?: count($q) . ' quadrati';
});

echo "\n== Il cielo vero ==\n";

prova('Saturno a 0 gradi Ariete: 25/5/2025, 1/9/2025 e 14/2/2026, come pubblicato', static function () use ($jd) {
    $t = congiunzioni((new Motore())->transiti(['corpi' => ['saturno'], 'bersagli' => ['sole' => 0.0], 'jd_da' => $jd('2025-05-01'), 'jd_a' => $jd('2026-05-01')])['transiti']);
    $e = array_merge(...array_column($t, 'esatti'));
    $d = array_map(static fn (array $x): string => gmdate('Y-m-d', Mondo::unix($x['jd'])), $e);
    return ($d === ['2025-05-25', '2025-09-01', '2026-02-14'] && array_column($e, 'n') === [1, 2, 3]) ?: json_encode($d);
});

$carta = (string) Database::valore("SELECT c.gettone FROM archivio a JOIN calcoli c ON c.id = a.calcolo_id WHERE a.slug = 'victor-hugo'");
$tema = json_decode((string) Database::valore('SELECT esito FROM calcoli WHERE gettone = ?', [$carta]), true);

prova('Ogni data e\' davvero esatta: il motore, a quell\'istante, dice lo stesso', static function () use ($jd, $tema) {
    $m = new Motore();
    $b = Transiti::bersagli($tema);
    [$da, $a] = [$jd('2027-01-01'), $jd('2028-01-01')];
    $date = Transiti::date($m->transiti(['corpi' => ['marte', ...Transiti::LENTI], 'bersagli' => $b, 'jd_da' => $da, 'jd_a' => $a])['transiti'], $da, $a);
    foreach (array_slice($date, 0, 12) as $x) {
        $lon = (float) $m->posizioni(['jd_ut' => $x['esatto']['jd'], 'corpi' => [$x['corpo']]])['corpi'][$x['corpo']]['lon'];
        $scarto = abs(Corpi::distanza($lon, $b[$x['bersaglio']]) - Corpi::aspetti()[$x['aspetto']]['angolo']);
        if ($scarto > 1e-4) { return Transiti::nome($x) . ": $scarto"; }
    }
    return count($date) >= 12 ?: 'troppo poche date: ' . count($date);
});

prova('Con l\'ora ignota niente Ascendente, Medio Cielo e Luna', static function () use ($tema) {
    $tema['carta']['ora_ignota'] = true;
    $k = array_keys(Transiti::bersagli($tema));
    return array_intersect(['asc', 'mc', 'luna'], $k) === [] && count($k) === 9 ?: json_encode($k);
});

echo "\n== Le parole ==\n";

prova('Gli articoli tornano in tutti gli accoppiamenti', static function () {
    $n = static fn (string $c, string $a, string $b): string => Transiti::nome(['corpo' => $c, 'aspetto' => $a, 'bersaglio' => $b]);
    $v = [$n('saturno', 'quadrato', 'luna'), $n('giove', 'congiunzione', 'asc'), $n('urano', 'trigono', 'mercurio'), $n('plutone', 'opposizione', 'mc')];
    return $v === ['Saturno in quadrato alla Luna', 'Giove in congiunzione con l\'Ascendente', 'Urano in trigono a Mercurio', 'Plutone in opposizione al Medio Cielo'] ?: json_encode($v);
});

prova('«L\'8» e «dall\'11», non «il 8» e «dal 11»', static function () use ($jd) {
    $v = [TransitiController::il($jd('2027-02-08') + .5), TransitiController::il($jd('2027-02-11') + .5, 'da'), TransitiController::il($jd('2027-02-18') + .5, 'a')];
    return $v === ["l'8/2/2027", "dall'11/2/2027", 'al 18/2/2027'] ?: json_encode($v);
});

prova('Ogni pianeta e ogni punto hanno la loro frase', static function () {
    $c = new Corpus('moderno');
    foreach (['marte', ...Transiti::LENTI] as $p) {
        foreach ([...Corpi::dieci(), 'asc', 'mc'] as $b) {
            foreach (['congiunzione', 'quadrato', 'trigono'] as $a) {
                if (TransitiController::frase($c, ['corpo' => $p, 'bersaglio' => $b, 'aspetto' => $a]) === '') { return "$p $a $b"; }
            }
        }
    }
    return true;
});

echo "\n== Il file per il calendario ==\n";

prova('Righe di 75 byte al massimo, accenti interi, CRLF', static function () {
    $s = Calendario::componi('Perché; però, così', [['id' => 'x', 'giorno' => '2027-12-31', 'titolo' => str_repeat('perché ', 30), 'testo' => "uno\ndue"]], 0);
    foreach (explode("\r\n", $s) as $r) {
        if (strlen($r) > 75 || !mb_check_encoding($r, 'UTF-8') || str_contains($r, "\n")) { return $r; }
    }
    $intero = str_replace("\r\n ", '', $s);
    return (str_contains($intero, 'X-WR-CALNAME:Perché\\; però\\, così') && str_contains($intero, 'SUMMARY:' . str_repeat('perché ', 30))
        && str_contains($s, 'DESCRIPTION:uno\\ndue') && str_contains($s, 'DTEND;VALUE=DATE:20280101')) ?: $intero;
});

Database::pdo()->beginTransaction();   // la telemetria scrive, e qui non deve restare niente
$_GET = ['da' => '2027-01', 'marte' => '1'];
$pagina = (new TransitiController())->pagina(new Request(''), ['gettone' => $carta]);
$file   = (new TransitiController())->file(new Request(''), ['gettone' => $carta]);
$_GET = [];
$assente = (new TransitiController())->file(new Request(''), ['gettone' => str_repeat('0', 32)]);
Database::pdo()->rollBack();
$corpo = static fn (object $r): string => (string) (new ReflectionProperty($r, 'corpo'))->getValue($r);
$html = $corpo($pagina);
$ics  = $corpo($file);

prova('Nel file ci sono le stesse date della pagina', static function () use ($html, $ics) {
    $a = substr_count($html, 'class="calendario-giorno"');
    $b = substr_count($ics, 'BEGIN:VEVENT');
    return ($a > 0 && $a === $b) ?: "$a in pagina, $b nel file";
});

prova('Gli identificatori sono tutti diversi, e il file non contiene il gettone', static function () use ($ics, $carta) {
    preg_match_all('/^UID:(.+)\r$/m', $ics, $m);
    return (count($m[1]) === count(array_unique($m[1])) && !str_contains(str_replace("\r\n ", '', $ics), $carta)) ?: 'doppi, o gettone esposto';
});

prova('Una carta che non c\'e\' risponde 404', static fn () => $assente->stato() === 404);

prova('La pagina e\' ben annidata e senza stile in linea', static function () use ($html) {
    foreach (['section', 'div', 'svg', 'ol', 'ul', 'li', 'form', 'article', 'nav'] as $t) {
        $a = preg_match_all('/<' . $t . '[\s>]/', $html); $c = substr_count($html, '</' . $t . '>');
        if ($a !== $c) { return "$t: $a aperti, $c chiusi"; }
    }
    return !str_contains($html, ' style=');
});

prova('Un mese impossibile o fuori dalle effemeridi torna a oggi', static function () {
    $oggi = (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y-m-01');
    foreach (['2027-13', '9999-01', '1801-12', 'ciao', ''] as $x) {
        if (TransitiController::primoDelMese($x)->format('Y-m-d') !== $oggi) { return $x; }
    }
    return TransitiController::primoDelMese('2027-03')->format('Y-m-d') === '2027-03-01';
});

printf("\n%d passate, %d fallite\n", $passate, $fallite);
exit($fallite > 0 ? 1 : 0);
