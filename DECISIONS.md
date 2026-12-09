# Sprendimų registras (ADR)

Data: 2026-12-08. Priimti = vartotojas aiškiai sutiko arba jau naudojo; techniniai = įgyvendinimo pasirinkimai, kuriuos galima peržiūrėti; siūlomi = reikia savininko patvirtinimo.

| ID | Sprendimas / būsena | Pagrindimas ir pasekmės |
|---|---|---|
| D01 | Priimta: jokių Hostinger Git auto-deploy į public_html, jokių root mirror/delete | 2026-08 overwrite incidentas; reali saugykla ne visas Git tree. Tik approved allowlist/backup; esamos programos saugomos. |
| D02 | Priimta: rezultatai ir asmeninis indėlis svarbesni už metodų sąrašą | klientui svarbu ką pakeitei; nepatvirtintų rezultatų nepateikti kaip pasiektų; skirti problemą/pasiūlymą/pokytį/patvirtinimą. |
| D03 | Priimta: OMESG360 kaip centrinė pristatymo platforma, aplikacijos atskiros | nepriklausomos versijos, mažesnė rizika, jokių duomenų/identity migracijų be poreikio. |
| D04 | Priimta: v0.1 server-side owner ADMIN, draft/published snapshot | savarankiškas turinys, patikimumas, aiški autorizacija. Vienas savininkas, ne global auth. |
| D05 | Priimta: atskira test.omesg360.eu svetainė, DB ir auth, nenaudoti vsm-test | išvengti produkcijos ir piloto pakeitimų, realus Hostinger UAT. |
| D06 | Techninis ribotas sprendimas: staging-only apsaugotas config fallback | external config PHP negalėjo skaityti; harmless probe HTTP 403 ir PHP include patvirtinti istorijoje; produkcijai sprendimas neperkeltas. |
| D07 | Priimta: v0.2 fiksuotos dvi veiklos kryptys homepage, kataloge visi įrašai | 5 ar 500 įrašų neturi išplėsti homepage; senas featured laukas liko suderinamumui. |
| D08 | Priimta: v0.3 LT/EN navigacija nepriklauso nuo vertimo kiekio | aptiktas dingstančios EN sekcijos defektas; katalogas tik tos kalbos patvirtintas turinys. |
| D09 | Priimta: patogi ADMIN, tikroviška preview, modalas, aiškus save, brandos būsenos | realūs UAT: URL/pavadinimo painiava, preview apačioje, confirmation checkbox; testuojamo įrankio neviešinti kaip baigto. |
| D10 | Priimta: kelios kryptys vienam įrankiui, filtrai, media | VSM/PDTV taikomi keliuose etapuose; katalogas turi išlikti valdomas. |
| D11 | Techninis v0.4: atskiri MySQL media blob, SHA, kvota, ribos | PDTV kvotos ir versijų dubliavimas parodė riziką. 32 MiB, 1 optimizuotas vaizdas, 4 PDF — kūrimo pasirinkimas, ne savininko patvirtintas galutinis limitas. PDF formatas ≠ antivirusas. |
| D12 | Techninis v0.4: current password, vienkartinis kodas, hash override | dukart pamirštas ADMIN slaptažodis. Ne nuolatinis generatorius, ne email. Rollback reikalauja credential plano. |
| D13 | Priimta: PDTV faktai, priežastys, įrodymai, tvarumas atskirai | ne automatinė diagnozė; stabilūs ryšiai, faktinė ir prognozuojama nauda atskirai; A3 RC4 vizualiai priimta. |
| D14 | Priimta kryptis: PDTV automatinė istorija ir saugyklos kontrolė | vietos trūkumas; RC5-preview lauko dedup, atskira istorijos lentelė/našlaičiai liko. Destruktyvus valymas tik patvirtinus ir su kopija. |
| D15 | Priimta: Praktika lieka 2rasi, LT pilotas, link tik patvirtinus | RP 2rasi.com, Worker/D1/lygių semantika; neperskelti paskyrų ar tyrimų duomenų. Leadership integracija frozen. |
| D16 | Priimta kryptis: WIP 2, pirma užbaigti OMESG360, tuomet PDTV/VSM/NoS | daug nebaigtų projektų; vienas registras, vienas kitas veiksmas. Eiliškumas vėliau koreguojamas savininko. |
| D17 | Priimta 2026-12-08: vienas platformos dokumentacijos entrypoint vystymo šakoje; review šaka istorijai | senas PROJECT_ROADMAP istoriškai tinkamas, bet aktuali būklė pasikeitė; PDTV Git neatitinka ZIP. Savininkas patvirtino; sujungti tik dokumentus į aktualią dev, ne į senesnį main ir ne serverį. |
| D18 | Siūloma: VSM produkcinis subdomenas vsm.omesg360.eu | dar nesukurtas/nepatvirtintas; tik po pilot acceptance ir auth peržiūros. |
| D19 | Priimta kryptis: NoS diktavimas kaip rašytinio paaiškinimo alternatyva | triukšminga gamyba, trumpa operatoriaus įvestis, žinių fiksavimas; technologija/motyvacija/atsakomybės dar nepatvirtintos. |
| D20 | Siūloma auditavimo taisyklė: viešame repo tik sanitizuota informacija | repo viešas, net atskira šaka vieša. Nelaikyti tikrų DB vardų, paskyrų ID, secretų, klientų pavyzdžių ar serverio backup. Tiksli privati inventorizacija savininko valdomoje saugioje vietoje. |

