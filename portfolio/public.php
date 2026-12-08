<?php
declare(strict_types=1);
require __DIR__.'/common.php';
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD']??'GET')!=='GET') { http_response_code(405); echo '{"error":"method"}'; exit; }
try {
    $lang=($_GET['lang']??'lt')==='en'?'en':'lt';
    $rows=portfolio_db()->query('SELECT id,published FROM portfolio_records WHERE archived=0 AND published IS NOT NULL')->fetchAll();
    $records=[];
    foreach ($rows as $row) {
        $r=pf_decode($row['published']);
        $v=$r[$lang]??[];
        if (empty($v['title']) || empty($v['summary'])) continue;
        $records[]=['id'=>$row['id'],'kind'=>$r['kind'],'status'=>$r['status'],'maturity'=>$r['maturity']??'','category'=>$r['category'],'categories'=>pf_categories($r),'media'=>$r['media']??[],'order'=>$r['order'],'featured'=>$r['featured'],'url'=>$r['url'],'content'=>$v];
    }
    usort($records,static fn($a,$b)=>[$a['order'],$a['id']]<=>[$b['order'],$b['id']]);
    echo pf_json(['records'=>$records]);
} catch (Throwable $e) { http_response_code(503); echo '{"error":"unavailable"}'; }
