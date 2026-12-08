<?php
declare(strict_types=1);
const PF_MEDIA_CAP=33554432; // 32 MiB for all retained blobs
function pf_media_refs(array $r): array { return $r['media']??[]; }
function pf_media_upload(array $f): array {
    if (($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']??'')) throw new InvalidArgumentException('Failas neįkeltas. Patikrink jo dydį.');
    $path=$f['tmp_name']; $size=filesize($path);
    if (!$size||$size>8388608) throw new InvalidArgumentException('Didžiausias įkeliamo failo dydis – 8 MiB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
    if ($mime==='application/pdf') {
        if($size>3145728) throw new InvalidArgumentException('PDF limitas – 3 MiB.');
        $data=file_get_contents($path);
        if(!is_string($data)||!str_starts_with($data,'%PDF-')||!str_contains(substr($data,-2048),'%%EOF')) throw new InvalidArgumentException('Netinkamas PDF.');
        $name=basename(str_replace('\\','/',(string)($f['name']??'document.pdf')));
        if(!preg_match('//u',$name))$name='document.pdf';
        $name=preg_replace('/[\x00-\x1f\x7f]/u','',$name);
        $name=mb_substr($name,0,150,'UTF-8');
        if(!str_ends_with(strtolower($name),'.pdf'))$name.='.pdf';
        return ['mime'=>$mime,'filename'=>$name,'body'=>$data];
    }
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true)) throw new InvalidArgumentException('Leidžiami JPEG, PNG, WebP ir PDF.');
    if(!extension_loaded('gd'))throw new InvalidArgumentException('Serverio GD plėtinys nepasiekiamas.');
    $dim=@getimagesize($path);
    if(!$dim||$dim[0]<1||$dim[1]<1||$dim[0]>12000||$dim[1]>12000||$dim[0]*$dim[1]>12000000)throw new InvalidArgumentException('Nuotraukos riba – 12 megapikselių.');
    $source=match($mime){'image/jpeg'=>@imagecreatefromjpeg($path),'image/png'=>@imagecreatefrompng($path),'image/webp'=>function_exists('imagecreatefromwebp')?@imagecreatefromwebp($path):false};
    if(!$source)throw new InvalidArgumentException('Nepavyko perskaityti nuotraukos.');
    try{
        $scale=min(1,1600/max($dim[0],$dim[1]));$w=max(1,(int)round($dim[0]*$scale));$h=max(1,(int)round($dim[1]*$scale));
        $dst=imagecreatetruecolor($w,$h);
        if(!$dst)throw new InvalidArgumentException('Nepavyko optimizuoti nuotraukos.');
        try {
            imagefill($dst,0,0,imagecolorallocate($dst,255,255,255));
            imagealphablending($dst,true);
            imagecopyresampled($dst,$source,0,0,0,0,$w,$h,$dim[0],$dim[1]);
            ob_start();try{$ok=imagejpeg($dst,null,82);$data=ob_get_contents();}finally{ob_end_clean();}
            if(!$ok||!is_string($data)||strlen($data)>786432)throw new InvalidArgumentException('Optimizuota nuotrauka viršija 768 KiB. Sumažink originalą.');
            return ['mime'=>'image/jpeg','filename'=>'image.jpg','body'=>$data];
        }finally{imagedestroy($dst);}
    }finally{imagedestroy($source);}
}
function pf_media_change(PDO $db,string $id,int $rev,string $action,?array $upload,string $remove=''): void {
    // All media writers serialize on quota lock, then lock the record. Normal content saves lock only the record.
    $db->beginTransaction();
    try{
        $q=$db->query('SELECT id FROM portfolio_media_lock WHERE id=1 FOR UPDATE');if(!$q->fetch())throw new RuntimeException('Media migration required');
        $q=$db->prepare('SELECT * FROM portfolio_records WHERE id=? FOR UPDATE');$q->execute([$id]);$row=$q->fetch();
        if(!$row||$row['archived']||(int)$row['revision']!==$rev)throw new InvalidArgumentException('Įrašas pasikeitė. Atverk iš naujo.');
        $draft=pf_decode($row['draft']);$refs=pf_media_refs($draft);$pub=$row['published']===null?[]:pf_media_refs(pf_decode($row['published']));
        if($action==='media_remove'){$refs=array_values(array_filter($refs,static fn($m)=>$m['id']!==$remove));}
        if($action==='media_add'){
            if(!$upload)throw new InvalidArgumentException('Pasirink failą.');
            $mime=$upload['mime'];$image=$mime==='image/jpeg';
            if($image)$refs=array_values(array_filter($refs,static fn($m)=>$m['mime']!=='image/jpeg'));
            $sha=hash('sha256',$upload['body']);$bytes=strlen($upload['body']);
            $q=$db->prepare('SELECT id,mime,filename,bytes FROM portfolio_media WHERE record_id=? AND sha256=?');$q->execute([$id,$sha]);$m=$q->fetch();
            if(!$m){
                if((int)$db->query('SELECT COALESCE(SUM(bytes),0) FROM portfolio_media')->fetchColumn()+$bytes>PF_MEDIA_CAP)throw new InvalidArgumentException('Pasiektas 32 MiB limitas. Pašalink nereikalingus failus ir išvalyk nepanaudotus.');
                $m=['id'=>bin2hex(random_bytes(16)),'mime'=>$mime,'filename'=>$upload['filename'],'bytes'=>$bytes];
                $q=$db->prepare('INSERT INTO portfolio_media(id,record_id,sha256,mime,filename,bytes,body) VALUES(?,?,?,?,?,?,?)');
                $q->execute([$m['id'],$id,$sha,$mime,$m['filename'],$bytes,$upload['body']]);
            }
            if(!in_array($m['id'],array_column($refs,'id'),true))$refs[]=$m;
            if(count(array_filter($refs,static fn($v)=>$v['mime']==='application/pdf'))>4)throw new InvalidArgumentException('Vienam įrašui leidžiami 4 PDF dokumentai.');
        }
        $draft['media']=$refs;
        // Only delete data that is absent from both snapshots of this record.
        $keep=array_merge(array_column($refs,'id'),array_column($pub,'id'));
        $q=$db->prepare('SELECT id FROM portfolio_media WHERE record_id=?');$q->execute([$id]);
        $del=$db->prepare('DELETE FROM portfolio_media WHERE record_id=? AND id=?');
        foreach($q->fetchAll() as $m)if(!in_array($m['id'],$keep,true))$del->execute([$id,$m['id']]);
        $q=$db->prepare('UPDATE portfolio_records SET draft=?,revision=revision+1 WHERE id=?');$q->execute([pf_json($draft),$id]);$db->commit();
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
function pf_media_serve(bool $private): void {
    header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');header("Content-Security-Policy: default-src 'none'; sandbox");header('Referrer-Policy: no-referrer');
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='GET'){http_response_code(405);return;}
    $id=$_GET['record']??'';$mid=$_GET['id']??'';
    if(!is_string($id)||!is_string($mid)||!preg_match('/^[a-f0-9]{32}$/D',$id)||!preg_match('/^[a-f0-9]{32}$/D',$mid)){http_response_code(404);return;}
    try{
        $db=portfolio_db();$q=$db->prepare('SELECT draft,published,archived FROM portfolio_records WHERE id=?');$q->execute([$id]);$row=$q->fetch();
        if(!$row||(!$private&&($row['archived']||$row['published']===null))){http_response_code(404);return;}
        $r=pf_decode($private?$row['draft']:$row['published']);
        if(!$private){$v=$r[($_GET['lang']??'lt')==='en'?'en':'lt']??[];if(empty($v['title'])||empty($v['summary'])){http_response_code(404);return;}}
        if(!in_array($mid,array_column(pf_media_refs($r),'id'),true)){http_response_code(404);return;}
        $q=$db->prepare('SELECT mime,filename,bytes,body FROM portfolio_media WHERE record_id=? AND id=?');$q->execute([$id,$mid]);$m=$q->fetch();
        if(!$m||!in_array($m['mime'],['image/jpeg','application/pdf'],true)){http_response_code(404);return;}
        header('Content-Type: '.$m['mime']);header('Content-Length: '.(int)$m['bytes']);
        if($m['mime']==='application/pdf')header("Content-Disposition: attachment; filename=\"document.pdf\"; filename*=UTF-8''".rawurlencode($m['filename']));
        echo $m['body'];
    }catch(Throwable $e){http_response_code(503);}
}
