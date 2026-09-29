<?php

declare(strict_types=1);

/**
 * Tema e Cielo — i frammenti del ritratto.
 *
 * Il ritratto è la sintesi discorsiva della carta natale, come la scriverebbe
 * un astrologo esperto: temperamento, carattere, modo di stare al mondo. Il
 * codice (src/Corpus/Ritratto.php) sceglie i pezzi in base ai fatti della
 * carta — bilancio degli elementi e delle modalità, elementi di Sole e Luna,
 * segno dell'Ascendente, pianeta dominante, figura, emisferi, configurazioni,
 * elementi di Venere, Marte e Medio Cielo — e li monta in sequenza, ciascuno
 * sotto un breve titolo generato e spesso preceduto dai fatti che lo motivano
 * («Sole in Pesci, Luna in Sagittario.»). Per questo i testi non ripetono i
 * segni, tranne quelli dell'Ascendente, e non nominano il pianeta dominante
 * se non per dirne il tono.
 *
 * Una voce sola, registro «moderno». Le regole di scrittura, da rispettare in
 * ogni aggiunta perché il ritratto vale per chiunque, vivo o morto, famoso o
 * no, di qualunque genere:
 *
 *   - mai il «tu», mai «lui» o «lei», mai aggettivi che si accordino con il
 *     genere della persona: si scrive di «questa persona», «una natura»,
 *     «un temperamento», oppure in forma impersonale;
 *   - presente senza tempo (niente «oggi», niente «nella tua vita»);
 *   - tono umano e prudente: forze e ombre insieme, «tende a», «spesso»,
 *     «è probabile»; nessuna previsione su salute, denaro, cause o legami;
 *   - un paragrafo autonomo per voce, 45-90 parole, niente elenchi;
 *   - nelle configurazioni un solo segnaposto, dove il codice inserisce
 *     l'elenco dei pianeti («Sole, Mercurio e Venere»): nessun altro simbolo
 *     di percentuale in tutto il file, perché i corpi passano da sprintf.
 */

return [

// ═══════════════════════════════════════════════════════════════════════════
// IL TEMPERAMENTO — l'elemento che prevale, letto con gli umori classici
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_temperamento', 'collerico', 'moderno', 'Temperamento collerico',
 'Il fuoco prevale, e con esso quello che la dottrina degli umori chiamava temperamento '
 . 'collerico: una natura calda, pronta, che si accende in fretta e tende a trasformare '
 . 'ogni idea in un gesto. C\'è slancio, coraggio, un bisogno quasi fisico di muoversi e di '
 . 'vedere risultati. L\'ombra è l\'impazienza: la collera divampa e si spegne altrettanto '
 . 'presto, e la noia arriva quando le cose chiedono lentezza. Imparare ad aspettare, per '
 . 'questo temperamento, è spesso la conquista più difficile e più preziosa.',
 8, 'ritratto temperamento fuoco collerico'],
['ritratto_temperamento', 'sanguigno', 'moderno', 'Temperamento sanguigno',
 'Prevale l\'aria, e la tradizione parlerebbe di temperamento sanguigno: una natura '
 . 'socievole, curiosa, leggera nel senso migliore del termine. Le idee circolano veloci, '
 . 'le persone attraggono, lo scambio di parole è quasi un nutrimento. È un temperamento '
 . 'che si adatta con facilità e raramente serba rancore; il rovescio è una certa '
 . 'dispersione, la tendenza a sfiorare molte cose senza fermarsi su nessuna e a ragionare '
 . 'sui sentimenti invece di sentirli fino in fondo.',
 8, 'ritratto temperamento aria sanguigno'],
['ritratto_temperamento', 'melanconico', 'moderno', 'Temperamento melanconico',
 'Con la terra in primo piano si delinea il temperamento che gli antichi chiamavano '
 . 'melanconico, da intendere senza il peso moderno della parola: una natura riflessiva, '
 . 'concreta, che misura prima di muoversi. C\'è pazienza, senso del limite, fiducia in ciò '
 . 'che si tocca e si costruisce nel tempo. L\'ombra sta nella prudenza che diventa '
 . 'diffidenza, nella tendenza a prevedere il peggio e a trattenere ciò che si prova; la '
 . 'forza, in una tenacia che raramente abbandona un lavoro a metà.',
 8, 'ritratto temperamento terra melanconico'],
['ritratto_temperamento', 'flemmatico', 'moderno', 'Temperamento flemmatico',
 'L\'acqua domina, e la teoria degli umori direbbe temperamento flemmatico. Ma dietro la '
 . 'calma apparente scorre una vita emotiva profonda: una natura ricettiva, che assorbe '
 . 'gli stati d\'animo altrui e tende a rispondere più con l\'intuito che con il '
 . 'ragionamento. C\'è capacità di ascolto, di cura, di comprensione silenziosa. Il rischio '
 . 'è lasciarsi trascinare dalle maree interiori o chiudersi per proteggersi; il dono, una '
 . 'sensibilità che coglie ciò che gli altri non dicono.',
 8, 'ritratto temperamento acqua flemmatico'],
['ritratto_temperamento', 'misto', 'moderno', 'Temperamento misto',
 'Nessun elemento prevale in modo netto, e il temperamento non si lascia ridurre a una '
 . 'sola delle quattro famiglie classiche. È probabile che coesistano registri diversi: '
 . 'momenti di slancio e momenti di riflessione, bisogno di concretezza e bisogno di '
 . 'sogno, a seconda delle circostanze. Questa varietà è una ricchezza, perché offre più '
 . 'strumenti per rispondere alla vita; può anche rendere meno immediato riconoscere il '
 . 'proprio centro, che tende a rivelarsi con gli anni più che a imporsi fin dall\'inizio.',
 8, 'ritratto temperamento misto equilibrio'],

// ═══════════════════════════════════════════════════════════════════════════
// LA MANCANZA — l'elemento quasi assente
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_mancanza', 'fuoco', 'moderno', 'Poco fuoco',
 'Quando il fuoco è quasi assente, si avverte spesso una fatica ad accendersi: '
 . 'l\'entusiasmo non nasce spontaneo, le decisioni chiedono tempo, e lanciarsi senza '
 . 'garanzie può sembrare un\'imprudenza. Non è mancanza di coraggio, piuttosto di '
 . 'combustibile immediato. Capita che questa natura cerchi il calore negli altri, '
 . 'legandosi a persone vivaci e intraprendenti, oppure che lo coltivi con disciplina, '
 . 'scoprendo una fiducia costruita piano piano, e per questo più solida.',
 8, 'ritratto mancanza fuoco'],
['ritratto_mancanza', 'terra', 'moderno', 'Poca terra',
 'Con pochissima terra nella carta, il rapporto con la materia e con i tempi lunghi '
 . 'tende a essere incerto: orari, abitudini e faccende pratiche possono sembrare un '
 . 'territorio estraneo, o semplicemente noioso. Le idee e le emozioni abbondano, ma '
 . 'faticano a prendere forma. Spesso questa mancanza spinge a cercare accanto a sé '
 . 'persone concrete e affidabili, oppure a darsi regole esterne che facciano da argine; '
 . 'quando il senso pratico viene conquistato, diventa uno strumento usato con particolare '
 . 'consapevolezza.',
 8, 'ritratto mancanza terra'],
