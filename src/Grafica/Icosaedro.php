<?php

declare(strict_types=1);

namespace App\Grafica;

/**
 * L'icosaedro della domanda oraria, visto dall'oblo' della sfera.
 *
 * E' il dado che sta dentro la palla 8: un icosaedro vero (i dodici vertici
 * (0, ±1, ±φ) e le loro permutazioni cicliche), girato in modo che una faccia
 * guardi chi legge, con la punta in alto, e proiettato in vista ortogonale.
 * La faccia davanti porta la risposta; quelle intorno si intravedono ai bordi
 * dell'oblo', piu' scure quanto piu' sono di sbieco.
 *
 * Solo attributi di presentazione, niente `style`: la CSP del portale non
 * ammette stili in linea. I colori sono fissi e non seguono la veste chiara o
 * scura del sito: la sfera e' un oggetto, ed e' nera in tutte e due.
 */
final class Icosaedro
{
    private const LATO   = 300.0;   // il lato della faccia davanti, in pixel
    private const CENTRO = 200.0;
    private const OBLO   = 188.0;

    /** Quanti caratteri stanno in una riga della faccia, e quante righe. */
    public const RIGA_MASSIMA = 15;
    public const RIGHE_MASSIME = 4;

    public function __construct(
        private string $testo,
        private int $numero,
    ) {
    }

    public function disegna(): string
    {
        $c = self::CENTRO;
        $o = [];
        $o[] = sprintf('<svg viewBox="0 0 400 400" class="icosaedro" role="img" aria-label="%s" xmlns="http://www.w3.org/2000/svg">',
            self::esc($this->testo));
        $o[] = '<defs>'
            . '<radialGradient id="ico-liquido" cx="50%" cy="50%" r="50%">'
            . '<stop offset="0.62" stop-color="#03050c" stop-opacity="0"/>'
            . '<stop offset="1" stop-color="#03050c" stop-opacity="0.92"/></radialGradient>'
            . '<linearGradient id="ico-faccia" x1="0" y1="0" x2="0" y2="1">'
            . '<stop offset="0" stop-color="#22357f"/><stop offset="1" stop-color="#101b4a"/></linearGradient>'
            . '<radialGradient id="ico-riflesso" cx="35%" cy="25%" r="45%">'
            . '<stop offset="0" stop-color="#ffffff" stop-opacity="0.10"/>'
            . '<stop offset="1" stop-color="#ffffff" stop-opacity="0"/></radialGradient>'
            . sprintf('<clipPath id="ico-oblo"><circle cx="%s" cy="%s" r="%s"/></clipPath>', self::n($c), self::n($c), self::n(self::OBLO))
            . '</defs>';

        // l'oblo': il fondo nero del liquido e la cornice d'oro
        $o[] = sprintf('<circle cx="%1$s" cy="%1$s" r="%2$s" fill="#05070f"/>', self::n($c), self::n(self::OBLO + 6));

        $o[] = '<g clip-path="url(#ico-oblo)"><g class="ico-dado">';
        foreach (self::facce() as [$punti, $profondita, $davanti]) {
            $poligono = implode(' ', array_map(static fn (array $p): string => self::n($p[0]) . ',' . self::n($p[1]), $punti));
            if ($davanti) {
                $o[] = sprintf('<polygon points="%s" fill="url(#ico-faccia)" stroke="#e8d18a" stroke-width="2" stroke-linejoin="round"/>', $poligono);
            } else {
                // le facce di sbieco: piu' scure quanto piu' si allontanano dalla vista
                $luce = 0.3 + 0.5 * $profondita;
                $o[] = sprintf('<polygon points="%s" fill="#1a2a6e" fill-opacity="%s" stroke="#c9a227" stroke-opacity="0.45" stroke-width="1.5" stroke-linejoin="round"/>',
                    $poligono, self::n($luce, 2));
            }
        }
        $o[] = $this->scritta();
        $o[] = '</g>';
        $o[] = sprintf('<circle cx="%1$s" cy="%1$s" r="%2$s" fill="url(#ico-liquido)"/>', self::n($c), self::n(self::OBLO));
        $o[] = sprintf('<circle cx="%1$s" cy="%1$s" r="%2$s" fill="url(#ico-riflesso)"/>', self::n($c), self::n(self::OBLO));
        $o[] = '</g>';
        $o[] = sprintf('<circle cx="%1$s" cy="%1$s" r="%2$s" fill="none" stroke="#c9a227" stroke-width="3"/>', self::n($c), self::n(self::OBLO + 1.5));
        $o[] = sprintf('<circle cx="%1$s" cy="%1$s" r="%2$s" fill="none" stroke="#c9a227" stroke-opacity="0.35" stroke-width="1"/>', self::n($c), self::n(self::OBLO + 7));
        $o[] = '</svg>';

        return implode('', $o);
    }

    /**
     * La risposta divisa in righe di parole intere, al massimo RIGA_MASSIMA
     * caratteri l'una.
     *
     * @return list<string>
     */
    public static function righe(string $testo): array
    {
        $righe = [];
        $riga = '';
        foreach (preg_split('/\s+/u', trim($testo)) ?: [] as $parola) {
            $prova = $riga === '' ? $parola : $riga . ' ' . $parola;
            if ($riga !== '' && mb_strlen($prova) > self::RIGA_MASSIMA) {
                $righe[] = $riga;
                $riga = $parola;
            } else {
                $riga = $prova;
            }
        }
        if ($riga !== '') {
            $righe[] = $riga;
        }

        return $righe;
    }

