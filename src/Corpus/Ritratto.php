<?php

declare(strict_types=1);

namespace App\Corpus;

use App\Astro\Corpi;
use App\Astro\Dignita;

/**
 * Il ritratto: la carta raccontata come la racconterebbe un astrologo.
 *
 * La lettura a doppio registro va voce per voce — questo pianeta in questo
 * segno, questo aspetto — ed e' giusto cosi' per chi vuole capire la carta.
 * Chi vuole sapere «che persona descrive» ha bisogno d'altro: una sintesi che
 * tenga insieme il temperamento, la triade Sole-Luna-Ascendente, il pianeta
 * che da' il tono, la forma del cielo, il modo di amare e di agire, la
 * direzione pubblica.
 *
 * Il ritratto si compone da frammenti scritti a mano (ambiti `ritratto_*` del
 * corpus, una voce sola), scelti dai fatti della carta. Ogni paragrafo porta i
 * fatti da cui viene, cosi' il lettore vede perche' la carta dice quello che
 * dice. I testi parlano di «questa persona» e di «un temperamento», mai con
 * pronomi o aggettivi di genere: valgono per chiunque, anche per le carte
 * dell'archivio.
 */
final class Ritratto
{
    /** I quattro temperamenti della tradizione, dall'elemento che prevale. */
    public const TEMPERAMENTI = [
        'fuoco' => 'collerico', 'aria' => 'sanguigno', 'terra' => 'melanconico', 'acqua' => 'flemmatico',
    ];

    /** Sotto questo scarto fra i due elementi piu' forti il temperamento e' misto. */
    private const SCARTO_MISTO = 0.75;

    /** Un elemento con peso non oltre questo e' quasi assente. */
    private const QUASI_ASSENTE = 1.0;

    /** Su dieci corpi, quanti ne servono in un emisfero perche' prevalga. */
    private const EMISFERO_FORTE = 7;

    /** Le configurazioni che hanno un frammento, dalla piu' significativa. */
    private const CONFIGURAZIONI = ['gran_croce', 't_quadrata', 'yod', 'gran_trigono', 'aquilone', 'rettangolo_mistico', 'stellium'];

    /** Le figure di Jones che hanno un frammento. */
    private const FIGURE = ['fionda', 'fascio', 'secchio', 'ciotola', 'locomotiva', 'altalena', 'spruzzo'];

    public function __construct(private Corpus $corpus = new Corpus('moderno'))
    {
    }

