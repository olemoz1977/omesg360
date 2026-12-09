# Architektūra ir modulių ribos

Data: 2026-12-08. Dabartinis audituotas platformos kodas — `omesg360-platform` @ `ac6496c8a7446704300df03ac8785ee01f6543b4`. Faktiniai serverio ryšiai tikrinami atskirai.

## 1. Platforma kaip profesinė įėjimo erdvė
```text
omesg360.eu (pagrindinis pristatymas)
  ├─ Veiklos kryptys → /portfolio/ (rezultatai ir praktika)
  │   ├─ praktiniai atvejai: problema → indėlis → pokytis → rezultatas
  │   ├─ įrankiai/metodikos/formos/standartai/mokymasis
  │   └─ patvirtintos HTTPS nuorodos → savarankiškos aplikacijos
  ├─ Leadership 360° (esamas pristatymas → atskiras produktas)
  └─ /admin/ (savininko turinio valdymas)
test.omesg360.eu (atskira apsaugota platformos aplinka)
PDTV /pdtv/ ir /pdtv/team/ (atskira aplikacija, ne ADMIN)
VSM vsm-test.omesg360.eu (atskiras pilotas)
2rasi.com/praktika/ (atskiras mokymosi produktas)
NoS, DVK, matrica, SW, SMED (atskirų darbų kryptys)
```
Katalogas yra turinio valdymas ir nukreipimas, ne vieninga vartotojų tapatybė, ne gamybinių duomenų sandėlis. Bendras prisijungimas, bendros DB, iframe, duomenų migracija ar API integracija tarp įrankių **neįgyvendinti** ir nėra būtini v1.0. Pagrindinio puslapio dvi kryptys neturi priklausyti nuo įrašų skaičiaus, DB pasiekiamumo ar kalbos. Esamas Leadership blokas sąmoningai išlaikytas.

## 2. OMESG360 platformos kodas
- `index.html`: esama LT/EN svetainė, dvi fiksuotos kryptys ir navigacija.
- `portfolio/index.html`, `assets/portfolio.js`, `assets/portfolio.css`: katalogas, LT/EN, grupavimas, v0.4 paieška ir filtrai, saugus DOM textContent, medijos nuorodos. API `portfolio/public.php?lang=lt|en`: tik publikuoti nearchyvuoti įrašai su pasirinktos kalbos pavadinimu ir santrauka.
- `admin/index.php`, `admin/style.css`, `admin/editor.js`: serverinė PHP forma, sąlyginiai laukai, modalai, įrašų veiksmai. `portfolio/common.php`: PDO konfigūracija, schema/validacija, escaping.
- `portfolio_records`: stabilus id, revision, draft JSON, published JSON, archived, timestamps. Vienas įrašas turi tipą case/tool/method/form/standard/learning, pagrindinę kategoriją (suderinamumui), v0.4 categories[], status, maturity, order, legacy featured, URL, LT/EN tekstus ir media metaduomenis. Paskelbtas snapshot keičiamas tik explicit publish. `featured` nebevaldo pagrindinio puslapio. Vertimai šiandien riboti LT/EN; nauja kalba reikalautų aiškaus schemos/UI/i18n išplėtimo.
- Atvejui: title, summary, highlight, problem, contribution, change, result, basis, sustainability. Status observed/proposed/implemented/verified arba resource. Brandos developing/testing/available. Turi būti pagrįsti teiginiai.
- Prisijungimas: viena savininko paskyra, HTTPS, serverio session, CSRF, 30 min neveiklumas, globalus bandymų limitas 10/15 min, išvesties escaping, CSP. `portfolio_login_limit` saugo bandymų langą. v0.4 `portfolio_owner` saugo slaptažodžio hash override, konfigūracijos hash inkarą ir vienkartinio atkūrimo kodo hash. Naujas slaptažodis atšaukia senas sesijas; atkūrimo kodas parodomas tik vieną kartą. Atsarginis kelias — savininko serverio konfigūracijos hash pakeitimas; ne el. pašto atkūrimas. v0.3 šio override neskaito.
- v0.4 `portfolio/media-lib.php`, `portfolio/media.php`, `admin/media.php`: MySQL MEDIUMBLOB, turinio SHA-256 deduplikacija įrašo ribose, atskiras media ID, private endpoint reikalauja savininko sesijos, public endpoint tik paskelbtų nuorodų; PDF atsiuntimas kaip attachment, JPEG vaizdas. `portfolio_media_lock` užrakina kvotos veiksmus. Bendra 32 MiB retained blob kvota; 1 viršelis 1600 px, 768 KiB, JPEG optimizuojamas iš JPEG/PNG/WebP (max 8 MiB, 12 MP); 4 PDF po 3 MiB. Bendri LT/EN failai. Originalas nuotraukai neišsaugomas. Juodraščio failo pašalinimas nekeičia viešo snapshot; per-record cleanup išvalo tik nenaudojamus abiejuose. Archyvas išlaiko juodraštį. Tai ADMIN pristatymo medija, ne PDTV įrodymų archyvas. Nėra antiviruso ar EXIF orientacijos korekcijos, visuotinio našlaičių valymo ar automatinio kvotos išplėtimo.
- SQL: [bazinė schema naujam diegimui](docs/portfolio-schema.sql), [v0.4 additive migracija](docs/portfolio-v04-migration.sql). Saugoti konfigūracijas ne Git ir ne viešai.

