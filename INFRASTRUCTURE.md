# Infrastruktūros inventorizacija (sanitizuota viešam Git)

Data: 2026-12-08. Įrodymų tipai README. Repo yra viešas, todėl tikrų DB pavadinimų su paskyros identifikatoriais, DB naudotojų, prieigos duomenų, raktų, hash reikšmių, serverio IP ar backup turinio čia nekopijuojame. Tikslūs privatūs parametrai tik autorizuotame hPanel/secret store. Katalogų pavadinimai loginiai; prieš diegimą nustatyti faktinį DOCUMENT_ROOT.

## GitHub — patikrinta tiesiogiai
| Repo / paskirtis | Šaka / commit | Reikšmė |
|---|---|---|
| olemoz1977/omesg360 | main / `832d6e5d59efc53f29bdf31b286d311e230bdaa2` | default, produkcinės bazės source, 2026-09-02 Rank cleanup; ne tikras live mirror |
| tas pats | omesg360-platform / `ac6496c8a7446704300df03ac8785ee01f6543b4` | 2026-12-08 v0.4 kandidatas, aktyvus vystymo šaltinis |
| tas pats | pdtv-hostinger / `2fec60d461164a889396fd91958d53872bad10ad` | 2026-12-03, tik pdtv/index.html v0.5.0, verified TLS FTP bandymas; ne RC4/5 |
| tas pats | docs/continuity-2026-12-08 | istorinis audito snapshot nuo v0.4 SHA; patvirtinta dokumentacija integruota į omesg360-platform; ne deploy |
| VSM atskiras esamas privatus repo (savininko GitHub portfelyje omesg360-vsm) | staging/vsm-test / `0c143373f00da4a1aff7bcfa103577f503557e7b` | 2026-10-08 D199 Capacity, v0.5.0-r24; default main ne staging |
| olemoz1977/2rasi-web | hero-webgl / `1993c1497a079acdda0f7447b63569e78e82b08f` | 2026-11-28 head; Praktika ir tyrimų portalas; default hero-webgl |
| olemoz1977/gla360-personal-full, gla360-app | main | Leadership produkto saugyklos egzistuoja; konkreti live versija neaudituota |
| olemoz1977/ConflictLab | main | repo egzistuoja, dabartinė canonical/live būklė neaudituota |

Repo šakų inventorius OMESG360 (prieš docs šaką): 17. Main, omesg360-platform, pdtv-hostinger, omesg360bot-worker (parked), agent/leadership-360-home (NEPRATĘSTI), archive/pre-recovery-2026-08-22, recovery/public-html-backup-baseline, recovery/satellite-backup-mirror, recovery/v02-clean-baseline, bootstrap/frontend-deploy-workflow, ci/priolens-v04-interpretation-gates, cleanup/priolens-v04-remove-ship-map, feature/priolens-open14-v03, feature/priolens-open14-v04, feature/priolens-v04-bank-v04, fix/priolens-v04-interpretation-gates, fix/priolens-v04-watermark-remediation. Istorinės recovery/feature šakos nereiškia aktyvaus darbo. Prieš veiksmą iš naujo gauti refs ir tikslų SHA.
Main tree: index.html, privacy.html, assets, leadership-360, priolens, conflictlab, wave1, contact.php, robots/sitemaps, scripts ir .github. Nėra platformos ADMIN/portfolio ir nėra PDTV. V0.4 šaka pridėjo admin, portfolio, docs ir testus. Bendrame 18 nearchyvuotų repo inventoriuje (savininko GitHub prieiga) taip pat yra vertybiu-testas-streamlit, multipliers-test, Divirgent-test, Divergent-test-2, karpman-apklausa, Strateginio_M-stymo_Testas, Gamybos-ir-ESG-dignostika, Situacinio-vadovavimo-testas, Demografin-situacija, savirefleksijai-testas, savirefleksijos-testas, seimo-rinkimu-tyrimas. Tai egzistavimo patikra, ne reikalavimas juos įtraukti ar diegti. NoS vardu aiškus atskiras repo nerastas; kanoninė vieta nepatvirtinta.

