<?php
declare(strict_types=1);
// A change to the protected config hash is the offline break-glass reset.
// Its old password is never accepted while an anchored DB override is active.
function pf_owner_state(PDO $db,array $config,bool $lock=false): array {
    $row=$db->query('SELECT * FROM portfolio_owner WHERE id=1'.($lock?' FOR UPDATE':''))->fetch();
    if(!$row)throw new RuntimeException('Owner migration required');
    $anchor=hash('sha256',$config['admin_hash']);
    if($row['config_anchor']!==$anchor)return ['anchor'=>$anchor,'hash'=>$config['admin_hash'],'recovery'=>null];
    return ['anchor'=>$anchor,'hash'=>$row['password_hash']??$config['admin_hash'],'recovery'=>$row['recovery_hash']];
}
function pf_owner_fingerprint(array $state): string {return hash('sha256',$state['hash']);}
function pf_owner_password($value): string {
    if(!is_string($value)||strlen($value)<16||strlen($value)>72||str_contains($value,chr(0)))throw new InvalidArgumentException('Naujas slaptažodis turi būti 16–72 baitų.');
    return $value;
}
function pf_owner_update(PDO $db,array $config,string $action,array $input): array {
    $db->beginTransaction();
    try{
        $state=pf_owner_state($db,$config,true);$code=null;$hash=$state['hash'];$recovery=$state['recovery'];
        if($action==='recover'){
            $provided=$input['recovery_code']??'';
            if(!is_string($provided)||!preg_match('/^[a-f0-9]{64}$/D',$provided)||!is_string($recovery)||!hash_equals($recovery,hash('sha256',$provided)))throw new InvalidArgumentException('Neteisingas arba jau panaudotas atkūrimo kodas.');
        }else{
            $current=$input['current_password']??'';
            if(!is_string($current)||strlen($current)>1024||str_contains($current,chr(0))||!password_verify($current,$hash))throw new InvalidArgumentException('Neteisingas dabartinis slaptažodis.');
        }
        if($action!=='new_recovery'){
            $pw=pf_owner_password($input['new_password']??'');
            if($pw!==($input['repeat_password']??null))throw new InvalidArgumentException('Nauji slaptažodžiai nesutampa.');
            $hash=password_hash($pw,PASSWORD_BCRYPT);
            // Recovery always consumes the previous code. Password changes also revoke previous codes.
            $recovery=null;
        }
        if($action!=='recover'){
            $code=bin2hex(random_bytes(32));$recovery=hash('sha256',$code);
        }
        $q=$db->prepare('UPDATE portfolio_owner SET config_anchor=?,password_hash=?,recovery_hash=? WHERE id=1');
        $q->execute([$state['anchor'],$hash,$recovery]);$db->commit();
        return ['hash'=>$hash,'code'=>$code];
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
