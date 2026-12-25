# Tema e Cielo

[![Prove](https://github.com/Indr1d-C0ld/TemaECielo/actions/workflows/prove.yml/badge.svg)](https://github.com/Indr1d-C0ld/TemaECielo/actions/workflows/prove.yml)

Portale astrologico e astronomico. Il visitatore lascia data, ora e luogo di nascita; il
portale restituisce il **tema natale disegnato**, la **volta celeste reale** di quell'istante
da quel punto della Terra, e tutto ciò che da quei tre dati si può calcolare — posizioni,
case, aspetti, dignità, bilanci, effemeridi del giorno — più una **lettura in due registri
affiancati**, quello tradizionale e quello moderno.

Le posizioni vengono dalla **Swiss Ephemeris**, che poggia sulle effemeridi JPL DE431 della
NASA. Niente è approssimato e niente è inventato.

> L'astrologia è una tradizione simbolica e culturale, non una scienza predittiva. Questo
> software calcola posizioni astronomiche reali — verificabili al secondo d'arco — e vi
> applica un linguaggio interpretativo storico. La metà astronomica, quella sì, è scienza.

---

## Che cosa fa

| | |
|---|---|
| **Tema natale** | 10 pianeti più Chirone, Lilith, Nodi, Vertex, Parte di Fortuna e i quattro asteroidi maggiori. Undici sistemi di case. I cinque aspetti maggiori, con applicativo/separativo (il motore sa calcolare anche i minori, ma le pagine non li mostrano). Dignità essenziali e accidentali col punteggio di Lilly. Paralleli e contro-paralleli di declinazione, antiscia e contrantiscia, in una tabella propria. Configurazioni. |
| **Calendario dei transiti** | Dodici mesi di date esatte dei pianeti lenti sulla propria carta, con le strisce del periodo, i passaggi retrogradi numerati e l'esportazione `.ics`. Vedi [Il calendario dei transiti](#il-calendario-dei-transiti). |
| **La ruota** | SVG generato dal server: funziona senza JavaScript, si stampa nitida, si scarica come file unico. Anti-collisione dei glifi con linea guida al grado vero. Sul telefono se ne disegna una apposta, con meno corpi e scritte grandi. |
| **La volta celeste** | Il cielo *vero* di quell'istante: le 3.229 stelle fino alla magnitudine 5,6 — tutte quelle che un occhio vede sotto un buon cielo — scelte fra le 8.872 del catalogo e disegnate se stanno sopra l'orizzonte, 88 costellazioni, eclittica, pianeti, la Luna nella fase e nell'inclinazione giuste, e il colore del cielo che segue l'altezza del Sole. |
| **Il cielo, da dove e quando vuoi** | La volta si ingrandisce fino a dodici volte e si sposta — rotella, trascinamento, pizzico, tastiera — agendo sul `viewBox` dell'SVG: nessuna richiesta al server, e ingrandire mostra davvero più dettaglio invece di sgranare. Luogo a scelta fra 287.039, dalla ricerca per nome o dalla mappa; data e ora dal 1800 al 2399, con salti di dieci minuti, un'ora, un giorno. Ogni cielo ha un indirizzo proprio, che si salva e si manda. |
| **La lettura** | Due registri affiancati — tradizionale (dignità, signorie, Lilly) e moderno (archetipi, Rudhyar) — montati per rilevanza, non concatenati. La fase lunare di nascita segue in moderno le otto fasi di Rudhyar, di 45° l'una; in tradizionale, e nei dati del cielo, resta quella che si vedeva. |
| **Il ritratto** | La carta raccontata per intero, «come la scriverebbe un astrologo»: il temperamento classico, il nucleo Sole-Luna-Ascendente, il pianeta che dà il tono, la forma del cielo, il modo di amare e di agire, la direzione. Ogni paragrafo porta i fatti della carta da cui viene. Vedi [Il ritratto](#il-ritratto). |
| **Sinastria** | Con una persona nuova o con **una qualunque delle carte dell'archivio** — persone, eventi, fondazioni. Rapida segno-contro-segno, o completa carta-contro-carta: aspetti incrociati, sovrapposizione delle case, composita di punti medi, **carta di Davison** — il cielo vero dell'istante a metà fra le due nascite, visto dal punto a metà fra i due luoghi — e quattro punteggi per area. |
| **Effemeride grafica** | Dodici mesi in un foglio ripiegato a 45, 90 o 30 gradi, sopra la propria carta o per tutti: dove due linee si toccano c'è un aspetto esatto. Vedi [L'effemeride grafica](#leffemeride-grafica). |
| **Rivoluzione lunare** | La carta del mese in corso e i ritorni della Luna di un anno, per il luogo di nascita o per quello in cui si vive. Vedi [La rivoluzione lunare](#la-rivoluzione-lunare). |
| **Carte del tempo** | Transiti su data scelta, rivoluzione solare, progressioni secondarie, direzioni di arco solare, profezioni annuali. |
| **Archivio** | **273 carte** di persone celebri, eventi storici e fondazioni di Stati — 166 persone, 83 eventi, 24 nazioni e istituzioni, dal 1801 al 2022 — calcolate e documentate dalla regia: ognuna con la fonte dei dati e la **classe Rodden** dell'ora, dalla AA dell'atto di nascita alla C dell'ora convenzionale. Si aprono come ogni altra carta. Vedi [L'archivio](#larchivio). |
| **Il mondo** | L'astrologia mondiale. Gli **ingressi** del Sole nei segni cardinali e le **lunazioni** di un anno qualunque, eretti per una capitale a scelta. Il catalogo delle **eclissi** con serie di Saros, punto di massimo, visibilità dal luogo e i gradi che cadono sulle carte dell'archivio. I **cicli dei pianeti lenti** dal 1800 al 2399, con le congiunzioni triple, le mutazioni di Giove e Saturno e l'**indice ciclico di Barbault** in un grafico affiancato agli eventi storici. Le carte di evento, di fondazione e del mondo hanno una **lettura mondiale**: il Sole è chi governa, la Luna il popolo, e i pianeti sugli angoli vengono per primi. Vedi [Il mondo](#il-mondo). |
| **Tarocchi** | La **carta del giorno** dal mazzo Rider-Waite-Smith (1909, pubblico dominio): una al giorno, la stessa per tutta la giornata, diritta o capovolta, con il messaggio per la giornata, il significato e il legame col cielo secondo la Golden Dawn — il pianeta, il segno o il decano della carta, dove cade nel tema di chi la estrae, e dove sta oggi. Il mazzo intero si sfoglia, carta per carta. Vedi [I tarocchi](#i-tarocchi). |
| **L'ora della domanda** | L'**astrologia oraria** di William Lilly (*Christian Astrology*, 1647): una domanda che si risponde con sì o no, il tema del minuto in cui viene posta, con le case di Regiomontano, e il giudizio — chi domanda e la cosa chiesta, la perfezione per aspetto, per traslazione o collezione di luce, per mezzo della Luna o per ricezione mutua; la proibizione, la rifrenazione, la Luna vuota di corso. La risposta compare su una delle venti facce dell'icosaedro della palla 8, con il perché. La domanda non si conserva. Vedi [L'ora della domanda](#lora-della-domanda). |
| **Comunità** | Guestbook con due voti distinti (gradimento e attinenza), moderazione, statistiche pubbliche aggregate. |
| **Regia** | Pannello per corpus, pagine redazionali, impostazioni, blocchi, registro accessi geolocalizzato offline. Tutte le carte salvate consultabili, e da ognuna una scheda per l'archivio. |

**606 prove di regressione**, che non confrontano i risultati con altri programmi di
astrologia — potrebbero sbagliare insieme — ma con fatti verificabili: agli equinozi il Sole
risulta a 0° entro un centesimo di grado, la Stella Polare sta a un'altezza pari alla
latitudine, a Longyearbyen il Sole non tramonta a giugno, l'equinozio del 2026 cade alle 14:46
UT come pubblica l'Osservatorio Navale degli Stati Uniti, e l'eclissi totale del 12 agosto 2026
appartiene alla serie di Saros 126.

Funziona su telefono e su tablet quanto su un monitor: la barra delle sezioni si richiude,
le tabelle larghe scorrono dentro il proprio riquadro invece di sfondare la pagina, e dove
si tocca invece di puntare i bersagli si allargano senza che cambi il disegno.

E funziona **senza JavaScript**: i moduli di nascita, di sinastria e del cielo accettano il solo
nome del luogo, e il server fa da sé ciò che altrimenti farebbero il completamento automatico e
la mappa — cerca il luogo, ne ricava le coordinate e il fuso. Si perde la comodità, non la funzione.
Anche con JavaScript attivo vale il nome scritto: se lo si cambia dopo aver scelto un luogo
dall'elenco, il server se ne accorge (il modulo tiene una copia del nome scelto) e cerca quello
nuovo invece di usare le coordinate del luogo di prima.

Prima dei fusi orari conta l'**ora locale media del luogo**: per l'Italia prima del novembre
1893 un atto di nascita di Milano segnava l'ora di Milano, non quella di Roma che il database
dei fusi attribuisce a tutta la penisola — tredici minuti di differenza, qualche grado di
Ascendente. Per la Francia no: dal 1891 l'ora di Parigi era davvero l'ora legale di tutto il paese.

---

## L'archivio

`/archivio` raccoglie carte che la regia ha calcolato e documentato, divise in tre tipi:

| tipo | quante | categorie |
|---|---|---|
| **Persone** | 166 | scienza, arte, letteratura, musica, cinema, spettacolo, filosofia, politica, esplorazione, sport, religione, cronaca nera |
| **Eventi** | 83 | guerra, rivoluzione, politica, scienza, esplorazione, disastro, economia, cultura, cronaca nera |
| **Nazioni e istituzioni** | 24 | fondazione, costituzione, unione, moneta |

Un caso di cronaca ha di solito due carte, e l'archivio le tiene distinte: la **nascita** della
persona, sotto *Persone*, e il **fatto** — un delitto, un ritrovamento — sotto *Eventi*, entrambe
in «cronaca nera». Il fatto è un istante e non una persona, e come tale si legge: con la lettura
mondiale e con «l'ora dell'evento». Così per Elizabeth Short, la «Dalia Nera»: la carta solare
della nascita (1924, ora ignota) e quella del ritrovamento del corpo a Los Angeles (1947), che
si rimandano l'una all'altra.

La categoria raccoglie 50 carte, più della metà italiane: nascite di condannati (Cianciulli, Bilancia, Sindona,
Badalamenti, Riina, Manson, Bundy, Dahmer, Gacy, Hauptmann, Petiot, Kürten, Haarmann) e di vittime
diventate figure pubbliche (Ambrosoli, Impastato, Calabresi, Calvi, Fava), ed eventi, dallo
Squartatore di Whitechapel al delitto di via Poma, dalle stragi di mafia — via Carini, via
Pipitone, Capaci, via D'Amelio — alla Uno bianca. Quando un
condannato è vivo la nota dice «i responsabili, condannati in via definitiva nel…», senza nomi. Le regole con cui sono state scelte valgono anche per le voci future: casi
storici e documentati; i colpevoli solo se condannati, e con l'esito giudiziario preciso; nessun
nome di persone assolte o soltanto sospettate; i casi irrisolti solo come eventi; note neutre,
senza dettagli macabri.

Si filtra per tipo, categoria, secolo (l'Ottocento è il 1800-1899, come nell'uso italiano) e per
nome o luogo. Ogni voce ha un indirizzo leggibile e stabile — `/archivio/victor-hugo`,
`/archivio/breccia-di-porta-pia` — che non cambia nemmeno se la regia ne corregge il nome, e che
i motori di ricerca possono indicizzare: le carte dei visitatori no.

**Ogni scheda dice da dove vengono i dati** e quanto ci si può fidare dell'ora, con le classi
di Lois Rodden:

| classe | significa |
|---|---|
| **AA** | ora da un documento: atto di nascita, verbale, registrazione strumentale (sismografi, registri di lancio) |
| **A** | ora dalla persona stessa, dai familiari o da una cronaca affidabile dell'epoca |
| **B** | ora da una biografia o da una ricostruzione storica |
| **C** | ora incerta o convenzionale (la mezzanotte di un'entrata in vigore) |
| **DD** | fonti in contrasto, nessuna prevale |
| **X** | ora ignota: carta solare |

Sotto una carta di classe C o DD la pagina avverte che Ascendente, Medio Cielo e case vanno
presi con cautela; nell'elenco l'Ascendente compare solo per le classi AA, A e B.

**Da dove vengono le 273 voci.** Astro-Databank, la raccolta di riferimento, sta dietro un
controllo anti-robot che non si è voluto aggirare. I dati delle persone vengono da Astrotheme,
che pubblica ora, luogo, classe Rodden e collezionista (Rodden, Gauquelin, Scholfield, Bordoni e
altri): ogni carta è stata ricalcolata con il motore del portale e **confrontata con Ascendente e
Medio Cielo pubblicati**: tutte coincidono entro un quarto di grado. Gli eventi vengono da INGV, USGS,
NASA, la Commissione sull'11 settembre, i tribunali (Capaci), le cronache d'epoca, e da Nicholas
Campion, *The Book of World Horoscopes*, per le carte di fondazione più note.

**L'istante vero è quello della fonte.** Un atto del 1874 segna un'ora su un orologio che oggi non
esiste: il tempo medio di Roma, quello del luogo, l'ora delle ferrovie, l'ora di guerra. Ogni voce
porta l'orologio (`LMT`, `RMT`, `CET`, `EST`...) e l'istante in Tempo Universale ricavato dalla
fonte; l'importatore lo confronta con il fuso che il portale avrebbe applicato e segnala ogni
differenza. Sono 26 su 273, e tutte volute: Martin Luther King nato ad Atlanta nel 1929 quando la
città seguiva ancora l'ora del Centro, l'Ohio del 1930 senza ora legale, i lanci da Bajkonur
cronometrati sull'ora di Mosca, Pietrogrado nel 1917 a tempo medio locale.

**Le carte di evento e di fondazione si leggono diversamente.** Il corpus è scritto per una
persona: sotto la carta della Repubblica Italiana direbbe «il centro della coscienza prende la
forma dei Gemelli». Queste carte hanno invece una **lettura mondiale** (vedi sotto), e le frasi
sull'ora dicono «l'ora dell'evento», non «l'ora di nascita».

**Aggiungere una voce** si può in due modi:

- **dal portale**: da amministratore, il modulo di calcolo mostra un riquadro «Archivio (regia)»
  con tipo, categoria, classe Rodden e fonte. La carta nasce già nell'archivio e si completa poi
  la scheda (nota, collegamento alla fonte, pubblicata o bozza) da `/admin/carte/{gettone}`.
  Una bozza la vede solo la regia, anche se il gettone della carta è già in giro;
- **dai semi**, che è il modo che sopravvive a un ripristino: si aggiunge la voce a
  `db/semi/archivio.php` e si lancia l'importatore.

```bash
php bin/importa-archivio.php --prova        # controlla ogni voce e il fuso, non scrive
php bin/importa-archivio.php                # aggiunge le voci nuove, non tocca le altre
php bin/importa-archivio.php --sostituisci  # riallinea ai semi i testi delle schede
php bin/importa-archivio.php --ricalcola    # rifà le carte dai semi (lo slug pubblico resta)
```

**Confrontare.** Da qualunque carta — la propria o una dell'archivio — la sinastria offre, accanto al
modulo per una persona nuova, l'elenco delle carte dell'archivio: Einstein con Marie Curie, la
propria carta con quella di un evento. Non si salva niente, perché le due carte esistono già, e il
confronto ha un indirizzo che si può conservare.

Una carta d'archivio è una carta come le altre — stesso motore, stesso permalink, stesse pagine
di transiti, carte del tempo e sinastria — con accanto una scheda (tabella `archivio`) che la
indica. Non conta nelle statistiche dei visitatori e un visitatore non la può cancellare.

---

## Il mondo

`/mondo` è l'astrologia mondiale: il cielo che vale per tutti, eretto per un luogo — di solito
la capitale del paese che si vuole guardare. Si sceglie fra quindici capitali (Roma, Londra,
Parigi, Berlino, Madrid, Bruxelles, Mosca, Kyiv, Washington, Pechino, Tokyo, Nuova Delhi,
Gerusalemme, Il Cairo, Brasilia) o si scrive un luogo qualunque.

**L'anno** (`/mondo/anno`). I quattro istanti in cui il Sole entra in Ariete, Cancro, Bilancia e
Capricorno, e tutti i noviluni e pleniluni, per qualunque anno dal 1800 al 2399. La carta
dell'ingresso in Ariete è, per tradizione, la carta dell'anno per quel paese; le altre valgono
per la loro stagione. Le stagioni seguono l'emisfero del luogo: a Brasilia l'ingresso in Ariete
apre l'autunno. Le lunazioni che sono anche eclissi lo dicono.

**Le eclissi** (`/mondo/eclissi`). Il catalogo per periodi fino a trent'anni, con le funzioni di
eclissi della Swiss Ephemeris: genere (totale, anulare, ibrida, parziale, di penombra), grado
dello zodiaco, istante del massimo, magnitudine (di penombra per le eclissi di penombra, che
all'ombra non arrivano), serie di Saros e posto nella serie, punto della Terra dove l'eclissi di
Sole è massima, e **quanto se ne vede dal luogo scelto** — la parte di disco coperta, e se il
massimo cade sotto l'orizzonte. Per ogni eclissi, le carte dell'archivio su cui il suo grado cade
entro due gradi.

**I cicli** (`/mondo/cicli`). Tutte le congiunzioni fra Giove, Saturno, Urano, Nettuno e Plutone
dal 1800 al 2399, con le congiunzioni triple raccolte in un passaggio solo, per sette coppie:

| coppia | periodo | che cosa si legge |
|---|---|---|
| Giove e Saturno | 20 anni | la vita sociale e politica; le **mutazioni** d'elemento ogni due secoli circa |
| Saturno e Urano | 45 anni | l'ordine e la rottura |
| Saturno e Nettuno | 36 anni | le strutture e gli ideali (1917, 1953, 1989) |
| Saturno e Plutone | 33 anni | le crisi del potere (1914, 1947, 1982, 2020) |
| Urano e Nettuno | 171 anni | le idee collettive e le tecniche (1821, 1993) |
| Urano e Plutone | 127 anni | le rivoluzioni (1850, 1965-66) |
| Nettuno e Plutone | 492 anni | il ciclo di civiltà (1891-92) |

Le mutazioni di Giove e Saturno seguono la tradizione e non il semplice cambio d'elemento: una
**serie** è una sequenza di almeno due congiunzioni nello stesso elemento, e la mutazione è la
prima di una serie nuova. Le congiunzioni fuori serie sono **isolate** — un anticipo, come il
1980-81 in Bilancia prima dell'aria che comincia nel 2020, o un ritorno, come il 2000 in Toro.

Sopra le tabelle, **l'indice ciclico di Barbault**: la somma delle dieci distanze angolari fra i
cinque lenti, un valore al mese per sei secoli, in un grafico SVG con la media, i minimi e una
tacca per ogni evento e fondazione dell'archivio, che porta alla sua carta. Calcolati qui, i
minimi del Novecento cadono nel 1918, nel 1943 e nel 1983; poi c'è il lungo avvallamento del
2020-2023. Il grafico non dimostra niente: mette le due cose una accanto all'altra.

**La carta di un istante** (`/mondo/carta`). Ogni ingresso, lunazione, eclissi e congiunzione si
apre come carta eretta per il luogo scelto, con la ruota, le posizioni e la lettura mondiale.
Il titolo si compone solo da valori in elenco chiuso, e il tipo si crede solo se il cielo lo
conferma: un indirizzo che chiamasse «novilunio» un istante a metà mese mostra «Il cielo del…».

**La lettura mondiale** usa le corrispondenze dell'astrologia mondiale classica, raccolte da
Baigent, Campion e Harvey in *Mundane Astrology* (1984): il Sole è chi governa, la Luna il
popolo, Mercurio i commerci e la stampa, Marte le forze armate, Saturno le istituzioni; la casa X
è il vertice dello Stato, la VII le relazioni con gli altri paesi, la IV la terra e
l'opposizione. Vengono per primi i **pianeti angolari**, entro otto gradi da un angolo, che nella
tradizione «firmano» l'istante; poi gli altri, e gli aspetti stretti fra pianeti. I «colpi» sulle
carte dell'archivio cercano solo i sette pianeti tradizionali e gli angoli: Urano, Nettuno e
Plutone stanno anni nello stesso grado, e un'eclissi sul Plutone di una carta cadrebbe su quello
di tutte le carte di quegli anni.

**Il costo.** I calcoli del mondo non cambiano mai — il cielo del 1848 è quello — e stanno in
file JSON sotto `storage/cache/mondo`, scritti una volta sola: tutti i cicli dal 1800 al 2399
costano due secondi al primo accesso, poi niente. Le eclissi si chiedono al motore per decenni
interi; per le capitali il risultato si conserva, per un luogo scritto a mano si calcola e basta,
così nessuno può riempire il disco un luogo alla volta.

---

## La pagina della carta

![La carta di Victor Hugo su un computer: la ruota a sinistra, la sintesi a destra](docs/immagini/carta-computer.png)

Chi apre una carta vede subito il disegno e, accanto, **la carta in sintesi**: Sole, Luna,
Ascendente e il suo signore, il pianeta che dà il tono, il più forte per dignità, la fase della
Luna e i tre aspetti più stretti. Sotto c'è un **indice che resta in cima** mentre si scorre; poi
il ritratto e la lettura; in fondo **le tavole**, che si aprono e si chiudono una per una. Senza
JavaScript funziona lo stesso: le tavole sono `<details>`. In stampa ci sono tutte.

<img src="docs/immagini/carta-telefono.png" alt="La stessa carta su un telefono: la ruota tascabile" width="300">

Sul telefono la ruota è un altro disegno: i dieci pianeti e il Nodo Nord, il grado intero, e
nessuna scritta sotto gli undici pixel. Quella completa si scarica.

**Dignità e punteggi.** La tavola di Lilly si vede tutta, voce per voce con i suoi punti, per i
sette pianeti della tradizione; la somma è quella scritta. Non si contano gli aspetti esatti né le
stelle fisse. Moto diretto, distanza dal Sole, oriente e luce della Luna entrano nel totale, ma non
nella scelta del pianeta che dà il tono né nel giudizio dell'oraria: descrivono lo stato normale di
un pianeta, non che cosa lo distingue. I punteggi si rifanno a ogni lettura dalle posizioni
salvate, quindi anche le carte vecchie seguono la tavola di oggi e il database non cambia.

**Un signore dell'Ascendente solo.** È quello tradizionale, dappertutto: nella sintesi, nel
ritratto e nella lettura. Quando ce n'è uno moderno diverso (Plutone per lo Scorpione, Urano per
l'Acquario, Nettuno per i Pesci) è nominato come *reggente moderno*.

## Il calendario dei transiti

![Il calendario dei transiti di Victor Hugo: una striscia per ogni transito, dodici mesi](docs/immagini/calendario-transiti.png)

La pagina dei transiti dice che cosa c'è in cielo un certo giorno; il **calendario** risponde alla
domanda opposta, *quando?* Da ogni carta (`/carta/{gettone}/calendario`) si aprono dodici mesi, da
un mese a scelta, con le date in cui Giove, Saturno, Urano, Nettuno e Plutone — e volendo Marte —
fanno un aspetto maggiore **esatto** ai dieci pianeti, all'Ascendente e al Medio Cielo.

- **A colpo d'occhio**, una striscia per transito: quanto dura entro un grado, e la tacca del giorno esatto.
- **Le date**, mese per mese, con l'ora italiana, il periodo e il numero del passaggio: un pianeta
  che retrocede tocca lo stesso punto tre volte, e «2 di 3» conta anche quelli fuori dai dodici mesi.
- **In corso, senza giorno esatto**: chi si ferma prima di arrivare, o è esatto prima o dopo.
- **Nella propria agenda**: un file `.ics` (RFC 5545) per Google Calendar, Apple e Outlook, con eventi
  di un giorno intero che non occupano l'orario. Il gettone della carta non c'è: un calendario si
  condivide facilmente, e il gettone è la chiave.

Con l'ora ignota mancano Ascendente, Medio Cielo e Luna; con l'ora approssimativa la pagina avverte
che le date sugli assi si spostano. La ricerca (`src/Astro/Transiti.php`) è provata su un cielo
inventato, sui tre ingressi pubblicati di Saturno in Ariete e contro le posizioni del motore.

## L'effemeride grafica

![L'effemeride grafica di Victor Hugo per il 2027: i pianeti lenti a colori, i punti della carta come righe orizzontali](docs/immagini/effemeride-grafica.png)

Il tempo va da sinistra a destra, i gradi dall'alto in basso, e lo zodiaco è **ripiegato**: con il
foglio da 45 gradi congiunzioni, semiquadrati, quadrati, sesquiquadrati e opposizioni cadono tutti
nello stesso punto. Due linee che si toccano sono un aspetto esatto. Ci sono anche i fogli da 90 e
da 30 gradi: quest'ultimo raccoglie pure trigoni e sestili.

- **Sopra una carta** (`/carta/{gettone}/effemeride`): i punti natali sono righe orizzontali, e ogni
  contatto dei pianeti da Giove a Plutone è segnato da un punto e scritto nell'elenco con data e ora.
- **Per tutti** (`/mondo/effemeride`): un anno qualunque dal 1800 al 2399, con gli incontri dei
  pianeti lenti fra loro.
- Sole, Mercurio, Venere e Marte si aggiungono a richiesta, in grigio. La Luna no: farebbe cento giri.
- I cinque colori sono scelti per ciascuna veste e controllati per chi confonde rosso e verde; ogni
  linea porta comunque il suo glifo. Per il telefono il foglio è un altro disegno, non lo stesso rimpicciolito.

La ricerca (`src/Astro/Effemeride.php`) è provata su un cielo inventato, sulla congiunzione di Saturno
e Nettuno del 20 febbraio 2026 e contro il calendario dei transiti: le date in comune coincidono.

## La rivoluzione lunare

![La rivoluzione lunare di Victor Hugo: la lettura breve del mese e la ruota](docs/immagini/rivoluzione-lunare.png)

Ogni 27 giorni e un terzo la Luna torna sul grado che aveva alla nascita. `/carta/{gettone}/lunare`
mostra la carta di quell'istante per il mese in corso, o per quello di un giorno scelto, con una
lettura breve — l'Ascendente, la Luna, il Sole, i pianeti vicini agli angoli —, i contatti più
stretti con la carta natale e i ritorni dei dodici mesi seguenti.

La carta si erge per il luogo di nascita o, scrivendolo, per quello in cui si vive: cambiano
l'Ascendente e le case. Con l'ora di nascita ignota la pagina dà solo le date, indicative: la Luna
fa tredici gradi al giorno, e un Ascendente sarebbe inventato.

## Il ritratto

Sotto ogni carta di persona, prima della lettura voce per voce, il **ritratto** racconta la carta
per intero, in sette paragrafi composti dai fatti del cielo:

| paragrafo | da che cosa viene |
|---|---|
| **Il temperamento** | l'elemento che prevale (collerico, sanguigno, melanconico, flemmatico, o misto), la modalità che prevale, e l'elemento quasi assente se ce n'è uno |
| **Il nucleo** | il dialogo fra Sole e Luna secondo i loro elementi, e l'Ascendente |
| **Il pianeta che dà il tono** | il dominante, scelto sommando dignità, vicinanza a un angolo, signoria sull'Ascendente (con il reggente moderno chiamato col suo nome) e sul segno del Sole, aspetti stretti — e la pagina dice quali criteri hanno pesato |
| **La forma del cielo** | la figura di Marc Edmund Jones (secchio, ciotola, locomotiva…), gli emisferi pieni, le configurazioni (T-quadrata, gran trigono, yod, stellium…) |
| **Amare e agire** | l'elemento di Venere e quello di Marte |
| **La direzione** | l'elemento del Medio Cielo |
| **Per finire** | un richiamo: una carta descrive tendenze, non un destino |

I testi sono 76 frammenti scritti a mano (`db/semi/corpus-ritratto.php`, ambiti `ritratto_*` del
corpus, modificabili dal pannello), con due regole: toni prudenti («tende a», «la tradizione
direbbe»), e mai un pronome o un aggettivo di genere riferito alla persona — si parla di «questa
persona», di «una natura», di «un temperamento» — perché lo stesso testo vale per chiunque, anche
per le carte dell'archivio. Con l'ora di nascita ignota spariscono Ascendente, emisferi e direzione,
e la chiusura lo dice. Accanto a ogni paragrafo, in piccolo, i fatti da cui viene: il lettore vede
perché la carta dice quello che dice.

Il ritratto non è generato da un modello linguistico: è composto sul server, subito, sempre
coerente con la carta, e i dati di nascita non escono da qui.

---

## I tarocchi

`/tarocchi` offre la **carta del giorno**. La carta non si estrae a caso a ogni visita: è una
funzione del giorno (sull'orologio di Roma) e di chi la chiede, firmata con la chiave del portale.
Riaprire la pagina, o tornare la sera, mostra la stessa carta; domani ce n'è un'altra.

«Chi la chiede» è:

- la **carta natale** aperta in questa sessione, se c'è — allora la lettura si lega al tema: in
  quale casa cade il segno o il decano della carta, quali pianeti di nascita ci stanno dentro, in
  quale casa transita oggi il suo pianeta;
- altrimenti un **cookie tecnico** con un numero a caso, valido un anno, che non contiene dati
  personali e serve solo a questo. Non si limita per indirizzo IP: una famiglia sulla stessa rete
  avrebbe avuto una carta sola, e sul telefono l'indirizzo cambia di continuo.

La carta si scopre con un gesto (il retro, disegnato dal portale, e un pulsante) e può uscire
**diritta o capovolta**, come nella tradizione di Waite. La lettura ha tre parti: il messaggio
per la giornata, il significato della carta, il legame col cielo.

**Il mazzo** è il Rider-Waite-Smith del 1909 — testi di Arthur Edward Waite, disegni di Pamela
Colman Smith — di pubblico dominio anche in Italia dal 2022. Le 78 scansioni vengono da Wikimedia
Commons, verificate file per file (licenza e impronta), portate a 600×1050 e 180×315 pixel in
`assets/tarocchi/`; `assets/tarocchi/FONTI.md` le elenca una per una. `/tarocchi/mazzo` le mostra
tutte, e ognuna ha la sua scheda con i due significati.

**I testi** (`db/semi/tarocchi.php`) sono scritti per il portale sulla base di *The Pictorial Key
to the Tarot* di Waite (1911, pubblico dominio): per ogni carta il significato diritto e capovolto,
le parole chiave, e due messaggi per la giornata. **Le corrispondenze** sono quelle della Golden
Dawn: gli arcani maggiori ai pianeti, ai segni e agli elementi, le carte numerate dal 2 al 10 ai 36
decani (il Due di Bastoni è Marte nel primo decano dell'Ariete), gli assi agli elementi, le figure
ai tratti di zodiaco secondo il *Book T*.

I tarocchi sono presentati come strumento di riflessione, non di previsione, e i messaggi non danno
mai consigli di salute, di denaro o legali.

---

## L'ora della domanda

`/domanda` è la palla 8 rifatta con la tradizione che il portale già cita. Il visitatore scrive
una domanda che si risponde con sì o no, sceglie di che cosa parla e, se vuole, dove si trova
(altrimenti Roma); il portale erige il cielo del **minuto** in cui la domanda arriva, con le case
di **Regiomontano**, quelle di Lilly, e la giudica con le regole del libro II di *Christian
Astrology* (1647), semplificate ma non inventate (`src/Oraria/Giudizio.php`).

1. **Le considerazioni prima del giudizio.** Ascendente sotto i 3°: troppo presto; oltre i 27°:
   la cosa è già decisa. La Luna nella *via combusta* e Saturno in prima o settima sono
   avvertimenti, non impedimenti.
2. **I significatori.** Chi domanda è il signore tradizionale dell'Ascendente, con la Luna; la
   cosa chiesta è il signore della cuspide della casa che l'argomento chiama in causa (l'amore la
   settima, il denaro la seconda, la carriera la decima…). Se lo stesso pianeta governa le due
   parti, decide la Luna.
3. **La perfezione.** I due si incontreranno prima che l'uno o l'altro cambi segno? Per aspetto
   tolemaico, per traslazione di luce, per collezione, per mezzo della Luna, per ricezione mutua.
   Gli impedimenti: un terzo che raggiunge prima il significatore più lento (proibizione), un
   significatore che sta per fermarsi (rifrenazione). Senza perfezione: la Luna vuota di corso, la
   separazione appena avvenuta, o niente.
4. **La qualità.** La natura dell'aspetto, le ricezioni, la combustione, i malefici debilitati.

L'esito sceglie una delle **venti facce** dell'icosaedro che sta dentro la palla 8 — dieci
favorevoli, cinque incerte, cinque contrarie, come l'originale — ma la faccia la decide il cielo,
non il caso: stesso minuto e stesso luogo, stessa risposta. L'icosaedro è un solido vero
(`src/Grafica/Icosaedro.php`), proiettato con una faccia verso chi guarda e visto da un oblò; sotto
ci sono il perché, la regola di Lilly applicata e la ruota del tema di quel minuto.

Il moto si proietta in linea retta con le velocità del momento. Per la Luna, che decide quasi
sempre, l'errore in due giorni è di qualche primo d'arco; le prove confrontano la Luna vuota di
corso così calcolata con le effemeridi vere, passo per passo, su quattordici istanti.

**La domanda ripetuta.** «Chi ripete la domanda tenta il cielo»: la stessa domanda entro un giorno
— uguale a meno di maiuscole, spazi e punteggiatura — ritrova il cielo della prima volta. Lo
ricorda un cookie firmato con la chiave del portale, che contiene l'impronta della domanda e non
il testo.

**Il luogo** si sceglie dall'elenco del gazetteer, come nel modulo di nascita. Un nome che non
basta a sé stesso — c'è un Castelnuovo in molte province, e il primo che la ricerca trova è in
Montenegro — viaggia per id fino alla carta completa dell'istante; senza JavaScript il campo resta
un campo di testo, e il server cerca il nome da sé.

**Gli argomenti che mancano.** Salute, morte ed eredità, nemici nascosti e prigionia: Lilly le
giudicava, il portale no. Un dado che risponde «no» a «guarirò?» non è più un gioco.

---

## Licenza: AGPL-3.0, e non è un dettaglio

**Attenzione: è AGPL e non GPL.** Il motore di calcolo è la Swiss Ephemeris, distribuita in
doppia licenza AGPL-3.0 / commerciale. L'AGPL aggiunge alla GPL una clausola che riguarda
esattamente il caso di un portale web: **chi usa il programma attraverso la rete ha diritto di
riceverne il sorgente**, anche senza che il programma gli venga distribuito.

In pratica, se metti online questo portale:

1. devi rendere disponibile il sorgente completo, comprese le tue modifiche;
2. devi metterne il collegamento **in una pagina visibile del portale** — nel modello c'è già,
   nel piè di pagina.

Se questo non ti va bene, l'unica alternativa è acquistare una licenza commerciale della Swiss
Ephemeris da Astrodienst.

---

## Installazione

### Che cosa serve

- PHP **8.4** con `pdo_mysql`, `intl`, `mbstring`, `gd`, `sodium`, `FFI`
- **MariaDB 10.6+** (sviluppato su 11.8)
- **Apache** con `mod_rewrite`, `mod_headers` e — consigliato — `mod_deflate`
- I pacchetti Debian `libswe2.0` e `swe-basic-data`
- Circa **1 GB** di spazio per il database, se importi tutti i dati di riferimento

Nessun Composer, nessun npm: niente dipendenze da scaricare, tutto il codice è qui.

### Due comandi

```bash
git clone https://github.com/Indr1d-C0ld/TemaECielo.git
cd TemaECielo

sudo bash deploy/00-bootstrap.sh    # pacchetti, cartelle, database, conf Apache
bash deploy/01-installa.sh          # codice, migrazioni, password dell'amministratore
```

Il primo chiede i permessi di root perché installa pacchetti, scrive in
`/etc/apache2/conf-available/` e crea il database. **Il secondo non va lanciato con sudo.**

La radice web e la cartella della configurazione si deducono e si possono forzare:

```bash
TEC_WEBROOT=/srv/www TEC_CONFIG_DIR=/etc/temaecielo sudo -E bash deploy/00-bootstrap.sh
TEC_WEBROOT=/srv/www bash deploy/01-installa.sh
```

Il portale vive **sotto `/temaecielo`** della radice web: quel nome è scritto nella conf Apache
(`deploy/apache-temaecielo.conf`: la cartella, la `RewriteBase`, le regole che negano `src/`,
`storage/` e il resto) e nella configurazione (`app.base_path`). Installarlo sotto un altro nome
si può, ma vanno cambiati a mano tutti e due: con il solo `TEC_DIR` diverso le regole di
protezione della conf non si applicherebbero.

La password dell'amministratore si sceglie in modo interattivo e **non viene scritta in nessun
file**: ne resta solo un hash Argon2id nel database.

```bash
php bin/console.php admin:password     # per cambiarla
```

### I dati di riferimento

Non sono nel repository: sono lavoro di altri, e l'AGPL copre il nostro codice, non ci
autorizza a ridistribuire il loro. Si scaricano a parte — tutto in `docs/FONTI.md`.

| cosa | da dove | peso | serve a |
|---|---|---|---|
| gazetteer | GeoNames (CC BY 4.0) | ~55 MB | cercare i luoghi di nascita |
| catalogo stellare | HYG (CC BY-SA 4.0) | ~32 MB | disegnare la volta celeste |
| costellazioni | Stellarium (GPL-2.0) | ~200 KB | le figure in cielo |
| geolocalizzazione IP | DB-IP Lite (CC BY 4.0) | ~89 MB | il registro accessi |

Il portale funziona anche senza: la ricerca dei luoghi resterà vuota e il cielo senza stelle,
ma calcoli e disegno della ruota non ne risentono.

---

## Console di servizio

```
php bin/console.php stato            configurazione, database, Swiss Ephemeris
php bin/console.php migra            applica le migrazioni pendenti
php bin/console.php migra:stato      elenca applicate e pendenti
php bin/console.php admin:password   crea o cambia la password dell'amministratore
php bin/console.php partizioni       aggiunge le partizioni mensili ad `accessi`
php bin/console.php privacy:purga    cancella accessi, eventi, sessioni oltre N giorni   [giorni]
php bin/console.php privacy:riserbo  toglie luoghi e date dalle righe vecchie del registro   [--esegui]
php bin/console.php informativa      confronta l'informativa col modello   [--applica]
php bin/console.php cache:purga      butta la cache del motore    [giorni, 0 = tutta]
php bin/console.php astro            stato del motore astronomico
php bin/console.php astro:prova      calcola una carta di prova   [AAAA-MM-GG HH:MM lat lon]

php bin/importa-luoghi.php           gazetteer GeoNames
php bin/importa-stelle.php           catalogo stellare e costellazioni
php bin/importa-geoip.php            geolocalizzazione degli indirizzi
php bin/importa-corpus.php           testi interpretativi (--sostituisci per riallineare)
php bin/importa-archivio.php         le voci dell'archivio  (--prova, --sostituisci, --ricalcola)
```

### La cache, e perché va tenuta d'occhio

La tabella `calcoli` fa due mestieri. I **permalink** sono l'unica copia di una carta — chi ne
perde l'indirizzo perde la carta — e non si buttano mai. Le righe di **cache** sono calcoli già
fatti, tenuti per non rifarli, e pesano una trentina di kilobyte l'una.

Finché la volta mostrava solo «adesso» la crescita aveva un tetto naturale. Da quando si può
chiedere il cielo di una data e di un luogo qualunque non ce l'ha più: trentamila richieste
fanno un gigabyte. Il portale se ne difende da solo — una scrittura su duecento butta ciò che
nessuno richiede da oltre trenta giorni — ma il pannello di manutenzione mostra i numeri, e
`cache:purga` fa pulizia subito. **In nessuno dei due casi i permalink vengono toccati.**

I calcoli del mondo — ingressi, lunazioni, eclissi, cicli — non sono carte e non vanno in
quella tabella: stanno in file JSON sotto `storage/cache/mondo`, uno per domanda, e non scadono
mai, perché il cielo di un anno passato non cambia. Cancellarli è sicuro: al primo accesso si
rifanno.

### La manutenzione che il portale fa da solo

Una richiesta su duecento, la telemetria fa un giro di manutenzione, protetto da un lucchetto del
database perché due processi non lo facciano insieme:

- **aggiunge le partizioni mensili** di `accessi` quando ne restano meno di tre mesi avanti — senza,
  dal gennaio dopo l'ultima partizione ogni riga finirebbe nella partizione di riserva;
- **purga il registro** di accessi, eventi e sessioni oltre `privacy.purga_accessi_giorni`, se
  l'impostazione è diversa da zero, cinquemila righe per tabella alla volta.

`partizioni` e `privacy:purga` fanno le stesse cose subito, da riga di comando. Il deploy rende
scrivibili dal web server i file che la riga di comando crea in `storage/` — il registro degli
errori del mese, la cache del mondo: nati con i permessi dell'utente, il web server non poteva
più scriverci, e gli errori si perdevano in silenzio.

### Le prove

Nessuna lascia traccia nel database: quelle che devono scriverci lo fanno dentro una transazione
che poi annullano.

```bash
bash tests/tutte.sh          # tutte, con il totale; esce con 1 se qualcosa non va
php tests/test_astro.php     # una sola
```

A ogni modifica di `main` e a ogni pull request le lancia anche GitHub (`.github/workflows/prove.yml`),
su un **Debian 13 vuoto**: PHP, MariaDB e Swiss Ephemeris dai pacchetti, le fonti scaricate, il
database creato e riempito da capo. È anche la prova che il portale si installa da zero. Lo stesso
ambiente si ha in casa, con Docker, in sei o sette minuti:

```bash
docker run --rm -v "$PWD":/origine:ro debian:trixie bash -c \
  'cp -r /origine /prova && cd /prova && bash tests/ambiente.sh && bash tests/tutte.sh'
```

Lì l'archivio geografico degli indirizzi resta vuoto (otto milioni di righe), e le poche prove che lo
interrogano si saltano: il totale è un po' più basso.

---

## Impianto

```
index.php            front controller unico
src/
  Core/              configurazione, database, instradamento, viste, CSP, migrazioni
  Astro/             il motore: catalogo, effemeridi via FFI, aspetti, dignità,
                     bilanci, configurazioni, sinastria, carte derivate
  Cielo/             precessione, coordinate orizzontali, costellazioni
  Grafica/           generatori SVG: ruota (singola e doppia), volta celeste, griglia
  Luogo/             gazetteer offline, normalizzazione dei nomi, fusi orari storici
  Corpus/            frammenti, composizione, preposizioni articolate, montaggio
  Controllers/       una classe per faccia del portale
  Admin/             pannello di regia
  Archivio/          le schede dell'archivio pubblico
  Mondo/             astrologia mondiale: capitali, eclissi, cicli, colpi sull'archivio
  Tarocchi/          il mazzo, l'estrazione del giorno, la lettura legata al tema
  Oraria/            la domanda oraria: argomenti e case, il giudizio di Lilly, le venti
                     facce, il ricordo della domanda ripetuta
  Support/           telemetria, manutenzione, impostazioni, Markdown, indirizzi di rete
views/               PHP puro, nessun templating
assets/              css, js, sprite dei glifi (disegnati, non Unicode), Leaflet
                     tarocchi/      le 78 carte Rider-Waite-Smith e le loro fonti
                     js/luoghi.js   completamento automatico, condiviso fra due pagine
                     js/cielo.js    volta navigabile + quadro «da dove e quando»
bin/                 console, worker delle effemeridi, importatori (luoghi, stelle,
                     GeoIP, corpus, archivio)
db/migrazioni/       SQL numerato, applicato una volta sola
db/semi/             il corpus interpretativo e le 273 voci dell'archivio, i frammenti del ritratto,
                     i 78 tarocchi
deploy/              bootstrap, installazione, conf Apache
docs/                DESIGN.md (il progetto per esteso), FONTI.md
tests/               606 prove di regressione in 22 file
```

---

## Le decisioni che spiegano il resto

### La volta si sfoglia senza tornare al server

Ingrandire il cielo non chiede niente a nessuno: il disegno è un SVG, e spostare il suo
`viewBox` mostra le stelle deboli e i nomi che erano già lì, alla risoluzione dello schermo
invece che a quella di un'immagine. Rotella, trascinamento, pizzico e tastiera fanno tutti la
stessa cosa — cambiano quattro numeri.

Il punto sotto il dito resta fermo mentre si ingrandisce, e il riquadro non si stacca mai dal
bordo del disegno. Questo secondo vincolo è meno ovvio del primo: senza, dopo tre gesti ci si
ritrova a guardare il vuoto senza capire dove sia finito il cielo.

Il tocco è trattato in due modi a seconda dello stato. Finché la volta è intera non c'è niente
da spostare, quindi il dito scorre la pagina; appena si ingrandisce, il comando passa al
riquadro. Bloccarlo sempre aprirebbe in mezzo allo schermo di un telefono una zona morta alta
trecento pixel.

### Ogni cielo ha un indirizzo

Luogo, data e ora stanno nella stringa di ricerca, non nella sessione. Ne discendono tre cose
che non sarebbero venute gratis altrimenti: un cielo si può salvare e mandare a qualcuno; i
salti nel tempo sono collegamenti veri, quindi funzionano anche con JavaScript spento e si
aprono in una scheda nuova; e la cache per impronta lavora anche qui, perché due persone che
chiedono lo stesso istante dallo stesso posto fanno un calcolo solo.

L'ora si legge **nel fuso del luogo osservato**, non in quello di chi guarda: le 22:30 a Tokyo
sono le 22:30 a Tokyo anche se stai guardando da Milano. È l'unica lettura sensata per una
carta del cielo, e per ottenerla il fuso si ricava dalle coordinate con la stessa catena
storica che usa il modulo di nascita.

### Il worker sa fare quattro cose in più

Oltre alla carta (`tema`), alle posizioni e ai ritorni, il worker delle effemeridi ha tre
operazioni per il mondo: `anno` (ingressi e lunazioni, per bisezione sullo scarto ridotto a
±180 gradi), `eclissi` (le funzioni `swe_sol_eclipse_when_glob`, `_where`, `_when_loc` e le
corrispondenti lunari, legate via FFI) e `cicli` (le posizioni dei cinque lenti ogni dieci
giorni per sei secoli, le congiunzioni affinate per bisezione, l'indice di Barbault).

### Il calcolo passa dalla riga di comando

PHP sotto Apache ha `ffi.enable=preload`, che blocca l'FFI a meno di modificare `php.ini` da
root. In **PHP CLI l'FFI è sempre attivo**, senza configurazione. Perciò il livello web invoca
`bin/effemeridi.php` con `proc_open` e gli parla in JSON. Niente modifiche a `php.ini`, niente
compilatore, niente demoni da tenere vivi. Il costo è un fork da qualche millisecondo, pagato
una volta per carta e poi mai più grazie alla cache per impronta.

### Il disegno esce dal server

La ruota del tema e la volta celeste sono **SVG generati in PHP**. Funzionano senza
JavaScript, si stampano nitidi a qualsiasi misura, si scaricano come file unico, entrano in un
PDF. Il JavaScript aggiunge comodità — evidenziazioni, mappa, completamento automatico — mai
contenuto.

### Il fuso orario storico

È la prima causa di temi natali sbagliati al mondo. Una nascita del 15 giugno 1943 a Milano
non è «UTC+1»: fra il 1916 e il 1920 e fra il 1940 e il 1948 l'ora legale italiana cambiava
regole quasi ogni anno, **dal 1949 al 1965 non esisteva affatto**, e prima del 1893 si andava
a ora locale media. Il portale non calcola niente a mano: interroga il `tzdata` di sistema, che
sa tutto questo, e riconosce i due casi all'anno in cui un'ora locale **non identifica un
istante** — quella ripetuta al ritorno dall'ora legale e quella saltata all'andata.

### L'ora ignota è un caso di prima classe

Buona parte dei visitatori non sa a che ora è nata. Il portale non rifiuta e non finge:
calcola una **carta solare** dichiarata, attenua visivamente tutto ciò che dipende dall'ora, e
mostra **l'arco percorso nelle ventiquattro ore** — «quel giorno la Luna è restata in Gemelli
comunque» è un'informazione vera e utile.

### Niente esce da questo server

La ricerca dei luoghi è offline su un gazetteer locale: mentre qualcuno digita il proprio
luogo di nascita non esce un carattere. La geolocalizzazione degli indirizzi è offline. Non ci
sono captcha di terzi, font remoti o strumenti di statistica esterni. L'unica origine remota
sono le tessere della mappa Esri, e solo nelle pagine che hanno una mappa: il modulo di nascita,
quello della sinastria e il cielo.

### I glifi sono disegnati

I caratteri Unicode ☉☽☿ vengono resi in modo incoerente da sistema a sistema — su qualche
dispositivo diventano emoji colorate, su altri mancano, e per gli asteroidi spesso non
esistono affatto. Lo sprite è disegnato e incorporato in pagina.

### Il corpus è a frammenti

Scrivere a mano tutte le voci interpretative sono migliaia di schede. Qui **ottantasei
frammenti** — dieci pianeti e i due angoli, dodici segni, dodici case, cinque aspetti, per due
registri —
compongono le 465 voci per registro che servono a leggere una carta qualunque: copertura
totale dal primo giorno, nessuna carta esce muta. Le voci scritte a mano scavalcano sempre il
composto, e il pannello dice quali conviene scrivere per prime.

Comporre in italiano non è concatenare stringhe: `Corpus\Lingua` contrae le preposizioni
articolate («in» + «il bisogno» → «nel bisogno») e lascia stare i nomi propri («a Mercurio»,
non «al Mercurio»). I due angoli sono frammenti anch'essi, così «il Sole congiunto
all'Ascendente» — il più forte degli aspetti di una carta — ha la sua frase.

I testi usano le lettere accentate (è, più, perché), non l'apostrofo della macchina da scrivere:
corpus, pagine e messaggi del portale sono stati riallineati, e una prova lo controlla.

---

## Privacy

Il portale tratta insieme **data-ora-luogo di nascita** e **indirizzi IP**. Chi lo mette online
è il titolare del trattamento. Il software offre, già pronti:

- **informativa** come pagina redazionale, richiamata sotto il modulo e sotto il guestbook. Il
  modello sta in `db/pagine/informativa.md` e si pubblica con `php bin/console.php informativa
  --applica`, che mette da parte il testo di prima. Durata del registro, forma degli indirizzi,
  titolare e contatto (`privacy.titolare`, `privacy.contatto`) si leggono dalla configurazione quando
  la pagina si apre, così il testo non può dire una cosa diversa da quella che il portale fa. Va
  riletta e adattata: per esempio, le copie di sicurezza descritte sono quelle del nostro server;
- **cancellazione autonoma** della propria carta dal permalink, senza account: si cancellano
  carta e dati di nascita, e l'indirizzo smette di funzionare per chiunque. I disegni scaricati
  non restano nelle cache condivise (`Cache-Control: private, no-store`);
- **un permalink per persona**: due persone con gli stessi dati di nascita condividono il
  calcolo, ma non l'indirizzo né il nome;
- **download** della ruota e della volta celeste come file SVG autonomi;
- **due cookie tecnici oltre alla sessione**: quello dei tarocchi, un numero a caso che serve
  solo a dare la stessa carta per tutto il giorno, e quello dell'ora della domanda, un giorno, con
  l'impronta della domanda (un HMAC: il testo non si ricava), l'istante e il luogo; l'informativa
  li dice tutti e due;
- **la domanda oraria non si conserva**: non va nel database, nei registri o nella sessione (il
  modulo sbagliato si ripresenta direttamente, senza il giro di redirect), e la carta di quel
  minuto si calcola senza entrare nella cache; la telemetria tiene solo argomento ed esito;
- **nessun dato di nascita nella telemetria**: gli eventi registrano che un calcolo, una ricerca
  di luogo o una sinastria sono avvenuti, non con quali dati; delle richieste alle API
  (`/api/fuso?data=…&ora=…`, `/api/luoghi?q=…`) il registro accessi tiene il percorso, non la
  domanda. Delle pagine che si aprono con luogo e data nell'indirizzo (`/cielo?luogo=…`) tiene i soli
  valori innocui, da un elenco (`Support\Riserbo`): degli altri resta il nome, `luogo=*`. Dal
  referente toglie tutta la domanda. `privacy:riserbo` applica la stessa regola alle righe vecchie;
- **purga programmata** del registro accessi, degli eventi e delle sessioni
  (`privacy.purga_accessi_giorni`), fatta dal portale stesso o con `privacy:purga`;
- **anonimizzazione** dell'IP (`privacy.anonimizza_ip`) nel registro accessi e nelle sessioni.
  Non tocca l'indirizzo dei messaggi del guestbook né quello dei tentativi di accesso alla regia:
  servono alla moderazione e al blocco dei tentativi, e l'informativa lo dice.

Nel modello di configurazione purga e anonimizzazione sono **disattivate**: la scelta è di chi
installa.

I permalink portano `X-Robots-Tag: noindex`. Un tema natale con nome e cognome indicizzato dai
motori di ricerca sarebbe un problema serio, ed è escluso per costruzione. Fanno eccezione solo
le carte dell'archivio pubblicate, che sono fatte per essere trovate, e che un visitatore non
può cancellare.

**La regia può consultare tutte le carte salvate** — nome, data, ora e luogo — dal pannello
(`/admin/carte`, con ricerca e filtro fra carte dei visitatori e d'archivio). Il modello
dell'informativa e il modulo di calcolo lo dicono; chi installa il portale deve tenerlo scritto
nella propria. Le carte dei visitatori non finiscono mai nell'archivio da sole: ci va solo ciò
che la regia ha calcolato e documentato.

I dati della seconda persona in una sinastria **non vengono salvati come carta** e il suo nome
non viene registrato: il calcolo resta nella cache del motore, senza nome, e se nessuno lo
richiede si cancella dopo trenta giorni.

### Le anteprime dei collegamenti

Incollato in una chat o su un social, un indirizzo del portale mostra titolo, due righe e
un'immagine (Open Graph, `Support\Anteprima`), diversa per il tema, il cielo, il mondo e i tarocchi.
**La carta di un visitatore ha un'anteprima generica**, senza nome né data: chi riceve il
collegamento, e il servizio che prepara l'anteprima, non leggono di chi è prima di aprirlo.

| | |
|---|---|
| ![Anteprima della pagina iniziale](assets/anteprime/tema.jpg) | ![Anteprima del cielo](assets/anteprime/cielo.jpg) |
| ![Anteprima del mondo](assets/anteprime/mondo.jpg) | ![Anteprima dei tarocchi](assets/anteprime/tarocchi.jpg) |

---

## Leggibilità

Le due vesti, notte e pergamena, rispettano il livello AA delle WCAG 2.1: almeno 4,5 a 1 per il
testo, 3 a 1 per linee e segni. I colori di aspetti ed elementi hanno due versioni, una per le linee
e una, `-testo`, per le scritte. `tests/test_contrasto.php` legge i colori dal foglio di stile e
rifà i conti. Fanno eccezione i nomi delle stelle nella volta, che di giorno e al crepuscolo
sbiadiscono apposta, come le stelle.

---

## Sicurezza

- **CSP con nonce** dal primo giorno: nessuno stile inline, nessun `onclick`, nessuno script
  incorporato.
- **Argon2id** per la password dell'amministratore, con blocco dopo cinque tentativi falliti
  per indirizzo (per IPv6, per rete /64). Il tentativo si conta *prima* di verificarlo, il nome
  utente deve coincidere byte per byte (non solo per la collation del database), e un nome che
  non esiste costa esattamente quanto uno che esiste: il cronometro non dice quali nomi sono validi.
- **Freni per indirizzo** sul motore di calcolo (40 processi al minuto), sulle carte salvate
  (40 all'ora: un permalink non si cancella da solo, e una carta già in cache non passa dal freno
  del motore) e sull'API dei luoghi (120 richieste al minuto), contati nel database e non nella
  sessione — che il cliente può semplicemente non mandare.
- Le risposte che una cache condivisa può conservare **non portano il cookie di sessione**, e gli
  SVG serviti da soli ricevono una CSP da immagine, senza script.
- **CSRF** su ogni modulo, **prepared statement** su ogni query.
- Il Markdown delle pagine redazionali **scappa il testo prima di qualunque trasformazione**:
  l'HTML non passa, i collegamenti `javascript:` e `//altrosito` vengono neutralizzati, e quelli
  interni ricevono la radice del portale.
- Il guestbook si difende con campo esca, cronometro minimo (un modulo mai aperto non passa),
  tetto orario per cliente (per IPv6, per rete /64), parole vietate e blocchi — **senza captcha
  di terzi**. Il voto di attinenza si aggancia solo alla carta che la sessione ha appena
  guardato. I blocchi accettano solo indirizzi e maschere possibili.
- Le **pagine del mondo** rifiutano istanti fuori dalle effemeridi, e un parametro deforme —
  anche una lista al posto di un testo — non arriva mai al codice: `Request::query()` restituisce
  solo testo. Un giro di prova passa valori deformi a tutte le 38 pagine senza un avviso.
- Le API rispondono sempre un JSON valido, anche a un testo che non è UTF-8.
- `src/`, `db/`, `bin/`, `config/`, `deploy/`, `views/`, `storage/`, `docs/` e `fonti/` sono
  negati dal web dalla conf Apache, e nella radice del portale l'unico `.php` eseguibile è
  `index.php`. Le regole valgono **solo** per il portale: una conf che porta il nome di
  un'applicazione non deve decidere per le altre ospitate sullo stesso server.

---

## Riconoscimenti

- **Swiss Ephemeris** — Astrodienst AG, AGPL-3.0 / commerciale
- **GeoNames** — CC BY 4.0
- **HYG Database** — David Nash / astronexus, CC BY-SA 4.0
- **Stellarium** — GPL-2.0, per le figure delle costellazioni
- **DB-IP Lite** — CC BY 4.0
- **Leaflet** — BSD-2-Clause · tessere **Esri**
- **Dati dell'archivio** — ogni scheda cita la propria fonte: per le persone le raccolte di
  dati di nascita pubblicate da Astrotheme (Rodden, Gauquelin e altri collezionisti), per eventi e
  fondazioni INGV, USGS, NASA, la Commissione sull'11 settembre, le cronache d'epoca, e Nicholas
  Campion (*The Book of World Horoscopes*) per le carte di fondazione più note
- **Tarocchi** — il mazzo Rider-Waite-Smith (1909), Arthur Edward Waite e Pamela Colman Smith,
  pubblico dominio, scansioni da Wikimedia Commons (elenco in `assets/tarocchi/FONTI.md`); i
  significati si rifanno a *The Pictorial Key to the Tarot* (1911)
- **Astrologia mondiale** — le corrispondenze di Baigent, Campion e Harvey, *Mundane Astrology*
  (1984); l'indice ciclico e la lettura dei cicli di André Barbault, *Les astres et l'histoire*
  (1967)
