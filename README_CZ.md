# Chores Tracker - Aplikace pro správu úkolů

## 📋 Přehled projektu

Chores Tracker je komplexní webová aplikace vytvořená v PHP s MySQL databází, která spravuje úkoly a odměny v domácnosti nebo týmu. Aplikace implementuje moderní software engineering principy včetně **Repository Pattern**, **State Pattern**, **Factory Pattern**, **Dependency Injection Container**, **Builder Pattern** a **MVC architektury**.

## 🎯 Hlavní Features

- ✅ **Autentifikace a autorizace** - Login s e-mailem a heslem, role-based access control
- ✅ **Správa úkolů** - Vytváření, přiřazování, sledování úkolů
- ✅ **Bodový systém** - Automatické přidělování bodů za hotové úkoly
- ✅ **Odměny** - Nákup odměn za body
- ✅ **Kategorizace** - Organizace úkolů do kategorií
- ✅ **Leaderboard** - Žebříček nejaktivnějších uživatelů
- ✅ **State Machine** - Automatická správa stavů úkolů
- ✅ **Repository Pattern** - Abstrakce datové vrstvy
- ✅ **Dependency Injection** - Automatické řešení závislostí
- ✅ **Builder Pattern** - Fluent interface pro komplexní objekty
## 🏗️ Architektura

```
app/
├── controllers/      # Řadiče (Application Logic)
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── ChoreController.php
│   ├── DashboardController.php
│   ├── HomeController.php
│   ├── LeaderboardController.php
│   ├── RewardController.php
│   ├── SseController.php
│   └── UserController.php
├── models/          # Datové modely (Business Logic)
│   ├── Category.php
│   ├── Chore.php
│   ├── ChoreAssignment.php
│   ├── Reward.php
│   ├── User.php
│   └── UserChore.php
├── repositories/    # Repository Pattern (Data Access)
│   ├── CategoryRepository.php
│   ├── ChoreAssignmentRepository.php
│   ├── ChoreRepository.php
│   ├── IRepository.php
│   ├── RepositoryInterface.php
│   ├── RewardRepository.php
│   ├── UserChoreRepository.php
│   └── UserRepository.php
├── states/          # State Pattern (State Management)
│   ├── ChoreStateInterface.php
│   ├── ChoreStateFactory.php
│   ├── InProgressState.php
│   ├── CompletedState.php
│   └── RejectedState.php
├── builders/        # Builder Pattern
│   ├── BuilderInterface.php
│   └── ChoreFilterBuilder.php
├── views/           # Šablony (Presentation Layer)
├── core/            # Základní komponenty
│   ├── Auth.php
│   ├── Container.php
│   ├── Controller.php
│   ├── Database.php
│   ├── Router.php
│   └── View.php
└── uploads/         # Uživatelské soubory

config/
├── config.php       # Konfigurace aplikace
└── routes.php       # URL routy

public/             # Veřejně přístupné soubory
├── index.php       # Entry point
└── assets/         # CSS, JS, images

sql/
└── database.sql    # Schéma databáze

docker/             # Docker konfigurace
docker-compose.yml  # Docker Compose soubor
```

## 💾 Datový model

### Tabulky (5+)

1. **users** - Uživatelé systému
   - id, email, username, password_hash, role, points, is_active, created_at

2. **categories** - Kategorie úkolů
   - id, name, color, created_at

3. **chores** - Úkoly
   - id, title, description, points, category_id, frequency, created_by, is_active, created_at

4. **user_chores** - Přiřazené úkoly (MN:MN relace)
   - id, user_id, chore_id, status, assigned_at, completed_at

5. **rewards** - Odměny pro body
   - id, title, description, cost_points, is_active, created_by, created_at

## 📚 Dokumentace

Projekt obsahuje komplexní dokumentaci v češtině:

- **[zadani.md](zadani.md)** - Zadání projektu z předmětu KIV/MNS
- **[USE_CASES.md](USE_CASES.md)** - Detailní specifikace 12 případů užití
- **[UML_DIAGRAMS.md](UML_DIAGRAMS.md)** - Kompletní UML diagramy:
  - **Doménový model (Domain Model)** - konceptuální pohled na klíčové entity a jejich vztahy
  - **Diagram tříd (Class Diagram)** - úplná technická struktura aplikace včetně všech controllerů
  - **Stavový diagram** - životní cyklus přiřazeného úkolu
  - **Diagram případů užití** - vizuální reprezentace všech PŮ
  - **Sekvenční diagramy** - průběh klíčových PŮ (dokončení úkolu, nákup odměny, přihlášení)
  - **Diagram komponent** - architektura aplikace
  - **ERD diagram** - datový model databáze
- **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Přehled implementace a splnění zadání
- **[dokumentace.tex](dokumentace.tex)** - LaTeX zdroj pro finální PDF dokumentaci

## 🎨 Design Patterns

### 1. Repository Pattern
Abstrakce přístupu k datům s jednotným rozhraním `RepositoryInterface`.

```php
// Příklad
$userRepository = new UserRepository();
$user = $userRepository->find($id);
$users = $userRepository->getAll();
```

**Třídy:**
- `RepositoryInterface` - Kontrakt
- `UserRepository` - Správa uživatelů
- `ChoreRepository` - Správa úkolů
- `RewardRepository` - Správa odměn

### 2. State Pattern
Správa stavů životního cyklu úkolu s polymorfismem.

```php
// Stavy
- InProgressState  // Úkol v přiřazení
- CompletedState   // Úkol dokončen
- RejectedState    // Úkol odmítnut
```

