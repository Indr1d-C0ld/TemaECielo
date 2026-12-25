<?php

declare(strict_types=1);

namespace App\Astro;

/**
 * Il calendario dei transiti: quando un pianeta fa aspetto ESATTO a un punto
 * della carta, e da quando a quando gli sta vicino.
 *
 * La pagina dei transiti dice che cosa c'e' in cielo un certo giorno; questa
 * risponde alla domanda opposta, «quando?». Si guardano i lenti, e volendo
 * Marte: il Sole, Mercurio e Venere farebbero un centinaio di date l'anno
 * ciascuno, la Luna piu' di mille, e un calendario cosi' non lo legge nessuno.
 *
 * Qui non c'e' libswe: le longitudini le da' chi chiama. Cosi' la ricerca si
 * prova con un cielo inventato, di cui si sa la risposta.
 */
final class Transiti
{
    /** Quelli che ci sono sempre. */
    public const LENTI = ['giove', 'saturno', 'urano', 'nettuno', 'plutone'];

    /** Entro quanti gradi un transito si dice «in corso». */
    public const ORBE = 1.0;

    /**
     * Quanti giorni si guarda prima e dopo il periodo chiesto.
     *
     * Un pianeta che retrocede passa sullo stesso punto tre volte in un anno, un
     * anno e mezzo. Per dire «secondo di tre» bisogna vedere anche i passaggi
     * che cadono fuori dal periodo.
     */
    private const MARGINE = 550.0;

    /** Oltre questa distanza due passaggi non sono piu' lo stesso giro. */
    private const STESSO_GIRO = 300.0;

    /**
     * I punti di una carta che si possono toccare.
     *
     * Con l'ora ignota gli assi non ci sono, e nemmeno la Luna: in un giorno fa
     * tredici gradi, e una data «esatta» su una Luna incerta di sei gradi
     * sarebbe inventata.
     *
     * @param array<string,mixed> $tema
     * @return array<string,float> chiave → longitudine
     */
    public static function bersagli(array $tema): array
    {
        $ignota = ($tema['carta']['ora_ignota'] ?? false) === true;
        $fuori = [];
        foreach (Corpi::dieci() as $k) {
            if (isset($tema['corpi'][$k]['lon']) && !($ignota && $k === 'luna')) {
                $fuori[$k] = (float) $tema['corpi'][$k]['lon'];
            }
        }
        foreach ($ignota ? [] : ['asc', 'mc'] as $k) {
            if (isset($tema['punti'][$k]['lon'])) {
                $fuori[$k] = (float) $tema['punti'][$k]['lon'];
            }
        }

        return $fuori;
    }

    /**
     * Tutti i transiti che toccano il periodo.
     *
     * Ognuno e' un tratto di tempo in cui il pianeta sta entro l'orbe, con gli
     * istanti esatti che ci cadono dentro — di solito uno, a volte due o tre se
     * il pianeta si ferma li', a volte nessuno se si ferma prima di arrivarci.
     *
     * @param callable(string,float):float $longitudine
     * @param list<string> $corpi
     * @param array<string,float> $bersagli
     * @return list<array{corpo:string,aspetto:string,bersaglio:string,da:?float,a:?float,
     *                    esatti:list<array{jd:float,n:int,di:int,retrogrado:bool}>,vicino:?array{jd:float,orbe:float}}>
     */
    public static function cerca(callable $longitudine, array $corpi, array $bersagli, float $da, float $a, float $orbe = self::ORBE): array
    {
        $maggiori = array_filter(Corpi::aspetti(), static fn (array $x): bool => $x['grado'] === 'maggiore');
        $fuori = [];

        foreach ($corpi as $corpo) {
            // Marte fa fino a 0,8 gradi al giorno: con un passo di due giorni un
            // tratto largo due gradi potrebbe avere un campione solo.
            $passo = $corpo === 'marte' ? 1.0 : 2.0;
            $tempi = [];
            $lon = [];
            for ($t = $da - self::MARGINE, $fine = $a + self::MARGINE; $t <= $fine; $t += $passo) {
                $tempi[] = $t;
                $lon[] = $longitudine($corpo, $t);
            }

            foreach ($bersagli as $bersaglio => $natale) {
                foreach ($maggiori as $aspetto => $def) {
                    // Il quadrato ha due lati: 90 gradi avanti e 90 indietro.
                    foreach (array_unique([$def['angolo'], fmod(360.0 - $def['angolo'], 360.0)]) as $angolo) {
                        $punto = $natale + $angolo;
                        $f = static fn (float $t): float => self::ridotto($longitudine($corpo, $t) - $punto);
                        $v = array_map(static fn (float $l): float => self::ridotto($l - $punto), $lon);
                        foreach (self::tratti($f, $tempi, $v, $orbe) as $tratto) {
                            if (($tratto['a'] ?? INF) >= $da && ($tratto['da'] ?? -INF) < $a) {
                                $fuori[] = ['corpo' => $corpo, 'aspetto' => (string) $aspetto, 'bersaglio' => (string) $bersaglio] + $tratto;
                            }
                        }
                    }
                }
            }
        }

        return $fuori;
    }

