# Vienas operacinių projektų registras ir tolesnis planas

Data: 2026-12-08. Ankstesnį vietinį Projektu-registras.md (v0.2 checkpoint) pakeičia šis savininko 2026-12-08 patvirtintas registras; istorinis [PROJECT_ROADMAP](PROJECT_ROADMAP.md) saugomas. 2rasi tyrimų prioritetai lieka jo [PORTFOLIO_ROADMAP](https://github.com/olemoz1977/2rasi-web/blob/hero-webgl/PORTFOLIO_ROADMAP.md). Nekeisti research gate taisyklių. WIP limitas 2, vienas vystomas, vienas testuojamas; idėjų kiekis neribojamas.

| ID | Prioritetas | Projektas | Būsena / kitas konkretus veiksmas |
|---|---|---|---|
| P01 | 1 | OMESG360 | v0.4 įdiegta, CORE UAT + recovery PASS → v1.0 source kandidatas parengtas → live inventorius/private config/backup → savininko leidimas produkcijai |
| P02 | 2 | PDTV | išsaugoti RC4 ir RC5-preview source bei RC2 API, patikrinti faktinę serverio versiją; RC5 istorija/saugykla, priėmimo testas |
| P04 | 3 | VSM | v0.5.0-r24, atkurti visą funkcinį kontekstą ir dabartinį staging, baigtinis trūkumų sąrašas, stabilus pilotas |
| P03 | 4 | NoS / Problema | inventorizuoti source; paprastas LT/EN paaiškinimas, diktavimas, žinių bazė, operatorius/meistras atsakomybės |
| P05 | Eilė | Jaunųjų vadovų simuliatorius | 2rasi Praktika, patikrinti L2 ir visą mokymosi ciklą, nekurti antros aplikacijos |
| P06 | Eilė | Akademija / matrica / DVK | vienos darbo vietos pilotas, remtis esamomis vizijomis ir darbo grafiku; nekurti naujo kodo iš vizijos |
| P07 | Palaikymas | Leadership 360 | frozen integracija; tik defektas arba aiškus reikalavimas |
| P08 | Palaikymas | 2rasi | esamų produktų palaikymas, tyrimų portfelio dokumentai |
| P09 | Evidence gate | 2Pair | Wave1/Calibration įrodymai, ne naujas core redesign |
| P10 | Palaikymas | PrioLens | audituoti dabartinį runtime prieš pakeitimus |
| P11 | Evidence gate | ConflictLab / Wave1 | duomenų būsenos patikra; saugoti protokolus |
| P12 | Atskirai | Demografinė situacija | tik reikšmingas duomenų atnaujinimas; ne OMESG360 diegimas |
| P13 | Atskirai | Seimo rinkimų sistemos tyrimas | aktuali būsena nepatikrinta; ne OMESG360 dalis |
| Rezervas | Parked | SMED, SW, ESG diagnostika, mokymų/žinių bazė, grįžtamojo ryšio platforma | užfiksuotos idėjos; nepradėti vien dėl galimybės |

Eiliškumas P01→P02→P04→P03 remiasi paskutine pokalbio darbo seka; P03 pirminiame registre buvo prieš VSM, todėl prioritetą vėliau galima koreguoti savininkui. Kritiniai saugos/duomenų praradimo defektai ar tyrimų evidence gate turi viršenybę. Naujo projekto neatidaryti neįrašius sąmoningo aktyvaus darbo sustabdymo.

## OMESG360 baigtis
v0.4 vienas užbaigimo increment, ne dar vienas begalinis projektas. Priėmimas: savarankiškas LT/EN turinys, atvejis su faktais, įrankis su branda, nuotrauka ir PDF, saugus juodraštis, filtrai, atkūrimo kodas, veikiančios ankstesnės nuorodos, production config/backup/rollback, savininko patvirtintas v1.0. Papildomos nuotraukos, global auth, bendra modulių DB, mobilioji native app, daugiau kalbų nėra privalomi v1.0. Tik realus diegimas ir smoke test leidžia keisti būseną į LIVE.

## Po v1.0
PDTV pirmiausia atkurti šaltinį: saugiai atskirti RC4 (priimtas vizualiai), RC5-preview (kandidatas), RC2 API (priklausomybė), migracijas, faktinės versijos ir DB kopiją. Neautomatinis source-only commit, testai ir vienas galutinis paketas. VSM auditui naudoti esamą staging, D164/D168/D199, ne pradėti nuo nulio. NoS projektą atskirai inventorizuoti ir validuoti shopfloor vartotojui. Žinių bazė, PDTV, VSM, DVK ir matrica gali būti logiškai susiję, bet techninius ryšius projektuoti tik patvirtinus poreikį.

## Reikalavimų pakeitimo tvarka
Naujas poreikis → PROJECT/DECISIONS → apimtis/priėmimo kriterijai → šaka/commit → TESTING → DEPLOYMENT leidimas → STATUS. Senesni projektų registrai tampa istorija, ne lygiagrečiu aktyviu planu.

## 2026-12-09 — prioritetų patikslinimas
V1.0 faktiškai įdiegta, ribotas smoke PASS; pilnas priėmimas atviras (STATUS). P01 užbaigti pirmu saugiu realiu katalogo įrašu (draft/publish, LT/EN), neplėsti ADMIN be poreikio. Toliau laikytis P02 → P04 → P03 eilės, WIP 2; kiekvienam produktui taikyti Corporate suderinamumo gaires. Viešumo/source priklausomybes inventorizuoti prieš viešinant naują Corporate turinį ar keičiant repo matomumą. Corporate Core, mokėjimai, prenumeratos ir savitarna PARKED iki realaus klientų poreikio; tuomet vieno produkto pilotas ir paprasčiausia rankinė licencijos aktyvacija prieš automatizavimą. Technologijos/kainodara/pirmas pilotas nepatvirtinti. Esami 2rasi vieši produktai tęsiami pagal jų kanonines taisykles ir evidence gates.

2026-12-09 checkpoint: P01 LIVE v1.0, pirmas realus VSM katalogo įrašas LT/EN ir nuotrauka, pagrindinis turinio ciklas PASS. P01 aktyvus vystymas pristabdytas; likę priėmimo vartai STATUS/TESTING. Toliau P02 PDTV source atkūrimas ir stabilizavimas. Corporate Core lieka PARKED.
