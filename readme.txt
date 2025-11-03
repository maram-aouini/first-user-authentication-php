Traccia Progetto: Sito Web Dinamico con PHP e JavaScript
Creare un sito web dinamico composto da diverse pagine, implementando un sistema di registrazione e login. 
Il progetto si concentrerà sull'interazione tra PHP per la gestione lato server (sessioni) e JavaScript 
per la validazione lato client.

Requisiti Funzionali e Tecnologici
1. Struttura del Sito
Il sito dovrà avere le seguenti pagine principali:

index.php (Homepage): La pagina principale del sito.

register.php (Registrazione Utente): Pagina per la registrazione di nuovi utenti.

login.php (Accesso Utente): Pagina per l'accesso degli utenti registrati.

chi_siamo.php: Pagina informativa sul sito o sul team.

contattaci.php: Pagina con un form di contatto.

success.php: Pagina che mostra i dati inviati dal form di contatto.

2. Layout e Navigazione
Header e Footer: Tutte le pagine dovranno avere un header e un footer coerenti.

Menu di Navigazione Principale: Il menu di navigazione principale (contenente "Home", "Chi Siamo", "Contattaci") dovrà essere centrato.

Menu Utente (Login/Register/Logout): Le voci relative all'autenticazione ("Login", "Register", "Logout") dovranno essere 
posizionate sulla destra nell'header. La visibilità di queste voci dovrà essere dinamica:

Se l'utente non è loggato: "Login", "Register" visibili.

Se l'utente è loggato: "Logout" visibile (e non "Login", "Register").

3. Pagina register.php (Registrazione)
Form: Un form HTML con i seguenti campi:

username (testo)

password_1 (password)

password_2 (password)

Validazione JavaScript:

Al submit del form (o alla perdita di focus dai campi password), una funzione JavaScript dovrà validare le due password.

Controlli:

Le due password (password_1 e password_2) devono essere identiche.

Lunghezza minima: 8 caratteri.

Deve contenere almeno una lettera maiuscola.

Deve contenere almeno una lettera minuscola.

Deve contenere almeno un carattere speciale (es. !@#$%^&*()_+={}[];:'"|<,>.?/).

Deve contenere almeno un numero.

Feedback all'utente: Visualizzare messaggi di errore chiari vicino ai campi specifici se la validazione fallisce.

Gestione PHP:

Se la validazione JavaScript ha successo, deve visulizzare il bottone per inviare i al file PHP dedicato.

Salvataggio in Sessione: L'username e la password (già validata) dovranno essere salvati nella superglobale $_SESSION. 
Nota: Per semplicità in questo esercizio, non useremo un database, ma simuleremo la persistenza con la sessione.
In un contesto reale, le password andrebbero hashate prima di essere salvate.

Reindirizzare l'utente alla pagina di login (login.php) dopo una registrazione riuscita.

4. Pagina login.php (Accesso)
Form: Un form HTML con i campi username e password.

Gestione PHP:

Al submit del form, uno script PHP dovrà controllare se i dati inseriti dall'utente (username e password) 
corrispondono esattamente a quelli salvati nella $_SESSION dalla pagina di registrazione.

Accesso Riuscito: Se le credenziali corrispondono, reindirizzare l'utente a index.php.

Accesso Fallito: Se le credenziali non corrispondono, visualizzare un messaggio di errore all'utente (es. "Credenziali non valide").

5. Pagina index.php
Controllo Sessione

Visualizzazione Nome Utente: Mostrare il messaggio "Benvenuto, [Nome Utente]!" recuperando il nome utente dalla $_SESSION.

Link Logout: Un link o un bottone per il "Logout".

6. Funzionalità Logout
Quando l'utente clicca su "Logout", uno script PHP dovrà distruggere la sessione (session_destroy()) e reindirizzare l'utente a index.php o login.php.

7. Pagina contattaci.php
Form: Un form HTML con i seguenti campi:

nome (testo)

cognome (testo)

email (email)

messaggio (textarea)

Invio Dati: Il form dovrà inviare i dati, tramite metodo POST, a una pagina chiamata success.php.

8. Pagina success.php
Visualizzazione Dati: Questa pagina dovrà recuperare e visualizzare tutti i dati inviati dal form di contattaci.php
utilizzando la superglobale $_POST.

Suggerimenti per l'Implementazione
Includere File Comuni: Utilizzare include o require per l'header, il footer e il menu di navigazione, in modo da non ripetere il codice.

Avvio Sessione: Ricordarsi di avviare la sessione con session_start(); all'inizio di ogni script PHP che deve usare le sessioni.

CSS: Utilizzare un foglio di stile CSS per la formattazione e il layout.

JavaScript: Inserire il codice JavaScript per la validazione in un file .js separato e includerlo nella pagina register.php.
