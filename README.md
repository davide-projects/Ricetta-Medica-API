# Ricetta Medica API

API RESTful per la gestione di pazienti e ricette mediche, sviluppata con Laravel 13 e autenticazione tramite Laravel Sanctum.

---

## Requisiti

- PHP 8.3+
- Laravel 13
- MySQL
- Laragon (o equivalente)
- Composer

---

## Installazione

### 1. Clona il repository

```bash
git clone <url-del-repo>
cd ricetta-medica-api
```

### 2. Installa le dipendenze

```bash
composer install
```

### 3. Configura il file `.env`

```bash
cp .env.example .env
```

Modifica il file `.env` con le credenziali del database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ricetta_medica_api
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Genera la chiave dell'applicazione

```bash
php artisan key:generate
```

### 5. Esegui le migration e i seeder

```bash
php artisan migrate --seed
```

### 6. Configura il virtual host su Laragon

Assicurati che Laragon sia configurato per rispondere a:

```
http://ricetta-medica-api.test
```

---

## Autenticazione

Le API sono protette da **Laravel Sanctum**. Per ottenere un token:

### Login

```
POST http://ricetta-medica-api.test/login
```

Body:
```json
{
    "email": "tua@email.com",
    "password": "password"
}
```

Copia il token restituito e inseriscilo in Postman come:

```
Authorization: Bearer <token>
```

---

## Endpoints API

Tutte le route API richiedono il token Sanctum nell'header.

### Pazienti

| Metodo | URL | Descrizione |
|--------|-----|-------------|
| GET | `/api/pazienti` | Lista tutti i pazienti |
| GET | `/api/pazienti/{id}` | Mostra un paziente |
| POST | `/api/pazienti` | Crea un nuovo paziente |
| PUT | `/api/pazienti/{id}` | Aggiorna un paziente |
| DELETE | `/api/pazienti/{id}` | Soft delete di un paziente |

#### Body POST/PUT Paziente

```json
{
    "nome_completo": "Mario Rossi",
    "codice_fiscale": "RSSMRA80A01H501Z",
    "data_nascita": "1980-01-01"
}
```

---

### Ricette

| Metodo | URL | Descrizione |
|--------|-----|-------------|
| GET | `/api/ricette` | Lista tutte le ricette |
| GET | `/api/ricette/{id}` | Mostra una ricetta |
| POST | `/api/ricette` | Crea una nuova ricetta |
| PUT | `/api/ricette/{id}` | Aggiorna una ricetta |
| DELETE | `/api/ricette/{id}` | Soft delete di una ricetta |

#### Body POST Ricetta

```json
{
    "paziente_id": 1,
    "codice_ricetta": "RGX-001",
    "farmaco": "Tachipirina",
    "dosaggio": 2,
    "medico_prescrittore": "Dr. Rossi"
}
```

#### Body PUT Ricetta (tutti i campi sono opzionali)

```json
{
    "codice_ricetta": "RGX-009",
    "farmaco": "Aspirina",
    "dosaggio": 1,
    "medico_prescrittore": "Dr. Bianchi"
}
```

---

## Note importanti

- Le tabelle usano nomi italiani (`pazienti`, `ricette`) invece della convenzione inglese di Laravel. Per questo motivo il route model binding è stato sostituito con `findOrFail($id)` nei metodi `show`, `update` e `destroy`.
- Sia `Paziente` che `Ricetta` usano il **Soft Delete** — i record non vengono eliminati fisicamente ma viene impostato il timestamp `deleted_at`.
- La validazione `unique` usa i nomi reali delle tabelle (`pazienti`, `ricette`) e non quelli generati automaticamente da Laravel.

---

## Struttura del progetto

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── PazienteController.php
│   │   └── RicettaController.php
│   ├── Requests/
│   │   ├── PazienteRequest.php
│   │   └── RicettaRequest.php
│   └── Resources/
│       ├── PazienteResource.php
│       └── RicettaResource.php
└── Models/
    ├── Paziente.php
    └── Ricetta.php
routes/
└── api.php
```