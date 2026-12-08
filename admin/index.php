<?php
declare(strict_types=1);
require dirname(__DIR__).'/portfolio/common.php';
require dirname(__DIR__).'/portfolio/media-lib.php';
require dirname(__DIR__).'/portfolio/owner-lib.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; script-src 'self'; img-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('Referrer-Policy: no-referrer');
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS']==='off') { http_response_code(403); exit('HTTPS required'); }
ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1');
session_name('OMESGPORTFOLIO');
session_set_cookie_params(['lifetime'=>0,'path'=>'/admin/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_start();
if (!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','POST'],true)) { http_response_code(405); exit('Method not allowed'); }
if (isset($_SESSION['last']) && time()-$_SESSION['last']>1800) { $_SESSION=[]; session_regenerate_id(true); }
$_SESSION['last']=time();
$_SESSION['csrf']??=bin2hex(random_bytes(32));
function token(): void { echo '<input type="hidden" name="csrf" value="'.pf_h($_SESSION['csrf']).'">'; }
function redirect_home(string $id='',string $message=''): void { if($message!=='')$_SESSION['flash']=$message;  header('Location: ./'.($id!==''?'?id='.rawurlencode($id):''),true,303); exit; }
function opt(string $name,array $values,string $current): void { echo '<select name="'.pf_h($name).'">'; foreach($values as $k=>$label) echo '<option value="'.pf_h($k).'"'.($current===$k?' selected':'').'>'.pf_h($label).'</option>'; echo '</select>'; }
function login_limit(PDO $db): bool {
    // One account: global fixed-window limit, independent of spoofable headers.
    $key=hash('sha256','portfolio-owner-login');
    $now=time();
    $db->beginTransaction();
    try {
        $q=$db->prepare('INSERT IGNORE INTO portfolio_login_limit(bucket,attempts,window_start) VALUES (?,0,?)'); $q->execute([$key,$now]);
        $q=$db->prepare('SELECT attempts,window_start FROM portfolio_login_limit WHERE bucket=? FOR UPDATE'); $q->execute([$key]); $r=$q->fetch();
        $start=(int)$r['window_start']; $n=(int)$r['attempts'];
        if ($now-$start>=900) { $start=$now; $n=0; }
        if ($n>=10) { $db->commit(); return false; }
        $q=$db->prepare('UPDATE portfolio_login_limit SET attempts=?,window_start=? WHERE bucket=?'); $q->execute([$n+1,$start,$key]); $db->commit(); return true;
    } catch(Throwable $e) { if($db->inTransaction())$db->rollBack(); throw $e; }
}
$error=''; $notice=$_SESSION['flash']??''; unset($_SESSION['flash']); $preview=null; $formOverride=null; $newRecovery=null;
try {
    $db=portfolio_db(); $config=portfolio_config(); $ownerState=pf_owner_state($db,$config);
    if(!empty($_SESSION['owner'])&&!hash_equals(pf_owner_fingerprint($ownerState),(string)($_SESSION['fingerprint']??''))){$_SESSION=[];session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));}
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf'])) { http_response_code(403); exit('Invalid request'); }
        $action=$_POST['action']??'';
        if ($action==='login') {
            if (!login_limit($db)) throw new InvalidArgumentException('Per daug bandymų. Bandyk vėliau.');
            $pw=$_POST['password']??'';
            if (!is_string($pw) || strlen($pw)>1024 || str_contains($pw,chr(0)) || !password_verify($pw,$ownerState['hash'])) throw new InvalidArgumentException('Neteisingas slaptažodis.');
            session_regenerate_id(true); $_SESSION=['owner'=>true,'fingerprint'=>pf_owner_fingerprint($ownerState),'last'=>time(),'csrf'=>bin2hex(random_bytes(32))]; redirect_home();
        }
        if($action==='recover'){
            if(!login_limit($db))throw new InvalidArgumentException('Per daug bandymų. Bandyk vėliau.');
            pf_owner_update($db,$config,'recover',$_POST);$_SESSION=[];session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));redirect_home('','Slaptažodis atkurtas. Prisijunk ir sukurk naują atkūrimo kodą.');
        }
        if (empty($_SESSION['owner'])) { http_response_code(403); exit('Unauthorized'); }
        if ($action==='logout') { $_SESSION=[]; setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>'/admin/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']); session_destroy(); redirect_home(); }
        if(in_array($action,['change_password','new_recovery'],true)){
            if(!login_limit($db))throw new InvalidArgumentException('Per daug bandymų. Bandyk vėliau.');
            $changed=pf_owner_update($db,$config,$action,$_POST);
            session_regenerate_id(true);
            $_SESSION=['owner'=>true,'fingerprint'=>hash('sha256',$changed['hash']),'last'=>time(),'csrf'=>bin2hex(random_bytes(32))];
            $newRecovery=$changed['code'];$notice='Nustatymai išsaugoti. Nukopijuok vienkartinį atkūrimo kodą.';
            // Do not store plaintext recovery code in the session or URL.
        } else {
        if (!in_array($action,['save','preview','publish','unpublish','archive','restore','media_add','media_remove','media_clean'],true)) throw new InvalidArgumentException('Nežinomas veiksmas.');
        $id=(string)($_POST['id']??'');
        if ($id!==''&&!preg_match('/^[a-f0-9]{32}$/D',$id)) throw new InvalidArgumentException('Netinkamas ID.');
        $rev=(int)($_POST['revision']??0);
        if(in_array($action,['media_add','media_remove','media_clean'],true)){pf_media_change($db,$id,$rev,$action,$action==='media_add'?pf_media_upload($_FILES['attachment']??[]):null,(string)($_POST['media_id']??''));redirect_home($id,'Failų sąrašas atnaujintas. Viešinimui publikuok įrašą.');}
        if (in_array($action,['save','preview','publish'],true)) {
            // Reject stale input even when validation or preview would otherwise redisplay it.
            if ($id!=='') { $q=$db->prepare('SELECT revision,archived,draft FROM portfolio_records WHERE id=?'); $q->execute([$id]); $check=$q->fetch(); if (!$check || (int)$check['revision']!==$rev || $check['archived']) throw new InvalidArgumentException('Įrašas pasikeitė kitame lange. Atverk iš naujo.'); }
            $formOverride=pf_record($_POST);
            $formOverride['media']=$id===''?[]:pf_media_refs(pf_decode($check['draft']));
            if ($action==='preview') $preview=$formOverride;
            if ($action==='publish') {
                if (empty($_POST['approve'])) throw new InvalidArgumentException('Patvirtink faktus ir konfidencialumą.');
                pf_validate_publish($formOverride);
            }
        }
        if ($action!=='preview') {
            $db->beginTransaction();
            try {
                if ($id==='') {
                    if ($action!=='save' && $action!=='publish') throw new InvalidArgumentException('Pirma išsaugok įrašą.');
                    $id=bin2hex(random_bytes(16));
                    $q=$db->prepare('INSERT INTO portfolio_records(id,draft,published,published_at) VALUES (?,?,?,?)');
                    $q->execute([$id,pf_json($formOverride),$action==='publish'?pf_json($formOverride):null,$action==='publish'?gmdate('Y-m-d H:i:s'):null]);
                } else {
                    $q=$db->prepare('SELECT * FROM portfolio_records WHERE id=? FOR UPDATE'); $q->execute([$id]); $old=$q->fetch();
                    if (!$old || (int)$old['revision']!==$rev) { $formOverride=null; throw new InvalidArgumentException('Įrašas pasikeitė kitame lange. Atverk iš naujo.'); }
                    if ($old['archived'] && $action!=='restore') throw new InvalidArgumentException('Pirma atkurk archyvuotą įrašą.');
                    $draft=$old['draft']; $published=$old['published']; $date=$old['published_at']; $arch=(int)$old['archived'];
                    if ($action==='save'||$action==='publish') $draft=pf_json($formOverride);
                    if ($action==='publish') { $published=$draft; $date=gmdate('Y-m-d H:i:s'); }
                    if ($action==='unpublish'||$action==='archive') { $published=null; $date=null; }
                    if ($action==='archive') $arch=1;
                    if ($action==='restore') $arch=0;
                    $q=$db->prepare('UPDATE portfolio_records SET draft=?,published=?,published_at=?,archived=?,revision=revision+1 WHERE id=?');
                    $q->execute([$draft,$published,$date,$arch,$id]);
                }
                $db->commit(); redirect_home($id,['save'=>'Juodraštis išsaugotas.','publish'=>'Įrašas publikuotas.','unpublish'=>'Įrašas paslėptas.','archive'=>'Įrašas archyvuotas.','restore'=>'Įrašas atkurtas kaip juodraštis.'][$action]);
            } catch(Throwable $e) { if($db->inTransaction())$db->rollBack(); throw $e; }
        }
        }
    }
} catch(InvalidArgumentException $e) { $error=$e->getMessage(); } catch(Throwable $e) { http_response_code(503); exit('Administravimas laikinai nepasiekiamas.'); }
$owner=!empty($_SESSION['owner']);
$kinds=['case'=>'Praktinis atvejis','tool'=>'Įrankis','method'=>'Metodika','form'=>'Forma','standard'=>'Standartas','learning'=>'Mokymasis ir simuliacijos'];
$cats=['stability'=>'Stabilizavimas','standard'=>'Standartizavimas','improvement'=>'Efektyvinimas','leadership'=>'Vadovavimas','safety'=>'Sauga'];
$states=['observed'=>'Nustatyta problema','proposed'=>'Pasiūlymas','implemented'=>'Įgyvendintas pokytis','verified'=>'Patvirtintas rezultatas','resource'=>'Išteklius'];
$maturities=[''=>'Nenurodyta','developing'=>'Kuriamas','testing'=>'Testuojamas','available'=>'Prieinamas'];
$labels=['title'=>'Pavadinimas','highlight'=>'Rezultato akcentas (tik patvirtintam rezultatui)','summary'=>'Trumpas aprašymas','problem'=>'Pradinė situacija','contribution'=>'Mano indėlis','change'=>'Kas pakeista','result'=>'Rezultatas','basis'=>'Matavimo laikotarpis / pagrindas','sustainability'=>'Tvarumas'];
$selected=null; $rows=[]; $id=''; $r=['kind'=>'case','category'=>'stability','status'=>'observed','order'=>0,'featured'=>false,'url'=>'','lt'=>[],'en'=>[]];
if ($owner) {
    $rows=$db->query('SELECT * FROM portfolio_records ORDER BY updated_at DESC,id')->fetchAll();
    $id=is_string($_GET['id']??null)?$_GET['id']:'';
    foreach($rows as $row) if ($row['id']===$id) { $selected=$row; $r=pf_decode($row['draft']); break; }
    if ($formOverride!==null) $r=$formOverride;
}
?><!doctype html><html lang="lt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>OMESG360 ADMIN</title><link rel="stylesheet" href="/assets/portfolio.css?v=04"><link rel="stylesheet" href="./style.css?v=04"><script defer src="./editor.js?v=04"></script></head><body><main>
<header><h1>OMESG360 ADMIN</h1><a href="/">Svetainė ↗</a></header>
<?php if($notice!==''): ?><p role="status" class="notice"><?=pf_h($notice)?></p><?php endif; ?>
<?php if($error!==''): ?><p role="alert" class="error"><?=pf_h($error)?></p><?php endif; ?>
<?php if($newRecovery!==null): ?><section class="panel recovery"><h2>Vienkartinis atkūrimo kodas</h2><p>Išsaugok slaptažodžių tvarkyklėje. Kodas daugiau nebus rodomas. Ankstesnis kodas nebegalioja.</p><code><?=pf_h($newRecovery)?></code><p><a href="./">Uždaryti</a></p></section><?php endif; ?>
<?php if(!$owner): ?><form method="post" class="panel"><?php token(); ?><h2>Prisijungimas</h2><label>Slaptažodis<input type="password" name="password" autocomplete="current-password" required></label><button name="action" value="login">Prisijungti</button></form><details class="panel"><summary>Pamiršau slaptažodį</summary><form method="post"><?php token(); ?><label>Vienkartinis atkūrimo kodas<input name="recovery_code" type="password" autocomplete="off" required maxlength="64"></label><label>Naujas slaptažodis<input type="password" name="new_password" autocomplete="new-password" required minlength="16" maxlength="72"></label><label>Pakartok slaptažodį<input type="password" name="repeat_password" autocomplete="new-password" required minlength="16" maxlength="72"></label><button name="action" value="recover">Atkurti slaptažodį</button></form><p class="catalog-note">Neturint atkūrimo kodo, reikalinga prieiga prie apsaugotos serverio konfigūracijos.</p></details>
<?php else: ?>
<form method="post" class="logout"><?php token(); ?><button name="action" value="logout">Atsijungti</button></form>
<details class="panel account"><summary>ADMIN saugumas</summary><form method="post"><?php token(); ?><label>Dabartinis slaptažodis<input type="password" name="current_password" autocomplete="current-password" required></label><label>Naujas slaptažodis<input type="password" name="new_password" autocomplete="new-password" minlength="16" maxlength="72"></label><label>Pakartok slaptažodį<input type="password" name="repeat_password" autocomplete="new-password" minlength="16" maxlength="72"></label><div class="actions"><button name="action" value="change_password">Keisti slaptažodį</button><button name="action" value="new_recovery">Sukurti naują atkūrimo kodą</button></div><p class="catalog-note">Kuriant naują kodą pakanka dabartinio slaptažodžio. Ankstesnis kodas nustos galioti. Pirma išsaugok teksto pakeitimus.</p></form></details>
<div class="layout"><aside class="panel"><h2>Turinys</h2><a class="button" href="./">+ Naujas įrašas</a><?php foreach($rows as $row): $d=pf_decode($row['draft']); ?><a class="item" href="?id=<?=pf_h($row['id'])?>"><?=pf_h($d['lt']['title'])?><small><?= $row['archived']?'Archyvas':($row['published']===null?'Juodraštis':($row['published']===$row['draft']?'Viešas':'Viešas · yra pakeitimų')) ?></small></a><?php endforeach;?></aside>
<section class="panel"><h2><?= $selected?'Redaguoti įrašą':'Naujas įrašas' ?></h2>
<?php if($selected && $selected['archived']): ?><form method="post"><?php token(); ?><input type="hidden" name="id" value="<?=pf_h($selected['id'])?>"><input type="hidden" name="revision" value="<?=(int)$selected['revision']?>"><button name="action" value="restore">Atkurti kaip juodraštį</button></form>
<?php else: ?><form id="editor" method="post" action="<?=pf_h($selected?'?id='.$selected['id']:'./')?>"><?php token(); ?><input type="hidden" name="id" value="<?=pf_h($selected['id']??'')?>"><input type="hidden" name="revision" value="<?=(int)($selected['revision']??0)?>">
<fieldset><legend>Lietuvių · pagrindinė informacija</legend><?php foreach(['title','summary'] as $key): $max=pf_fields()[$key]; ?><label><?=pf_h($labels[$key])?><textarea name="<?=pf_h('lt['.$key.']')?>" maxlength="<?=$max?>" rows="<?=$key==='title'?1:3?>"><?=pf_h($r['lt'][$key]??'')?></textarea></label><?php endforeach; ?></fieldset>
<div class="grid"><label>Tipas<?php opt('kind',$kinds,$r['kind']); ?></label><input type="hidden" name="category" value="<?=pf_h($r['category'])?>"><label data-case-status>Būsena<?php opt('status',$states,$r['status']); ?></label><label data-maturity>Įrankio / ištekliaus branda<?php opt('maturity',$maturities,$r['maturity']??''); ?></label><label>Eiliškumas<input type="number" name="order" min="-100000" max="100000" value="<?=(int)$r['order']?>"></label></div>
<fieldset><legend>Veiklos kryptys</legend><input type="hidden" name="categories_present" value="1"><?php foreach($cats as $key=>$label): ?><label class="check"><input type="checkbox" name="categories[]" value="<?=pf_h($key)?>" <?=in_array($key,pf_categories($r),true)?'checked':''?>> <?=pf_h($label)?></label><?php endforeach; ?></fieldset>
<input type="hidden" name="featured" value="<?= $r['featured']?'1':'0' ?>"><p class="catalog-note">Publikuoti įrašai rodomi kataloge. Pagrindiniame puslapyje rodoma tik veiklos kryptis.</p>

