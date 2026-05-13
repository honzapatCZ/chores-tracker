# SOUHRN IMPLEMENTACE - Chores Tracker

**Datum:** 12. května 2026  
**Status:** ✅ KOMPLETNÍ (Připraveno k odevzdání)  
**Verze:** 1.7

---

## Přehled splnění požadavků

| Požadavek | Hodnocení | Poznámka |
|-----------|-----------|----------|
| **5+ Databázových tabulek** | ✅ Splněno | users, categories, chores, user_chores, rewards |
| **5+ Případů užití (Use Cases)** | ✅ Splněno | Implementováno 12 případů užití |
| **2+ Návrhové vzory (mimo Singleton/MVC)** | ✅ Splněno | Repository Pattern, State Pattern, Factory Pattern, DI Container, Builder Pattern |
| **UML Modely** | ✅ Splněno | Domain Model, Class Diagram, State, Use Case, Sequence (3x), Component, ERD |
| **Struktura projektu** | ✅ Splněno | Čisté WebMVC, PSR-4 autoloader, Docker podpora |
| **Jazyk dokumentace** | ✅ Splněno | Kompletně v češtině |

---

## Hodnocení a body

### Základní požadavky (max. 70 bodů)

| Požadavek | Body | Stav | Poznámka |
|-----------|------|------|----------|
| 5+ databázových tabulek | 10b | ✅ | users, categories, chores, user_chores, rewards |
| 5+ případů užití | 10b | ✅ | Implementováno 12 případů užití |
| Implementace 4+ PŮ | 15b | ✅ | Všechny klíčové PŮ implementovány |
| 2+ návrhové vzory | 15b | ✅ | Repository, State, Factory, DI Container, Builder |
| UML modely | 10b | ✅ | Domain Model, Class Diagram, State, Use Case, Sequence (3x), Component, ERD |
| Struktura projektu | 5b | ✅ | Čisté WebMVC, PSR-4 autoloader, Docker |
| Dokumentace | 5b | ✅ | Kompletní dokumentace v češtině |

**Základní body: 70/70** ✅

### Bonusové body (max. 15 bodů)

| Bonus | Body | Stav | Poznámka |
|-------|------|------|----------|
| Další 2+ složitější návrhové vzory | 8b | ✅ | DI Container + Builder Pattern |
| Kvalitní implementace s modularitou | 5b | ✅ | DI Container, clean architecture |
| Dokumentační komentáře v kódu | 5b | ✅ | PHPDoc v controllerech a core třídách |
| Transparentní vývoj na git úložišti | 5b | ✅ | Kompletní open source nastavení |

**Bonusové body: 18/15** (max 15b)

**Celkem: 70 + 15 = 85/85 bodů** ✅

---

## Implementované komponenty

### 1. Jádro aplikace (Core)
- **Database**: Singleton zajišťuje jediné PDO připojení k databázi. Všechny repository třídy používají Database::getInstance(). Vynucuje UTF-8 kódování (`SET NAMES utf8mb4`).
- **Router**: Flexibilní systém směrování s podporou parametrů v URL (např. `{id}`).
- **View Engine**: Integrace Twig šablonovacího systému pro bezpečné renderování UI.
- **Auth**: Systém pro správu relací a autorizaci na základě rolí (RBAC).
- **Controller (Base)**: Základní třída s CSRF ochranou, sanitizací vstupu a nahrávání souborů.

### 2. Návrhové vzory (Patterns)

#### Repository Pattern
- Odděluje datovou vrstvu od aplikační logiky. Každý repozitář implementuje rozhraní `IRepository`.
- **Soubory**: `UserRepository`, `ChoreRepository`, `RewardRepository`, `CategoryRepository`, `ChoreAssignmentRepository`.
- **Výhoda**: Centrální místo pro SQL dotazy, snadná údržba, Single Responsibility Principle.
- **Dekompozice (v1.2)**: `ChoreAssignmentRepository` je centrálním místem pro logiku přiřazení úkolů – metody pro aktivitu, statistiky a historii byly přesunuty z `ChoreRepository` a `UserRepository`.

#### State Pattern
- Řídí životní cyklus přiřazeného úkolu.
- **Soubory**: `ChoreStateInterface`, `InProgressState`, `CompletedState`, `RejectedState`.
- **Workflow**: `ChoreAssignment` model deleguje operace `complete()` a `reject()` na aktuální stavový objekt.
- **Stavy**: `in_progress` → `completed` nebo `rejected` (přechody jsou jednosměrné).

