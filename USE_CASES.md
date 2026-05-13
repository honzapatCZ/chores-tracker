# Specifikace případů užití - Chores Tracker

Specifikace případů užití pro Chores Tracker. Popisuje hlavní a alternativní scénáře pro každý use case.

---

## Související dokumentace

Kompletní UML diagramy jsou k dispozici v samostatném dokumentu:
- **[UML_DIAGRAMS.md](UML_DIAGRAMS.md)** - Obsahuje všechny UML diagramy:
  - **Doménový model (Domain Model)** - konceptuální pohled na klíčové entity a jejich vztahy
  - **Diagram tříd (Class Diagram)** - úplná technická struktura aplikace včetně všech controllerů
  - **Stavový diagram** - životní cyklus přiřazeného úkolu
  - **Diagram případů užití** - vizuální reprezentace všech PŮ
  - **Sekvenční diagramy** - průběh klíčových PŮ (dokončení úkolu, nákup odměny, přihlášení)
  - **Diagram komponent** - architektura aplikace
  - **ERD diagram** - datový model databáze

---

## UC-001: Přihlášení uživatele
**Aktor:** Uživatel, Manager, Administrator  
**Souhrn:** Přístup do chráněné části aplikace.

### Předpoklad:
Uživatel není přihlášen.

### Hlavní scénář:
1. Uživatel je na stránce "Přihlášení" (`/login`).
2. Uživatel zadá e-mail a heslo.
3. Uživatel klikne na "Přihlásit se".
4. Systém ověří CSRF token.
5. Systém ověří údaje v databázi a vytvoří session.
6. Systém přesměruje uživatele na Dashboard (`/dashboard`).

### Alternativní scénáře:
- **A1: Neplatné údaje** (Krok 5): Systém zobrazí chybu "Neplatné přihlašovací údaje" a vrátí uživatele na formulář.
- **A2: Chybějící pole** (Krok 4): Systém upozorní na nevyplněná pole před odesláním.
- **A3: Neplatný CSRF token** (Krok 4): Systém zobrazí chybu "Neplatný CSRF token" a vrátí uživatele na formulář.

---

## UC-002: Odhlášení ze systému
**Aktor:** Všichni  
**Souhrn:** Bezpečné ukončení relace.

### Hlavní scénář:
1. Uživatel klikne v navigaci na "Odhlásit se" (`/logout`).
2. Systém zničí session.
3. Systém přesměruje uživatele na přihlašovací stránku.

---

## UC-003: Prohlížení Dashboardu
**Aktor:** Všichni  
**Souhrn:** Přehled statistik a aktivit uživatele.

### Předpoklad:
Uživatel je přihlášen.

### Hlavní scénář:
1. Uživatel je na Dashboardu (`/dashboard`).
2. Systém zobrazí statistiky (celkové body, počet úkolů ve stavu in_progress, completed, rejected).
3. Systém zobrazí aktuální úkoly (max 5).
4. Systém zobrazí žebříček (top 10 uživatelů).

---

## UC-004: Prohlížení seznamu úkolů
**Aktor:** Všichni  
**Souhrn:** Zobrazení katalogu dostupných úkolů s možností filtrace.

### Předpoklad:
Uživatel je přihlášen.

### Hlavní scénář:
1. Uživatel je na stránce "Seznam úkolů" (`/chores`).
2. Systém zobrazí seznam aktivních úkolů.
3. Systém zobrazí statistiky (celkový počet, dostupné, průměrné body, počet kategorií).
4. Systém zobrazí filtry (vyhledávání, kategorie, stav).
5. Systém označí úkoly, které má uživatel již přiřazené.

### Alternativní scénáře:
- **A1: Zobrazení neaktivních (Manager+)**: Manager zaškrtne "Zobrazit neaktivní" a systém zahrne do výsledků i deaktivované úkoly.

---

## UC-005: Prohlížení detailu úkolu
**Aktor:** Všichni  
**Souhrn:** Zobrazení detailních informací o úkolu.

### Předpoklad:
Uživatel je přihlášen.

### Hlavní scénář:
1. Uživatel klikne na úkol v seznamu (`/chores/{id}`).
2. Systém zobrazí detail úkolu (název, popis, body, kategorie, frekvence, odhadovaný čas).
3. Systém zobrazí aktivitu (historii a probíhající přiřazení).
4. Systém zobrazí statistiky úkolu.
5. Systém zobrazí podobné úkoly (stejná kategorie).
6. Pokud má uživatel úkol přiřazen, zobrazí se tlačítka "Dokončit" a "Odmítnout".

