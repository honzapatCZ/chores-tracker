# UML Diagramy - Chores Tracker

---

## 1. Doménový model (Domain Model)

**Účel:** Zachycuje klíčové doménové entity a jejich vztahy. Používá se pro pochopení domény aplikace.

**Použití:** První část zadání - specifikace a modely pro základ aplikace.

```mermaid
classDiagram
    class User {
        +id: int
        +email: string
        +username: string
        +role: enum
        +points: int
        +is_active: boolean
        +přijmoutÚkol()
        +dokončitÚkol()
        +odmítnoutÚkol()
        +koupitOdměnu()
    }

    class Chore {
        +id: int
        +title: string
        +description: string
        +points: int
        +frequency: enum
        +estimated_time: int
        +is_active: boolean
    }

    class ChoreAssignment {
        +id: int
        +status: enum
        +assigned_at: timestamp
        +completed_at: timestamp
        +dokončit()
        +odmítnout()
    }

    class Category {
        +id: int
        +name: string
        +color: string
    }

    class Reward {
        +id: int
        +title: string
        +description: string
        +cost_points: int
        +is_active: boolean
    }

    %% Vztahy mezi doménovými entitami
    User "1" --> "*" Chore : vytváří (Manager/Admin)
    User "1" --> "*" ChoreAssignment : přijímá
    User "1" --> "*" Reward : čerpá
    Chore "1" --> "*" ChoreAssignment : je přiřazen jako
    Category "1" --> "*" Chore : kategorizuje
    Reward "*" --> "1" User : vytváří (Manager/Admin)
```

**Popis doménových entit:**
- **User**: Uživatel systému s rolí (User, Manager, Admin). Může přijímat, dokončovat a odmítat úkoly a čerpat odměny.
- **Chore**: Úkol v systému s body, frekvencí a odhadovaným časem.
- **ChoreAssignment**: Přiřazení úkolu uživateli se stavem (in_progress, completed, rejected).
- **Category**: Kategorie pro organizaci úkolů.
- **Reward**: Odměna, kterou si uživatel může koupit za body.

---

## 2. Diagram tříd (Class Diagram)

**Účel:** Úplná technická struktura aplikace včetně všech implementovaných tříd, rozhraní, repozitářů a návrhových vzorů.

**Použití:** Druhá část zadání - implementace s návrhovými vzory.