['ritratto_mancanza', 'aria', 'moderno', 'Poca aria',
 'Quando l\'aria scarseggia, manca un po\' di distanza: le esperienze vengono vissute '
 . 'direttamente, con il corpo o con il cuore, e non è sempre facile tradurle in parole o '
 . 'guardarle da fuori. Può esserci una certa difficoltà a spiegarsi, o una diffidenza '
 . 'verso le teorie e le conversazioni che non portano a nulla. Spesso questa natura trova '
 . 'negli altri l\'interlocutore che mette ordine nei pensieri, e scopre nello studio o '
 . 'nella scrittura un modo per costruirsi la prospettiva che non le viene spontanea.',
 8, 'ritratto mancanza aria'],
['ritratto_mancanza', 'acqua', 'moderno', 'Poca acqua',
 'Con pochissima acqua, il mondo emotivo tende a restare in secondo piano, o almeno a '
 . 'non mostrarsi. Non significa assenza di sentimenti, ma una certa difficoltà a '
 . 'riconoscerli nel momento in cui nascono e a lasciarli scorrere; talvolta affiorano '
 . 'all\'improvviso, con un\'intensità che sorprende. Può succedere che questa persona '
 . 'cerchi negli affetti qualcuno più capace di sentire, o che impari a coltivare '
 . 'l\'empatia per via di osservazione, arrivando a una comprensione degli altri meno '
 . 'istintiva ma non meno reale.',
 8, 'ritratto mancanza acqua'],

// ═══════════════════════════════════════════════════════════════════════════
// LA MODALITÀ — il modo prevalente di agire
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_modalita', 'cardinale', 'moderno', 'Prevalenza cardinale',
 'Prevalgono i segni cardinali, quelli che nella ruota dell\'anno aprono le stagioni: il '
 . 'modo di agire è quello di chi avvia, propone, prende l\'iniziativa. È probabile che '
 . 'questa persona si trovi a proprio agio all\'inizio delle cose, quando c\'è da scegliere '
 . 'una direzione e mettere in movimento gli altri. L\'energia si concentra sul primo '
 . 'passo; la parte più impegnativa può essere il seguito, la cura quotidiana di ciò che '
 . 'si è messo in moto.',
 8, 'ritratto modalita cardinale iniziativa'],
['ritratto_modalita', 'fisso', 'moderno', 'Prevalenza fissa',
 'La maggioranza dei pianeti occupa segni fissi, quelli che stanno al cuore delle '
 . 'stagioni. Il modo di agire è la tenuta: costanza, lealtà verso ciò che si è scelto, '
 . 'capacità di portare avanti un impegno quando l\'entusiasmo iniziale si è spento. È un '
 . 'temperamento su cui si può contare, che accumula forza con il tempo. Il rovescio è la '
 . 'resistenza al cambiamento: abitudini, opinioni e legami tendono a durare anche quando '
 . 'sarebbe il caso di lasciarli andare.',
 8, 'ritratto modalita fisso costanza'],
['ritratto_modalita', 'mobile', 'moderno', 'Prevalenza mobile',
 'Dominano i segni mobili, che chiudono le stagioni e preparano il passaggio alla '
 . 'successiva. Ne deriva un modo di agire fatto di adattamento: flessibilità, prontezza '
 . 'nel cambiare piano, curiosità per le alternative. Questa natura tende a muoversi bene '
 . 'nelle situazioni fluide e a fare da ponte fra persone e punti di vista diversi. '
 . 'L\'ombra è la dispersione, la difficoltà a scegliere una volta per tutte e a difendere '
 . 'una posizione quando le circostanze si fanno rigide.',
 8, 'ritratto modalita mobile adattamento'],

// ═══════════════════════════════════════════════════════════════════════════
// SOLE E LUNA — il dialogo fra volontà e bisogni (elementi in ordine alfabetico)
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_sole_luna', 'acqua.acqua', 'moderno', 'Luminari d\'acqua',
 'I due luminari parlano la stessa lingua, quella dell\'acqua: ciò che si vuole e ciò di '
 . 'cui si ha bisogno nascono dalla stessa sorgente emotiva. Ne viene una grande coerenza '
 . 'interiore e una sensibilità raddoppiata, capace di empatia profonda e di intuizioni '
 . 'sottili. Il rischio è che manchi un contrappeso: gli umori possono farsi totalizzanti, '
 . 'e le decisioni dipendere troppo dal clima del momento. Serve, spesso, un argine '
 . 'esterno che dia forma a tanta profondità.',
 8, 'ritratto sole luna acqua coerenza'],
['ritratto_sole_luna', 'acqua.aria', 'moderno', 'Acqua e aria',
 'Fra i due luminari corre una distanza di linguaggio: da una parte il bisogno di '
 . 'sentire, di legarsi, di proteggere; dall\'altra quello di capire, di comunicare, di '
 . 'mantenere una certa libertà di movimento. Può nascerne un dialogo interiore faticoso, '
 . 'in cui la testa commenta ciò che il cuore prova e il cuore diffida di ciò che la testa '
 . 'conclude. Integrare le due voci richiede tempo, ma insegna a dare parole alle '
 . 'emozioni, cosa rara e preziosa.',
 8, 'ritratto sole luna acqua aria tensione'],
['ritratto_sole_luna', 'acqua.fuoco', 'moderno', 'Acqua e fuoco',
 'Il fuoco e l\'acqua sono gli elementi più difficili da mettere d\'accordo, e qui toccano '
 . 'entrambi i luminari. Da un lato c\'è slancio, desiderio di affermarsi e di agire; '
 . 'dall\'altro un bisogno di intimità, di protezione, di ascolto degli stati d\'animo. È '
 . 'probabile che questa persona oscilli fra audacia e ritiro, fra entusiasmo ed '
 . 'emotività, talvolta senza capire quale delle due voci stia parlando. Quando la '
 . 'tensione trova un equilibrio, ne esce una passione calda e insieme profonda.',
 8, 'ritratto sole luna acqua fuoco tensione'],
['ritratto_sole_luna', 'acqua.terra', 'moderno', 'Acqua e terra',
 'Terra e acqua sono elementi affini, e qui i due luminari collaborano: la sensibilità '
 . 'trova un contenitore, il senso pratico viene nutrito dall\'intuito. Si delinea una '
 . 'natura protettiva, legata alle persone e alle cose che durano, capace di trasformare i '
 . 'sentimenti in cura concreta. La cooperazione è così naturale che può diventare '
 . 'prudenza eccessiva: il bisogno di sicurezza tende a prevalere sul gusto del rischio, e '
 . 'cambiare strada costa più fatica del previsto.',
 8, 'ritratto sole luna acqua terra cooperazione'],
