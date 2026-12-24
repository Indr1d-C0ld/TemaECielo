-- Tema e Cielo — 012: gli accenti nelle carte gia' salvate.
--
-- Le etichette di dignita' e configurazioni e la descrizione della figura
-- viaggiano dentro l'esito della carta. Quando il codice e' passato da
-- «Triplicita'» a «Triplicità», le carte gia' salvate — l'archivio e i
-- permalink dei visitatori, che non si ricalcolano mai — sono rimaste con la
-- grafia vecchia, e la stessa pagina mostrava le due.
--
-- Si correggono le parole e basta: i numeri erano gia' quelli giusti, e
-- ricalcolare avrebbe cambiato i gettoni. Rilanciarla non trova piu' niente.

UPDATE calcoli
   SET esito = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(esito,
         'Triplicita'' ',        'Triplicità '),
         'Piu'' veloce',         'Più veloce'),
         'Piu'' lento',          'Più lento'),
         'In modalita'' ',       'In modalità '),
         'I corpi in meta'' cielo, con uno isolato che fa da manico: tutto passa di li''.',
         'I corpi in metà cielo, con uno isolato che fa da manico: tutto passa di lì.'),
         'I corpi in una meta'' di cielo', 'I corpi in una metà di cielo')
 WHERE esito LIKE '%Triplicita'' %'
    OR esito LIKE '%Piu'' veloce%'
    OR esito LIKE '%Piu'' lento%'
    OR esito LIKE '%In modalita'' %'
    OR esito LIKE '%I corpi in meta'' cielo%'
    OR esito LIKE '%I corpi in una meta'' di cielo%';