    /**
     * @param callable(float):float $f
     * @param list<float> $t
     * @param list<float> $v lo scarto dall'esatto, un valore per ogni tempo
     * @return list<array{da:?float,a:?float,esatti:list<array{jd:float,n:int,di:int,retrogrado:bool}>,vicino:?array{jd:float,orbe:float}}>
     */
    private static function tratti(callable $f, array $t, array $v, float $orbe): array
    {
        $n = count($t);

        // --- gli istanti esatti: dove lo scarto cambia segno ------------------
        // Con valori grandi e' solo il giro dell'angolo, da 180 a -180.
        $esatti = [];
        for ($i = 1; $i < $n; $i++) {
            if (($v[$i - 1] < 0.0) === ($v[$i] < 0.0) || abs($v[$i]) > 90.0 || abs($v[$i - 1]) > 90.0) {
                continue;
            }
            [$x, $y, $prima] = [$t[$i - 1], $t[$i], $v[$i - 1] < 0.0];
            for ($k = 0; $k < 30; $k++) {
                $m = ($x + $y) / 2.0;
                if (($f($m) < 0.0) === $prima) { $x = $m; } else { $y = $m; }
            }
            $esatti[] = ['jd' => ($x + $y) / 2.0, 'n' => 1, 'di' => 1, 'retrogrado' => $v[$i] < $v[$i - 1]];
        }

        // Lo stesso giro: «secondo di tre».
        for ($i = 0, $c = count($esatti); $i < $c; $i = $j) {
            for ($j = $i + 1; $j < $c && $esatti[$j]['jd'] - $esatti[$j - 1]['jd'] < self::STESSO_GIRO; $j++);
            for ($k = $i; $k < $j; $k++) {
                $esatti[$k]['n'] = $k - $i + 1;
                $esatti[$k]['di'] = $j - $i;
            }
        }

        // --- i tratti entro l'orbe --------------------------------------------
        $confine = static fn (int $i, int $j): float => $t[$i] + ($t[$j] - $t[$i])
            * (abs($v[$i]) - $orbe) / ((abs($v[$i]) - $orbe) - (abs($v[$j]) - $orbe));
        $fuori = [];
        for ($i = 0; $i < $n; $i++) {
            if (abs($v[$i]) > $orbe) {
                continue;
            }
            for ($j = $i; $j + 1 < $n && abs($v[$j + 1]) <= $orbe; $j++);
            $da = $i > 0 ? $confine($i - 1, $i) : null;
            $a  = $j < $n - 1 ? $confine($j, $j + 1) : null;

            $dentro = array_values(array_filter($esatti, static fn (array $e): bool
                => $e['jd'] >= ($da ?? -INF) && $e['jd'] <= ($a ?? INF)));
            $vicino = null;
            if ($dentro === []) {
                $vicino = ['jd' => $t[$i], 'orbe' => abs($v[$i])];
                for ($k = $i; $k <= $j; $k++) {
                    if (abs($v[$k]) < $vicino['orbe']) {
                        $vicino = ['jd' => $t[$k], 'orbe' => abs($v[$k])];
                    }
                }
            }
            $fuori[] = ['da' => $da, 'a' => $a, 'esatti' => $dentro, 'vicino' => $vicino];
            $i = $j;
        }

        return $fuori;
    }

    /**
     * Le date di un periodo, in ordine: una riga per ogni istante esatto.
     *
     * @param list<array<string,mixed>> $transiti
     * @return list<array<string,mixed>> il transito, con in piu' `esatto`
     */
    public static function date(array $transiti, float $da, float $a): array
    {
        $fuori = [];
        foreach ($transiti as $x) {
            foreach ($x['esatti'] as $e) {
                if ($e['jd'] >= $da && $e['jd'] < $a) {
                    $fuori[] = $x + ['esatto' => $e];
                }
            }
        }
        usort($fuori, static fn (array $p, array $q): int => $p['esatto']['jd'] <=> $q['esatto']['jd']);

        return $fuori;
    }

    /** «Saturno in quadrato alla Luna». @param array<string,mixed> $x */
    public static function nome(array $x): string
    {
        $a = match ($x['bersaglio']) {
            'sole' => 'al Sole', 'luna' => 'alla Luna', 'asc' => 'all\'Ascendente', 'mc' => 'al Medio Cielo',
            default => 'a ' . self::nomeDi((string) $x['bersaglio']),
        };
        $con = match ($x['bersaglio']) {
            'sole' => 'con il Sole', 'luna' => 'con la Luna', 'asc' => 'con l\'Ascendente', 'mc' => 'con il Medio Cielo',
            default => 'con ' . self::nomeDi((string) $x['bersaglio']),
        };

        return self::nomeDi((string) $x['corpo']) . ' in '
            . ($x['aspetto'] === 'congiunzione' ? 'congiunzione ' . $con : $x['aspetto'] . ' ' . $a);
    }

    private static function nomeDi(string $k): string
    {
        return (string) (Corpi::elenco()[$k]['nome'] ?? ucfirst($k));
    }

    /** Un angolo ridotto a [-180, 180). */
    private static function ridotto(float $x): float
    {
        $x = Corpi::norma($x);

        return $x >= 180.0 ? $x - 360.0 : $x;
    }
}
