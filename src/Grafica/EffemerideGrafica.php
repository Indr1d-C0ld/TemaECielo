<?php

declare(strict_types=1);

namespace App\Grafica;

use App\Astro\Corpi;
use App\Astro\Effemeride;
use App\Astro\Transiti;
use App\Mondo\Mondo;

/**
 * Il disegno dell'effemeride grafica: il tempo da sinistra a destra, i gradi
 * ripiegati sul modulo dall'alto in basso, come sui fogli a stampa.
 *
 * I cinque lenti hanno ciascuno il suo colore, sempre lo stesso; i veloci, a
 * richiesta, sono grigi e sottili: fanno da sfondo. Ogni linea porta il suo
 * glifo, perche' il colore da solo non basta a chi non lo distingue.
 */
final class EffemerideGrafica
{
    private const SU = 28.0;
    private const GIU = 10.0;
    private const SX = 62.0;

    private const MESI = ['gen', 'feb', 'mar', 'apr', 'mag', 'giu', 'lug', 'ago', 'set', 'ott', 'nov', 'dic'];

    private float $larga;
    private float $alta;
    private float $dx;
    private float $jd0;
    private float $jd1;

    /**
     * @param array{tempi:list<float>,lon:array<string,list<float>>,incroci:list<array<string,mixed>>} $dati
     * @param array<string,float> $punti i punti natali, o niente
     */
    public function __construct(
        private array $dati,
        private int $modulo,
        private array $punti = [],
        private bool $veloci = false,
        private ?float $oggi = null,
        private string $titolo = 'Effemeride grafica',
        private bool $stretta = false,
        private string $fuso = 'Europe/Rome',
    ) {
        // Per il telefono non si rimpicciolisce: e' un altro foglio, stretto.
        $this->larga = $stretta ? 380.0 : 960.0;
        $this->alta  = $stretta ? 600.0 : 640.0;
        $this->dx    = $punti === [] ? 10.0 : 48.0;
        $this->jd0   = $dati['tempi'][0];
        $this->jd1   = $dati['tempi'][count($dati['tempi']) - 1];
    }

    public function disegna(): string
    {
        $id = 'eg-titolo' . ($this->stretta ? '-stretta' : '');
        $h = [sprintf('<svg class="effemeride %s" viewBox="0 0 %d %d" role="img" aria-labelledby="%s" xmlns="http://www.w3.org/2000/svg">',
            $this->stretta ? 'effemeride-stretta' : 'effemeride-larga', $this->larga, $this->alta, $id)];
        $h[] = '<title id="' . $id . '">' . htmlspecialchars($this->titolo, ENT_QUOTES) . '. Le date sono nell\'elenco sotto il disegno.</title>';
        $h[] = $this->griglia();
        $h[] = $this->natali();
        foreach ($this->veloci ? Effemeride::VELOCI : [] as $k) {
            $h[] = $this->curva($k, 'eg-veloce');
        }
        foreach (Transiti::LENTI as $k) {
            $h[] = $this->curva($k, 'eg-' . $k);
        }
        $h[] = $this->incroci();
        $h[] = $this->glifiIniziali();
        $h[] = '</svg>';

        return implode('', $h);
    }

    private function x(float $jd): float
    {
        return self::SX + ($jd - $this->jd0) / ($this->jd1 - $this->jd0) * ($this->larga - self::SX - $this->dx);
    }

    private function y(float $gradi): float
    {
        return self::SU + $gradi / $this->modulo * ($this->alta - self::SU - self::GIU);
    }

    private function ripiega(float $lon): float
    {
        return fmod(Corpi::norma($lon), $this->modulo);
    }

