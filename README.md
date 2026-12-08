# OMESG360 — projekto perdavimas ir dokumentacijos rodyklė

**Inventorizacija: 2026-12-08.** OMESG360 yra profesinė gamybos ir operacijų valdymo platforma. ESG čia reiškia Efficiency · Standardization · Growth. Kryptis: **Stabilizuoti → Standartizuoti → Efektyvinti.**

## Pradėk čia
- [STATUS.md](STATUS.md) — aktuali būsena, patikrinti commit'ai, blokatoriai ir vienas artimiausias veiksmas.
- [AGENTS.md](AGENTS.md) — privalomos darbo taisyklės žmonėms ir DI įrankiams.
- [PROJECT.md](PROJECT.md) — tikslai, apimtis, reikalavimai.
- [ARCHITECTURE.md](ARCHITECTURE.md) — moduliai, ribos, duomenų ir integracijų architektūra.
- [ROADMAP.md](ROADMAP.md) — vienas operacinių projektų prioritetų registras.
- [CHANGELOG.md](CHANGELOG.md) — versijų istorija; ne diegimo patvirtinimas.
- [DECISIONS.md](DECISIONS.md) — sprendimai ir motyvai.
- [INFRASTRUCTURE.md](INFRASTRUCTURE.md) — saugyklos, šakos, aplinkos ir įrodymų šaltiniai.
- [DEPLOYMENT.md](DEPLOYMENT.md) — saugus diegimas, atsarginės kopijos, atkūrimas.
- [TESTING.md](TESTING.md) — testų metodika, rezultatai ir spragos.

## Vienas tiesos šaltinis (siūloma patvirtinti per dokumentacijos peržiūrą)
Pagrindinė platformos saugykla: [olemoz1977/omesg360](https://github.com/olemoz1977/omesg360). **Aktyvus v0.4 kodo šaltinis: `omesg360-platform`**, tikslus audituotas commit — `ac6496c8a7446704300df03ac8785ee01f6543b4`. `main` yra senesnės produkcinės bazės šaka; jos nelaikyti serverio inventorizacija. Ši dokumentacija sukurta atskiroje šakoje `docs/continuity-2026-12-08` nuo nurodyto v0.4 commit. Po savininko peržiūros jungti **tik dokumentacijos pakeitimus** į aktualią vystymo šaką, atnaujinant STATUS. Iki tol ši šaka yra audito momentinė kopija, ne nauja vystymo ar diegimo šaka. Nekeisti default branch.

Atskirų aplikacijų kodas lieka jų kanoninėse saugyklose. Bendras registras rodo, kur jis yra. Ypač PDTV naujausio kodo Git šaltinis dar neatkurtas; žr. STATUS ir INFRASTRUCTURE. Joks dokumentas nesuteikia leidimo automatiškai diegti.

## Esami dokumentai — išsaugoti, nedubliuojami
- [PROJECT_ROADMAP.md](PROJECT_ROADMAP.md) ir [RECOVERY_AND_INTEGRATION_PLAN.md](RECOVERY_AND_INTEGRATION_PLAN.md): 2026-08 produkcijos atkūrimo istorija, Leadership ir tyrimų apribojimai. Dabartinių operacinių darbų prioritetams naudoti ROADMAP/STATUS.
- [COMPETENCY_MATRIX_VISION.md](COMPETENCY_MATRIX_VISION.md), [WORKPLACE_BOOK_VISION.md](WORKPLACE_BOOK_VISION.md): detalios vizijos, nereiškia įgyvendinimo.
- [v0.1 specifikacija](docs/PORTFOLIO_PLATFORM_V01.md), [diegimas](docs/PORTFOLIO_DEPLOY_V01.md), [staging perdavimas](docs/PORTFOLIO_STAGING_HANDOFF.md), [v0.2](docs/PORTFOLIO_V02_DIRECTIONS.md), [v0.3](docs/PORTFOLIO_V03.md), [v0.4 darbo užrašai](docs/PORTFOLIO_V04_WORK.md): istorinis techninis kontekstas. Nauja būsena STATUS; nauja diegimo tvarka DEPLOYMENT. Senos paketų instrukcijos nėra leidimas diegti.
- 2rasi atskiras [PORTFOLIO_ROADMAP.md](https://github.com/olemoz1977/2rasi-web/blob/hero-webgl/PORTFOLIO_ROADMAP.md) lieka tyrimų / savirefleksijos portfelio šaltinis; [Praktika architektūra](https://github.com/olemoz1977/2rasi-web/blob/hero-webgl/praktika/ARCHITECTURE.md) lieka simuliatoriaus šaltinis.

## Įrodymų hierarchija
GIT = patikrintas kodas/commit; CI = konkretus įvykęs testas; UAT = savininko rankinė patikra/ekrano vaizdas; ZIP = patikrintas artefaktas; IST = ankstesnis pokalbis ar dokumentas; PLAN = reikalavimas, pasiūlymas; ? = nepatvirtinta. CI nėra įdiegimas. Net žodis „live“ šakos pavadinime nėra faktinė šiandienos serverio būklė. Audito metu serverio valdymo jungtis neprieinama; viešų URL atverti nepavyko. Neskelbiami prieigos duomenys, realūs pavyzdžiai, serverio paskyros identifikatoriai ar klientų informacija.

## Trumpas nurodymas kitam DI
Perskaityk README, STATUS, AGENTS ir konkretaus modulio dokumentus. Patikrink dabartines Git šakų viršūnes ir naujausią serverio įrodymą. Pratęsk vieną aktyvų darbą. Darbo pabaigoje toje pačioje pakeitimų serijoje atnaujink STATUS, CHANGELOG, prireikus DECISIONS/TESTING. Niekada neatkurk senesnio kodo vien iš pokalbio.