### Alternativní scénáře:
- **A1: Úkol nenalezen**: Pokud úkol neexistuje nebo není aktivní (a uživatel není Manager), systém zobrazí chybu a přesměruje na seznam úkolů.

---

## UC-006: Přijetí úkolu (Take Chore)
**Aktor:** Uživatel  
**Souhrn:** Uživatel si přiřadí úkol k řešení.

### Hlavní scénář:
1. Uživatel je na stránce "Seznam úkolů" nebo v detailu úkolu.
2. Uživatel klikne na "Vzít úkol" (`/chores/{id}/take`).
3. Systém ověří CSRF token.
4. Systém vytvoří záznam v `user_chores` se stavem `in_progress`.
5. Systém zobrazí potvrzení a úkol se přesune do "Moje úkoly".

### Alternativní scénáře:
- **A1: Úkol již přiřazen** (Krok 4): Systém detekuje existující přiřazení a zobrazí varování "Tento úkol již máte rozpracovaný".
- **A2: Úkol je neaktivní**: Pokud úkol přestal být aktivní mezi načtením stránky a kliknutím, systém nahlásí chybu.

---

## UC-007: Dokončení úkolu
**Aktor:** Uživatel  
**Souhrn:** Potvrzení hotové práce a zisk bodů. Toto je nejkomplexnější případ užití, protože zahrnuje State Pattern.

### Předpoklad:
Uživatel má úkol ve stavu `in_progress`.

### Hlavní scénář:
1. Uživatel je v detailu úkolu nebo na stránce "Moje úkoly".
2. Uživatel klikne na "Dokončit" (`/chores/{id}/complete`).
3. Systém ověří CSRF token.
4. Systém skrze model `ChoreAssignment` a State pattern ověří, zda je přechod do stavu `completed` povolen.
5. Pokud je přechod povolen, systém změní stav na `completed` a přičte body uživateli.
6. Systém aktualizuje session.
7. Systém zobrazí potvrzení s počtem získaných bodů.

### Alternativní scénáře:
- **A1: Automatické přiřazení**: Pokud uživatel klikne na "Dokončit" bez předchozího přiřazení, systém úkol nejprve přiřadí a okamžitě dokončí.
- **A2: Neplatný stav** (Krok 4): Pokud se stav úkolu v databázi již změnil, State pattern zamezí připsání bodů a zobrazí chybu.
- **A3: Neplatný CSRF token** (Krok 3): Systém zobrazí chybu a vrátí uživatele na detail úkolu.

---

## UC-008: Odmítnutí úkolu
**Aktor:** Uživatel  
**Souhrn:** Odmítnutí přiřazeného úkolu bez získání bodů.

### Předpoklad:
Uživatel má úkol ve stavu `in_progress`.

### Hlavní scénář:
1. Uživatel je v detailu úkolu nebo na stránce "Moje úkoly".
2. Uživatel klikne na "Odmítnout" (`/chores/{id}/reject`).
3. Systém ověří CSRF token.
4. Systém skrze model `ChoreAssignment` a State pattern ověří, zda je přechod do stavu `rejected` povolen.
5. Pokud je přechod povolen, systém změní stav na `rejected`.
6. Systém zobrazí potvrzení.

### Alternativní scénáře:
- **A1: Úkol není přiřazen**: Systém zobrazí chybu "Tento úkol nemáte přiřazen".
- **A2: Neplatný stav** (Krok 4): Pokud se stav úkolu v databázi již změnil, State pattern zamezí změně a zobrazí chybu.
- **A3: Neplatný CSRF token** (Krok 3): Systém zobrazí chybu a vrátí uživatele na detail úkolu.

---

## UC-009: Prohlížení Moje úkoly
**Aktor:** Uživatel  
**Souhrn:** Přehled přiřazených a dokončených úkolů.

### Hlavní scénář:
1. Uživatel je na stránce "Moje úkoly" (`/chores/my`).
2. Stránka zobrazí statistiky (počet in_progress, completed, celkem).
3. Stránka zobrazí celkové body uživatele.
4. Stránka zobrazí potenciální body z probíhajících úkolů.
5. Uživatel může filtrovat seznam na "Probíhající" nebo "Dokončené".
6. Uživatel vidí karty s přiřazenými úkoly včetně tlačítek "Dokončit" a "Odmítnut".

---

## UC-010: Filtrace a vyhledávání úkolů
**Aktor:** Všichni  
**Souhrn:** Rychlé nalezení konkrétních úkolů pomocí Builder Patternu.

