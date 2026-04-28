# Piattaforma Chat

Applicazione web PHP/MySQL per una chat tra utenti registrati. Il progetto usa un front controller centrale, viste PHP separate, endpoint API per le chiamate AJAX e JavaScript dedicato alla pagina chat.

## Stato del refactor

La struttura e stata ripulita per separare meglio le responsabilita:

- `index.php` e il punto di ingresso principale dell'applicazione.
- `includes/auth.php` contiene solo la logica di login.
- `includes/register.php` contiene la logica di registrazione.
- `includes/validations.php` contiene le validazioni, inclusa la robustezza password.
- `views/` contiene i template delle pagine.
- `views/layouts/header.php` e `views/layouts/footer.php` gestiscono CSS e JavaScript comuni.
- `public/assets/js/chat.js` contiene il JavaScript della chat, prima presente inline nella pagina.
- `public/api/` contiene gli endpoint usati via AJAX/fetch.
- `public/access.php` e stato eliminato: il login passa da `index.php?page=access`.

## Funzionalita

- Login utenti con sessione PHP.
- Registrazione nuovi utenti.
- Validazione password con requisiti minimi.
- Lista contatti.
- Ricerca contatti.
- Visualizzazione conversazioni.
- Invio messaggi asincrono.
- Conteggio messaggi non letti.
- Aggiornamento periodico della conversazione attiva.

## Requisiti

- PHP 8.1 o superiore.
- MySQL/MariaDB.
- Estensione PDO MySQL abilitata.
- Server web Apache o equivalente.

Il progetto e stato sviluppato in ambiente WAMP/Bitnami.

## Configurazione

La configurazione principale si trova in:

```text
includes/config.php
```

Valori principali da controllare prima della pubblicazione:

```php
define('BASE_URL', '/Piattaforma%20Chat/public');
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'dati_utenti');
define('DB_USERNAME', 'utente_database');
define('DB_PASSWORD', '...');
```

Le credenziali reali devono stare in `includes/db.local.php`, che non va pubblicato nella repository. Il file `includes/db.local.example.php` resta invece versionato come modello.

## Database

L'applicazione si aspetta almeno queste tabelle:

- `utenti`
- `tabella_messaggi`

Campi usati dalla tabella `utenti`:

```text
id
nome
cognome
username
password
```

Campi usati dalla tabella `tabella_messaggi`:

```text
id
testo
idMittente
idDestinatario
letto
ricevuto
data
```

Le password dei nuovi utenti vengono salvate con `password_hash()`. Il login mantiene temporaneamente compatibilita anche con vecchi hash SHA-256.

## Struttura del progetto

```text
.
|-- index.php
|-- includes/
|   |-- auth.php
|   |-- config.php
|   |-- db.php
|   |-- register.php
|   |-- session.php
|   `-- validations.php
|-- public/
|   |-- api/
|   |   |-- contacts-list.php
|   |   |-- contacts-search.php
|   |   |-- messages-count.php
|   |   |-- messages-list.php
|   |   `-- messages-send.php
|   |-- assets/
|   |   |-- css/
|   |   |-- images/
|   |   |-- js/
|   |   |   `-- chat.js
|   |   `-- plugins/
|   `-- fileLogout.php
|-- views/
|   |-- chat-page.php
|   |-- login-form.php
|   |-- register-form.php
|   `-- layouts/
|       |-- header.php
|       `-- footer.php
`-- storage/
```

## Flusso pagine

L'applicazione usa il parametro `page`:

```text
index.php?page=access
index.php?page=register
index.php?page=chat
```

Il file `index.php`:

1. avvia sessione e database;
2. include le funzioni necessarie;
3. valida la pagina richiesta;
4. protegge la chat se l'utente non e loggato;
5. gestisce login e registrazione;
6. carica layout e view corretti.

## JavaScript della chat

Il file:

```text
public/assets/js/chat.js
```

gestisce:

- caricamento contatti;
- ricerca contatti;
- click sul contatto selezionato;
- caricamento messaggi;
- invio messaggi;
- conteggio messaggi non letti;
- refresh automatico della conversazione.

I dati PHP necessari al JavaScript vengono passati dalla view tramite attributi `data-*`:

```php
<main
    id="contenitore"
    class="chat-layout"
    data-user-id="<?= htmlspecialchars($_SESSION['id_contatto'], ENT_QUOTES, 'UTF-8') ?>"
    data-base-url="<?= BASE_URL ?>"
>
```

In questo modo `chat.js` resta un vero file JavaScript, senza codice PHP inline.

## Avvio in locale

1. Copiare la cartella del progetto nella directory web del server.
2. Importare o creare il database MySQL richiesto.
3. Creare `includes/db.local.php` partendo da `includes/db.local.example.php` e inserire le credenziali del database locale.
4. Aggiornare `BASE_URL` in `includes/config.php` se il percorso pubblico e diverso.
5. Aprire nel browser:

```text
http://localhost/Piattaforma%20Chat/index.php?page=access
```

## Note per la pubblicazione

Prima di pubblicare la repository:

- verificare che `includes/db.local.php` non venga pubblicato;
- aggiungere un file `.gitignore` se non presente;
- verificare che eventuali dump SQL o file temporanei non contengano dati personali;
- valutare l'aggiunta di un file SQL di esempio per creare le tabelle;
- mantenere `public/api/` come unico punto per le chiamate asincrone della chat.

## Possibili miglioramenti futuri

- Spostare la configurazione sensibile in `.env` o variabili d'ambiente.
- Aggiungere uno script SQL di installazione.
- Uniformare completamente il JavaScript scegliendo solo `fetch` oppure solo jQuery AJAX.
- Proteggere gli endpoint API con controllo sessione.
- Aggiungere gestione CSRF per form e richieste POST.
- Migliorare la validazione lato server dei messaggi.
- Aggiungere test minimi per login, registrazione e API principali.
