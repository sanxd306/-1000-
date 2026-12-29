<?php require 'lib.php'; $u=need();
$id=(int)($_GET['id']??0);$album=(int)($_GET['album']??0);
$p=q('SELECT p.*,u.name FROM photos p JOIN users u ON u.id=p.user_id WHERE p.id=?',[$id])->fetch();
if(!$p)go('index.php');
$self="photo.php?id=$id&album=$album";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $do=$_POST['do']??'';$mine=$p['user_id']==$u['id'];
  if($do==='like'){
    if(q('DELETE FROM likes WHERE photo_id=? AND user_id=?',[$id,$u['id']])->rowCount()===0)q('INSERT INTO likes VALUES(?,?)',[$id,$u['id']]);
  }elseif($do==='comment'&&($body=cut($_POST['body']??'',300))!==''){
    $parent=(int)($_POST['parent']??0);
    $ok=q('SELECT id FROM comments WHERE id=? AND photo_id=?',[$parent,$id])->fetchColumn();
    q('INSERT INTO comments(photo_id,user_id,parent_id,body) VALUES(?,?,?,?)',[$id,$u['id'],$ok?:null,$body]);
  }elseif($do==='delcomment'){
    q('DELETE FROM comments WHERE id=? AND user_id=?',[(int)$_POST['cid'],$u['id']]);
  }elseif($do==='edit'&&$mine){
    q('UPDATE photos SET title=?,album_id=? WHERE id=?',[cut($_POST['title']??'',60),(int)$_POST['album'],$id]);
  }elseif($do==='delete'&&$mine){
    q('DELETE FROM photos WHERE id=?',[$id]);@unlink(__DIR__.'/uploads/'.$p['file']);go('index.php');
  }
  go($self);
}
$w=$album?' AND album_id='.$album:'';
$prev=q("SELECT id FROM photos WHERE id>?$w ORDER BY id LIMIT 1",[$id])->fetchColumn();
$next=q("SELECT id FROM photos WHERE id<?$w ORDER BY id DESC LIMIT 1",[$id])->fetchColumn();
$n=q('SELECT COUNT(*) FROM likes WHERE photo_id=?',[$id])->fetchColumn();
$liked=q('SELECT 1 FROM likes WHERE photo_id=? AND user_id=?',[$id,$u['id']])->fetchColumn();
$cm=q('SELECT c.*,u.name,u.avatar FROM comments c JOIN users u ON u.id=c.user_id WHERE photo_id=? ORDER BY c.id',[$id])->fetchAll();
function show($cm,$parent,$u){
  foreach($cm as $c){ if($c['parent_id']!=$parent)continue; ?>
  <div class="cm"><?=avatar($c['avatar'])?> <b><?=h($c['name'])?></b> <?=h($c['body'])?>
    <details><summary>ตอบกลับ</summary><form method="post" class="bar"><?=csrf()?><input type="hidden" name="do" value="comment"><input type="hidden" name="parent" value="<?=$c['id']?>"><input name="body" required maxlength="300"><button>ส่ง</button></form></details>
    <?php if($c['user_id']==$u['id']): ?><form method="post" class="inline"><?=csrf()?><input type="hidden" name="cid" value="<?=$c['id']?>"><button name="do" value="delcomment">ลบ</button></form><?php endif ?>
    <?php show($cm,$c['id'],$u) ?>
  </div>
<?php }}
top($p['title']?:'รูปภาพ'); ?>
<p class="bar">
  <?php if($prev): ?><a class="btn" id="prev" href="photo.php?id=<?=$prev?>&amp;album=<?=$album?>">‹ ก่อนหน้า</a><?php endif ?>
  <?php if($next): ?><a class="btn" id="next" href="photo.php?id=<?=$next?>&amp;album=<?=$album?>">ถัดไป ›</a><?php endif ?>
</p>
<img class="full" id="full" src="uploads/<?=h($p['file'])?>" alt="<?=h($p['title'])?>" title="กดเพื่อดูเต็มจอ">
<h1><?=h($p['title'])?></h1>
<small>โพสต์โดย <?=h($p['name'])?></small>
<div class="bar">
  <form method="post"><?=csrf()?><button name="do" value="like"><?=$liked?'♥':'♡'?> ไลก์ <?=$n?></button></form>
  <a class="btn" href="download.php?id=<?=$id?>">ดาวน์โหลด</a>
  <?php if($p['user_id']==$u['id']): ?><form method="post" onsubmit="return confirm('ลบรูปนี้?')"><?=csrf()?><button name="do" value="delete">ลบรูป</button></form><?php endif ?>
</div>
<?php if($p['user_id']==$u['id']): ?>
<details><summary>แก้ชื่อ / ย้ายอัลบั้ม</summary><form method="post" class="bar"><?=csrf()?>
  <input name="title" value="<?=h($p['title'])?>" maxlength="60">
  <select name="album"><option value="0">ไม่ระบุอัลบั้ม</option><?php foreach(q('SELECT * FROM albums ORDER BY name') as $al): ?><option value="<?=$al['id']?>" <?=$al['id']==$p['album_id']?'selected':''?>><?=h($al['name'])?></option><?php endforeach ?></select>
  <button name="do" value="edit">บันทึก</button>
</form></details>
<?php endif ?>
<h2>คอมเมนต์</h2>
<?php show($cm,null,$u) ?>
<form method="post" class="bar"><?=csrf()?><input type="hidden" name="do" value="comment"><input name="body" placeholder="เขียนคอมเมนต์" required maxlength="300"><button class="pri">ส่ง</button></form>
<script src="viewer.js"></script>
<?php bottom();
