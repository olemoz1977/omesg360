<?php
declare(strict_types=1);
require dirname(__DIR__).'/portfolio/common.php';require dirname(__DIR__).'/portfolio/media-lib.php';
header('Cache-Control: no-store');
if(empty($_SERVER['HTTPS'])||$_SERVER['HTTPS']==='off'){http_response_code(403);exit;}
ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
session_name('OMESGPORTFOLIO');session_set_cookie_params(['lifetime'=>0,'path'=>'/admin/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_start();
if(empty($_SESSION['owner'])||time()-(int)($_SESSION['last']??0)>1800){http_response_code(403);exit;}
session_write_close();pf_media_serve(true);
