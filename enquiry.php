<?php
// Hostinger PHP 8.1+. Never expose a read endpoint or put leads in the web root.
declare(strict_types=1);
ini_set('display_errors','0');
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
header('Content-Type: application/json');
header('Cache-Control: no-store');
function finish(int $code): never {
    http_response_code($code);
    echo json_encode(['ok'=>$code===201]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') finish(405);
if (($_SERVER['HTTP_X_AURUM'] ?? '') !== 'viewing' ||
    ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') !== 'same-origin') finish(403);
if (($_SERVER['CONTENT_LENGTH'] ?? 0)>4096) finish(413);
function field(string $key): string {
    $v=$_POST[$key] ?? '';
    if(!is_string($v) || strlen($v)>200 || preg_match('/[[:cntrl:]]/',$v)) finish(422);
    return trim($v);
}
$name=field('name'); $phone=field('phone'); $type=field('type'); $time=field('time');
if($name==='' || field('company')!=='' || field('consent')!=='yes' ||
   !preg_match('/^[+]?[0-9 ()-]{7,26}$/D',$phone) ||
   !preg_match('/^[0-9]{7,15}$/D',preg_replace('/[^0-9]/','',$phone)) ||
   !in_array($type,['A','B','C'],true) ||
   !in_array($time,['weekday-am','weekday-pm','weekend-am','weekend-pm'],true)) finish(422);
umask(0077);
$root=realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
if(!$root || $root==='/') finish(503);
// Subdomains may live inside another site's public_html.
$base=preg_replace('~/public_html(?:/.*)?$~','',$root);
$dir=getenv('AURUM_PRIVATE_DIR') ?: ($base!==$root ? $base : dirname($root)).'/.aurum-leads';
if(!is_dir($dir) && !@mkdir($dir,0700,true) && !is_dir($dir)) finish(503);
$dir=realpath($dir);
if(!$dir || str_starts_with($dir.'/',$root.'/') || (fileperms($dir)&0077)) finish(503);
if (preg_match('~/public_html(?:/|$)~',$dir)) finish(503);
if (!is_file($dir.'/.htaccess') && !file_put_contents($dir.'/.htaccess',"Require all denied\n")) finish(503);
$bucket=hash('sha256',($_SERVER['REMOTE_ADDR'] ?? '').gmdate('YmdH'));
$log=@fopen($dir.'/requests.ndjson','a+b');
if(!$log || !flock($log,LOCK_EX)) finish(503);
fseek($log,max(0,fstat($log)['size']-131072));
if(substr_count(stream_get_contents($log),$bucket)>=8) finish(429);
$entry=json_encode(['created'=>gmdate('c'),'name'=>$name,'phone'=>$phone,'type'=>$type,
    'time'=>$time,'consent'=>true,'bucket'=>$bucket],JSON_THROW_ON_ERROR)."\n";
if(fwrite($log,$entry)!==strlen($entry) || !fflush($log)) finish(503);
fclose($log);
finish(201);