['ritratto_sole_luna', 'aria.aria', 'moderno', 'Luminari d\'aria',
 'Entrambi i luminari cadono in segni d\'aria, e volontà e bisogni parlano lo stesso '
 . 'idioma mentale. C\'è coerenza fra ciò che si pensa e ciò che si desidera: il nutrimento '
 . 'emotivo passa attraverso lo scambio, le idee, le relazioni, la libertà di movimento. '
 . 'Ne viene una natura lucida, socievole, spesso brillante. L\'ombra è una certa distanza '
 . 'dal proprio mondo emotivo, che rischia di essere analizzato più che vissuto; i '
 . 'sentimenti chiedono, a volte, di essere ascoltati senza spiegazioni.',
 8, 'ritratto sole luna aria coerenza'],
['ritratto_sole_luna', 'aria.fuoco', 'moderno', 'Aria e fuoco',
 'Fuoco e aria si alimentano a vicenda, e fra i due luminari c\'è intesa: le idee '
 . 'accendono l\'entusiasmo, l\'entusiasmo trova parole per esprimersi. Si delinea un '
 . 'temperamento vivace, espansivo, orientato al futuro e agli altri, con una naturale '
 . 'capacità di trascinare. Tanta armonia può tuttavia rendere impazienti verso ciò che è '
 . 'lento, pesante o doloroso; la vita emotiva più profonda e le questioni pratiche '
 . 'rischiano di essere rimandate finché non si fanno sentire.',
 8, 'ritratto sole luna aria fuoco cooperazione'],
['ritratto_sole_luna', 'aria.terra', 'moderno', 'Aria e terra',
 'Fra i due luminari si apre una tensione sottile: una parte cerca concretezza, '
 . 'stabilità, risultati tangibili; l\'altra ha bisogno di idee, di scambi, di spazio per '
 . 'cambiare opinione. Può sembrare che la mente corra dove i piedi non vogliono andare, o '
 . 'che la prudenza freni ciò che la curiosità vorrebbe tentare. Quando le due voci si '
 . 'integrano, però, nasce una combinazione efficace: pensieri che diventano progetti, e '
 . 'progetti che restano aperti al confronto.',
 8, 'ritratto sole luna aria terra tensione'],
['ritratto_sole_luna', 'fuoco.fuoco', 'moderno', 'Luminari di fuoco',
 'Entrambi i luminari ardono nello stesso elemento, e la coerenza è evidente: ciò che si '
 . 'vuole e ciò di cui si ha bisogno coincidono nel desiderio di vivere con intensità, di '
 . 'creare, di lasciare un segno. È una natura generosa, diretta, spesso luminosa, che '
 . 'contagia con la sua energia. Senza contrappesi, però, il fuoco raddoppiato può '
 . 'bruciare in fretta: l\'impazienza, l\'orgoglio e la fatica a fermarsi sono il prezzo di '
 . 'tanto calore, e la riflessione diventa una disciplina da conquistare.',
 8, 'ritratto sole luna fuoco coerenza'],
['ritratto_sole_luna', 'fuoco.terra', 'moderno', 'Fuoco e terra',
 'Fuoco e terra seguono ritmi diversi, e i due luminari ne portano il segno: uno spinge '
 . 'all\'azione immediata, al rischio, all\'entusiasmo; l\'altro chiede misura, sicurezza, '
 . 'tempi lunghi. La tensione può farsi sentire come un\'alternanza di accelerazioni e '
 . 'frenate, o come un\'insofferenza verso la propria stessa prudenza. Integrata, questa '
 . 'combinazione diventa una rara capacità di realizzare: l\'ispirazione trova un terreno '
 . 'su cui costruire, e la concretezza non perde il gusto dell\'impresa.',
 8, 'ritratto sole luna fuoco terra tensione'],
['ritratto_sole_luna', 'terra.terra', 'moderno', 'Luminari di terra',
 'I due luminari condividono l\'elemento terra: identità e bisogni emotivi poggiano sulle '
 . 'stesse fondamenta. È probabile una natura coerente, affidabile, che trova sicurezza in '
 . 'ciò che è tangibile, nelle abitudini, nel lavoro fatto bene e nei legami duraturi. La '
 . 'coerenza è una forza, ma può irrigidirsi: cambiare è faticoso, l\'imprevisto disturba, '
 . 'e il lato più fantasioso della vita rischia di essere considerato superfluo, anche '
 . 'quando porterebbe respiro.',
 8, 'ritratto sole luna terra coerenza'],

// ═══════════════════════════════════════════════════════════════════════════
// L'ASCENDENTE — come ci si presenta al mondo
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_ascendente', 'ariete', 'moderno', 'Ascendente Ariete',
 'Con l\'Ascendente in Ariete la prima impressione è di energia diretta: un modo di '
 . 'presentarsi franco, rapido, a volte brusco, che va incontro alle situazioni invece di '
 . 'aspettarle. Questa persona tende ad arrivare per prima, a dire ciò che pensa, a '
 . 'reagire d\'istinto. C\'è qualcosa di giovanile e combattivo nel suo stile, che ispira '
 . 'fiducia e talvolta mette soggezione. Il confronto non spaventa; la pazienza, al '
 . 'contrario, va imparata strada facendo.',
 8, 'ritratto ascendente ariete'],
['ritratto_ascendente', 'toro', 'moderno', 'Ascendente Toro',
 'L\'Ascendente in Toro dà una presenza calma e solida, che si avverte prima ancora delle '
 . 'parole. Il modo di accostarsi al mondo è lento, sensoriale, attento al benessere, alla '
 . 'bellezza delle cose e alla loro durata. Chi incontra questa persona ha spesso '
 . 'l\'impressione di qualcosa di rassicurante, di una pace difficile da turbare. Dietro la '
 . 'dolcezza c\'è però una fermezza notevole: le opinioni, una volta prese, tendono a '
 . 'restare.',
 8, 'ritratto ascendente toro'],
['ritratto_ascendente', 'gemelli', 'moderno', 'Ascendente Gemelli',
 'Con l\'Ascendente in Gemelli ci si presenta attraverso la parola e la curiosità: una '
 . 'vivacità che si nota subito, domande, battute, un\'attenzione mobile che passa da un '
 . 'argomento all\'altro. La prima impressione è di leggerezza e di giovinezza, qualunque '
 . 'sia l\'età. Questo stile apre molte porte e rende facile il contatto; può anche dare '
 . 'l\'idea di una certa inafferrabilità, come se la parte più profonda restasse sempre un '
 . 'passo più in là.',
 8, 'ritratto ascendente gemelli'],
['ritratto_ascendente', 'cancro', 'moderno', 'Ascendente Cancro',
 'L\'Ascendente in Cancro dà un approccio al mondo prudente e sensibile: prima di '
 . 'aprirsi, si sonda il terreno. La prima impressione è spesso di gentilezza, di '
 . 'riservatezza, di una disponibilità alla cura che mette gli altri a proprio agio. Sotto '
 . 'la superficie protettiva gli umori cambiano con facilità, e l\'ambiente conta molto. '
 . 'Una volta conquistata la fiducia, emerge un calore familiare, accogliente, che ricorda '
 . 'e protegge.',
 8, 'ritratto ascendente cancro'],
