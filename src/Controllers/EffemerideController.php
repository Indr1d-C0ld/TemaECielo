<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Astro\Effemeride;
use App\Astro\Motore;
use App\Astro\Transiti;
use App\Core\Request;
use App\Core\Response;
use App\Core\Vista;
use App\Mondo\Mondo;
use App\Support\Telemetria;
use App\Support\TroppeRichieste;

/**
 * L'effemeride grafica: dodici mesi di cielo in un foglio, da sola o con i
 * punti di una carta natale.
 */
final class EffemerideController
{
    /** GET /carta/{gettone}/effemeride */
    public function carta(Request $r, array $argomenti): Response
    {
        $carta = TransitiController::carta((string) ($argomenti['gettone'] ?? ''));
        if ($carta === null) {
            return TransitiController::nonTrovata();
        }

        $inizio = TransitiController::primoDelMese((string) ($r->query('da') ?? ''));
        $fine   = $inizio->modify('+12 months');
        $modulo = self::modulo($r);
        $punti  = Transiti::bersagli($carta['tema']);

        $dati = (new Motore())->effemeride([
            'jd_da' => self::jd($inizio), 'jd_a' => self::jd($fine), 'modulo' => $modulo, 'bersagli' => $punti,
        ]);
        Telemetria::evento('effemeride', $inizio->format('Y-m'), (string) $modulo);

        return Response::html(Vista::pagina('effemeride', [
            'titolo'  => 'Effemeride grafica',
            'sezione' => 'carta',
            'carta'   => $carta,
            'inizio'  => $inizio,
            'fine'    => $fine,
            'modulo'  => $modulo,
            'veloci'  => $r->query('veloci') === '1',
            'punti'   => $punti,
            'dati'    => $dati,
        ]))->conIntestazione('X-Robots-Tag', 'noindex, nofollow');
    }

    /** GET /mondo/effemeride */
    public function mondo(Request $r): Response
    {
        $anno = (string) $r->query('anno');
        $anno = preg_match('/^\d{4}$/', $anno) === 1 && (int) $anno >= Mondo::ANNO_MIN && (int) $anno <= Mondo::ANNO_MAX
            ? (int) $anno : (int) gmdate('Y');
        // Le mezzanotti sono quelle di Greenwich: le effemeridi finiscono con il
        // 2399, e l'ora italiana scavalcherebbe il primo bordo.
        $utc    = new \DateTimeZone('UTC');
        $inizio = new \DateTimeImmutable($anno . '-01-01 00:00:00', $utc);
        $fine   = $anno < Mondo::ANNO_MAX ? $inizio->modify('+12 months') : new \DateTimeImmutable($anno . '-12-31 00:00:00', $utc);
        $modulo = self::modulo($r);

        try {
            $dati = (new Motore())->mondo('effemeride', ['jd_da' => self::jd($inizio), 'jd_a' => self::jd($fine), 'modulo' => $modulo]);
        } catch (TroppeRichieste $e) {
            throw $e;
        } catch (\Throwable $e) {
            registro('effemeride grafica: ' . $e->getMessage(), 'error');

            return Response::html(Vista::pagina('errors/generico', [
                'titolo' => 'Il motore non ha risposto', 'stato' => 503,
                'messaggio' => 'Il motore di calcolo non ha risposto. Riprova fra poco.',
            ]), 503);
        }
        Telemetria::evento('effemeride_mondo', (string) $anno, (string) $modulo);

        return Response::html(Vista::pagina('effemeride', [
            'titolo'  => 'Effemeride grafica del ' . $anno,
            'sezione' => 'mondo',
            'carta'   => null,
            'inizio'  => $inizio,
            'fine'    => $fine,
            'modulo'  => $modulo,
            'veloci'  => $r->query('veloci') === '1',
            'punti'   => [],
            'dati'    => $dati,
        ]));
    }

    private static function modulo(Request $r): int
    {
        $m = (int) $r->query('modulo');

        return isset(Effemeride::MODULI[$m]) ? $m : 45;
    }

    private static function jd(\DateTimeImmutable $t): float
    {
        return $t->getTimestamp() / 86400.0 + 2440587.5;
    }
}