## Hostinger — faktai, istorija ir spragos
| Aplinka | Loginė root / maršrutai | DB / paskirtis | Įrodymas |
|---|---|---|---|
| omesg360.eu | domains/omesg360.eu/public_html; root V02, leadership-360/, wave1/, conflictlab/, priolens/, pdtv/ ir pdtv/team/ pagal istoriją | satelitų DB/konfigūracijos server-only, PDTV atskira | 2026-08 recovery docs; 2026-12 serverio root/visų modulių inventorius ? |
| test.omesg360.eu | atskira svetainė, public_html/index.html, admin/, portfolio/, assets/, privacy.html | dedikuota portfolio test DB/user, v0.3: portfolio_records, portfolio_login_limit; v0.4 migracija dar nepatvirtinta: portfolio_media, portfolio_media_lock, portfolio_owner | savininko hPanel ir UAT ekrano vaizdai, v0.3 veikia. DB lentelės pradinė schema patvirtinta pokalbyje, šiandien tiesiogiai neskaitoma |
| vsm-test.omesg360.eu | atskira staging, root ir app/ mirror, api/ | numatyta dedikuota VSM MySQL sync DB, faktinis vardas/lentelės/kvota ? | 2026-10-08 live CI; šiandien ? |
| 2rasi.com, 2rasi.lt | išorinis portalas, /praktika/; faktinis hosting root ? | Praktika atskiras Worker/D1, kitų tyrimų DB nepainioti | repo docs, live round-trip ? |
| vsm.omesg360.eu | siūlomas būsimas adresas | nenumatyta iki acceptance | PLAN, ne sukurta |

Testinė svetainė: savininkas sukūrė atskirą Hostinger website, ne bendrą root. HTTPS, hPanel HTTP Basic apsauga, root .htaccess/.htpasswd išsaugoti, noindex test HTML. Pradinės problemos: išarchyvuoti failai 600 → 644, katalogai 755 pagal poreikį; išorinė PHP config neperskaitoma. Staging-only fallback ir prieigos draudimas pagal esamą [handoff](docs/PORTFOLIO_STAGING_HANDOFF.md) — slapti failai nekopijuojami. Apsauga nėra patikrinta iš naujo. Laikini diagnostiniai/generatoriaus failai turi būti pašalinti savininko. Production config išorėje — dar nepatvirtinta galimybė.
Git auto-deploy į root išjungtas pagal 2026-08/12 istoriją; **aktuali būsena hPanel nepatikrinta**. Senas deploy-hostinger.yml: PR į main read-only preview ir manual dispatch, dry-run default true; allowlist frontend-only, lftp mirror be delete, tačiau `ftp:ssl-allow no` = nešifruotas FTP. Nenaudoti be peržiūros; runner backup nėra patvari serverio kopija. Naujas portfolio-isolated-qa.yml testuoja tik lokaliai ir generuoja artefaktą, nesijungia į Hostinger. VSM workflow skaito live staging ir tikrina parity/markers, ne diegia. PDTV deploy bandymų workflow nelaikyti autorizacija.
2026-12-08 serverio valdymo Hostinger Connector nepasiekiamas šiame audite, tik Mail; tiesioginiai viešų omesg360.eu, test.omesg360.eu, vsm-test.omesg360.eu URL atvėrimai nepavyko. Tai ne downtime įrodymas. Neinventorizuoti faktiniai DB pavadinimai, talpa, naudotojų teisės, PHP parametrai, failų SHA, deploy nustatymai, atsarginių kopijų dažnis/vieta/atkūrimas. Read-only inventorių atlikti su savininku/connector, tikslių paskyros duomenų neskelbti. HPanel DB names and credentials tik savininko valdomoje vietoje.

## PDTV artefaktų registras — patikrinti lokaliai 2026-12-08
| Archyvas | SHA-256 | Apimtis |
|---|---|---|
| PDTV-v0.9.0-RC1-Hostinger.zip | e2aeba00ca14f2b795e5def71f50eef009b892eb751068176e75ac705f51e815 | 2 HTML + team/api.php |
| PDTV-v0.9.0-RC2-Hostinger.zip | b021c0b9d7ba9c8f1d3ed439875ce1a315e157557933f553c73ea02ba9698103 | 2 HTML + team/api.php; įrodymų API |
| PDTV-v0.9.0-RC3-Hostinger.zip | 7f80a37570d57471466ac96fb3a03ab04dd5676f07fcd8e15cd283c4da377266 | 2 HTML |
| PDTV-v0.9.0-RC4-Hostinger.zip | a94541684d100232cdeff5b7f3545b3b40664f3a577e98c0099b2fdf5734675d | 2 HTML; vizualiai priimta |
| PDTV-v0.9.0-RC5-preview-Hostinger.zip | bddb9f42eabe80e4e4a2482ce48feb6d39b56a031e7e2c3249a404aaa1e913da | 2 HTML; kandidatas |
RC4 atskirų failų SHA: pdtv/index.html `745c74d39d291532c11ed1dc6483b5fbe81981b89014874b2fe6b04cc4b4c623`, team/index.html `b5bafd3e34906c69e1e53a3a0837beabbe1686ca2fb5ca539569a98b32a5a3cc`. RC5 atitinkamai `35a05aeecca97ec399f050d7931bb0330ad1e501c7930d8ccab4f7993ba65942` ir `f0979658ad9c45f47d442013042cf902206b99944563376b970b2f4ecb29a1de`. RC2 team/api.php pilną sumą gauti iš ZIP prieš importą. (HTML SHA ir ZIP SHA skirtingos.)
Ankstesni prieinami artefaktai: OMESG360-PDTV-v0.2.html, v0.3.html, v0.4.html, v0.4.1.html, v0.4.zip (Python server), v0.5-hostinger.zip, v0.6-TEAM.zip (schema), v0.6.4-fix.zip (yra config — nekelti į Git), v0.6.5-A3.zip, PDTV-v0.7.0/0.7.1/0.8.0-Hostinger.zip. Pavadinimai sutrumpinti; tikslų originalą išsaugoti. Dokumentų/A3 PDF demonstraciniai pavyzdžiai taip pat egzistuoja; jie nėra serverio versijos įrodymas. Neteikti config, DB dump ar realių duomenų viešame repo. GitHub naujausio PDTV kodo dar nėra. Būtina atkurti sanitized source-only liniją ir manifestą, ne diegti seną demo.

