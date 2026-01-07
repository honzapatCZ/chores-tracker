# Dokumentace projektu – Chores Tracker

## Základní informace

**Jméno:** [Vaše jméno]  
**Email:** [Váš email]  
**Datum vytvoření:** 7. ledna 2026  
**Předmět:** KIV/WEB – Webové aplikace  
**Název aplikace:** Chores Tracker

**URL aplikace:** [například: `http://students.kiv.zcu.cz/~vaselogin/chores-tracker/`]

---

## Popis aplikace

Chores Tracker je webová aplikace pro správu domácích úkolů a jejich přidělování členům domácnosti. Jedná se o systém pro evidenci a sledování splněných prací s bodovým ohodnocením a žebříčkem uživatelů.

### Hlavní funkce aplikace:

- **Správa uživatelů** – registrace, přihlášení, úprava profilu
- **Rolový systém** – tři úrovně oprávnění (uživatel, manažer, administrátor)
- **Správa úkolů** – vytváření, úprava a mazání úkolů včetně kategorizace
- **Přiřazování úkolů** – manažeři i uživatelé mohou přiřazovat úkoly
- **Bodový systém** – každý úkol má přidělené body, které uživatel získá po splnění
- **Žebříček uživatelů** – real-time zobrazení pořadí uživatelů podle získaných bodů
- **Přehledový dashboard** – statistiky a aktuální stav úkolů
- **Kategorizace úkolů** – rozdělení úkolů do kategorií (kuchyně, úklid, nákupy atd.)

---

## Použité technologie

### Backend
- **PHP 8.1+** – hlavní programovací jazyk aplikace
  - Využívá objektově orientované programování (OOP)
  - PSR-4 autoloading pro automatické načítání tříd
  - Implementace vlastního MVC frameworku v adresáři `app/core`
- **MySQL 8.0+** – databázový systém
  - Použit pro ukládání uživatelů, úkolů a přiřazení
  - Databázová vrstva s prepared statements (ochrana proti SQL injection)
- **Composer** – správce závislostí PHP
  - Twig (šablonovací systém)
  - Whoops (vývojové zobrazení chyb)

### Frontend
- **Twig 3.0** – šablonovací systém pro oddělení prezentační vrstvy
  - Všechny pohledy v adresáři `app/views`
  - Layout system pro znovupoužitelnost komponent
- **JavaScript (Vanilla JS)** – interaktivita a validace formulářů
  - SSE (Server-Sent Events) pro real-time aktualizace žebříčku
  - API klient pro AJAX komunikaci
- **CSS** – vlastní stylování aplikace
  - Responzivní design
  - Moderní vzhled s využitím gradientů a animací

### Infrastruktura
- **Docker** – kontejnerizace aplikace (volitelné)
  - Docker Compose pro orchestraci PHP a MySQL služeb
  - Nginx jako webový server v produkčním prostředí
- **Git** – verzování kódu

---

## Adresářová struktura

