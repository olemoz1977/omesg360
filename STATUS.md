# Aktualus checkpoint — 2026-12-08

**Vienas aktyvus vystymo darbas: OMESG360 platforma.** WIP riba 2 (1 vystomas + 1 testuojamas), šiuo metu PDTV sąmoningai laukia, kitos aplikacijos neatidaromos lygiagrečiai. Dokumentacijos auditas nesuteikia diegimo leidimo.

## Versijų matrica
| Sritis | Aptarta / planas | Kodas | Automatinis testas | Faktinis diegimas / žmogaus įrodymas |
|---|---|---|---|---|
| OMESG360 produkcija | v1.0 po priėmimo | main `832d6e5d59efc53f29bdf31b286d311e230bdaa2` (V02 + satelitai) | ankstesni 2026-08/09 | V02 istorinis; šiandien nepatvirtinta, viešo URL patikra neprieinama |
| test.omesg360.eu | v0.4 staging | v0.3 `51fdee46764ecd90ef3f7f6cc13c3c4f9321cc45` | [48022164213](https://github.com/olemoz1977/omesg360/actions/runs/48022164213) PASS | v0.3 savininkas įdiegė 2026-12-08; ADMIN, LT/EN PDTV/VSM kortelės, redagavimas/peržiūra/publikavimas matomi ekranuose |
| OMESG360 v0.4 | priėmimo etapas | `ac6496c8a7446704300df03ac8785ee01f6543b4` | [48027155971](https://github.com/olemoz1977/omesg360/actions/runs/48027155971) SUCCESS; logs PASS; 13 failų paketas | **neįdiegta pagal turimą istoriją**, serverio tiesiogiai patikrinti negalima |
| PDTV | RC5 užbaigti | RC4 ir RC5-preview ZIP patikrinti, Git `pdtv-hostinger` tik v0.5.0 | naujai tikrinta CRC/JS sintaksė, RC2 PHP lint PASS; ankstesni testų teiginiai ne pilnas CI | RC4 paskutinė vizualiai priimta; serverio versija ? |
| VSM | v0.5 pilotas → stabilus | v0.5.0-r24 @ `0c143373f00da4a1aff7bcfa103577f503557e7b` | 37811082861 (2026-10-08) success; live-staging parity/markers | tuo metu staging CI tikrino realų URL; 2026-12-08 ? |
| Praktika | kvalifikuotas L1 → L2 | 2rasi-web/hero-webgl @ `1993c1497a079acdda0f7447b63569e78e82b08f` | metodika repo, šiandien pilnas CI neperžiūrėtas | ankstesnis L2 nepasileidimo pranešimas; live e2e ? |
| NoS/Problema | monitorius, eskalavimas, žinių bazė, diktavimas | kanoninė saugykla neidentifikuota | ? | ? |
| DVK, matrica, akademija | vizijos, pilotas | vizijų dokumentai ir ankstesnė planavimo svetainė pagal istoriją | ? | ne OMESG360 ADMIN funkcijos |
| Leadership, Wave1, Calibration, PrioLens | palaikyti/tyrimų gate | main ir atskiri repo | 2026-08/09 istorija | neaudituota šiandien |

## v0.4 tikslus tęsimo taškas
1. Dokumentacija patvirtinta savininko 2026-12-08 ir integruota į `omesg360-platform` nekeičiant runtime kodo. Patikrintas v0.4 kodo pagrindas `ac6496c8a7446704300df03ac8785ee01f6543b4`. Perskaityti DEPLOYMENT/TESTING. Pagrindinio serverio ir staging valdymo prieiga šiame pokalbyje nepasiekiama (tik Hostinger Mail); HTTP puslapiai neatverti. **Prieš bet kokį diegimą** savininkas ar autorizuotas agentas read-only patikrina tik testinę svetainę: tikrą root, esamą v0.3, DB tikslą, PHP/GD/fileinfo, upload/post/memory/MySQL packet, apsaugą ir atsarginių kopijų galimybes.
2. Patikrinti, ar CI artefaktas dar galioja: [v0.4 patch artefaktas 16151589523](https://github.com/olemoz1977/omesg360/actions/runs/48027155971/artifacts/16151589523). 2026-12-08 nepasibaigęs. Jame patch ZIP, manifestas, atskiras SQL. 2026-12-08 po dokumentacijos patvirtinimo artefaktas atsisiųstas ir patikrintas lokaliai: CRC, tiksliai 13 regular failų (0644), visi SHA-256 ir dydžiai atitinka manifestą; 11 ne-HTML failų ir SQL atitinka audituoto Git commit blob SHA; HTML staging transform (noindex/TEST) patikrinta. PHP/JS syntax PASS. ZIP SHA-256 `b9afbab5dfaa5e958e0905193ef0c1e93b62392b9c12d64ed87e06904456a54e`; SQL SHA-256 `fd63a01a599c41949292b77192789248671992b46b3482c076717d0edfc7a39c`. Jei baigėsi, sugeneruoti iš to paties commit, ne bet kokio HEAD.
3. Po savininko patvirtinimo: privačios 9 failų ir DB kopijos; additive SQL tik staging DB (3 naujos lentelės); 13 failų allowlist (4 nauji). UAT su sintetiniais failais, LT/EN, slaptažodžio/recovery ir atkūrimo tvarka.
4. Tik po staging priėmimo — v1.0 produkcijos planas; išspręsti produkcinę konfigūraciją, palyginti live/Git, patikrinti konfliktus, senų satelitų smoke, rollback. Jokio root auto-deploy. Esama FTP workflow netinka v0.4 ir naudoja nešifruotą FTP — peržiūra būtina.
5. Atskirai užfiksuoti PDTV RC4/RC5/RC2 API šaltinį ir testus saugioje šakoje po turinio/secret audito; neperrašyti serverio. ZIP kontrolinės sumos INFRASTRUCTURE. Tai būtina prieš vėlesnį PDTV vystymą.

## Naujausias checkpoint: v0.4 preflight, 2026-12-08
- Kodo pagrindas `ac6496c8a7446704300df03ac8785ee01f6543b4`, dokumentų patvirtinimo commit `890c6ea116912acdd2b7a217200031dea05596de`. Pakartotinai patikrinta, kad 13 runtime failų šaltiniai ir migracija nepakitę. CI run 48027155971 completed/success, artefaktas 16151589523 nepasibaigęs ir lokaliai patikrintas.
- **GO paketui / NO-GO diegimui:** Hostinger hosting jungtis vis dar neprieinama (Mail nėra serverio prieiga). Faktinis root, 4 naujų kelių kolizijos, 9 esamų failų tapatybė, DB schema, PHP/DB ribos, auth, backup ir auto-deploy OFF dar nepatvirtinti. Jokių Hostinger rašymo veiksmų. Lokali aplinka neturi MySQL serverio, GD/mbstring/PDO MySQL; tikro v0.3 DB migracijos/restore bandymo neatlikta. 
- **Vienas kitas veiksmas:** atlikti read-only test.omesg360.eu inventorizaciją per hPanel arba autorizuotą hosting agentą pagal DEPLOYMENT §1; gauti tik sanitizuotus rezultatus, tada tvirtinti konkrečią migraciją ir diegimą. Nekeisti kitų projektų.

## Techninė skola / rizikos
- **Blokatorius P0:** PDTV Git atsilikęs; RC5-preview nėra išleista. Faktiniai serverio failai, DB ir atsarginės kopijos neinventorizuoti šiandien. ZIP failai pokalbyje nėra ilgalaikė kanoninė saugykla. Parengtas privatus RC1–RC5 atkūrimo paketas su manifestu (INFRASTRUCTURE); savininko išsaugojimas dar nepatvirtintas.
- **P0 produkcijai:** v0.4 test-only config fallback; production private config galimybė neišspręsta. Neperkelti testinės konfigūracijos/duomenų. Laikini hash.php/diagnostic.php ir galimas senas slaptažodžio failas turi būti patikrinti read-only ir savininko pašalinti, jeigu išlikę. Jų pašalinimas nepatvirtintas. Jei buvo atskleistas slaptas raktas ar slaptažodis — rotuoti, neperkelti į Git.
- **P0 rollback:** v0.3 neskaito DB password override. Po v0.4 slaptažodžio pakeitimo senesnio kodo grąžinimas gali vėl priimti seną konfigūracijos slaptažodį. Rollback metu laikyti išorinę apsaugą ir iš anksto suderinti credential reset. V0.4 config inkaras: pakeitus konfigūracijos hash DB override/kodas nebegalioja; neatkurti seno hash neįvertinus pasekmių.
- **P1:** 32 MiB kvota pasirinkta kūrimo metu (ne Hostinger garantija); vienas vaizdas/4 PDF, tik per-record cleanup, nėra antiviruso/EXIF orientacijos korekcijos. Realios Hostinger max packet/upload/memory ribos nežinomos. Globalus login rate limit gali laikinai užblokuoti savininką.
- **P1:** v0.4 schema testuota CI su nauja DB; migracijos bandymas iš realios v0.3 kopijos, grąžinimo pratybos ir serverio auth/cache praktinis testas dar būtini. Nėra pilnos v0.4 saugos peržiūros, realių įkeltų dokumentų tikrinimo, atskirų LT/EN failų, bendros auth sistemos. v0.4 upload po juodraščio išsaugojimo; neišsaugotus teksto pakeitimus galima prarasti (perspėjimas).
- **P1 PDTV:** versijų ir įrodymų dydis, 4.2 MB JSON, atskiros history lentelės nėra, saugus įrodymų našlaičių valymas nėra įgyvendintas. Naršyklės kvota, 403, sinchronizacija, PDF preview ir RC5 restauravimo patikra. RC4/5 tik HTML atnaujinimai, RC2 API faktinė serverio būsena ?.
- **P2:** NoS kanoninio kodo nebuvimas registre, Praktika realus L2, VSM pilotinės auth ir capacity funkcijos, privatumo/SEO reauditas prieš produkciją. Neatidaryti naujų projektų, kol P1 nepriimtas.

## Darbo pabaigos įrašo forma
Data ir laiko zona | modulis | patikrintas commit ir artefaktas | kas pakeista | testai (nuoroda + rezultatas) | faktinis diegimas (aplinka, įrodymas arba ?) | blokatorius | vienas kitas veiksmas. Atnaujinti šį failą, ne kurti naujo registro.