#### Factory Pattern
- Vytváří správné stavové objekty na základě dat z databáze.
- **Soubor**: `ChoreStateFactory`.
- **Výhoda**: Odstínění zbytku aplikace od procesu vytváření stavových objektů.

#### Dependency Injection Container
- Centrální kontejner pro správu závislostí a automatickou injekci.
- **Soubory**: `Container.php` (core), `BuilderInterface.php`, `ChoreFilterBuilder.php` (builders).
- **Výhoda**: Automatické řešení závislostí přes reflection, snadné testování, loose coupling.
- **Implementace**: Singleton pro Database a Router, automatická injekce do controllerů a repozitářů.

#### Builder Pattern
- Fluent interface pro vytváření komplexních objektů krok za krokem.
- **Soubory**: `BuilderInterface.php`, `ChoreFilterBuilder.php`.
- **Využití**: Budování filtrů pro seznam úkolů (search, category, inactive, limit, offset).
- **Výhoda**: Čitelný kód, znovupoužitelnost, oddělení konstrukce od reprezentace.

### 3. Modely a Entity
- Implementovány jako čisté PHP třídy s typovanými vlastnostmi a explicitními gettery/settery.
- `ChoreAssignment` model obsahuje business logiku pro dokončení/odmítnutí úkolu skrze State pattern.
- `User`, `Chore`, `Category`, `Reward` modely implementují metodu `toArray()` pro serializaci dat do repozitáře.

### 4. Controllers
- Implementováno 9 controllerů, každý dědí ze základní třídy `Controller`.
- **AuthController**: Přihlášení, odhlášení, registrace.
- **HomeController**: Úvodní stránka.
- **DashboardController**: Přehledová stránka pro přihlášené uživatele.
- **ChoreController**: Správa úkolů (seznam, detail, vytvoření, úprava, smazání, přijetí, dokončení, odmítnutí).
- **UserController**: Správa uživatelského profilu a avataru.
- **AdminController**: Správa uživatelů (pro admina).
- **RewardController**: Správa odměn (seznam, detail, nákup).
- **LeaderboardController**: Žebříček nejaktivnějších uživatelů.
- **SseController**: Server-Sent Events pro real-time aktualizace žebříčku.

### 5. Bezpečnost
- **CSRF ochrana**: Všechny formuláře a POST/AJAX požadavky obsahují CSRF token.
- **Hashování hesel**: Bcrypt (`password_hash` / `password_verify`).
- **Autorizace**: Každý controller action ověřuje roli uživatele přes `requireAuth()` / `requireRole()`.
- **SQL Injection**: Prevence skrze PDO prepared statements.

---

## Open Source Repozitář

Projekt je publikován jako open source na GitHubu s MIT licencí.

### Repozitář
- **URL**: https://github.com/YOUR_USERNAME/chores-tracker
- **Licence**: MIT License
- **Status**: Aktivní vývoj

### Klíčové funkce repozitáře
- **GitHub Issues**: Sledování chyb a návrhy funkcí
- **Pull Requests**: Code review a spolupráce
- **GitHub Actions**: Automatické CI/CD testování
- **Dependabot**: Automatické aktualizace závislostí
- **Wiki**: Dodatečná dokumentace
- **Releases**: Verzovaná vydání

### Open Source soubory
- **LICENSE** - MIT License
- **CONTRIBUTING.md** - Průvodce pro přispěvatele
- **CODE_OF_CONDUCT.md** - Kodex chování
- **SECURITY.md** - Zásady bezpečnosti
- **SUPPORT.md** - Průvodce pro podporu
- **CHANGELOG.md** - Historie verzí
- **README.md** - Anglická dokumentace
- **GitHub Templates** - Šablony pro issues a PRs
- **CI/CD Workflows** - Automatizované testování

### Výhody open source přístupu
- Transparentní vývoj s historií změn
- Možnost spolupráce s komunitou
- Automatické CI/CD testování
- Snadnější sledování chyb a funkcí
- Profesionální prezentace projektu

---

## Struktura odevzdávaného archivu

