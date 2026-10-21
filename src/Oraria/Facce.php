<?php

declare(strict_types=1);

namespace App\Oraria;

/**
 * Le venti facce dell'icosaedro.
 *
 * La palla 8 ha dentro un dado a venti facce: dieci risposte favorevoli,
 * cinque incerte, cinque contrarie. Qui la proporzione e' la stessa, ma ogni
 * faccia corrisponde a un esito del giudizio, e la sceglie il cielo, non il
 * caso: stesso istante e stesso luogo, stessa faccia.
 *
 * I testi sono del portale, in un italiano appena antico.
 */
final class Facce
{
    public const SI    = 'si';
    public const FORSE = 'forse';
    public const NO    = 'no';

    /**
     * esito => [numero della faccia, tono, risposta]
     *
     * @return array<string,array{faccia:int,tono:string,testo:string}>
     */
    public static function elenco(): array
    {
        return [
            // --- favorevoli -------------------------------------------------
            'si_pieno'        => ['faccia' => 1,  'tono' => self::SI,    'testo' => 'Il cielo acconsente pienamente'],
            'si_trigono'      => ['faccia' => 2,  'tono' => self::SI,    'testo' => 'Sì, e senza fatica'],
            'si_sestile'      => ['faccia' => 3,  'tono' => self::SI,    'testo' => "Sì, se cogli l'occasione"],
            'si_congiunzione' => ['faccia' => 4,  'tono' => self::SI,    'testo' => 'Sì: la cosa ti viene incontro'],
            'si_ricezione'    => ['faccia' => 5,  'tono' => self::SI,    'testo' => 'Sì, e con buona volontà da entrambe le parti'],
            'si_traslazione'  => ['faccia' => 6,  'tono' => self::SI,    'testo' => 'Sì, per mano di un terzo'],
            'si_collezione'   => ['faccia' => 7,  'tono' => self::SI,    'testo' => 'Sì, se chi può di più ci mette mano'],
            'si_luna'         => ['faccia' => 8,  'tono' => self::SI,    'testo' => 'Sì: la Luna porta la cosa'],
            'si_fatica'       => ['faccia' => 9,  'tono' => self::SI,    'testo' => 'Si compie, ma con fatica'],
            'si_lento'        => ['faccia' => 10, 'tono' => self::SI,    'testo' => 'Sì, ma ci vorrà tempo'],
            // --- incerte ----------------------------------------------------
            'presto'          => ['faccia' => 11, 'tono' => self::FORSE, 'testo' => 'È troppo presto per chiederlo'],
            'deciso'          => ['faccia' => 12, 'tono' => self::FORSE, 'testo' => 'La cosa è già decisa'],
            'rimpianto'       => ['faccia' => 13, 'tono' => self::FORSE, 'testo' => 'Si compie, e forse te ne pentirai'],
            'rifrenazione'    => ['faccia' => 14, 'tono' => self::FORSE, 'testo' => 'Sembra di sì, ma qualcuno si tira indietro'],
            'debole'          => ['faccia' => 15, 'tono' => self::FORSE, 'testo' => 'Sì, ma non come lo speri'],
            // --- contrarie --------------------------------------------------
            'vuoto'           => ['faccia' => 16, 'tono' => self::NO,    'testo' => 'Non ne verrà nulla'],
            'proibizione'     => ['faccia' => 17, 'tono' => self::NO,    'testo' => 'Un terzo si mette in mezzo'],
            'separazione'     => ['faccia' => 18, 'tono' => self::NO,    'testo' => 'Il momento è passato'],
            'malefici'        => ['faccia' => 19, 'tono' => self::NO,    'testo' => 'Meglio di no: il prezzo è troppo alto'],
            'nessuno'         => ['faccia' => 20, 'tono' => self::NO,    'testo' => 'Il cielo non lo concede'],
        ];
    }

    /** @return array{faccia:int,tono:string,testo:string} */
    public static function di(string $esito): array
    {
        return self::elenco()[$esito] ?? self::elenco()['nessuno'];
    }
}
