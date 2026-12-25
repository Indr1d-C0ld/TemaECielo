<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove della pagina della carta.
 *
 *   php tests/test_pagina_carta.php
 *
 * L'ordine della pagina, la ruota per il telefono, la tavola di Lilly che si
 * vede tutta, un signore dell'Ascendente solo, gli aspetti che non si ripetono.
 *
 * Non serve libswe: la carta di prova e' scritta qui.
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Astro\Corpi;
use App\Astro\Dignita;
use App\Astro\Tema;
use App\Core\Config;
use App\Core\Database;
use App\Core\Vista;
use App\Corpus\Corpus;
use App\Corpus\Montatore;
use App\Corpus\Ritratto;
use App\Corpus\Sintesi;
use App\Grafica\RuotaTema;

$radice = dirname(__DIR__);
$GLOBALS['__project_root'] = $radice;
Config::load($radice);
Vista::percorso($radice . '/views');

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

/**
 * Una carta inventata, nella forma in cui la restituisce il worker.
 *
 * Il Sole a 10° e Marte a 170° sono in antiscia esatta; il Sole e Venere sono
 * paralleli; Giove e Saturno contro-paralleli.
 *
 * @return array<string,mixed>
 */
function cartaFinta(float $lat = 45.4642, float $lon = 9.1895, float $elongazione = 100.0): array
{
    $posizioni = [   // longitudine, declinazione, velocita'
        'sole' => [10.0, 4.0, 0.98], 'luna' => [Corpi::norma(10.0 + $elongazione), 20.0, 13.1],
        'mercurio' => [25.0, 9.0, 1.4], 'venere' => [48.0, 4.5, 1.2], 'marte' => [170.0, -7.0, 0.6],
        'giove' => [212.0, -14.0, 0.1], 'saturno' => [301.0, 14.2, 0.05], 'urano' => [77.0, 23.0, 0.03],
        'nettuno' => [265.0, -23.8, -0.01], 'plutone' => [143.0, 1.5, -0.02],
    ];
    $corpi = [];
    foreach ($posizioni as $k => [$l, $decl, $vel]) {
        $corpi[$k] = [
            'nome' => Corpi::elenco()[$k]['nome'], 'tipo' => Corpi::elenco()[$k]['tipo'],
            'lon' => $l, 'lat' => 0.0, 'dist' => 1.0, 'vel_lon' => $vel, 'vel_lat' => 0.0,
            'ar' => $l, 'decl' => $decl, 'retrogrado' => $vel < 0.0, 'stazionario' => false,
            'azimut' => $l, 'altezza' => 20.0, 'altezza_vera' => 20.0,
        ];
    }
    $punti = [];
    foreach (['asc' => ['Ascendente', 95.0], 'mc' => ['Medio Cielo', 5.0], 'dsc' => ['Discendente', 275.0],
              'ic' => ['Fondo Cielo', 185.0], 'vertex' => ['Vertex', 230.0]] as $k => [$nome, $l]) {
        $punti[$k] = ['lon' => $l, 'nome' => $nome];
    }

    return Tema::componi([
        'tempo' => ['jd_ut' => 2437238.0, 'delta_t_secondi' => 33.0, 'siderale_locale' => 6.0, 'obliquita_vera' => 23.44],
        'luogo' => ['lat' => $lat, 'lon' => $lon, 'alt' => 0],
        'carta' => ['diurna' => true, 'sistema_nome' => 'Placido', 'ora_ignota' => false, 'inattendibili' => []],
        'corpi' => $corpi,
        'punti' => $punti,
        'case'  => ['cuspidi' => array_map(static fn (int $i): float => Corpi::norma(95.0 + 30.0 * $i), range(0, 11))],
        'fenomeni' => ['luna' => ['elongazione' => $elongazione, 'fase_nome' => 'Luna piena', 'illuminazione' => 0.5,
            'eta_media_giorni' => 8.2, 'eta_vera_giorni' => null]],
    ]);
}

/** La pagina di una carta, come la vede un visitatore. */
function paginaCarta(array $tema): string
{
    return Vista::rendi('carta', ['tema' => $tema, 'gettone' => str_repeat('a', 32), 'soggetto' => [
        'nome' => 'Prova', 'data_nascita' => '1960-10-30', 'ora_nascita' => '07:05:00', 'precisione_ora' => 'esatta',
        'luogo_nome' => 'Lanús', 'lat' => $tema['luogo']['lat'], 'lon' => $tema['luogo']['lon'],
        'fuso' => 'America/Argentina/Buenos_Aires', 'offset_minuti' => -180,
    ]]);
}

/** La stessa carta con l'Ascendente dove si vuole. */
function conAscendente(float $asc): array
{
    $t = cartaFinta();
    $t['punti']['asc']['lon'] = $asc;
    $t['punti']['asc']['segno'] = Corpi::segnoDi($asc);

    return $t;
}

