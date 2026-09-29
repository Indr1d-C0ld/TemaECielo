<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove del ritratto, dei tarocchi e della sinastria con l'archivio.
 *
 *   php tests/test_letture.php
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Archivio\Archivio;
use App\Astro\Corpi;
use App\Core\Config;
use App\Core\Database;
use App\Corpus\Corpus;
use App\Corpus\Ritratto;
use App\Tarocchi\Estrazione;
use App\Tarocchi\Lettura;
use App\Tarocchi\Mazzo;

$radice = dirname(__DIR__);
$GLOBALS['__project_root'] = $radice;
Config::load($radice);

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

function temaDi(string $slug): array
{
    return (array) json_decode((string) Database::valore(
        'SELECT c.esito FROM archivio a JOIN calcoli c ON c.id = a.calcolo_id WHERE a.slug = ?', [$slug]), true);
}

echo "\n== Il ritratto ==\n";

prova('Ci sono tutti i frammenti che il ritratto può chiedere', static function () {
    $c = new Corpus('moderno');
    $segni = array_map(static fn (array $s): string => (string) $s['glifo'], Corpi::segni());
    $el = ['fuoco', 'terra', 'aria', 'acqua'];
    $coppie = [];
    foreach ($el as $a) { foreach ($el as $b) { $x = [$a, $b]; sort($x); $coppie[implode('.', $x)] = 1; } }
    $attesi = [
        'temperamento' => ['collerico', 'sanguigno', 'melanconico', 'flemmatico', 'misto'],
        'mancanza' => $el, 'modalita' => ['cardinale', 'fisso', 'mobile'], 'sole_luna' => array_keys($coppie),
        'ascendente' => $segni, 'dominante' => Corpi::dieci(),
        'figura' => ['fionda', 'fascio', 'secchio', 'ciotola', 'locomotiva', 'altalena', 'spruzzo'],
        'emisfero' => ['sopra', 'sotto', 'est', 'ovest'],
        'configurazione' => ['stellium', 'gran_trigono', 't_quadrata', 'yod', 'gran_croce', 'rettangolo_mistico', 'aquilone'],
        'venere' => $el, 'marte' => $el, 'vocazione' => $el, 'chiusura' => ['generale', 'ora_ignota'],
    ];
    $mancano = [];
    foreach ($attesi as $ambito => $chiavi) {
        foreach ($chiavi as $k) {
            $t = $c->trova('ritratto_' . $ambito, $k);
            if ($t === null || trim($t['corpo']) === '') { $mancano[] = "$ambito/$k"; }
            if ($t !== null && ($ambito === 'configurazione') !== (substr_count($t['corpo'], '%s') === 1)) { $mancano[] = "$ambito/$k: %s"; }
        }
    }
    return $mancano === [] ?: implode(', ', $mancano);
});

prova('Il ritratto di venti carte d\'archivio: nessun segnaposto, nessuna sezione vuota', static function () {
    $r = new Ritratto();
    foreach (Database::righe("SELECT a.slug FROM archivio a WHERE a.tipo = 'persona' ORDER BY a.id LIMIT 20") as $x) {
        $m = $r->monta(temaDi((string) $x['slug']));
        foreach ($m['sezioni'] as $s) {
            if (trim($s['testo']) === '' || str_contains($s['testo'], '%')) { return $x['slug'] . ': ' . $s['titolo']; }
        }
        if (count($m['sezioni']) < 5 || end($m['sezioni'])['titolo'] !== 'Per finire') { return $x['slug'] . ': ' . count($m['sezioni']) . ' sezioni'; }
    }
    return true;
});

prova('Con l\'ora ignota: niente Ascendente, niente direzione, e la chiusura lo dice', static function () {
    $m = (new Ritratto())->monta(temaDi('elizabeth-short-la-dalia-nera'));
    $titoli = array_column($m['sezioni'], 'titolo');
    $nucleo = $m['sezioni'][array_search('Il nucleo', $titoli, true)]['fatti'] ?? '';
    $chiusura = (new Corpus('moderno'))->trova('ritratto_chiusura', 'ora_ignota')['corpo'];
    return (!in_array('La direzione', $titoli, true) && !str_contains($nucleo, 'Ascendente')
        && str_contains(end($m['sezioni'])['testo'], mb_substr($chiusura, 0, 30))) ?: json_encode($titoli);
});

prova('Il pianeta dominante: Venere al Medio Cielo per Marilyn Monroe', static function () {
    $d = Ritratto::dominante(temaDi('marilyn-monroe'));
    return ($d['corpo'] === 'venere' && in_array('vicino al Medio Cielo', $d['perche'], true)) ?: json_encode($d);
});

prova('L\'elenco in italiano: «Sole, Mercurio e Venere»', static fn () =>
    Ritratto::elencoItaliano(['Sole', 'Mercurio', 'Venere']) === 'Sole, Mercurio e Venere' ?: Ritratto::elencoItaliano(['Sole', 'Mercurio', 'Venere']));

echo "\n== I tarocchi ==\n";