    /**
     * @param array<string,mixed> $tema
     * @return array{sezioni:list<array{titolo:string,fatti:string,testo:string}>,dominante:?string}
     */
    public function monta(array $tema): array
    {
        $segni  = Corpi::segni();
        $nomi   = Corpi::elenco();
        $ignota = ($tema['carta']['ora_ignota'] ?? false) === true;
        $corpi  = $tema['corpi'] ?? [];
        $segnoDi = static fn (string $k): ?int => isset($corpi[$k]['segno']) ? (int) $corpi[$k]['segno'] : null;
        $elementoDi = static fn (?int $s): ?string => $s === null ? null : (string) $segni[$s]['elemento'];

        $sezioni = [];

        // --- 1. il temperamento ------------------------------------------------
        $el = $tema['bilanci']['segni']['elementi'] ?? [];
        $mo = $tema['bilanci']['segni']['modalita'] ?? [];
        if ($el !== []) {
            arsort($el);
            $chiavi = array_keys($el);
            $valori = array_values($el);
            $misto = ($valori[0] - ($valori[1] ?? 0)) < self::SCARTO_MISTO;
            $temperamento = $misto ? 'misto' : self::TEMPERAMENTI[$chiavi[0]];

            $pezzi = [$this->frammento('temperamento', $temperamento)];
            if ($mo !== []) {
                arsort($mo);
                $pezzi[] = $this->frammento('modalita', (string) array_key_first($mo));
            }
            $debole = (string) array_key_last($el);
            if ((float) $el[$debole] <= self::QUASI_ASSENTE) {
                $pezzi[] = $this->frammento('mancanza', $debole);
            }
            $sezioni[] = [
                'titolo' => 'Il temperamento',
                'fatti'  => implode(' · ', array_map(
                    static fn (string $k, $v): string => $k . ' ' . str_replace('.', ',', (string) round((float) $v, 1)),
                    array_keys($el), $el,
                )) . ($misto ? ' — nessun elemento prevale' : ' — temperamento ' . $temperamento),
                'testo'  => self::unisci($pezzi),
            ];
        }

        // --- 2. Sole, Luna, Ascendente -----------------------------------------
        $sSole = $segnoDi('sole');
        $sLuna = $segnoDi('luna');
        if ($sSole !== null && $sLuna !== null) {
            $coppia = [$elementoDi($sSole), $elementoDi($sLuna)];
            sort($coppia);
            $pezzi = [$this->frammento('sole_luna', implode('.', $coppia))];
            $fatti = 'Sole in ' . $segni[$sSole]['nome'] . ', Luna in ' . $segni[$sLuna]['nome'];
            if (!$ignota && isset($tema['punti']['asc']['segno'])) {
                $sAsc = (int) $tema['punti']['asc']['segno'];
                $pezzi[] = $this->frammento('ascendente', (string) $segni[$sAsc]['glifo']);
                $fatti .= ', Ascendente in ' . $segni[$sAsc]['nome'];
            }
            $sezioni[] = ['titolo' => 'Il nucleo', 'fatti' => $fatti, 'testo' => self::unisci($pezzi)];
        }

        // --- 3. il pianeta che da' il tono ---------------------------------------
        $dominante = self::dominante($tema);
        if ($dominante !== null) {
            $sezioni[] = [
                'titolo' => 'Il pianeta che dà il tono',
                'fatti'  => $nomi[$dominante['corpo']]['nome'] . ' — ' . implode(', ', $dominante['perche']),
                'testo'  => $this->frammento('dominante', $dominante['corpo']),
            ];
        }

        // --- 4. la forma del cielo -----------------------------------------------
        $pezzi = [];
        $fatti = [];
        $figura = (string) ($tema['bilanci']['figura']['tipo'] ?? '');
        if (in_array($figura, self::FIGURE, true)) {
            $pezzi[] = $this->frammento('figura', $figura);
            $fatti[] = 'figura a ' . mb_strtolower((string) $tema['bilanci']['figura']['nome']);
        }
        if (!$ignota) {
            $em = $tema['bilanci']['emisferi'] ?? [];
            foreach ([['sopra_orizzonte', 'sotto_orizzonte', 'sopra', 'sotto', 'sopra l\'orizzonte', 'sotto l\'orizzonte'],
                      ['est', 'ovest', 'est', 'ovest', 'a oriente', 'a occidente']] as [$a, $b, $ka, $kb, $da, $db]) {
                $na = (int) ($em[$a] ?? 0);
                $nb = (int) ($em[$b] ?? 0);
                if (max($na, $nb) >= self::EMISFERO_FORTE) {
                    $pezzi[] = $this->frammento('emisfero', $na >= $nb ? $ka : $kb);
                    $fatti[] = max($na, $nb) . ' corpi su ' . ($na + $nb) . ' ' . ($na >= $nb ? $da : $db);
                }
            }
        }
        $configurazioni = array_values(array_filter(
            $tema['configurazioni'] ?? [],
            static fn (array $c): bool => in_array($c['tipo'] ?? '', self::CONFIGURAZIONI, true),
        ));
        usort($configurazioni, static fn (array $x, array $y): int =>
            array_search($x['tipo'], self::CONFIGURAZIONI, true) <=> array_search($y['tipo'], self::CONFIGURAZIONI, true));
        $vistiTipi = [];
        foreach ($configurazioni as $c) {
            if (isset($vistiTipi[$c['tipo']]) || count($vistiTipi) >= 2) {
                continue;
            }
            $vistiTipi[$c['tipo']] = true;
            $elenco = self::elencoItaliano(array_map(
                static fn (string $k): string => (string) ($nomi[$k]['nome'] ?? ucfirst($k)),
                array_values(array_filter((array) ($c['corpi'] ?? []), 'is_string')),
            ));
            $frammento = $this->frammento('configurazione', (string) $c['tipo']);
            if ($frammento !== '' && $elenco !== '') {
                $pezzi[] = sprintf($frammento, $elenco);
                $fatti[] = mb_strtolower((string) $c['nome']);
            }
        }
        if ($pezzi !== []) {
            $sezioni[] = ['titolo' => 'La forma del cielo', 'fatti' => implode(' · ', $fatti), 'testo' => self::unisci($pezzi)];
        }

        // --- 5. amare e agire ------------------------------------------------------
        $sVen = $segnoDi('venere');
        $sMar = $segnoDi('marte');
        if ($sVen !== null && $sMar !== null) {
            $sezioni[] = [
                'titolo' => 'Amare e agire',
                'fatti'  => 'Venere in ' . $segni[$sVen]['nome'] . ', Marte in ' . $segni[$sMar]['nome'],
                'testo'  => self::unisci([
                    $this->frammento('venere', (string) $elementoDi($sVen)),
                    $this->frammento('marte', (string) $elementoDi($sMar)),
                ]),
            ];
        }

        // --- 6. la vocazione -------------------------------------------------------
        if (!$ignota && isset($tema['punti']['mc']['segno'])) {
            $sMc = (int) $tema['punti']['mc']['segno'];
            $sezioni[] = [
                'titolo' => 'La direzione',
                'fatti'  => 'Medio Cielo in ' . $segni[$sMc]['nome'],
                'testo'  => $this->frammento('vocazione', (string) $segni[$sMc]['elemento']),
            ];
        }

        // --- 7. la chiusura ----------------------------------------------------------
        $sezioni[] = [
            'titolo' => 'Per finire',
            'fatti'  => '',
            'testo'  => self::unisci([
                $ignota ? $this->frammento('chiusura', 'ora_ignota') : '',
                $this->frammento('chiusura', 'generale'),
            ]),
        ];

        return [
            'sezioni'   => array_values(array_filter($sezioni, static fn (array $s): bool => trim($s['testo']) !== '')),
            'dominante' => $dominante['corpo'] ?? null,
        ];
    }