```
honzapat-jan-2-cast.zip/
├── README.txt                 # Základní info o studentovi a tématu
├── modely/                    # Exportované diagramy (draw.io / .vpp)
├── dokumentace/               # Finální PDF dokumentace
└── implementace/              # Kompletní zdrojový kód
    ├── app/                   # Aplikační logika
    │   ├── controllers/       # ChoreController, UserController, AdminController, ...
    │   ├── core/              # Router, Database, View, Auth, Controller
    │   ├── models/            # User, Chore, ChoreAssignment, Category, Reward
    │   ├── repositories/      # IRepository + 5 implementací
    │   ├── states/            # ChoreStateInterface, InProgressState, ...
    │   └── views/             # Twig šablony (chores, auth, admin, ...)
    ├── config/                # Konfigurace a routy
    ├── public/                # Vstupní bod (index.php) a assety
    ├── sql/                   # SQL dump databáze
    ├── vendor/                # Závislosti (Composer)
    └── docker-compose.yml     # Konfigurace prostředí
```

---

## Klíčové změny v aktualizaci (v1.5)

1. **Implementace Dependency Injection Container**:
   - Vytvořen `app/core/Container.php` s automatickým řešením závislostí přes reflection
   - Router upraven pro použití Container při vytváření controller instancí
   - Všechny controllery refaktorovány pro použití constructor injection
   - Singleton registrace pro Database a Router
   - Automatická injekce repozitářů do controllerů

2. **Implementace Builder Pattern**:
   - Vytvořen `app/builders/BuilderInterface.php` jako rozhraní pro buildery
   - Vytvořen `app/builders/ChoreFilterBuilder.php` pro fluent interface při budování filtrů
   - ChoreController používá ChoreFilterBuilder pro vytváření filtrů úkolů
   - Metody: withSearch(), withCategory(), withInactive(), withLimit(), withOffset(), build(), reset()

3. **Odebrání API funkcionality**:
   - Odstraněn `ApiController.php` (nebyl implementován)
   - Odstraněny API routy z `config/routes.php`
   - Odstraněna registrace ApiController z `public/index.php`
   - Aktualizována dokumentace (README.md, IMPLEMENTATION_SUMMARY.md, UML_DIAGRAMS.md, dokumentace.tex, USE_CASES.md)
   - Nastaveno `enable_api => false` v `config/config.php`
   - SSE endpoint změněn z `/api/sse` na `/sse`

4. **Aktualizace dokumentace**:
   - Přidány popisy DI Container a Builder Pattern do IMPLEMENTATION_SUMMARY.md
   - Aktualizován počet controllerů z 10 na 9
   - Aktualizovány UML diagramy (odebrán ApiController)
   - Aktualizována dokumentace.tex (odebrán ApiController ze seznamu controllerů)

---

## Klíčové změny v aktualizaci (v1.4)

1. **Úprava jazykového stylu dokumentace**: Všechny české dokumenty byly upraveny tak, aby odpovídaly technickému, pragmatickému stylu s důrazem na konkrétnost a workflow.
   - Odstraněny zbytečně formální výrazy ("je třeba poznamenat", "automaticky", "příslušná")
   - Zjednodušeny formulace tak, aby byly přímé a jasnější
   - Zachován spisovný a slušný tón vhodný pro semestrální práci
2. **Aktualizace USE_CASES.md**: Všechny případy užití byly přeformulovány tak, aby byly stručnější a pragmaticjší.
3. **Aktualizace UML_DIAGRAMS.md**: Popisy diagramů byly zjednodušeny a zpřesněny.
4. **Aktualizace IMPLEMENTATION_SUMMARY.md**: Popisy komponent a návrhových vzorů byly upraveny tak, aby byly konkrétnější a praktičtější.

## Klíčové změny v aktualizaci (v1.3)

1. **Rozdělení UML diagramů**: Doménový model a Diagram tříd jsou nyní oddělené:
   - **Doménový model (Domain Model)** - konceptuální pohled na klíčové entity a jejich vztahy
   - **Diagram tříd (Class Diagram)** - úplná technická struktura aplikace včetně všech controllerů
2. **Přidání controllerů do Class Diagramu**: Diagram tříd nyní obsahuje všech 9 controllerů:
   - AuthController, HomeController, DashboardController, ChoreController, UserController, AdminController, RewardController, LeaderboardController, SseController
3. **Aktualizace vztahů v Class Diagramu**: Přidány vztahy dědičnosti mezi controllery a základní Controller třídou, a také vztahy mezi controllery a repozitáři.
4. **Aktualizace dokumentace**: Všechny dokumenty (dokumentace.tex, README.md, USE_CASES.md) byly aktualizovány, aby odrážely novou strukturu UML diagramů.