<?php foreach(['lt'=>'Lietuvių · papildoma informacija','en'=>'English · vertimas'] as $lang=>$label): ?><details data-language="<?=$lang?>" <?=$lang==='lt'?'open':''?>><summary><?=pf_h($label)?></summary><?php foreach(pf_fields() as $key=>$max): if($lang==='lt'&&in_array($key,['title','summary'],true))continue; ?><label <?=in_array($key,['title','summary'],true)?'':'data-detail-field'?>><?=pf_h($labels[$key])?><textarea name="<?=pf_h($lang.'['.$key.']')?>" maxlength="<?=$max?>" rows="<?=$max>500?4:2?>"><?=pf_h($r[$lang][$key]??'')?></textarea></label><?php endforeach; ?></details><?php endforeach; ?>
<label>Vieša HTTPS nuoroda (nebūtina)<input name="url" type="url" maxlength="500" value="<?=pf_h($r['url'])?>"></label>
<label class="check" id="approval-fallback"><input type="checkbox" name="approve" value="1"> Patikrinau faktus, asmeninį indėlį ir konfidencialumą. Leidžiu viešinti.</label>
<div class="actions"><button name="action" value="save">Išsaugoti juodraštį</button><button name="action" value="preview">Peržiūra</button><button name="action" value="publish">Publikuoti</button><?php if($selected): ?><button name="action" value="unpublish" formnovalidate>Paslėpti</button><button name="action" value="archive" formnovalidate>Archyvuoti</button><?php endif; ?></div>
</form><?php if($selected): ?><section class="attachments"><h3>Nuotrauka ir dokumentai</h3><p class="catalog-note">Pirma išsaugok teksto pakeitimus. Failų veiksmai saugo atskirą juodraščio reviziją. Viena nuotrauka ir iki 4 PDF; bendri LT / EN. Publikavimui patikrink failų konfidencialumą.</p><?php foreach(pf_media_refs($r) as $m): ?><div class="attachment"><?php if($m['mime']==='image/jpeg'): ?><img class="pf-cover" src="./media.php?record=<?=pf_h($selected['id'])?>&amp;id=<?=pf_h($m['id'])?>" alt="Įkelta nuotrauka"><?php else: ?><a href="./media.php?record=<?=pf_h($selected['id'])?>&amp;id=<?=pf_h($m['id'])?>"><?=pf_h($m['filename'])?></a><?php endif; ?><small><?=round($m['bytes']/1024)?> KiB</small><form method="post"><?php token(); ?><input type="hidden" name="id" value="<?=pf_h($selected['id'])?>"><input type="hidden" name="revision" value="<?=(int)$selected['revision']?>"><input type="hidden" name="media_id" value="<?=pf_h($m['id'])?>"><button name="action" value="media_remove">Pašalinti iš juodraščio</button></form></div><?php endforeach; ?><form method="post" enctype="multipart/form-data"><?php token(); ?><input type="hidden" name="id" value="<?=pf_h($selected['id'])?>"><input type="hidden" name="revision" value="<?=(int)$selected['revision']?>"><label>JPEG / PNG / WebP arba PDF<input type="file" name="attachment" accept="image/jpeg,image/png,image/webp,application/pdf" required></label><button name="action" value="media_add">Įkelti failą</button></form><form method="post"><?php token(); ?><input type="hidden" name="id" value="<?=pf_h($selected['id'])?>"><input type="hidden" name="revision" value="<?=(int)$selected['revision']?>"><button name="action" value="media_clean">Išvalyti nebenaudojamus failus</button></form></section><?php else: ?><p class="catalog-note">Failus galėsi pridėti išsaugojęs juodraštį.</p><?php endif; ?><dialog id="publish-dialog"><h2>Publikuoti įrašą?</h2><p>Patvirtink, kad patikrinai faktus, asmeninį indėlį ir konfidencialumą.</p><div class="actions"><button type="button" id="cancel-publish">Atšaukti</button><button type="button" id="confirm-publish">Patvirtinti ir publikuoti</button></div></dialog><?php endif; ?>
<?php if($preview): ?><section class="preview" id="preview-source"><h2>Juodraščio peržiūra</h2><p class="catalog-note">Katalogo kortelės vaizdas. Peržiūra dar nėra publikavimas.</p><?php foreach(['lt','en'] as $lang): if(!$preview[$lang]['title'])continue; $v=$preview[$lang]; ?><p><?=strtoupper($lang)?></p><article class="pf-card"><?php $tr=$lang==='en'?['stability'=>'Stabilization','standard'=>'Standardization','improvement'=>'Improvement','leadership'=>'Leadership','safety'=>'Safety','observed'=>'Observed issue','proposed'=>'Proposal','implemented'=>'Implemented change','verified'=>'Verified result','resource'=>'','developing'=>'In development','testing'=>'In testing','available'=>'Available']:array_merge($cats,$states,$maturities,['resource'=>'']);$tags=array_map(static fn($k)=>$tr[$k],pf_categories($preview));$badge=$tr[($preview['maturity']??'')?:$preview['status']]??'';if($badge!=='')$tags[]=$badge; ?><small><?=pf_h(implode(' · ',$tags))?></small><?php foreach(pf_media_refs($preview) as $m): if($m['mime']==='image/jpeg'): ?><img class="pf-cover" alt="<?=pf_h($v['title'])?>" src="./media.php?record=<?=pf_h($selected['id']??'')?>&amp;id=<?=pf_h($m['id'])?>"><?php endif; endforeach; ?><?php if($preview['status']==='verified'&&$v['highlight']!==''): ?><strong class="pf-highlight"><?=pf_h($v['highlight'])?></strong><?php endif; ?><h3><?=pf_h($v['title'])?></h3><p><?=pf_h($v['summary'])?></p><?php if(array_filter(array_intersect_key($v,array_flip(['problem','contribution','change','result','basis','sustainability'])))): ?><details><summary><?=$lang==='en'?'Read more':'Plačiau'?></summary><?php foreach(($lang==='en'?['problem'=>'Initial situation','contribution'=>'My contribution','change'=>'What changed','result'=>'Result','basis'=>'Measurement period / basis','sustainability'=>'Sustainability']:$labels) as $key=>$label): if(in_array($key,['title','highlight','summary'])||!$v[$key])continue; ?><p><strong><?=pf_h($label)?></strong><br><?=pf_h($v[$key])?></p><?php endforeach; ?></details><?php endif; ?><?php if($preview['url']!==''): ?><a href="<?=pf_h($preview['url'])?>" target="_blank" rel="noopener noreferrer"><?=$lang==='en'?'Open resource ↗':'Atidaryti išteklių ↗'?></a><?php endif; ?><?php foreach(pf_media_refs($preview) as $m): if($m['mime']==='application/pdf'): ?><p><a href="./media.php?record=<?=pf_h($selected['id']??'')?>&amp;id=<?=pf_h($m['id'])?>"><?=pf_h($m['filename'])?></a></p><?php endif; endforeach; ?></article><?php endforeach; ?></section><dialog id="preview-dialog"><button type="button" id="close-preview">Grįžti į redagavimą</button></dialog><?php endif; ?>
</section></div><?php endif; ?></main></body></html>
