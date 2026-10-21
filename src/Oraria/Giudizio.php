<?php

declare(strict_types=1);

namespace App\Oraria;

use App\Astro\Corpi;
use App\Astro\Dignita;
use App\Astro\Tema;

/**
 * Il giudizio di una domanda oraria, con le regole di William Lilly
 * (*Christian Astrology*, 1647, libro II), semplificate ma non inventate.
 *
 * Lavora su una carta gia' composta (`Tema::componi`), eretta per l'istante e
 * il luogo della domanda con le case di Regiomontano: da qui in giu' non si
 * toccano le effemeridi, e le prove possono costruire le carte a mano.
 *
 * Il percorso:
 *  1. le considerazioni prima del giudizio: l'Ascendente troppo giovane o
 *     troppo vecchio dice che la domanda non si puo' giudicare adesso;
 *  2. i significatori: chi domanda e' il signore dell'Ascendente, con la Luna;
 *     la cosa chiesta e' il signore della cuspide della sua casa;
 *  3. la perfezione: i due si incontreranno? Per aspetto diretto, per
 *     traslazione di luce, per collezione, per mezzo della Luna, o per
 *     ricezione mutua. E gli impedimenti: proibizione e rifrenazione;
 *  4. la qualita': la natura dell'aspetto, le ricezioni, le dignita', la
 *     combustione.
 *
 * Solo i sette pianeti della tradizione e gli aspetti tolemaici. Il moto si
 * proietta in linea retta con le velocita' del momento: per la Luna, che
 * decide quasi sempre, l'errore in due giorni e' di qualche primo d'arco.
 */
final class Giudizio
{
    /** Gli aspetti tolemaici, in gradi. */
    private const ASPETTI = [
        'congiunzione' => 0.0, 'sestile' => 60.0, 'quadrato' => 90.0, 'trigono' => 120.0, 'opposizione' => 180.0,
    ];

    /**
     * Gli orbi di Lilly (Christian Astrology, I). Due pianeti sono «in orbe»
     * quando la distanza dall'esatto sta entro la meta' della somma dei due
     * orbi: le «moieties».
     */
    private const ORBI = [
        'saturno' => 10.0, 'giove' => 12.0, 'marte' => 7.5, 'sole' => 17.0,
        'venere' => 8.0, 'mercurio' => 7.0, 'luna' => 12.5,
    ];

    /** Oltre questo, una perfezione e' lontana: «ci vorra' tempo». */
    private const GIORNI_LONTANO = 30.0;

    /** Sotto questa frazione della velocita' media un pianeta sta per fermarsi. */
    private const QUASI_FERMO = 0.1;

