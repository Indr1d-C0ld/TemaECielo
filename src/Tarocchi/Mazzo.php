<?php

declare(strict_types=1);

namespace App\Tarocchi;

use App\Astro\Corpi;

/**
 * Il mazzo: le 78 carte del Rider-Waite-Smith (1909), con i significati scritti
 * per il portale e le corrispondenze astrologiche della Golden Dawn.
 *
 * I dati stanno in db/semi/tarocchi.php e non nel database: non cambiano, e un
 * file si legge una volta per richiesta. Le immagini stanno in
 * assets/tarocchi/carte (600 px) e assets/tarocchi/mini (180 px), con lo
 * stesso nome della chiave; da dove vengono lo dice assets/tarocchi/FONTI.md.
 */
final class Mazzo
{
    /** @var array<string,string> */
    public const SEMI = ['bastoni' => 'Bastoni', 'coppe' => 'Coppe', 'spade' => 'Spade', 'denari' => 'Denari'];

    /** @var list<array<string,mixed>>|null */
    private static ?array $carte = null;

    /** @return list<array<string,mixed>> */
    public static function carte(): array
    {
        if (self::$carte === null) {
            $file = (string) ($GLOBALS['__project_root'] ?? dirname(__DIR__, 2)) . '/db/semi/tarocchi.php';
            $dati = is_file($file) ? require $file : [];
            self::$carte = is_array($dati) ? array_values($dati) : [];
        }

        return self::$carte;
    }

    /** @return array<string,mixed>|null */
    public static function carta(string $chiave): ?array
    {
        foreach (self::carte() as $c) {
            if ($c['chiave'] === $chiave) {
                return $c;
            }
        }

        return null;
    }

    public static function immagine(string $chiave, bool $mini = false): string
    {
        return '/assets/tarocchi/' . ($mini ? 'mini' : 'carte') . '/' . $chiave . '.jpg';
    }

    /**
     * La corrispondenza astrologica, in una frase: «Marte nel primo decano
     * dell'Ariete», «Il pianeta Mercurio», «L'elemento acqua».
     *
     * @param array<string,mixed> $c
     */
    public static function corrispondenza(array $c): string
    {
        $x = (array) ($c['corrispondenza'] ?? []);
        $segni = [];
        foreach (Corpi::segni() as $s) {
            $segni[(string) $s['glifo']] = (string) $s['nome'];
        }
        $pianeta = static fn (string $k): string => (string) (Corpi::elenco()[$k]['nome'] ?? ucfirst($k));
        $ordinale = [1 => 'primo', 2 => 'secondo', 3 => 'terzo'];

        return match ($x['tipo'] ?? '') {
            'pianeta'  => match ((string) $x['chiave']) {
                'sole' => 'il Sole', 'luna' => 'la Luna', default => 'il pianeta ' . $pianeta((string) $x['chiave']),
            },
            'segno'    => 'il segno ' . self::delSegno($segni[(string) $x['chiave']] ?? ''),
            'elemento' => 'l\'elemento ' . $x['chiave']
                . (isset($x['pianeta_moderno']) ? ' (e, per i moderni, ' . $pianeta((string) $x['pianeta_moderno']) . ')' : ''),
            'decano'   => $pianeta((string) $x['pianeta']) . ' nel ' . ($ordinale[(int) $x['decano']] ?? '') . ' decano '
                . self::delSegno($segni[(string) $x['segno']] ?? ''),
            'segni'    => 'il passaggio dal segno ' . self::delSegno($segni[(string) $x['da']] ?? '') . ' al segno '
                . self::delSegno($segni[(string) $x['a']] ?? ''),
            default    => '',
        };
    }

    /** «dell'Ariete», «del Toro», «dei Gemelli». */
    public static function delSegno(string $nome): string
    {
        return match (true) {
            $nome === 'Gemelli' || $nome === 'Pesci' => 'dei ' . $nome,
            $nome === '' => '',
            in_array(mb_substr($nome, 0, 1), ['A', 'E', 'I', 'O', 'U'], true) => 'dell\'' . $nome,
            default => 'del ' . $nome,
        };
    }

    /**
     * L'arco dello zodiaco che la carta rappresenta, in gradi di longitudine:
     * serve a dire dove cade nel tema di chi la estrae.
     *
     * @param array<string,mixed> $c
     * @return array{0:float,1:float}|null
     */
    public static function arco(array $c): ?array
    {
        $x = (array) ($c['corrispondenza'] ?? []);
        $indice = [];
        foreach (Corpi::segni() as $i => $s) {
            $indice[(string) $s['glifo']] = $i;
        }

        return match ($x['tipo'] ?? '') {
            'segno'  => isset($indice[$x['chiave']]) ? [$indice[$x['chiave']] * 30.0, $indice[$x['chiave']] * 30.0 + 30.0] : null,
            'decano' => isset($indice[$x['segno']])
                ? [$indice[$x['segno']] * 30.0 + ((int) $x['decano'] - 1) * 10.0, $indice[$x['segno']] * 30.0 + (int) $x['decano'] * 10.0]
                : null,
            default  => null,
        };
    }
}
