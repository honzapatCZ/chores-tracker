# Specifikace případů užití - Chores Tracker

Tento dokument obsahuje detailní specifikaci případů užití (Use Cases) pro aplikaci Chores Tracker, včetně hlavních a alternativních toků.

---

## UC-001: Přihlášení uživatele
**Aktor:** Uživatel, Manager, Administrator  
**Souhrn:** Přístup do chráněné části aplikace.

### Hlavní scénář:
1. Uživatel je na stránce "Přihlášení".
2. Uživatel zadá svůj e-mail a heslo do formuláře.
3. Uživatel může kliknout na ikonu oka pro **přepnutí viditelnosti hesla**.
4. Uživatel klikne na tlačítko "Přihlásit se".
5. Systém ověří údaje v databázi a vytvoří aktivní relaci (session).
6. Systém přesměruje uživatele na Dashboard.

### Alternativní scénáře:
- **A1: Neplatné údaje** (Krok 5): Systém zobrazí chybovou zprávu "Neplatné přihlašovací údaje" a vrátí uživatele na formulář.
- **A2: Chybějící pole** (Krok 4): Systém upozorní na nevyplněná povinná pole před odesláním.

---

## UC-002: Přijetí úkolu (Take Chore)
**Aktor:** Uživatel  
**Souhrn:** Uživatel si přiřadí úkol k řešení.

### Hlavní scénář:
1. Uživatel je na stránce "Seznam úkolů".
2. Uživatel vyhledá nebo vybere dostupný úkol.
3. Uživatel klikne na ikonu "+" (Vzít úkol) u dané karty úkolu.
4. Systém vytvoří záznam v tabulce `user_chores` se stavem `in_progress`.
5. Systém zobrazí potvrzení a úkol se přesune do "Moje úkoly".

### Alternativní scénáře:
- **A1: Úkol již přiřazen** (Krok 4): Systém detekuje existující aktivní přiřazení a zobrazí varování "Tento úkol již máte rozpracovaný".
- **A2: Úkol je neaktivní**: Pokud úkol přestal být aktivní mezi načtením stránky a kliknutím, systém nahlásí chybu.

---

## UC-003: Dokončení úkolu
**Aktor:** Uživatel  
**Souhrn:** Potvrzení hotové práce a zisk bodů.

### Hlavní scénář:
1. Uživatel je na stránce "Moje úkoly".
2. Uživatel klikne u vybraného úkolu na ikonu fajfky (Dokončit).
3. Systém zobrazí potvrzovací dialog (modální okno).
4. Uživatel v dialogu klikne na tlačítko "Ano, dokončit".
5. Systém skrze model `UserChore` a jeho **aktuální stav (State pattern)** ověří, zda je přechod do stavu `completed` povolen.
6. Pokud je přechod povolen, systém změní stav na `completed` a automaticky přičte body k profilu uživatele.

### Alternativní scénáře:
- **A1: Automatické přiřazení**: Pokud uživatel klikne na "Dokončit" přímo v globálním seznamu úkolů, systém provede implicitní "Vzetí úkolu" a okamžitě jej dokončí.
- **A2: Neplatný stav** (Krok 5): Pokud se stav úkolu v databázi již změnil, State pattern zamezí připsání bodů.

---

## UC-004: Nákup odměny
**Aktor:** Uživatel  
**Souhrn:** Čerpání bodů za výhody.

### Hlavní scénář:
1. Uživatel je na stránce "Odměny".
2. Uživatel si vybere odměnu v katalogu.
3. Uživatel klikne na tlačítko "Koupit" u dané odměny.
4. Systém ověří stav bodů, odečte příslušnou částku a potvrdí nákup v UI.

### Alternativní scénáře:
- **A1: Nedostatek bodů** (Krok 4): Systém zjistí, že uživatel nemá dostatek bodů, nákup zamítne a zobrazí zprávu "Nedostatek bodů".

---

## UC-005: Správa úkolů
**Aktor:** Manager, Administrator  
**Souhrn:** CRUD operace nad katalogem úkolů.

### Hlavní scénář:
1. Manager je na stránce "Správa úkolů".
2. Manager klikne na "Vytvořit úkol".
3. Manager vyplní formulář (využívá **CKEditor** pro formátovaný popis).
4. Manager klikne na tlačítko "Uložit".
5. Systém uloží data a provede přesměrování.

### Alternativní scénáře:
- **A1: Nevalidní data** (Krok 3): Manager zapomene vyplnit název. Systém zobrazí validaci a pole označí červeně.
- **A2: Mazání úkolu**: Manager v detailu úkolu klikne na "Smazat". Systém vyvolá potvrzení a po schválení úkol odstraní nebo deaktivuje.

---

## UC-006: Správa uživatelů (Admin)
**Aktor:** Administrator  
**Souhrn:** Administrace přístupů a rolí.