### Hlavní scénář:
1. Uživatel je na stránce "Seznam úkolů" (`/chores`).
2. Uživatel zadá text do pole "Hledat" nebo vybere hodnotu v poli "Kategorie".
3. Uživatel klikne na "Filtrovat".
4. Systém použije `ChoreFilterBuilder` pro sestavení filtrů.
5. Systém aplikuje filtry a zobrazí odpovídající seznam úkolů.

### Alternativní scénáře:
- **A1: Žádné výsledky**: Po aplikaci filtru systém zobrazí "Žádné úkoly nenalezeny".
- **A2: Zobrazení neaktivních (Manager+)**: Manager zaškrtne "Zobrazit neaktivní" a systém zahrne do výsledků i deaktivované úkoly.

---

## UC-011: Správa úkolů (CRUD)
**Aktor:** Manager, Administrator  
**Souhrn:** Vytvoření, úprava, smazání a deaktivace/aktivace úkolů v katalogu.

### Hlavní scénář - Vytvoření:
1. Manager je na stránce "Seznam úkolů" (`/chores`).
2. Manager klikne na "Vytvořit úkol" (`/chores/create`).
3. Manager vyplní formulář (název, popis, body, kategorii, frekvenci, odhadovaný čas).
4. Manager klikne na "Vytvořit úkol".
5. Systém ověří CSRF token.
6. Systém uloží data a přesměruje na seznam úkolů.

### Hlavní scénář - Úprava:
1. Manager je v detailu úkolu.
2. Manager klikne na "Upravit" (`/chores/{id}/edit`).
3. Manager změní data v formuláři.
4. Manager klikne na "Uložit změny".
5. Systém ověří CSRF token.
6. Systém aktualizuje záznam a přesměruje na detail úkolu.

### Hlavní scénář - Smazání:
1. Manager je v detailu úkolu.
2. Manager klikne na "Smazat úkol" (`/chores/{id}/delete`).
3. Systém ověří CSRF token.
4. Systém trvale odstraní úkol z databáze.
5. Systém přesměruje na seznam úkolů.

### Hlavní scénář - Deaktivace/Aktivace:
1. Manager je v detailu úkolu.
2. Manager klikne na "Deaktivovat" nebo "Aktivovat" (`/chores/{id}/toggle-active`).
3. Systém ověří CSRF token.
4. Systém změní příznak `is_active`.
5. Systém přesměruje na detail úkolu.

### Alternativní scénáře:
- **A1: Nevalidní data**: Systém zobrazí validaci a pole označí červeně.
- **A2: Neplatný CSRF token**: Systém zobrazí chybu a vrátí uživatele na formulář.

---

## UC-012: Prohlížení profilu
**Aktor:** Všichni  
**Souhrn:** Zobrazení osobních statistik a nastavení.

### Hlavní scénář:
1. Uživatel je na stránce "Můj profil" (`/profile`).
2. Systém zobrazí osobní údaje (jméno, email, profilový obrázek).
3. Systém zobrazí statistiky (počet dokončených úkolů, celkové body, atd.).
4. Systém zobrazí nedávné úspěchy.
5. Systém zobrazí oblíbené kategorie.
6. Systém zobrazí pozici v žebříčku.

---

## UC-013: Úprava profilu a Avatar
**Aktor:** Všichni  
**Souhrn:** Správa osobních nastavení.

### Hlavní scénář:
1. Uživatel je na stránce "Můj profil" (`/profile`).
2. Uživatel klikne na "Upravit profil".
3. Uživatel může nahrát profilový obrázek (automatické oříznutí a smazání starého).
4. Uživatel zadá nové osobní údaje nebo změní heslo (vyžaduje stávající heslo).
5. Uživatel klikne na "Uložit změny" (`/profile/edit`).
6. Systém ověří CSRF token.
7. Systém aktualizuje záznam a zobrazí potvrzení.

### Alternativní scénáře:
- **A1: Nevalidní email**: Systém zobrazí chybu "Zadejte platný email".
- **A2: Duplicitní email**: Systém zobrazí chybu "Tento email je již používán".
- **A3: Krátké jméno**: Systém zobrazí chybu "Uživatelské jméno musí mít alespoň 3 znaky".
- **A4: Nesprávné heslo**: Systém zobrazí chybu "Současné heslo je nesprávné".
- **A5: Krátké nové heslo**: Systém zobrazí chybu "Nové heslo musí mít alespoň 6 znaků".
- **A6: Neplatný CSRF token** (Krok 6): Systém zobrazí chybu a vrátí uživatele na profil.

