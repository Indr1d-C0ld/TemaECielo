<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove della quarta revisione.
 *
 *   php tests/test_quarta_revisione.php
 *
 * Una prova per ogni difetto trovato guardando il portale in esercizio: carte
 * salvate senza limite, la latitudine sud col doppio segno, l'arco solare che
 * tornava indietro, la fase di nascita letta sulla fase sbagliata, le carte
 * vecchie rimaste senza accenti, i paralleli e gli antiscia calcolati e mai
 * mostrati.
 *
 * Non serve libswe: la carta di prova e' scritta qui. Quelle che scrivono nel
 * database lo fanno dentro una transazione che poi annullano.
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Astro\Corpi;
use App\Astro\Derivate;
use App\Astro\Tema;
use App\Core\Config;
use App\Core\Database;
use App\Core\Migrazioni;
use App\Core\Vista;
use App\Corpus\Corpus;
use App\Corpus\Montatore;
use App\Support\Freno;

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

echo "\n== Le carte salvate ==\n";

prova('Il freno sa contare su un\'ora, e non solo su un minuto', static function () {
    Database::pdo()->beginTransaction();
    try {
        $ip = '198.51.100.252';
        $esiti = [];
        for ($i = 0; $i < 3; $i++) { $esiti[] = Freno::consenti('prova_ora', 2, $ip, 60); }
        $finestra = (int) Database::valore('SELECT MAX(finestra) FROM freni WHERE chiave = ?', ['prova_ora:' . $ip]);
        return ($esiti === [true, true, false] && $finestra > 0 && $finestra % 60 === 0) ?: json_encode([$esiti, $finestra]);
    } finally {
        Database::pdo()->rollBack();
    }
});

prova('Una carta gia\' in cache non si salva senza passare dal freno', static function () {
    // Il freno del motore conta i processi, e una carta in cache non ne lancia:
    // ripetere gli stessi dati scriveva ogni volta un permalink nuovo.
    $s = (string) file_get_contents(dirname(__DIR__) . '/src/Controllers/CalcolaController.php');
    $freno = strpos($s, "Freno::consenti('carte'");
    $salva = strpos($s, '$this->archivia(');
    return ($freno !== false && $salva !== false && $freno < $salva) ?: 'il salvataggio non passa dal freno';
});

prova('La migrazione 012 mette gli accenti nelle carte vecchie, e solo quelli', static function () {
    $vecchia = ['corpi' => ['sole' => ['dignita' => ['voci' => [
        ['nome' => "Triplicita' diurna"], ['nome' => "Triplicita' (partecipante)"],
        ['nome' => "Piu' veloce del suo passo medio"], ['nome' => "Piu' lento del suo passo medio"]]]]],
        'figura' => "I corpi in meta' cielo, con uno isolato che fa da manico: tutto passa di li'.",
        'altra' => "I corpi in una meta' di cielo: un emisfero pieno e uno vuoto.",
        'configurazioni' => [['dettaglio' => "In modalita' fissa"]], 'luogo' => "L'Aquila", 'lon' => 12.5];
    $attesa = strtr((string) json_encode($vecchia, JSON_UNESCAPED_UNICODE), ["ta' " => 'tà ', "Piu'" => 'Più', "li'." => 'lì.']);

    Database::pdo()->beginTransaction();
    try {
        $impronta = hash('sha256', 'prova-012-' . random_int(0, PHP_INT_MAX));
        Database::esegui('INSERT INTO calcoli (impronta, tipo, esito, creato, ultima_richiesta) VALUES (?, \'natale\', ?, NOW(), NOW())',
            [$impronta, (string) json_encode($vecchia, JSON_UNESCAPED_UNICODE)]);
        foreach (Migrazioni::spezza((string) file_get_contents(dirname(__DIR__) . '/db/migrazioni/012_accenti_nelle_carte.sql')) as $sql) {
            Database::pdo()->exec($sql);
        }
        $dopo = (string) Database::valore('SELECT esito FROM calcoli WHERE impronta = ?', [$impronta]);
        return $dopo === $attesa ?: $dopo;
    } finally {
        Database::pdo()->rollBack();
    }
});

echo "\n== La pagina della carta ==\n";

prova('A sud la latitudine ha la lettera S e non anche il segno meno', static function () {
    $h = preg_replace('/\s+/', ' ', paginaCarta(cartaFinta(-34.7065, -58.3917)));
    return (str_contains($h, '34,7065&deg; S') && !str_contains($h, '-34,7065') && str_contains($h, '58,3917&deg; O'))
        ?: 'coordinate sbagliate';
});

prova('Paralleli, contro-paralleli e antiscia compaiono nella pagina', static function () {
    $h = paginaCarta(cartaFinta());
    foreach (['Paralleli e antiscia', '>Parallelo<', '>Contro-parallelo<', '>Antiscia<', 'data-corpi="sole marte"'] as $atteso) {
        if (!str_contains($h, $atteso)) { return 'manca ' . $atteso; }
    }
    return true;
});