prova('78 carte, chiavi uniche, e ogni carta ha le sue due immagini', static function () use ($radice) {
    $c = Mazzo::carte();
    $chiavi = array_column($c, 'chiave');
    $senza = array_filter($chiavi, static fn (string $k): bool =>
        !is_file($radice . '/assets/tarocchi/carte/' . $k . '.jpg') || !is_file($radice . '/assets/tarocchi/mini/' . $k . '.jpg'));
    return (count($c) === 78 && count(array_unique($chiavi)) === 78 && $senza === []) ?: count($c) . ' ' . implode(',', $senza);
});

prova('Le corrispondenze usano segni e pianeti veri, e i 36 decani ci sono tutti una volta', static function () {
    $segni = array_map(static fn (array $s): string => (string) $s['glifo'], Corpi::segni());
    $pianeti = Corpi::dieci();
    $decani = [];
    foreach (Mazzo::carte() as $c) {
        $x = $c['corrispondenza'];
        $ok = match ($x['tipo']) {
            'pianeta'  => in_array($x['chiave'], $pianeti, true),
            'segno'    => in_array($x['chiave'], $segni, true),
            'elemento' => in_array($x['chiave'], ['fuoco', 'terra', 'aria', 'acqua'], true),
            'decano'   => in_array($x['segno'], $segni, true) && in_array($x['pianeta'], $pianeti, true) && in_array($x['decano'], [1, 2, 3], true),
            'segni'    => in_array($x['da'], $segni, true) && in_array($x['a'], $segni, true),
            default    => false,
        };
        if (!$ok) { return $c['chiave'] . ': ' . json_encode($x); }
        if ($x['tipo'] === 'decano') { $decani[$x['segno'] . $x['decano']] = ($decani[$x['segno'] . $x['decano']] ?? 0) + 1; }
        if (Mazzo::corrispondenza($c) === '') { return $c['chiave'] . ': corrispondenza vuota'; }
    }
    return (count($decani) === 36 && max($decani) === 1) ?: count($decani) . ' decani';
});

prova('Il Due di Bastoni è Marte nel primo decano dell\'Ariete (0°-10°)', static function () {
    $c = Mazzo::carta('bastoni-02');
    return (Mazzo::corrispondenza($c) === 'Marte nel primo decano dell\'Ariete' && Mazzo::arco($c) === [0.0, 10.0])
        ?: Mazzo::corrispondenza($c) . ' ' . json_encode(Mazzo::arco($c));
});

prova('Testi completi, con gli accenti veri', static function () {
    foreach (Mazzo::carte() as $c) {
        foreach (['significato', 'rovescio', 'giorno', 'giorno_rovescio'] as $k) {
            // «po'» e gli imperativi tronchi («di'», «va'», «fa'», «sta'», «da'») si
            // scrivono con l'apostrofo; ogni altro apostrofo dopo vocale e' un accento.
            $testo = preg_replace("/\\b(po|di|va|fa|sta|da)'/iu", '', (string) $c[$k]);
            if (trim((string) $c[$k]) === '' || preg_match("/[aeiou]'(\\s|[.,;:]|$)/", (string) $testo) === 1) {
                return $c['chiave'] . '/' . $k;
            }
        }
    }
    return true;
});

prova('La carta del giorno: stessa persona e stesso giorno, stessa carta', static function () {
    $a = Estrazione::carta('2026-09-29', 'abc');
    $b = Estrazione::carta('2026-09-29', 'abc');
    $diverse = 0;
    for ($g = 1; $g <= 30; $g++) {
        $x = Estrazione::carta(sprintf('2026-10-%02d', $g), 'abc');
        $diverse += $x['carta']['chiave'] !== $a['carta']['chiave'] ? 1 : 0;
    }
    return ($a === $b && $diverse >= 25) ?: "diverse in 30 giorni: {$diverse}";
});

prova('Un cookie deforme non viene accettato', static fn () =>
    (!Estrazione::semeValido('../x') && !Estrazione::semeValido('') && Estrazione::semeValido(str_repeat('a', 32))) ?: 'no');

prova('La lettura con una carta natale dice in quale casa cade la carta', static function () {
    $tema = temaDi('albert-einstein');
    $l = Lettura::componi(Mazzo::carta('bastoni-02'), false, $tema, ['marte' => ['lon' => 5.0, 'retrogrado' => false], 'luna' => ['lon' => 120.0]]);
    $tutto = implode(' ', $l['cielo']);
    return (str_contains($tutto, 'casa') && str_contains($tutto, 'Oggi Marte è in Ariete') && $l['messaggio'] !== '') ?: $tutto;
});

echo "\n== Sinastria con l'archivio ==\n";

prova('La scheda d\'archivio si trova dal gettone della carta', static function () {
    $g = (string) Database::valore("SELECT c.gettone FROM archivio a JOIN calcoli c ON c.id = a.calcolo_id WHERE a.slug = 'victor-hugo'");
    return (Archivio::perCalcoloGettone($g)['nome'] ?? '') === 'Victor Hugo' ?: 'non trovata';
});

printf(
    "\n%s%d passate, %d fallite\033[0m\n\n",
    $fallite === 0 ? "\033[0;32m" : "\033[1;31m",
    $passate,
    $fallite,
);

exit($fallite === 0 ? 0 : 1);