Kiekvienam naujam esminiam sprendimui: data, sprendimo savininkas, statusas, alternatyva, priežastis, pasekmės, susijęs commit/priėmimo kriterijus. Nepainioti techninio pasirinkimo su patvirtintu verslo reikalavimu.

## 2026-12-09 — produktų vystymo ir komercializavimo kryptis
- D21, savininko patvirtinta kryptis: 2rasi.com/.lt jau paskelbti savęs pažinimo produktai lieka viešai prieinami; OMESG360 viešas katalogas pristato organizacijų sprendimus. Viešas naudojimas nėra automatinis leidimas platinti source ar metodikų originalus. Leadership 360 individualios versijos nekeisti; Corporate kryptis išlieka pagal esamus Guardian ir Organization Analytics dokumentus. VSM numatoma Corporate kryptis; PDTV/NoS ir kiti organizacijų įrankiai projektuojami suderinamai.
- D22, savininko patvirtinta kryptis: savarankiški produktai, ateityje bendras klientų/organizacijų, autentifikacijos, teisių ir licencijų administravimas; nepradėti Corporate Core, mokėjimų ar prenumeratų infrastruktūros be realaus klientų poreikio. Technologijos, kainodara, licencijų vienetai ir pirmas integruojamas produktas dar nepatvirtinti. Alternatyva — atskiras administravimas kiekvienam produktui — nepageidaujama dėl ilgalaikės naštos. Esamas portfolio ADMIN lieka turinio valdymas. Jokių repo visibility ar auth pakeitimų be priklausomybių audito ir savininko leidimo.

## 2026-12-09 — katalogo navigacijos pataisa
D23. Savininkas pastebėjo, kad rezultatų ir įrankių CTA atveria tą patį bendrą katalogą. Patvirtinta kryptis: Results/Rezultatai rodo tik praktinius atvejus, Solutions/Sprendimai tik išteklius, All/Visi abu. Vienas ADMIN, viena DB, atskiras atvaizdavimas pagal `view`; tai UI filtravimas, ne prieigos kontrolė. Išsaugoti LT/EN, legacy #rezultatai/#praktika ir atskirų aplikacijų veikimą. Jokio naujo backend ar duomenų modelio. Kandidatas `fix/portfolio-results-solutions`, diegimas dar neautorizuotas.