    private function scritta(): string
    {
        $righe = self::righe($this->testo);
        $n = count($righe);
        // Un po' sotto il baricentro: la faccia ha la punta in alto, e in basso e' piu' larga.
        $y0 = self::CENTRO + 8.0;
        $interlinea = 22.0;
        $o = '<g class="ico-scritta" font-family="Iowan Old Style, Palatino Linotype, Palatino, Georgia, serif" text-anchor="middle" fill="#efdc9c">';
        foreach ($righe as $i => $riga) {
            $y = $y0 + ($i - ($n - 1) / 2) * $interlinea + 6.0;
            $o .= sprintf('<text x="%s" y="%s" font-size="19">%s</text>', self::n(self::CENTRO), self::n($y), self::esc($riga));
        }
        // il numero della faccia, piccolo, vicino alla base come sui dadi
        $base = self::CENTRO + self::LATO / (2.0 * sqrt(3.0));
        $o .= sprintf('<text x="%s" y="%s" font-size="11" fill-opacity="0.55" letter-spacing="2">%s</text>',
            self::n(self::CENTRO), self::n($base - 12.0), self::numeroRomano($this->numero));

        return $o . '</g>';
    }

    /**
     * Le facce visibili, gia' proiettate e ordinate dal fondo al davanti.
     *
     * @return list<array{0:list<array{0:float,1:float}>,1:float,2:bool}>
     */
    private static function facce(): array
    {
        $phi = (1.0 + sqrt(5.0)) / 2.0;
        $v = [];
        foreach ([-1.0, 1.0] as $a) {
            foreach ([-$phi, $phi] as $b) {
                $v[] = [0.0, $a, $b];
                $v[] = [$a, $b, 0.0];
                $v[] = [$b, 0.0, $a];
            }
        }

        // Le venti facce: le terne di vertici a distanza 2 l'uno dall'altro.
        $vicini = static fn (array $p, array $q): bool => abs(self::dist($p, $q) - 2.0) < 1e-6;
        $facce = [];
        $n = count($v);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                for ($k = $j + 1; $k < $n; $k++) {
                    if ($vicini($v[$i], $v[$j]) && $vicini($v[$j], $v[$k]) && $vicini($v[$i], $v[$k])) {
                        $facce[] = [$v[$i], $v[$j], $v[$k]];
                    }
                }
            }
        }

        // La base della vista: z verso chi guarda (la normale della prima
        // faccia), y verso la sua punta, x di conseguenza.
        [$p1, $p2, $p3] = $facce[0];
        $g = self::scala(self::somma(self::somma($p1, $p2), $p3), 1.0 / 3.0);
        $z = self::unita($g);
        $y = self::unita(self::somma($p1, self::scala($g, -1.0)));
        $x = self::vettoriale($y, $z);

        $k = self::LATO / 2.0;      // il lato del modello e' 2
        $fuori = [];
        foreach ($facce as $f) {
            $centro = self::scala(self::somma(self::somma($f[0], $f[1]), $f[2]), 1.0 / 3.0);
            $profondita = self::scalare(self::unita($centro), $z);
            if ($profondita <= 1e-6) {
                continue;   // girata dall'altra parte
            }
            // il baricentro della faccia davanti va al centro dell'oblo'
            $punti = array_map(static fn (array $p): array => [
                self::CENTRO + $k * self::scalare(self::somma($p, self::scala($g, -1.0)), $x),
                self::CENTRO - $k * self::scalare(self::somma($p, self::scala($g, -1.0)), $y),
            ], $f);
            $fuori[] = [$punti, $profondita, $f === $facce[0]];
        }
        usort($fuori, static fn (array $a, array $b): int => $a[1] <=> $b[1]);

        return $fuori;
    }

    // --- un po' di algebra dei vettori --------------------------------------

    /** @param list<float> $a @param list<float> $b @return list<float> */
    private static function somma(array $a, array $b): array { return [$a[0] + $b[0], $a[1] + $b[1], $a[2] + $b[2]]; }
    /** @param list<float> $a @return list<float> */
    private static function scala(array $a, float $s): array { return [$a[0] * $s, $a[1] * $s, $a[2] * $s]; }
    /** @param list<float> $a @param list<float> $b */
    private static function scalare(array $a, array $b): float { return $a[0] * $b[0] + $a[1] * $b[1] + $a[2] * $b[2]; }
    /** @param list<float> $a @param list<float> $b */
    private static function dist(array $a, array $b): float { return sqrt(self::scalare(self::somma($a, self::scala($b, -1.0)), self::somma($a, self::scala($b, -1.0)))); }
    /** @param list<float> $a @return list<float> */
    private static function unita(array $a): array { return self::scala($a, 1.0 / sqrt(self::scalare($a, $a))); }
    /** @param list<float> $a @param list<float> $b @return list<float> */
    private static function vettoriale(array $a, array $b): array
    {
        return [$a[1] * $b[2] - $a[2] * $b[1], $a[2] * $b[0] - $a[0] * $b[2], $a[0] * $b[1] - $a[1] * $b[0]];
    }

    private static function numeroRomano(int $n): string
    {
        $fuori = '';
        foreach (['X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1] as $cifra => $valore) {
            while ($n >= $valore) {
                $fuori .= $cifra;
                $n -= $valore;
            }
        }

        return $fuori;
    }

    private static function n(float $v, int $decimali = 1): string
    {
        return rtrim(rtrim(number_format($v, $decimali, '.', ''), '0'), '.');
    }

    private static function esc(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
