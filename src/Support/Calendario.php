<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Un file iCalendar (RFC 5545), quello che aprono Google, Apple e Outlook.
 *
 * Solo eventi di un giorno intero: chi importa non si ritrova l'agenda occupata
 * alle quattro di notte, e l'ora esatta, quando serve, sta nella descrizione.
 */
final class Calendario
{
    /**
     * @param list<array{id:string,giorno:string,titolo:string,testo:string}> $eventi  giorno in forma AAAA-MM-GG
     */
    public static function componi(string $nome, array $eventi, ?int $adesso = null): string
    {
        $marca = gmdate('Ymd\THis\Z', $adesso ?? time());
        $righe = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Tema e Cielo//Transiti//IT', 'CALSCALE:GREGORIAN',
                  'METHOD:PUBLISH', 'X-WR-CALNAME:' . self::testo($nome)];

        foreach ($eventi as $e) {
            $inizio = new \DateTimeImmutable($e['giorno'], new \DateTimeZone('UTC'));
            array_push($righe,
                'BEGIN:VEVENT',
                // Lo stesso evento ha sempre lo stesso nome: chi importa due volte
                // il file aggiorna le date invece di raddoppiarle.
                'UID:' . $e['id'] . '@temaecielo',
                'DTSTAMP:' . $marca,
                'DTSTART;VALUE=DATE:' . $inizio->format('Ymd'),
                'DTEND;VALUE=DATE:' . $inizio->modify('+1 day')->format('Ymd'),
                'SUMMARY:' . self::testo($e['titolo']),
                'DESCRIPTION:' . self::testo($e['testo']),
                'TRANSP:TRANSPARENT',
                'END:VEVENT',
            );
        }
        $righe[] = 'END:VCALENDAR';

        return implode("\r\n", array_map(self::piega(...), $righe)) . "\r\n";
    }

    private static function testo(string $s): string
    {
        $s = str_replace(["\r\n", "\r"], "\n", mb_scrub($s, 'UTF-8'));

        return str_replace(['\\', ';', ',', "\n"], ['\\\\', '\\;', '\\,', '\\n'], $s);
    }

    /** Le righe si spezzano a 75 byte, mai dentro un carattere. */
    private static function piega(string $riga): string
    {
        $fuori = [];
        $spazio = 75;
        while (strlen($riga) > $spazio) {
            $pezzo = mb_strcut($riga, 0, $spazio, 'UTF-8');
            $fuori[] = $pezzo;
            $riga = substr($riga, strlen($pezzo));
            $spazio = 74;   // dalla seconda in poi c'e' lo spazio davanti
        }
        $fuori[] = $riga;

        return implode("\r\n ", $fuori);
    }
}
