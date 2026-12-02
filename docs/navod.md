# Jedáleň – návod pre správu (administrátor, kuchyňa, mzdy)

Správa je na adrese **https://<adresa-aplikácie>/admin**. Prihlasujete sa e-mailom a heslom.
Zamestnanci objednávajú na hlavnej adrese (bez `/admin`) osobným číslom a PINom.

> Návod sa dopĺňa s každou verziou.

## Kto čo môže

| Rola | Môže |
|---|---|
| **Kuchyňa** | denný prehľad, tlač, uzamknutie/odomknutie, jedálny lístok (týždeň, import), prezerať objednávky a uzavreté dni; **objednať a zrušiť jedlo za zamestnanca** (po uzávierke s dôvodom) |
| **Mzdy** | prezerať objednávky, denný prehľad, ceny, skupiny stravníkov, lístky na mesiac, dochádzku a stav mesiaca; exporty pre mzdy (aj Vema) |
| **Administrátor** | všetko: zamestnanci, skupiny a lístky, uzavretie mesiaca, PINy, ceny, uzávierky, nastavenia, opravy objednávok, správcovia, história zmien |

Jeden človek môže mať viac rolí.

## Dvojstupňové overenie (2FA) – nepovinné

Kto chce, zapne si ho vpravo hore → ikona účtu → **Profil** → overovacia aplikácia (napr. Google Authenticator).
Uložte si záložné kódy. Ak niekto stratí telefón, administrátor mu 2FA vypne v časti
**Správcovia → Vypnúť 2FA**.

## Denný prehľad – kuchyňa

**Objednávky → Denný prehľad (kuchyňa)** — otvára sa na dnešok a obed. Na úvodnej **Nástenke** sú počty
na dnes a zajtra; kliknutím sa otvorí príslušný prehľad.

- Hore vyberte **deň** (šípky alebo kalendár, *Dnes*) a **jedlo** (Obed / Večera).
- Pod nadpisom je stav: *Objednávky otvorené* (počty sa ešte môžu meniť do uzávierky), *Po uzávierke*,
  *Uzamknuté* (kto a kedy) alebo *Uzavreté*.
- Veľké čísla: **spolu** a počet pre každé menu (z toho dokupovaná strava). Stránka sa sama obnovuje každú minútu.
- Pri obede je uvedená aj **polievka** dňa (podáva sa každému, v zozname sa nepočíta).
- **Zoznam** je zoradený podľa priezviska; políčko *Hľadať meno…* nájde človeka aj bez diakritiky
  (napr. „simko“). Extra jedlá majú značku **Extra**.

### Keď niekto zabudol objednať (kuchyňa, administrátor)

- **Pridať objednávku** (vpravo hore) — otvorí formulár s dátumom a jedlom, ktoré práve prezeráte; vyberte
  zamestnanca a menu. **Typ ceny sa určí sám** (prvý obed a prvá večera dňa = zamestnanecká strava 1,50 €, ďalšie =
  dokupovaná 6,00 €) a zobrazí sa pred uložením.
- **Zrušiť** v riadku zoznamu zruší objednávku daného človeka.
- **Po uzávierke alebo pri uzamknutom jedle je dôvod povinný** (napr. „Zabudla si objednať, volala o 9:15“).
  Pred uzávierkou dôvod netreba.
- Zoznam a počty sa po pridaní alebo zrušení hneď obnovia. Každá zmena sa zapíše do *Histórie zmien* (kto, kedy, dôvod).
- Kuchyňa **nemôže** meniť typ ceny ani cenu, zamestnancov, ceny, nastavenia či skupiny, ani meniť
  **uzavretý mesiac** (to nemôže nikto). Administrátor môže v *Nastavenia → Objednávanie* obmedziť, koľko dní
  dozadu smie kuchyňa pridávať a rušiť (predvolene bez obmedzenia).
- Mzdy majú denný prehľad len na čítanie.

### Tlač, PDF, Excel

- **Tlačiť** otvorí stránku na tlač a hneď ponúkne tlač (A4, **jeden riadok na zamestnanca** s celým názvom jedla,
  striedavo biele a sivé riadky, štvorček na odškrtnutie výdaja, v hlavičke dátum, jedlo a čas tlače, dole súčty
  za každé menu). Približne 33 ľudí na stranu; hlavička tabuľky sa opakuje na každej strane.
- **PDF** – rovnaký zoznam ako súbor (napr. na poslanie e-mailom).
- **Excel** – rovnaký zoznam s osobnými číslami a strediskami, dole súčty.

Ak tlačíte pred uzávierkou, v hlavičke je upozornenie „Objednávky ešte otvorené do …“.

### Pred víkendom: Tlačiť piatok až nedeľa

Objednávky na sobotu a nedeľu sa uzatvárajú v piatok (v rovnakom čase ako piatkové), aby sa dali všetky zoznamy
vytlačiť pred víkendom. V piatkovom dennom prehľade je tlačidlo **Tlačiť piatok až nedeľa** — vytlačí naraz obed
aj večeru na piatok, sobotu a nedeľu, **každý zoznam na samostatnej strane**. Pred sviatkami (nepracovné dni
z nastavení) sa tlačidlo zobrazí v posledný pracovný deň pred nimi, napr. *Tlačiť 23. 12. – 27. 12.*
Ak niekto po uzávierke volá, kuchyňa ho pridá cez *Pridať objednávku* (s dôvodom).

### Uzamknúť / Odomknúť

- **Uzamknúť** — zamestnanci od tej chvíle nemôžu na tento deň a jedlo objednávať ani rušiť
  (napr. keď kuchyňa začne variť skôr). Zaznamená sa, kto a kedy uzamkol.
- **Odomknúť** zruší ručné uzamknutie. Po automatickej uzávierke sa tým objednávanie pre zamestnancov neotvorí —
  neskoré objednávky a zrušenia zadá kuchyňa alebo administrátor (*Pridať objednávku* / *Zrušiť*, s dôvodom).