    private const ROMANI = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    /**
     * @param array<string,mixed> $tema  la carta dell'istante (case di Regiomontano)
     * @return array{esito:string,faccia:array{faccia:int,tono:string,testo:string},argomento:string,casa:int,
     *               significatori:array{domanda:string,quesito:string},regola:string,perche:list<string>,
     *               avvertenze:list<string>,perfezione:?array<string,mixed>}
     */
    public static function giudica(array $tema, string $argomento): array
    {
        $argomento = Argomenti::valido($argomento) ? $argomento : 'altro';
        $casa      = Argomenti::casa($argomento);
        $cuspidi   = array_map('floatval', $tema['case']['cuspidi']);
        $corpi     = self::corpi($tema, $cuspidi);
        $asc       = (float) $tema['punti']['asc']['lon'];

        $a = self::signore($cuspidi[0]);
        $b = self::signore($cuspidi[$casa - 1]);

        $perche = [self::presentazione($a, $b, $asc, $cuspidi[$casa - 1], $casa, $argomento)];
        $avvertenze = [];

        // --- 1. considerazioni prima del giudizio ----------------------------
        $gradoAsc = self::gradoNelSegno($asc);
        if ($gradoAsc < 3.0) {
            return self::esito('presto', $argomento, $casa, $a, $b, 'considerazioni prima del giudizio', array_merge($perche, [
                sprintf("L'Ascendente è a %s dell'inizio del segno: la domanda è ancora acerba, e Lilly avverte che non si giudica.", self::gradi($gradoAsc)),
            ]), $avvertenze, null);
        }
        if ($gradoAsc > 27.0) {
            return self::esito('deciso', $argomento, $casa, $a, $b, 'considerazioni prima del giudizio', array_merge($perche, [
                sprintf("L'Ascendente è all'ultimo tratto del segno, a %s: la cosa si è già decisa, o chi domanda lo sa già.", self::gradi($gradoAsc)),
            ]), $avvertenze, null);
        }

        $luna = $corpi['luna'];
        $lunaVuota = self::lunaVuota($corpi);
        if ($luna['lon'] >= 195.0 && $luna['lon'] <= 225.0) {
            $avvertenze[] = 'La Luna è nella «via combusta», fra metà Bilancia e metà Scorpione: Lilly la teneva per un cielo turbato.';
        }
        $casaSaturno = Tema::casaDi($corpi['saturno']['lon'], $cuspidi);
        if ($casaSaturno === 1 || $casaSaturno === 7) {
            $avvertenze[] = sprintf('Saturno è in %s casa: secondo Lilly chi legge il cielo può sbagliare il giudizio.', $casaSaturno === 1 ? 'prima' : 'settima');
        }
        foreach (array_unique([$a, $b]) as $s) {
            if ($corpi[$s]['retrogrado']) {
                $avvertenze[] = sprintf('%s è retrograd%s: torna sui suoi passi.', self::maiuscola(self::chi($s)), self::o($s));
            }
        }

        // --- 2-3. lo stesso pianeta per tutte e due le parti ------------------
        if ($a === $b) {
            $perche[] = sprintf('Lo stesso pianeta, %s, governa chi domanda e la cosa chiesta: decide la Luna.', self::chi($a));
            $viaLuna = $a !== 'luna' ? self::perfezione($corpi['luna'], $corpi[$a]) : null;
            if ($viaLuna !== null) {
                $perche[] = sprintf('La Luna va %s %s: si compie fra %s.', self::al($viaLuna['aspetto']), self::chi($a), self::durata($viaLuna['giorni']));

                return self::esito('si_luna', $argomento, $casa, $a, $b, 'perfezione per mezzo della Luna', $perche, $avvertenze,
                    ['modo' => 'luna'] + $viaLuna);
            }
            if ($lunaVuota) {
                $perche[] = self::frasevuota($luna);

                return self::esito('vuoto', $argomento, $casa, $a, $b, 'Luna vuota di corso', $perche, $avvertenze, null);
            }
            $perche[] = sprintf('La Luna non va verso %s prima di lasciare il segno.', self::chi($a));

            return self::esito('nessuno', $argomento, $casa, $a, $b, 'nessuna perfezione', $perche, $avvertenze, null);
        }

        // --- 3. perfezione per aspetto ---------------------------------------
        $diretta = self::perfezione($corpi[$a], $corpi[$b]);
        $mutua   = self::riceve($corpi[$b], $a) && self::riceve($corpi[$a], $b);
        $unaRicezione = self::riceve($corpi[$b], $a) || self::riceve($corpi[$a], $b);

        if ($diretta !== null) {
            $perche[] = sprintf('%s e %s vanno %s: si compie fra %s, prima che l\'uno o l\'altro cambi segno.',
                self::maiuscola(self::chi($a)), self::chi($b), self::al($diretta['aspetto'], false), self::durata($diretta['giorni']));
            if ($lunaVuota) {
                $avvertenze[] = 'La Luna è vuota di corso, ma i significatori si incontrano: per Lilly prevale il loro aspetto.';
            }

            // gli impedimenti
            $veloce = abs($corpi[$a]['vel']) >= abs($corpi[$b]['vel']) ? $a : $b;
            $lento  = $veloce === $a ? $b : $a;
            foreach (Corpi::sette() as $terzo) {
                // La Luna e' di chi domanda: quando va al quesito aiuta, non si mette in mezzo.
                if ($terzo === $a || $terzo === $b || $terzo === 'luna' || abs($corpi[$terzo]['vel']) <= abs($corpi[$lento]['vel'])) {
                    continue;
                }
                $prima = self::perfezione($corpi[$terzo], $corpi[$lento]);
                if ($prima !== null && $prima['giorni'] < $diretta['giorni']) {
                    $perche[] = sprintf('Ma prima, fra %s, %s raggiunge %s con %s: gli taglia la strada.',
                        self::durata($prima['giorni']), self::chi($terzo), self::chi($lento), self::il($prima['aspetto']));

                    return self::esito('proibizione', $argomento, $casa, $a, $b, 'proibizione', $perche, $avvertenze,
                        ['modo' => 'aspetto', 'tramite' => $terzo] + $diretta);
                }
            }
            foreach ([$a, $b] as $s) {
                if (self::quasiFermo($s, $corpi[$s]) && $diretta['giorni'] > 1.0) {
                    $perche[] = sprintf('%s però sta per fermarsi nel cielo, e può tornare indietro prima dell\'incontro.', self::maiuscola(self::chi($s)));

                    return self::esito('rifrenazione', $argomento, $casa, $a, $b, 'rifrenazione', $perche, $avvertenze, ['modo' => 'aspetto'] + $diretta);
                }
            }

            $esito = self::qualita($diretta['aspetto'], $diretta['giorni'], $a, $b, $corpi, $mutua, $unaRicezione, $perche);

            return self::esito($esito, $argomento, $casa, $a, $b, 'perfezione per aspetto', $perche, $avvertenze, ['modo' => 'aspetto'] + $diretta);
        }

        // --- traslazione di luce ----------------------------------------------
        foreach (Corpi::sette() as $p) {
            if ($p === $a || $p === $b || abs($corpi[$p]['vel']) <= max(abs($corpi[$a]['vel']), abs($corpi[$b]['vel']))) {
                continue;
            }
            foreach ([[$a, $b], [$b, $a]] as [$da, $verso]) {
                $lasciato = self::ultimoAspetto($corpi[$p], $corpi[$da]);
                $prossimo = self::perfezione($corpi[$p], $corpi[$verso]);
                if ($lasciato !== null && $lasciato['gradi'] <= self::orbe($p, $da) && $prossimo !== null) {
                    $perche[] = sprintf('%s e %s non si incontrano, ma %s lascia %s e va %s fra %s: porta la luce dall\'uno all\'altro.',
                        self::maiuscola(self::chi($a)), self::chi($b), self::chi($p), self::chi($da), self::al($prossimo['aspetto']) . ' ' . self::chi($verso),
                        self::durata($prossimo['giorni']));

                    return self::esito('si_traslazione', $argomento, $casa, $a, $b, 'traslazione di luce', $perche, $avvertenze,
                        ['modo' => 'traslazione', 'tramite' => $p] + $prossimo);
                }
            }
        }

        // --- collezione di luce -------------------------------------------------
        foreach (Corpi::sette() as $p) {
            if ($p === $a || $p === $b || abs($corpi[$p]['vel']) >= min(abs($corpi[$a]['vel']), abs($corpi[$b]['vel']))) {
                continue;
            }
            $da = self::perfezione($corpi[$a], $corpi[$p]);
            $db = self::perfezione($corpi[$b], $corpi[$p]);
            if ($da !== null && $db !== null) {
                $perche[] = sprintf('%s e %s non si incontrano, ma tutti e due vanno verso %s, più lent%s e più grave: è %s a raccogliere la luce.',
                    self::maiuscola(self::chi($a)), self::chi($b), self::chi($p), self::o($p), self::femminile($p) ? 'lei' : 'lui');
                $ultimo = $da['giorni'] >= $db['giorni'] ? $da : $db;

                return self::esito('si_collezione', $argomento, $casa, $a, $b, 'collezione di luce', $perche, $avvertenze,
                    ['modo' => 'collezione', 'tramite' => $p] + $ultimo);
            }
        }

        // --- la Luna, co-significatrice di chi domanda ---------------------------
        if ($a !== 'luna' && $b !== 'luna') {
            $viaLuna = self::perfezione($corpi['luna'], $corpi[$b]);
            if ($viaLuna !== null) {
                $perche[] = sprintf('%s e %s non si incontrano, ma la Luna, che sta con chi domanda, va %s %s fra %s.',
                    self::maiuscola(self::chi($a)), self::chi($b), self::al($viaLuna['aspetto']), self::chi($b), self::durata($viaLuna['giorni']));

                return self::esito('si_luna', $argomento, $casa, $a, $b, 'perfezione per mezzo della Luna', $perche, $avvertenze,
                    ['modo' => 'luna'] + $viaLuna);
            }
        }

        // --- ricezione mutua senza aspetto ---------------------------------------
        if ($mutua) {
            $perche[] = sprintf('%s e %s non si guardano, ma ciascuno sta nella casa dell\'altro: la ricezione mutua basta a compiere la cosa.',
                self::maiuscola(self::chi($a)), self::chi($b));

            return self::esito('si_ricezione', $argomento, $casa, $a, $b, 'ricezione mutua', $perche, $avvertenze, ['modo' => 'ricezione']);
        }

        // --- nessuna perfezione -----------------------------------------------
        if ($lunaVuota) {
            $perche[] = self::frasevuota($luna);

            return self::esito('vuoto', $argomento, $casa, $a, $b, 'Luna vuota di corso', $perche, $avvertenze, null);
        }
        $lasciato = self::ultimoAspetto($corpi[$a], $corpi[$b]);
        if ($lasciato !== null && $lasciato['gradi'] <= self::orbe($a, $b)) {
            $perche[] = sprintf('%s e %s si sono appena lasciati: %s è già passato da %s.',
                self::maiuscola(self::chi($a)), self::chi($b), self::il($lasciato['aspetto']), self::gradi($lasciato['gradi']));

            return self::esito('separazione', $argomento, $casa, $a, $b, 'separazione', $perche, $avvertenze, null);
        }
        $perche[] = sprintf('%s e %s non si incontrano prima di cambiare segno, e nessuno porta la luce dall\'uno all\'altro.',
            self::maiuscola(self::chi($a)), self::chi($b));

        return self::esito('nessuno', $argomento, $casa, $a, $b, 'nessuna perfezione', $perche, $avvertenze, null);
    }

