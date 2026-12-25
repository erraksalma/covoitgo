<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function app_url(string $path=''):string
{
    $script= str_replace('\\','/',$_SERVER['SCRIPT_NAME']??'/');
    $base=dirname($script);
    if(preg_match('~/(pages|traitements)$~',$base)) $base=dirname($base);
    if($base==='/'||$base==='.') $base='';
    return rtrim($base,'/').'/'.ltrim($path,'/');
}
function go(string $url):never{header('Location: '.(str_starts_with($url,'/')?app_url($url):$url));exit;}
function login_required():void{if(empty($_SESSION['user_id']))go('/pages/login.php');}
function notice(string $s):void{$_SESSION['notice']=$s;}
function show_notice():void{if(isset($_SESSION['notice'])){echo '<p class="mb-5 rounded-xl bg-emerald-50 p-3 text-emerald-800">'.e($_SESSION['notice']).'</p>';unset($_SESSION['notice']);}}
function csrf_token():string
{
    if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field():string{return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">';}
function require_post():void
{
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'){http_response_code(405);exit('Méthode non autorisée.');}
    if(!isset($_POST['csrf_token'])||!hash_equals($_SESSION['csrf_token']??'',(string)$_POST['csrf_token'])){
        http_response_code(400);exit('Formulaire expiré. Rechargez la page.');
    }
}
