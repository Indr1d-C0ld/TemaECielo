<?php

declare(strict_types=1);

namespace App\Support;

use App\Core\Database;

/**
 * Che cosa di un indirizzo puo' finire nel registro degli accessi.
 *
 * Molte pagine si aprono con un modulo GET, perche' cosi' si possono salvare
 * fra i segnalibri: /cielo?luogo=…&data=…&ora=…, /oggi?luogo=…, la rivoluzione
 * lunare di chi non vive dov'e' nato. L'informativa promette che il luogo, la
 * data e l'ora che uno scrive non vanno nel registro, e per le API era vero;
 * per le pagine no: la domanda intera restava accanto all'indirizzo di rete, e
 * una seconda volta nel referente della pagina dopo.
 *
 * L'elenco e' di cio' che si PUO' tenere, non di cio' che va tolto: un
 * parametro nuovo, finche' qualcuno non lo aggiunge qui, viene taciuto.
 */
final class Riserbo
{
    /** Parametri che dicono che cosa si guarda, non chi si e' ne' dove si sta. */
    private const INNOCUI = [
        'p', 'tipo', 'categoria', 'secolo', 'quali', 'modulo', 'veloci', 'anno',
        'corpo', 'genere', 'coppia', 'scopri', 'marte', 'registro', 'stato', 'ambito', 'jd',
    ];

    /** La domanda con i soli valori innocui: degli altri resta il nome. */
    public static function parametri(string $domanda): string
    {
        $fuori = [];
        foreach (explode('&', $domanda) as $pezzo) {
            if ($pezzo === '') {
                continue;
            }
            [$nome, $valore] = array_pad(explode('=', $pezzo, 2), 2, '');
            $tenere = in_array($nome, self::INNOCUI, true) || $valore === '';
            // Un nome scritto da chi chiede puo' essere qualunque cosa, anche
            // un dato: si tiene solo se ha la forma di un nome di parametro.
            if (preg_match('/^[a-z_]{1,24}$/', $nome) !== 1) {
                $nome = '?';
                $tenere = false;
            }
            $fuori[] = $tenere ? $nome . ($valore === '' ? '' : '=' . $valore) : $nome . '=*';
        }

        return implode('&', $fuori);
    }

    /** Il referente senza la domanda: da che pagina si arriva, non che cosa vi era scritto. */
    public static function referente(string $indirizzo): string
    {
        return (string) preg_replace('/[?#].*$/s', '', $indirizzo);
    }

    /**
     * Riscrive con le stesse regole le righe registrate prima.
     *
     * Le righe restano, con ora, pagina e indirizzo: spariscono soltanto i
     * valori che non avrebbero dovuto esserci. Non si torna indietro.
     *
     * @return array{accessi:int,sessioni:int} quante righe cambiano
     */
    public static function ripulisci(bool $davvero, int $lotto = 2000): array
    {
        $n = ['accessi' => 0, 'sessioni' => 0];

        $ultimo = 0;
        while (true) {
            $righe = Database::righe(
                "SELECT id, quando, parametri, referente FROM accessi
                  WHERE id > ? AND (parametri <> '' OR referente LIKE '%?%' OR referente LIKE '%#%')
                  ORDER BY id LIMIT " . max(1, $lotto),
                [$ultimo],
            );
            if ($righe === []) {
                break;
            }
            foreach ($righe as $r) {
                $ultimo = (int) $r['id'];
                $p = self::parametri((string) $r['parametri']);
                $f = self::referente((string) $r['referente']);
                if ($p === (string) $r['parametri'] && $f === (string) $r['referente']) {
                    continue;
                }
                $n['accessi']++;
                if ($davvero) {
                    // `quando` nella condizione: la tabella e' divisa per mese, e
                    // cosi' si tocca una partizione sola.
                    Database::esegui(
                        'UPDATE accessi SET parametri = ?, referente = ? WHERE id = ? AND quando = ?',
                        [$p, $f, $r['id'], $r['quando']],
                    );
                }
            }
        }

        foreach (Database::righe("SELECT id, referente FROM sessioni WHERE referente LIKE '%?%' OR referente LIKE '%#%'") as $r) {
            $n['sessioni']++;
            if ($davvero) {
                Database::esegui('UPDATE sessioni SET referente = ? WHERE id = ?', [self::referente((string) $r['referente']), $r['id']]);
            }
        }

        return $n;
    }
}