```
chores-tracker/
│
├── app/                        # Hlavní aplikační logika
│   ├── controllers/            # Controllery (MVC vzor)
│   │   ├── AdminController.php       # Správa uživatelů (admin rozhraní)
│   │   ├── ApiController.php         # REST API endpointy
│   │   ├── AuthController.php        # Autentizace (login, registrace, logout)
│   │   ├── ChoreController.php       # Správa úkolů (CRUD operace)
│   │   ├── DashboardController.php   # Hlavní přehledová stránka
│   │   ├── HomeController.php        # Úvodní stránka
│   │   ├── LeaderboardController.php # Žebříček uživatelů
│   │   ├── SseController.php         # Server-Sent Events
│   │   └── UserController.php        # Správa uživatelského profilu
│   │
│   ├── core/                   # Jádro frameworku
│   │   ├── Auth.php                  # Autentizační logika, správa session
│   │   ├── Controller.php            # Základní třída pro všechny controllery
│   │   ├── Database.php              # Databázová vrstva (PDO wrapper)
│   │   ├── Router.php                # Směrování požadavků na controllery
│   │   └── View.php                  # Renderování Twig šablon
│   │
│   ├── models/                 # Modely (MVC vzor)
│   │   ├── Chore.php                 # Model pro úkoly
│   │   └── User.php                  # Model pro uživatele
│   │
│   └── views/                  # Twig šablony
│       ├── layouts/                  # Základní layout (hlavička, patička)
│       ├── home/                     # Úvodní stránka
│       ├── auth/                     # Přihlášení a registrace
│       ├── dashboard/                # Dashboard
│       ├── chores/                   # Správa úkolů (seznam, detail, formuláře)
│       ├── user/                     # Uživatelský profil
│       ├── admin/                    # Administrátorské rozhraní
│       ├── leaderboard/              # Žebříček
│       └── 404.twig                  # Chybová stránka
│
├── config/                     # Konfigurační soubory
│   ├── config.php                    # Hlavní konfigurace (databáze, paths)
│   └── routes.php                    # Definice aplikačních rout
│
├── public/                     # Veřejně přístupný adresář (document root)
│   ├── assets/                       # Statické soubory
│   │   ├── css/                      # Stylování
│   │   ├── js/                       # JavaScript skripty
│   │   │   ├── main.js               # Hlavní JS logika
│   │   │   ├── api-client.js         # AJAX komunikace
│   │   │   ├── leaderboard-sse.js    # SSE pro žebříček
│   │   │   └── validation.js         # Validace formulářů
│   │   └── images/                   # Obrázky
│   ├── uploads/                      # Nahrané soubory (profilové fotky)
│   ├── index.php                     # Vstupní bod aplikace
│   ├── api.php                       # Vstupní bod pro API
│   ├── sse.php                       # Vstupní bod pro SSE
│   └── .htaccess                     # Apache konfigurace (URL rewriting)
│
├── sql/                        # SQL skripty
│   └── database.sql                  # Schéma databáze a testovací data
│
├── vendor/                     # Composer závislosti (generováno)
│
├── .env                        # Konfigurační proměnné prostředí
├── .env.example                # Vzorový konfigurační soubor
├── composer.json               # Definice PHP závislostí
├── composer.lock               # Zamčené verze závislostí
├── docker-compose.yml          # Docker konfigurace
├── Dockerfile                  # Docker image definice
└── README.md                   # Základní popis projektu
```

---

## Architektura aplikace

Aplikace je postavena na architektuře **MVC (Model-View-Controller)** s vlastní implementací lightweight frameworku pro routování(Router.php), Twig(View.php), autentizaci(Auth.php) a databázi(Database.php).

### Core komponenty (`app/core/`)

#### Database.php
Singleton třída pro správu databázového spojení pomocí PDO. Poskytuje metody pro provádění SQL dotazů s prepared statements:
- `query()` – provádění SQL dotazů
- `fetch()` – načtení jednoho řádku
- `fetchAll()` – načtení všech řádků
- `insert()`, `update()`, `delete()` – pomocné CRUD metody

#### Router.php
Zpracovává HTTP požadavky a směruje je na příslušné controllery a metody podle definicí v `config/routes.php`. Podporuje dynamické parametry v URL.

#### Controller.php
Základní třída pro všechny controllery. Poskytuje:
- `requireAuth()` – kontrola přihlášení
- `requireRole()` – kontrola oprávnění
- `validateCsrfToken()` – ochrana proti CSRF útokům
- `uploadFile()` – nahrávání souborů
- `jsonResponse()` – vracení JSON odpovědí
- `sanitize()` – sanitizace vstupů

#### View.php
Wrapper pro Twig šablonovací systém. Umožňuje renderování pohledů a správu flash zpráv pro uživatele.

