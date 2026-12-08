<?php
declare(strict_types=1);
// No secrets or runtime data belong in the repository.
function portfolio_db(): PDO {
    static $db;
    if ($db) return $db;
    $c = portfolio_config();
    $db = new PDO($c['dsn'], $c['user'], $c['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $db;
}
function portfolio_config(): array {
    static $c;
    if ($c !== null) return $c;
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    if (!$root) throw new RuntimeException('Configuration unavailable');
    $path = dirname($root) . '/omesg360-content-config.php';
    if (!@is_readable($path)) {
        // Explicit staging-only fallback when shared hosting disallows the parent directory.
        // Install and verify the scoped web-server deny rule before placing real secrets here.
        if (strtolower($_SERVER['HTTP_HOST'] ?? '') !== 'test.omesg360.eu') throw new RuntimeException('Configuration unavailable');
        $path = __DIR__ . '/omesg360-content-config.php';
        if (!is_readable($path)) throw new RuntimeException('Configuration unavailable');
    }
    if (!defined('OMESG360_CONFIG_READ')) define('OMESG360_CONFIG_READ', true);
    $c = require $path;
    if (!is_array($c) || !isset($c['dsn'],$c['user'],$c['password'],$c['admin_hash'])) throw new RuntimeException('Configuration unavailable');
    return $c;
}
function pf_json($value): string {
    return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
function pf_decode(string $value): array {
    return json_decode($value, true, 32, JSON_THROW_ON_ERROR);
}
function pf_h($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function pf_text($v, int $max): string {
    if (!is_string($v) || strlen($v) > $max * 4 || !preg_match('//u', $v)) throw new InvalidArgumentException('Netinkamas tekstas.');
    $v = trim($v);
    if (mb_strlen($v,'UTF-8') > $max) throw new InvalidArgumentException('Viršytas teksto ilgis.');
    return $v;
}
function pf_fields(): array {
    return ['title'=>120,'highlight'=>60,'summary'=>500,'problem'=>4000,'contribution'=>4000,'change'=>4000,'result'=>4000,'basis'=>1000,'sustainability'=>2000];
}
function pf_categories(array $r): array { return $r['categories']??[$r['category']]; }
function pf_record(array $in): array {
    $out = ['kind'=>(string)($in['kind']??''),'category'=>(string)($in['category']??''),'status'=>(string)($in['status']??''),'order'=>(int)($in['order']??0),'featured'=>!empty($in['featured']),'maturity'=>(string)($in['maturity']??'')];
    if (!in_array($out['kind'],['case','tool','method','form','standard','learning'],true) ||
        !in_array($out['category'],['stability','standard','improvement','leadership','safety'],true) ||
        !in_array($out['status'],['observed','proposed','implemented','verified','resource'],true) ||
        ($out['kind']==='case')===($out['status']==='resource') ||
        !in_array($out['maturity'],['','developing','testing','available'],true) ||
        ($out['kind']==='case' && $out['maturity']!=='') || abs($out['order'])>100000) throw new InvalidArgumentException('Netinkama kategorija, tipas arba būsena.');
    $cats=$in['categories']??(isset($in['categories_present'])?[]:[$out['category']]);
    if (!is_array($cats)||count($cats)<1||count($cats)>5) throw new InvalidArgumentException('Pasirink bent vieną veiklos kryptį.');
    foreach($cats as $cat) if(!is_string($cat)||!in_array($cat,['stability','standard','improvement','leadership','safety'],true)) throw new InvalidArgumentException('Netinkama veiklos kryptis.');
    $out['categories']=array_values(array_unique($cats)); $out['category']=$out['categories'][0];
    $url=pf_text($in['url']??'',500);
    if ($url!=='' && (!filter_var($url,FILTER_VALIDATE_URL) || parse_url($url,PHP_URL_SCHEME)!=='https' || parse_url($url,PHP_URL_USER)!==null)) throw new InvalidArgumentException('Nuoroda turi būti HTTPS.');
    $out['url']=$url;
    foreach (['lt','en'] as $lang) foreach (pf_fields() as $key=>$max) $out[$lang][$key]=pf_text($in[$lang][$key]??'',$max);
    if ($out['lt']['title']==='') throw new InvalidArgumentException('Įrašyk LT pavadinimą.');
    return $out;
}
function pf_validate_publish(array $r): void {
    foreach (['lt','en'] as $lang) {
        $v=$r[$lang];
        if ($lang==='en' && !array_filter($v,static fn($s)=>$s!=='')) continue;
        if ($v['title']==='' || $v['summary']==='') throw new InvalidArgumentException('Publikavimui reikia pavadinimo ir santraukos kiekviena pildoma kalba.');
        if ($r['kind']==='case' && ($v['problem']==='' || $v['contribution']==='')) throw new InvalidArgumentException('Atvejui reikia problemos ir asmeninio indėlio.');
        if ($r['status']==='implemented' && $v['change']==='') throw new InvalidArgumentException('Įgyvendintam pokyčiui reikia aprašyti, kas pakeista.');
        if ($r['status']==='verified' && ($v['result']==='' || $v['basis']==='' || $v['change']==='')) throw new InvalidArgumentException('Patvirtintam rezultatui reikia pokyčio, rezultato ir matavimo pagrindo.');
        if ($r['kind']==='case' && $r['status']!=='verified' && $v['highlight']!=='') throw new InvalidArgumentException('Skaitinis pasiekimo akcentas leidžiamas tik patvirtintam rezultatui.');
    }
}