    private function griglia(): string
    {
        $h = [];
        $destra = $this->larga - $this->dx;
        $fondo = $this->alta - self::GIU;
        for ($g = 0; $g <= $this->modulo; $g += $this->modulo === 90 ? 10 : 5) {
            $h[] = sprintf('<path class="eg-griglia" d="M%.1f %.1fH%.1f"/>', self::SX, $this->y($g), $destra);
            $h[] = Svg::testo(26.0, $this->y($g) + 4.0, $g . '°', ['class' => 'eg-scala', 'text-anchor' => 'end']);
        }

        $mese = Mondo::locale($this->jd0 + 0.01, $this->fuso)->modify('first day of this month')->setTime(0, 0);
        for ($i = 0; $i < 12; $i++) {
            $jd  = $mese->modify("+{$i} months")->getTimestamp() / 86400.0 + 2440587.5;
            $poi = $mese->modify('+' . ($i + 1) . ' months')->getTimestamp() / 86400.0 + 2440587.5;
            $nome = self::MESI[(int) $mese->modify("+{$i} months")->format('n') - 1];
            $h[] = sprintf('<path class="eg-griglia" d="M%.1f %.1fV%.1f"/>', $this->x(max($jd, $this->jd0)), self::SU, $fondo);
            $h[] = Svg::testo(($this->x($jd) + $this->x(min($poi, $this->jd1))) / 2, 17.0,
                $this->stretta ? strtoupper($nome[0]) : $nome, ['class' => 'eg-scala']);
        }
        $h[] = sprintf('<path class="eg-griglia" d="M%.1f %.1fV%.1f"/>', $destra, self::SU, $fondo);

        if ($this->oggi !== null && $this->oggi > $this->jd0 && $this->oggi < $this->jd1) {
            $h[] = sprintf('<path class="eg-oggi" d="M%.1f %.1fV%.1f"/>', $this->x($this->oggi), self::SU, $fondo);
        }

        return implode('', $h);
    }

    /** Una riga orizzontale per ogni punto della carta, col glifo a destra. */
    private function natali(): string
    {
        if ($this->punti === []) {
            return '';
        }
        $destra = $this->larga - $this->dx;
        $vere = array_map(fn (float $lon): float => $this->y($this->ripiega($lon)), $this->punti);
        $h = [];
        foreach (self::distanzia($vere, 17.0, self::SU + 8.0, $this->alta - self::GIU - 6.0) as $k => $y) {
            $h[] = sprintf('<path class="eg-natale" d="M%.1f %.1fH%.1fL%.1f %.1f"/>', self::SX, $vere[$k], $destra, $destra + 12.0, $y);
            $h[] = in_array($k, ['asc', 'mc'], true)
                ? Svg::testo($destra + 14.0, $y + 4.0, $k === 'asc' ? 'Asc' : 'MC', ['class' => 'eg-asse', 'text-anchor' => 'start'])
                : sprintf('<use class="eg-punto" href="#gl-%s" x="%.1f" y="%.1f" width="16" height="16"/>',
                    Corpi::elenco()[$k]['glifo'], $destra + 14.0, $y - 8.0);
        }

        return implode('', $h);
    }

    /** La linea di un pianeta, spezzata dove esce da un bordo e rientra dall'altro. */
    private function curva(string $corpo, string $classe): string
    {
        $h = ['<g class="' . $classe . '">'];
        foreach ($this->tratti($corpo) as $i => $tratto) {
            $h[] = '<polyline points="' . implode(' ', array_map(
                static fn (array $p): string => sprintf('%.1f,%.1f', $p[0], $p[1]), $tratto)) . '"/>';
            // Il primo tratto ha il glifo sul margine; gli altri lo portano a meta' strada.
            if ($i > 0 && $tratto[count($tratto) - 1][0] - $tratto[0][0] > 34.0) {
                [$x, $y] = $tratto[intdiv(count($tratto), 2)];
                $h[] = sprintf('<circle class="eg-alone" cx="%.1f" cy="%.1f" r="9"/>'
                    . '<use href="#gl-%s" x="%.1f" y="%.1f" width="15" height="15"/>', $x, $y, Corpi::elenco()[$corpo]['glifo'], $x - 7.5, $y - 7.5);
            }
        }
        $h[] = '</g>';

        return implode('', $h);
    }

