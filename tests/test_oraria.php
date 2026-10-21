<?php

declare(strict_types=1);

/**
 * Tema e Cielo — prove dell'astrologia oraria («L'ora della domanda»).
 *
 *   php tests/test_oraria.php
 *
 * Tre parti:
 *  1. il giudizio su carte costruite a mano: ogni regola di Lilly che il
 *     giudizio usa ha la sua carta, e alla fine tutte e venti le facce
 *     dell'icosaedro devono essere uscite almeno una volta;
 *  2. la Luna vuota di corso calcolata col moto in linea retta contro le
 *     effemeridi vere, passo per passo: la semplificazione non deve mai dare
 *     una risposta diversa da quella del cielo;
 *  3. le carte vere: il giudizio non si rompe su nessun istante, e una carta
 *     calcolata «senza conservare» non lascia righe nella cache.
 */

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Support/helpers.php';

use App\Astro\Corpi;
use App\Astro\Motore;
use App\Core\Config;
use App\Core\Database;
use App\Grafica\Icosaedro;
use App\Luogo\Tempo;
use App\Mondo\Mondo;
use App\Oraria\Argomenti;
use App\Oraria\Facce;
use App\Oraria\Giudizio;
use App\Oraria\Ricordo;

$GLOBALS['__project_root'] = dirname(__DIR__);
Config::load(dirname(__DIR__));

$passate = 0;
$fallite = 0;

function prova(string $titolo, callable $f): void
{
    global $passate, $fallite;
    try {
        $e = $f();
        if ($e === true) { $passate++; printf("  \033[0;32mOK \033[0m %s\n", $titolo); }
        else { $fallite++; printf("  \033[1;31mNO \033[0m %s\n        %s\n", $titolo, is_string($e) ? $e : 'falso'); }
    } catch (\Throwable $ex) {
        $fallite++; printf("  \033[1;31mERR\033[0m %s\n        %s\n", $titolo, $ex->getMessage());
    }
}

/**
 * Una carta a mano. Case uguali dall'Ascendente (bastano: il giudizio legge
 * solo il segno delle cuspidi). I pianeti non nominati stanno fermi a 0°03'
 * di un segno: chi si muove in avanti li ha gia' oltrepassati, e non forma
 * aspetti con loro.
 *
 * @param array<string,array{0:float,1:float,2?:array<string,mixed>}> $mossi  corpo => [lon, vel, altro]
 */
function carta(float $asc, array $mossi): array
{
    $fermi = ['sole' => 0, 'luna' => 1, 'mercurio' => 2, 'venere' => 3, 'marte' => 4, 'giove' => 5, 'saturno' => 6];
    $corpi = [];
    foreach ($fermi as $k => $segno) {
        [$lon, $vel, $altro] = ($mossi[$k] ?? []) + [$segno * 30.0 + 0.05, 0.0, []];
        $corpi[$k] = $altro + [
            'nome' => Corpi::elenco()[$k]['nome'], 'lon' => $lon, 'vel_lon' => $vel, 'retrogrado' => $vel < 0,
            'condizione' => ['relazione_sole' => null], 'punteggio_totale' => 0,
        ];
    }
    $cuspidi = [];
    for ($i = 0; $i < 12; $i++) {
        $cuspidi[] = Corpi::norma($asc + 30.0 * $i);
    }

    return ['corpi' => $corpi, 'punti' => ['asc' => ['lon' => $asc]], 'case' => ['cuspidi' => $cuspidi]];
}

$uscite = [];
/** giudica e tiene il conto delle facce uscite */
function esito(array $carta, string $argomento = 'amore'): array
{
    global $uscite;
    $g = Giudizio::giudica($carta, $argomento);
    $uscite[$g['esito']] = true;

    return $g;
}

function atteso(array $g, string $esito): bool|string
{
    return $g['esito'] === $esito ? true : "atteso «{$esito}», uscito «{$g['esito']}»: " . implode(' / ', $g['perche']);
}

// Ascendente a 10° dell'Ariete: chi domanda e' Marte. Per l'amore, settima
// casa in Bilancia: la cosa chiesta e' Venere.
const ASC = 10.0;

