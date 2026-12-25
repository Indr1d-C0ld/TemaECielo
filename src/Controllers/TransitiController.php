<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Astro\Corpi;
use App\Astro\Motore;
use App\Astro\Transiti;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Vista;
use App\Corpus\Corpus;
use App\Mondo\Mondo;
use App\Support\Calendario;
use App\Support\Telemetria;

/**
 * Il calendario dei transiti di una carta: dodici mesi di date esatte, da
 * leggere in pagina o da portare nella propria agenda.
 */
final class TransitiController
{
    /** Le ore si dicono sull'orologio italiano, e la pagina lo scrive. */
    public const FUSO = 'Europe/Rome';

    public const MESI = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio',
                         'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

    /** GET /carta/{gettone}/calendario */
    public function pagina(Request $r, array $argomenti): Response
    {
        $dati = $this->calcola($r, (string) ($argomenti['gettone'] ?? ''));
        if ($dati === null) {
            return self::nonTrovata();
        }
        Telemetria::evento('calendario', $dati['inizio']->format('Y-m'));

        return Response::html(Vista::pagina('calendario', $dati + [
            'titolo'  => 'Calendario dei transiti',
            'sezione' => 'carta',
            'corpus'  => new Corpus('moderno'),
        ]))->conIntestazione('X-Robots-Tag', 'noindex, nofollow');
    }

    /** GET /carta/{gettone}/transiti.ics */
    public function file(Request $r, array $argomenti): Response
    {
        $dati = $this->calcola($r, (string) ($argomenti['gettone'] ?? ''));
        if ($dati === null) {
            return self::nonTrovata();
        }
        Telemetria::evento('calendario_ics', $dati['inizio']->format('Y-m'));

        $corpus = new Corpus('moderno');
        $eventi = [];
        foreach ($dati['date'] as $x) {
            $quando = Mondo::locale($x['esatto']['jd'], self::FUSO);
            $eventi[] = [
                // Il gettone e' la chiave della carta, e un calendario si condivide
                // facilmente: nel file non c'e', nemmeno come indirizzo.
                'id' => substr(hash('sha256', implode('|', [$dati['gettone'], $x['corpo'], $x['aspetto'], $x['bersaglio'],
                    // La settimana, non l'istante: un ritocco delle effemeridi non deve sdoppiare l'evento.
                    (string) round($x['esatto']['jd'] / 7.0)])), 0, 32),
                'giorno' => $quando->format('Y-m-d'),
                'titolo' => Transiti::nome($x) . ' natale',
                'testo'  => self::frase($corpus, $x) . "\n"
                    . 'Esatto alle ' . $quando->format('H:i') . ', ora italiana'
                    . ($x['esatto']['di'] > 1 ? sprintf(' (passaggio %d di %d)', $x['esatto']['n'], $x['esatto']['di']) : '') . ".\n"
                    . 'Entro un grado ' . self::periodo($x) . '.',
            ];
        }

        $nome = trim($dati['nome']);

        return Response::testo(Calendario::componi('Transiti' . ($nome !== '' ? ' di ' . $nome : ''), $eventi))
            ->conIntestazione('Content-Type', 'text/calendar; charset=utf-8')
            ->conIntestazione('Content-Disposition', 'attachment; filename="transiti-' . $dati['inizio']->format('Y-m') . '.ics"')
            ->conIntestazione('Cache-Control', 'private, no-store')
            ->conIntestazione('X-Robots-Tag', 'noindex, nofollow');
    }

    /** Che cosa si incontra, con le parole del corpus. @param array<string,mixed> $x */
    public static function frase(Corpus $corpus, array $x): string
    {
        $chi = $corpus->trova('pianeta', $x['corpo'])['titolo'] ?? null;
        $cosa = $corpus->trova('pianeta', $x['bersaglio'])['titolo'] ?? null;
        if ($chi === null || $cosa === null) {
            return '';
        }
        $verbo = match (Corpi::aspetti()[$x['aspetto']]['natura']) {
            'armonico' => 'sostiene',
            'tensione' => 'mette alla prova',
            default    => 'si unisce a',
        };
        if ($x['corpo'] === $x['bersaglio']) {
            return sprintf('%s torna a confrontarsi con il punto di partenza.', mb_strtoupper(mb_substr((string) $chi, 0, 1)) . mb_substr((string) $chi, 1));
        }
        $primo = mb_strtoupper(mb_substr((string) $chi, 0, 1)) . mb_substr((string) $chi, 1);

        return $verbo === 'si unisce a'
            ? sprintf('%s e %s si incontrano.', $primo, $cosa)
            : sprintf('%s %s %s.', $primo, $verbo, $cosa);
    }

    /** «dal 3/2/2027 al 1/3/2027». @param array<string,mixed> $x */
    public static function periodo(array $x): string
    {
        return trim(($x['da'] !== null ? self::il($x['da'], 'da') : 'da più di un anno') . ' '
            . ($x['a'] !== null ? self::il($x['a'], 'a') : 'e per più di un anno'));
    }

