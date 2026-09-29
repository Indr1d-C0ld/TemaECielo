<?php

declare(strict_types=1);

namespace App\Tarocchi;

use App\Core\Config;
use DateTimeImmutable;
use DateTimeZone;

/**
 * La carta del giorno.
 *
 * Non si estrae a caso a ogni visita: la carta e' una funzione del giorno e di
 * chi la chiede. Riaprire la pagina, o tornare la sera, mostra la stessa carta
 * — e' la regola del rito, una carta al giorno, ottenuta senza tenere niente
 * in un database.
 *
 * «Chi la chiede» e' la carta del visitatore, se ne ha una aperta in questa
 * sessione — allora la lettura si lega al suo tema — oppure un identificativo
 * casuale in un cookie tecnico, che non dice niente di chi lo porta. L'impronta
 * e' firmata con la chiave del portale: dall'identificativo non si puo'
 * prevedere la carta di domani.
 */
final class Estrazione
{
    public const COOKIE = 'temaecielo_tarocco';

    /** Il giorno del rito, sull'orologio del portale. */
    public static function giorno(?int $istante = null): string
    {
        return (new DateTimeImmutable('@' . ($istante ?? time())))
            ->setTimezone(new DateTimeZone((string) Config::get('app.timezone', 'Europe/Rome')))
            ->format('Y-m-d');
    }

    /**
     * @return array{carta:array<string,mixed>,rovesciata:bool}|null
     */
    public static function carta(string $giorno, string $seme): ?array
    {
        $carte = Mazzo::carte();
        if ($carte === []) {
            return null;
        }
        $h = hash_hmac('sha256', 'tarocco|' . $giorno . '|' . $seme, (string) Config::get('sicurezza.chiave', 'temaecielo'));

        return [
            'carta'      => $carte[hexdec(substr($h, 0, 8)) % count($carte)],
            'rovesciata' => hexdec(substr($h, 8, 2)) % 2 === 1,
        ];
    }

    /** Un identificativo nuovo, per il cookie. */
    public static function nuovoSeme(): string
    {
        return bin2hex(random_bytes(16));
    }

    public static function semeValido(?string $s): bool
    {
        return $s !== null && preg_match('/^[a-f0-9]{32}$/', $s) === 1;
    }
}
