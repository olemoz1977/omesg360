# Diegimo, atsarginių kopijų ir atkūrimo tvarka

Data: 2026-12-08. Ši tvarka **neleidžia** savaime keisti Hostinger ar GitHub main. v0.4 staging įdiegta, CORE UAT ir pagrindinis recovery PASS; pilnas priėmimas dar atviras. Produkcija atskirai.

## 1. Privalomi vartai
- Gauti tikslų aktualų source SHA, CI run success, artefakto manifestą. Palyginti ref ir failus; jei neatitinka, STOP. Nenaudoti main ar pdtv-hostinger kaip naujausio platformos/PDTV kodo.
- Read-only Hostinger inventorius: svetainė, faktinis root, esami failai/kolizijos, DB tikslas, auth, HTTPS, PHP 8.1+ PDO MySQL mbstring GD fileinfo (WebP palaikymas pagal poreikį), upload_max_filesize/post_max_size/memory_limit ir MySQL max_allowed_packet, quota/backups; patvirtinti root autodiegiklis OFF. Neatspausdinti slaptų nustatymų ar phpinfo viešai.
- Prieš rašymą pateikti tikslų hostą, root, failus, DB schema delta, backup/rollback, numatomą poveikį. Gauti savininko leidimą konkrečiai aplinkai. Staging leidimas nėra production leidimas.
- Kopijas saugoti patvariai, privačiai už visų document root: keičiamų failų baitai ir SHA256, leidimai, buvę/neegzistavę keliai; atskiras atitinkamos DB eksportas ir config backup saugioje vietoje. Nenaudoti runner temp kaip vienintelės kopijos; patikrinti atkūrimą izoliuotai. Neįkelti backup į Git ar webroot.

