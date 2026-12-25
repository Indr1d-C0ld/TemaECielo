<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove del riserbo, dell'informativa e delle anteprime.
 *
 *   php tests/test_rifiniture.php
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Vista;
use App\Support\Anteprima;
use App\Support\Informativa;
use App\Support\Markdown;
use App\Support\Riserbo;
use App\Support\Telemetria;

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

echo "\n\033[1;36m══ Il registro delle visite tace i dati personali ══\033[0m\n";

prova('di luogo, data e ora resta solo il nome del parametro', static function () {
    $r = Riserbo::parametri('luogo=Gubbio&data=1980-05-04&ora=07:15&lat=43.35&lon=12.57');
    return $r === 'luogo=*&data=*&ora=*&lat=*&lon=*' ?: $r;
});
prova('i parametri che dicono che cosa si guarda restano', static function () {
    $r = Riserbo::parametri('anno=1789&modulo=90&veloci=1&p=3');
    return $r === 'anno=1789&modulo=90&veloci=1&p=3' ?: $r;
});
prova('un parametro sconosciuto viene taciuto', static fn () => Riserbo::parametri('madre=Anna') === 'madre=*');
prova('un dato al posto del nome non passa', static function () {
    $r = Riserbo::parametri('Mario%20Rossi&luogo[]=Roma');
    return $r === '?&?=*' || $r === '?=*&?=*' ?: $r;
});
prova('una domanda vuota resta vuota', static fn () => Riserbo::parametri('') === '');
prova('il referente perde la domanda', static fn () =>
    Riserbo::referente('https://esempio.it/cielo?luogo=Gubbio#x') === 'https://esempio.it/cielo');

prova('una visita vera non lascia il luogo nel registro', static function () {
    $_SERVER['QUERY_STRING'] = 'luogo=Vattelapesca&anno=1789';
    $_SERVER['HTTP_REFERER'] = 'https://esempio.it/cielo?luogo=Vattelapesca';
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/prova-riserbo?luogo=Vattelapesca';
    $_SERVER['REMOTE_ADDR'] = '192.0.2.77';
    Database::esegui('START TRANSACTION');
    try {
        Telemetria::registra(new Request(), Response::testo('x'), microtime(true));
        $r = Database::riga("SELECT parametri, referente FROM accessi WHERE ip = '192.0.2.77' ORDER BY id DESC LIMIT 1");
    } finally {
        Database::esegui('ROLLBACK');
        unset($_SERVER['QUERY_STRING'], $_SERVER['HTTP_REFERER']);
    }
    if ($r === null) { return 'la visita non e\' stata registrata'; }
    return ($r['parametri'] === 'luogo=*&anno=1789' && $r['referente'] === 'https://esempio.it/cielo') ?: json_encode($r);
});

echo "\n\033[1;36m══ L'informativa ══\033[0m\n";

prova('ogni segnaposto del modello viene riempito', static function () {
    $t = Informativa::riempi(Informativa::modello());
    return preg_match('/\{\{[^}]*\}\}/', $t, $m) === 0 ?: $m[0];
});
prova('la durata scritta e\' quella della configurazione', static function () {
    $g = (int) Config::get('privacy.purga_accessi_giorni', 0);
    return str_contains(Informativa::riempi('{{durata_registro}}'), $g > 0 ? $g . ' giorni' : 'senza una scadenza');
});
prova('il modello nomina i cookie che il portale scrive davvero', static function () {
    $t = Informativa::modello();
    foreach ([\App\Tarocchi\Estrazione::COOKIE, \App\Oraria\Ricordo::COOKIE, 'temaecielo_sess'] as $c) {
        if (!str_contains($t, $c)) { return "manca {$c}"; }
    }
    return true;
});
prova('il modello nomina ogni origine esterna ammessa dalla CSP', static function () {
    preg_match_all('#https://([a-z.]+)#', \App\Core\Csp::intestazioni()['Content-Security-Policy'], $m);
    foreach ($m[1] as $h) {
        if (!str_ends_with($h, '.arcgisonline.com')) { return "origine non dichiarata: {$h}"; }
    }
    return str_contains(Informativa::modello(), 'Esri');
});
prova('il modello cita l\'archivio geografico, come chiede la sua licenza', static fn () =>
    str_contains(Informativa::modello(), 'https://db-ip.com'));