['ritratto_ascendente', 'leone', 'moderno', 'Ascendente Leone',
 'Con l\'Ascendente in Leone la presenza si fa notare: c\'è un portamento, una teatralità '
 . 'naturale, un calore che riempie la stanza. Il modo di affacciarsi al mondo è generoso '
 . 'e fiero, e chiede, più o meno apertamente, di essere riconosciuto. Questa persona '
 . 'tende a prendere il centro della scena anche senza volerlo, e a proteggere chi le sta '
 . 'intorno. L\'ombra è la sensibilità alle ferite dell\'orgoglio; la luce, una dignità che '
 . 'incoraggia anche gli altri.',
 8, 'ritratto ascendente leone'],
['ritratto_ascendente', 'vergine', 'moderno', 'Ascendente Vergine',
 'L\'Ascendente in Vergine dà una prima impressione di misura e di attenzione: uno '
 . 'sguardo che osserva i dettagli, un modo di fare sobrio, spesso ironico, poco incline '
 . 'all\'esibizione. Il mondo viene avvicinato con metodo, cercando di capire come '
 . 'funzionano le cose e dove possono migliorare. C\'è una disponibilità a rendersi utili e '
 . 'una modestia che a volte nasconde competenze notevoli. Il rovescio è una vena critica, '
 . 'rivolta agli altri e, più spesso, verso di sé.',
 8, 'ritratto ascendente vergine'],
['ritratto_ascendente', 'bilancia', 'moderno', 'Ascendente Bilancia',
 'Con l\'Ascendente in Bilancia ci si presenta con grazia e diplomazia: gentilezza nei '
 . 'modi, attenzione all\'estetica, un\'istintiva ricerca dell\'armonia nelle relazioni. La '
 . 'prima impressione è piacevole, conciliante, spesso elegante. Il mondo viene affrontato '
 . 'attraverso l\'altro, cercando l\'accordo e il punto di vista equo. Questa disponibilità '
 . 'può tuttavia tradursi in indecisione o nella fatica di dire di no, perché il conflitto '
 . 'aperto tende a essere evitato finché possibile.',
 8, 'ritratto ascendente bilancia'],
['ritratto_ascendente', 'scorpione', 'moderno', 'Ascendente Scorpione',
 'L\'Ascendente in Scorpione dà una presenza intensa e riservata: uno sguardo che sembra '
 . 'leggere oltre le apparenze, un modo di fare controllato, che lascia trapelare poco. La '
 . 'prima impressione può essere di fascino o di diffidenza, raramente di indifferenza. Il '
 . 'mondo viene avvicinato con cautela, sondando le intenzioni altrui prima di esporsi. '
 . 'Dietro la difesa c\'è una profondità emotiva notevole e una capacità di rinascita che '
 . 'emerge proprio nei momenti di crisi.',
 8, 'ritratto ascendente scorpione'],
['ritratto_ascendente', 'sagittario', 'moderno', 'Ascendente Sagittario',
 'Con l\'Ascendente in Sagittario il modo di presentarsi è aperto, cordiale, spesso '
 . 'entusiasta: si va incontro agli altri con fiducia e con un certo senso dell\'avventura. '
 . 'La prima impressione è di ottimismo e di franchezza, a volte disarmante. C\'è un '
 . 'bisogno di spazio, di orizzonti larghi, di un significato che dia senso alle '
 . 'esperienze. Il rovescio è l\'insofferenza verso i limiti e una schiettezza che, nella '
 . 'fretta di dire il vero, dimentica talvolta il tatto.',
 8, 'ritratto ascendente sagittario'],
['ritratto_ascendente', 'capricorno', 'moderno', 'Ascendente Capricorno',
 'L\'Ascendente in Capricorno dà una prima impressione di serietà e di controllo: un modo '
 . 'di porsi composto, riservato, che ispira rispetto più che confidenza immediata. Il '
 . 'mondo viene affrontato con prudenza e senso della responsabilità, come un terreno in '
 . 'salita da percorrere un passo alla volta. Spesso questa persona sembra più matura '
 . 'della sua età in giovinezza, e più libera con gli anni. Sotto la compostezza si '
 . 'scopre, con il tempo, un umorismo asciutto.',
 8, 'ritratto ascendente capricorno'],
['ritratto_ascendente', 'acquario', 'moderno', 'Ascendente Acquario',
 'Con l\'Ascendente in Acquario la prima impressione è di originalità: un modo di '
 . 'presentarsi amichevole ma un po\' distaccato, con idee proprie e poca voglia di '
 . 'conformarsi. Il mondo viene avvicinato con curiosità intellettuale e con un senso '
 . 'spiccato dell\'uguaglianza fra le persone. Questa persona tende a stare bene nei gruppi '
 . 'pur conservando un margine di indipendenza. Può sorprendere, o spiazzare, con scelte '
 . 'che seguono una logica tutta sua.',
 8, 'ritratto ascendente acquario'],
['ritratto_ascendente', 'pesci', 'moderno', 'Ascendente Pesci',
 'L\'Ascendente in Pesci dà una presenza morbida e sfuggente: un modo di porsi gentile, '
 . 'ricettivo, che sembra adattarsi all\'atmosfera di chi si ha davanti. La prima '
 . 'impressione è spesso di dolcezza, di sogno, talvolta di una certa vaghezza. Il mondo '
 . 'viene avvicinato attraverso l\'intuito e la sensibilità, più che con strategie precise. '
 . 'Questa porosità è una fonte di empatia e di accoglienza, ma chiede di imparare a '
 . 'distinguere le proprie emozioni da quelle assorbite dagli altri.',
 8, 'ritratto ascendente pesci'],

// ═══════════════════════════════════════════════════════════════════════════
// IL PIANETA DOMINANTE — chi dà il tono alla carta
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_dominante', 'sole', 'moderno', 'Sole dominante',
 'Quando è il Sole a dare il tono alla carta, la personalità si organizza attorno a un '
 . 'centro forte: il bisogno di esprimere la propria identità e di dare alla vita una '
 . 'direzione riconoscibile. C\'è spesso una presenza luminosa, una volontà che tende a '
 . 'imporsi con naturalezza e un senso della dignità personale molto vivo. La tradizione '
 . 'vi leggerebbe un\'attitudine al comando o alla creazione; l\'ombra è l\'orgoglio, la '
 . 'fatica ad accettare di non stare al centro.',
 8, 'ritratto dominante sole'],
['ritratto_dominante', 'luna', 'moderno', 'Luna dominante',
 'Con la Luna dominante, la personalità prende il colore della sensibilità e della '
 . 'memoria. Le emozioni, i ricordi, il bisogno di appartenenza e di protezione pesano più '
 . 'delle ambizioni astratte, e l\'umore tende a seguire cicli e maree. È probabile una '
 . 'natura ricettiva, capace di cogliere l\'atmosfera di un luogo e di prendersi cura degli '
 . 'altri. Il rovescio è la vulnerabilità ai cambiamenti dell\'ambiente e una certa '
 . 'difficoltà a separare il presente dal passato.',
 8, 'ritratto dominante luna'],
