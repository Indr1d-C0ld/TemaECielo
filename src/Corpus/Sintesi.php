<?php

declare(strict_types=1);

namespace App\Corpus;

use App\Astro\Corpi;

/**
 * La carta in poche righe, accanto alla ruota.
 *
 * Chi apre una carta vuole sapere subito tre cose — Sole, Luna, Ascendente — e
 * poi che cosa conta di piu'. Prima bisognava scorrere sei schermate di testo
 * per arrivare al disegno, e altre quattro per le posizioni. Qui non c'e'
 * niente di nuovo: sono gli stessi fatti delle tavole, scelti e messi in fila.
 */
final class Sintesi
{
    private const ROMANI = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    /**
     * @param array<string,mixed> $tema
     * @return list<array{eti:string,valore:string,nota:string,glifo:string,corpo:string}>
     */
    public static function monta(array $tema): array
    {
        $segni  = Corpi::segni();
        $nomi   = Corpi::elenco();
        $ignota = ($tema['carta']['ora_ignota'] ?? false) === true;
        $corpi  = $tema['corpi'] ?? [];

        // «Pesci, IV casa»: con l'ora ignota la casa non si nomina.
        $dove = static function (string $k) use ($corpi, $segni, $ignota): string {
            $s = $segni[(int) $corpi[$k]['segno']]['nome'];

            return $ignota ? $s : $s . ', casa ' . self::ROMANI[(int) $corpi[$k]['casa']];
        };
        $riga = static fn (string $eti, string $valore, string $nota = '', string $glifo = '', string $corpo = ''): array
            => ['eti' => $eti, 'valore' => $valore, 'nota' => $nota, 'glifo' => $glifo, 'corpo' => $corpo];

        $righe = [];

        foreach (['sole', 'luna'] as $k) {
            if (isset($corpi[$k])) {
                $righe[] = $riga((string) $nomi[$k]['nome'], $dove($k), '', (string) $nomi[$k]['glifo'], $k);
            }
        }

        if (!$ignota && isset($tema['punti']['asc']['lon'])) {
            $s = $segni[Corpi::segnoDi((float) $tema['punti']['asc']['lon'])];
            $righe[] = $riga('Ascendente', (string) $s['nome'], '', (string) $s['glifo']);

            $signore = (string) $s['domicilio'];
            $moderno = (string) $s['domicilio_moderno'];
            if (isset($corpi[$signore])) {
                $righe[] = $riga(
                    'Signore dell\'Ascendente',
                    $nomi[$signore]['nome'] . ' in ' . $dove($signore),
                    $moderno !== $signore ? 'reggente moderno: ' . $nomi[$moderno]['nome'] : '',
                    (string) $nomi[$signore]['glifo'],
                    $signore,
                );
            }
        }

        $dominante = Ritratto::dominante($tema);
        if ($dominante !== null) {
            $k = $dominante['corpo'];
            $righe[] = $riga('Dà il tono', (string) $nomi[$k]['nome'], implode(', ', $dominante['perche']), (string) $nomi[$k]['glifo'], $k);
        }

        $forte = self::piuForte($corpi);
        if ($forte !== null && $forte !== ($dominante['corpo'] ?? null)) {
            $righe[] = $riga(
                'Più forte per dignità', (string) $nomi[$forte]['nome'],
                sprintf('%+d nella tavola di Lilly', (int) $corpi[$forte]['punteggio_totale']),
                (string) $nomi[$forte]['glifo'], $forte,
            );
        }

        $luna = $tema['fenomeni']['luna']['fase_nome'] ?? null;
        if (is_string($luna) && $luna !== '') {
            $illuminata = $tema['fenomeni']['luna']['illuminazione'] ?? null;
            $righe[] = $riga('Fase in cielo', $luna,
                is_numeric($illuminata) ? round((float) $illuminata * 100) . '% illuminata' : '');
        }

        $stretti = self::aspettiStretti($tema);
        if ($stretti !== []) {
            $righe[] = $riga('Aspetti più stretti', implode(' · ', $stretti));
        }

        return $righe;
    }

    /**
     * Il primo dei sette nella tavola di Lilly; nessuno, se il primo posto e' pari.
     *
     * @param array<string,array<string,mixed>> $corpi
     */
    private static function piuForte(array $corpi): ?string
    {
        $punti = [];
        foreach (Corpi::sette() as $k) {
            if (isset($corpi[$k]['punteggio_totale'])) {
                $punti[$k] = (int) $corpi[$k]['punteggio_totale'];
            }
        }
        if ($punti === []) {
            return null;
        }
        arsort($punti);
        $valori = array_values($punti);

        return ($valori[0] <= 0 || ($valori[1] ?? null) === $valori[0]) ? null : (string) array_key_first($punti);
    }

    /**
     * I tre aspetti con l'orbe minore, fra i dieci corpi.
     *
     * @param array<string,mixed> $tema
     * @return list<string>
     */
    private static function aspettiStretti(array $tema): array
    {
        $dieci = Corpi::dieci();
        $a = array_filter(
            (array) ($tema['aspetti']['elenco'] ?? []),
            static fn (array $x): bool => in_array($x['a'], $dieci, true) && in_array($x['b'], $dieci, true),
        );
        usort($a, static fn (array $x, array $y): int => (float) $x['orbe'] <=> (float) $y['orbe']);

        return array_map(
            static fn (array $x): string => sprintf('%s %s %s (%s°)', $x['nome_a'], mb_strtolower((string) $x['aspetto_nome']),
                $x['nome_b'], number_format((float) $x['orbe'], 1, ',', '')),
            array_slice($a, 0, 3),
        );
    }
}