```mermaid
classDiagram
    %% Domain Models
    class User {
        -id: int
        -email: string
        -username: string
        -password_hash: string
        -role: enum
        -points: int
        -is_active: boolean
        -profile_image: string
        +setPoints(points)
        +toArray()
    }

    class Chore {
        -id: int
        -title: string
        -description: string
        -points: int
        -category_id: int
        -frequency: enum
        -estimated_time: int
        -is_active: boolean
        +setTitle(title)
        +setIsActive(value)
        +toArray()
    }

    class ChoreAssignment {
        -id: int
        -user_id: int
        -chore_id: int
        -status: enum
        -assigned_at: timestamp
        -completed_at: timestamp
        -username: string
        -profile_image: string
        +complete()
        +reject()
        +getState()
        +toArray()
    }

    class Category {
        -id: int
        -name: string
        -color: string
        +isValidName()
        +isValidColor()
        +toArray()
    }

    class Reward {
        -id: int
        -title: string
        -description: string
        -cost_points: int
        -is_active: boolean
        +isActive()
        +toArray()
    }

    %% Core Components
    class Database {
        -instance: Database
        -connection: PDO
        +getInstance()
        +query(sql, params)
        +fetch(sql, params)
        +fetchAll(sql, params)
        +insert(table, data)
        +update(table, data, where, params)
        +beginTransaction()
        +commit()
        +rollback()
    }

    class Router {
        -routes: array
        +addRoute(method, path, handler)
        +dispatch()
    }

    class View {
        -twig: Twig
        +render(template, data)
        +addFlashMessage(type, message)
    }

    class Auth {
        +login(email, password)
        +logout()
        +check()
        +user()
        +isManager()
        +isAdmin()
    }

    class Controller {
        +requireAuth()
        +requireRole(role)
        +validateCsrfToken()
        +sanitize(input)
        +jsonResponse(data, status)
    }

    class Container {
        -bindings: array
        -instances: array
        +bind(abstract, concrete)
        +make(abstract)
        +singleton(abstract, concrete)
    }

    %% Controllers
    class AuthController {
        +login()
        +logout()
        +register()
    }

    class HomeController {
        +index()
    }

    class DashboardController {
        +index()
    }

    class ChoreController {
        +list()
        +myChores()
        +show(params)
        +create()
        +edit(params)
        +store()
        +update(params)
        +delete(params)
        +take(params)
        +complete(params)
        +reject(params)
        +toggleActive(params)
    }

    class UserController {
        +profile()
        +editProfile()
        +uploadAvatar()
    }

    class AdminController {
        +users()
        +editUser(params)
        +updateUser(params)
    }

    class RewardController {
        +list()
        +show(params)
        +claim(params)
    }

    class LeaderboardController {
        +index()
    }

    class ApiController {
        +getChores()
        +getChore(params)
        +getPublicStats()
        +notFound()
    }

    class SseController {
        +stream()
    }

    %% Repository Interface
    class IRepository {
        <<interface>>
        +find(id)
        +getAll(filters)
        +create(entity)
        +update(entity)
        +delete(id)
        +count()
    }

    %% Repository Implementations
    class UserRepository {
        -db: Database
        +findByEmail(email)
        +findByUsername(username)
        +getLeaderboard(limit)
        +incrementPoints(userId, amount)
        +getProfileStats(userId)
    }

    class ChoreRepository {
        -db: Database
        +getAll(filters)
        +getByCategory(categoryId)
        +getPopularChores(limit)
        +getStatistics(filters)
        +getChoreStatsByCategory()
    }

    class ChoreAssignmentRepository {
        -db: Database
        +getChoreAssignments(userId, status)
        +assign(userId, choreId)
        +complete(ChoreAssignmentId)
        +reject(ChoreAssignmentId)
        +hasChore(userId, choreId)
        +countByStatus(userId)
        +getAssignment(choreId, userId, status)
        +getActiveAssignmentsForUser(userId, choreIds)
        +getCompletedAssignments(choreId)
        +getChoreActivity(choreId)
        +getChoreStats(choreId)
        +getProfileStats(userId)
        +getRecentAchievements(userId, limit)
        +getFavoriteCategories(userId, limit)
    }

    class CategoryRepository {
        -db: Database
        +findByName(name)
        +getAll()
    }

    class RewardRepository {
        -db: Database
        +getActive()
        +find(id)
    }

    %% State Pattern
    class ChoreStateInterface {
        <<interface>>
        +getName()
        +canComplete()
        +canReject()
        +complete(ChoreAssignmentId)
        +reject(ChoreAssignmentId)
    }

    class InProgressState {
        +complete(ChoreAssignmentId)
        +reject(ChoreAssignmentId)
    }

    class CompletedState {
        +canComplete() false
        +canReject() false
    }

    class RejectedState {
        +canComplete() false
        +canReject() false
    }

    class ChoreStateFactory {
        +create(stateName) ChoreStateInterface
    }

    %% Builder Pattern
    class BuilderInterface {
        <<interface>>
        +build()
    }

    class ChoreFilterBuilder {
        -filters: array
        +create() ChoreFilterBuilder
        +withSearch(search) ChoreFilterBuilder
        +withCategory(categoryId) ChoreFilterBuilder
        +withInactive(showInactive) ChoreFilterBuilder
        +build() array
    }

    %% Domain relationships
    User "1" -- "*" Chore : creates
    User "1" -- "*" ChoreAssignment : assigned
    User "1" -- "*" Reward : creates/claims
    Chore "1" -- "*" ChoreAssignment : contains
    Category "1" -- "*" Chore : categorizes

    %% Repository -> Entity mapping
    UserRepository ..> User : manages
    ChoreRepository ..> Chore : manages
    ChoreAssignmentRepository ..> ChoreAssignment : manages
    RewardRepository ..> Reward : manages
    CategoryRepository ..> Category : manages

    %% DB interaction
    UserRepository o-- Database
    ChoreRepository o-- Database
    ChoreAssignmentRepository o-- Database
    RewardRepository o-- Database
    CategoryRepository o-- Database

    %% Repository relationships
    IRepository <|.. UserRepository
    IRepository <|.. ChoreRepository
    IRepository <|.. ChoreAssignmentRepository
    IRepository <|.. RewardRepository
    IRepository <|.. CategoryRepository

    %% State relationships
    ChoreStateInterface <|.. InProgressState
    ChoreStateInterface <|.. CompletedState
    ChoreStateInterface <|.. RejectedState
    ChoreStateFactory --> ChoreStateInterface
    ChoreAssignment --> ChoreStateFactory : uses

    %% Builder relationships
    BuilderInterface <|.. ChoreFilterBuilder
    ChoreController ..> ChoreFilterBuilder : uses

    %% Core dependencies
    Controller o-- Auth
    Controller o-- View
    Router --> Controller
    Container --> Controller : resolves

    %% Controller inheritance
    Controller <|-- AuthController
    Controller <|-- HomeController
    Controller <|-- DashboardController
    Controller <|-- ChoreController
    Controller <|-- UserController
    Controller <|-- AdminController
    Controller <|-- RewardController
    Controller <|-- LeaderboardController
    Controller <|-- ApiController
    Controller <|-- SseController

    %% Controller -> Repository dependencies
    AuthController ..> UserRepository : uses
    ChoreController ..> ChoreRepository : uses
    ChoreController ..> ChoreAssignmentRepository : uses
    ChoreController ..> UserRepository : uses
    ChoreController ..> CategoryRepository : uses
    UserController ..> UserRepository : uses
    UserController ..> ChoreAssignmentRepository : uses
    AdminController ..> UserRepository : uses
    RewardController ..> RewardRepository : uses
    RewardController ..> UserRepository : uses
    LeaderboardController ..> UserRepository : uses
    ApiController ..> ChoreRepository : uses
    ApiController ..> UserRepository : uses
    SseController ..> UserRepository : uses
```