## Zamestnanci (administrátor)

**Ľudia → Zamestnanci**

- **Nový zamestnanec:** tlačidlo *Nový zamestnanec* → osobné číslo, priezvisko, meno, stredisko → Uložiť.
  **PIN sa vygeneruje automaticky** — v oznámení kliknite na **Vytlačiť lístok**.
- **Prístupový list** — **jedna strana A4 na zamestnanca**: meno, osobné číslo a **súčasný PIN** veľkým písmom,
  QR kód s adresou a podrobný návod (prvé prihlásenie, ikona na ploche, objednávanie, uzávierky a ceny podľa
  aktuálnych nastavení, PIN). Na šetrenie papiera formát *Malé lístky (8 na A4)*.
  - jednému zamestnancovi: v riadku tlačidlo **Lístok** (alebo *Tlačiť lístok* pri úprave) – hneď, v naposledy
    zvolenom formáte,
  - viacerým naraz: zaškrtnite ich → *Hromadné akcie* → **Tlačiť prístupové lístky**,
  - všetkým, ktorým ešte lístok nebol vytlačený (napr. po importe): tlačidlo **Nevytlačené lístky (N)** hore.

  Pred tlačou sa otvorí okno s voľbami (aplikácia si pamätá vašu poslednú voľbu; dajú sa zmeniť aj hore na stránke tlače
  a tlačidlom *Použiť*):
  - **Zoradiť podľa:** *Priezvisko a meno* · *Osobné číslo* (1, 2 … 10, 11 – číselne) · *Stredisko* (číslo, potom názov)
    · *Skupina stravníkov*.
  - **Zoskupiť:** *Nie* · *Podľa strediska* („Stredisko 14 – Stravovanie (56)“) · *Podľa skupiny stravníkov*
    („Skupina: Lístky (40)“) · *Podľa formy stravy* – ako skupina, ale s názvom z hlavného zoznamu (prvý z *Názvov
    v importe*, napr. „Forma stravy: Objednáva si (40)“). Kto nemá stredisko alebo skupinu, je na konci v časti
    *Bez strediska* / *Bez skupiny*. Skupina = tá, ktorá platí dnes. V každej časti platí zvolené zoradenie.
  - **Nová strana pre každú skupinu** (malé lístky): každá časť začne na novej strane, aby sa dali odovzdať po
    oddeleniach. Pri formáte A4 začína každá časť **titulnou stranou** s názvom a počtom a názov časti je aj
    v päte každého listu.
  - **Formát:** *A4 s návodom* alebo *Malé lístky*.

  **Príklad – všetci zo Stravovania podľa formy stravy:** filter *Stredisko* = „14 – Stravovanie“ → zaškrtávacie
  políčko v hlavičke tabuľky → **Označiť všetkých N** (aj na ďalších stranách) → *Tlačiť prístupové lístky* →
  *Zoskupiť: Podľa formy stravy*. Užitočné filtre: *Stredisko*, *Číslo strediska*, *Skupina stravníkov*,
  *Bez skupiny*, *Lístok ešte nevytlačený*. Naraz sa dá vytlačiť až 1000 zamestnancov.

  Tlačte v Chrome alebo Edge (*Ctrl+P*), mierka 100 %.
  Tlač lístka PIN **nemení** — dá sa vytlačiť znova kedykoľvek. Stĺpec **PIN** ukazuje, či sa PIN dá vytlačiť:
  *na lístku* = áno; *zmenil zamestnanec* = zamestnanec si PIN zmenil sám, aplikácia ho nepozná (na lístku je
  len poznámka); *neznámy* = zamestnanec bol založený pred touto funkciou — vydajte mu nový PIN (*Reset PIN*).
  Lístky obsahujú PIN — odovzdávajte ich osobne.
- **Zabudnutý PIN / nový PIN:** pri zamestnancovi **Reset PIN** (viacerým naraz *Nové PINy + prístupové lístky*)
  → otvorí sa lístok s novým PINom. Starý PIN prestane platiť a zamestnanec sa odhlási na všetkých zariadeniach.
- **Odchod zamestnanca:** nemazať — vypnúť **Aktívny**. Prihlásenie prestane fungovať, história objednávok zostane.

### Import zamestnancov z Excelu

*Zamestnanci → Import z XLSX/CSV*

**Hlavný zoznam (odporúčané).** Jedna tabuľka (Google Sheets → stiahnuť ako XLSX alebo CSV) so stĺpcami:

| Vema | Name | Workplace no. | Workplace | Dochádzka | Name in attendance | Forma stravy |
|---|---|---|---|---|---|---|
| 181 | Kováčiková Mariana | 11 | Administratíva | 181-1 | Kováčiková M. | Povinná - len obed |
| 285 | Vágner Miroslav | 41 | Plniareň | | | |

- **Vema** = osobné číslo = prihlasovacie číslo zamestnanca (a Vema číslo pre mzdy). Náhľad to napíše: *Osobné číslo = Vema číslo*.
- **Name** = „Priezvisko Meno“: posledné slovo je meno, všetko pred ním priezvisko (*Filip Hanzen Erika* → Filip Hanzen / Erika).
  Tituly (Ing., Mgr., Bc., MUDr., PhD. …) sa vynechajú. Mená s 3 a viac slovami náhľad označí na kontrolu.
- **Workplace no.** = číslo strediska (podľa neho účtovníctvo triedi exporty), **Workplace** = názov strediska.
- **Dochádzka** = číslo vo WebVisitore, napr. `181-1` (uloží sa 181). Prázdne = bez čísla v dochádzke; pri skupinách s lístkami
  alebo povinnou stravou náhľad upozorní, že sa použije osobné číslo.
