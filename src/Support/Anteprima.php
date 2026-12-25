<?php

declare(strict_types=1);

namespace App\Support;

use App\Core\Config;

/**
 * Che cosa mostra un collegamento al portale incollato in una chat o su un
 * social: titolo, due righe e un'immagine (Open Graph).
 *
 * La carta di un visitatore vive a un indirizzo segreto, ma chi riceve quel
 * collegamento ne vede l'anteprima prima ancora di aprirlo, e con lui il
 * servizio di messaggistica che la prepara. Percio' le pagine personali hanno
 * un'anteprima generica: niente nome, niente data, niente indirizzo canonico.
 */
final class Anteprima
{
    private const PREDEFINITA = 'Il tema natale calcolato con la Swiss Ephemeris e la volta celeste reale dell\'istante di nascita.';

    /** sezione => [descrizione, immagine] */
    private const SEZIONI = [
        'home'        => [self::PREDEFINITA, 'tema'],
        'cielo'       => ['La volta celeste sopra un luogo, in un istante qualunque: stelle, costellazioni e pianeti alle posizioni vere.', 'cielo'],
        'oggi'        => ['Dove sono oggi il Sole, la Luna e i pianeti, e quali aspetti formano.', 'cielo'],
        'sinastria'   => ['Due temi natali a confronto: gli aspetti fra una carta e l\'altra, con la doppia ruota.', 'tema'],
        'archivio'    => ['Carte di persone, nazioni ed eventi storici, ognuna con la fonte e l\'affidabilità dell\'ora.', 'tema'],
        'mondo'       => ['Eclissi, ingressi, stazioni e cicli dei pianeti lenti, anno per anno.', 'mondo'],
        'tarocchi'    => ['La carta del giorno dal mazzo Rider-Waite-Smith, legata al cielo di oggi.', 'tarocchi'],
        'domanda'     => ['Una domanda da sì o no, e il cielo del minuto in cui la fai, con le regole di William Lilly.', 'cielo'],
        'statistiche' => ['I numeri del portale: segni, ascendenti e luoghi più calcolati, senza dati personali.', 'tema'],
        'guestbook'   => ['I messaggi di chi è passato di qui, e quanto si è riconosciuto nella propria carta.', 'tema'],
    ];

    /**
     * @param array<string,mixed> $dati quelli che la pagina passa al layout
     * @param bool $conDomanda l'indirizzo ha dei parametri: niente canonico, che
     *     farebbe passare /mondo/anno?anno=1789 per la pagina dell'anno in corso
     * @return array{titolo:string,descrizione:string,immagine:string,alt:string,indirizzo:?string}
     */
    public static function per(array $dati, string $percorso, bool $conDomanda = false): array
    {
        $sezione = (string) ($dati['sezione'] ?? '');
        $scheda  = is_array($dati['scheda'] ?? null) ? $dati['scheda'] : null;
        [$descrizione, $immagine] = self::SEZIONI[$sezione] ?? [self::PREDEFINITA, 'tema'];

        if ($sezione === 'pagina' && trim((string) ($dati['sottotitolo'] ?? '')) !== '') {
            $descrizione = (string) $dati['sottotitolo'];
        }

        $titolo    = (string) ($dati['titolo'] ?? '') ?: 'Tema e Cielo';
        $errore    = isset($dati['stato']) && (int) $dati['stato'] >= 400;
        $personale = $errore || self::personale($percorso);

        if ($scheda !== null && !$personale) {
            // Una carta d'archivio e' fatta per essere trovata.
            $descrizione = self::piano((string) ($scheda['nota'] ?? ''))
                ?: 'La carta di ' . $titolo . ', con la fonte dei dati, la ruota, la lettura e il cielo vero di quell\'istante.';
            $immagine = 'tema';
        } elseif (!$errore && $personale) {
            $titolo      = 'Una carta del cielo';
            $descrizione = 'Un tema natale calcolato su Tema e Cielo.';
            $immagine    = 'tema';
        }

        $radice = rtrim((string) Config::get('app.url_pubblico', ''), '/');

        return [
            'titolo'      => $titolo,
            'descrizione' => self::accorcia($descrizione),
            'immagine'    => $radice . '/assets/anteprime/' . $immagine . '.jpg',
            'alt'         => ['tema' => 'La ruota di un tema natale', 'cielo' => 'La volta celeste con le costellazioni',
                              'mondo' => 'Le linee dei pianeti lungo un anno', 'tarocchi' => 'La Luna, le Stelle e il Sole dei tarocchi'][$immagine],
            'indirizzo'   => $personale || $conDomanda || $radice === '' ? null : $radice . $percorso,
        ];
    }

    /** Le pagine che nascono dai dati di qualcuno: tutto cio' che sta sotto un gettone. */
    private static function personale(string $percorso): bool
    {
        return preg_match('#^/(carta|sinastria)/#', $percorso) === 1
            || preg_match('#[0-9a-f]{32}#', $percorso) === 1;
    }

    /** Il Markdown di una nota senza i segni: le anteprime sono testo semplice. */
    private static function piano(string $t): string
    {
        $t = (string) preg_replace('/\[([^\]]+)\]\([^)]*\)/', '$1', $t);

        return trim((string) preg_replace('/[*`#>]+/', '', $t));
    }

    /** Taglia a parola intera: oltre, i social tagliano per conto loro. */
    private static function accorcia(string $t, int $massimo = 190): string
    {
        $t = trim((string) preg_replace('/\s+/u', ' ', strip_tags($t)));
        if (mb_strlen($t) <= $massimo) {
            return $t;
        }

        return rtrim((string) preg_replace('/\s+\S*$/u', '', mb_substr($t, 0, $massimo - 1)), ' ,;:') . '…';
    }
}
