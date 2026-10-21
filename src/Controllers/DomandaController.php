<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Astro\Motore;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Vista;
use App\Luogo\Tempo;
use App\Mondo\Mondo;
use App\Oraria\Argomenti;
use App\Oraria\Giudizio;
use App\Oraria\Ricordo;
use App\Support\Telemetria;
use App\Support\TroppeRichieste;

/**
 * L'ora della domanda: una domanda che si risponde con si' o no, il tema
 * dell'istante in cui viene posta, il giudizio di Lilly, la risposta sulla
 * faccia dell'icosaedro.
 *
 * La domanda non si conserva da nessuna parte: non va nel database, non va
 * nei registri, non passa dalla sessione (un modulo sbagliato si ripresenta
 * direttamente, senza il giro di redirect che altrove lascia i campi nella
 * sessione). Torna a schermo una volta, nella pagina della risposta, e basta.
 * Nemmeno la carta si conserva: vale un minuto, e la cache del motore non la
 * vede.
 */
final class DomandaController
{
    private const LUNGHEZZA_MINIMA  = 3;
    private const LUNGHEZZA_MASSIMA = 200;

    /** GET /domanda */
    public function modulo(Request $r): Response
    {
        Telemetria::evento('domanda_modulo');

        return $this->pagina(['domanda' => '', 'argomento' => '', 'luogo' => '', 'luogo_id' => 0, 'luogo_era' => ''], []);
    }

    /** POST /domanda */
    public function giudica(Request $r): Response
    {
        $valori = [
            'domanda'   => trim((string) preg_replace('/\s+/u', ' ', (string) $r->post('domanda', ''))),
            'argomento' => (string) $r->post('argomento', ''),
            'luogo'     => mb_substr(trim((string) $r->post('luogo', '')), 0, 120),
            'luogo_id'  => max(0, (int) $r->post('luogo_id', '0')),
            'luogo_era' => mb_substr(trim((string) $r->post('luogo_era', '')), 0, 200),
        ];

        if (!Csrf::verifica($r->post('_csrf'))) {
            return $this->pagina($valori, ['generale' => 'La pagina è rimasta aperta troppo a lungo: invia di nuovo la domanda.'], 400);
        }

        $errori = [];
        $lunghezza = mb_strlen($valori['domanda']);
        if ($lunghezza < self::LUNGHEZZA_MINIMA) {
            $errori['domanda'] = 'Scrivi la domanda: il cielo risponde a quella, non al silenzio.';
        } elseif ($lunghezza > self::LUNGHEZZA_MASSIMA) {
            $errori['domanda'] = 'Una domanda sola, e breve: al massimo ' . self::LUNGHEZZA_MASSIMA . ' caratteri.';
        }
        if (!Argomenti::valido($valori['argomento'])) {
            $errori['argomento'] = 'Scegli di che cosa parla la domanda: decide quale casa del cielo la rappresenta.';
        }
        $luogo = $this->luogo($valori);
        if ($luogo === null) {
            $errori['luogo'] = 'Non trovo questo luogo: prova con il nome di un comune o di una città.';
        }
        if ($errori !== []) {
            return $this->pagina($valori, $errori, 422);
        }

        // La regola della domanda ripetuta: la stessa domanda, entro un giorno,
        // ritrova il cielo della prima volta.
        $impronta = Ricordo::impronta($valori['domanda'], $valori['argomento']);
        $ricordo  = Ricordo::leggi($r->cookie(Ricordo::COOKIE));
        $ripetuta = $ricordo !== null && hash_equals($ricordo['impronta'], $impronta);
        $istante  = $ripetuta ? $ricordo['istante'] : intdiv(time(), 60) * 60;
        if ($ripetuta) {
            $luogo = $ricordo['luogo'] + ['chiave' => '', 'contesto' => '', 'id' => 0];
        }

        $jd = 2440587.5 + $istante / 86400.0;
        try {
            $tema = (new Motore())->tema(Tempo::componenti($istante) + [
                'lat' => (float) $luogo['lat'], 'lon' => (float) $luogo['lon'], 'alt' => (int) $luogo['alt'],
                'sistema_case' => 'regiomontano', 'ora_ignota' => false,
                'offset_secondi' => Mondo::locale($jd, (string) $luogo['fuso'])->getOffset(),
            ], false, false);
        } catch (TroppeRichieste) {
            return Response::html(Vista::pagina('errors/generico', [
                'titolo' => 'Troppe richieste', 'stato' => 429,
                'messaggio' => 'Troppe domande da questo indirizzo. Il cielo aspetta un minuto.',
            ]), 429);
        } catch (\Throwable $e) {
            registro('domanda oraria: il motore non ha risposto — ' . $e->getMessage(), 'error');

            return Response::html(Vista::pagina('errors/generico', [
                'titolo' => 'Il motore non ha risposto', 'stato' => 503, 'messaggio' => 'Riprova fra poco.',
            ]), 503);
        }

        $giudizio = Giudizio::giudica($tema, $valori['argomento']);
        // Solo l'argomento e l'esito: della domanda, niente.
        Telemetria::evento('domanda', $valori['argomento'], $giudizio['esito'] . ($ripetuta ? ' ripetuta' : ''));

        if (!$ripetuta) {
            $this->ricorda([
                'impronta'  => $impronta,
                'istante'   => $istante,
                'argomento' => $valori['argomento'],
                'luogo'     => [
                    'nome' => (string) $luogo['nome'], 'contesto' => (string) $luogo['contesto'], 'id' => (int) $luogo['id'],
                    'lat' => (float) $luogo['lat'], 'lon' => (float) $luogo['lon'],
                    'alt' => (int) $luogo['alt'], 'fuso' => (string) $luogo['fuso'],
                ],
            ]);
        }

        return Response::html(Vista::pagina('domanda-esito', [
            'titolo'    => 'La risposta',
            'sezione'   => 'domanda',
            'domanda'   => $valori['domanda'],
            'argomento' => $valori['argomento'],
            'luogo'     => $luogo,
            'jd'        => $jd,
            'tema'      => $tema,
            'giudizio'  => $giudizio,
            'ripetuta'  => $ripetuta,
        ]))->conIntestazione('Cache-Control', 'private, no-store')->conIntestazione('X-Robots-Tag', 'noindex');
    }

