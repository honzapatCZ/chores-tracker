# SOUHRN IMPLEMENTACE - Chores Tracker

**Datum:** 11. května 2026  
**Status:** ✅ KOMPLETNÍ (Připraveno k odevzdání)  
**Verze:** 1.1

---

## Přehled splnění požadavků

| Požadavek | Hodnocení | Poznámka |
|-----------|-----------|----------|
| **5+ Databázových tabulek** | ✅ Splněno | users, categories, chores, user_chores, rewards |
| **5+ Případů užití (Use Cases)** | ✅ Splněno | Implementováno 8 klíčových případů užití |
| **2+ Návrhové vzory (mimo Singleton/MVC)** | ✅ Splněno | Repository Pattern, State Pattern, Factory Pattern |
| **UML Modely** | ✅ Splněno | Class, State, Use Case, Sequence (2x), Component, ERD |
| **Struktura projektu** | ✅ Splněno | Čisté WebMVC, PSR-4 autoloader, Docker podpora |
| **Jazyk dokumentace** | ✅ Splněno | Kompletně v češtině |

---

## Implementované komponenty

### 1. Jádro aplikace (Core)
- **Database**: Implementováno jako Singleton (zajišťuje jediné spojení k DB).
- **Router**: Flexibilní systém směrování s podporou parametrů v URL (např. `{id}`).
- **View Engine**: Integrace Twig šablonovacího systému pro bezpečné renderování UI.
- **Auth**: Systém pro správu relací a autorizaci na základě rolí (RBAC).

### 2. Návrhové vzory (Patterns)

#### Repository Pattern
- Odděluje datovou vrstvu od aplikační logiky.
- **Soubory**: `UserRepository`, `ChoreRepository`, `RewardRepository`, `CategoryRepository`, `UserChoreRepository`.
- **Výhoda**: Centrální místo pro všechny SQL dotazy, snadná údržba.

#### State Pattern (Stav)
- Řídí komplexní životní cyklus přiřazeného úkolu.
- **Soubory**: `ChoreStateInterface`, `InProgressState`, `CompletedState`, `RejectedState`.
- **Workflow**: `UserChore` model deleguje operace na aktuální stavový objekt.

#### Factory Pattern (Továrna)
- Zajišťuje vytváření správných stavových objektů na základě dat z databáze.
- **Soubor**: `ChoreStateFactory`.

### 3. Modely a Entity
- Implementovány jako čisté PHP třídy s typovanými vlastnostmi.
- `UserChore` model obsahuje business logiku pro dokončení/odmítnutí úkolu skrze State pattern.

---

## Struktura odevzdávaného archivu

```
honzapat-jan-2-cast.zip/
├── README.txt                 # Základní info o studentovi a tématu
├── modely/                    # Exportované diagramy (draw.io / .vpp)
├── dokumentace/               # Finální PDF dokumentace
└── implementace/              # Kompletní zdrojový kód
    ├── app/                   # Aplikační logika
    ├── config/                # Konfigurace a routy
    ├── public/                # Vstupní bod a assety
    ├── sql/                   # SQL dump databáze
    ├── vendor/                # Závislosti (Composer)
    └── docker-compose.yml     # Konfigurace prostředí
```

---

## Klíčové změny v poslední aktualizaci (v1.1)

1. **Refaktorizace State Patternu**: Model `UserChore` nyní plně využívá stavové třídy pro metody `complete()` a `reject()`.
2. **Doplnění Use Case**: Plně implementována logika pro odmítnutí úkolu (UC-004) včetně routy a controlleru.
3. **Rozšíření UML**: Přidán Komponentový diagram a druhý Sekvenční diagram (nákup odměny) do `UML_DIAGRAMS.md`.
4. **Lokalizace**: Veškerá dokumentace sjednocena do českého jazyka.
5. **Oprava chyb**: Odstraněny drobné nesrovnalosti v názvech proměnných v `ChoreController`.

---

## Instrukce k instalaci (pro cvičícího)

1. Rozbalit archiv.
2. Spustit `docker-compose up -d`.
3. Aplikace je dostupná na `http://localhost:8080`.
4. Výchozí přihlášení:
   - **Admin**: `admin@example.com` / `password123`
   - **Manager**: `manager@example.com` / `password123`
   - **User**: `user@example.com` / `password123`

---
**Vytvořil:** Jan Paták (honzapat)  
**Předmět:** KIV/MNS  
**Semestr:** LS 2025/2026