prova('il Markdown del modello si rende per intero', static function () {
    $h = Markdown::rendi(Informativa::riempi(Informativa::modello()));
    return (!str_contains($h, '**') && !str_contains($h, '](') && substr_count($h, '<h3>') >= 9) ?: 'segni rimasti';
});

echo "\n\033[1;36m══ Le anteprime per i social ══\033[0m\n";

$gettone = str_repeat('ab', 16);
prova('la carta di un visitatore non dice il nome', static function () use ($gettone) {
    foreach (['', '/lunare', '/calendario', '/sinastria'] as $coda) {
        $a = Anteprima::per(['titolo' => 'Tema di Mario Rossi', 'sezione' => 'carta'], '/carta/' . $gettone . $coda);
        if (str_contains(implode(' ', array_map('strval', $a)), 'Mario') || $a['indirizzo'] !== null) { return $coda ?: '/'; }
    }
    return true;
});
prova('una scheda non pubblicata, vista dal gettone, resta generica', static fn () =>
    Anteprima::per(['titolo' => 'Tizio', 'sezione' => 'carta', 'scheda' => ['nota' => 'x']], '/carta/' . $gettone)['titolo'] === 'Una carta del cielo');
prova('una carta d\'archivio dice di chi e\'', static function () {
    $a = Anteprima::per(['titolo' => 'Victor Hugo', 'sezione' => 'carta', 'scheda' => ['nota' => 'Scrittore **francese**, [fonte](https://x.it).']], '/archivio/victor-hugo');
    return ($a['titolo'] === 'Victor Hugo' && $a['descrizione'] === 'Scrittore francese, fonte.' && str_ends_with((string) $a['indirizzo'], '/archivio/victor-hugo')) ?: json_encode($a);
});
prova('con dei parametri non c\'e\' indirizzo canonico', static fn () =>
    Anteprima::per(['titolo' => 'x', 'sezione' => 'mondo'], '/mondo/anno', true)['indirizzo'] === null);
prova('una descrizione lunga si taglia a parola intera', static function () {
    $d = Anteprima::per(['titolo' => 'x', 'sezione' => 'carta', 'scheda' => ['nota' => str_repeat('parola ', 80)]], '/archivio/x')['descrizione'];
    return (mb_strlen($d) <= 190 && str_ends_with($d, 'parola…')) ?: $d;
});
prova('le immagini ci sono, a 1200 per 630 e sotto i 300 KB', static function () {
    foreach (['home', 'oggi', 'mondo', 'tarocchi', 'domanda'] as $s) {
        $f = dirname(__DIR__) . '/assets/anteprime/' . basename(Anteprima::per(['sezione' => $s], '/')['immagine']);
        $m = is_file($f) ? getimagesize($f) : false;
        if ($m === false || $m[0] !== 1200 || $m[1] !== 630 || filesize($f) > 300_000) { return $f; }
    }
    return true;
});
prova('i metadati escono nella pagina, scappati', static function () {
    $GLOBALS['__percorso'] = '/archivio/x';
    $h = Vista::pagina('pagina', ['titolo' => 'A "B" <c>', 'sottotitolo' => '', 'corpo' => '', 'aggiornata' => '2026-01-01', 'sezione' => 'pagina']);
    unset($GLOBALS['__percorso']);
    return (str_contains($h, 'property="og:title" content="A &quot;B&quot; &lt;c&gt;"') && substr_count($h, 'property="og:image"') === 1) ?: 'no';
});

printf("\n\033[1m%d passate, %d fallite\033[0m\n\n", $passate, $fallite);
exit($fallite > 0 ? 1 : 0);
