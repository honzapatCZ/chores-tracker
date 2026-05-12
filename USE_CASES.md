# Specifikace případů užití - Chores Tracker

Tento dokument obsahuje detailní specifikaci případů užití (Use Cases) pro aplikaci Chores Tracker, včetně hlavních a alternativních toků.

---

## UC-001: Přihlášení uživatele
**Aktor:** Uživatel, Manager, Administrator  
**Souhrn:** Přístup do chráněné části aplikace.

### Hlavní scénář:
1. Uživatel je na stránce „Přihlášení".
2. Uživatel zadá svůj e-mail a heslo do formuláře.
3. Uživatel může kliknout na ikonu oka pro **přepnutí viditelnosti hesla**.
4. Uživatel klikne na tlačítko „Přihlásit se".
5. Systém ověří údaje v databázi a vytvoří aktivní relaci (session).
6. Systém přesměruje uživatele na Dashboard.

### Alternativní scénáře:
- **A1: Neplatné údaje** (Krok 5): Systém zobrazí chybovou zprávu „Neplatné přihlašovací údaje" a vrátí uživatele na formulář.
- **A2: Chybějící pole** (Krok 4): Systém upozorní na nevyplněná povinná pole před odesláním.

---

## UC-002: Přijetí úkolu (Take Chore)
**Aktor:** Uživatel  
**Souhrn:** Uživatel si přiřadí úkol k řešení.

### Hlavní scénář:
1. Uživatel je na stránce „Seznam úkolů" nebo v detailu úkolu.
2. Uživatel vyhledá nebo vybere dostupný úkol.
3. Uživatel klikne na tlačítko „Vzít úkol".
4. Systém vytvoří záznam v tabulce `user_chores` se stavem `in_progress`.
5. Systém zobrazí potvrzení a úkol se přesune do „Moje úkoly".

### Alternativní scénáře:
- **A1: Úkol již přiřazen** (Krok 4): Systém detekuje existující aktivní přiřazení a zobrazí varování „Tento úkol již máte rozpracovaný".
- **A2: Úkol je neaktivní**: Pokud úkol přestal být aktivní mezi načtením stránky a kliknutím, systém nahlásí chybu.

---

## UC-003: Dokončení úkolu
**Aktor:** Uživatel  
**Souhrn:** Potvrzení hotové práce a zisk bodů.

### Hlavní scénář:
1. Uživatel je v detailu úkolu nebo na stránce „Moje úkoly".
2. Uživatel klikne na tlačítko „Dokončit".
3. Systém skrze model `ChoreAssignment` a jeho **aktuální stav (State pattern)** ověří, zda je přechod do stavu `completed` povolen.
4. Pokud je přechod povolen, systém změní stav na `completed` a automaticky přičte body k profilu uživatele.
5. Systém zobrazí potvrzovací flash zprávu s počtem získaných bodů.

### Alternativní scénáře:
- **A1: Automatické přiřazení**: Pokud uživatel klikne na „Dokončit" v seznamu úkolů bez předchozího přiřazení, systém provede implicitní „Vzetí úkolu" a okamžitě jej dokončí.
- **A2: Neplatný stav** (Krok 3): Pokud se stav úkolu v databázi již změnil, State pattern zamezí připsání bodů a zobrazí chybovou zprávu.

---

## UC-004: Nákup odměny
**Aktor:** Uživatel  
**Souhrn:** Čerpání bodů za výhody.

### Hlavní scénář:
1. Uživatel je na stránce „Odměny".
2. Uživatel si vybere odměnu v katalogu a klikne na „Detail".
3. Uživatel na stránce detailu odměny klikne na tlačítko „Koupit".
4. Systém ověří stav bodů, odečte příslušnou částku a zobrazí potvrzení nákupu.

### Alternativní scénáře:
- **A1: Nedostatek bodů** (Krok 4): Systém zjistí, že uživatel nemá dostatek bodů, nákup zamítne a zobrazí zprávu „Nedostatek bodů".
- **A2: Odměna není aktivní**: Neaktivní odměny nejsou zobrazeny v katalogu a nelze je zakoupit.

---

## UC-005: Správa úkolů
**Aktor:** Manager, Administrator  
**Souhrn:** CRUD operace nad katalogem úkolů.

### Hlavní scénář:
1. Manager je na stránce „Seznam úkolů".
2. Manager klikne na tlačítko „Vytvořit úkol".
3. Manager vyplní formulář (název, popis s využitím **CKEditor**, body, kategorii, frekvenci, odhadovaný čas).
4. Manager může zadat novou kategorii přímo do textového pole „Nebo napište novou..." bez nutnosti předchozí správy kategorií.
5. Manager klikne na tlačítko „Vytvořit úkol".
6. Systém uloží data a přesměruje na detail nového úkolu.

### Alternativní scénáře:
- **A1: Nevalidní data** (Krok 3): Manager zapomene vyplnit název. Systém zobrazí validaci a pole označí červeně.
- **A2: Úprava úkolu**: Manager klikne na „Upravit" v detailu úkolu, změní data a uloží. Systém aktualizuje záznam.
- **A3: Mazání úkolu**: Manager v editačním formuláři klikne na „Smazat úkol" v sekci „Nebezpečná zóna". Po potvrzení systém úkol trvale odstraní.
- **A4: Deaktivace úkolu**: Manager v detailu úkolu klikne na „Deaktivovat". Systém změní příznak `is_active` a úkol se přestane zobrazovat běžným uživatelům. Manageři mohou vidět neaktivní úkoly přes filtr „Zobrazit neaktivní".

---

## UC-006: Správa uživatelů (Admin)
**Aktor:** Administrator  
**Souhrn:** Administrace přístupů a rolí.

