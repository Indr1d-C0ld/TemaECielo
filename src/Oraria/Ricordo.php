<?php

declare(strict_types=1);

namespace App\Oraria;

use App\Core\Config;

/**
 * Il ricordo dell'ultima domanda, per la regola di Lilly: chi ripete la stessa
 * domanda per avere un'altra risposta «tenta il cielo», e il cielo gli
 * rimanda la prima.
 *
 * Sta in un cookie firmato, non sul server: niente database, niente file.
 * Dentro non c'e' il testo della domanda, solo la sua impronta (un HMAC con
 * la chiave del portale: dall'impronta non si risale al testo), l'istante e
 * il luogo per cui il cielo e' stato eretto. Dura un giorno.
 */
final class Ricordo
{
    public const COOKIE = 'tec_domanda';
    public const DURATA = 86400;

    /** L'impronta di una domanda: uguale per due domande che differiscono solo in maiuscole, spazi e punteggiatura. */
    public static function impronta(string $domanda, string $argomento): string
    {
        return substr(hash_hmac('sha256', 'domanda|' . $argomento . '|' . self::normalizza($domanda), self::chiave()), 0, 32);
    }

    public static function normalizza(string $domanda): string
    {
        $d = mb_strtolower($domanda, 'UTF-8');
        $d = (string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', $d);

        return trim($d);
    }

    /**
     * @param array{impronta:string,istante:int,argomento:string,luogo:array{nome:string,contesto?:string,id?:int,lat:float,lon:float,alt:int,fuso:string}} $ricordo
     */
    public static function scrivi(array $ricordo): string
    {
        $corpo = rtrim(strtr(base64_encode((string) json_encode($ricordo, JSON_UNESCAPED_UNICODE)), '+/', '-_'), '=');

        return $corpo . '.' . self::firma($corpo);
    }

    /**
     * Il ricordo, se il cookie e' integro e non e' scaduto.
     *
     * @return array{impronta:string,istante:int,argomento:string,luogo:array{nome:string,lat:float,lon:float,alt:int,fuso:string}}|null
     */
    public static function leggi(?string $cookie, ?int $adesso = null): ?array
    {
        if ($cookie === null || strlen($cookie) > 2048 || !str_contains($cookie, '.')) {
            return null;
        }
        [$corpo, $firma] = explode('.', $cookie, 2);
        if (!hash_equals(self::firma($corpo), $firma)) {
            return null;
        }
        $r = json_decode((string) base64_decode(strtr($corpo, '-_', '+/'), true), true);
        if (!is_array($r) || !is_string($r['impronta'] ?? null) || !is_int($r['istante'] ?? null)
            || !is_string($r['argomento'] ?? null) || !is_array($r['luogo'] ?? null)) {
            return null;
        }
        $eta = ($adesso ?? time()) - $r['istante'];

        return $eta >= 0 && $eta < self::DURATA ? $r : null;
    }

    private static function firma(string $corpo): string
    {
        return substr(hash_hmac('sha256', 'ricordo|' . $corpo, self::chiave()), 0, 32);
    }

    private static function chiave(): string
    {
        return (string) Config::get('sicurezza.chiave', 'temaecielo');
    }
}
