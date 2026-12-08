# Privalomos OMESG360 darbo taisyklės žmonėms ir DI agentams

Taikoma šiai saugyklai ir visiems susijusiems OMESG360 darbams. Data: 2026-12-08. Taisyklės patvirtintos savininko 2026-12-08 ir taikomos aktualiai `omesg360-platform` vystymo šakai; savininko aiškūs patvirtinimai visada būtini realiems serverio pakeitimams.

## Pradėdamas
1. Perskaityk README, STATUS, PROJECT, ARCHITECTURE, DECISIONS, ROADMAP. Jei užduotis susijusi su diegimu, taip pat INFRASTRUCTURE, DEPLOYMENT, TESTING. Konkretūs moduliai turi savo kanoninę dokumentaciją.
2. Patikrink faktinį Git head ir diff. OMESG360 aktualus kodas ir dokumentacija yra `omesg360-platform`, main senesnė bazė. `docs/continuity-2026-12-08` yra istorinis snapshot, ne aktualus registras. PDTV pdtv-hostinger tik v0.5.0; niekada nediek iš jos kaip naujausios. Nespręsk vien pagal pokalbį arba failo pavadinimą. Jei nepavyksta perskaityti šaltinio, aiškiai žymėk ?. Nespėliok SHA, domenų, DB, live statuso ar API.
3. Vienu metu WIP 2: 1 vystomas, 1 testuojamas. Naujų projektų nekurk, kol aktyvus darbas neužbaigtas arba savininkas sąmoningai nesustabdė. Išsaugok originalų dizainą ir patvirtintus reikalavimus. Nedubliuok esamų repo/dokumentų, netaisyk unrelated kodo. Mokymosi/tyrimų gate nekeisk savavališkai.

## Absoliučios saugumo ribos
- Niekada neįjunk Hostinger root Git auto-deploy, nesinchronizuok ir netrink viso public_html, nenaudok --delete, neperkrauk hostingo be aiškaus leidimo. Nekeisk nežinomų failų. Nenaudok senos FTP workflow be saugumo peržiūros. Jokių deploy/merge į main ar produkciją be konkretaus savininko patvirtinimo.
- Tik skaitymo režimu inventorizuok, kol nėra leidimo rašyti. Jei jungtis turi tik mail ar visos svetainės sync, ji netinka file-level diegimui; nesiūlyk, kad prieiga yra, jei jos nepatikrinai. Nespausdink secretų.
- Atskiros DB, aplinkos ir auth. Niekada nekopijuok konfigūracijos, slaptažodžių, hash, API raktų, recovery kodų, DB dump, klientų ar darbuotojų duomenų į Git, pokalbį ar viešą ZIP. Viešas repo reiškia, kad visos šakos viešos. Jei secret atsiskleidė, savininkui rotuoti, ne atkartoti. Nedėk backup/SQL/docs į webroot. Neapeik auth testavimo vardan.
- Failų keitimai tik allowlist su tiksliu hostu, root, SHA, private backup ir rollback. Staging testas ≠ production testas. Destruktyvus DB/archyvo/istorijos valymas tik po backup ir aiškaus leidimo. Pasitikrink v0.4 rollback auth ir medijos semantiką.
- Prieš commit palygink branch head, naudok expected SHA/lease, ne force push, neperrašyk naujesnio senesniu. Atskiros feature/docs šakos, maži logiški commit, dokumentuok schema delta. Nesujunk šakų vien todėl, kad jų vardai panašūs. Naujų repo nekurti be pagrįsto poreikio.

## Kokybės taisyklės
Faktai ir hipotezės atskirai; patvirtintas rezultatas su matavimo pagrindu. PDTV stabilūs ID, faktų/pareto sumos, revision conflict ir history/evidence saugojimas privalomi. VSM faktas vs planas ir resource load vs constraint atskirti. LT/EN struktūra vienoda, nepateikti neišverstų įrašų kaip išverstų, naujų kalbų neimplementuoti be scope. Homepage nepriklauso nuo katalogo įrašų skaičiaus. ADMIN savininko turinys, ne PDTV ar VSM runtime; no cross-auth. Publikuoti tik patikrintą faktą ir konfidencialumą patvirtinus.

## Testavimas ir darbo pabaiga
- Pateik konkretų testų planą, naudok synthetic duomenis. Atskirk planą, kodą, CI, UAT, diegimą. Jei testas nepavyko, pataisyk arba pažymėk blocker; nevadink kandidato baigtu. Nenurodyk, kad įdiegta ar patikrinta, jei nematei fakto.
- Kiekvienos užduoties pabaigoje toje pačioje saugykloje atnaujink STATUS (bent data, versija, SHA, kas atlikta, testas/run/rezultatas, aplinka ir diegimo įrodymas arba ?, blocker, vienas konkretus kitas veiksmas); CHANGELOG jei keitėsi kodas, DECISIONS jei keitėsi architektūra, PROJECT/ROADMAP jei apimtis, TESTING jei testai, INFRASTRUCTURE/DEPLOYMENT jei aplinka ar diegimas. Vienas aktualus registras, ne nauji atsitiktiniai failai. Senus dokumentus palik provenance, pažymėk precedence.
- Jei reikia persikelti į kitą DI, perduok README nuorodą + tikslų branch/SHA + STATUS checkpoint. Nauja sesija pirmiausia tikrina šaltinį, nepradeda projekto iš naujo. Jokio background darbo pažado be realaus vykdymo.