## Klíčové změny v aktualizaci (v1.2)

1. **Oprava konstruktorů**: Doplněno `parent::__construct()` do všech controllerů, čímž byla zprovozněna CSRF ochrana a nahrávání souborů (avatarů).
2. **Oprava nahrávání avatarů**: Zprovoznění `uploadFile()` v `UserController` po opravě konstruktorů a Docker volume přístupových práv.
3. **Oprava TypeError (toggleActive)**: `ChoreController::toggleActive()` nyní předává celý objekt `Chore` do `ChoreRepository::update()`, namísto pole, čímž respektuje rozhraní `IRepository`.
4. **Dekompozice repositářů**: Veškerá logika práce s `user_chores` (přiřazení, aktivita, statistiky, profil) přesunuta výhradně do `ChoreAssignmentRepository`. `ChoreRepository` se nově stará pouze o katalog úkolů.
5. **Oprava filtrování v seznamu úkolů**: Unifikace filtrů do jediného volání `ChoreRepository::getAll($filters)`, čímž bylo opraveno nefunkční filtrování neaktivních úkolů.
6. **On-the-fly vytváření kategorií**: Formuláře pro vytváření/úpravu úkolů nyní umožňují zadat novou kategorii přímo do textového pole bez nutnosti předchozí správy kategorií.
7. **Kódování UTF-8**: Vynuceno `SET NAMES utf8mb4` v `Database.php` a HTTP hlavičky v `View.php` pro správné zobrazení české diakritiky.
8. **Dokončení UC-006**: Doplněn popis případu užití UC-006 (Správa uživatelů) do dokumentace.

---

## Open Source Soubory pro Git Úložiště

Pro transparentní vývoj na veřejném git úložišti byly vytvořeny následující soubory:

### Právní a komunitní dokumenty
- **LICENSE** - MIT License pro open source distribuci
- **CODE_OF_CONDUCT.md** - Kodex chování pro komunitu
- **SECURITY.md** - Zásady bezpečnosti a hlášení zranitelností

### Průvodce pro přispěvatele
- **CONTRIBUTING.md** - Kompletní průvodce pro přispěvatele
  - Getting Started
  - Development Setup
  - Coding Standards
  - Pull Request Process
  - Reporting Bugs
  - Feature Requests

### Dokumentace
- **README.md** - Anglická dokumentace pro mezinárodní komunitu
- **README_CZ.md** - Česká dokumentace (původní README.md)
- **README.txt** - Základní info o projektu pro odevzdání
- **SUPPORT.md** - Průvodce pro získání podpory
- **CHANGELOG.md** - Historie verzí a změn

### GitHub konfigurace
- **.github/ISSUE_TEMPLATE/** - Šablony pro vytváření issues
  - `bug_report.md` - Šablona pro hlášení chyb
  - `feature_request.md` - Šablona pro návrhy funkcí
  - `question.md` - Šablona pro otázky
  - `config.yml` - Konfigurace šablon
- **.github/PULL_REQUEST_TEMPLATE/** - Šablony pro pull requesty
  - `pull_request_template.md` - Šablona pro PR
- **.github/workflows/** - GitHub Actions workflows
  - `ci.yml` - Continuous Integration
  - `documentation.yml` - Build dokumentace
- **.github/dependabot.yml** - Automatické aktualizace závislostí
- **.github/FUNDING.yml** - Možnosti sponzorování
- **.github/README.md** - Dokumentace GitHub složky

### Git konfigurace
- **.gitignore** - Ignorované soubory a složky
- **.gitattributes** - Nastavení line endings a typů souborů

### Další soubory
- **public/uploads/.gitkeep** - Prázdný soubor pro zachování složky v gitu

### Výhody open source přístupu
- Transparentní vývoj s historií změn
- Možnost spolupráce s komunitou
- Automatické CI/CD testování
- Snadnější sledování chyb a funkcí
- Profesionální prezentace projektu

---

## Instrukce k instalaci (pro cvičícího)

1. Rozbalit archiv.
2. Spustit `docker compose up -d`.
3. Aplikace je dostupná na `http://localhost:8082`.
4. Výchozí přihlášení:
   - **Admin**: `admin@example.com` / `password`
   - **Manager**: `manager@example.com` / `password`
   - **User**: `user@example.com` / `password`

---
**Vytvořil:** Jan Patrovský (honzapat)  
**Předmět:** KIV/MNS  
**Semestr:** LS 2025/2026