Savininkui parengtas privatus atkūrimo paketas `PDTV-source-recovery-NOT-FOR-DEPLOY.zip` (SHA-256 `3686155f68541e2641d15812ce8075518047f06c66dda750729288de8c24515e`): originalūs RC1–RC5-preview archyvai, istorinis v0.6 TEAM schema.sql, manifestas su atskirų failų sumomis ir README. ZIP CRC ir originalų hash patikrinti. Realūs konfigūracijos failai/DB dump neįtraukti. Kodo viešinimo auditas dar neatliktas. Paketas perduodamas savininkui privačiai; nėra Git ar Hostinger diegimo artefaktas. Savininkas turi išsaugoti jį patvarioje privačioje saugykloje.

## Platformos artefaktai
v0.2 CI 47183856403 / 15764692737, v0.3 CI 48022164213 / 16150886777, v0.4 CI 48027155971 / 16151589523 (patch) ir 16153520037 (browser). V0.4 galutinė QA iš tikslaus SHA success; artefaktai nepasibaigę audito momentu, bet jų saugojimas ribotas. Source + generatorius turi leisti atkurti paketą. Neįkelti SQL/manifesto/docs į public_html.

## 2026-12-09 production root faktinė inventorizacija (dalinė, read-only)
Savininko keturiuose hPanel ekranuose breadcrumb `domains/omesg360.eu/public_html`, 38 elementai; viršutinis svetainės kontekstas test.omesg360.eu. Matomi 2pair, Archive, assets, conflictlab, .git, leadership-360, pdtv, priolens, priolens-candidate-review-v02, priolens-candidate-shortlist-v01, priolens-geometry-review-v01, priolens-open14-api, priolens-open14-rank-v01/v02, priolens-open14-v02/v03/v03-api/v04/v04-api, priolens-remediation-review-v01, priolens-research-assets (~411.9 MB), priolens-shortlist-crop-review-v01, .private, wave1. Root index.html 29.1 KB, .htaccess 2 B, DO_NOT_UPLOAD_HERE, contact.php, privacy.html, robots.txt, sitemap failai, verifikacijos failai, license.txt, PDTV-v0.8.0/RC2/RC4 Hostinger ZIP. Admin/portfolio katalogų nematyti. Archive istoriškai senos svetainės medžiaga pagal RECOVERY_AND_INTEGRATION_PLAN; .private turi server-only konfigūracijas, neliečiamas. PrioLens versijos ir didelė tyrimų medžiaga neklasifikuojamos kaip nereikalingos be priklausomybių/tyrimų gate patikros. ZIP archyvavimas tik į privačią patikrintą saugyklą, jokių trynimų. .git, .private ir ZIP HTTP prieinamumas nežinomas; atskira saugumo patikra. DO_NOT_UPLOAD_HERE žymos paskirtis ir tikslus production document root turi būti patvirtinti prieš rašymą. Serveris nekeistas.

2026-12-09 papildymas: pagrindinės svetainės hPanel kontekstas sutampa su omesg360.eu/public_html/assets; tik css, img, js katalogai, visi 755. Nauji assets/portfolio.css ir assets/portfolio.js keliai laisvi pagal ekrano vaizdą. Git main index.html blob 2b649b7ee04a570146f70a79914f9852e2473965; live baitai dar nepalyginti.