['ritratto_dominante', 'mercurio', 'moderno', 'Mercurio dominante',
 'Quando Mercurio dà il tono alla carta, tutto passa per la mente e per la parola. La '
 . 'personalità si esprime attraverso la curiosità, lo scambio, la capacità di collegare '
 . 'cose lontane e di tradurle in linguaggio. È una natura vivace, spesso ironica, che '
 . 'impara in fretta e ha bisogno di stimoli continui. L\'ombra, per la tradizione, è '
 . 'l\'irrequietezza: il rischio di disperdersi fra troppi interessi o di ragionare su '
 . 'tutto, anche su ciò che andrebbe semplicemente vissuto.',
 8, 'ritratto dominante mercurio'],
['ritratto_dominante', 'venere', 'moderno', 'Venere dominante',
 'Con Venere dominante, la personalità si colora di grazia e di desiderio di armonia. '
 . 'Contano la bellezza, i rapporti, il piacere delle cose ben fatte; c\'è una capacità '
 . 'spontanea di attrarre e di mettere d\'accordo le persone. Spesso si sviluppa un gusto '
 . 'estetico spiccato, che può orientarsi verso le arti o semplicemente verso l\'arte di '
 . 'vivere. Il rovescio è la tendenza a evitare il conflitto a ogni costo e a cercare '
 . 'nell\'approvazione altrui una conferma del proprio valore.',
 8, 'ritratto dominante venere'],
['ritratto_dominante', 'marte', 'moderno', 'Marte dominante',
 'Quando Marte dà il tono alla carta, la personalità è fatta di energia, iniziativa, '
 . 'desiderio di misurarsi. C\'è una spinta ad agire, a conquistare, a difendere ciò che '
 . 'conta, e una schiettezza che non ama i giri di parole. Questo temperamento tende a '
 . 'dare il meglio di sé davanti agli ostacoli, quando c\'è qualcosa da affrontare. L\'ombra '
 . 'è l\'aggressività, l\'impulso che precede la riflessione; la sfida consiste '
 . 'nell\'incanalare tanta forza verso obiettivi che ne valgano la pena.',
 8, 'ritratto dominante marte'],
['ritratto_dominante', 'giove', 'moderno', 'Giove dominante',
 'Con Giove dominante, l\'intera personalità si allarga: c\'è fiducia nella vita, '
 . 'generosità, un bisogno di crescita e di significato che spinge oltre i confini '
 . 'conosciuti. Questa natura tende all\'ottimismo, all\'entusiasmo per le idee grandi, al '
 . 'piacere di insegnare, viaggiare, condividere. La tradizione lo chiama il Grande '
 . 'Benefico, e la sua impronta si avverte spesso come una fiducia che apre porte; l\'ombra '
 . 'è l\'eccesso, la promessa più ampia delle forze disponibili.',
 8, 'ritratto dominante giove'],
['ritratto_dominante', 'saturno', 'moderno', 'Saturno dominante',
 'Quando Saturno dà il tono alla carta, la personalità si costruisce sulla serietà e '
 . 'sulla durata. Ci sono senso del dovere, pazienza, capacità di sopportare la fatica in '
 . 'vista di un risultato lontano. La giovinezza può apparire austera, come se certe '
 . 'responsabilità fossero arrivate presto; con gli anni, però, questa natura tende a '
 . 'raccogliere autorevolezza e una libertà interiore conquistata. L\'ombra è la severità, '
 . 'verso gli altri e verso di sé, e il timore di non essere all\'altezza.',
 8, 'ritratto dominante saturno'],
['ritratto_dominante', 'urano', 'moderno', 'Urano dominante',
 'Con Urano dominante, la personalità porta il segno dell\'imprevisto. C\'è un bisogno '
 . 'forte di libertà e di autenticità, un\'insofferenza per le regole accettate senza '
 . 'discussione, una mente che vede in anticipo ciò che altri scopriranno più tardi. '
 . 'Questa natura tende a percorrere strade proprie, a volte con svolte improvvise che '
 . 'sorprendono chi la conosce. Il dono è l\'originalità; il rischio, la difficoltà a '
 . 'mettere radici e a tollerare la routine.',
 8, 'ritratto dominante urano'],
['ritratto_dominante', 'nettuno', 'moderno', 'Nettuno dominante',
 'Quando Nettuno dà il tono alla carta, la personalità si fa permeabile al sogno, '
 . 'all\'ideale, all\'invisibile. C\'è una sensibilità acuta, spesso artistica o spirituale, '
 . 'una capacità di immedesimarsi e di percepire le correnti sottili che attraversano le '
 . 'persone e i luoghi. Questa natura tende a cercare qualcosa di più grande della vita '
 . 'ordinaria. Il rovescio è la confusione dei confini: idealizzare, lasciarsi sfuggire la '
 . 'realtà concreta, sacrificarsi oltre misura.',
 8, 'ritratto dominante nettuno'],
['ritratto_dominante', 'plutone', 'moderno', 'Plutone dominante',
 'Con Plutone dominante, la personalità possiede un\'intensità che difficilmente passa '
 . 'inosservata. C\'è un bisogno di andare a fondo, di capire ciò che si nasconde dietro le '
 . 'apparenze, e un rapporto profondo con il potere, il controllo, la trasformazione. '
 . 'Questa natura tende a vivere le esperienze in modo radicale, attraversando crisi da '
 . 'cui esce cambiata. L\'ombra è la tentazione di dominare, o di non lasciarsi mai vedere '
 . 'davvero; la forza, una capacità di rigenerarsi che ha qualcosa di tenace.',
 8, 'ritratto dominante plutone'],

// ═══════════════════════════════════════════════════════════════════════════
// LA FIGURA — le forme di Marc Edmund Jones
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_figura', 'fionda', 'moderno', 'Fionda',
 'Quasi tutti i pianeti si raccolgono in un settore ristretto del cielo, e uno solo sta '
 . 'dalla parte opposta, come il sasso di una fionda. L\'energia tende a concentrarsi con '
 . 'forza su pochi temi, mentre quel corpo isolato funziona da punto di lancio: una spinta '
 . 'che proietta verso ciò che manca. È probabile una personalità molto focalizzata, '
 . 'capace di dedizione intensa, e insieme attratta da una direzione precisa che dà senso '
 . 'a tutto il resto.',
 7, 'ritratto figura jones fionda'],
['ritratto_figura', 'fascio', 'moderno', 'Fascio',
 'Tutti i pianeti si stringono in un tratto limitato dello zodiaco, come un fascio. Marc '
 . 'Edmund Jones vi vedeva una personalità concentrata, che lavora in profondità su un '
 . 'numero ristretto di interessi e tende a specializzarsi. Ciò che rientra nel suo campo '
 . 'viene esplorato con intensità e competenza; il resto dell\'esperienza può restare a '
 . 'lungo sullo sfondo. È una figura di forza e di limite insieme: grande impegno su pochi '
 . 'fronti, e il compito di allargare gradualmente lo sguardo.',
 7, 'ritratto figura jones fascio'],