### Hlavní scénář:
1. Administrator je na stránce "Správa uživatelů".
2. Administrator vybere uživatele a klikne na "Upravit".
3. Administrator zadá nové údaje (e-mail, role, status).
4. Administrator klikne na "Uložit uživatele".
5. Systém aktualizuje záznam v databázi.

### Alternativní scénáře:
- **A1: Smazání sebe sama**: Administrator se pokusí smazat svůj vlastní účet. Systém zobrazí chybu "Nemůžete smazat svůj vlastní účet".
- **A2: Reset hesla**: Administrator klikne na "Reset hesla" u uživatele. Systém vygeneruje nové heslo nebo zašle odkaz.

---

## UC-007: Filtrace a vyhledávání
**Aktor:** Všichni  
**Souhrn:** Rychlé nalezení konkrétních úkolů.

### Hlavní scénář:
1. Uživatel je na stránce "Seznam úkolů".
2. Uživatel zadá text do pole "Hledat" nebo vybere možnost v poli "Kategorie".
3. Systém automaticky (nebo po kliknutí na "Filtrovat") aktualizuje seznam úkolů.

### Alternativní scénáře:
- **A1: Žádné výsledky**: Po aplikaci filtru systém zobrazí text "Žádné úkoly nenalezeny" a nabídne tlačítko pro zrušení filtrů.

---

## UC-008: Real-time Leaderboard
**Aktor:** Všichni  
**Souhrn:** Sledování změn v pořadí.

### Hlavní scénář:
1. Uživatel je na stránce "Žebříček".
2. Systém naváže **SSE (Server-Sent Events) spojení**.
3. Při jakékoliv aktivitě v systému (splnění úkolu jiným uživatelem) se řádek v tabulce animovaně aktualizuje bez refreshu stránky.

---

## UC-009: Úprava profilu a Avatar
**Aktor:** Všichni  
**Souhrn:** Správa osobních nastavení.

### Hlavní scénář:
1. Uživatel je na stránce "Můj profil".
2. Uživatel může **nahrát profilový obrázek** (automatické oříznutí a smazání starého).
3. Uživatel zadá nové osobní údaje nebo změní heslo (vyžaduje stávající heslo).
4. Uživatel klikne na tlačítko "Uložit změny".

---

## UC-010: Odhlášení ze systému
**Aktor:** Všichni  
**Souhrn:** Bezpečné ukončení relace.

### Hlavní scénář:
1. Uživatel klikne v navigaci na odkaz "Odhlásit se".
2. Systém vyvolá **potvrzovací dialog "Opravdu se chcete odhlásit?"**.
3. Po potvrzení je session zničena.

---

## UC-011: Prohlížení historie úkolů
**Aktor:** Uživatel  
**Souhrn:** Přehled minulé aktivity.

### Hlavní scénář:
1. Uživatel je na stránce "Moje úkoly".
2. Uživatel klikne na přepínač **"Zobrazit jako časovou osu"**.
3. Layout tabulky se přepne na vertikální Timeline s barevnými indikátory stavu.

---

## UC-012: Správa odměn
**Aktor:** Manager, Administrator  
**Souhrn:** Definování odměn pro uživatele.

### Hlavní scénář:
1. Manager je na stránce "Správa odměn".
2. Manager klikne na tlačítko "Nová odměna".
3. Manager zadá název odměny a cenu v bodech.
4. Manager klikne na "Vytvořit odměnu".
5. Systém uloží odměnu do databáze.

---

## Všeobecné funkce rozhraní (UX/UI Elements)

Kromě hlavních případů užití obsahuje aplikace tyto interaktivní elementy:
- **Přepínač Dark Mode**: V pravém horním rohu navigace je ikona slunce/měsíce, která ukládá preferenci motivu do `localStorage`.
- **Tlačítko "Nahoru"**: Při skrolování dolů se objeví plovoucí tlačítko pro rychlý návrat na začátek stránky.
- **Rychlé akce na Dashboardu**: Dlaždice s přímými odkazy na nejdůležitější sekce.
- **Dynamické Flash zprávy**: Notifikace, které se po 5 sekundách automaticky schovají.
- **Počítadlo znaků**: U polí s limitem délky (např. popis úkolu) se v reálném čase zobrazuje počet napsaných znaků.

---

## Terminologie - Mapování (Česky ↔ Anglicky)

| Česky | Anglicky | Třída/Entita |
|-------|----------|--------------|
| Hlavní scénář | Happy Path / Main Flow | - |
| Alternativní scénář | Alternative Flow | - |
| Uživatel | User | `User` |
| Úkol | Chore | `Chore` |
| Odměna | Reward | `Reward` |
| Žebříček | Leaderboard | `Leaderboard` |
| Časová osa | Timeline | - |