**Popis vrstev architektury:**
- **Domain Models**: User, Chore, ChoreAssignment, Category, Reward - doménové entity
- **Core Components**: Database, Router, View, Auth, Controller, Container - základní komponenty frameworku
- **Controllers**: AuthController, HomeController, DashboardController, ChoreController, UserController, AdminController, RewardController, LeaderboardController, ApiController, SseController - aplikační logika
- **Repository Layer**: UserRepository, ChoreRepository, ChoreAssignmentRepository, RewardRepository, CategoryRepository - datová vrstva
- **State Pattern**: ChoreStateInterface, InProgressState, CompletedState, RejectedState, ChoreStateFactory - řízení stavů úkolů
- **Builder Pattern**: BuilderInterface, ChoreFilterBuilder - tvorba komplexních filtrů

---

## Stavový diagram (Životní cyklus úkolu)

```mermaid
stateDiagram-v2
    [*] --> InProgress: assign()
    
    InProgress --> Completed: complete()
    InProgress --> Rejected: reject()
    
    Completed --> [*]
    Rejected --> [*]
    
    note right of InProgress
        Uživatel pracuje na úkolu
        Lze: dokončit, odmítnout
        Body: nebyly přiděleny
    end note
    
    note right of Completed
        Úkol byl dokončen
        Uživatel obdržel body
        Nelze: měnit stav
    end note
    
    note right of Rejected
        Úkol byl odmítnut
        Uživatel obdržel 0 bodů
        Nelze: měnit stav
    end note
```

---

## Diagram případů užití (Use Case Diagram)