---

## UC-014: Prohlížení odměn
**Aktor:** Všichni  
**Souhrn:** Zobrazení katalogu dostupných odměn.

### Hlavní scénář:
1. Uživatel je na stránce "Odměny" (`/rewards`).
2. Systém zobrazí seznam aktivních odměn.
3. Systém zobrazí informace o každé odměně (název, popis, cena v bodech).

---

## UC-015: Detail odměny
**Aktor:** Všichni  
**Souhrn:** Zobrazení detailních informací o odměně.

### Hlavní scénář:
1. Uživatel klikne na odměnu v seznamu (`/rewards/{id}`).
2. Systém zobrazí detail odměny (název, popis, cena v bodech).
3. Systém zobrazí tlačítko "Koupit".

### Alternativní scénáře:
- **A1: Odměna nenalezena**: Systém zobrazí chybu a přesměruje na seznam odměn.

---

## UC-016: Nákup odměny
**Aktor:** Uživatel  
**Souhrn:** Čerpání bodů za výhody.

### Předpoklad:
Odměna je aktivní, uživatel má dostatečný počet bodů.

### Hlavní scénář:
1. Uživatel je na stránce detailu odměny (`/rewards/{id}`).
2. Uživatel klikne na "Koupit" (`/rewards/{id}/claim`).
3. Systém ověří CSRF token.
4. Systém ověří stav bodů.
5. Systém zahájí transakci.
6. Systém odečte body od uživatele.
7. Systém aktualizuje session.
8. Systém potvrdí transakci.
9. Systém zobrazí potvrzení nákupu.

### Alternativní scénáře:
- **A1: Nedostatek bodů** (Krok 4): Systém zjistí, že uživatel nemá dostatek bodů, nákup zamítne a zobrazí zprávu "Nemáte dostatek bodů na tuto odměnu".
- **A2: Odměna není aktivní**: Systém zobrazí chybu "Odměna není dostupná".
- **A3: Chyba transakce**: Systém vrátí transakci zpět a zobrazí chybu.
- **A4: Neplatný CSRF token** (Krok 3): Systém zobrazí chybu a vrátí uživatele na seznam odměn.

---

## UC-017: Správa odměn (CRUD)
**Aktor:** Manager, Administrator  
**Souhrn:** Vytvoření, úprava a smazání odměn v katalogu.

### Hlavní scénář - Vytvoření:
1. Manager je na stránce "Odměny" (`/rewards`).
2. Manager klikne na "Vytvořit odměnu" (`/rewards/create`).
3. Manager vyplní formulář (název, popis, cena v bodech).
4. Manager klikne na "Vytvořit odměnu".
5. Systém ověří CSRF token.
6. Systém uloží data a přesměruje na seznam odměn.

### Hlavní scénář - Úprava:
1. Manager je na stránce "Odměny" (`/rewards`).
2. Manager klikne na "Upravit" u odměny (`/rewards/{id}/edit`).
3. Manager změní data v formuláři.
4. Manager klikne na "Uložit změny".
5. Systém ověří CSRF token.
6. Systém aktualizuje záznam a přesměruje na seznam odměn.

### Hlavní scénář - Smazání:
1. Manager je na stránce "Odměny" (`/rewards`).
2. Manager klikne na "Smazat" u odměny (`/rewards/{id}/delete`).
3. Systém ověří CSRF token.
4. Systém trvale odstraní odměnu z databáze.
5. Systém přesměruje na seznam odměn.

### Alternativní scénáře:
- **A1: Nevalidní data**: Systém zobrazí validaci.
- **A2: Neplatný CSRF token**: Systém zobrazí chybu a vrátí uživatele na formulář.

---

## UC-018: Prohlížení žebříčku
**Aktor:** Všichni  
**Souhrn:** Zobrazení pořadí uživatelů podle bodů.

### Hlavní scénář:
1. Uživatel je na stránce "Žebříček" (`/leaderboard`).
2. Systém zobrazí seznam 50 nejlepších uživatelů seřazených podle bodů.
3. Systém zobrazuje informace o každém uživateli (jméno, body, profilový obrázek).

---

## UC-019: Real-time aktualizace žebříčku
**Aktor:** Všichni  
**Souhrn:** Automatická aktualizace žebříčku pomocí SSE (Server-Sent Events).