    /**
     * Il luogo della domanda.
     *
     * Vuoto: Roma. Scelto dall'elenco e non piu' toccato (il testo e' ancora
     * quello che la scelta aveva scritto, `luogo_era`): il luogo con quell'id,
     * anche se il suo nome ne ricorda altri cento. Scritto a mano, o cambiato
     * dopo la scelta: il primo che la ricerca trova, come fa il resto del
     * portale senza JavaScript. Null se non si trova niente.
     *
     * @param array{luogo:string,luogo_id:int,luogo_era:string} $valori
     * @return array{chiave:string,nome:string,contesto:string,id:int,lat:float,lon:float,fuso:string,alt:int}|null
     */
    private function luogo(array $valori): ?array
    {
        if ($valori['luogo'] === '') {
            return Mondo::luogo('roma');
        }
        $l = Mondo::luogo(null, $valori['luogo'], $valori['luogo_era'], $valori['luogo_id']);

        // Mondo::luogo ripiega su Roma quando non trova il nome: qui no.
        return $l['chiave'] === '' ? $l : null;
    }

    /**
     * @param array{domanda:string,argomento:string,luogo:string,luogo_id:int,luogo_era:string} $valori
     * @param array<string,string> $errori
     */
    private function pagina(array $valori, array $errori, int $stato = 200): Response
    {
        return Response::html(Vista::pagina('domanda', [
            'titolo'    => 'L\'ora della domanda',
            'sezione'   => 'domanda',
            'valori'    => $valori,
            'errori'    => $errori,
            'argomenti' => Argomenti::elenco(),
            'massimo'   => self::LUNGHEZZA_MASSIMA,
            'luoghi'    => true,   // il layout carica il completamento dei luoghi
        ]), $stato)->conIntestazione('Cache-Control', 'private, no-store');
    }

    /** @param array<string,mixed> $ricordo */
    private function ricorda(array $ricordo): void
    {
        $sicuro = (($_SERVER['HTTPS'] ?? '') !== '') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        // Cookie tecnico: l'impronta della domanda (non il testo), l'istante e il luogo, per un giorno.
        headers_sent() || setcookie(Ricordo::COOKIE, Ricordo::scrivi($ricordo), [
            'expires'  => time() + Ricordo::DURATA,
            'path'     => (string) Config::get('app.base_path', '/') ?: '/',
            'secure'   => $sicuro,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