prova('Senza paralleli ne\' antiscia la sezione non c\'e\'', static function () {
    $t = cartaFinta();
    $t['aspetti']['declinazioni'] = $t['aspetti']['antiscia'] = [];
    return !str_contains(paginaCarta($t), 'Paralleli e antiscia') ?: 'sezione vuota in pagina';
});

echo "\n== Il tempo e la Luna ==\n";

prova('L\'arco solare non torna indietro dopo centottant\'anni', static function () {
    // I numeri di Victor Hugo, nato nel 1802, guardato nel 2026.
    $carta = static fn (float $lon, float $jd): array => ['corpi' => ['sole' => ['lon' => $lon]], 'tempo' => ['jd_ut' => $jd]];
    $lungo = Derivate::arcoSolare($carta(337.6, 2379284.0), $carta(194.86, 2379508.0));
    $breve = Derivate::arcoSolare($carta(337.6, 2379284.0), $carta(17.0, 2379324.0));
    return (abs($lungo - 217.26) < 0.01 && abs($breve - 39.4) < 0.01) ?: sprintf('%.2f e %.2f', $lungo, $breve);
});

prova('In moderno la fase di nascita e\' quella di Rudhyar: otto archi uguali', static function () {
    $fase = new ReflectionMethod(Montatore::class, 'faseDiNascita');
    $m = new Montatore(new Corpus('moderno'));
    foreach ([0.0 => 'Luna nuova', '44.9' => 'Luna nuova', 45 => 'Falce crescente', 90 => 'Primo quarto',
              '134.9' => 'Primo quarto', 135 => 'Gibbosa crescente', 180 => 'Luna piena', 225 => 'Gibbosa calante',
              270 => 'Ultimo quarto', '314.9' => 'Ultimo quarto', 315 => 'Falce calante', 360 => 'Luna nuova'] as $e => $attesa) {
        [$nome, $perche] = $fase->invoke($m, ['fenomeni' => ['luna' => ['elongazione' => (float) $e, 'fase_nome' => 'altro']]]);
        if ($nome !== $attesa || $perche === '') { return "{$e}: {$nome}, attesa {$attesa}"; }
    }
    return $fase->invoke($m, [])[0] === null ?: 'una fase senza Luna';
});

prova('In tradizionale resta la fase che si vedeva in cielo', static function () {
    $fase = new ReflectionMethod(Montatore::class, 'faseDiNascita');
    $r = $fase->invoke(new Montatore(new Corpus('tradizionale')),
        ['fenomeni' => ['luna' => ['elongazione' => 30.0, 'fase_nome' => 'Falce crescente']]]);
    return $r[0] === 'Falce crescente' ?: (string) $r[0];
});

prova('Ogni fase di Rudhyar ha il suo testo moderno', static function () {
    $corpus = new Corpus('moderno');
    foreach ((new ReflectionClassConstant(Montatore::class, 'FASI_RUDHYAR'))->getValue() as $f) {
        if ($corpus->scritta('fase_luna', $f, ['luna']) === null) { return 'manca ' . $f; }
    }
    return true;
});

echo "\n== Cio' che il portale dice di se' ==\n";

prova('Le ore di levata dette nelle statistiche sono quelle vere', static function () {
    // Ascensione obliqua a 41,9° N: quanto cielo sorge insieme a ogni segno.
    $minuti = static function (float $da): float {
        $e = deg2rad(23.44); $f = deg2rad(41.9);
        $ao = static fn (float $l): float => rad2deg(atan2(cos($e) * sin(deg2rad($l)), cos(deg2rad($l)))
            - asin(tan($f) * tan(asin(sin($e) * sin(deg2rad($l))))));
        return Corpi::norma($ao($da + 30.0) - $ao($da)) * 4.0;
    };
    $v = (string) file_get_contents(dirname(__DIR__) . '/views/statistiche.php');
    return (abs($minuti(0.0) - 70.0) < 2.0 && $minuti(180.0) > 150.0 && $minuti(180.0) < 160.0
        && !str_contains($v, 'venti minuti')) ?: sprintf('%.0f e %.0f minuti', $minuti(0.0), $minuti(180.0));
});

prova('La soglia non promette aspetti minori ne\' novemila stelle', static function () {
    $h = Vista::rendi('home');
    return (!str_contains($h, 'minori') && !str_contains($h, 'Novemila')) ?: 'promessa non mantenuta';
});

printf(
    "\n%s%d passate, %d fallite\033[0m\n\n",
    $fallite === 0 ? "\033[0;32m" : "\033[1;31m",
    $passate,
    $fallite,
);

exit($fallite === 0 ? 0 : 1);