```mermaid
graph LR
    Uživatel((Uživatel))
    Manager((Manager))
    Admin((Admin))

    %% Hierarchie aktorů
    Manager ---|inherits| Uživatel
    Admin ---|inherits| Manager

    UC1(UC-001: Přihlášení uživatele)
    UC2(UC-002: Odhlášení ze systému)
    UC3(UC-003: Prohlížení Dashboardu)
    UC4(UC-004: Prohlížení seznamu úkolů)
    UC5(UC-005: Prohlížení detailu úkolu)
    UC6(UC-006: Přijetí úkolu)
    UC7(UC-007: Dokončení úkolu)
    UC8(UC-008: Odmítnutí úkolu)
    UC9(UC-009: Prohlížení Moje úkoly)
    UC10(UC-010: Filtrace a vyhledávání úkolů)
    UC11(UC-011: Správa úkolů CRUD)
    UC12(UC-012: Prohlížení profilu)
    UC13(UC-013: Úprava profilu a Avatar)
    UC14(UC-014: Prohlížení odměn)
    UC15(UC-015: Detail odměny)
    UC16(UC-016: Nákup odměny)
    UC17(UC-017: Správa odměn CRUD)
    UC18(UC-018: Prohlížení žebříčku)
    UC19(UC-019: Real-time aktualizace žebříčku)
    UC20(UC-020: Správa uživatelů CRUD)

    %% Vztahy mezi use cases (include/extend)
    UC6 -.->|<<include>>| UC4
    UC6 -.->|<<include>>| UC5
    UC7 -.->|<<include>>| UC5
    UC7 -.->|<<include>>| UC9
    UC8 -.->|<<include>>| UC5
    UC8 -.->|<<include>>| UC9
    UC16 -.->|<<include>>| UC15

    %% Uživatel - základní operace
    Uživatel --> UC1
    Uživatel --> UC2
    Uživatel --> UC3
    Uživatel --> UC4
    Uživatel --> UC5
    Uživatel --> UC6
    Uživatel --> UC7
    Uživatel --> UC8
    Uživatel --> UC9
    Uživatel --> UC10
    Uživatel --> UC12
    Uživatel --> UC13
    Uživatel --> UC14
    Uživatel --> UC15
    Uživatel --> UC16
    Uživatel --> UC18
    Uživatel --> UC19

    %% Manager - rozšiřuje Uživatele o správu úkolů a odměn
    Manager --> UC11
    Manager --> UC17

    %% Admin - rozšiřuje Managera o správu uživatelů
    Admin --> UC20
```

---

## Sekvenční diagramy

### 1. Průběh dokončení úkolu (UC-007)

```mermaid
sequenceDiagram
    actor Uživatel
    participant View
    participant ChoreController
    participant ChoreAssignmentRepository
    participant ChoreAssignmentEntity
    participant ChoreStateFactory
    participant InProgressState
    participant UserRepository
    participant Database

    Uživatel->>View: Klikne na "Dokončit"
    View->>ChoreController: POST /chores/{id}/complete
    
    ChoreController->>ChoreAssignmentRepository: getAssignment(choreId, userId, 'in_progress')
    ChoreAssignmentRepository->>Database: SELECT FROM user_chores JOIN chores...
    Database-->>ChoreAssignmentRepository: raw data
    ChoreAssignmentRepository->>ChoreAssignmentEntity: new ChoreAssignment(data)
    ChoreAssignmentRepository-->>ChoreController: ChoreAssignment instance (or null)
    
    alt Není přiřazeno → automatické přiřazení
        ChoreController->>ChoreAssignmentRepository: assign(userId, choreId)
        ChoreAssignmentRepository->>Database: INSERT INTO user_chores
        Database-->>ChoreAssignmentRepository: assignmentId
        ChoreController->>ChoreAssignmentRepository: find(assignmentId)
        ChoreAssignmentRepository-->>ChoreController: ChoreAssignment instance
    end

    ChoreController->>ChoreAssignmentEntity: complete()
    
    ChoreAssignmentEntity->>ChoreStateFactory: create(status)
    ChoreStateFactory-->>ChoreAssignmentEntity: InProgressState
    
    alt Stav dovoluje dokončení
        ChoreAssignmentEntity->>InProgressState: complete(id)
        
        InProgressState->>ChoreAssignmentRepository: complete(id)
        ChoreAssignmentRepository->>Database: UPDATE user_chores SET status='completed'
        Database-->>ChoreAssignmentRepository: success
        
        InProgressState->>UserRepository: incrementPoints(userId, points)
        UserRepository->>Database: UPDATE users SET points=points+?
        Database-->>UserRepository: success
        
        InProgressState-->>ChoreAssignmentEntity: true
        ChoreAssignmentEntity-->>ChoreController: true
        ChoreController->>View: addFlashMessage('success', 'Úkol dokončen')
        ChoreController-->>View: Redirect('/chores/{id}')
        View-->>Uživatel: Zobrazí detail úkolu s potvrzením
    else Stav nedovoluje (např. už hotovo)
        ChoreAssignmentEntity-->>ChoreController: false
        ChoreController->>View: addFlashMessage('danger', 'Nelze dokončit')
        ChoreController-->>View: Redirect('/chores/{id}')
        View-->>Uživatel: Zobrazí chybu v detailu úkolu
    end
```

