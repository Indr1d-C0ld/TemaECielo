<?php

declare(strict_types=1);

namespace App\Oraria;

/**
 * Gli argomenti di una domanda oraria, e la casa che ciascuno chiama in causa.
 *
 * Elenco chiuso: la casa del quesito e' la scelta che decide tutto il giudizio,
 * e non si lascia indovinare al testo libero della domanda.
 *
 * Fuori, per scelta, le domande sulla salute (della sesta casa resta solo
 * l'impiego), sulla morte e sulle eredita' (ottava) e quelle sui nemici
 * nascosti e la prigionia (dodicesima). Lilly le giudicava; un portale che risponde «no» a «guariro'?»
 * con la faccia di un dado non fa un gioco, fa un danno.
 */
final class Argomenti
{
    /**
     * chiave => [casa, etichetta del modulo, cosa significa nel giudizio]
     *
     * @return array<string,array{casa:int,etichetta:string,quesito:string}>
     */
    public static function elenco(): array
    {
        return [
            'amore'    => ['casa' => 7,  'etichetta' => 'Amore, matrimonio, soci, contratti',   'quesito' => "l'altra persona"],
            'denaro'   => ['casa' => 2,  'etichetta' => 'Denaro, beni, acquisti',               'quesito' => 'il denaro'],
            'smarrito' => ['casa' => 2,  'etichetta' => 'Una cosa smarrita',                    'quesito' => 'la cosa smarrita'],
            'notizie'  => ['casa' => 3,  'etichetta' => 'Notizie, fratelli, brevi viaggi, documenti', 'quesito' => 'la notizia'],
            'casa'     => ['casa' => 4,  'etichetta' => 'Casa, terreni, genitori, trasloco',    'quesito' => 'la casa'],
            'figli'    => ['casa' => 5,  'etichetta' => 'Figli, gravidanza, divertimenti',      'quesito' => 'la cosa sperata'],
            'impiego'  => ['casa' => 6,  'etichetta' => 'Lavoro alle dipendenze, colleghi',     'quesito' => "l'impiego"],
            'viaggi'   => ['casa' => 9,  'etichetta' => 'Viaggi lunghi, studi, cause legali',   'quesito' => 'il viaggio o la causa'],
            'carriera' => ['casa' => 10, 'etichetta' => 'Carriera, promozioni, reputazione',    'quesito' => 'la carriera'],
            'amici'    => ['casa' => 11, 'etichetta' => 'Amici, speranze, desideri',            'quesito' => 'la speranza'],
            // In Lilly «la cosa chiesta», quando non ha una casa sua, sta nella settima.
            'altro'    => ['casa' => 7,  'etichetta' => 'Altro',                                'quesito' => 'la cosa chiesta'],
        ];
    }

    public static function valido(string $chiave): bool
    {
        return isset(self::elenco()[$chiave]);
    }

    public static function casa(string $chiave): int
    {
        return self::elenco()[$chiave]['casa'] ?? 7;
    }
}
