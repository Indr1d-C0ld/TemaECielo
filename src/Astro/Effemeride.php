<?php

declare(strict_types=1);

namespace App\Astro;

/**
 * L'effemeride grafica: le longitudini di un periodo, ripiegate su un modulo.
 *
 * Con il modulo di 45 gradi tutti gli aspetti che sono multipli di 45 —
 * congiunzione, semiquadrato, quadrato, sesquiquadrato, opposizione — cadono
 * nello stesso punto del foglio: due linee che si incrociano sono un aspetto
 * esatto. E' il grafico che Reinhold Ebertin ha reso popolare nel Novecento.
 *
 * Come in Transiti qui non c'e' libswe: le longitudini le da' chi chiama, e la
 * ricerca si prova con un cielo inventato.
 */
final class Effemeride
{
    /** I moduli proposti, e gli aspetti che ciascuno raccoglie. */
    public const MODULI = [
        45 => 'congiunzioni, semiquadrati, quadrati, sesquiquadrati e opposizioni',
        90 => 'congiunzioni, quadrati e opposizioni',
        30 => 'tutti gli aspetti che sono multipli di 30 gradi, dal semisestile all\'opposizione',
    ];

    /** Quelli che corrono: si disegnano a richiesta. La Luna mai, farebbe cento giri. */
    public const VELOCI = ['sole', 'mercurio', 'venere', 'marte'];

    /** Un campione ogni due giorni: Mercurio, il piu' svelto, fa quattro gradi e mezzo. */
    private const PASSO = 2.0;

    /**
     * @param callable(string,float):float $longitudine
     * @param array<string,float> $bersagli i punti natali; vuoto per gli incontri dei lenti fra loro
     * @return array{tempi:list<float>,lon:array<string,list<float>>,
     *               incroci:list<array{corpo:string,bersaglio:string,aspetto:string,jd:float,lon:float}>}
     */
    public static function calcola(callable $longitudine, float $da, float $a, int $modulo, array $bersagli = []): array
    {
        $modulo = isset(self::MODULI[$modulo]) ? $modulo : 45;
        $tempi = [];
        for ($t = $da; $t < $a; $t += self::PASSO) {
            $tempi[] = $t;
        }
        $tempi[] = $a;

        $lon = [];
        foreach ([...Transiti::LENTI, ...self::VELOCI] as $k) {
            $lon[$k] = array_map(static fn (float $t): float => Corpi::norma($longitudine($k, $t)), $tempi);
        }

        $incroci = [];
        foreach (Transiti::LENTI as $i => $k) {
            if ($bersagli === []) {
                foreach (array_slice(Transiti::LENTI, $i + 1) as $altro) {
                    $incroci = [...$incroci, ...self::passaggi($tempi, $lon[$k], $lon[$altro], $modulo, $k, $altro,
                        static fn (float $t): array => [$longitudine($k, $t), $longitudine($altro, $t)])];
                }
                continue;
            }
            foreach ($bersagli as $punto => $natale) {
                $incroci = [...$incroci, ...self::passaggi($tempi, $lon[$k], array_fill(0, count($tempi), $natale), $modulo, $k, (string) $punto,
                    static fn (float $t): array => [$longitudine($k, $t), $natale])];
            }
        }
        usort($incroci, static fn (array $x, array $y): int => $x['jd'] <=> $y['jd']);

        return [
            'tempi'   => $tempi,
            'lon'     => array_map(static fn (array $v): array => array_map(static fn (float $x): float => round($x, 3), $v), $lon),
            'incroci' => $incroci,
        ];
    }

    /**
     * @param list<float> $t @param list<float> $p @param list<float> $q
     * @param callable(float):array{0:float,1:float} $cielo
     * @return list<array{corpo:string,bersaglio:string,aspetto:string,jd:float,lon:float}>
     */
    private static function passaggi(array $t, array $p, array $q, int $modulo, string $corpo, string $punto, callable $cielo): array
    {
        $fuori = [];
        for ($i = 1, $n = count($t); $i < $n; $i++) {
            $v0 = self::scarto($p[$i - 1] - $q[$i - 1], $modulo);
            $v1 = self::scarto($p[$i] - $q[$i], $modulo);
            // Con valori grandi e' solo il giro del modulo, non un incontro.
            if (($v0 < 0.0) === ($v1 < 0.0) || abs($v0) > $modulo / 4 || abs($v1) > $modulo / 4) {
                continue;
            }
            [$x, $y, $prima] = [$t[$i - 1], $t[$i], $v0 < 0.0];
            for ($k = 0; $k < 30; $k++) {
                $m = ($x + $y) / 2.0;
                [$a, $b] = $cielo($m);
                if ((self::scarto($a - $b, $modulo) < 0.0) === $prima) { $x = $m; } else { $y = $m; }
            }
            $jd = ($x + $y) / 2.0;
            [$a, $b] = $cielo($jd);
            $fuori[] = ['corpo' => $corpo, 'bersaglio' => $punto, 'aspetto' => self::aspetto(Corpi::distanza($a, $b)), 'jd' => $jd, 'lon' => Corpi::norma($a)];
        }

        return $fuori;
    }

    /** L'aspetto piu' vicino a una distanza, fra i multipli di 30 e di 45. */
    public static function aspetto(float $distanza): string
    {
        $migliore = ['congiunzione', INF];
        foreach (Corpi::aspetti() as $k => $a) {
            $d = abs($distanza - $a['angolo']);
            if ($d < $migliore[1]) {
                $migliore = [(string) $k, $d];
            }
        }

        return $migliore[0];
    }

    /** Un angolo ridotto a [-modulo/2, modulo/2). */
    private static function scarto(float $x, int $modulo): float
    {
        $x = fmod($x, $modulo);
        $x = $x < 0.0 ? $x + $modulo : $x;

        return $x >= $modulo / 2 ? $x - $modulo : $x;
    }
}