### 2. Průběh nákupu odměny (UC-016)

```mermaid
sequenceDiagram
    actor Uživatel
    participant View
    participant RewardController
    participant RewardRepository
    participant RewardEntity
    participant UserRepository
    participant UserEntity
    participant Database

    Uživatel->>View: Klikne na "Koupit"
    View->>RewardController: POST /rewards/{id}/claim
    
    RewardController->>RewardRepository: find(rewardId)
    RewardRepository->>Database: SELECT FROM rewards WHERE id=?
    Database-->>RewardRepository: raw data
    RewardRepository->>RewardEntity: new Reward(data)
    RewardRepository-->>RewardController: reward instance
    
    RewardController->>UserRepository: find(currentUserId)
    UserRepository->>Database: SELECT FROM users WHERE id=?
    Database-->>UserRepository: raw data
    UserRepository->>UserEntity: new User(data)
    UserRepository-->>RewardController: user instance
    
    alt Má dostatek bodů
        RewardController->>Database: Transaction START
        RewardController->>UserRepository: decrementPoints(userId, cost)
        UserRepository->>Database: UPDATE users SET points=points-?
        RewardController->>Database: Transaction COMMIT
        RewardController->>View: addFlashMessage('success', 'Odměna získána')
        RewardController-->>View: Redirect('/rewards')
        View-->>Uživatel: Zobrazí seznam odměn s potvrzením
    else Nedostatek bodů
        RewardController->>View: addFlashMessage('danger', 'Málo bodů')
        RewardController-->>View: Render('rewards/show')
        View-->>Uživatel: Zobrazí chybu na stránce odměny
    end
```


### 3. Průběh přihlášení uživatele (UC-001)

```mermaid
sequenceDiagram
    actor Uživatel
    participant View
    participant AuthController
    participant UserRepository
    participant UserEntity
    participant AuthCore
    participant Database

    Uživatel->>View: Zadání e-mailu a hesla
    View->>AuthController: POST /login
    
    AuthController->>UserRepository: findByEmail(email)
    UserRepository->>Database: SELECT FROM users WHERE email=?
    Database-->>UserRepository: raw data
    UserRepository->>UserEntity: new User(data)
    UserRepository-->>AuthController: user instance
    
    alt Uživatel nalezen
        AuthController->>AuthCore: verifyPassword(input, user.password_hash)
        
        alt Heslo souhlasí
            AuthCore-->>AuthController: true
            AuthController->>AuthController: Create Session
            AuthController-->>View: Redirect('/dashboard')
            View-->>Uživatel: Zobrazí přehled (Dashboard)
        else Heslo nesouhlasí
            AuthCore-->>AuthController: false
            AuthController->>View: addFlashMessage('danger', 'Neplatné údaje')
            AuthController-->>View: Render('auth/login')
            View-->>Uživatel: Zobrazí chybu na přihlašovací stránce
        end
    else Uživatel nenalezen
        UserRepository-->>AuthController: null
        AuthController->>View: addFlashMessage('danger', 'Uživatel neexistuje')
        AuthController-->>View: Render('auth/login')
        View-->>Uživatel: Zobrazí chybu na přihlašovací stránce
    end
```
---

## Diagram komponent (Component Diagram)

