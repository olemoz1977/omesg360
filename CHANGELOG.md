# Versijų ir pakeitimų istorija

Data: 2026-12-08. Release žyma nereiškia faktinio diegimo. Tikslūs šaltiniai INFRASTRUCTURE, testai TESTING.

## OMESG360
- 2026-08-23/24 V02: svetainės atkūrimas po Hostinger Git overwrite; Leadership 360, LT/EN, hero responsive, 83 nepaslaptingų satelitų runtime failų mirror, dokumentuoti kompetencijų/DVK konceptai. Istorinis [atkūrimo dokumentas](RECOVERY_AND_INTEGRATION_PLAN.md). Main head 2026-09-02 `832d6e5d...` (Rank v0.2 cleanup).
- 2026-12-03 v0.1: `087c9120...` architektūra; `00d2d725...` ADMIN/API; `5378f80f...` integracija; `55b2fe00...` isolated CI; `266518a8...` cookie testo pataisa; `5c11d67e...` browser QA/patch; `8fa5d5c7...` Ubuntu 24.04; `b958e1ed...` same-origin auth; `984005fe...` staging ZIP; `752ba371...` staging config fallback. Rankinis testinio domeno diegimas, 403 leidimų ir config prieigos problemos, MySQL + admin hash, pirmoji PDTV kortelė. Peržiūra po forma, URL laukas painiojamas su pavadinimu — UAT problemos.
- 2026-12-03 v0.2 `e38f1abc...`: iš pagrindinio puslapio pašalintos atskiros kortelės, katalogo tipai ir learning, 500 įrašų testas. 2026-12-08 savininkas įdiegė 6 failų patch, tiesioginis index.html su query parodė naują navigaciją. EN be išversto įrašo slėpė praktikos bloką, architektūros defektas.
- 2026-12-08 v0.3 `91d4b8d8...`: nepriklausoma LT/EN struktūra, title/summary viršuje, sąlyginiai laukai, maturity, modalai/flash. Pirmas browser test fail dėl mobile navigacijos; `51fdee46...` pataisa, CI success, 8 failų patch įdiegė savininkas. PDTV ir VSM LT/EN kortelės su Testuojamas/In testing patvirtintos ekranuose. Peržiūros EN žymenys buvo LT, slenkant dingdavo uždarymas; kataloge per daug tuščios vietos; PDTV statusą reikėjo iš tikro publikuoti, ne vien peržiūrėti.
- 2026-12-08 v0.4 `ae6cfadb...`: kelios kryptys, paieška/filtrai, kompaktiškos tuščios sekcijos, preview pataisos, snapshot-gated media, kvota/optimizavimas. `ac6496c8...`: slaptažodžio keitimas/atkūrimas, 13 failų paketavimas ir atskira additive SQL. CI 48027155971 success. **UAT ir diegimas liko.** Ne v1.0.
- 2026-12-08 dokumentacijos auditas: vienas checkpoint, esami istoriniai dokumentai išsaugomi; runtime nepakeistas.
- 2026-12-08 savininkas patvirtino dokumentaciją; integruota į `omesg360-platform`, keisti tik Markdown. `main` ir Hostinger neliečiami.

## PDTV (artefaktų seka)
Ankstyva istorija atkuriama iš prieinamų HTML/ZIP, ne visi tarpiniai testai ar reikalavimai išlikę. Versijos pavadinimai iš paketų ir HTML title.
| Versija | Kodo/istorijos radinys |
|---|---|
| v0.2, v0.3 | standalone HTML išlikę; v0.3 išplėtė duomenų modelį/istoriją (v0.5 kodo komentarai) |
| v0.4, v0.4.1 | HTML, v0.4 ZIP vietinis Python/SQLite serveris, JSON import/export, vienas bendras slaptažodis, tik localhost. README nurodo API testus, ne pilną naršyklės/A3 |
| v0.5.0 | izoliuotas Hostinger browser demo; repo pdtv-hostinger; FTPS diegimo bandymai |
| v0.6 TEAM, v0.6.1/4/5 | atskiras team/index.html, api.php, schema.sql, vaidmenys; konfigūracijos/403 pataisos; A3. v0.6.4 pakete yra config failas — jo nepublikuoti |
| v0.7.0 / v0.7.1 / v0.8.0 | abu HTML ZIP; problemų analizės ryšiai, veiksmų padengimas, proceso/economics/bibliotekos etapai; ne kiekvienas tarpinis pakeitimas tiksliai atkurtas |
| v0.9.0 RC1 | registras, AS-IS etapai, Pareto, faktai, stabilūs ID, 5 Why/EP, KV, įrodymai, statusai, archyvas/šiukšlinė; du HTML + API |
| RC2 | optimizavimas, atskiri įrodymų variantai, MySQL pdtv_evidence, failų nuorodų validacija; du HTML + API |
| RC3 | A3/žuvies vizualizacijos iteracija; problema su suplota forma; du HTML |
| RC4 | žuvies pataisos, trumpa grandinė + pilna 5 Why lentelė, tikslo grafikas, Nauda ką/kiek, A3; vizualiai patvirtinta pokalbyje; du HTML, ne pilna instaliacija |
| RC5-preview | historyPool13/refs13, checkpoint, aktorius/data, kompakcija, 4.2 MB apsauga, admin saugyklos ekranas ir rankinis valymas; du HTML. Dar ne priimtas release. Atskiros istorijos lentelės ir automatinio našlaičių įrodymų valymo nėra |
V0.9 RC4/5 code ZIP faktinė kontrolinė suma INFRASTRUCTURE; jokio senesnio demo diegimo.

## VSM / kiti
VSM v0.5.0-r24 2026-10-08 staging head D199 Capacity kontekstas; žr. atskiro repo istoriją, ne dubliuoti visų feature/prototype šakų. Leadership 360 integracija užbaigta 2026-08-23 pagal istorinius dokumentus. 2rasi Praktika v1 scenarijų variklis/Worker/D1/passkey; live L2 dar patikrinti. NoS / akademijos, DVK, SW, SMED diskusijos nėra releasai.