echo "\n\033[1;36m══ Le considerazioni prima del giudizio ══\033[0m\n";

prova('Ascendente sotto i 3°: troppo presto', fn () => atteso(esito(carta(1.0, [])), 'presto'));
prova('Ascendente oltre i 27°: la cosa è già decisa', fn () => atteso(esito(carta(28.5, [])), 'deciso'));
prova('Ascendente a 3° esatti: si giudica', fn () => esito(carta(3.0, []))['esito'] !== 'presto');

echo "\n\033[1;36m══ I significatori ══\033[0m\n";

prova('chi domanda: il signore dell\'Ascendente; il quesito: il signore della casa', function (): bool|string {
    $g = esito(carta(ASC, []), 'carriera');   // decima in Capricorno
    return $g['significatori'] === ['domanda' => 'marte', 'quesito' => 'saturno'] ? true : json_encode($g['significatori']);
});
prova('un argomento sconosciuto vale «altro», settima casa', fn () => Giudizio::giudica(carta(ASC, []), 'salute')['casa'] === 7);
prova('salute, morte e dodicesima non sono fra gli argomenti', function (): bool {
    $case = array_column(Argomenti::elenco(), 'casa');
    return !in_array(8, $case, true) && !in_array(12, $case, true) && !Argomenti::valido('salute');
});

echo "\n\033[1;36m══ La perfezione per aspetto ══\033[0m\n";

// Marte a 5° Leone (veloce), Venere a 10° Sagittario: il trigono si compie fra dieci giorni.
prova('trigono senza ricezione', fn () => atteso(esito(carta(ASC, ['marte' => [125.0, 0.7], 'venere' => [250.0, 0.2]])), 'si_trigono'));
prova('sestile', fn () => atteso(esito(carta(ASC, ['marte' => [125.0, 0.7], 'venere' => [190.0, 0.2]])), 'si_sestile'));
prova('trigono con ricezione (Marte nei Pesci, esaltazione di Venere)',
    fn () => atteso(esito(carta(ASC, ['marte' => [345.0, 0.7], 'venere' => [108.0, 0.2]])), 'si_pieno'));
prova('trigono con ricezione mutua (Marte nel Toro, Venere nel Capricorno)',
    fn () => atteso(esito(carta(ASC, ['marte' => [45.0, 0.7], 'venere' => [288.0, 0.2]])), 'si_ricezione'));
prova('congiunzione', fn () => atteso(esito(carta(ASC, ['marte' => [120.0, 0.7], 'venere' => [125.0, 0.2]])), 'si_congiunzione'));
prova('congiunzione con un malefico debilitato',
    fn () => atteso(esito(carta(ASC, ['marte' => [120.0, 0.7, ['punteggio_totale' => -5]], 'venere' => [125.0, 0.2]])), 'malefici'));
prova('quadratura', fn () => atteso(esito(carta(ASC, ['marte' => [125.0, 0.7], 'venere' => [218.0, 0.2]])), 'si_fatica'));
prova('opposizione', fn () => atteso(esito(carta(ASC, ['marte' => [125.0, 0.7], 'venere' => [308.0, 0.2]])), 'rimpianto'));
prova('perfezione lontana più di un mese',
    fn () => atteso(esito(carta(ASC, ['venere' => [125.0, 0.2], 'marte' => [250.0, 0.06]])), 'si_lento'));
prova('significatore combusto', fn () => atteso(esito(carta(ASC, [
    'marte' => [125.0, 0.7, ['condizione' => ['relazione_sole' => 'combusto']]], 'venere' => [250.0, 0.2],
])), 'debole'));
prova('nessun aspetto fra segni che non si guardano (Ariete e Scorpione)',
    fn () => Giudizio::perfezione(['lon' => 5.0, 'vel' => 0.7], ['lon' => 220.0, 'vel' => 0.0]) === null);
prova('l\'aspetto si compie solo prima che uno dei due cambi segno',
    fn () => Giudizio::perfezione(['lon' => 28.0, 'vel' => 0.5], ['lon' => 125.0, 'vel' => 0.0]) === null);