    // =====================================================================
    //  La qualita' di una perfezione per aspetto
    // =====================================================================

    /**
     * @param array<string,array<string,mixed>> $corpi
     * @param list<string> $perche
     */
    private static function qualita(string $aspetto, float $giorni, string $a, string $b, array $corpi, bool $mutua, bool $unaRicezione, array &$perche): string
    {
        foreach ([$a, $b] as $s) {
            if ($s !== 'sole' && $corpi[$s]['sole'] === 'combusto') {
                $perche[] = sprintf('%s è combust%s, bruciat%s dai raggi del Sole: non ha forza.', self::maiuscola(self::chi($s)), self::o($s), self::o($s));

                return 'debole';
            }
        }

        if ($aspetto === 'opposizione') {
            $perche[] = 'L\'opposizione compie la cosa, ma la tradizione la dice seguita da rimpianto o da litigio.';

            return 'rimpianto';
        }

        // Un malefico debilitato che si unisce per congiunzione o quadratura.
        foreach ([$a, $b] as $s) {
            if (in_array($s, ['marte', 'saturno'], true) && in_array($aspetto, ['congiunzione', 'quadrato'], true) && $corpi[$s]['punteggio'] < 0) {
                $perche[] = sprintf('%s è debilitato, e %s con lui costa caro.', self::maiuscola(self::chi($s)), self::il($aspetto));  // Marte e Saturno: maschili

                return 'malefici';
            }
        }

        if ($mutua) {
            $perche[] = sprintf('E %s e %s si ricevono a vicenda, ciascuno nella dignità dell\'altro.', self::chi($a), self::chi($b));

            return 'si_ricezione';
        }

        if ($giorni > self::GIORNI_LONTANO) {
            $perche[] = 'L\'incontro è lontano: la cosa si farà aspettare.';

            return 'si_lento';
        }

        return match ($aspetto) {
            'trigono' => $unaRicezione ? self::conRicezione($perche, 'si_pieno') : 'si_trigono',
            'sestile' => $unaRicezione ? self::conRicezione($perche, 'si_pieno') : 'si_sestile',
            'quadrato' => 'si_fatica',
            default => 'si_congiunzione',
        };
    }

