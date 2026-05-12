# SOUHRN IMPLEMENTACE - Chores Tracker

**Datum:** 12. května 2026  
**Status:** ✅ KOMPLETNÍ (Připraveno k odevzdání)  
**Verze:** 1.2

---

## Přehled splnění požadavků

| Požadavek | Hodnocení | Poznámka |
|-----------|-----------|----------|
| **5+ Databázových tabulek** | ✅ Splněno | users, categories, chores, user_chores, rewards |
| **5+ Případů užití (Use Cases)** | ✅ Splněno | Implementováno 12 případů užití |
| **2+ Návrhové vzory (mimo Singleton/MVC)** | ✅ Splněno | Repository Pattern, State Pattern, Factory Pattern |
| **UML Modely** | ✅ Splněno | Class, State, Use Case, Sequence (3x), Component, ERD |
| **Struktura projektu** | ✅ Splněno | Čisté WebMVC, PSR-4 autoloader, Docker podpora |
| **Jazyk dokumentace** | ✅ Splněno | Kompletně v češtině |

---

## Implementované komponenty

### 1. Jádro aplikace (Core)
- **Database**: Implementováno jako Singleton (zajišťuje jediné spojení k DB). Vynucuje UTF-8 kódování (`SET NAMES utf8mb4`).
- **Router**: Flexibilní systém směrování s podporou parametrů v URL (např. `{id}`).
- **View Engine**: Integrace Twig šablonovacího systému pro bezpečné renderování UI.
- **Auth**: Systém pro správu relací a autorizaci na základě rolí (RBAC).
- **Controller (Base)**: Základní třída s CSRF ochranou, sanitizací vstupu a nahrávání souborů.

### 2. Návrhové vzory (Patterns)

#### Repository Pattern
- Odděluje datovou vrstvu od aplikační logiky. Každý repozitář implementuje rozhraní `IRepository`.
- **Soubory**: `UserRepository`, `ChoreRepository`, `RewardRepository`, `CategoryRepository`, `ChoreAssignmentRepository`.
- **Výhoda**: Centrální místo pro všechny SQL dotazy, snadná údržba, Single Responsibility Principle.
- **Decomposition (v1.2)**: `ChoreAssignmentRepository` je nyní centrálním místem pro veškerou logiku přiřazení úkolů – metody pro aktivitu, statistiky a historii byly přesunuty z `ChoreRepository` a `UserRepository`.

#### State Pattern (Stav)
- Řídí komplexní životní cyklus přiřazeného úkolu.
- **Soubory**: `ChoreStateInterface`, `InProgressState`, `CompletedState`, `RejectedState`.
- **Workflow**: `ChoreAssignment` model deleguje operace `complete()` a `reject()` na aktuální stavový objekt.
- **Stavy**: `in_progress` → `completed` nebo `rejected` (přechody jsou jednosměrné).

#### Factory Pattern (Továrna)
- Zajišťuje vytváření správných stavových objektů na základě dat z databáze.
- **Soubor**: `ChoreStateFactory`.
- **Výhoda**: Odstínění zbytku aplikace od procesu vytváření komplexních stavových objektů.

### 3. Modely a Entity
- Implementovány jako čisté PHP třídy s typovanými vlastnostmi a explicitními gettery/settery.
- `ChoreAssignment` model obsahuje business logiku pro dokončení/odmítnutí úkolu skrze State pattern.
- `User`, `Chore`, `Category`, `Reward` modely implementují metodu `toArray()` pro serializaci dat do repozitáře.

### 4. Bezpečnost
- **CSRF ochrana**: Všechny formuláře a POST/AJAX požadavky obsahují CSRF token.
- **Hashování hesel**: Bcrypt (`password_hash` / `password_verify`).
- **Autorizace**: Každý controller action ověřuje roli uživatele přes `requireAuth()` / `requireRole()`.
- **SQL Injection**: Prevence skrze PDO prepared statements.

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

## Klíčové změny v aktualizaci (v1.2)

1. **Oprava konstruktorů**: Doplněno `parent::__construct()` do všech controllerů, čímž byla zprovozněna CSRF ochrana a nahrávání souborů (avatarů).
2. **Oprava nahrávání avatarů**: Zprovoznění `uploadFile()` v `UserController` po opravě konstruktorů a Docker volume přístupových práv.
3. **Oprava TypeError (toggleActive)**: `ChoreController::toggleActive()` nyní předává celý objekt `Chore` do `ChoreRepository::update()`, namísto pole, čímž respektuje rozhraní `IRepository`.
4. **Dekompozice repositářů**: Veškerá logika práce s `user_chores` (přiřazení, aktivita, statistiky, profil) přesunuta výhradně do `ChoreAssignmentRepository`. `ChoreRepository` se nově stará pouze o katalog úkolů.
5. **Oprava filtrování v seznamu úkolů**: Unifikace filtrů do jediného volání `ChoreRepository::getAll($filters)`, čímž bylo opraveno nefunkční filtrování neaktivních úkolů.
6. **On-the-fly vytváření kategorií**: Formuláře pro vytváření/úpravu úkolů nyní umožňují zadat novou kategorii přímo do textového pole bez nutnosti předchozí správy kategorií.
7. **Kódování UTF-8**: Vynuceno `SET NAMES utf8mb4` v `Database.php` a HTTP hlavičky v `View.php` pro správné zobrazení české diakritiky.

---

## Instrukce k instalaci (pro cvičícího)

1. Rozbalit archiv.
2. Spustit `docker-compose up -d`.
3. Aplikace je dostupná na `http://localhost:8082`.
4. Výchozí přihlášení:
   - **Admin**: `admin@example.com` / `password`
   - **Manager**: `manager@example.com` / `password`
   - **User**: `user@example.com` / `password`

---
**Vytvořil:** Jan Paták (honzapat)  
**Předmět:** KIV/MNS  
**Semestr:** LS 2025/2026