- **Name in attendance** sa neukladá – len kontrola: ak priezvisko alebo začiatočné písmeno nesedí, náhľad upozorní
  (pravdepodobne zlé číslo v stĺpci Dochádzka).
- **Forma stravy** = názov skupiny stravníkov alebo jeden z jej **Názvov v importe**. Neznáma hodnota je chyba v riadku.
  **Prázdne = ešte nenastavené:** zamestnanec sa uloží, náhľad ho ukáže v zozname *Nenastavená forma stravy* a kým nedostane
  skupinu, je v dennom režime (môže si objednávať). Existujúcemu zamestnancovi prázdna bunka skupinu nikdy nezmení.
- Ďalšie stĺpce (napr. `#`) sa ignorujú. Na veľkosti písmen, diakritike, bodkách a medzerách v názvoch stĺpcov nezáleží.

**Ako to používať:** hlavný zoznam udržiavajte na jednom mieste a **nahrajte ho znova kedykoľvek** (nástup, zmena strediska,
zmena formy stravy). Párovanie je podľa Vema čísla, nikto sa nezdvojí. Prázdna bunka = bez zmeny. **Nikto sa nemaže**
(odchod: zaškrtnite *Deaktivovať …*). Ľudia nahratí skôr v pôvodnom formáte (osobne_cislo = Vema) sa len aktualizujú; ak mal
niekto osobné číslo s nulou na začiatku (*0181*), spáruje sa podľa Vema čísla a jeho prihlasovacie číslo sa nemení.

**Odkedy platí skupina:** kto ešte nemá žiadnu skupinu, dostane ju **od dnes**; zmena z jednej skupiny na inú platí
**od 1. dňa budúceho mesiaca**. V náhľade môžete pole **Skupina platí od** nastaviť pre všetky zmeny naraz (aj pre nových).

**Odporúčané skupiny pri prvom nastavení** (*Ľudia → Skupiny stravníkov*, pole *Názvy v importe* = hodnoty zo stĺpca Forma stravy):

| Forma stravy v zozname | Skupina | Režim |
|---|---|---|
| Povinná - len obed | napr. *Povinná – obed* | povinná strava, **1** jedlo za odpracovaný deň |
| Povinná - obed+večera | napr. *Povinná – obed a večera* | povinná strava, **2** jedlá za odpracovaný deň |
| Objednáva si | napr. *Lístky* | režim lístkov, odhad **podľa plánu smien** |

8 h aj 12 h môžu byť v jednej skupine *Objednáva si*, lebo odhad lístkov sa počíta zo skutočného plánu smien vo WebVisitore.

**Kto ešte nemá formu stravy:** na nástenke je upozornenie *N aktívnych zamestnancov bez formy stravy* → otvorí zoznam
s filtrom **Bez skupiny** → označte ľudí → hromadná akcia **Priradiť skupinu** (skupina + *Platí od*; prázdne = rovnaké
pravidlo ako pri importe).

Postup importu:

1. Vyberte súbor → **Načítať a skontrolovať**. Uvidíte, kto pribudne, čo sa zmení, počty podľa skupín, upozornenia a riadky
   s chybou (tie sa preskočia).
2. Ak chcete vypnúť ľudí, ktorí v súbore nie sú (odišli), zaškrtnite **Deaktivovať …** (zoznam mien je pod tým).
3. **Uložiť zmeny.** **Noví zamestnanci dostanú PIN automaticky** — v oznámení kliknite na **Vytlačiť lístky nových**
   (alebo neskôr tlačidlo *Nevytlačené lístky*).

**Šablóna** na stránke importu je v tomto formáte (vymyslení ľudia). Funguje aj **pôvodný formát** so stĺpcami
`osobne_cislo`, `priezvisko`, `meno`, `stredisko`, `stredisko_cislo`, `aktivny`, `skupina`, `vema_cislo`, `cislo_dochadzka` …
(ak súbor má stĺpec `osobne_cislo`, kľúčom je ono).

## Jedálny lístok (kuchyňa, administrátor)

**Jedálny lístok → Jedálny lístok** — tabuľka na celý týždeň (predvolene budúci).

- Pri obede je prvý riadok **P = polievka** (podáva sa ku každému obedu, zamestnanci ju vidia, ale neobjednávajú),
  pod ňou **Menu 1** a **Menu 2**. Pri večeri je jedno jedlo.
- Do políčok píšte názov jedla, vedľa alergény (čísla 1 – 14 oddelené čiarkou, napr. `1,3,7`).
- **+ ďalšie menu** pridá riadok (Menu 4, 5, …).
- **Doplniť z minulého týždňa** skopíruje jedlá do prázdnych políčok (nič neprepíše).
- **Uložiť týždeň.**
- Vymazaný názov = jedlo sa z ponuky odstráni.
- Ak meníte alebo odstraňujete jedlo, ktoré si už niekto objednal, aplikácia ukáže **zoznam dotknutých
  zamestnancov** a čaká na potvrdenie. Ich objednávky zostávajú platné — odporúčame ich informovať.

### Tlač jedálneho lístka na celý týždeň

V tabuľke týždňa tlačidlo **Tlačiť týždeň** (alebo **PDF**): A4 na šírku, pondelok – nedeľa, polievka, Menu 1,
Menu 2, večera s alergénmi a vysvetlivkami alergénov dole. Uzavreté dni sú vyznačené. Vhodné na nástenku.
Tlačte na šírku.

### Import jedálneho lístka z Excelu

**Jedálny lístok → Import lístka**. Najjednoduchšie je stiahnuť **šablónu** a vyplniť ju:
**jeden riadok = jeden deň**, stĺpce

| datum | polievka | obed_1 | obed_2 | vecera |
|---|---|---|---|---|
| 16.11.2026 | Fazuľová polievka (1,9) | Hovädzí guláš, knedľa (1,3,7) | Zeleninové rizoto (7,9) | Palacinky s džemom (1,3,7) |

