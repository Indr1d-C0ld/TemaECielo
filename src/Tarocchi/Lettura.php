<?php

declare(strict_types=1);

namespace App\Tarocchi;

use App\Astro\Corpi;
use App\Astro\Tema;

/**
 * La lettura della carta del giorno: il messaggio per la giornata, il
 * significato della carta, e il suo legame col cielo.
 *
 * Il legame e' quello della Golden Dawn — ogni carta ha un pianeta, un segno,
 * un decano o un elemento. Senza una carta natale si dice che cosa rappresenta
 * e dove sta oggi quel pianeta; con una carta natale si dice anche in quale
 * casa del tema cade il suo tratto di zodiaco, e quali pianeti di nascita ci
 * stanno dentro: e' li' che la tradizione direbbe che la carta «parla».
 */
final class Lettura
{
    /** Le dodici case, dette in breve per una persona. */
    private const CASE = [
        1 => 'l\'identità e il modo di presentarsi', 2 => 'le risorse e ciò a cui si dà valore',
        3 => 'la comunicazione, gli scambi, le persone vicine', 4 => 'la casa, la famiglia, le radici',
        5 => 'la creatività, il gioco, gli amori', 6 => 'il lavoro di ogni giorno e le abitudini',
        7 => 'le relazioni e gli incontri', 8 => 'le trasformazioni e ciò che si condivide',
        9 => 'gli studi, i viaggi, le convinzioni', 10 => 'la vocazione e il ruolo pubblico',
        11 => 'le amicizie e i progetti', 12 => 'il mondo interiore e ciò che resta nascosto',
    ];

    /**
     * @param array<string,mixed> $carta
     * @param array<string,mixed>|null $tema la carta natale di chi estrae
     * @param array<string,array<string,mixed>> $oggi le posizioni di oggi (worker «posizioni»)
     * @return array{messaggio:string,significato:string,cielo:list<string>,parole:list<string>}
     */
    public static function componi(array $carta, bool $rovesciata, ?array $tema, array $oggi): array
    {
        $segni = Corpi::segni();
        $nomi = Corpi::elenco();
        $x = (array) ($carta['corrispondenza'] ?? []);
        $cielo = [];

        $corrispondenza = Mazzo::corrispondenza($carta);
        if ($corrispondenza !== '') {
            $cielo[] = $carta['nome'] . ' corrisponde a ' . $corrispondenza . '.';
        }

        // Dove sta oggi il pianeta della carta, o quello del decano.
        $pianeta = match ($x['tipo'] ?? '') {
            'pianeta' => (string) $x['chiave'],
            'decano'  => (string) $x['pianeta'],
            'elemento' => (string) ($x['pianeta_moderno'] ?? ''),
            default   => '',
        };
        if ($pianeta !== '' && isset($oggi[$pianeta]['lon'])) {
            $lon = (float) $oggi[$pianeta]['lon'];
            $frase = 'Oggi ' . ($nomi[$pianeta]['nome'] ?? $pianeta) . ' è in ' . $segni[Corpi::segnoDi($lon)]['nome']
                . (($oggi[$pianeta]['retrogrado'] ?? false) ? ', retrogrado' : '');
            if ($tema !== null && isset($tema['case']['cuspidi']) && ($tema['carta']['ora_ignota'] ?? false) !== true) {
                $casa = Tema::casaDi($lon, $tema['case']['cuspidi']);
                $frase .= ', e attraversa la casa ' . self::romano($casa) . ' del tema: ' . self::CASE[$casa];
            }
            $cielo[] = $frase . '.';
        }

        // Il tratto di zodiaco della carta, nel tema di chi la estrae.
        $arco = Mazzo::arco($carta);
        if ($arco !== null && $tema !== null) {
            $dentro = [];
            foreach (Corpi::dieci() as $k) {
                $l = (float) ($tema['corpi'][$k]['lon'] ?? -1);
                if ($l >= $arco[0] && $l < $arco[1]) {
                    $dentro[] = (string) $nomi[$k]['nome'];
                }
            }
            $frase = '';
            if (($tema['carta']['ora_ignota'] ?? false) !== true && isset($tema['case']['cuspidi'])) {
                $casa = Tema::casaDi(($arco[0] + $arco[1]) / 2, $tema['case']['cuspidi']);
                $frase = 'Nel tema, quel tratto di zodiaco cade nella casa ' . self::romano($casa) . ' — ' . self::CASE[$casa];
            }
            if ($dentro !== []) {
                $frase .= ($frase === '' ? 'Nel tema' : ',') . ' e ospita '
                    . \App\Corpus\Ritratto::elencoItaliano($dentro) . ' di nascita: è lì che la carta tocca più da vicino';
            }
            if ($frase !== '') {
                $cielo[] = $frase . '.';
            }
        }

        // La Luna di oggi: il colore della giornata per tutti.
        if (isset($oggi['luna']['lon'])) {
            $sl = Corpi::segnoDi((float) $oggi['luna']['lon']);
            $elementoCarta = (string) ($carta['elemento'] ?? '');
            $frase = 'La Luna di oggi è in ' . $segni[$sl]['nome'];
            if ($elementoCarta !== '' && $segni[$sl]['elemento'] === $elementoCarta) {
                $frase .= ', un segno dello stesso elemento della carta: la sua voce oggi si sente di più';
            }
            $cielo[] = $frase . '.';
        }

        return [
            'messaggio'   => (string) ($rovesciata ? $carta['giorno_rovescio'] : $carta['giorno']),
            'significato' => (string) ($rovesciata ? $carta['rovescio'] : $carta['significato']),
            'cielo'       => $cielo,
            'parole'      => array_values((array) ($rovesciata ? $carta['parole_rovescio'] : $carta['parole'])),
        ];
    }

    private static function romano(int $n): string
    {
        return ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$n] ?? (string) $n;
    }
}