2026-12-09 homepage palyginimas: pateiktas CRLF HTML tekstas po LF normalizavimo tiksliai sutampa su main index.html Git blob 2b649b7ee04a570146f70a79914f9852e2473965. Tai teksto palyginimas, ne tiesioginis serverio failo nuskaitymas; originalaus serverio failo backup turi likti privačiai. Išorinio config reikalavimas source common.php: dirname(realpath(DOCUMENT_ROOT))/omesg360-content-config.php; staging fallback leidžiamas tik test.omesg360.eu. Production tėvinio katalogo prieinamumas ir PHP skaitymas nepatvirtinti.

2026-12-09 parent katalogo patikra: /domains/omesg360.eu hPanel rodo .builds (700), public_html (755), .trash (755), išorinio omesg360-content-config.php nėra. File Manager katalogas matomas; PHP prieiga ir tikras DOCUMENT_ROOT dar nepatvirtinti. Jokio probe ar config nesukurta.

2026-12-09 production config-read probe PASS pagal savininko HTTPS ekraną: fiksuotas marker failas už public_html perskaitytas, DOCUMENT_ROOT atitinka probe katalogą. Originalus išorinio config kelias tinkamas pagal skaitymo bandymą; faktinis config include, leidimai ir DB prisijungimas dar netestuoti. Probe failų pašalinimas laukia savininko patvirtinimo.

2026-12-09 savininkas patvirtino abiejų laikinųjų production config-read probe failų pašalinimą. Nepriklausomas serverio patikrinimas neatliktas. Išorinio config skaitymo bandymas PASS; tikro config ir naujos dedikuotos DB dar nėra patvirtinta.

2026-12-09 production DB read-only inventorius: omesg360.eu hPanel rodo šešias priskirtas DB, išoriniai ryšiai visoms išjungti. Keturios pagal sufiksus PDTV, PrioLens, calibration, wave1; dviejų paskirtis nepatvirtinta. Esamos DB neliečiamos. Numatytos naujos portfolio DB sąraše nėra; pridėjimo galimybė matoma, sukūrimas dar nepatvirtintas.

2026-12-09 savininko hPanel ekranas patvirtina naują dedikuotą production portfolio DB omesg_prod ir atskirą naudotoją omesg_produser (loginiai sufiksai), priskyrimą omesg360.eu, išjungtus išorinius ryšius. Ankstesnės šešios DB tebėra sąraše. Schema, teisės ir PHP ryšys dar nepatvirtinti.

2026-12-09 production DB: savininko phpMyAdmin ekrane matomos visos penkios portfolio lentelės, sėkmingi CREATE ir media_lock singleton INSERT. Owner singleton INSERT rezultato ekrane nėra; eilučių patikra laukia. Kitų DB nekeisti.

2026-12-09 production DB read-only pradinių eilučių patikra PASS: records/login_limit/media po 0, media_lock ir owner id=1 po 1. PHP aplikacijos prisijungimas dar nepatvirtintas.

2026-12-09 production config/PDO read-only probe PASS pagal savininko HTTPS ekraną: išorinis config su 600 leidimais perskaitomas, bcrypt formatas atpažįstamas, pasirinkta teisinga dedikuota DB, penkių lentelių skaičiai 0/0/0/1/1. Faktinė ADMIN autentifikacija ir DB rašymas dar netestuoti. Laikino probe pašalinimas dar nepatvirtintas.

2026-12-09 savininkas patvirtino production DB probe pašalinimą. DB ir privatus config parengti; runtime dar neįdiegtas.

2026-12-09 production native Git: hPanel ekrane repo olemoz1977/omesg360 prijungtas, main, root public_html, paskutinis diegimas 2026-08-23 01:32 (2cfd4c0d). Autodiegiklis pilkas X, pagal UI išjungtas. Rankinis Perkrauti ir root auto-deploy draudžiami; išorinių pipeline būsena šiuo ekranu neįrodyta. Jungtis nekeista.

2026-12-09 production PHP hPanel: PHP 8.3; pdo/nd_pdo_mysql, mbstring, gd, fileinfo, zip, imagick, opcache, fileUploads įjungti. memoryLimit/postMaxSize/uploadMaxFilesize 1536M, maxExecutionTime/maxInputTime 360, maxFileUploads 20, maxInputVars 5000. displayErrors/logErrors OFF, exposePhp ON, session Secure/HttpOnly/strict OFF, UI SameSite None, gcMaxLifetime 1440, UTC, openBasedir no value. Pagal nustatymus tinka; faktiniai GD kodekai ir runtime ADMIN cookies dar nepatvirtinti, PDO probe PASS. Bendri nustatymai nekeisti.
