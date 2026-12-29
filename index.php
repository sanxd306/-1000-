<?php require 'lib.php'; need();
$album=(int)($_GET['album']??0);$s=cut($_GET['q']??'',60);
$sql='SELECT p.*,u.name,(SELECT COUNT(*) FROM likes l WHERE l.photo_id=p.id) n FROM photos p JOIN users u ON u.id=p.user_id WHERE 1';
$a=[];
if($album){$sql.=' AND p.album_id=?';$a[]=$album;}
if($s!==''){$sql.=' AND (p.title LIKE ? OR u.name LIKE ?)';$a[]="%$s%";$a[]="%$s%";}
$rows=q($sql.' ORDER BY p.id DESC',$a)->fetchAll();
top('รูปภาพ'); ?>
<div class="tabs">
  <a href="index.php" class="<?=$album?'':'on'?>">ทั้งหมด</a>
  <?php foreach(q('SELECT * FROM albums ORDER BY name') as $al): ?>
  <a href="?album=<?=$al['id']?>" class="<?=$album==$al['id']?'on':''?>"><?=h($al['name'])?></a>
  <?php endforeach ?>
</div>
<form class="bar">
  <input type="hidden" name="album" value="<?=$album?>">
  <input type="search" name="q" value="<?=h($s)?>" placeholder="ค้นหาชื่อภาพหรือคนโพสต์">
  <button>ค้นหา</button>
  <a class="btn" href="download.php?album=<?=$album?>">ดาวน์โหลด ZIP</a>
</form>
<?php if(!$rows): ?><p>ยังไม่มีรูป กดปุ่ม “เพิ่มรูป” ได้เลย</p><?php endif ?>
<div class="grid">
<?php foreach($rows as $p): ?>
  <a href="photo.php?id=<?=$p['id']?>&amp;album=<?=$album?>">
    <img src="uploads/<?=h($p['file'])?>" alt="<?=h($p['title'])?>" loading="lazy">
    <b><?=h($p['title'])?></b>
    <small><?=h($p['name'])?> · ♥ <?=$p['n']?></small>
  </a>
<?php endforeach ?>
</div>
<?php bottom();