    /** «il 3/2/2027», «l'8/2/2027», «dall'11/2/2027». */
    public static function il(float $jd, string $preposizione = ''): string
    {
        $t = Mondo::locale($jd, self::FUSO);
        $vocale = in_array($t->format('j'), ['8', '11'], true);

        return match ($preposizione) {
            'da'    => $vocale ? 'dall\'' : 'dal ',
            'a'     => $vocale ? 'all\'' : 'al ',
            default => $vocale ? 'l\'' : 'il ',
        } . $t->format('j/n/Y');
    }

    // ------------------------------------------------------------------------

    /** @return array<string,mixed>|null */
    private function calcola(Request $r, string $gettone): ?array
    {
        $carta = self::carta($gettone);
        if ($carta === null) {
            return null;
        }
        $tema = $carta['tema'];

        $inizio = self::primoDelMese((string) ($r->query('da') ?? ''));
        $fine   = $inizio->modify('+12 months');
        $da = $inizio->getTimestamp() / 86400.0 + 2440587.5;
        $a  = $fine->getTimestamp() / 86400.0 + 2440587.5;
        $marte = $r->query('marte') === '1';

        $transiti = (new Motore())->transiti([
            'corpi'    => $marte ? ['marte', ...Transiti::LENTI] : Transiti::LENTI,
            'bersagli' => Transiti::bersagli($tema),
            'jd_da'    => $da,
            'jd_a'     => $a,
        ])['transiti'];

        return [
            'gettone'  => $carta['gettone'],
            'nome'     => $carta['nome'],
            'inizio'   => $inizio,
            'fine'     => $fine,
            'jdDa'     => $da,
            'jdA'      => $a,
            'marte'    => $marte,
            'ignota'   => $carta['ignota'],
            'circa'    => $carta['circa'],
            'transiti' => $transiti,
            'date'     => Transiti::date($transiti, $da, $a),
        ];
    }

    /**
     * Una carta salvata, come serve alle pagine che la muovono nel tempo.
     *
     * @return array{gettone:string,nome:string,ignota:bool,circa:bool,tema:array<string,mixed>,nascita:string,
     *               luogo:string,lat:float,lon:float,alt:int,fuso:string}|null
     */
    public static function carta(string $gettone): ?array
    {
        $gettone = (string) preg_replace('/[^a-f0-9]/', '', $gettone);
        $riga = Database::riga(
            'SELECT c.esito, s.nome, s.precisione_ora, s.data_nascita, s.luogo_nome, s.lat, s.lon, s.altitudine, s.fuso
               FROM calcoli c
               JOIN calcoli_soggetti cs ON cs.calcolo_id = c.id AND cs.ruolo = \'primo\'
               JOIN soggetti s ON s.id = cs.soggetto_id
              WHERE c.gettone = ?
              ORDER BY cs.soggetto_id
              LIMIT 1',
            [$gettone],
        );
        $tema = $riga !== null ? json_decode((string) $riga['esito'], true) : null;
        if (!is_array($tema)) {
            return null;
        }

        return [
            'gettone' => $gettone,
            'nome'    => (string) (\App\Archivio\Archivio::perCalcoloGettone($gettone)['nome'] ?? $riga['nome']),
            'ignota'  => ($tema['carta']['ora_ignota'] ?? false) === true,
            'circa'   => $riga['precisione_ora'] === 'approssimativa',
            'tema'    => $tema,
            'nascita' => (string) $riga['data_nascita'],
            'luogo'   => (string) $riga['luogo_nome'],
            'lat'     => (float) $riga['lat'],
            'lon'     => (float) $riga['lon'],
            'alt'     => (int) $riga['altitudine'],
            'fuso'    => \App\Luogo\Tempo::zonaValida((string) $riga['fuso']) ? (string) $riga['fuso'] : self::FUSO,
        ];
    }

    /**
     * Il primo giorno del mese chiesto, o di quello corrente.
     *
     * Le effemeridi vanno dal 1800 al 2399, e la ricerca guarda un anno e mezzo
     * piu' in la' da tutte e due le parti.
     */
    public static function primoDelMese(string $mese): \DateTimeImmutable
    {
        $fuso = new \DateTimeZone(self::FUSO);
        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $mese, $m) === 1 && (int) $m[1] >= 1802 && (int) $m[1] <= 2396) {
            return new \DateTimeImmutable($mese . '-01 00:00:00', $fuso);
        }

        return (new \DateTimeImmutable('now', $fuso))->modify('first day of this month')->setTime(0, 0);
    }

    public static function nonTrovata(): Response
    {
        return Response::html(Vista::pagina('errors/generico', [
            'titolo'    => 'Carta non trovata',
            'stato'     => 404,
            'messaggio' => 'Questo indirizzo non corrisponde a nessuna carta.',
        ]), 404);
    }
}