    /**
     * Il pianeta che da' il tono alla carta.
     *
     * Non c'e' un metodo solo nella tradizione; questo somma i criteri su cui
     * quasi tutti concordano, e dichiara quali hanno pesato: la forza per
     * dignita' e per casa, la vicinanza a un angolo, la signoria sull'Ascendente
     * e sul segno del Sole, il numero di aspetti stretti.
     *
     * @param array<string,mixed> $tema
     * @return array{corpo:string,punteggio:float,perche:list<string>}|null
     */
    public static function dominante(array $tema): ?array
    {
        $segni  = Corpi::segni();
        $ignota = ($tema['carta']['ora_ignota'] ?? false) === true;
        $angoli = [];
        if (!$ignota && isset($tema['punti']['asc']['lon'], $tema['punti']['mc']['lon'])) {
            $asc = (float) $tema['punti']['asc']['lon'];
            $mc  = (float) $tema['punti']['mc']['lon'];
            $angoli = ['all\'Ascendente' => $asc, 'al Medio Cielo' => $mc,
                       'al Discendente' => Corpi::norma($asc + 180), 'al Fondo Cielo' => Corpi::norma($mc + 180)];
        }
        // Il signore dell'Ascendente e' uno, quello tradizionale: lo stesso della
        // lettura e delle tavole. Il reggente moderno (Plutone per lo Scorpione)
        // pesa uguale ma si chiama col suo nome: prima la pagina presentava due
        // «signori dell'Ascendente» diversi a poche righe di distanza.
        $signoriAsc = [];
        if ($angoli !== [] && isset($tema['punti']['asc']['segno'])) {
            $s = $segni[(int) $tema['punti']['asc']['segno']];
            $signoriAsc = [(string) $s['domicilio'] => 'signore dell\'Ascendente']
                + [(string) $s['domicilio_moderno'] => 'reggente moderno dell\'Ascendente'];
        }
        $signoreSole = isset($tema['corpi']['sole']['segno'])
            ? (string) $segni[(int) $tema['corpi']['sole']['segno']]['domicilio'] : '';

        $aspetti = [];
        foreach ($tema['aspetti']['elenco'] ?? [] as $a) {
            if ((float) ($a['orbe'] ?? 99) <= 4.0) {
                $aspetti[$a['a']] = ($aspetti[$a['a']] ?? 0) + 1;
                $aspetti[$a['b']] = ($aspetti[$a['b']] ?? 0) + 1;
            }
        }

        $migliore = null;
        foreach (Corpi::dieci() as $k) {
            $c = $tema['corpi'][$k] ?? null;
            if (!is_array($c)) {
                continue;
            }
            $punti = 0.5 * Dignita::peso($c);
            $perche = [];
            foreach ((array) ($c['dignita']['voci'] ?? []) as $v) {
                if (in_array($v['tipo'] ?? '', ['domicilio', 'esaltazione'], true)) {
                    $perche[] = 'in ' . mb_strtolower((string) $v['nome']);
                }
            }
            foreach ($angoli as $dove => $lon) {
                if (Corpi::distanza((float) $c['lon'], $lon) <= 8.0) {
                    $punti += 8;
                    $perche[] = 'vicino ' . $dove;
                    break;
                }
            }
            if (isset($signoriAsc[$k])) {
                $punti += 6;
                $perche[] = $signoriAsc[$k];
            }
            if ($k === $signoreSole && $k !== 'sole') {
                $punti += 3;
                $perche[] = 'signore del segno del Sole';
            }
            if (in_array($k, ['sole', 'luna'], true)) {
                $punti += 2;
            }
            $n = $aspetti[$k] ?? 0;
            $punti += $n;
            if ($n >= 4) {
                $perche[] = $n . ' aspetti stretti';
            }
            if ($migliore === null || $punti > $migliore['punteggio']) {
                $migliore = ['corpo' => $k, 'punteggio' => $punti, 'perche' => $perche];
            }
        }
        if ($migliore !== null && $migliore['perche'] === []) {
            $migliore['perche'] = ['il più forte per dignità e aspetti'];
        }

        return $migliore;
    }

    private function frammento(string $ambito, string $chiave): string
    {
        return trim((string) ($this->corpus->trova('ritratto_' . $ambito, $chiave)['corpo'] ?? ''));
    }

    /**
     * Un frammento per paragrafo: tre frammenti in un blocco solo si leggono
     * male. La vista divide sulle righe vuote.
     *
     * @param list<string> $pezzi
     */
    private static function unisci(array $pezzi): string
    {
        return implode("\n\n", array_filter(array_map('trim', $pezzi), static fn (string $p): bool => $p !== ''));
    }

    /** «Sole, Mercurio e Venere». @param list<string> $nomi */
    public static function elencoItaliano(array $nomi): string
    {
        $nomi = array_values(array_unique($nomi));
        if (count($nomi) <= 1) {
            return (string) ($nomi[0] ?? '');
        }
        $ultimo = array_pop($nomi);

        return implode(', ', $nomi) . ' e ' . $ultimo;
    }
}
