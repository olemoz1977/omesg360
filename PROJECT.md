# Paskirtis, vizija ir reikalavimai

Data: 2026-12-08. Būsenoms žr. [STATUS](STATUS.md). Šis dokumentas aprašo reikalavimus, ne pažadą, kad viskas veikia.

## 1. Evoliucija
OMESG360 profesionalus pagrindas atsirado kaip atskira gamybos, sisteminio valdymo ir Leadership erdvė (V02, 2026-08; ankstesnis atkūrimo kontekstas [čia](RECOVERY_AND_INTEGRATION_PLAN.md)). Šios darbo linijos pradžia — PDTV/A3 įrankio kūrimas: užfiksuoti problemą, faktais susiaurinti priežastis, įgyvendinti veiksmus, įrodyti rezultatą ir standartizuoti. Vietinis HTML prototipas išaugo į bendrą komandų aplikaciją su MySQL, vaidmenimis, įrodymais ir versijomis. Vėliau išryškėjo poreikis pristatyti **rezultatus, o ne vien metodų išmanymą**, ir savarankiškai administruoti visos profesinės platformos turinį. PDTV tapo vienu iš atskirų katalogo įrankių. VSM, NoS, mokymasis ir kompetencijos neturi būti perrašomi į vieną monolitą.

Tikslinė v1.0: savininkas be HTML/GitHub redagavimo gali pristatyti patirtį, įrankius, metodikas, formas, standartus ir mokymąsi; saugiai tvarkyti LT/EN tekstus bei dokumentus; atskirti testuojamus ir prieinamus įrankius; išlaikyti veikiančius modulius. V1.0 nereiškia, kad visi įrankiai jau užbaigti.

## 2. Platformos reikalavimų registras
| ID | Reikalavimas | Būsena / patikra |
|---|---|---|
| O01 | Išlaikyti OMESG360 dizainą, esamus puslapius, Leadership, privatumo ir SEO nuorodas | v0.3 UAT dalinė; regresija prieš produkciją |
| O02 | Pagrindiniame puslapyje tik veiklos kryptys, ne atskirų įrašų kortelės; 5 ir 500 įrašų turi nekeisti bloko dydžio | v0.2+ GIT/CI/UAT |
| O03 | Praktiniai atvejai ir praktikos katalogas; skirstyti į metodikas/teoriją, skaitmeninius įrankius, formas, standartus, mokymąsi/simuliacijas | v0.2+ GIT/CI/UAT |
| O04 | Vienoda LT/EN navigacija nepriklausomai nuo turinio; nėra netikro vertimo; tuščios sekcijos informatyvios ir kompaktiškos; projektuoti ateities daugiakalbystei | v0.3 UAT, v0.4 kompaktiškumas CI; šiuo metu tik LT/EN |
| O05 | ADMIN pavadinimas ir trumpas aprašymas viršuje; pagal tipą reikalingi laukai; mobilus naudojimas | v0.3 GIT/CI/UAT |
| O06 | Kortelės peržiūra atskirame dialoge; aiškus publikavimo patvirtinimas ir išsaugojimo pranešimas; grįžimo mygtukas prieinamas slenkant; teisingi EN žymenys | v0.3 UAT; v0.4 pataisymai CI, UAT liko |
| O07 | Stabilūs įrašų ID, eiliškumas, juodraštis, viešas momentinis vaizdas, paslėpimas, archyvas, atkūrimas; juodraštis nekeičia viešo turinio | GIT/CI, dalinis UAT |
| O08 | Faktinės išvados skiriasi nuo pasiūlymų, įgyvendintų veiksmų, patvirtintų rezultatų; įrodytas akcentas tik su matavimo pagrindu | GIT/CI; realaus atvejo UAT liko |
| O09 | Įrankio branda kuriamas/testuojamas/prieinamas, neprivaloma HTTPS nuoroda; neatskleisti bandomųjų sistemų prieigos | v0.3 UAT PDTV/VSM |
| O10 | Vienam įrankiui kelios veiklos kryptys; paieška ir filtrai pagal tipą/kryptį | v0.4 GIT/CI |
| O11 | Nuotraukos/ekrano vaizdai, PDF, formos ir standartai; automatinis nuotraukų mažinimas, saugojimo limitai, nedubliuoti versijose; atskirti viešus nuo privačių | v0.4 GIT/CI; tik JPEG/PNG/WebP ir PDF, ne DOCX/XLSX; vienas viršelis, iki 4 PDF |
| O12 | Saugi ADMIN slaptažodžio keitimo ir atkūrimo tvarka be nuolatinių PHP generatorių | v0.4 GIT/CI; vienkartinis kodas, serverio konfigūracijos avarinis kelias; UAT liko |
| O13 | Testinė aplinka ir atskira DB, jokių šaknies automatinių diegimų, tik konkretūs failai, atsarginės kopijos, išsaugoti PDTV/VSM/kitus modulius | privaloma, žr. DEPLOYMENT |
| O14 | Turinio konfidencialumo ir asmeninio indėlio patvirtinimas; be darbdavio/klientų identifikavimo ir nepatvirtintų finansinių rezultatų | GIT/CI + žmogaus peržiūra |
| O15 | Projekto tęstinumas tarp žmonių/DI, vienas registras, sprendimai ir aiškus kitas žingsnis, WIP 2 | šis auditas; patvirtinti dokumentaciją |

