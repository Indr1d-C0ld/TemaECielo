<?php

declare(strict_types=1);

namespace App\Corpus;

use App\Astro\Corpi;
use App\Astro\Tema;

/**
 * La lettura di una rivoluzione lunare: poche voci, le piu' indicative.
 *
 * Il mese che si apre si legge da dove sorge (l'Ascendente, e la casa natale in
 * cui cade), da dove sta la Luna, da dove sta il Sole, e da chi sta su un
 * angolo. Il resto della carta c'e', nella ruota: qui non si riscrive una
 * relazione intera ogni ventisette giorni.
 */
final class Lunare
{
    /** Un pianeta e' «sull'angolo» entro questi gradi, come nelle carte mondiali. */
    public const ORBE_ANGOLO = Mondana::ORBE_ANGOLO;

    private const SEGNI = [
        'si parte in fretta, con voglia di fare e poca di aspettare',
        'si va piano e sul concreto: conta quello che si tocca',
        'si parla, si chiede, si tengono aperte più cose insieme',
        'ci si muove con cautela, partendo da casa e dagli affetti',
        'ci si espone di più, e si vuole essere visti',
        'si mette ordine: dettagli, lavoro, piccole correzioni',
        'si cercano accordi, e si decide guardando l\'altro',
        'si va a fondo, e si lascia correre poco',
        'si guarda lontano: progetti, viaggi, idee larghe',
        'si bada alle responsabilità e ai risultati',
        'si cambia prospettiva, e il gruppo conta più del solito',
        'si sente molto e si definisce poco: serve spazio vuoto',
    ];

    private const CAMPI = [
        1 => 'il corpo, l\'aspetto, le iniziative prese in proprio',
        2 => 'il denaro, le cose che si possiedono, ciò che dà sicurezza',
        3 => 'le conversazioni, gli spostamenti brevi, fratelli e vicini',
        4 => 'la casa, la famiglia, il bisogno di ritirarsi',
        5 => 'i figli, gli amori, il gioco, ciò che si crea',
        6 => 'il lavoro di ogni giorno, le abitudini, la cura del corpo',
        7 => 'la coppia, i soci, chi sta di fronte',
        8 => 'l\'intimità, i soldi condivisi, le cose da lasciare andare',
        9 => 'gli studi, i viaggi, il senso che si dà alle cose',
        10 => 'il lavoro visto da fuori, la reputazione, le scelte pubbliche',
        11 => 'gli amici, i gruppi, i progetti a lunga scadenza',
        12 => 'il riposo, la solitudine, quello che si tiene per sé',
    ];

    private const PIANETI = [
        'sole'     => 'quello che si vuole viene in primo piano',
        'mercurio' => 'contano le parole, le notizie, le decisioni da mettere per iscritto',
        'venere'   => 'contano gli affetti, i piaceri, il modo di farsi voler bene',
        'marte'    => 'c\'è più energia del solito, e più facilità a discutere',
        'giove'    => 'le cose si allargano: occasioni, fiducia, a volte troppa',
        'saturno'  => 'si fanno i conti con i limiti, i doveri, il tempo che serve',
        'urano'    => 'c\'è voglia di rompere uno schema, e poca pazienza per la routine',
        'nettuno'  => 'i contorni sfumano: più immaginazione, meno chiarezza',
        'plutone'  => 'le emozioni vanno in profondità, e qualcosa chiede di cambiare',
    ];

    private const ANGOLI = ['asc' => 'all\'Ascendente', 'mc' => 'al Medio Cielo', 'dsc' => 'al Discendente', 'ic' => 'al Fondo Cielo'];

    private const ROMANI = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    /**
     * @param array<string,mixed> $natale
     * @param array<string,mixed> $lunare
     * @return list<array{titolo:string,perche:string,corpo:string,corpi:list<string>}>
     */
    public static function monta(array $natale, array $lunare): array
    {
        $asc = (float) $lunare['punti']['asc']['lon'];
        $mc  = (float) $lunare['punti']['mc']['lon'];
        $segno = (int) floor(Corpi::norma($asc) / 30.0);
        $casaNatale = Tema::casaDi($asc, $natale['case']['cuspidi']);
        $luna = (int) $lunare['corpi']['luna']['casa'];
        $sole = (int) $lunare['corpi']['sole']['casa'];

        $voci = [
            [
                'titolo' => 'Ascendente in ' . Corpi::segni()[$segno]['nome'], 'perche' => 'il tono',
                'corpo'  => 'In questo mese ' . self::SEGNI[$segno] . '. Il grado che sorge cade nella casa '
                    . self::ROMANI[$casaNatale] . ' natale: ' . self::CAMPI[$casaNatale] . '.',
                'corpi'  => ['asc'],
            ],
            [
                'titolo' => 'Luna in casa ' . self::ROMANI[$luna], 'perche' => 'dove va l\'umore',
                'corpo'  => 'Le emozioni del mese passano soprattutto da qui: ' . self::CAMPI[$luna] . '.',
                'corpi'  => ['luna'],
            ],
            [
                'titolo' => 'Sole in casa ' . self::ROMANI[$sole], 'perche' => 'dove va l\'attenzione',
                'corpo'  => $sole === $luna
                    ? 'Nella stessa casa della Luna: quello che senti e quello che vuoi guardano dalla stessa parte.'
                    : 'Qui conviene mettere le energie: ' . self::CAMPI[$sole] . '.',
                'corpi'  => ['sole'],
            ],
        ];

        $vicini = [];
        foreach (self::PIANETI as $k => $testo) {
            foreach (['asc' => $asc, 'mc' => $mc, 'dsc' => $asc + 180.0, 'ic' => $mc + 180.0] as $angolo => $lon) {
                $d = Corpi::distanza((float) $lunare['corpi'][$k]['lon'], $lon);
                if ($d <= self::ORBE_ANGOLO && $d < ($vicini[$k]['d'] ?? INF)) {
                    $vicini[$k] = ['d' => $d, 'angolo' => $angolo, 'testo' => $testo];
                }
            }
        }
        uasort($vicini, static fn (array $x, array $y): int => $x['d'] <=> $y['d']);
        foreach ($vicini as $k => $v) {
            $voci[] = [
                'titolo' => Corpi::elenco()[$k]['nome'] . ' vicino ' . self::ANGOLI[$v['angolo']], 'perche' => 'angolare',
                'corpo'  => 'A ' . number_format($v['d'], 1, ',', '') . '° dall\'angolo, pesa su tutto il mese: ' . $v['testo'] . '.',
                'corpi'  => [$k],
            ];
        }

        return $voci;
    }
}