#### Auth.php
Správa autentizace uživatelů, včetně session managementu, přihlašování a kontroly oprávnění.

### Modely (`app/models/`)

#### User.php
Model pro práci s uživateli. Klíčové metody:
- `find($id)` – nalezení uživatele podle ID
- `findByEmail($email)`, `findByUsername($username)` – vyhledávání
- `create($data)`, `update($id, $data)`, `delete($id)` – CRUD operace
- `getAll($filters)` – načtení seznamu uživatelů s filtrováním
- `getLeaderboard($limit)` – žebříček podle bodů
- `incrementPoints($userId, $points)` – přičtení bodů
- `getStats($userId)` – statistiky uživatele

#### Chore.php
Model pro správu úkolů. Klíčové metody:
- `find($id)`, `create($data)`, `update($id, $data)`, `delete($id)` – CRUD
- `getAll($filters)` – seznam úkolů s filtrováním podle kategorie
- `assign($choreId, $userId)` – přiřazení úkolu uživateli
- `getUserChores($userId, $status)` – úkoly konkrétního uživatele
- `complete($assignmentId)` – označení úkolu jako splněného
- `getCategories()` – seznam všech kategorií
- `getCompletedAssignments($choreId)` – historie splnění úkolu
- `getListStats($filters)` – statistiky pro výpis úkolů

### Controllery (`app/controllers/`)

#### AuthController.php
Správa autentizace – přihlášení, registrace, odhlášení.

#### DashboardController.php
Hlavní přehled aplikace, zobrazení statistik a přehledu úkolů pro přihlášeného uživatele.

#### ChoreController.php
CRUD operace nad úkoly. Pouze manažeři a administrátoři mohou vytvářet/upravovat úkoly. Uživatelé mohou dokončovat úkoly.

#### AdminController.php
Administrátorské rozhraní – správa všech uživatelů (vytváření, úprava, deaktivace).

#### UserController.php
Správa uživatelského profilu – zobrazení, úprava údajů, nahrávání profilového obrázku.

#### LeaderboardController.php
Zobrazení žebříčku uživatelů seřazeného podle získaných bodů.

#### SseController.php
Server-Sent Events endpoint pro real-time aktualizace žebříčku bez nutnosti obnovování stránky.

#### ApiController.php
REST API endpointy pro AJAX komunikaci (např. dokončování úkolů, načítání dat).

### Pohledy (`app/views/`)

Všechny pohledy jsou implementovány pomocí Twig šablon. Využívají:
- Dědičnost šablon (`extends`)
- Bloky pro vkládání obsahu (`block`)
- Podmínky a cykly (`if`, `for`)
- Filtry pro formátování dat

---

## Seznam výchozích uživatelů

Po importu databáze (`sql/database.sql`) jsou v systému k dispozici tito testovací uživatelé:

| Email                  | Uživatelské jméno | Heslo     | Role      
|------------------------|-------------------|-----------|-----------
| admin@example.com      | admin             | password  | admin     
| manager@example.com    | manager           | password  | manager   
| user@example.com       | user              | password  | user      

**Poznámka:** Všechna hesla jsou hashována pomocí `password_hash()` s algoritmem `bcrypt`. Výchozí heslo pro všechny účty je **`password`**.

### Oprávnění rolí

- **admin** – plný přístup ke všem funkcím včetně správy uživatelů
- **manager** – vytváření a správa úkolů
- **user** – zobrazení, přebrání a dokončení úkolů, sledování vlastních statistik

---

## Závěr

Aplikace Chores Tracker představuje kompletní systém pro správu domácích úkolů s moderní architekturou MVC, real-time aktualizacemi a oprávněním na základě rolí. Projekt demonstruje znalosti PHP, MySQL, MVC architektury, práce s šablonami (Twig), zabezpečení webových aplikací (CSRF, password hashing, escaping) a interaktivních technologií (SSE, AJAX, WISIWYG editor).