echo "\n\033[1;36m══ Gli impedimenti ══\033[0m\n";

prova('proibizione: Mercurio raggiunge Venere prima di Marte', fn () => atteso(esito(carta(ASC, [
    'marte' => [125.0, 0.7], 'venere' => [250.0, 0.2], 'mercurio' => [128.0, 1.5],
])), 'proibizione'));
prova('la Luna non proibisce: sta con chi domanda', fn () => atteso(esito(carta(ASC, [
    'marte' => [125.0, 0.7], 'venere' => [250.0, 0.2], 'luna' => [128.0, 13.0],
])), 'si_trigono'));
prova('rifrenazione: Venere sta per fermarsi', fn () => atteso(esito(carta(ASC, [
    'marte' => [125.0, 0.7], 'venere' => [250.0, 0.05],
])), 'rifrenazione'));

echo "\n\033[1;36m══ Senza aspetto diretto ══\033[0m\n";

// Marte e Venere alla stessa velocita': non si raggiungono mai.
prova('traslazione di luce: Mercurio lascia Marte e va a Venere', fn () => atteso(esito(carta(ASC, [
    'marte' => [100.0, 0.5], 'venere' => [225.0, 0.5], 'mercurio' => [102.0, 1.5],
])), 'si_traslazione'));
prova('collezione di luce: tutti e due vanno a Saturno', fn () => atteso(esito(carta(ASC, [
    'marte' => [100.0, 0.5], 'venere' => [222.0, 0.5], 'saturno' => [345.0, 0.03],
])), 'si_collezione'));
prova('perfezione per mezzo della Luna', fn () => atteso(esito(carta(ASC, [
    'marte' => [85.0, 0.5], 'venere' => [235.0, 0.5], 'luna' => [220.0, 13.0],
])), 'si_luna'));
prova('ricezione mutua senza aspetto (Marte nel Toro, Venere nell\'Ariete)', fn () => atteso(esito(carta(ASC, [
    'marte' => [50.0, 0.5], 'venere' => [15.0, 0.5],
])), 'si_ricezione'));
prova('Luna vuota di corso', fn () => atteso(esito(carta(ASC, [
    'marte' => [85.0, 0.5], 'venere' => [235.0, 0.5], 'luna' => [29.5, 13.0],
])), 'vuoto'));
prova('la Luna vuota lascia il segno con l\'articolo giusto', function (): bool|string {
    $g = esito(carta(ASC, ['marte' => [85.0, 0.5], 'venere' => [235.0, 0.5], 'luna' => [59.5, 13.0]]));
    return str_contains(end($g['perche']), 'lasciare il Toro') ? true : end($g['perche']);
});
prova('separazione: il trigono è appena passato', fn () => atteso(esito(carta(ASC, [
    'marte' => [105.0, 0.7], 'venere' => [223.0, 0.2], 'luna' => [10.0, 13.0], 'giove' => [15.0, 0.0],
])), 'separazione'));
prova('nessuna perfezione', fn () => atteso(esito(carta(ASC, [
    'marte' => [85.0, 0.5], 'venere' => [235.0, 0.5], 'luna' => [10.0, 13.0], 'giove' => [15.0, 0.0],
])), 'nessuno'));

echo "\n\033[1;36m══ Lo stesso pianeta per le due parti ══\033[0m\n";

// Ascendente a 10° Gemelli e quarta casa in Vergine: Mercurio per tutte e due.
prova('decide la Luna, se va a Mercurio', fn () => atteso(esito(carta(70.0, [
    'mercurio' => [80.0, 1.0], 'luna' => [15.0, 13.0],
]), 'casa'), 'si_luna'));
prova('se la Luna non ci va e non è vuota: niente', fn () => atteso(esito(carta(70.0, [
    'mercurio' => [80.0, 1.0], 'luna' => [25.0, 13.0], 'giove' => [27.0, 0.0],
]), 'casa'), 'nessuno'));
prova('se la Luna è vuota: non ne verrà nulla', fn () => atteso(esito(carta(70.0, [
    'mercurio' => [80.0, 1.0], 'luna' => [29.5, 13.0],
]), 'casa'), 'vuoto'));

