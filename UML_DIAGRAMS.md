# UML Diagramy - Chores Tracker

## Domain Model (Doménový model)

Zachycuje pouze doménové entity a jejich vzájemné vztahy — bez technických detailů implementace (repozitáře, stavové třídy atd.).

```mermaid
classDiagram
    class User {
        +id: int
        +email: string
        +username: string
        +role: enum
        +points: int
        +is_active: boolean
    }
    class Chore {
        +id: int
        +title: string
        +points: int
        +frequency: enum
        +is_active: boolean
    }
    class ChoreAssignment {
        +id: int
        +status: enum
        +assigned_at: timestamp
        +completed_at: timestamp
    }
    class Category {
        +id: int
        +name: string
        +color: string
    }
    class Reward {
        +id: int
        +title: string
        +cost_points: int
        +is_active: boolean
    }
    User "1" --> "*" Chore : vytváří
    User "1" --> "*" ChoreAssignment : přijímá
    User "1" --> "*" Reward : čerpá
    Chore "1" --> "*" ChoreAssignment : je přiřazen jako
    Category "1" --> "*" Chore : kategorizuje
    Reward "*" --> "1" User : vytváří
```

---

## Diagram tříd (Class Diagram)

Úplná technická struktura aplikace — modely, repozitáře, rozhraní a State Pattern.

```mermaid
classDiagram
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
    }

    class Category {
        -id: int
        -name: string
        -color: string
        +isValidName()
        +isValidColor()
    }

    class Reward {
        -id: int
        -title: string
        -description: string
        -cost_points: int
        -is_active: boolean
        +isActive()
    }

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
    }

    class IRepository {
        <<interface>>
        +find(id)
        +getAll(filters)
        +create(entity)
        +update(entity)
        +delete(id)
        +count()
    }

    class UserRepository {
        -db: Database
        +findByEmail(email)
        +findByUsername(username)
        +getLeaderboard(limit)
        +incrementPoints(userId, amount)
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
    }

    class RewardRepository {
        -db: Database
        +getActive()
    }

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

    %% Domain relationships
    User "1" -- "*" Chore : creates
    User "1" -- "*" UserChore : assigned
    User "1" -- "*" Reward : creates/claims
    Chore "1" -- "*" UserChore : contains
    Category "1" -- "*" Chore : categorizes

    %% Repository -> Entity mapping
    UserRepository ..> User : manages
    ChoreRepository ..> Chore : manages
    UserChoreRepository ..> UserChore : manages
    RewardRepository ..> Reward : manages
    CategoryRepository ..> Category : manages

    %% DB interaction
    UserRepository o-- Database
    ChoreRepository o-- Database
    UserChoreRepository o-- Database
    RewardRepository o-- Database
    CategoryRepository o-- Database

    %% Repository relationships
    IRepository <|.. UserRepository
    IRepository <|.. ChoreRepository
    IRepository <|.. UserChoreRepository
    IRepository <|.. RewardRepository
    IRepository <|.. CategoryRepository

    %% State relationships
    ChoreStateInterface <|.. InProgressState
    ChoreStateInterface <|.. CompletedState
    ChoreStateInterface <|.. RejectedState
    ChoreStateFactory --> ChoreStateInterface
    UserChore --> ChoreStateFactory : uses

    Database "1" o-- "1" UserRepository : uses
    Database "1" o-- "1" ChoreRepository : uses
    Database "1" o-- "1" ChoreAssignmentRepository : uses
    Database "1" o-- "1" CategoryRepository : uses
    Database "1" o-- "1" RewardRepository : uses
```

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

    UC1(UC-001: Přihlášení)
    UC2(UC-002: Přijetí úkolu)
    UC3(UC-003: Dokončení úkolu)
    UC4(UC-004: Nákup odměny)
    UC5(UC-005: Správa úkolů)
    UC6(UC-006: Správa uživatelů)
    UC7(UC-007: Filtrace a vyhledávání)
    UC8(UC-008: Real-time Leaderboard)
    UC9(UC-009: Úprava profilu a Avatar)
    UC10(UC-010: Odhlášení ze systému)
    UC11(UC-011: Prohlížení Moje úkoly)
    UC12(UC-012: Správa odměn)

    Uživatel --> UC1
    Uživatel --> UC2
    Uživatel --> UC3
    Uživatel --> UC4
    Uživatel --> UC7
    Uživatel --> UC8
    Uživatel --> UC9
    Uživatel --> UC10
    Uživatel --> UC11

    Manager --> UC1
    Manager --> UC5
    Manager --> UC7
    Manager --> UC8
    Manager --> UC9
    Manager --> UC10
    Manager --> UC12

    Admin --> UC1
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC12
```

---

## Sekvenční diagramy

### 1. Průběh dokončení úkolu (UC-003)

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

### 2. Průběh nákupu odměny (UC-004)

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
    subgraph "Frontend (Browser)"
        UI[User Interface - Twig/HTML/JS]
    end

    subgraph "Web Server (Apache/PHP)"
        Router[Router]
        Controllers[Controllers Layer]
        Models[Domain Models Layer]
        Repos[Repositories Layer]
        States[State Machine Layer]
        Twig[Twig Engine]
    end

    subgraph "Persistence"
        DB[(MySQL Database)]
    end

    UI <--> Router
    Router --> Controllers
    Controllers --> Twig
    Controllers --> Models
    Controllers --> Repos
    Models --> States
    States --> Repos
    Repos --> DB
    Twig --> UI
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