## 2. v0.4 testinė migracija iš v0.3
Artefaktas [48027155971 / 16151589523](https://github.com/olemoz1977/omesg360/actions/runs/48027155971/artifacts/16151589523) iš `ac6496c8a7446704300df03ac8785ee01f6543b4`. Išskleisti lokaliai išorinį artifact ZIP, viduje: OMESG360-test-v04-PATCH.zip, PATCH-V04-MANIFEST.json, portfolio-v04-migration.sql. Sulyginti tiksliai 13 įrašų, SHA256, nėra path traversal/symlink, nėra SQL/config/.htaccess web ZIP. CI manifestas patvirtintas; prieš upload pakartoti patikrą. Jei artefaktas pasibaigęs, lokaliai atkurti iš to paties commit arba isolated workflow (tik gavus leidimą).
1. Tik test.omesg360.eu ir jo dedikuota test DB. Patikrinti, kad v0.3 veikia, PDTV ir VSM kortelės LT/EN egzistuoja. Privačiai eksportuoti DB; jei įmanoma, migraciją pirma atkartoti kopijoje ir patikrinti duomenis.
2. Atlikti [additive SQL](docs/portfolio-v04-migration.sql) phpMyAdmin tik dedikuotai DB: CREATE TABLE IF NOT EXISTS portfolio_media (FK), portfolio_media_lock, portfolio_owner; INSERT IGNORE singleton rows. Nėra DROP/DELETE/ALTER esamoms lentelėms. Patikrinti, ar jos sukurtos teisingoje DB ir senų įrašų skaičius nepakito. SQL ne webroot. Jeigu trūksta teisės ar schema jau kita, STOP.
3. Atsarginės kopijos 9 esamiems failams ir tiksliai 4 naujiems keliams patikrinti, kad laisvi.

| Pakeisti (9) | Pridėti (4) |
|---|---|
| index.html | portfolio/media-lib.php |
| assets/portfolio.js | portfolio/media.php |
| assets/portfolio.css | portfolio/owner-lib.php |
| portfolio/index.html | admin/media.php |
| portfolio/common.php | |
| portfolio/public.php | |
| admin/index.php | |
| admin/style.css | |
| admin/editor.js | |

4. Tik šie failai į staging public_html, 644 failams, katalogų leidimus išlaikyti. Saugus išarchyvavimas ar atskirų failų upload, patikrinti manifestą. Vengti laikino nesuderinamo kodo (apsaugota staging, trumpas priežiūros langas; nauji PHP pagalbiniai pirmiau, entrypoint pabaigoje). Neliesk .htaccess/.htpasswd/config/default.php, kitų katalogų, DB slaptažodžių. Pašalinti įkeltą patch ZIP po patikros. Jei darbo metu serveris grąžina klaidą, neplatinti atnaujinimo.
5. UAT pagal TESTING. Patikrinti v0.3 duomenų išlikimą, ADMIN prisijungimą (senas config slaptažodis iki pirmo pakeitimo, v0.3 sesija gali nutrūkti), viešą/privatų media, filtrus, LT/EN, recovery, patikrinti root ir explicit index URL. Staging outer auth išlieka. Nesaugoti recovery kodo chat ar Git; saugoti privačiai. Testiniai failai tik sintetiniai.
6. Fiksuoti commit, manifestą, DB migration status, UAT įrodymus, rollback rezultatą STATUS/TESTING. Tik tada staging ACCEPTED.

## 3. Rollback
Stabdyti testavimą ir rašymą, išsaugoti incidento logus be secretų. Patikrinti backup SHA. Atkurti tik 9 pakeistus failus; 4 naujus pašalinti tik jeigu tikrai sukurti šiuo diegimu ir nėra kitų vartotojų/dependencies (savininko patvirtinimas); kitu atveju izoliuoti. **Ne DROP** additive lentelių automatiškai. Jei po migracijos turinys keistas, senos DB kopijos atkūrimas praras vėlesnius duomenis: prieš atstatymą eksportuoti dabartinę DB ir gauti leidimą. V0.3 nepažįsta media/categories/owner override ir gali prarasti šiuos metaduomenis per naują save. Prieš rollback po credential pakeitimo suderinti apsaugotą config hash ir naują prisijungimą; nepalikti veikiančio seno slaptažodžio. Patikrinti ankstesnį ADMIN, API, abu katalogo įrašus. Niekada neatstatyti viso root dėl vieno modulio defekto.

## 4. Production v1.0 — dar neautorizuota
Inventorizuoti live tree, palyginti tik keičiamus failus su Git, nustatyti, ar /admin/, /portfolio/, assets vardai jau naudojami; atskira produkcinė DB, išorinė private config prieiga (staging fallback netinka production). Jei būtina alternatyva, projektuoti ir tikrinti prieš įdedant realius secretus. Patikrinti privatumo/SEO/noindex (test banner, test noindex ir live nuorodos neturi patekti į production). Atskirai sukurti production manifestą, ne naudoti staging ZIP. Atskirai patvirtinti turinį; neperkelti test DB/atkūrimo kodų. Esamą front-end workflow peržiūrėti: nešifruotas FTP nėra priimtinas naujiems veiksmams, naudoti tik patvirtintą verified TLS/SFTP ar file manager; jei connector leidžia tik visą site sync — STOP. PR į main ir workflow dispatch be atskiro leidimo nekurti; senas PR preview jungiasi į Hostinger.
Išsaugoti PDTV, VSM, Leadership 360, Wave1, Calibration, PrioLens, ConflictLab, visus nežinomus kelius ir DB. Smoke prieš/po: root LT/EN, katalogas/ADMIN auth, esamos nuorodos ir satelitų funkcijos, config denial, privacy/SEO. Gauti savininko acceptance, dokumentuoti produkcinį SHA ir backup. Vėlesni moduliai turi savo allowlist, atskiras migracijas ir testavimą.

### 4.1. Parengtas v1.0 kandidatas (2026-12-09; NO-GO)
Tik originalaus source `ac6496c8a7446704300df03ac8785ee01f6543b4` 13 failų iš §2 sąrašo, be staging HTML transformacijų; visi 13 Git blob patikrinti. Atkurti paketą iš originalių source failų, ne iš staging ZIP ir ne iš main. Manifestas su SHA-256; pilna `docs/portfolio-schema.sql` atskirai, ne webroot. Git main turi tik kitokį index.html iš 13 kelių; live kolizijos nežinomos. Kandidatas ne release leidimas. Pirmiausia viena read-only root inventoriaus peržiūra ir tik esamų sutampančių kelių/nuorodų patikra. Jei live index skiriasi nuo Git main, peržiūrėti skirtumus ir integruoti reikalingus live pakeitimus, ne aklai perrašyti. Patikrinti esamų logotipų, SEO, privatumo ir Leadership priklausomybes; root .htaccess nekeisti. Nauja dedikuota produkcinė DB, originali pilna schema (5 lentelės, 2 singleton įrašai, jokio testinio turinio). Konfigūracijos prioritetas: `dirname(realpath(DOCUMENT_ROOT))/omesg360-content-config.php`, už webroot. PHP prieigą patvirtinti su sintetiniais nepaslapties duomenimis, tik gavus leidimą probe; jokio staging config fallback į produkciją automatiškai. Jei tėvinis katalogas nepasiekiamas PHP, STOP ir atskirai pasirinkti bei ištestuoti saugų production sprendimą. Tik po vartų ir savininko patvirtinimo įkelti priklausomybes bei ADMIN/katalogą, patikrinti ir pakeisti homepage paskiausiai. Neperkelti test DB, test recovery kodų, archyvo, slaptažodžių. Rollback pagal faktinę live kopiją, ne v0.3 staging ZIP. Jokio auto-deploy ar main merge. Žr. STATUS ir TESTING §9.