echo "\n\033[1;36m══ Le venti facce ══\033[0m\n";

prova('le facce sono venti, numerate da 1 a 20, 10 sì, 5 forse, 5 no', function (): bool|string {
    $f = Facce::elenco();
    $numeri = array_column($f, 'faccia');
    sort($numeri);
    $toni = array_count_values(array_column($f, 'tono'));
    return count($f) === 20 && $numeri === range(1, 20) && $toni === ['si' => 10, 'forse' => 5, 'no' => 5]
        ? true : json_encode($toni);
});
prova('ogni faccia è uscita almeno una volta dalle carte qui sopra', function () use (&$uscite): bool|string {
    $mancano = array_diff(array_keys(Facce::elenco()), array_keys($uscite));
    return $mancano === [] ? true : 'mai uscite: ' . implode(', ', $mancano);
});
prova('le frasi del perché sono compiute (niente segnaposto, niente doppi spazi)', function (): bool|string {
    foreach (['amore', 'carriera', 'casa', 'denaro'] as $arg) {
        foreach ([[125.0, 0.7, 250.0, 0.2], [100.0, 0.5, 225.0, 0.5], [45.0, 0.7, 288.0, 0.2]] as [$m, $vm, $v, $vv]) {
            $g = Giudizio::giudica(carta(ASC, ['marte' => [$m, $vm], 'venere' => [$v, $vv], 'mercurio' => [$m + 2, 1.5]]), $arg);
            foreach (array_merge($g['perche'], $g['avvertenze']) as $frase) {
                if (str_contains($frase, '%') || str_contains($frase, '  ') || str_contains($frase, ' :') || !preg_match('/[.!]$/u', $frase)) {
                    return $frase;
                }
            }
        }
    }
    return true;
});

echo "\n\033[1;36m══ L'icosaedro ══\033[0m\n";

prova('ogni risposta sta nella faccia: al massimo 4 righe di 15 caratteri', function (): bool|string {
    foreach (Facce::elenco() as $f) {
        $righe = Icosaedro::righe($f['testo']);
        if (count($righe) > Icosaedro::RIGHE_MASSIME || max(array_map('mb_strlen', $righe)) > Icosaedro::RIGA_MASSIMA) {
            return $f['testo'] . ' → ' . implode(' | ', $righe);
        }
    }
    return true;
});
prova('il disegno è XML valido, con dieci facce visibili e la risposta scritta', function (): bool|string {
    $svg = (new Icosaedro('Sì, e con buona volontà da entrambe le parti', 5))->disegna();
    $x = @simplexml_load_string($svg);
    if ($x === false) {
        return 'XML non valido';
    }
    $x->registerXPathNamespace('s', 'http://www.w3.org/2000/svg');
    $facce = count($x->xpath('//s:polygon'));
    return $facce === 10 && str_contains($svg, '>entrambe le<') ? true : "facce: {$facce}";
});
prova('niente attributi style (la CSP non li ammette) e il testo è scappato', function (): bool|string {
    $svg = (new Icosaedro('<script>&"', 1))->disegna();
    return !str_contains($svg, 'style=') && !str_contains($svg, '<script>') ? true : 'trovato style= o testo non scappato';
});

echo "\n\033[1;36m══ Il ricordo della domanda ══\033[0m\n";

$ricordo = ['impronta' => Ricordo::impronta('Tornerà?', 'amore'), 'istante' => 1_792_600_000, 'argomento' => 'amore',
            'luogo' => ['nome' => 'Roma', 'lat' => 41.9, 'lon' => 12.5, 'alt' => 20, 'fuso' => 'Europe/Rome']];