['ritratto_figura', 'secchio', 'moderno', 'Secchio',
 'I pianeti occupano metà del cielo, e un corpo isolato nell\'altra metà fa da manico, '
 . 'come in un secchio. Tutta l\'energia raccolta tende a scaricarsi attraverso quel '
 . 'pianeta solitario, che diventa il canale privilegiato dell\'espressione e spesso il '
 . 'punto su cui si concentra una missione personale. Ne deriva una personalità orientata '
 . 'a uno scopo, capace di convogliare molte risorse verso un\'unica direzione, a volte con '
 . 'un\'insistenza che agli altri appare quasi ossessiva.',
 7, 'ritratto figura jones secchio'],
['ritratto_figura', 'ciotola', 'moderno', 'Ciotola',
 'Tutti i pianeti stanno in una sola metà del cielo, come in una ciotola: una parte '
 . 'dell\'esperienza è colma, l\'altra vuota. Jones leggeva in questa figura una natura '
 . 'raccolta, che contiene e conserva, e che tende a sentire la metà vuota come qualcosa '
 . 'da cercare o da conquistare. Ne può nascere un senso di missione, o di incompletezza; '
 . 'spesso entrambe le cose. Il pianeta che apre la figura indica, di solito, da dove '
 . 'parte lo slancio.',
 7, 'ritratto figura jones ciotola'],
['ritratto_figura', 'locomotiva', 'moderno', 'Locomotiva',
 'I pianeti occupano circa due terzi dello zodiaco, lasciando vuoto un terzo, come una '
 . 'locomotiva seguita dai suoi vagoni. Jones vi associava una personalità dinamica, '
 . 'pratica, trainata da una spinta costante a colmare ciò che manca. C\'è energia per '
 . 'portare avanti progetti lunghi e una notevole capacità di lavoro; il pianeta che guida '
 . 'il convoglio tende a dare il ritmo. L\'ombra è l\'inquietudine di chi avverte sempre un '
 . 'vuoto da riempire.',
 7, 'ritratto figura jones locomotiva'],
['ritratto_figura', 'altalena', 'moderno', 'Altalena',
 'I pianeti si dividono in due gruppi contrapposti, come i due sedili di un\'altalena. La '
 . 'personalità tende a muoversi fra poli diversi: due interessi, due modi di essere, due '
 . 'esigenze che si bilanciano e si contendono lo spazio. Questa figura favorisce la '
 . 'capacità di vedere entrambi i lati di una questione e di mediare; può anche portare a '
 . 'oscillazioni e a una certa difficoltà a scegliere. La maturità, spesso, consiste nel '
 . 'far lavorare i due gruppi insieme invece di alternarli.',
 7, 'ritratto figura jones altalena'],
['ritratto_figura', 'spruzzo', 'moderno', 'Spruzzo',
 'I pianeti sono distribuiti in modo uniforme su tutta la ruota, come gocce spruzzate. '
 . 'Jones vedeva in questa figura una personalità dai molti interessi, curiosa di tutto, '
 . 'capace di muoversi in ambiti diversissimi senza sentirsi estranea in nessuno. È un '
 . 'temperamento versatile, aperto, raramente annoiato. Il rovescio è la dispersione: '
 . 'tante energie in tante direzioni rendono più difficile concentrare le forze su un '
 . 'unico scopo, che spesso si trova solo con il tempo.',
 7, 'ritratto figura jones spruzzo'],

// ═══════════════════════════════════════════════════════════════════════════
// GLI EMISFERI — dove si raccoglie il cielo
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_emisfero', 'sopra', 'moderno', 'Sopra l\'orizzonte',
 'Con la maggior parte dei pianeti sopra l\'orizzonte, la vita tende a volgersi verso '
 . 'l\'esterno: il mondo pubblico, il ruolo sociale, gli obiettivi visibili. Questa persona '
 . 'spesso si realizza nell\'esposizione, nel confronto con gli altri e con le istituzioni, '
 . 'e sente il bisogno che il proprio operato abbia un\'eco. La dimensione privata non '
 . 'manca, ma rischia di essere trascurata; ritrovare un rifugio interiore diventa, a '
 . 'volte, una necessità da coltivare con intenzione.',
 8, 'ritratto emisfero sopra pubblico'],
['ritratto_emisfero', 'sotto', 'moderno', 'Sotto l\'orizzonte',
 'Quando i pianeti si raccolgono sotto l\'orizzonte, il baricentro della vita tende a '
 . 'stare nell\'interiorità: la casa, la famiglia, le radici, il mondo privato degli '
 . 'affetti e dei pensieri. Questa persona spesso preferisce lavorare lontano dai '
 . 'riflettori, costruendo in profondità ciò che altri vedranno solo più tardi, o forse '
 . 'mai. Non è necessariamente timidezza: è un modo di vivere che trae forza dal '
 . 'raccoglimento e che misura la riuscita più in sostanza che in visibilità.',
 8, 'ritratto emisfero sotto privato'],
['ritratto_emisfero', 'est', 'moderno', 'Emisfero orientale',
 'La prevalenza di pianeti nella metà orientale della carta, quella dell\'Ascendente, '
 . 'suggerisce una vita che si determina da sé. C\'è iniziativa, bisogno di autonomia, '
 . 'tendenza a prendere in mano la propria strada invece di attendere le occasioni. Questa '
 . 'persona spesso preferisce decidere piuttosto che adattarsi, e si muove meglio quando '
 . 'può fissare le proprie regole. L\'ombra è una certa difficoltà a chiedere aiuto o a '
 . 'riconoscere quanto gli altri contribuiscano ai propri risultati.',
 8, 'ritratto emisfero est autonomia'],
['ritratto_emisfero', 'ovest', 'moderno', 'Emisfero occidentale',
 'Con la maggior parte dei pianeti nella metà occidentale, quella del Discendente, la '
 . 'vita tende a costruirsi attraverso gli altri. Gli incontri, le collaborazioni, i '
 . 'legami hanno un peso decisivo, e molte svolte arrivano da occasioni offerte '
 . 'dall\'esterno. È probabile una natura attenta, disponibile al confronto, capace di '
 . 'adattarsi e di cooperare. Il rischio è delegare troppo e aspettare che siano le '
 . 'circostanze a decidere; la forza, un\'intelligenza delle relazioni che pochi '
 . 'possiedono.',
 8, 'ritratto emisfero ovest relazioni'],

// ═══════════════════════════════════════════════════════════════════════════
// LE CONFIGURAZIONI — il segnaposto riceve l'elenco dei pianeti coinvolti
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_configurazione', 'stellium', 'moderno', 'Stellium',
 'Lo stellium formato da %s concentra una grande quantità di energia in un solo punto '
 . 'della carta. Quando tanti pianeti parlano insieme, la loro voce diventa un tema '
 . 'dominante della personalità: interessi, bisogni e talenti si intrecciano e si '
 . 'rafforzano a vicenda, fino a diventare un tratto riconoscibile. È una fonte di '
 . 'intensità e di competenza, ma chiede equilibrio, perché ciò che sta fuori da quel '
 . 'nucleo rischia di restare in ombra.',
 8, 'ritratto configurazione stellium concentrazione'],
