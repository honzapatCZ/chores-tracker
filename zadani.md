Obsahem samostatné práce je vytvoření objektového návrhu jednoduché aplikace, jeho popis pomocí UML a dalších modelů + implementace s využitím návrhových vzorů. 

Zadání (téma práce)
Přidělení témat pro vytvářené aplikace rozhodneme na prvním cvičení. Pokud nemá student domluveno s cvičícím jinak, platí, že řeší téma stejné, jako měl v předmětech KIV/DB1 a KIV/OKS.  Rozsah zadání by měl být takový, aby aplikace používala alespoň 5 databázových tabulek a její funkčnost měla alespoň 5 případů užití.

Způsob výběru tématu: do odevzdávacího portletu níže vložíte čistě textový soubor README.txt s názvem tématu a cca 1 odstavcem popisu tématu.
Proč takto: v DB1 jste si vytvořili téma zadání a vytvářeli datový model, a pak jste "nad ním" na OKS+WEB specifikovali případy užití (+ testy) a tedy téma upřesnili.  V rámci MNS tedy nemusíte vymýšlet zadání nové, využijete znalost existujícího vč. základních popisů případů užití, již hotovou databázi (je-li to jen trochu možné) a případně i části implementace.

Vypracování
Práci budete vytvářet a odevzdávat ve dvou částech, na sebe navazujících:

Specifikace a modely pro základ aplikace -- 6. týden semestru, max. 30 bodů
specifikace celé aplikace (diagram případů užití a detailní popis nejméně 5 případů užití)
UI wireframes pro 1 netriviální případ užití (pro command-line: storyboard místo wireframes)
doménový model jako UML diagram tříd
jeden model chování: buď stavový model (životního cyklu entity nebo flow obrazovek), nebo model aktivit (workflow průběhu složitějšího PU nebo flow obrazovek)
Implementace s návrhovými vzory a dokumentací -- 12. týden semestru, max. 70 bodů
implementace pokrývající alespoň 4 případy užití s použitím principů objektově-orientovaného návrhu (ve vhodném jazyce dle vlastního výběru) a využívající nejméně 2 návrhové vzory (jiné než Singleton a příp. WebMVC podle implementace)
UML model (soubor Visual Paradigm projektu) zachycující OO návrh, ze kterého implementace vychází; musí obsahovat aktualizované diagramy z první části + dále: diagramy tříd a sekvenční z rozboru dvou případů užití, diagram komponent + může obsahovat další diagramy dle potřeby (popisy návrhových vzorů, vybraných důležitých tříd, apod.)
stručný dokument (cca 4 strany textu) popisující účel aplikace a důvod výběru implementovaných PU a návrh finální podoby aplikace, s vhodně využitými UML diagramy (viz téma dokumentace návrhu z přednášek)
pozn: není třeba, aby odevzdávaný archiv implementace obsahoval UX modely (wireframe/storyboard)
Možná rozšíření za bonusové body, max. 15 bodů

storyboard netriviálního případu užití (2b)
využití dalších 2 a více složitějších návrhových vzorů (8b)
ukázkově kvalitní implementace využívající principy modularity atd. (5b)
implementace API dovolující aplikaci volat jako knihovnu nebo službu + příkladového triviálního klienta (8b)
dokumentační komentáře v kódu a z nich vygenerovaná přehledná dokumentace (5b)
transparentní vývoj na veřejném git úložišti, sledující doporučení pro strukturu open source projektů (github, gitlab) (5b)