- Alergény píšte do zátvorky za jedlo (alebo do samostatného stĺpca, napr. `obed_1_alergeny`).
- Prázdna bunka nič nemení — napr. ak chcete doplniť len večeru.
- Postup: vybrať súbor → **Načítať a skontrolovať** → skontrolovať zoznam (nové / zmena / bez zmeny, chybné riadky
  s číslom riadku) → **Uložiť jedálny lístok**. Potom sa otvorí týždeň v tabuľke na kontrolu.
- Súbor môže byť XLSX alebo CSV. Funguje aj starší formát (jeden riadok na jedlo: `datum, jedlo, cislo_menu, nazov, alergeny`).
- Vlastná tabuľka s **dátumami v prvom riadku** (deň vedľa dňa) zatiaľ nie je podporovaná — import ukáže, čo našiel
  v prvom riadku („Nerozpoznané stĺpce (v súbore: 2026-11-23, …)“). Použite šablónu (jeden riadok = jeden deň).

## Uzavreté dni (administrátor)

**Jedálny lístok → Uzavreté dni → Nový**: dátum, jedlo (prázdne = celý deň), poznámka (napr. *Sviatok*).
Zamestnanci v ten deň uvidia „uzavreté“ s poznámkou a nemôžu objednať.

## Ceny (administrátor; mzdy iba čítajú)

**Nastavenia → Ceny**. Hore je **aktuálna cena** zamestnaneckej a dokupovanej stravy.
Zmena ceny = **Nová cena** s dátumom *Platí od* (deň jedla, najskôr zajtra). Staré objednávky si
ponechajú cenu, za ktorú boli objednané. Cenu, ktorá už platí, nemožno meniť — zadajte novú.

## Uzávierky a nastavenia (administrátor)

- **Nastavenia → Jedlá a uzávierky:** dokedy sa dá objednať obed/večeru (v ten istý deň alebo deň vopred, čas).
- **Nastavenia → Objednávanie:** koľko dní dopredu sa dá objednať a voliteľne najviac koľko dokupovaných jedál (6 €)
  môže mať zamestnanec na jedno jedlo a deň (okrem zamestnaneckej stravy). Prázdne = bez obmedzenia (predvolené).
  Tu je aj **Názov aplikácie** (napr. *KBZ* — názov pod ikonou na ploche telefónu, v hlavičke a v návode na lístkoch;
  zmestí sa asi 12 znakov) a **Názov firmy** (prístupové listy, prihlasovacia stránka).
  **Kuchyňa: najviac dní dozadu** — koľko dní dozadu môže kuchyňa pridávať a rušiť objednávky za zamestnancov
  (0 = bez obmedzenia, predvolené). Administrátor obmedzený nie je.
  **Víkendové objednávky uzatvárať v piatok** (zapnuté) — jedlá na sobotu a nedeľu sa objednávajú do piatku
  v obvyklom čase. **Ďalšie nepracovné dni** — jeden dátum alebo rozsah na riadok (napr. `24.12.2026–26.12.2026`,
  `6.1.2027`): jedlá sa v tie dni podávajú, ale objednávky na ne sa uzavrú v posledný pracovný deň pred nimi
  (sviatok v pondelok → v piatok). Ak sa v daný deň nevarí vôbec, použite *Uzavreté dni*.

**Ako sa určuje cena:** každý deň je prvý obed a prvá večera zamestnanca sú **zamestnanecká strava** za 1,50 €, každé ďalšie jedlo
je **dokupovaná strava** za 6,00 €. Aplikácia nevie, či mal zamestnanec 8- alebo 12-hodinovú smenu (pri 8 h má nárok len na jednu
zamestnaneckú stravu), preto je pri mesačných súhrnoch upozornenie *„Cena stravy je odhadom a po porovnaní s dochádzkou
sa môže zmeniť.“* Úpravu podľa dochádzky robia mzdy.

## Lístky – skupiny stravníkov (administrátor)

Popri **dennom režime** (prvý obed a prvá večera dňa za 1,50 €) môže skupina zamestnancov používať **režim lístkov**:

- Každý zamestnanec skupiny dostane na mesiac **počet lístkov**. Jeden lístok = jedno jedlo za 1,50 € (zamestnanecká strava).
- **Bez denných limitov** – v jeden deň môže mať aj 3 obedy za lístky.
- Keď lístky v mesiaci minie, každé ďalšie jedlo stojí 6,00 € (dokupovaná strava); aplikácia to pred objednaním povie.
- Lístky patria **mesiacu jedla** (nie dňu objednania), nevyužité na konci mesiaca prepadnú, nedajú sa presúvať.
- Za lístky sú vždy **najskoršie jedlá mesiaca**; za 6 € sú tie posledné. Keď zamestnanec niečo zruší alebo sa zmení počet
  lístkov, ceny v mesiaci sa hneď prepočítajú (napr. 18 lístkov a 19 jedál → posledné jedlo 6 €; zruší jedno → všetky za 1,50 €).

Kto nie je v žiadnej skupine, je v dennom režime. Kým nevytvoríte skupinu v režime lístkov, nič sa nemení.

### Nastavenie skupín

**Ľudia → Skupiny stravníkov → Vytvoriť**: názov (napr. *8 h*, *12 h*, *Brigádnici*), **lístkov na mesiac** (predvolený počet)
a režim. **Zmeniť režim** pri skupine: nový režim a dátum *Platí od* (predvolene dnes, môže byť aj v budúcnosti). Platí pre
jedlá od toho dňa, staršie si ponechajú ceny. Ak už sú od toho dňa objednané jedlá, pred uložením vidíte, koľkým zamestnancom
a objednávkam sa zmení cena a o koľko eur.

