<?php

declare(strict_types=1);

/**
 * Tema e Cielo — il contrasto dei colori, calcolato dal foglio di stile.
 *
 *   php tests/test_contrasto.php
 *
 * WCAG 2.1, livello AA: 4,5 a 1 per il testo, 3 a 1 per linee e segni. I
 * colori si leggono dal CSS vero, nelle due vesti: chi ne cambia uno e lo
 * rende illeggibile lo scopre qui e non da un visitatore.
 */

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

$css = (string) file_get_contents(dirname(__DIR__) . '/assets/css/temaecielo.css');

/** @return array<string,string> i colori esadecimali di un blocco di variabili */
function tavolozza(string $css, string $selettore): array
{
    $da = strpos($css, $selettore);
    if ($da === false) { throw new RuntimeException("manca il blocco {$selettore}"); }
    $blocco = substr($css, $da, (int) strpos($css, "\n}", $da) - $da);
    preg_match_all('/--([a-z0-9-]+):\s*(#[0-9a-f]{6})\s*;/', $blocco, $m);

    return array_combine($m[1], $m[2]);
}

/** @return array{float,float,float} */
function rgb(string $h): array
{
    return [(float) hexdec(substr($h, 1, 2)), (float) hexdec(substr($h, 3, 2)), (float) hexdec(substr($h, 5, 2))];
}

/** Un colore trasparente posato su un altro. @param array{float,float,float} $sopra @param array{float,float,float} $sotto */
function posa(array $sopra, float $alfa, array $sotto): array
{
    return array_map(static fn (float $a, float $b): float => $a * $alfa + $b * (1 - $alfa), $sopra, $sotto);
}

function luminanza(array $c): float
{
    $l = array_map(static fn (float $x): float => $x / 255 <= .03928 ? $x / 255 / 12.92 : (($x / 255 + .055) / 1.055) ** 2.4, $c);

    return .2126 * $l[0] + .7152 * $l[1] + .0722 * $l[2];
}

function rapporto(array $a, array $b): float
{
    [$x, $y] = [luminanza($a), luminanza($b)];

    return (max($x, $y) + .05) / (min($x, $y) + .05);
}

$vesti = [
    'notte'     => [tavolozza($css, "[data-veste=\"notte\"] {\n"), [255.0, 255.0, 255.0], .05],
    'pergamena' => [tavolozza($css, "[data-veste=\"pergamena\"] {\n"), [43.0, 36.0, 24.0], .04],
];

foreach ($vesti as $veste => [$v, $velo, $alfa]) {
    echo "\n\033[1;36m══ Veste {$veste} ══\033[0m\n";
    $fondi = ['notte' => rgb($v['notte']), 'pannello' => rgb($v['pannello']), 'pannello-2' => rgb($v['pannello-2'])];
    $fondi['velo su notte']    = posa($velo, $alfa, $fondi['notte']);
    $fondi['velo su pannello'] = posa($velo, $alfa, $fondi['pannello']);

    foreach (['testo', 'attenuato', 'oro', 'oro-chiaro', 'armonico-testo', 'tensione-testo',
              'el-fuoco-testo', 'el-terra-testo', 'el-aria-testo', 'el-acqua-testo'] as $colore) {
        prova("--{$colore} si legge su ogni fondo", static function () use ($v, $colore, $fondi) {
            foreach ($fondi as $nome => $f) {
                $r = rapporto(rgb($v[$colore]), $f);
                if ($r < 4.5) { return sprintf('%.2f su %s', $r, $nome); }
            }
            return true;
        });
    }

    prova('le celle colorate della scaletta si leggono', static function () use ($v, $fondi) {
        foreach (['armonico-testo' => [63.0, 143.0, 122.0], 'tensione-testo' => [180.0, 67.0, 47.0], 'oro' => [201.0, 162.0, 39.0]] as $c => $tinta) {
            $f = posa($tinta, .1, $fondi['pannello-2']);
            foreach ([$c, 'attenuato'] as $inchiostro) {
                $r = rapporto(rgb($v[$inchiostro]), $f);
                if ($r < 4.5) { return sprintf('%s: %.2f', $inchiostro, $r); }
            }
        }
        return true;
    });

    prova('il testo dei pulsanti pieni si legge', static fn () =>
        rapporto(rgb($v['notte']), rgb($v['oro'])) >= 4.5 && rapporto(rgb($v['notte']), rgb($v['tensione-testo'])) >= 4.5);

    prova('linee e segni arrivano a 3 a 1', static function () use ($v, $fondi) {
        foreach (['armonico', 'tensione', 'oro', 'el-fuoco', 'el-terra', 'el-aria', 'el-acqua'] as $c) {
            $r = rapporto(rgb($v[$c]), $fondi['notte']);
            if ($r < 3.0) { return sprintf('%s: %.2f', $c, $r); }
        }
        return true;
    });
}

echo "\n\033[1;36m══ Il foglio di stile ══\033[0m\n";

prova('i colori dei segni non fanno mai da inchiostro', static function () use ($css) {
    return preg_match('/(?<![-\w])color: *var\(--(armonico|tensione|el-[a-z]+)\)/', $css, $m) === 0 ?: $m[0];
});

printf("\n\033[1m%d passate, %d fallite\033[0m\n\n", $passate, $fallite);
exit($fallite > 0 ? 1 : 0);