    /** @param list<string> $perche */
    private static function conRicezione(array &$perche, string $esito): string
    {
        $perche[] = 'E uno dei due riceve l\'altro nella sua dignità: l\'incontro è benvoluto.';

        return $esito;
    }

    // =====================================================================
    //  Il moto
    // =====================================================================

    /**
     * Il prossimo aspetto tolemaico esatto fra due corpi, se arriva prima che
     * l'uno o l'altro lasci il segno.
     *
     * @param array{lon:float,vel:float} $x
     * @param array{lon:float,vel:float} $y
     * @return array{aspetto:string,giorni:float}|null
     */
    public static function perfezione(array $x, array $y): ?array
    {
        $limite = min(self::uscitaSegno($x['lon'], $x['vel']), self::uscitaSegno($y['lon'], $y['vel']));
        $meglio = null;
        foreach (self::ASPETTI as $nome => $angolo) {
            $t = self::tempoAllEsatto($x['lon'], $x['vel'], $y['lon'], $y['vel'], $angolo);
            if ($t !== null && $t <= $limite && ($meglio === null || $t < $meglio['giorni'])) {
                $meglio = ['aspetto' => $nome, 'giorni' => $t];
            }
        }

        return $meglio;
    }

    /**
     * L'ultimo aspetto tolemaico esatto fra due corpi, e quanti gradi di moto
     * relativo sono passati da allora.
     *
     * @param array{lon:float,vel:float} $x
     * @param array{lon:float,vel:float} $y
     * @return array{aspetto:string,gradi:float}|null
     */
    public static function ultimoAspetto(array $x, array $y): ?array
    {
        $relativa = abs($y['vel'] - $x['vel']);
        $meglio = null;
        foreach (self::ASPETTI as $nome => $angolo) {
            // all'indietro: le stesse posizioni con le velocita' rovesciate
            $t = self::tempoAllEsatto($x['lon'], -$x['vel'], $y['lon'], -$y['vel'], $angolo);
            if ($t !== null && ($meglio === null || $t * $relativa < $meglio['gradi'])) {
                $meglio = ['aspetto' => $nome, 'gradi' => $t * $relativa];
            }
        }

        return $meglio;
    }

