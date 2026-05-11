# Chores Tracker - Technická Dokumentace

---

## Titulní Strana

**VYSOKÁ ŠKOLA POLYTECHNICKÁ JIHLAVA**

**Katedra Informačních Technologií**

---

**CHORES TRACKER**

**Aplikace pro správu domácích úkolů s motivačním bodovým systémem**

---

**Předmět:** KIV/MNS - Moderní nároky na software

**Akademický rok:** 2025/2026

**Autor:** [Jméno Studenta]

**Datum:** 11. května 2026

---

## Obsah

1. [Úvod](#úvod)
2. [Požadavky na systém](#požadavky-na-systém)
3. [Architektura aplikace](#architektura-aplikace)
4. [Datový model](#datový-model)
5. [Návrhové vzory](#návrhové-vzory)
6. [Případy užití (Use Cases)](#případy-užití-use-cases)
7. [Implementace](#implementace)
8. [Závěr](#závěr)

---

## Úvod

### Popis projektu

Chores Tracker je webová aplikace navržená pro efektivní správu a sledování domácích prací nebo týmových úkolů. Aplikace využívá herní prvky (gamifikaci) ve formě bodového systému, který motivuje uživatele k plnění úkolů. Za získané body si uživatelé mohou "koupit" virtuální nebo reálné odměny definované správcem systému.

### Hlavní funkce

- **Správa úkolů**: Vytváření, úprava a kategorizace úkolů.
- **Bodový systém**: Automatické připisování bodů za dokončení úkolu.
- **Systém odměn**: Možnost směnit body za odměny.
- **Žebříček**: Soutěživý prvek zobrazující nejaktivnější uživatele.
- **Správa rolí**: Tři úrovně přístupu (Uživatel, Vedoucí, Administrátor).

---

## Požadavky na systém

### Funkční požadavky

1. **Správa uživatelů**
   - Registrace (administrátorem) a přihlášení.
   - Správa profilu (avatar, jméno).
   - Přidělování rolí a bodů.

2. **Správa úkolů**
   - Vytváření úkolů s definovanou frekvencí a bodovou hodnotou.
   - Přiřazování úkolů uživatelům.
   - Sledování stavu úkolu (V práci, Dokončeno, Odmítnuto).

3. **Motivační prvky**
   - Žebříček (Leaderboard) v reálném čase.
   - Katalog odměn s možností nákupu.

### Nefunkční požadavky

- **Bezpečnost**: Šifrování hesel pomocí Bcrypt, ochrana proti SQL Injection a CSRF.
- **Architektura**: Čisté oddělení vrstev pomocí MVC a Repository vzoru.
- **Uživatelské rozhraní**: Plně responzivní design (Bootstrap 5) s podporou tmavého režimu.

---

## Architektura aplikace

Aplikace je postavena na moderní vrstvené architektuře s důrazem na testovatelnost a udržitelnost kódu.

### Struktura adresářů

```
app/
├── core/            # Jádro systému (Router, Database, View engine)
├── controllers/      # Řídicí logika aplikace
├── models/           # Doménové objekty (Entity)
├── repositories/    # Datová abstrakce (Repository Pattern)
├── states/          # Stavový automat (State Pattern)
└── views/           # Prezentační vrstva (Twig šablony)
```

### Komponentový model

Aplikace se skládá z několika klíčových komponent, které spolu komunikují skrze definovaná rozhraní:
- **Routing Engine**: Mapuje URL požadavky na konkrétní controllery.
- **Template Engine (Twig)**: Generuje HTML výstup na základě dat z controllerů.
- **Data Access Layer**: Zprostředkovává komunikaci s MySQL databází skrze Repozitáře.

---

## Datový model

Systém využívá relační databázi MySQL s 5 hlavními tabulkami:

1. **users**: Uživatelé, jejich role a body.
2. **chores**: Definice úkolů a jejich vlastností.
3. **categories**: Tématické skupiny úkolů.
4. **user_chores**: Vazební tabulka pro přiřazené úkoly s historií a stavy.
5. **rewards**: Dostupné odměny k zakoupení.

(Detailní ER diagram je k dispozici v souboru `UML_DIAGRAMS.md`)

---

## Návrhové vzory

Pro splnění zadání a zajištění kvality návrhu byly implementovány následující vzory:

### 1. Repository Pattern
Odděluje business logiku od konkrétní implementace datového úložiště. Každá entita má své rozhraní `IRepository`.
- **Výhoda**: Snadná výměna databáze za jiný zdroj a jednodušší Unit testování.

### 2. State Pattern (Stav)
Řídí životní cyklus přiřazeného úkolu (`UserChore`). Stavy jsou definovány třídami `InProgressState`, `CompletedState` a `RejectedState`.
- **Výhoda**: Logika přechodů není rozptýlena v controlleru, ale centralizována ve stavových třídách.

### 3. Factory Pattern (Továrna)
Třída `ChoreStateFactory` vytváří instance stavů na základě řetězce z databáze.
- **Výhoda**: Odstínění zbytku aplikace od procesu vytváření komplexních stavových objektů.

### 4. MVC (Model-View-Controller)
Základní architektonický vzor rozdělující aplikaci na datovou, logickou a prezentační část.

---

## Případy užití (Use Cases)

Aplikace pokrývá 12 klíčových případů užití (včetně pokročilých UI interakcí), z nichž nejdůležitější jsou:
- **UC-003: Dokončení úkolu**: Komplexní proces využívající State pattern k aktualizaci stavu a připsání bodů.
- **UC-006: Nákup odměny**: Transakční proces kontroly bodů a jejich následného odečtení.

(Kompletní specifikace všech Use Cases viz `USE_CASES.md`)

---

## Implementace

### Použité technologie
- **Backend**: PHP 8.x (objektově orientované)
- **Frontend**: Twig šablony, JavaScript (ES6+), Bootstrap 5
- **Databáze**: MySQL 8
- **Ostatní**: Docker (pro vývojové prostředí), Composer (správa závislostí)

### Způsob ovládání
Aplikace je koncipována jako moderní webová aplikace s čistým WebMVC vzorem. Ovládání je intuitivní skrze navigaci v horní liště a interaktivní tlačítka u jednotlivých úkolů a odměn.

---

## Závěr

Chores Tracker úspěšně demonstruje použití pokročilých objektově orientovaných principů a návrhových vzorů v praxi. Aplikace splňuje všechna zadání: obsahuje více než 5 databázových tabulek, implementuje minimálně 2 pokročilé návrhové vzory a poskytuje komplexní dokumentaci včetně UML modelů.

### Splnění požadavků zadání
- ✅ Objektový návrh: UML diagramy (Class, State, Use Case, Sequence 3x, Component, ERD)
- ✅ Minimálně 5 tabulek v DB
- ✅ Minimálně 5 Use Cases
- ✅ Použití návrhových vzorů (Repository, State, Factory, MVC)
- ✅ Implementace v PHP s využitím Twig engine

---
**Konec dokumentace**
*Vypracováno pro předmět KIV/MNS*
