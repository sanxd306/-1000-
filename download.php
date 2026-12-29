<?php require 'lib.php'; need();
function nice($p){return (preg_replace('/[\\\\\/:*?"<>|\x00-\x1f]/u','_',$p['title'])?:'photo').'_'.$p['id'].'.'.pathinfo($p['file'],PATHINFO_EXTENSION);}
function send($path,$name){
  header('Content-Type: application/octet-stream');
  header("Content-Disposition: attachment; filename*=UTF-8''".rawurlencode($name));
  header('Content-Length: '.filesize($path));
  readfile($path);
}
if(isset($_GET['id'])){
  $p=q('SELECT * FROM photos WHERE id=?',[(int)$_GET['id']])->fetch();
  if(!$p)go('index.php');
  send(__DIR__.'/uploads/'.$p['file'],nice($p));exit;
}
$album=(int)($_GET['album']??0);
$rows=q('SELECT * FROM photos'.($album?' WHERE album_id='.$album:''))->fetchAll();
if(!$rows)go('index.php');
if(!class_exists('ZipArchive'))exit('โฮสต์นี้ไม่รองรับ ZIP');
$tmp=tempnam(sys_get_temp_dir(),'zip');
$z=new ZipArchive;$z->open($tmp,ZipArchive::OVERWRITE);
foreach($rows as $p)$z->addFile(__DIR__.'/uploads/'.$p['file'],nice($p));
$z->close();
send($tmp,'album.zip');unlink($tmp);