**Zaradenie zamestnanca:** v karte zamestnanca pole **Skupina stravníkov** a **Skupina platí od** – predvolene od 1. dňa
budúceho mesiaca, aby sa nezmenili už objednané jedlá. Ak zvolíte skorší dátum, pod poľom uvidíte, čo sa prepočíta.
Hromadne cez **Import zamestnancov** so stĺpcom `skupina` / `Forma stravy` (názov skupiny alebo jej *Názvy v importe*; kto
ešte nemá skupinu, od dnes; zmena z inej skupiny od 1. dňa budúceho mesiaca; neznámy názov je chyba v riadku; prázdne = bez
zmeny), alebo v zozname zamestnancov hromadnou akciou **Priradiť skupinu**.
V zozname zamestnancov je stĺpec *Skupina*, filter podľa skupiny a filter **Bez skupiny**.

### Lístky na mesiac

**Objednávky → Lístky na mesiac**: zvoľte mesiac.

- Hore **skupiny v režime lístkov** s počtom lístkov na tento mesiac (predvyplnené z minulého mesiaca, inak z predvoleného počtu).
- Dole **zamestnanci** s počtom *pridelené / použité / zostáva* a stĺpcom **Individuálne** (nástup alebo odchod počas mesiaca,
  dlhšia neprítomnosť). Prázdne = počet skupiny.
- **Uložiť** uloží všetko naraz. Ak sa tým zmenia ceny už objednaných jedál, aplikácia najprv ukáže koľko a o koľko eur
  a uloží až po *Uložiť a prepočítať*.

Lístky existujú automaticky na každý mesiac (aj na budúci, na ktorý sa objednáva vopred) – nič netreba generovať.
Pri prechode skupiny na lístky v polovici mesiaca nastavte počet na zvyšok mesiaca tu.

### Koniec mesiaca: konečné lístky a uzavretie

1. Podľa dochádzky pripravte súbor (XLSX alebo CSV) so stĺpcami **`osobne_cislo`** a **`listky`**
   (ďalšie stĺpce ako `priezvisko`, `meno` sa ignorujú; oddeľovač `;` `,` alebo tabulátor; UTF-8 alebo Windows-1250;
   osobné číslo ako text, aby ostali nuly na začiatku). Šablónu stiahnete na stránke importu.

   ```
   osobne_cislo;listky;priezvisko;meno
   1001;19;Nováková;Mária
   1002;22;Kováč;Peter
   ```
2. **Objednávky → Konečné lístky (import)** → mesiac → súbor → **Načítať a skontrolovať**. Pre každého uvidíte
   lístky pred → po, počet jedál, koľkým jedlám sa zmení cena a sumu pred → po. Chyby po riadkoch (neznáme osobné číslo,
   zamestnanec nie je v režime lístkov, záporné alebo neceločíselné číslo) sa preskočia. Zamestnanci v režime lístkov,
   ktorí v súbore chýbajú, sú uvedení ako upozornenie a ponechajú si súčasný počet.
3. **Uložiť a prepočítať** – počty sa uložia ako individuálne lístky na mesiac a ceny sa prepočítajú.
4. **Uzavrieť mesiac** (ponúkne sa hneď, alebo na stránke *Lístky na mesiac*). Po uzavretí sa v mesiaci nedajú meniť
   objednávky, lístky ani typy cien – pre nikoho, ani v dennom režime. Exporty potom namiesto upozornenia na odhad
   uvádzajú *„Mesiac uzavretý – konečné ceny.“* **Otvoriť mesiac** sa dá s povinným dôvodom (zapíše sa do histórie zmien).

## Dochádzka a mesačná uzávierka (administrátor)

Lístky (a povinná strava) sa počas mesiaca riadia **plánom smien a skutočnou dochádzkou** z WebVisitora.
Most (bridge) na serveri DOCKER01 ich **každú noc** posiela do aplikácie – nikto nič neprepisuje ani nenahráva.

**Mesačná rutina:**

1. **Počas mesiaca: nič.** Zamestnanci vidia odhad lístkov (*Zostáva 7 z 20 lístkov*), ktorý sa každú noc spresní.
2. **Po 10. dni nasledujúceho mesiaca** (keď vedúci dokončia opravy dochádzky):
   - **Objednávky → Dochádzka → Finalizovať mesiac** → **Synchronizovať teraz** a počkať (do 5 minút), alebo
     *Pokračovať s poslednými dátami*;
   - **Náhľad**: len zamestnanci, ktorým sa niečo mení oproti odhadu (*Zobraziť všetkých* ukáže všetkých):
     lístky odhad → konečné, povinná strava, koľko jedál mení cenu, € pred → po a upozornenia
     (nevyplnené plánované dni, neuzamknutá dochádzka, ponechaný individuálny počet, bez dochádzky);
   - **Uložiť** → **Uzavrieť mesiac**;
   - **Objednávky → Exporty → Export do miezd** (*Formát Vema – predbežný*) → súbor pre Vemu.

**Ako sa počítajú jedlá z dochádzky** (čas *Celkom*, bez automatického odpočtu obeda):

| Odpracované za deň | Jedál |
|---|---|
| 0 alebo len neprítomnosť (dovolenka, PN, …) | 0 |
| viac ako 4:00 a menej ako 10:00 | 1 |
| 10:00 a viac | 2 |

Hranice sa dajú zmeniť v *Nastavenia → Dochádzka – synchronizácia*. Pri zamestnancovi sa dá nastaviť **Max. jedál za deň**
(napr. 1 = len obedy účtovať).

- **Počas mesiaca (odhad):** budúci deň = podľa plánu smeny; minulý deň s dochádzkou = skutočnosť; minulý plánovaný deň,
  ktorý ešte nie je vyplnený = podľa plánu (chýbajúce údaje lístky nezoberú); práca navyše v deň voľna = skutočnosť.
- **Pri finalizácii:** len skutočná dochádzka. Nevyplnený plánovaný deň = 0 a je označený – overte ho s oddelením.