['ritratto_configurazione', 'gran_trigono', 'moderno', 'Gran trigono',
 'Il gran trigono che unisce %s disegna un circuito di armonia: le funzioni che questi '
 . 'pianeti rappresentano collaborano con naturalezza, e c\'è un talento che scorre senza '
 . 'sforzo apparente. È una risorsa preziosa, spesso vissuta come una facilità innata. '
 . 'Proprio per questo, però, può restare inutilizzata: ciò che non costa fatica rischia '
 . 'di non essere mai messo alla prova, e il dono chiede un impegno consapevole per dare '
 . 'frutto.',
 8, 'ritratto configurazione gran_trigono talento'],
['ritratto_configurazione', 't_quadrata', 'moderno', 'T-quadrata',
 'La T-quadrata fra %s crea una tensione che attraversa la carta e si scarica sul '
 . 'pianeta al vertice. Ne deriva una spinta continua, un\'inquietudine che non concede '
 . 'tregua e che proprio per questo diventa motore: il settore toccato dal punto focale è '
 . 'spesso quello in cui si lotta di più e si impara di più. Con il tempo, questa '
 . 'pressione tende a trasformarsi in determinazione e in una competenza conquistata con '
 . 'fatica.',
 9, 'ritratto configurazione t_quadrata tensione'],
['ritratto_configurazione', 'yod', 'moderno', 'Yod',
 'Lo yod che coinvolge %s, detto anche «dito di Dio», punta con insistenza verso un '
 . 'pianeta al vertice che fatica a trovare un assetto stabile. L\'astrologia moderna lo '
 . 'lega a un senso di missione o di compito particolare, avvertito spesso senza saperlo '
 . 'spiegare. Si procede per aggiustamenti continui, correzioni di rotta, adattamenti; ed '
 . 'è proprio da questa ricerca mai conclusa che può nascere una direzione originale e '
 . 'profondamente personale.',
 7, 'ritratto configurazione yod aggiustamento'],
['ritratto_configurazione', 'gran_croce', 'moderno', 'Gran croce',
 'La gran croce che lega %s chiude quattro spinte contrastanti in un quadrato senza vie '
 . 'di fuga. Ogni esigenza è bilanciata e ostacolata dalle altre, e ne nasce una tensione '
 . 'costante, talvolta la sensazione di un tiro alla fune in più direzioni. È una figura '
 . 'impegnativa, ma che tende a forgiare una resistenza fuori dal comune: chi la porta '
 . 'nella propria carta impara presto a reggere il peso e a trasformarlo in forza.',
 9, 'ritratto configurazione gran_croce tensione'],
['ritratto_configurazione', 'rettangolo_mistico', 'moderno', 'Rettangolo mistico',
 'Il rettangolo mistico formato da %s intreccia tensione e sostegno: due opposizioni '
 . 'tirano in direzioni contrarie, mentre trigoni e sestili offrono vie per armonizzarle. '
 . 'Ne deriva una personalità capace di trasformare i contrasti in qualcosa di produttivo, '
 . 'spesso con un senso pratico della mediazione. La difficoltà c\'è, ma c\'è anche lo '
 . 'strumento per lavorarci; l\'astrologia moderna vi vede un equilibrio dinamico che '
 . 'matura con l\'esperienza.',
 7, 'ritratto configurazione rettangolo_mistico equilibrio'],
['ritratto_configurazione', 'aquilone', 'moderno', 'Aquilone',
 'L\'aquilone disegnato da %s unisce la facilità di un gran trigono alla spinta di '
 . 'un\'opposizione. Il talento che scorre nel triangolo trova così un punto d\'appoggio, '
 . 'una direzione verso cui volare: ciò che altrimenti resterebbe potenziale viene messo '
 . 'al servizio di uno scopo. È una figura che favorisce la realizzazione, purché si '
 . 'accetti la tensione dell\'opposizione come il vento necessario al volo, invece di '
 . 'cercare soltanto la calma.',
 8, 'ritratto configurazione aquilone talento'],

// ═══════════════════════════════════════════════════════════════════════════
// VENERE — il modo di amare, per elemento
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_venere', 'fuoco', 'moderno', 'Venere di fuoco',
 'Il modo di amare è ardente, generoso, pieno di slancio. L\'attrazione nasce '
 . 'dall\'entusiasmo, dalla vitalità, dal coraggio; negli affetti si cercano passione, '
 . 'ammirazione reciproca, avventure condivise. Questa natura tende a corteggiare in modo '
 . 'diretto e a esprimere i sentimenti senza troppi calcoli. L\'ombra è una certa '
 . 'impazienza: quando la fiamma iniziale cala può subentrare la noia, e serve imparare '
 . 'che anche il calore costante è una forma di fuoco.',
 8, 'ritratto venere fuoco affetti'],
['ritratto_venere', 'terra', 'moderno', 'Venere di terra',
 'Negli affetti conta ciò che si può toccare e ciò che dura. Una Venere di terra esprime '
 . 'l\'amore con la presenza, i gesti concreti, la fedeltà nel tempo, e trova attraente chi '
 . 'sa offrire stabilità e sincerità. C\'è una sensualità calma, attenta ai piaceri '
 . 'semplici e alla bellezza delle cose materiali. L\'ombra è la lentezza ad aprirsi e, '
 . 'talvolta, un bisogno di sicurezza che rende difficile accettare i cambiamenti nei '
 . 'legami.',
 8, 'ritratto venere terra affetti'],
['ritratto_venere', 'aria', 'moderno', 'Venere d\'aria',
 'Qui l\'amore passa attraverso la mente e la parola. Nei legami si cercano dialogo, '
 . 'complicità intellettuale, leggerezza, e riesce irresistibile chi sa conversare e '
 . 'sorprendere. Gli affetti hanno bisogno di spazio e di libertà reciproca: la gelosia '
 . 'soffoca, l\'eleganza e la cortesia conquistano. Il rovescio è una certa distanza '
 . 'emotiva, per cui i sentimenti possono essere pensati più che vissuti, e l\'intensità '
 . 'dell\'altro, a volte, spaventa.',
 8, 'ritratto venere aria affetti'],
['ritratto_venere', 'acqua', 'moderno', 'Venere d\'acqua',
 'Una Venere d\'acqua ama in profondità. Negli affetti si cercano intimità, fusione, '
 . 'comprensione senza bisogno di parole, e l\'attrazione nasce dall\'intuizione più che '
 . 'dalle apparenze. È un modo di amare tenero, protettivo, capace di grande dedizione. '
 . 'L\'ombra sta nella vulnerabilità: la paura della ferita può tradursi in chiusura o in '
 . 'dipendenza, e distinguere l\'amore dal bisogno di accoglienza diventa un compito '
 . 'importante.',
 8, 'ritratto venere acqua affetti'],