    /**
     * La Luna e' vuota di corso: non forma piu' aspetti tolemaici con i sei
     * pianeti prima di lasciare il segno. E' la definizione sul segno, quella
     * delle tavole pubblicate, ma senza i pianeti moderni.
     *
     * @param array<string,array<string,mixed>> $corpi
     */
    public static function lunaVuota(array $corpi): bool
    {
        $luna = $corpi['luna'];
        $uscita = self::uscitaSegno($luna['lon'], $luna['vel']);
        foreach (Corpi::sette() as $p) {
            if ($p === 'luna') {
                continue;
            }
            foreach (self::ASPETTI as $angolo) {
                $t = self::tempoAllEsatto($luna['lon'], $luna['vel'], $corpi[$p]['lon'], $corpi[$p]['vel'], $angolo);
                if ($t !== null && $t <= $uscita) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Fra quanti giorni la distanza fra i due corpi vale l'angolo dato (o il
     * suo complemento a 360), nel moto in linea retta. Null se non si muovono
     * l'uno rispetto all'altro.
     */
    private static function tempoAllEsatto(float $lonA, float $velA, float $lonB, float $velB, float $angolo): ?float
    {
        $v = $velB - $velA;
        if (abs($v) < 1e-9) {
            return null;
        }
        $d = Corpi::norma($lonB - $lonA);
        $meglio = null;
        foreach (array_unique([$angolo, Corpi::norma(360.0 - $angolo)]) as $bersaglio) {
            $strada = $v > 0 ? Corpi::norma($bersaglio - $d) : Corpi::norma($d - $bersaglio);
            if ($strada > 360.0 - 1e-9) {
                $strada = 0.0;
            }
            $t = $strada / abs($v);
            $meglio = $meglio === null ? $t : min($meglio, $t);
        }

        return $meglio;
    }

    /** Fra quanti giorni il corpo lascia il segno in cui sta. */
    private static function uscitaSegno(float $lon, float $vel): float
    {
        if (abs($vel) < 1e-9) {
            return INF;
        }
        $g = self::gradoNelSegno($lon);

        return $vel > 0 ? (30.0 - $g) / $vel : $g / -$vel;
    }

    private static function gradoNelSegno(float $lon): float
    {
        $lon = Corpi::norma($lon);

        return $lon - 30.0 * floor($lon / 30.0);
    }

    /** @param array<string,mixed> $c */
    private static function quasiFermo(string $chiave, array $c): bool
    {
        if ($chiave === 'sole' || $chiave === 'luna') {
            return false;
        }

        return abs($c['vel']) < self::QUASI_FERMO * Dignita::velocitaMedia($chiave);
    }

    // =====================================================================
    //  Signorie e ricezioni
    // =====================================================================

    /** Il signore tradizionale del segno in cui cade una longitudine. */
    public static function signore(float $lon): string
    {
        return Corpi::segni()[Corpi::segnoDi($lon)]['domicilio'];
    }

    /**
     * Il corpo $x sta in un segno dove $chi ha domicilio o esaltazione: $chi
     * lo «riceve».
     *
     * @param array<string,mixed> $x
     */
    private static function riceve(array $x, string $chi): bool
    {
        $segno = Corpi::segni()[Corpi::segnoDi($x['lon'])];

        return $segno['domicilio'] === $chi || ($segno['esaltazione']['corpo'] ?? null) === $chi;
    }

    private static function orbe(string $x, string $y): float
    {
        return (self::ORBI[$x] + self::ORBI[$y]) / 2.0;
    }

    // =====================================================================
    //  La carta, ridotta a quello che serve
    // =====================================================================

    /**
     * @param list<float> $cuspidi
     * @return array<string,array{lon:float,vel:float,retrogrado:bool,sole:?string,punteggio:int}>
     */
    private static function corpi(array $tema, array $cuspidi): array
    {
        $fuori = [];
        foreach (Corpi::sette() as $k) {
            $c = $tema['corpi'][$k];
            $fuori[$k] = [
                'lon'        => (float) $c['lon'],
                'vel'        => (float) $c['vel_lon'],
                'retrogrado' => (bool) ($c['retrogrado'] ?? ((float) $c['vel_lon'] < 0)),
                'sole'       => $c['condizione']['relazione_sole'] ?? null,
                'punteggio'  => (int) ($c['punteggio_totale'] ?? 0),
            ];
        }

        return $fuori;
    }

    // =====================================================================
    //  Le parole
    // =====================================================================

    /**
     * @param list<string> $perche
     * @param list<string> $avvertenze
     * @param array<string,mixed>|null $perfezione
     */
    private static function esito(string $esito, string $argomento, int $casa, string $a, string $b, string $regola,
                                  array $perche, array $avvertenze, ?array $perfezione): array
    {
        return [
            'esito'         => $esito,
            'faccia'        => Facce::di($esito),
            'argomento'     => $argomento,
            'casa'          => $casa,
            'significatori' => ['domanda' => $a, 'quesito' => $b],
            'regola'        => $regola,
            'perche'        => $perche,
            'avvertenze'    => $avvertenze,
            'perfezione'    => $perfezione,
        ];
    }

    private static function presentazione(string $a, string $b, float $asc, float $cuspide, int $casa, string $argomento): string
    {
        $segni = Corpi::segni();

        return sprintf('Chi domanda è %s, %s dell\'Ascendente in %s%s; %s è %s, %s della %s casa, in %s.',
            self::chi($a), self::signoreParola($a), $segni[Corpi::segnoDi($asc)]['nome'], $a === 'luna' ? '' : ', insieme alla Luna',
            Argomenti::elenco()[$argomento]['quesito'], self::chi($b), self::signoreParola($b),
            self::ROMANI[$casa - 1], $segni[Corpi::segnoDi($cuspide)]['nome']);
    }

    /** @param array<string,mixed> $luna */
    private static function frasevuota(array $luna): string
    {
        return sprintf('La Luna non forma più aspetti prima di lasciare %s: è «vuota di corso», e quel che si chiede resta dov\'è.',
            self::colArticolo(Corpi::segnoDi($luna['lon'])));
    }

    /** «il Toro», «l'Ariete», «i Pesci», «lo Scorpione» */
    private static function colArticolo(int $segno): string
    {
        $articolo = ["l'", 'il ', 'i ', 'il ', 'il ', 'la ', 'la ', 'lo ', 'il ', 'il ', "l'", 'i '][$segno];

        return $articolo . Corpi::segni()[$segno]['nome'];
    }

    private static function chi(string $k): string
    {
        return match ($k) {
            'sole' => 'il Sole',
            'luna' => 'la Luna',
            default => Corpi::elenco()[$k]['nome'],
        };
    }

    private static function il(string $aspetto): string
    {
        return match ($aspetto) {
            'congiunzione' => 'la congiunzione',
            'opposizione'  => "l'opposizione",
            default        => 'il ' . $aspetto,
        };
    }

    /** «va al trigono di Saturno» oppure, fra i due, «vanno al trigono». */
    private static function al(string $aspetto, bool $diChi = true): string
    {
        $al = match ($aspetto) {
            'congiunzione' => 'alla congiunzione',
            'opposizione'  => "all'opposizione",
            default        => 'al ' . $aspetto,
        };
        if (!$diChi) {
            return $al;
        }

        return $al . ($aspetto === 'congiunzione' ? ' con' : ' di');
    }

    private static function femminile(string $k): bool
    {
        return $k === 'luna' || $k === 'venere';
    }

    /** la desinenza: «retrogrado», «retrograda» */
    private static function o(string $k): string
    {
        return self::femminile($k) ? 'a' : 'o';
    }

    private static function signoreParola(string $k): string
    {
        return self::femminile($k) ? 'signora' : 'signore';
    }

    private static function maiuscola(string $s): string
    {
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    private static function gradi(float $g): string
    {
        $interi = (int) floor($g);
        $primi  = (int) round(($g - $interi) * 60);
        if ($primi === 60) {
            [$interi, $primi] = [$interi + 1, 0];
        }

        return sprintf('%d°%02d\'', $interi, $primi);
    }

    private static function durata(float $giorni): string
    {
        $ore = $giorni * 24.0;
        if ($ore < 1.0) {
            return 'meno di un\'ora';
        }
        if ($ore < 36.0) {
            $n = (int) round($ore);

            return $n === 1 ? 'un\'ora' : $n . ' ore';
        }
        $n = (int) round($giorni);

        return $n . ' giorni';
    }
}