/** @return list<string> i tipi di voce della condizione di un corpo */
function tipi(array $corpo): array
{
    return array_column($corpo['condizione']['voci'], 'tipo');
}

echo "\n== La tavola di Lilly ==\n";

prova('Diretto +4 e libero dal Sole +5, per i sette e non per i tre moderni', static function () {
    $c = cartaFinta()['corpi'];
    $giove = array_column($c['giove']['condizione']['voci'], 'punti', 'tipo');
    return ($giove['diretto'] === 4 && $giove['libero'] === 5
        && !array_intersect(['diretto', 'libero'], tipi($c['urano']))) ?: json_encode([$giove, tipi($c['urano'])]);
});

prova('Un pianeta combusto o sotto i raggi non e\' libero, un retrogrado non e\' diretto', static function () {
    $corpi = cartaFinta()['corpi'];
    $corpi['mercurio']['lon'] = 14.0;                 // a 4 gradi dal Sole
    $corpi['venere']['lon'] = 22.0;                   // a 12
    $corpi['giove']['retrogrado'] = true;
    $c = Dignita::giudica($corpi, true, false);
    return (in_array('combusto', tipi($c['mercurio']), true) && !in_array('libero', tipi($c['mercurio']), true)
        && in_array('sotto_raggi', tipi($c['venere']), true) && !in_array('libero', tipi($c['venere']), true)
        && !in_array('diretto', tipi($c['giove']), true)) ?: json_encode(array_map('tipi', $c));
});

prova('I superiori valgono a oriente, gli inferiori a occidente, la Luna quando cresce', static function () {
    $p = static fn (array $c, string $k, string $t): ?int => array_column($c[$k]['condizione']['voci'], 'punti', 'tipo')[$t] ?? null;
    $c = cartaFinta(elongazione: 100.0)['corpi'];     // Sole a 10: Saturno a 301 sorge prima, Marte a 170 dopo
    $calante = cartaFinta(elongazione: 250.0)['corpi'];
    $v = [$p($c, 'saturno', 'orientale'), $p($c, 'marte', 'occidentale'), $p($c, 'venere', 'occidentale'), $p($c, 'luna', 'luce'), $p($calante, 'luna', 'luce')];
    return $v === [2, -2, 2, 2, -2] ?: json_encode($v);
});

prova('Il totale e\' la somma delle voci mostrate, per ognuno dei sette', static function () {
    foreach (cartaFinta()['corpi'] as $k => $c) {
        $somma = array_sum(array_column($c['dignita']['voci'], 'punti')) + array_sum(array_column($c['condizione']['voci'], 'punti'));
        if ($somma !== $c['punteggio_totale']) { return "$k: $somma contro {$c['punteggio_totale']}"; }
    }
    return true;
});

prova('Le voci ordinarie non spostano il pianeta che da\' il tono', static function () {
    $c = cartaFinta()['corpi']['giove'];              // diretto +4, libero +5, occidentale -2... o +2 se orientale
    $punti = array_column($c['condizione']['voci'], 'punti', 'tipo');
    $ordinarie = 4 + 5 + ($punti['orientale'] ?? $punti['occidentale']);
    return Dignita::peso($c) === $c['punteggio_totale'] - $ordinarie ?: json_encode([Dignita::peso($c), $punti]);
});

prova('Una carta salvata prima si rilegge con la tavola di oggi, e rifarlo non cambia niente', static function () {
    $t = cartaFinta();
    $vecchia = $t['corpi'];
    foreach ($vecchia as $k => $c) { $vecchia[$k]['condizione'] = ['voci' => [], 'punteggio' => 0]; $vecchia[$k]['punteggio_totale'] = 0; }
    $una = Dignita::giudica($vecchia, true, false);
    return ($una == $t['corpi'] && Dignita::giudica($una, true, false) == $una) ?: 'le dignita\' non coincidono';
});

prova('Con l\'ora ignota la casa non entra nel punteggio', static function () {
    $c = Dignita::giudica(cartaFinta()['corpi'], true, true);
    foreach ($c as $k => $x) { if (array_intersect(['angolare', 'succedente', 'cadente'], tipi($x))) { return $k; } }
    return true;
});

echo "\n== Un signore dell'Ascendente solo ==\n";

prova('Ascendente in Scorpione: Marte e\' il signore, Plutone il reggente moderno', static function () {
    $t = conAscendente(220.0);
    $s = array_column(Sintesi::monta($t), null, 'eti')['Signore dell\'Ascendente'];
    $t['corpi']['plutone']['punteggio_totale'] = 60; // vince lui, e si vede come viene chiamato
    $d = Ritratto::dominante($t);
    return ($s['corpo'] === 'marte' && str_contains($s['nota'], 'Plutone') && $d['corpo'] === 'plutone'
        && in_array('reggente moderno dell\'Ascendente', $d['perche'], true)
        && !in_array('signore dell\'Ascendente', $d['perche'], true)) ?: json_encode([$s, $d]);
});