### Hlavní scénář:
1. Uživatel je na stránce "Žebříček" (`/leaderboard`).
2. Systém naváže SSE spojení na endpoint `/sse`.
3. Systém každých 5 sekund kontroluje změny v žebříčku.
4. Při detekci změny systém pošle aktualizovaná data klientovi.
5. Klient automaticky aktualizuje žebříček bez refreshe stránky.
6. Každých 30 sekund systém pošle keep-alive zprávu.

### Alternativní scénáře:
- **A1: Přerušení spojení**: Pokud klient přeruší spojení, systém ukončí smyčku.

---

## UC-020: Správa uživatelů (CRUD)
**Aktor:** Administrator  
**Souhrn:** Vytvoření, úprava, smazání, deaktivace/aktivace a reset hesla uživatelů.

### Hlavní scénář - Zobrazení seznamu:
1. Administrator je na stránce "Správa uživatelů" (`/admin/users`).
2. Systém zobrazí seznam uživatelů s paginací (10 na stránku).
3. Systém zobrazí statistiky (celkový počet, aktivní, neaktivní, celkové body).
4. Administrator může filtrovat podle role, stavu a vyhledávat podle jména nebo emailu.

### Hlavní scénář - Vytvoření:
1. Administrator klikne na "Vytvořit uživatele".
2. Administrator vyplní formulář (jméno, email, heslo, role, body, stav aktivní).
3. Administrator klikne na "Vytvořit" (`/admin/users/create`).
4. Systém ověří CSRF token.
5. Systém ověří duplicitu emailu a jména.
6. Systém vytvoří uživatele a zobrazí potvrzení.

### Hlavní scénář - Úprava:
1. Administrator klikne na "Upravit" u uživatele (`/admin/users/{id}/edit`).
2. Administrator zobrazí formulář s údaji uživatele a statistikami.
3. Administrator změní údaje (email, jméno, role, body, stav aktivní).
4. Administrator může změnit heslo.
5. Administrator klikne na "Uložit změny".
6. Systém ověří CSRF token.
7. Systém ověří duplicitu emailu a jména.
8. Systém aktualizuje záznam a zobrazí potvrzení.

### Hlavní scénář - Deaktivace/Activace:
1. Administrator klikne na "Deaktivovat" nebo "Aktivovat" u uživatele (`/admin/users/{id}/toggle-status`).
2. Systém ověří CSRF token.
3. Systém změní příznak `is_active`.
4. Systém zobrazí potvrzení.

### Hlavní scénář - Reset hesla:
1. Administrator klikne na "Reset hesla" u uživatele (`/admin/users/{id}/reset-password`).
2. Systém ověří CSRF token.
3. Systém vygeneruje nové heslo.
4. Systém aktualizuje heslo uživatele.
5. Systém zobrazí nové heslo.

### Hlavní scénář - Smazání:
1. Administrator klikne na "Smazat" u uživatele (`/admin/users/{id}/delete`).
2. Systém ověří CSRF token.
3. Systém trvale odstraní uživatele z databáze.
4. Systém zobrazí potvrzení.

### Alternativní scénáře:
- **A1: Duplicitní email**: Systém zobrazí chybu "Uživatel s tímto emailem již existuje".
- **A2: Duplicitní jméno**: Systém zobrazí chybu "Uživatel s tímto uživatelským jménem již existuje".
- **A3: Neplatný CSRF token**: Systém zobrazí chybu.

---

## Všeobecné funkce rozhraní

Kromě hlavních případů užití obsahuje aplikace tyto interaktivní elementy:
- **Přepínač Dark Mode**: V pravém horním rohu navigace je ikona slunce/měsíce, která ukládá preferenci motivu do `localStorage`.
- **Tlačítko "Nahoru"**: Při skrolování dolů se objeví plovoucí tlačítko pro rychlý návrat na začátek stránky.
- **Rychlé akce na Dashboardu**: Dlaždice s přímými odkazy na nejdůležitější sekce.
- **Dynamické Flash zprávy**: Notifikace, které se po 5 sekundách automaticky schovají.
- **CSRF ochrana**: Všechny formuláře a AJAX požadavky jsou chráněny CSRF tokenem.

---

## Terminologie

| Česky | Anglicky | Třída/Entita |
|-------|----------|--------------|
| Hlavní scénář | Happy Path / Main Flow | - |
| Alternativní scénář | Alternative Flow | - |
| Uživatel | User | `User` |
| Úkol | Chore | `Chore` |
| Přiřazený úkol | Assigned Chore | `ChoreAssignment` |
| Odměna | Reward | `Reward` |
| Žebříček | Leaderboard | `Leaderboard` |
| Kategorie | Category | `Category` |
