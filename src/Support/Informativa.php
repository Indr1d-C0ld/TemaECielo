<?php

declare(strict_types=1);

namespace App\Support;

use App\Core\Config;

/**
 * L'informativa sulla privacy.
 *
 * Il testo sta nelle pagine redazionali, e la regia lo cambia come vuole; il
 * modello da cui partire sta in db/pagine/informativa.md. Le cose che dipendono
 * dalla configurazione — quanto dura il registro, se gli indirizzi sono interi,
 * a chi si scrive — nel testo sono dei segnaposto fra doppie graffe, riempiti
 * quando la pagina si apre: un'informativa che dice «novanta giorni» mentre il
 * portale ne tiene mille e' peggio di nessuna informativa.
 */
final class Informativa
{
    public const SLUG = 'informativa';

    public static function modello(): string
    {
        return (string) file_get_contents(dirname(__DIR__, 2) . '/db/pagine/informativa.md');
    }

    /** Riempie i segnaposto conosciuti; gli altri restano, e si vedono. */
    public static function riempi(string $testo): string
    {
        $giorni   = (int) Config::get('privacy.purga_accessi_giorni', 0);
        $titolare = trim((string) Config::get('privacy.titolare', ''));
        $contatto = trim((string) Config::get('privacy.contatto', ''));

        return strtr($testo, [
            '{{durata_registro}}' => $giorni > 0
                ? 'si cancella da solo dopo **' . $giorni . ' giorni**'
                : 'si conserva **senza una scadenza**',
            '{{indirizzo_di_rete}}' => (bool) Config::get('privacy.anonimizza_ip', false)
                ? 'l\'indirizzo di rete, **accorciato** in modo che non indichi una singola connessione'
                : 'l\'indirizzo di rete, **per intero**',
            '{{titolare}}' => $titolare !== '' ? $titolare : 'chi gestisce questo server',
            '{{contatto}}' => $contatto !== ''
                ? '[da questa pagina](' . $contatto . ')'
                : 'nel [guestbook](/guestbook): i messaggi passano dalla moderazione, e una richiesta di questo genere non viene pubblicata',
        ]);
    }
}
