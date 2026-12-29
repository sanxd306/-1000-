<?php
require __DIR__.'/config.php';
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
$db = new PDO('sqlite:'.__DIR__.'/data/album.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys=ON');
$db->exec('CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,name TEXT UNIQUE,pass TEXT,avatar TEXT);
CREATE TABLE IF NOT EXISTS albums(id INTEGER PRIMARY KEY,name TEXT UNIQUE);
CREATE TABLE IF NOT EXISTS photos(id INTEGER PRIMARY KEY,user_id INTEGER,album_id INTEGER,title TEXT,file TEXT,created TEXT DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS likes(photo_id INTEGER REFERENCES photos(id) ON DELETE CASCADE,user_id INTEGER,PRIMARY KEY(photo_id,user_id));
CREATE TABLE IF NOT EXISTS comments(id INTEGER PRIMARY KEY,photo_id INTEGER REFERENCES photos(id) ON DELETE CASCADE,user_id INTEGER,parent_id INTEGER REFERENCES comments(id) ON DELETE CASCADE,body TEXT)');

function q($sql,$a=[]){global $db;$s=$db->prepare($sql);$s->execute($a);return $s;}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function cut($v,$n){return preg_match('/^.{0,'.$n.'}/us',trim((string)$v),$m)?$m[0]:'';}
function go($u){header('Location: '.$u);exit;}
function me(){return empty($_SESSION['uid'])?null:q('SELECT * FROM users WHERE id=?',[$_SESSION['uid']])->fetch();}
function need(){$u=me();if(!$u)go('login.php');return $u;}
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16));
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))){
  http_response_code(400);exit('ส่งข้อมูลไม่สำเร็จ (ไฟล์อาจใหญ่เกินที่โฮสต์รับ) กรุณาย้อนกลับแล้วลองใหม่');
}
// บันทึกรูปต้นฉบับ ไม่ย่อ ไม่บีบอัด
function save_image($tmp){
  $types=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_GIF=>'gif',IMAGETYPE_WEBP=>'webp'];
  if(!is_uploaded_file($tmp))return null;
  $i=@getimagesize($tmp);
  if(!$i||!isset($types[$i[2]]))return null;
  $f=bin2hex(random_bytes(12)).'.'.$types[$i[2]];
  return move_uploaded_file($tmp,__DIR__.'/uploads/'.$f)?$f:null;
}
function avatar($f){return $f?'<img class="av" src="uploads/'.h($f).'" alt="">':'<span class="av"></span>';}
function top($title){$u=me();?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=h($title)?> - <?=h(SITE_NAME)?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <a class="logo" href="index.php"><?=h(SITE_NAME)?></a>
  <?php if($u): ?>
  <nav><a href="index.php">รูปภาพ</a><a href="albums.php">อัลบั้ม</a><a href="profile.php"><?=avatar($u['avatar'])?> <?=h($u['name'])?></a></nav>
  <?php endif ?>
</header>
<main>
<?php }
function bottom(){?>
</main>
<?php if(me()): ?><a class="add" href="upload.php">+ เพิ่มรูป</a><?php endif ?>
</body>
</html>
<?php }
