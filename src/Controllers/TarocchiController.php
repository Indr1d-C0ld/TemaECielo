<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Astro\Motore;
use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Vista;
use App\Support\Telemetria;
use App\Tarocchi\Estrazione;
use App\Tarocchi\Lettura;
use App\Tarocchi\Mazzo;

/**
 * I tarocchi: la carta del giorno, il mazzo, la scheda di ogni carta.
 */
final class TarocchiController
{
    /** GET /tarocchi — la carta del giorno */
    public function giorno(Request $r): Response
    {
        $giorno = Estrazione::giorno();

        // Chi estrae: la carta aperta in questa sessione, se c'e' (mai una
        // carta dell'archivio: quella non e' di chi guarda), altrimenti il
        // cookie tecnico, creato qui la prima volta.
        $natale = null;
        $gettone = (string) Session::get('__ultima_carta', '');
        if ($gettone !== '') {
            $natale = Database::riga(
                'SELECT c.esito, s.nome FROM calcoli c
                   JOIN calcoli_soggetti cs ON cs.calcolo_id = c.id AND cs.ruolo = \'primo\'
                   JOIN soggetti s ON s.id = cs.soggetto_id
                  WHERE c.gettone = ? AND c.id NOT IN (SELECT calcolo_id FROM archivio) LIMIT 1',
                [$gettone],
            );
        }
        if ($natale !== null) {
            $seme = 'carta:' . $gettone;
        } else {
            $seme = (string) $r->cookie(Estrazione::COOKIE);
            if (!Estrazione::semeValido($seme)) {
                $seme = Estrazione::nuovoSeme();
                $sicuro = (($_SERVER['HTTPS'] ?? '') !== '') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
                // Cookie tecnico: un numero a caso, un anno, solo per questo portale.
                headers_sent() || setcookie(Estrazione::COOKIE, $seme, [
                    'expires'  => time() + 365 * 86400,
                    'path'     => (string) Config::get('app.base_path', '/') ?: '/',
                    'secure'   => $sicuro,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
        }

        $estratta = Estrazione::carta($giorno, $seme);
        if ($estratta === null) {
            return Response::html(Vista::pagina('errors/generico', [
                'titolo' => 'Il mazzo non c\'è', 'stato' => 503,
                'messaggio' => 'Le carte dei tarocchi non sono ancora state caricate.',
            ]), 503);
        }

        // Il rito: la carta si scopre con un gesto, la prima volta nel giorno.
        $chiaveRito = $giorno . '|' . $seme;
        $scoperta = $r->query('scopri') === '1' || Session::get('__tarocco') === $chiaveRito;
        $lettura = null;
        if ($scoperta) {
            if (Session::get('__tarocco') !== $chiaveRito) {
                Session::set('__tarocco', $chiaveRito);
                Telemetria::evento('tarocco', (string) $estratta['carta']['chiave'], $estratta['rovesciata'] ? 'rovesciata' : '');
            }
            $tema = $natale !== null ? json_decode((string) $natale['esito'], true) : null;
            $lettura = Lettura::componi($estratta['carta'], $estratta['rovesciata'], is_array($tema) ? $tema : null, $this->oggi($giorno));
        }

        return Response::html(Vista::pagina('tarocchi', [
            'titolo'     => 'La carta del giorno',
            'sezione'    => 'tarocchi',
            'giorno'     => $giorno,
            'scoperta'   => $scoperta,
            'carta'      => $estratta['carta'],
            'rovesciata' => $estratta['rovesciata'],
            'lettura'    => $lettura,
            'nomeNatale' => $natale !== null ? (string) $natale['nome'] : null,
            'gettone'    => $natale !== null ? $gettone : null,
        ]))->conIntestazione('Cache-Control', 'private, no-store');
    }

    /** GET /tarocchi/mazzo */
    public function mazzo(Request $r): Response
    {
        Telemetria::evento('tarocchi_mazzo');

        return Response::html(Vista::pagina('tarocchi-mazzo', [
            'titolo'  => 'Il mazzo',
            'sezione' => 'tarocchi',
            'carte'   => Mazzo::carte(),
        ]));
    }

    /** GET /tarocchi/{chiave} */
    public function carta(Request $r, array $argomenti): Response
    {
        $carta = Mazzo::carta(preg_replace('/[^a-z0-9-]/', '', (string) ($argomenti['chiave'] ?? '')) ?? '');
        if ($carta === null) {
            return Response::html(Vista::pagina('errors/generico', [
                'titolo' => 'Carta non trovata', 'stato' => 404, 'messaggio' => 'Nel mazzo non c\'è una carta con questo nome.',
            ]), 404);
        }

        return Response::html(Vista::pagina('tarocchi-carta', [
            'titolo'  => (string) $carta['nome'],
            'sezione' => 'tarocchi',
            'carta'   => $carta,
        ]));
    }

    /**
     * Le posizioni di oggi, a mezzogiorno UT: un calcolo al giorno, in cache
     * su file come i calcoli del mondo.
     *
     * @return array<string,array<string,mixed>>
     */
    private function oggi(string $giorno): array
    {
        try {
            $jd = 2440587.5 + ((float) gmmktime(12, 0, 0, (int) substr($giorno, 5, 2), (int) substr($giorno, 8, 2), (int) substr($giorno, 0, 4))) / 86400.0;

            return (array) ((new Motore())->mondo('posizioni', ['jd_ut' => $jd])['corpi'] ?? []);
        } catch (\Throwable $e) {
            registro('tarocchi: posizioni di oggi non disponibili — ' . $e->getMessage(), 'warn');

            return [];
        }
    }
}