## 3. PDTV / A3 reikalavimų registras (istorinis, iš pokalbio ir ZIP šaltinių)
- P01 Registras: projektų kūrimas, kopijavimas, archyvas/šiukšlinė, atkūrimas, grupinis pasirinkimas, dublikatų valdymas; stabilūs ID, nepernumeruoti pašalinus eilutę.
- P02 Problema, esama ir tikslinė reikšmė, vienodi matavimo vienetai, tikslo grafikas; faktinė informacija atskirai nuo interpretacijos; procesų etapai AS-IS prieš Pareto; PE ir F identifikatoriai.
- P03 Pareto: faktų suma turi atitikti bendrą nuostolį, tas pats mato vienetas, nepaaiškintam likučiui „Kita“; faktus susieti su proceso etapu; neįtraukti spėjimų kaip fakto.
- P04 Ishikawa/žuvies galva = projekto problema. Hipotezė nėra patvirtinta priežastis. 5 Why grandinės iki patvirtinimo neturi užpildyti žuvies; patvirtintos EP ir pagrindas susieti su F. Žuvies forma įskaitoma, 5 Why pilna lentelė, ne suplotas ilgas grafikas.
- P05 Įrodymų registras E, pvz. E1/E2: horizontali lentelė, tipai, nuotraukos/dokumentai, nuorodos į faktus ir priežastis. Nuotraukų variantai/optimizavimas, PDF originalas, peržiūra/miniatiūra kur palaikoma; privačių failų prieigos kontrolė.
- P06 EP → KV/V: korekciniai veiksmai susieti su esminėmis priežastimis, atsakomybė, planas/atlikta/vėluoja, terminai/grafikas, įgyvendinimo ir efektyvumo įrodymai atskirai; standartizacijos/tvarumo įrodymai; datos ir atsakomybė.
- P07 A3 viename tinkamai išnaudotame gulsčiame lape, tikslo grafikas šalia Pareto, trumpa priežasčių struktūra, pilnos 5 Why lentelės, „Nauda: ką/kiek“ su vnt., laikotarpiu ir pagrindu, faktinė nauda ≠ prognozė. Ekonominis įvertis tik kai pagrįstas.
- P08 TEAM: keli naudotojai, administratoriaus/redaktoriaus/stebėtojo teisės, bendro workspace revizijos, auditas, konfliktas neperrašo naujesnio darbo, JSON import/export; neprarasti turinio ir įrodymų.
- P09 Automatinės istorijos atskaitos keičiant etapą, grįžtant, keičiant tikslą, užbaigiant ar prieš atkūrimą; data, aktorius, išskleidžiama istorija; rankinis fiksavimas papildomas. Nekopijuoti visų failų kiekvienai versijai.
- P10 Saugyklos administravimas: matyti dydį, kompaktuoti istoriją, išsaugoti svarbius checkpoint, palikti paskutines 5 rankines versijas, eksportuoti prieš negrįžtamą valymą, šiukšlinė; norimas našlaičių įrodymų valymas (aptarta >30 d.) tik saugiai įvertinus visas nuorodas. Atskirti pageidavimą nuo RC5-preview realių funkcijų.
- P11 Saugus diegimas į konkretų katalogą, 403/konfigūracijos diagnostika, atskiros DB/įrodymai, jokio viso root overwrite.
RC1–RC4 funkcijos ir RC5 kodas patikrinti iš ZIP; konkrečių elgsenų, ankstyvųjų versijų reikalavimų išsamumas ir diegimas nėra pilnai reaudituoti. Žr. CHANGELOG/TESTING.

## 4. Susijusios kryptys
VSM: suprasti produktų šeimas/srautus/procesus/resursus, faktinį ir planuojamą laiką, nuostolius, apkrovą ir Capacity. Neprilyginti apkrovos automatiškai bottleneck. Atskiras pilotas.
NoS/Problema: mažinti prastovas ir didinti greitį; operatyvus fiksavimas, automatinis eskalavimas, pasikartojančių problemų šalinimas arba greito sprendimo standartizavimas; triukšmingoje gamyboje paprasta įvestis, LT/EN ir ateities kalbos, diktavimas kaip rašytinio paaiškinimo alternatyva. Operatorius žinių šaltinis; meistro darbas ne sėdėti prie dashboard, jo langas retrospektyvai ir įrenginių aktyvavimui/deaktyvavimui. Motyvavimas, patvirtinimo atsakomybės ir sprendimų žinių bazė dar projektuotini. Tai reikalavimai iš diskusijos, ne patikrintas kodas.
Kompetencijų matrica ir DVK: [vizija](COMPETENCY_MATRIX_VISION.md), [darbo vietos knyga](WORKPLACE_BOOK_VISION.md). TWI, globėjai, planas, faktas, poreikis, spraga, pervertinimas, kritinės žinios ir padengimas; '-' nėra poreikio, ne 0. Akademijos vienos darbo vietos pilotas, 4×4 grafikas, globėjų apkrova ir gamybos plano spaudimas — aptarta, ne įdiegta šioje platformoje.
Praktika: vienas scenarijų variklis, L1 be registracijos, L2 tik kvalifikuotas L1 bandymas ir paskyra; LT pirmiausia, EN ateityje; atskiras 2rasi produktas. Leadership 360: C1 → 90 dienų planas → C2, nekeisti be defekto/aiškaus reikalavimo.
SW, SMED, žinių bazė, vidinė akademija, diagnostika: rezervas, ne v0.4 būtinybė.