prova('un ricordo integro si rilegge uguale', fn () => Ricordo::leggi(Ricordo::scrivi($ricordo), 1_792_600_000 + 3600) === $ricordo);
prova('dopo un giorno non vale più', fn () => Ricordo::leggi(Ricordo::scrivi($ricordo), 1_792_600_000 + Ricordo::DURATA) === null);
prova('un ricordo ritoccato non vale', function () use ($ricordo): bool {
    $c = Ricordo::scrivi($ricordo);
    [$corpo, $firma] = explode('.', $c);
    $altro = Ricordo::scrivi(['istante' => 1_792_000_000] + $ricordo);
    return Ricordo::leggi(explode('.', $altro)[0] . '.' . $firma, 1_792_600_000) === null
        && Ricordo::leggi($corpo . '.' . strrev($firma), 1_792_600_000) === null
        && Ricordo::leggi('spazzatura', 1_792_600_000) === null;
});
prova('la stessa domanda con maiuscole, spazi e punteggiatura diversi ha la stessa impronta',
    fn () => Ricordo::impronta('Tornerà da me?', 'amore') === Ricordo::impronta('  tornerà  DA me ', 'amore'));
prova('ma non con un altro argomento', fn () => Ricordo::impronta('Tornerà?', 'amore') !== Ricordo::impronta('Tornerà?', 'casa'));
prova('nel cookie non c\'è il testo della domanda', function (): bool {
    $c = Ricordo::scrivi(['impronta' => Ricordo::impronta('Vincerò la causa?', 'viaggi'), 'istante' => 1, 'argomento' => 'viaggi',
                          'luogo' => ['nome' => 'Roma', 'lat' => 0.0, 'lon' => 0.0, 'alt' => 0, 'fuso' => 'UTC']]);
    $chiaro = (string) base64_decode(strtr(explode('.', $c)[0], '-_', '+/'));
    return !str_contains(mb_strtolower($chiaro), 'vincer') && !str_contains($chiaro, 'causa');
});

// --------------------------------------------------------------------------
echo "\n\033[1;36m══ La Luna vuota di corso contro le effemeridi vere ══\033[0m\n";

$motore = new Motore();

/** le posizioni dei sette all'istante, nella forma del giudizio */
$cielo = static function (float $jd) use ($motore): array {
    $p = $motore->posizioni(['jd_ut' => $jd])['corpi'];
    $fuori = [];
    foreach (Corpi::sette() as $k) {
        $fuori[$k] = ['lon' => (float) $p[$k]['lon'], 'vel' => (float) $p[$k]['vel_lon']];
    }
    return $fuori;
};

/**
 * La stessa domanda risolta a forza bruta: si fa avanzare il cielo vero di due
 * ore alla volta finche' la Luna lascia il segno, e si guarda se nel frattempo
 * la distanza da un pianeta passa per un angolo tolemaico. Nell'ultimo passo
 * si confronta, per interpolazione, chi arriva prima: l'aspetto o il confine.
 */
$vuotaVera = static function (float $jd) use ($cielo): bool {
    $passo = 2.0 / 24.0;
    $prima = $cielo($jd);
    $segno = (int) floor($prima['luna']['lon'] / 30.0);
    for ($i = 1; $i < 40; $i++) {
        $dopo = $cielo($jd + $i * $passo);
        $lunaP = $prima['luna']['lon'];
        $mossaLuna = Corpi::norma($dopo['luna']['lon'] - $lunaP + 180.0) - 180.0;
        $confine = ($segno + 1) * 30.0;
        $avanti = $lunaP + $mossaLuna;
        $quotaConfine = $avanti >= $confine || ($segno === 11 && $avanti >= 360.0)
            ? ($confine - $lunaP) / $mossaLuna : INF;
        foreach (Corpi::sette() as $k) {
            if ($k === 'luna') {
                continue;
            }
            $r0 = Corpi::norma($prima[$k]['lon'] - $lunaP);
            $dr = Corpi::norma($dopo[$k]['lon'] - $dopo['luna']['lon'] - $r0 + 180.0) - 180.0;
            foreach ([0.0, 60.0, 90.0, 120.0, 180.0, 240.0, 270.0, 300.0, 360.0] as $t) {
                foreach ([$t, $t - 360.0] as $bersaglio) {
                    $quota = $dr !== 0.0 ? ($bersaglio - $r0) / $dr : INF;
                    if ($quota > 0.0 && $quota <= 1.0 && $quota <= $quotaConfine) {
                        return false;
                    }
                }
            }
        }
        if ($quotaConfine <= 1.0) {
            return true;
        }
        $prima = $dopo;
    }
    throw new RuntimeException('la Luna non lascia il segno in 80 ore');
};