**Poradie, odkiaľ sa berie počet lístkov** (stĺpec *Zdroj* v *Lístky na mesiac*): individuálny počet → konečná dochádzka
→ import konečných lístkov → odhad z dochádzky → počet skupiny na mesiac → predvolený počet skupiny.
Individuálny počet má prednosť vždy; po finalizácii sa import konečných lístkov už nepoužije.

### Povinná strava (napr. kuchyňa)

Skupina v režime **Povinná strava**: za každý odpracovaný deň sa automaticky účtuje **N jedál** za zamestnaneckú cenu
(N je nastavenie skupiny, predvolene 2; max. jedál za deň pri zamestnancovi ho môže znížiť), či zje alebo nie. Dni voľna
sa neúčtujú. Tieto jedlá sa neobjednávajú a nie sú v zozname pre kuchyňu. Čo si objednajú v aplikácii (jedlo so sebou),
je vždy dokupovaná strava za 6,00 €.

### Stránka Dochádzka

**Objednávky → Dochádzka** (mesiac): posledná synchronizácia a prípadná chyba mosta, *uzamknuté u X z Y zamestnancov*,
**nepárované osobné čísla** z WebVisitora, zamestnanci v režime lístkov / povinnej stravy **bez dochádzky** (platí pre nich
počet skupiny), **nevyplnené plánované dni** a pre každého lístky (odhad, konečné, ktoré platia) a povinnú stravu.
Ak sa dochádzka zmení **po uzavretí mesiaca**, ceny sa nezmenia – zobrazí sa upozornenie *Dochádzka sa zmenila po uzavretí*
s rozdielmi; mesiac potom môžete otvoriť (s dôvodom) a znova finalizovať, alebo to vyrovnať v ďalšom mesiaci.

Na nástenke je **posledná synchronizácia** – ak je červená (viac ako 36 h), most na DOCKER01 nebeží; povedzte to správcovi
servera (návod: `bridge/README.md`). Kým most nebeží, fungujú ručné nástroje (individuálny počet, import konečných lístkov).

**Nastavenia → Dochádzka – synchronizácia:** token pre most (zobrazí sa len raz; nový token zruší starý), povolené IP adresy
a hranice pre 1 a 2 jedlá.

### Brigádnici a študenti (odhad podľa objednávok)

Brigádnici nemajú plán smien, preto by im odhad podľa plánu dal 0 lístkov. Pre ich skupinu (režim **Lístky**) nastavte
v *Skupiny stravníkov* **Odhad počas mesiaca: podľa objednávok**:

- Počas mesiaca je **každé objednané jedlo za 1,50 €** (zamestnanec vidí *„Cena sa potvrdí podľa dochádzky na konci mesiaca.“*).
- Pri **finalizácii** rozhoduje dochádzka ako u ostatných: koľko jedál podľa odpracovaného času, toľko lístkov; posledné
  jedlá nad tento počet budú za 6,00 €. Náhľad finalizácie takých brigádnikov zvýrazní (*brigádnik: 2 jedlá → 6 €*).
- Brigádnik bez akejkoľvek dochádzky ostane pri počte objednávok (všetko 1,50 €) a v náhľade je označený *bez dochádzky* –
  ak treba, nastavte mu počet ručne v *Lístky na mesiac*.

### SZČO – pevná cena a fakturácia

1. **Skupiny stravníkov → Vytvoriť**: režim **Pevná cena**, vysporiadanie **faktúra**, voliteľne *max. jedál na obed /
   večeru za deň*.
2. **Nastavenia → Pevné ceny → Nová pevná cena**: pre skupinu (predvolená cena) alebo pre jedného človeka, pre všetky jedlá
   alebo len obed / večeru, s dátumom *Platí od* (dátum jedla). Platí: osobná cena pre jedlo → osobná cena → cena skupiny
   pre jedlo → cena skupiny. Už objednané jedlá si ponechajú cenu, za ktorú boli objednané; cenu, ktorá už platí, nemožno
   meniť – zadajte novú.
3. V karte zamestnanca vyplňte **Fakturačné údaje** (názov, IČO, DIČ, adresa, e-mail, poznámka) – zobrazia sa, keď je
   v skupine s fakturáciou. V karte vidíte aj pevnú cenu, ktorá mu práve platí.

Pri objednávaní vidí zamestnanec svoju cenu, nemá lístky ani dokupovanú stravu; do dochádzky ani na stránku *Dochádzka* sa
nezapočítava. **Mesačne:** *Objednávky → Exporty → Fakturácia (SZČO)* – hárok *Súhrn* (jeden riadok na osobu s fakturačnými
údajmi, počtom obedov / večerí, cenou a sumou) a hárok *Detail* (každé jedlo, príloha k faktúre). Faktúry vystavuje
účtovníctvo. Formát je **predbežný** – upraví sa podľa účtovníctva. Ľudia s fakturáciou **nie sú v exporte do Vemy**.
O tom, či sa človek v mesiaci fakturuje, rozhoduje jeho skupina posledný deň mesiaca.

**SZČO s povinnou stravou** (napr. SZČO v kuchyni): skupina v režime **Povinná strava** s vysporiadaním **faktúra**.
Ak má skupina alebo človek **pevnú cenu** (*Pevné ceny*), povinná strava aj jedlá z aplikácie sa účtujú za ňu
(povinná strava ako obed, bez dialógu o 6 €); bez pevnej ceny 1,50 € a jedlá z aplikácie 6,00 €. Fakturujú sa
v exporte *Fakturácia* (povinná strava v stĺpci *ostatné*).

**Číslo v dochádzke:** ak má niekto vo WebVisitore iné číslo ako osobné číslo v aplikácii (napr. SZČO s číslom
z Pramenu), vyplňte v karte zamestnanca **Číslo v dochádzke (WebVisitor)** (alebo stĺpec `cislo_dochadzka` v importe).
Dochádzka sa potom páruje podľa neho; prázdne = osobné číslo.