```mermaid
graph TD
    %% Externí aktér
    Client[Client / Browser]

    %% Hlavní komponenta aplikace
    subgraph WebApp["WebApplication «component»"]
        direction TB
        
        %% Port pro HTTP komunikaci
        HTTPPort["httpPort"]
        
        %% Vnitřní komponenty
        RouterComp["RouterComponent «component»"]
        AuthComp["AuthComponent «component»"]
        ChoreComp["ChoreManagementComponent «component»"]
        UserComp["UserManagementComponent «component»"]
        RewardComp["RewardManagementComponent «component»"]
        ViewComp["ViewComponent «component»"]
        PersistenceComp["PersistenceComponent «component»"]
        
        %% Rozhraní - Provided (kolečko)
        IRouter["IRouter"]
        IAuthService["IAuthService"]
        IChoreService["IChoreService"]
        IUserService["IUserService"]
        IRewardService["IRewardService"]
        IViewEngine["IViewEngine"]
        IDatabase["IDatabase"]
        
        %% Rozhraní - Required (půlkruh)
        RControllerResolver["IControllerResolver"]
        RUserRepository["IUserRepository"]
        RChoreRepository["IChoreRepository"]
        RChoreAssignmentRepository["IChoreAssignmentRepository"]
        RStateFactory["IStateFactory"]
        RRewardRepository["IRewardRepository"]
        
        %% Port pro DB
        DBPort["dbPort"]
    end

    %% Externí databáze
    DB[(MySQL Database)]

    %% Vztahy zvenčí
    Client -->|HTTP Request| HTTPPort
    HTTPPort --> RouterComp
    
    %% Provided rozhraní (komponenta nabízí)
    RouterComp -.-> IRouter
    AuthComp -.-> IAuthService
    ChoreComp -.-> IChoreService
    UserComp -.-> IUserService
    RewardComp -.-> IRewardService
    ViewComp -.-> IViewEngine
    PersistenceComp -.-> IDatabase
    
    %% Required rozhraní (komponenta potřebuje)
    RouterComp -.-> RControllerResolver
    AuthComp -.-> RUserRepository
    ChoreComp -.-> RChoreRepository
    ChoreComp -.-> RChoreAssignmentRepository
    ChoreComp -.-> RStateFactory
    UserComp -.-> RUserRepository
    UserComp -.-> RChoreAssignmentRepository
    RewardComp -.-> RRewardRepository
    RewardComp -.-> RUserRepository
    
    %% Závislosti mezi komponentami (přerušované šipky)
    RouterComp -.->|uses| AuthComp
    RouterComp -.->|resolves| ChoreComp
    RouterComp -.->|resolves| UserComp
    RouterComp -.->|resolves| RewardComp
    ChoreComp -.->|requires| PersistenceComp
    UserComp -.->|requires| PersistenceComp
    RewardComp -.->|requires| PersistenceComp
    AuthComp -.->|requires| PersistenceComp
    ViewComp -.->|renders| RouterComp
    
    %% DB připojení přes port
    PersistenceComp --> DBPort
    DBPort --> DB
    
    %% Styling pro rozlišení provided/required
    style IRouter fill:#90EE90,stroke:#333,stroke-width:2px
    style IAuthService fill:#90EE90,stroke:#333,stroke-width:2px
    style IChoreService fill:#90EE90,stroke:#333,stroke-width:2px
    style IUserService fill:#90EE90,stroke:#333,stroke-width:2px
    style IRewardService fill:#90EE90,stroke:#333,stroke-width:2px
    style IViewEngine fill:#90EE90,stroke:#333,stroke-width:2px
    style IDatabase fill:#90EE90,stroke:#333,stroke-width:2px
    
    style RControllerResolver fill:#FFB6C1,stroke:#333,stroke-width:2px
    style RUserRepository fill:#FFB6C1,stroke:#333,stroke-width:2px
    style RChoreRepository fill:#FFB6C1,stroke:#333,stroke-width:2px
    style RChoreAssignmentRepository fill:#FFB6C1,stroke:#333,stroke-width:2px
    style RStateFactory fill:#FFB6C1,stroke:#333,stroke-width:2px
    style RRewardRepository fill:#FFB6C1,stroke:#333,stroke-width:2px
```
---

## Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ CHORES : creates
    USERS ||--o{ REWARDS : creates
    USERS ||--o{ USER_CHORES : assigned
    CATEGORIES ||--o{ CHORES : contains
    CHORES ||--o{ USER_CHORES : has
    
    USERS {
        int id PK
        string email UK
        string username UK
        string password_hash
        enum role
        int points
        timestamp created_at
        timestamp updated_at
        boolean is_active
        string profile_image
    }
    
    CATEGORIES {
        int id PK
        string name UK
        string color
        timestamp created_at
    }
    
    CHORES {
        int id PK
        string title
        text description
        int points
        int category_id FK
        enum frequency
        int estimated_time
        int created_by FK
        timestamp created_at
        timestamp updated_at
        boolean is_active
    }
    
    USER_CHORES {
        int id PK
        int user_id FK
        int chore_id FK
        timestamp assigned_at
        timestamp completed_at
        enum status
    }
    
    REWARDS {
        int id PK
        string title
        text description
        int cost_points
        boolean is_active
        int created_by FK
        timestamp created_at
    }
```