// Istanti alla fine del segno lunare, dove la Luna vuota capita davvero, e
// qualche istante a meta' segno.
$istanti = [];
for ($k = 0; $k < 10; $k++) {
    $jd = 2461335.5 + $k * 3.7;
    $luna = $cielo($jd)['luna'];
    $grado = fmod($luna['lon'], 30.0);
    $istanti[] = $jd + (($k % 2 === 0 ? 28.3 : 26.0) - $grado) / $luna['vel'] + ($grado > 26.0 ? 30.0 / $luna['vel'] : 0.0);
}
for ($k = 0; $k < 4; $k++) {
    $istanti[] = 2461400.25 + $k * 5.3;
}
$vuote = 0;
foreach ($istanti as $jd) {
    $c = $cielo($jd);
    $lineare = Giudizio::lunaVuota($c);
    $vuote += $lineare ? 1 : 0;
    prova(sprintf('%s UT, Luna a %s: %s', gmdate('Y-m-d H:i', Mondo::unix($jd)), Corpi::formatta($c['luna']['lon'], false),
        $lineare ? 'vuota' : 'non vuota'), static fn () => $vuotaVera($jd) === $lineare ? true : 'le effemeridi dicono il contrario');
}
prova('fra gli istanti ci sono Lune vuote e Lune no', fn () => $vuote > 0 && $vuote < count($istanti) ? true : "vuote: {$vuote}");

// --------------------------------------------------------------------------
echo "\n\033[1;36m══ Le carte vere ══\033[0m\n";

$roma = Mondo::luogo('roma');
$temaDi = static function (float $jd, bool $conserva) use ($motore, $roma): array {
    return $motore->tema(Tempo::componenti(Mondo::unix($jd)) + [
        'lat' => $roma['lat'], 'lon' => $roma['lon'], 'alt' => $roma['alt'],
        'sistema_case' => 'regiomontano', 'ora_ignota' => false,
        'offset_secondi' => Mondo::locale($jd, $roma['fuso'])->getOffset(),
    ], false, $conserva);
};

prova('una carta «senza conservare» non lascia righe nella cache', function () use ($temaDi): bool|string {
    if (!Database::disponibile()) {
        return 'database non raggiungibile';
    }
    $t = $temaDi(2461335.5 + random_int(0, 1_000_000) / 1e4, false);
    $righe = (int) Database::valore('SELECT COUNT(*) FROM calcoli WHERE impronta = ?', [$t['meta']['impronta']]);
    return $righe === 0 && $t['meta']['da_cache'] === false ? true : "righe: {$righe}";
});

prova('un anno di domande: ogni carta dà una faccia e un perché', function () use ($temaDi): bool|string {
    $esiti = [];
    $argomenti = array_keys(Argomenti::elenco());
    for ($k = 0; $k < 36; $k++) {
        $jd = 2461335.5 + $k * 10.13 + $k * 0.37;
        $g = Giudizio::giudica($temaDi($jd, false), $argomenti[$k % count($argomenti)]);
        if (!isset(Facce::elenco()[$g['esito']]) || count($g['perche']) < 2) {
            return gmdate('Y-m-d H:i', Mondo::unix($jd)) . ': ' . json_encode($g, JSON_UNESCAPED_UNICODE);
        }
        $esiti[$g['esito']] = true;
    }
    return count($esiti) >= 5 ? true : 'troppo pochi esiti diversi: ' . implode(', ', array_keys($esiti));
});

printf("\n%s%d passate, %d fallite\033[0m\n\n", $fallite ? "\033[1;31m" : "\033[0;32m", $passate, $fallite);
exit($fallite ? 1 : 0);
