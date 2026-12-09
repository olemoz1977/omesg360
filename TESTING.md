# Testavimas, priėmimas ir patikrų rezultatai

Data: 2026-12-08. Testų įrodymas yra konkretus run/commit + actual assertion. Nenaudoti senų pokalbio „veikia“ teiginių kaip vienintelio šaltinio. Žr. STATUS.

## 1. Patikrinti platformos CI
| Versija | Run | Rezultatas / aprėptis |
|---|---|---|
| v0.1 | [47154605296](https://github.com/olemoz1977/omesg360/actions/runs/47154605296) | ankstesnis sėkmingas isolated QA pagal istoriją; staging-only fallback tikrintas hPanel probe, ne CI |
| v0.2 | [47183856403](https://github.com/olemoz1977/omesg360/actions/runs/47183856403) | success patikrintas pokalbyje; homepage fixed-size 5/500, grupės, draft/public |
| v0.3 pradinis | [48021673386](https://github.com/olemoz1977/omesg360/actions/runs/48021673386) | fail browser mobile pf-nav paslėpta; integration PASS |
| v0.3 pataisa | [48022164213](https://github.com/olemoz1977/omesg360/actions/runs/48022164213) | integration ir browser PASS; `51fdee46...`, mobilus nav, preview/publish, LT/EN, brandos testas |
| v0.4 media | [48026801366](https://github.com/olemoz1977/omesg360/actions/runs/48026801366) | success; media ir filtrai |
| v0.4 final | [48027155971](https://github.com/olemoz1977/omesg360/actions/runs/48027155971) | **tiesiogiai patikrinta 2026-12-08** completed/success, head ac6496c8...; job 147342588443, PHP/JS syntax, integration/browser, exact 13-file package PASS. Artefaktas 16151589523. |

Workflow `.github/workflows/portfolio-isolated-qa.yml` ant omesg360-platform push / dispatch, Ubuntu 24.04, disposable MySQL8, lokalus PHP serveris, CI imituoja HTTPS kintamąjį. `scripts/portfolio-integration.py` HTTP: login, unauthorized/CSRF, preview escaping, draft hidden, approval, validation, publish, LT/EN, stale revisions, unpublish/archive/restore, logout, API method; v0.4 password change, old password rejection, recovery code vienkartinis, restored password. `scripts/portfolio-browser.cjs` Playwright Chromium: mobile 390px/desktop, layout width, dialog, publication cancellation/confirmation, draft isolation, EN be turinio, resource fields/maturity, 500 entries grupės ir homepage invariant; v0.4 media upload sintetinė PNG/PDF, unpublished URL 404 → published 200, PDF attachment, multi-direction filter/search, draft removal išlaiko published, unpublish 404, cleanup. `scripts/portfolio-package.py`: 13 allowlisted paths, SHA manifest, atskiras SQL. Testai tik sintetiniai; ne produkcinis security pentest. Įrašyti logs ir artefaktus prieš jų expiry.

## 2. Rankiniai įrodymai (test.omesg360.eu)
- v0.1: konfigūracijos probe 403, PHP include/DB diagnostika pagal pokalbį, ADMIN login, peržiūros blokas, publikavimo patvirtinimas, PDTV kortelė homepage.
- v0.2: savininkas atnaujino, kataloge skaitmeniniai įrankiai; tiesioginis index.html su query rodė Praktika meniu ir fiksuotą kryptį. Root anksčiau rodė seną vaizdą; cache/directory index hipotezė nepatvirtinta.
- v0.3: ADMIN title/summary viršuje, PDTV išliko, dviejų kalbų preview dialogas; VSM sukurtas, PDTV atnaujintas ir publikuotas; LT abi kortelės Testuojamas, EN abi In testing; tiesiogiai matyti vartotojo 2026-12-08 ekrano vaizduose. Peržiūra nesaugo, juodraštis nėra publikacija. Tai pagrindinių funkcijų UAT, ne visi testai.
- v0.4: 2026-12-09 CORE UAT ir pagrindinis recovery PASS; žr. §8 ir §9.

## 3. v0.4 UAT priėmimo matrica
| ID | Testas | Laukiama |
|---|---|---|
| T01 | DB backup, migracijos bandymas ir 13 failų manifestas | sena v0.3 DB išlikusi; 3 naujos lentelės; exact file list |
| T02 | HTTPS, outer auth ir protected config tiesioginis URL | unauthorized nepasiekia staging/private; config 403/404; nėra hash/diagnostikos failų |
| T03 | root, explicit index ir katalogas LT/EN, mobilus | navigacija nekinta, nėra senos versijos cache, nėra horizontalaus scroll |
| T04 | PDTV/VSM LT/EN redagavimas, keli directions, search/type | tikslus filtras, nepasidaugina kortelių, brandos atvaizdas, senas statusas iki publish |
| T05 | sintetinė praktinė case kortelė ir įrodytas rezultatas | serverio validacija, draft nepaskelbtas, patvirtintas snapshot, nepublikuotas highlight atmestas |
| T06 | Preview LT/EN, close sticky, cancel publish, klaidos | teisinga kalba, išsaugotas tekstas, saugūs escaped simboliai |
| T07 | JPEG/PNG/WebP, 1600 px/768 KiB, netinkami failai, PDF | formatai/limitai, nėra executable uploads, download only, atskira media blob, atsisakyti >limit |
| T08 | dublikatų, kvotos ir cleanup bandymas | nėra dviejų identiškų blob tame įraše, abu snapshot apsaugoti; senas viešas po draft remove; po publish/unpublish prieiga atšaukta; cleanup saugus |
| T09 | media auth, EN be vertimo, kitas record/id, archive | unauthorized 403/404, neteisingos nuorodos 404, private file ne public |
| T10 | slaptažodžio keitimas, senų sesijų atšaukimas, recovery/replay | current password būtinas; senas neveikia; vienkartinis kodas negalioja antrąkart; be kodo avarinis private config kelias |
| T11 | dvi sesijos/stale edit, rollback iš kopijos | 409 ar aiški klaida be overwrite; duomenys ir įrodymai neprarandami; credential rollback atskirai |
| T12 | production pre/post (tik atskirai leidus) | V02 esami satelitai/nuorodos veikia, no test banner/noindex, nėra config exposure |
Kiekvieno testo: data, aplinka, commit, testuotojas, faktinis rezultatas PASS/FAIL/SKIP, nuoroda į logą ar saugų vaizdą, defekto ID. T01–T11 realioje v0.4 staging priimti dalinai; aktuali aprėptis §8–9. T12 nėra staging testas.

## 4. PDTV patikra šiame audite
Atidaryti RC2, RC4, RC5-preview ZIP; CRC testzip() PASS, Node --check visiems šešiems inline JS (vietinė ir TEAM kiekvienos), php -l RC2 api.php PASS. SHA INFRASTRUCTURE. Patikrintos RC5 funkcijos pack13/compact13/cleanupPlan13/storage13/cleanup13, max 4200000 B; nėra atskiros istorijos lentelės. Tai source/syntax, ne browser/API end-to-end.
Istoriniai teiginiai: RC4 vizualiai priimtas A3 (ankstesni ekranai); RC5 pavyzdžio istorijos dedup sumažinimas minėtas ~77,7%, šio audito metu nepertestuotas. Prieš release: realus synthetic workspace su daug versijų, etapų perėjimo/grižimo/target/close checkpoint, restore, stable ID, import/export su įrodymais ir versijomis, 4.2 MB riba, last 5 manual + milestones, archive/trash, konfliktai ir role security, A3 gulsčio lapo spausdinimas, PDF/original/preview/thumb, RC2 API migration, backup/restore. Nepaleisti valymo realiam workspace iki patikros. RC5 nėra patvirtinta versija.

## 5. VSM ir susiję
VSM [37811082861](https://github.com/olemoz1977/omesg360-vsm/actions/runs/37811082861), 2026-10-08, success pagal tiesioginį run patikrinimą pokalbyje; workflow live curl root /app parity ir v0.5.0-r24 marker/funkcijų patikros. Tai nėra šiandienos availability ar visas vartotojo workflow. Auditui patikrinti D168 sync/409, D164 parity, duomenų modelį, capacity skaičiavimą rankiniu pavyzdžiu, CSV ir actual vs plan; no write to pilot until approval.
Praktika testų metodika [čia](https://github.com/olemoz1977/2rasi-web/blob/hero-webgl/praktika/ARCHITECTURE.md); virtual passkey ≠ real iOS/Android; L2 bug pranešimas dar tikrintinas. NoS actual repo/UAT nepatikrinta. Esami production satelitai remiasi istorine QA; šiame audite live URL neatverti.

## 6. 2026-12-08 v0.4 paketo papildoma lokali patikra
Artefaktas 16151589523 (run 48027155971, completed/success) atsisiųstas. Outer ZIP: 3 numatyti įrašai, CRC PASS. Inner ZIP: tiksliai 13 allowlisted regular failų, 0644, CRC, dydžiai ir SHA-256 PASS. Manifesto host test.omesg360.eu ir code SHA ac6496c8a7446704300df03ac8785ee01f6543b4. 11 ne-HTML runtime ir SQL Git blob identity PASS; dabartiniai HTML source nepakito; staging HTML noindex ir TEST markeriai PASS. PHP lint ir Node --check visiems PHP/JS paketo failams PASS. SQL statinė peržiūra: 3 CREATE TABLE IF NOT EXISTS + 2 INSERT IGNORE singleton rows, nėra destruktyvių statement. ZIP/SQL SHA-256 STATUS. MySQL migracija iš realios v0.3 kopijos, Hostinger UAT, backup/restore ir serverio saugumo patikra dar NEATLIKTA. Lokali aplinka neturi MySQL serverio ir reikalingų PHP plėtinių; sintaksė nėra runtime testas.

## 7. 2026-12-08 papildomas izoliuotas failų rollback bandymas
Originalūs v0.3 artefaktas 16150886777 ir v0.2 artefaktas 15764692737: CRC ir manifestų SHA-256 PASS. Laikiname lokaliame kataloge atkurti 9 runtime failai iš šių paketų, pridėti 5 sintetiniai sentinel failai (.htaccess, .htpasswd, portfolio/.htaccess, portfolio config, default.php). Išskleistas originalus v0.4 13 failų patch. PHP 8.4.24 CLI lint visiems 7 PHP, Node v22.16.0 syntax check abiem JS PASS. Sentinel baitai nepakito. Atkurti 9 ankstesni runtime failai ir pašalinti tik 4 šio bandymo metu pridėti failai; 9+5 baitų atitiktis ir 4 kelių nebuvimas PASS. Atskirai sukurtas code-only 9 failų rollback ZIP, CRC ir baitų atitiktis PASS. Nėra realių konfigūracijų ar DB dump šiame bandyme. SQL peržiūrėtas ir blob sutampa; lokalaus MySQL/MariaDB serverio nėra, todėl faktinė DB migracija ir realios kopijos atkūrimas lieka neatlikti. UAT T01–T11 statusai nekeisti.

## 8. 2026-12-09 realios staging v0.4 UAT tarpiniai rezultatai
Savininko phpMyAdmin ekranas: originalios 3 CREATE ir 2 INSERT IGNORE komandos sėkmingos. Failų diegimas pagal savininko hPanel ekranus, patch ZIP pašalintas, homepage EN ir išorinės autentifikacijos dialogas veikia. ADMIN-01: laikinas formos nutrūkimas ties kategorijomis naujam ir esamam įrašui; v0.4 pf_categories funkcija serveryje rasta, po laiko be pakeitimų pilna forma atsistatė; priežastis nepatvirtinta. Abu ankstesni įrašai išliko ADMIN ir LT kataloge. Naujas testinis formos tipo įrašas išsaugotas, 2 veiklos kryptys, įkelta PNG 2048×2048 (~5 MB), ADMIN rodoma optimizuota nuotrauka 219 KiB, PDF 138 KiB. ADMIN PDF atsisiunčiamas ir atidaromas. LT preview pilnai matoma; EN preview dalis matoma, visas vertimas dar nepatvirtintas. Publikavimas ir LT katalogo grupavimas/vaizdas/PDF nuoroda PASS. Public PDF atsisiuntimas, EN katalogo pilnas tekstas, filtrai, prieigos atšaukimas, account recovery, kvotos/dedup/cleanup/stale revision ribiniai scenarijai ir realios DB atsarginės kopijos atkūrimas dar nepatvirtinti realiame serveryje. Ankstesnė CI aprėptis galioja tam pačiam kodui, tačiau nepakeičia realios UAT. Staging dar ne ACCEPTED.

### CORE UAT užbaigimas (2026-12-09)
EN katalogas su abiem ankstesniais išverstais įrašais ir be paslėpto testinio įrašo matomas savininko ekrane. EN paieška `vsm` palieka tik VSM kortelę (ekranas ir savininko OK). Kitus prašytus filtrų ir katalogo PDF bandymus savininkas nurodė kaip OK; tiesioginių atskirų rezultatų ekranų nėra. Pagrindinė turinio valdymo eiga priimta kaip CORE UAT PASS. Ne pilnas v0.4 release acceptance: account/recovery, media tiesioginės prieigos atšaukimas, ribiniai scenarijai, realios DB kopijos atkūrimas ir production patikros lieka atviri. Testinio įrašo archyvavimas dar nepatvirtintas.

2026-12-09 papildymas: TEST – v0.4 archyvavimas PASS pagal ADMIN pranešimą ir būseną Archyvas; abu ankstesni įrašai Viešas. Atkūrimo kaip juodraščio mygtukas matomas, faktinis atkūrimas netestuotas. CORE UAT PASS, likę saugumo ir release vartai atviri.

2026-12-09 ADMIN recovery: savininkas patvirtino kodo generavimą, slaptažodžio ilgio validacijos pranešimą, sėkmingą atkūrimą ir prisijungimą bei naujo kodo veikimą. Pagrindinis recovery UAT PASS pagal savininko pranešimą. Seno kodo pakartotinio naudojimo atmetimas, seno slaptažodžio atmetimas, kitų sesijų atšaukimas ir atskiras change_password kelias realioje staging dar nepatvirtinti; CI aprėptis atskira. UX pastaba dėl baitų paaiškinimo. Secretai nesaugomi dokumentacijoje.

## 9. 2026-12-09 CI ir realios UAT aprėpties sulyginimas, v1.0 kandidatas
Run 48027155971 / job 147342588443 logai pakartotinai perskaityti: integration, browser ir exact 13-file package PASS. Source assertions tiksliai dengia old password rejection, recovery replay rejection, stale save/preview/publish, public media 404 → 200 → 200 (draft remove) → 404 (unpublish), PDF attachment. Independent ADMIN session invalidation atskirai neassertinta, nors integracijos komentare minima ir runtime tikrina fingerprint. Ribiniai quota/dedup scenarijai, realios DB kopijos import/restore ir production config prieiga neatlikti. Sėkmingos staging rankinės eigos nekartoti. V1.0 kandidatui 13/13 originalių Git blob tapatybė (įskaitant abu originalius HTML), manifest SHA-256, CRC, PHP lint 7/7 ir Node check 2/2 PASS. Pilna 5 lentelių schema tiksliai atitinka source; CI ją vykdė izoliuotoje MySQL8 DB, ne Hostinger production. Produkcija neautorizuota, jokio naujo live UAT.

## 10. Production kandidato pakartotinė paketo patikra (2026-12-09)
13/13 Git blob ir SHA256 atitiktis, CRC, PHP lint 7/7 ir JS check 2/2 PASS. Dviejų etapų pakete baitai nepakitę. Pagrindiniai staging CI ir UAT nekartojami. Production smoke dar neatliktas; realios kopijos restore, DB quota, GD WebP runtime ir nepriklausoma backup SHA sąrašo atitiktis nepatvirtinti.

## 11. Production v1.0 pagrindinis turinio valdymo ciklas (2026-12-09)
Savininko pateikti produkcijos ADMIN ir katalogo ekranai: realus VSM įrašas išsaugotas kaip juodraštis, LT/EN peržiūra atvaizduota, LT kataloge publikuotas įrašas su įkelta produkto nuotrauka, teisinga įrankio kategorija, Stabilizavimas/Efektyvinimas ir Testuojamas. EN publikacijos veikimą savininkas patvirtino žodžiu. Pagrindinis DB write/draft/preview/publish ir vaizdo atvaizdavimo ciklas PASS; nėra nepriklausomo serverio testavimo. PDF, WebP konkretaus formato runtime, ribiniai medijos scenarijai, izoliuotas backup restore ir kiti ankstesni atviri vartai lieka nepatvirtinti. VSM kortelė be darbo aplinkos nuorodos. Tai ribotas funkcinis priėmimas, ne pilnas saugumo auditas.

## 12. Navigacijos pataisos kandidatas (2026-12-09)
Branch `fix/portfolio-results-solutions`, commit `e87da87b45ad04cc63c8a5dd386717b3fc779748`. Node syntax PASS; faktinis JS vykdytas su sintetiniu DOM ir API: LT/EN × 3 režimai, kategorijų atskyrimas, nuorodos, paieška, krypties filtras, kalbos perjungimas išlaikant view, legacy hash ir nežinomas view, tuščias results PASS. HTML struktūros assert ir 3/3 Git blob atitiktis ZIP PASS. Playwright Chromium realus naršyklės bandymas blokuotas `ERR_BLOCKED_BY_ADMINISTRATOR`, todėl išdėstymas, mobilus meniu ir end-to-end naršyklės testai NEPATVIRTINTI. Produkcijos/staging smoke neatliktas. Būtina tikroje naršyklėje patikrinti LT/EN homepage abiejų CTA ir meniu, Results/Solutions/All, kalbos išlaikymą, mobilų meniu, ADMIN bei ankstesnių įrankių regresiją. Jokio serverio pakeitimo.