// ═══════════════════════════════════════════════════════════════════════════
// MARTE — il modo di agire, per elemento
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_marte', 'fuoco', 'moderno', 'Marte di fuoco',
 'L\'azione è immediata, istintiva, piena di coraggio. Il desiderio si traduce subito in '
 . 'movimento, e le sfide vengono affrontate di petto, spesso con un entusiasmo '
 . 'contagioso. Nel conflitto questa natura tende a esplodere e a dimenticare presto, '
 . 'senza rancore. Il rischio è l\'impulsività, l\'agire prima di pensare; la forza, una '
 . 'capacità di iniziativa che sblocca le situazioni ferme e trascina gli altri.',
 8, 'ritratto marte fuoco azione'],
['ritratto_marte', 'terra', 'moderno', 'Marte di terra',
 'Un Marte di terra agisce con metodo e perseveranza. Il desiderio si trasforma in '
 . 'obiettivi concreti, perseguiti passo dopo passo, senza sprechi di energia. Nel '
 . 'conflitto prevale la resistenza: più che attaccare, si tiene la posizione, e la '
 . 'collera, lenta a salire, può essere difficile da placare. È un\'energia affidabile e '
 . 'costruttiva; l\'ombra è la rigidità, la tendenza a insistere per ostinazione anche '
 . 'quando cambiare strategia sarebbe più saggio.',
 8, 'ritratto marte terra azione'],
['ritratto_marte', 'aria', 'moderno', 'Marte d\'aria',
 'L\'energia si muove attraverso le idee e le parole. Si preferisce l\'argomentazione allo '
 . 'scontro, la strategia alla forza, e si tende a combattere con l\'ironia, la dialettica, '
 . 'la rapidità mentale. Il desiderio è acceso dalla novità e dallo scambio. Nel conflitto '
 . 'può esserci una certa freddezza, o la tendenza a razionalizzare la rabbia invece di '
 . 'sentirla; la forza sta nella capacità di negoziare e di trovare soluzioni dove altri '
 . 'vedono solo un muro.',
 8, 'ritratto marte aria azione'],
['ritratto_marte', 'acqua', 'moderno', 'Marte d\'acqua',
 'Qui l\'azione nasce dalle emozioni e segue vie indirette. Il desiderio è intenso ma '
 . 'spesso trattenuto, e si esprime con una tenacia silenziosa più che con gesti '
 . 'eclatanti. Nel conflitto questa natura tende a evitare lo scontro aperto, per poi '
 . 'reagire quando il sentimento è diventato troppo forte da contenere; il risentimento, a '
 . 'volte, dura a lungo. La forza è una determinazione profonda, capace di muoversi per '
 . 'chi si ama con un\'energia sorprendente.',
 8, 'ritratto marte acqua azione'],

// ═══════════════════════════════════════════════════════════════════════════
// IL MEDIO CIELO — la direzione della vocazione, per elemento
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_vocazione', 'fuoco', 'moderno', 'Vocazione di fuoco',
 'Un Medio Cielo di fuoco orienta la vocazione verso l\'iniziativa e la visibilità. C\'è '
 . 'il desiderio di guidare, ispirare, lasciare un\'impronta personale in ciò che si fa, e '
 . 'il bisogno di un ruolo che non soffochi l\'entusiasmo. Spesso queste inclinazioni '
 . 'trovano espressione in ambiti come lo spettacolo, lo sport, l\'impresa, l\'insegnamento '
 . 'o qualunque attività in cui la personalità possa brillare. La routine anonima, invece, '
 . 'tende a spegnere lo slancio.',
 8, 'ritratto vocazione mediocielo fuoco'],
['ritratto_vocazione', 'terra', 'moderno', 'Vocazione di terra',
 'Con il Medio Cielo in terra, la vocazione tende a cercare solidità e risultati '
 . 'concreti. Conta costruire qualcosa che resti, guadagnarsi una reputazione di '
 . 'affidabilità e competenza, salire con pazienza. Spesso queste inclinazioni si '
 . 'esprimono in ambiti come l\'amministrazione, l\'artigianato, l\'architettura o le '
 . 'professioni tecniche, ma soprattutto in un modo di lavorare serio, metodico, attento '
 . 'alla qualità. Il riconoscimento pubblico arriva di rado in fretta, e tende a durare.',
 8, 'ritratto vocazione mediocielo terra'],
['ritratto_vocazione', 'aria', 'moderno', 'Vocazione d\'aria',
 'Il ruolo pubblico, con un Medio Cielo d\'aria, si orienta verso le idee, la '
 . 'comunicazione e le relazioni. La vocazione chiede scambio, movimento intellettuale, '
 . 'contatto con le persone, e rischia di intristirsi nell\'isolamento o nella ripetizione. '
 . 'Spesso queste inclinazioni trovano spazio in ambiti come la scrittura, l\'insegnamento, '
 . 'il giornalismo, la mediazione o il design. Più del prestigio conta la possibilità di '
 . 'mettere in circolo pensieri e di collegare mondi diversi.',
 8, 'ritratto vocazione mediocielo aria'],
['ritratto_vocazione', 'acqua', 'moderno', 'Vocazione d\'acqua',
 'La vocazione, quando il Medio Cielo cade nell\'acqua, ha a che fare con la sensibilità '
 . 'e con la cura. Il ruolo pubblico tende a costruirsi attorno alla capacità di '
 . 'comprendere gli altri, di accogliere, di dare forma alle emozioni collettive. Spesso '
 . 'queste inclinazioni si esprimono in ambiti come le professioni di aiuto, la '
 . 'psicologia, le arti, la musica o tutto ciò che tocca l\'immaginario. Il riconoscimento, '
 . 'più che cercato, arriva quando il lavoro nasce da un\'autentica partecipazione '
 . 'interiore.',
 8, 'ritratto vocazione mediocielo acqua'],

// ═══════════════════════════════════════════════════════════════════════════
// LA CHIUSURA — sempre in fondo
// ═══════════════════════════════════════════════════════════════════════════

['ritratto_chiusura', 'generale', 'moderno', 'Tendenze, non destino',
 'Una carta natale descrive tendenze, inclinazioni, possibilità: non un destino già '
 . 'scritto. Ciò che qui appare come temperamento prende forma concreta soltanto '
 . 'attraverso le scelte, gli incontri e la storia di ciascuno, che nessun cielo può '
 . 'prevedere. Questo ritratto va letto come una mappa, non come il territorio.',
 10, 'ritratto chiusura avvertenza'],
['ritratto_chiusura', 'ora_ignota', 'moderno', 'Ora di nascita ignota',
 'L\'ora di nascita non è nota, e il ritratto ne tiene conto: Ascendente, case e angoli '
 . 'sono stati lasciati fuori, perché dipendono dal momento esatto. Restano i pianeti nei '
 . 'segni, sufficienti a delineare il temperamento e le tendenze principali, ma non i '
 . 'settori della vita in cui si esprimono.',
 10, 'ritratto chiusura ora_ignota'],

];