### Hlavní scénář:
1. Administrator je na stránce „Správa uživatelů" (`/admin/users`).
2. Administrator vidí seznam všech uživatelů.
3. Administrator může změnit roli uživatele (User, Manager, Admin).
4. Administrator může deaktivovat/aktivovat uživatele.
5. Systém uloží změny a zobrazí potvrzení.

### Alternativní scénáře:
- **A1: Změna vlastní role**: Systém neumožní administrátorovi změnit vlastní roli nebo se deaktivovat.
2. Administrator vybere uživatele a klikne na „Upravit".
3. Administrator zadá nové údaje (e-mail, role, status aktivity).
4. Administrator klikne na „Uložit uživatele".
5. Systém aktualizuje záznam v databázi.

### Alternativní scénáře:
- **A1: Smazání sebe sama**: Administrator se pokusí smazat svůj vlastní účet. Systém zobrazí chybu „Nemůžete smazat svůj vlastní účet".
- **A2: Deaktivace uživatele**: Administrator přepne příznak `is_active`. Deaktivovaný uživatel se nemůže přihlásit.

---

## UC-007: Filtrace a vyhledávání
**Aktor:** Všichni  
**Souhrn:** Rychlé nalezení konkrétních úkolů.

### Hlavní scénář:
1. Uživatel je na stránce „Seznam úkolů".
2. Uživatel zadá text do pole „Hledat" nebo vybere hodnotu v poli „Kategorie".
3. Uživatel klikne na tlačítko „Filtrovat".
4. Systém aplikuje všechny filtry najednou a zobrazí odpovídající seznam úkolů.

### Alternativní scénáře:
- **A1: Žádné výsledky**: Po aplikaci filtru systém zobrazí text „Žádné úkoly nenalezeny" a nabídne tlačítko pro zrušení filtrů.
- **A2: Zobrazení neaktivních (Manager+)**: Manager zaškrtne volbu „Zobrazit neaktivní" a systém zahrne do výsledků i deaktivované úkoly.

---

## UC-008: Real-time Leaderboard
**Aktor:** Všichni  
**Souhrn:** Sledování změn v pořadí uživatelů.

### Hlavní scénář:
1. Uživatel je na stránce „Žebříček".
2. Systém naváže **SSE (Server-Sent Events) spojení** na endpoint `/api/sse`.
3. Při jakékoliv aktivitě v systému (splnění úkolu jiným uživatelem) se žebříček animovaně aktualizuje bez refreshe stránky.

---

## UC-009: Úprava profilu a Avatar
**Aktor:** Všichni  
**Souhrn:** Správa osobních nastavení.

### Hlavní scénář:
1. Uživatel je na stránce „Můj profil" (`/profile`).
2. Uživatel může **nahrát profilový obrázek** (automatické oříznutí a smazání starého).
3. Uživatel zadá nové osobní údaje nebo změní heslo (vyžaduje stávající heslo).
4. Uživatel klikne na tlačítko „Uložit změny".
5. Systém aktualizuje záznam a zobrazí potvrzovací zprávu.

---

## UC-010: Odhlášení ze systému
**Aktor:** Všichni  
**Souhrn:** Bezpečné ukončení relace.

### Hlavní scénář:
1. Uživatel klikne v navigaci na odkaz „Odhlásit se".
2. Systém zničí aktivní session.
3. Systém přesměruje uživatele na přihlašovací stránku.

---

## UC-011: Prohlížení Moje úkoly
**Aktor:** Uživatel  
**Souhrn:** Přehled přiřazených a dokončených úkolů.

### Hlavní scénář:
1. Uživatel je na stránce „Moje úkoly" (`/chores/my`).
2. Stránka zobrazí statistiky (průběh plnění, získané body, potenciální body).
3. Uživatel může filtrovat seznam pomocí rozbalovacího menu na „Probíhající" nebo „Dokončené".
4. Uživatel vidí karty s přiřazenými úkoly včetně tlačítek „Dokončit" a „Odmítnout".

### Alternativní scénáře:
- **A1: Odmítnutí úkolu**: Uživatel klikne na „Odmítnout". Systém změní stav přiřazení na `rejected` a úkol se přesune z aktivního seznamu.

---

## UC-012: Správa odměn
**Aktor:** Manager, Administrator  
**Souhrn:** Definování odměn pro uživatele.

### Hlavní scénář:
1. Manager je na stránce „Správa odměn" (`/admin/rewards`).
2. Manager klikne na tlačítko „Nová odměna".
3. Manager zadá název odměny a cenu v bodech.
4. Manager klikne na „Vytvořit odměnu".
5. Systém uloží odměnu do databáze a odměna se zobrazí v katalogu pro uživatele.

### Alternativní scénáře:
- **A1: Deaktivace odměny**: Manager klikne na „Deaktivovat" u existující odměny. Neaktivní odměny se nezobrazují uživatelům.

---

## Všeobecné funkce rozhraní (UX/UI Elements)

Kromě hlavních případů užití obsahuje aplikace tyto interaktivní elementy:
- **Přepínač Dark Mode**: V pravém horním rohu navigace je ikona slunce/měsíce, která ukládá preferenci motivu do `localStorage`.
- **Tlačítko „Nahoru"**: Při skrolování dolů se objeví plovoucí tlačítko pro rychlý návrat na začátek stránky.
- **Rychlé akce na Dashboardu**: Dlaždice s přímými odkazy na nejdůležitější sekce.
- **Dynamické Flash zprávy**: Notifikace, které se po 5 sekundách automaticky schovají.
- **CSRF ochrana**: Všechny formuláře a AJAX požadavky jsou chráněny CSRF tokenem.

---

## Terminologie - Mapování (Česky ↔ Anglicky)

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