### Zmena osobného čísla

Osobné číslo sa dá zmeniť v karte zamestnanca (zmena sa zapíše do histórie). Objednávky a história ostanú – sú naviazané
na zamestnanca, nie na číslo. **Import zamestnancov páruje podľa osobného čísla**: ak sa niekomu číslo zmenilo (napr. SZČO
s číslom z Pramenu), zmeňte ho **najprv v karte**, až potom importujte súbor s novým číslom – inak import vytvorí nového
človeka. Náhľad importu upozorní, ak má nové číslo rovnaké meno ako existujúci zamestnanec.

### Vema čísla

Pri zamestnancovi je pole **Vema číslo** (osobné číslo vo Veme, môže sa líšiť od osobného čísla). V exporte je bez núl na
začiatku. Tlačidlo **Doplniť Vema čísla** v zozname zamestnancov ho jednorazovo doplní z osobného čísla (003 → 3) všetkým,
ktorí ho ešte nemajú. Zamestnanec so sumou bez Vema čísla export zablokuje (zobrazí sa zoznam). Import zamestnancov
pozná stĺpce `vema_cislo` a `max_jedal_za_den` (1, 2 alebo `-` = bez obmedzenia).

## Objednávky

**Objednávky → Všetky objednávky** — filtre vpravo hore (obdobie, jedlo, typ, stav, zamestnanec), vyhľadávanie podľa mena alebo osobného čísla.

Kuchyňa a administrátor:

- **Objednať za zamestnanca** (pre ľudí bez telefónu alebo keď zabudli): zamestnanec, dátum, jedlo, menu. Typ ceny
  sa určí sám (prvý obed a prvá večera dňa = zamestnanecká strava, ďalšie = dokupovaná) a zobrazí sa pred uložením.
- Pri objednávke **Opraviť → Zrušiť**.
- Po uzávierke alebo uzamknutí je **dôvod povinný**.

Len administrátor: **Opraviť → Zmeniť jedlo / Zmeniť typ ceny** (dôvod pri zmene typu ceny vždy).
  V režime lístkov sa typ ceny ručne nemení – určuje ho počet lístkov (upravte ho v *Lístky na mesiac*).

## Exporty pre mzdy (mzdy, administrátor)

**Objednávky → Exporty**

### Mesačný prehľad

Vyberte **mesiac** (prvých 10 dní v mesiaci je predvolený minulý mesiac) → **Stiahnuť Excel**.
Súbor `stravovanie_RRRR-MM_mesacny.xlsx` má dva hárky:

- **Mesiac** – pre každého zamestnanca blok: v hlavičke dni v týždni (víkendy sú podfarbené), pod tým
  počet jedál zamestnaneckej a dokupovanej stravy v každom dni (obed + večera v ten istý deň = 2), vpravo *Spolu* a *Suma €*.
  Pri zaškrtnutí **Rozdeliť na obed / večeru** sú riadky zvlášť pre obed a večeru.
  Tlačí sa na A4 na šírku, celý mesiac na šírku strany.
- **Súhrn** – jeden riadok na zamestnanca: osobné číslo, priezvisko, meno, stredisko, počty a sumy
  zamestnaneckej a dokupovanej stravy, celková suma a za nimi *Skupina*, *Režim* (`denny` / `listky` / `zmiesany`
  pri zmene režimu počas mesiaca) a *Lístky pridelené / použité / prepadnuté* (len za časť mesiaca v režime lístkov).
  Tento hárok je určený na prenos do miezd.

Pri otvorenom mesiaci je v exporte upozornenie na odhad (pri lístkoch aj *„Počet lístkov sa na konci mesiaca upraví podľa
dochádzky.“*), pri uzavretom *„Mesiac uzavretý – konečné ceny.“* Stav posledných mesiacov vidíte hore na stránke Exporty.

Počítajú sa iba platné (nezrušené) objednávky, za uloženú cenu (v dennom režime cena z času objednania, v režime lístkov
aktuálny stav podľa počtu lístkov).
V prehľade sú všetci, kto v mesiaci jedli (aj ľudia, ktorí medzičasom odišli). **Aj aktívni zamestnanci bez
objednávok** pridá aj tých, ktorí nejedli ani raz (s nulami).

### Zoznam objednávok

Zvoľte obdobie (max. 1 rok) a formát **Excel** alebo **CSV** → **Stiahnuť**. Jeden riadok na objednávku,
aj zrušené (stĺpec `stav`), s osobným číslom, strediskom, menu, typom, cenou, časom vytvorenia/zrušenia a režimom (`rezim`) —
vhodné na kontingenčnú tabuľku alebo napojenie na iný systém.

### Export do miezd (Vema)

Mesiac a formát → **Stiahnuť**. Jeden riadok na zamestnanca: `vema_cislo, priezvisko, meno, zamestnanecka_ks,
dokupovana_ks, povinna_ks, suma_eur` (suma = objednávky + povinná strava, rovnaká ako v hárku Súhrn). Ľudia so
skupinou s vysporiadaním faktúrou (SZČO) v ňom nie sú – pre nich je export *Fakturácia*.
**Formát Vema je predbežný** – upraví sa podľa vzorového súboru, ktorý mzdy dnes do Vemy importujú.
Pri otvorenom mesiaci sa najprv zobrazí upozornenie, že ide o **odhad**.

Každé stiahnutie exportu sa zapíše do *Histórie zmien*.

## Správcovia (administrátor)

**Ľudia → Správcovia**: meno, e-mail, role, heslo (min. 12 znakov). Nikoho nemažte — vypnite *Aktívny*.
Sami sebe nemôžete odobrať rolu administrátora.

## Zálohy (administrátor)