**Workflow:**
```
in_progress --complete()--> completed
in_progress --reject()----> rejected
```

### 3. Factory Pattern
`ChoreStateFactory` pro vytváření stavů.

### 4. Dependency Injection Container
Centrální kontejner pro správu závislostí s automatickou injekcí.

```php
// Příklad
$container = new Container();
$container->bind(UserRepository::class);
$userRepository = $container->make(UserRepository::class);
```

**Třídy:**
- `Container` - DI Container s automatickým řešením závislostí
- Všechny controllery používají constructor injection
- Singleton registrace pro Database a Router

### 5. Builder Pattern
Fluent interface pro vytváření komplexních objektů.

```php
// Příklad
$filters = ChoreFilterBuilder::create()
    ->withSearch('nákup')
    ->withCategory(1)
    ->withInactive(false)
    ->build();
```

**Třídy:**
- `BuilderInterface` - Rozhraní pro buildery
- `ChoreFilterBuilder` - Builder pro filtry úkolů

```php
$state = ChoreStateFactory::create('in_progress');
```

### 4. MVC Pattern
Oddělení dat (Model), logiky (Controller) a prezentace (View).

## 🚀 Instalace a spuštění

### Předpoklady
- Docker & Docker Compose
- PHP 8.0+
- MySQL 8.0+

### Instalace

1. **Klonujte repozitář**
```bash
git clone <repository-url>
cd php
```

2. **Spusťte aplikaci**
```bash
docker-compose up -d
```

3. **Inicializujte databázi**
```bash
# Databáze se vytvoří automaticky
# Testovací data jsou v sql/database.sql
```

4. **Přístup k aplikaci**
```
http://localhost:8080
```

### Testovací účty

- **Admin**: admin@example.com / password
- **Manager**: manager@example.com / password
- **User**: user@example.com / password

## 📚 Dokumentace

### Soubory dokumentace
- `DOCUMENTATION.md` - Kompletní technická dokumentace
- `USE_CASES.md` - 8 use cases s alternativními scénáři
- `UML_DIAGRAMS.md` - UML diagramy (Class, State, Use Case, Sequence, ERD)

### Use Cases (UC)

| ID | Název | Aktor |
|---|---|---|
| UC-001 | Přihlášení uživatele | Uživatel |
| UC-002 | Přiřazení úkolu | Manager |
| UC-003 | Dokončení úkolu | Uživatel |
| UC-004 | Odmítnutí úkolu | Uživatel |
| UC-005 | Vytvoření odměny | Manager |
| UC-006 | Nákup odměny | Uživatel |
| UC-007 | Vytvoření kategorie | Admin |
| UC-008 | Prohlížení leaderboardu | Uživatel |

## 🔧 Konfiguraci

### config/config.php
```php
// Databázové připojení
define('DB_HOST', 'mysql');
define('DB_NAME', 'chores_tracker');
define('DB_USER', 'root');
define('DB_PASSWORD', 'password');

// Aplikace
define('APP_NAME', 'Chores Tracker');
define('APP_URL', 'http://localhost:8080');
```

### docker-compose.yml
```yaml
services:
  web:
    image: php:8.1-apache
    ports:
      - "8080:80"
    
  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: chores_tracker
```

## 🔐 Bezpečnost

- ✅ Hesla hashovaná bcrypt
- ✅ Parametrizované SQL dotazy (SQL Injection prevention)
- ✅ Role-based access control (RBAC)
- ✅ Session management
- ✅ Input validation a sanitizace

## 📊 Workflow - Příklad

### Přiřazení a dokončení úkolu

```mermaid
sequenceDiagram
    actor Manager
    participant App as ChoreController
    participant DB as Database
    actor User
    
    Manager->>App: Přiřadí úkol
    App->>DB: INSERT user_chores (status=in_progress)
    
    User->>App: Stiskne "Dokončit"
    App->>App: ChoreAssignment::complete()
    App->>App: InProgressState::complete()
    DB->>DB: UPDATE status=completed
    DB->>DB: UPDATE user points
    App->>User: ✅ Hotovo!
```

## 📝 Terminologie (Czech ↔ English)

| Česky | Anglicky | Třída |
|-------|----------|-------|
| Uživatel | User | `User` |
| Úkol | Chore | `Chore` |
| Odměna | Reward | `Reward` |
| Kategorie | Category | `Category` |
| Body | Points | `User::points` |
| Status | Status | `ChoreAssignment::status` |

## 🧪 Testování

```bash
# Unit testy (doporučeno PHPUnit)
./vendor/bin/phpunit

# Lint PHP
php -l app/models/*.php
php -l app/controllers/*.php
```

## 📦 Dependences

- **PHP 8.0+**
- **MySQL 8.0+**
- **Twig 3.0+** (šablonování)
- **Bootstrap 5** (CSS framework)

## 🤝 Příspěvky

Příspěvky jsou vítány! Prosím vytvořte pull request nebo issue.

## 📄 Licence

Projekt je vytvořen pro vzdělávací účely - KIV/MNS/MNS (2025/2026).

## 👤 Autor

**Jan Patrovský**    
**Datum:** 11. května 2026

---

## 📞 Podpora

Pro otázky nebo problémy kontaktujte vedoucího projektu.

### Úsečné příkazy

```bash
# Build aplikace
docker-compose up --build

# Zastavit aplikaci
docker-compose down

# Zobrazit logy
docker-compose logs -f web

# Přístup do MySQL
docker-compose exec mysql mysql -u root -p chores_tracker

# Přístup do PHP containeru
docker-compose exec web bash
```

---

**Poslední aktualizace:** 11. května 2026