    /** @return list<list<array{0:float,1:float}>> */
    private function tratti(string $corpo): array
    {
        $lon = $this->dati['lon'][$corpo];
        $t = $this->dati['tempi'];
        $g = $this->ripiega($lon[0]);
        $fuori = [];
        $ora = [[$this->x($t[0]), $this->y($g)]];
        for ($i = 1, $n = count($t); $i < $n; $i++) {
            $d = Corpi::norma($lon[$i] - $lon[$i - 1] + 180.0) - 180.0;
            $poi = $g + $d;
            if ($poi >= $this->modulo || $poi < 0.0) {
                $bordo = $poi < 0.0 ? 0.0 : (float) $this->modulo;
                $x = $this->x($t[$i - 1] + ($t[$i] - $t[$i - 1]) * ($d == 0.0 ? 0.0 : ($bordo - $g) / $d));
                $ora[] = [$x, $this->y($bordo)];
                $fuori[] = $ora;
                $ora = [[$x, $this->y($this->modulo - $bordo)]];
                $poi += $poi < 0.0 ? $this->modulo : -$this->modulo;
            }
            $g = $poi;
            $ora[] = [$this->x($t[$i]), $this->y($g)];
        }
        $fuori[] = $ora;

        return $fuori;
    }

    private function incroci(): string
    {
        $h = [];
        foreach ($this->dati['incroci'] as $e) {
            $h[] = sprintf('<circle class="eg-incrocio eg-%s" cx="%.1f" cy="%.1f" r="3.6"><title>%s</title></circle>',
                $e['corpo'], $this->x($e['jd']), $this->y($this->ripiega($e['lon'])),
                htmlspecialchars(Transiti::nome($e) . ', ' . Mondo::locale($e['jd'], $this->fuso)->format('j/n/Y'), ENT_QUOTES));
        }

        return implode('', $h);
    }

    private function glifiIniziali(): string
    {
        $vere = [];
        foreach ([...($this->veloci ? Effemeride::VELOCI : []), ...Transiti::LENTI] as $k) {
            $vere[$k] = $this->y($this->ripiega($this->dati['lon'][$k][0]));
        }
        $h = [];
        foreach (self::distanzia($vere, 18.0, self::SU + 8.0, $this->alta - self::GIU - 6.0) as $k => $y) {
            $h[] = sprintf('<g class="%s"><path class="eg-guida" d="M52 %.1fL%.1f %.1f"/><use href="#gl-%s" x="35" y="%.1f" width="16" height="16"/></g>',
                in_array($k, Effemeride::VELOCI, true) ? 'eg-veloce' : 'eg-' . $k, $y, self::SX, $vere[$k], Corpi::elenco()[$k]['glifo'], $y - 8.0);
        }

        return implode('', $h);
    }

    /**
     * Allontana le etichette che si coprirebbero, tenendone l'ordine e senza
     * uscire dal foglio.
     *
     * @param array<string,float> $y
     * @return array<string,float>
     */
    public static function distanzia(array $y, float $passo, float $min, float $max): array
    {
        asort($y);
        $chiavi = array_keys($y);
        $v = array_values($y);
        $n = count($v);
        for ($giro = 0; $giro < 200; $giro++) {
            $mosso = false;
            for ($i = 1; $i < $n; $i++) {
                $manca = $passo - ($v[$i] - $v[$i - 1]);
                if ($manca > 0.01) {
                    $v[$i - 1] -= $manca / 2;
                    $v[$i] += $manca / 2;
                    $mosso = true;
                }
            }
            if (!$mosso) {
                break;
            }
        }
        // I bordi per ultimi: prima si scende dal margine alto, poi si risale dal basso.
        for ($i = 0; $i < $n; $i++) {
            $v[$i] = max($v[$i], $min + $i * $passo);
        }
        for ($i = $n - 1; $i >= 0; $i--) {
            $v[$i] = min($v[$i], $max - ($n - 1 - $i) * $passo);
        }

        return $n > 0 ? array_combine($chiavi, $v) : [];
    }
}
