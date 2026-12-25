<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Astro\Corpi;
use App\Astro\Motore;
use App\Astro\Sinastria;
use App\Core\Request;
use App\Core\Response;
use App\Core\Vista;
use App\Corpus\Lunare;
use App\Mondo\Mondo;
use App\Support\Telemetria;

/**
 * La rivoluzione lunare: la carta dell'istante in cui la Luna torna sul grado
 * che aveva alla nascita, ogni ventisette giorni e un terzo.
 */
final class LunareController
{
    /** La Luna torna al piu' tardi dopo questi giorni: il mese siderale dura 27,3, con qualche ora di scarto. */
    private const GIRO = 28.5;

    /** GET /carta/{gettone}/lunare */
    public function pagina(Request $r, array $argomenti): Response
    {
        $carta = TransitiController::carta((string) ($argomenti['gettone'] ?? ''));
        if ($carta === null) {
            return TransitiController::nonTrovata();
        }

        // Dove si erge. Il luogo di nascita se non si chiede altro; un luogo che
        // non si trova si dice, e si resta su quello.
        $chiesto = trim(mb_substr((string) $r->query('luogo'), 0, 120));
        $trovato = $chiesto === '' ? null
            : Mondo::luogo(null, $chiesto, $r->query('luogo_era'), (int) $r->query('luogo_id'));
        $perso = $trovato !== null && $trovato['chiave'] !== '';   // Mondo::luogo ripiega su Roma
        if ($trovato === null || $perso) {
            $luogo = ['nome' => $carta['luogo'], 'lat' => $carta['lat'], 'lon' => $carta['lon'], 'alt' => $carta['alt'], 'fuso' => $carta['fuso']];
            $parametri = [];
        } else {
            $luogo = $trovato;
            $pieno = $trovato['nome'] . ($trovato['contesto'] !== '' ? ', ' . $trovato['contesto'] : '');
            $parametri = ['luogo' => $pieno, 'luogo_era' => $pieno, 'luogo_id' => (string) $trovato['id']];
        }

        [$quando, $scelta] = self::momento($r->query('data'), $luogo['fuso'], (float) $carta['tema']['tempo']['jd_ut']);

        $motore = new Motore();
        $lunari = $motore->lunari([
            'longitudine' => (float) $carta['tema']['corpi']['luna']['lon'],
            'jd_da' => $quando - self::GIRO,
            'jd_a'  => $quando + 365.0,
            'lat' => $luogo['lat'], 'lon' => $luogo['lon'],
        ])['lunari'];

        // Quella in vigore: l'ultima gia' cominciata.
        $attuale = 0;
        foreach ($lunari as $i => $l) {
            if ($l['jd'] <= $quando) {
                $attuale = $i;
            }
        }

        $tema = null;
        if (!$carta['ignota']) {
            $jd = (float) $lunari[$attuale]['jd'];
            $sistema = (string) ($carta['tema']['carta']['sistema_case'] ?? 'placido');
            $quandoUt = new \DateTimeImmutable('@' . Mondo::unix($jd));
            // Non si conserva: il luogo e' libero, e nessuno richiede due volte
            // la stessa lunare abbastanza spesso da meritare trenta chilobyte.
            $tema = $motore->tema([
                'anno' => (int) $quandoUt->format('Y'), 'mese' => (int) $quandoUt->format('n'), 'giorno' => (int) $quandoUt->format('j'),
                'ora_ut' => (int) $quandoUt->format('G') + (int) $quandoUt->format('i') / 60.0 + (int) $quandoUt->format('s') / 3600.0,
                'lat' => $luogo['lat'], 'lon' => $luogo['lon'], 'alt' => $luogo['alt'],
                'sistema_case' => array_key_exists($sistema, Corpi::sistemiCase()) ? $sistema : 'placido',
            ], false, false);
        }

        Telemetria::evento('lunare', gmdate('Y-m', Mondo::unix($quando)));

        return Response::html(Vista::pagina('lunare', [
            'titolo'     => 'Rivoluzione lunare',
            'sezione'    => 'carta',
            'carta'      => $carta,
            'luogo'      => $luogo,
            'altrove'    => $parametri,
            'perso'      => $perso ? $chiesto : '',
            'lunari'     => $lunari,
            'attuale'    => $attuale,
            'quando'     => $quando,
            'scelta'     => $scelta,
            'tema'       => $tema,
            'lettura'    => $tema !== null ? Lunare::monta($carta['tema'], $tema) : [],
            // La Luna sulla Luna c'e' sempre: e' la definizione, non una notizia.
            'incrociati' => $tema === null ? [] : array_values(array_filter(
                Sinastria::aspettiIncrociati($carta['tema'], $tema, true, true),
                static fn (array $a): bool => !($a['a'] === 'luna' && $a['b'] === 'luna'),
            )),
            'luoghi'     => true,   // il layout carica il completamento dei luoghi
        ]))->conIntestazione('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * Il momento da guardare: la fine del giorno chiesto, cosi' la lunare che
     * comincia quel giorno e' gia' la sua; adesso, se non si chiede niente.
     *
     * Non nel primo mese di vita, che di ritorni non ne ha ancora, e non oltre
     * le effemeridi, con un anno di margine per l'elenco.
     *
     * @return array{0:float,1:string} il giorno giuliano, e la data chiesta o ''
     */
    public static function momento(?string $data, string $fuso, float $nascita): array
    {
        if ($data !== null && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $data, $m) === 1
            && checkdate((int) $m[2], (int) $m[3], (int) $m[1]) && (int) $m[1] <= 2397) {
            $jd = (new \DateTimeImmutable($data . ' 23:59:59', new \DateTimeZone($fuso)))->getTimestamp() / 86400.0 + 2440587.5;
            if ($jd >= $nascita + self::GIRO) {
                return [$jd, $data];
            }
        }

        return [max(Mondo::jdOra(), $nascita + self::GIRO), ''];
    }
}