prova('Dove i due reggenti coincidono non si nomina il moderno', static function () {
    $s = array_column(Sintesi::monta(conAscendente(95.0)), null, 'eti')['Signore dell\'Ascendente'];
    return ($s['corpo'] === 'luna' && $s['nota'] === '') ?: json_encode($s);
});

prova('Con l\'ora ignota la sintesi tace su Ascendente e case', static function () {
    $t = cartaFinta();
    $t['carta']['ora_ignota'] = true;
    $testo = json_encode(Sintesi::monta($t), JSON_UNESCAPED_UNICODE);
    return (!str_contains($testo, 'Ascendente') && !str_contains($testo, 'casa ')) ?: $testo;
});

echo "\n== La lettura non si ripete ==\n";

prova('Due aspetti composti dello stesso tipo non hanno lo stesso testo', static function () {
    foreach (['moderno', 'tradizionale'] as $registro) {
        Database::pdo()->beginTransaction();          // il montatore conta gli usi del corpus
        try { $l = (new Montatore(new Corpus($registro)))->monta(cartaFinta()); } finally { Database::pdo()->rollBack(); }
        $code = [];
        foreach ($l['sezioni']['rapporti']['voci'] ?? [] as $v) {
            if ($v->fonte !== 'composto') { continue; }
            $coda = mb_substr($v->corpo, -60);
            if (!str_contains($v->corpo, 'descritto per') && isset($code[$coda])) { return "$registro: {$v->titolo}"; }
            $code[$coda] = true;
        }
    }
    return true;
});

echo "\n== La pagina ==\n";

prova('La ruota e la sintesi vengono prima dell\'indice, e le tavole in fondo', static function () {
    $h = paginaCarta(cartaFinta());
    $p = array_map(static fn (string $x): int|false => strpos($h, $x),
        ['class="ruota"', 'class="sintesi"', 'class="indice-carta"', 'id="cielo"', 'id="posizioni"', 'id="altre-carte"']);
    $o = $p; sort($o);
    return (!in_array(false, $p, true) && $o === $p) ?: json_encode($p);
});

prova('Ogni voce dell\'indice porta a qualcosa, e nessun id e\' doppio', static function () {
    $h = paginaCarta(cartaFinta());
    preg_match_all('/\sid="([^"]+)"/', $h, $id);
    preg_match_all('/href="#(?!gl-)([^"]+)"/', $h, $a);
    $doppi = array_diff_assoc($id[1], array_unique($id[1]));
    return (array_diff($a[1], $id[1]) === [] && $doppi === []) ?: json_encode([array_diff($a[1], $id[1]), $doppi]);
});

prova('La pagina e\' HTML ben annidato', static function () {
    $h = paginaCarta(cartaFinta());
    foreach (['details', 'section', 'div', 'table', 'dl', 'ul', 'figure', 'svg', 'nav', 'aside'] as $t) {
        $a = preg_match_all('/<' . $t . '[\s>]/', $h); $c = substr_count($h, '</' . $t . '>');
        if ($a !== $c) { return "$t: $a aperti, $c chiusi"; }
    }
    return true;
});

prova('La tavola delle dignita\' mostra i punti di ogni voce', static function () {
    $h = paginaCarta(cartaFinta());
    $t = substr($h, (int) strpos($h, 'id="dignita"'), 9000);
    return (str_contains($t, 'Diretto <span class="punteggio">+4</span>') && str_contains($t, 'Libero dai raggi del Sole <span class="punteggio">+5</span>'))
        ?: 'mancano le voci';
});

prova('Nella ruota tascabile nessuna scritta e\' sotto gli undici pixel su uno schermo da 375', static function () {
    $svg = (new RuotaTema(cartaFinta(), tascabile: true))->disegna();
    preg_match_all('/font-size="([\d.]+)"/', $svg, $m);
    $minimo = min(array_map('floatval', $m[1])) * 341 / 820;
    return $minimo >= 11.0 ?: "minimo $minimo px";
});

prova('Le due ruote nella stessa pagina non si dividono il gradiente', static function () {
    $a = (new RuotaTema(cartaFinta()))->disegna();
    $b = (new RuotaTema(cartaFinta(), tascabile: true))->disegna();
    return (str_contains($a, 'id="fondo-ruota"') && str_contains($b, 'id="fondo-ruota-tascabile"')
        && str_contains($b, 'url(#fondo-ruota-tascabile)')) ?: 'stesso nome';
});

printf("\n%d passate, %d fallite\n", $passate, $fallite);
exit($fallite > 0 ? 1 : 0);
