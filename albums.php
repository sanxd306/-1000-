<?php require 'lib.php'; need();
if($_SERVER['REQUEST_METHOD']==='POST'&&($name=cut($_POST['name']??'',30))!==''){
  q('INSERT OR IGNORE INTO albums(name) VALUES(?)',[$name]);go('albums.php');
}
top('อัลบั้ม'); ?>
<h1>อัลบั้ม</h1>
<form method="post" class="bar"><?=csrf()?><input name="name" placeholder="ชื่ออัลบั้มใหม่" required maxlength="30"><button class="pri">สร้างอัลบั้ม</button></form>
<div class="grid">
<?php foreach(q('SELECT a.*,COUNT(p.id) n,MAX(p.file) cover FROM albums a LEFT JOIN photos p ON p.album_id=a.id GROUP BY a.id ORDER BY a.name') as $a): ?>
  <a href="index.php?album=<?=$a['id']?>">
    <?php if($a['cover']): ?><img src="uploads/<?=h($a['cover'])?>" alt=""><?php endif ?>
    <b><?=h($a['name'])?></b><small><?=$a['n']?> รูป</small>
  </a>
<?php endforeach ?>
</div>
<?php bottom();