## 3. PDTV (atskirai)
Vietinė naršyklės versija `pdtv/index.html`; TEAM `pdtv/team/index.html` + PHP API (RC2) ir atskiras MySQL. Vienas workspace, revizijų kontrolė, individualūs vartotojai/teisės, auditas. RC2 API lentelės: pdtv_workspace, pdtv_users, pdtv_audit, pdtv_login_attempts, pdtv_evidence. Įrodymų turinio SHA-256 ir variantų original/preview/thumb saugykla; komandos įrodymai ne vieši katalogo failai. RC4 ir RC5-preview ZIP turi tik du HTML, todėl pilnai švariai instaliacijai būtinas suderinamas RC2 API, bazinė schema ir migracijų patikra. RC5-preview `historyPool13` internina nekintančius laukus; versijos saugo refs13, checkpoint ir actor13; 4 200 000 B JSON apsauga išlieka. RC5 nėra atskira istorijos DB lentelė. Saugyklos ekranas TEAM neįtraukia atskiro MySQL įrodymų dydžio. Stabilūs PE/F/H/EP/KV ID, įrodymai ir PDTV etapų taisyklės — PROJECT. Tikslus serverio build nepatvirtintas, GitHub v0.5.0 per senas.

## 4. VSM
Atskiras esamas repo ir staging linija (žr. INFRASTRUCTURE). v0.5.0-r24, D199 Capacity kontekstas. Produktų šeimos, srauto variantai, resursai, stebėtas ir planuojamas modelis, CSV, Capacity vedlys. Lokali naršyklės būsena ir D168 sync: PHP/PDO MySQL, projekto raktas, revizija/409 konfliktas; nėra galutinio account/organization auth. D164 root ir /app deploy mirror paritetas būtinas. Nekeisti/sujungti su ADMIN. VSM nuoroda kataloge tik po piloto priėmimo.

## 5. Kiti moduliai
Leadership 360 pristatymas esamame `leadership-360/index.html`, produktas atskiras, 2rasi LT/EN routing patvirtintas 2026-08 pagal istorinius dokumentus. Praktika: [kanoninė architektūra](https://github.com/olemoz1977/2rasi-web/blob/hero-webgl/praktika/ARCHITECTURE.md), versijuotas deterministinis engine, scenarijai ir lygių taisyklės, Worker/D1, WebAuthn RP 2rasi.com, LT pilotas, serverinis bandymo replay ir lygio atrakinimas. .lt ir .com paskyros/localStorage nesidalija. Nekeisti auth ar noindex statuso be leidimo.
Wave1, Calibration ir PrioLens — esami produkciniai/research satelitai, saugoti. Ne NoS pakaitalas. NoS integracijos koncepcija: sutrikimas → eskalavimas → sprendimo fiksavimas → validacija → žinių bazė/standartas; galimas PDTV pasikartojantiems sudėtingiems atvejams. VSM → proceso/srauto diagnostika → PDTV, SW/TWI → standartas → kompetencijos. Tai **galimi** informaciniai ryšiai, ne egzistuojantys API. Esamos DVK ir matricos vizijos aprašo bendrą SOP ir gebėjimų ciklą; nekurti dubliuojamų duomenų. Tik po atskiro projektavimo.

## 6. Būsimo Corporate suderinamumo gairės (2026-12-09)
Tai projektavimo gairės, ne naujas aktyvus infrastruktūros projektas. Produktų logika ir duomenys išlieka savarankiški; nauji serveriniai sprendimai turi numatyti stabilų organization/user identifikavimą, kontekstines teises, serverinį autorizavimą, duomenų izoliaciją, audituojamus veiksmus ir atskiriamą licencijos patikrą. Nedėti jautrios logikos ar secretų į viešą frontend. Nekurti dubliuojamų bendrų paskyrų/licencijų sistemų vien dėl būsimos integracijos. Esamų aplikacijų auth nekeisti vien dėl gairių; migraciją projektuoti pagal realų poreikį. Leadership 360 kanoniniai dokumentai: [Guardian](https://github.com/olemoz1977/gla360-personal-full/blob/main/GUARDIAN_WORKSPACE_ARCHITECTURE.md), [Organization Analytics](https://github.com/olemoz1977/gla360-personal-full/blob/main/ORGANIZATION_ANALYTICS_ARCHITECTURE.md); jų privatumo ribos išlieka. Bendras Corporate sluoksnis, mokėjimų integracija ir konkretus identity provider atidėti. Portfolio ADMIN nėra Corporate admin.