**Nastavenia → Zálohy.** Databáza sa zálohuje automaticky **každú noc o 02:30** a zálohy sa uchovávajú
30 dní. Tlačidlo **Zálohovať teraz** vytvorí zálohu hneď (napr. pred väčšou zmenou), **Stiahnuť** ju uloží
do počítača. Zálohy obsahujú osobné údaje — ukladajte ich iba na bezpečné miesto.

Ak je na stránke **červené upozornenie**, nočná záloha neprebehla (pravdepodobne nebeží plánovač na serveri) —
dajte vedieť správcovi servera. Obnovu zo zálohy robí správca servera (README → Backups).

## História zmien (administrátor)

**Nastavenia → História zmien**: kto, kedy a čo zmenil (objednávky, ceny, jedálny lístok, zamestnanci,
uzamknutia, nastavenia) vrátane dôvodu opravy. Detail záznamu ukáže hodnoty pred a po zmene.

---

# Návod pre zamestnancov

*(Môžete vytlačiť a vyvesiť alebo poslať zamestnancom.)*

## Prvé prihlásenie

1. Od vedúceho dostanete **lístok** s osobným číslom, PINom a QR kódom.
2. Naskenujte **QR kód** fotoaparátom telefónu (alebo zadajte adresu z lístka).
3. Zadajte **osobné číslo** a **PIN** → *Prihlásiť sa*. Na tomto telefóne už zostanete prihlásený.
4. Pridajte si ikonu na plochu:
   - **Android (Chrome):** ponuka ⋮ → *Pridať na plochu* / *Inštalovať aplikáciu*,
   - **iPhone (Safari):** tlačidlo Zdieľať □↑ → *Pridať na plochu*.
5. Odteraz otvárajte aplikáciu ikonou **Jedáleň**.

### Tmavý režim

Vpravo hore (aj na prihlasovacej stránke) je tlačidlo **mesiac / slnko**: prepína medzi svetlým a tmavým režimom.
Kým ho nestlačíte, aplikácia sa riadi nastavením telefónu alebo počítača. Voľba sa pamätá na danom zariadení.

## Objednávanie

- Hore vyberte **deň** (alebo potiahnite prstom doľava/doprava). Bodka pod dňom = máte objednané.
- **Ťuknite na jedlo = objednané.** Jedlo sa zafarbí a ukáže sa ✓ a cena.
- Ťuknite znova na objednané jedlo → *Zrušiť objednávku* alebo *Dokúpiť ďalšie rovnaké jedlo za 6,00 €*
  (napr. druhá porcia toho istého). Pri viacerých rovnakých sa ruší najprv dokupované.
- Keď zrušíte jedlo za 1,50 € a máte ešte dokupované jedlo (6,00 €) v ten istý obed/večeru, to sa automaticky
  zmení na zamestnaneckú stravu za 1,50 €.
- Ťuknete na iné jedlo, keď už máte objednané → *Zmeniť na …* (vymení jedlo) alebo
  *Dokúpiť ďalšie jedlo za 6,00 €* (jedlo navyše).
- **Polievka** sa podáva ku každému obedu, neobjednáva sa.
- Objednávať a rušiť sa dá do uzávierky (čas vidíte pri jedle: *otvorené do 7:30*). Potom je jedlo *uzamknuté*;
  zmenu urobí už len kuchyňa alebo administrátor.
- **Víkend sa objednáva do piatku:** obed a večera na sobotu a nedeľu sa dajú objednať len do piatku, v rovnakom čase
  ako piatkové (napr. *objednávky do piatku 4. 12. 7:30*). V pásiku dní je pri sobote a nedeli značka **do Pi**
  a nad jedlami daného dňa upozornenie. Rovnako pri sviatkoch a iných nepracovných dňoch (napr. Vianoce) —
  objednávky sa uzavrú v posledný pracovný deň pred nimi.

## Cena

- **1,50 €** — prvý obed a prvá večera v daný deň (**zamestnanecká strava**).
- **6,00 €** — každé ďalšie jedlo v ten istý deň (**dokupovaná strava**). Pred objednaním sa vždy ukáže cena.
- **Ak ste v skupine s lístkami:** máte na mesiac určitý počet lístkov. Každé jedlo (aj viac v jeden deň) je za lístok
  za 1,50 €, kým lístky nemíňate; potom 6,00 €. Hore pri dňoch vidíte *„Zostáva 7 z 20 lístkov – november“*.
  Nevyužité lístky na konci mesiaca prepadnú. Ak zrušíte jedlo, lístok sa vráti.
- **Povinná strava** (napr. kuchyňa): jedlá za odpracované dni sa účtujú automaticky podľa dochádzky; čo si objednáte
  v aplikácii (so sebou), je za 6,00 €.
- V časti **Môj mesiac** vidíte všetky objednávky a sumu za mesiac (pri lístkoch aj pridelené / použité / zostáva,
  pri povinnej strave jedlá podľa dochádzky).
- **Brigádnici:** každé jedlo je počas mesiaca za 1,50 €; konečnú cenu potvrdí dochádzka na konci mesiaca.
- **SZČO:** každé jedlo je za vašu pevnú cenu (vidíte ju pri objednaní).
  *Cena stravy je odhadom a po porovnaní s dochádzkou sa môže zmeniť* (napr. pri 8-hodinovej zmene patrí
  jedna zamestnanecká strava denne).

## Účet a PIN

- **Účet → Zmena PIN**: zadajte súčasný PIN a dvakrát nový (4 – 6 číslic). Na ostatných zariadeniach budete odhlásený.
- **Zabudnutý PIN:** povedzte vedúcemu/administrátorovi — dostanete nový lístok.
- Na **spoločnom telefóne alebo počítači** sa po objednaní odhláste (*Účet → Odhlásiť sa*).
- Po viacerých nesprávnych PINoch sa prihlásenie na chvíľu zablokuje (1 až 15 minút).

