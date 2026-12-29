<?php require 'lib.php'; $u=need();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=cut($_POST['title']??'',60);$album=(int)($_POST['album']??0);
  $files=$_FILES['photos']['tmp_name']??[];$bad=0;
  foreach($files as $i=>$tmp){
    $f=save_image($tmp);
    if(!$f){$bad++;continue;}
    $t=($title!==''&&count($files)>1)?$title.' '.($i+1):$title;
    q('INSERT INTO photos(user_id,album_id,title,file) VALUES(?,?,?,?)',[$u['id'],$album,$t,$f]);
  }
  if(!$bad)go('index.php?album='.$album);
  $err="อัปโหลดไม่สำเร็จ $bad ไฟล์ (รองรับ JPG PNG GIF WEBP และขนาดต้องไม่เกินที่โฮสต์กำหนด)";
}
top('เพิ่มรูป'); ?>
<h1>เพิ่มรูป</h1>
<p class="err"><?=h($err)?></p>
<form method="post" enctype="multipart/form-data" class="box"><?=csrf()?>
  <label class="pick">แตะเพื่อเลือกรูป (เลือกได้หลายรูป)<input type="file" name="photos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required></label>
  <input name="title" placeholder="ชื่อภาพ (ไม่ใส่ก็ได้)" maxlength="60">
  <select name="album"><option value="0">ไม่ระบุอัลบั้ม</option>
  <?php foreach(q('SELECT * FROM albums ORDER BY name') as $al): ?><option value="<?=$al['id']?>"><?=h($al['name'])?></option><?php endforeach ?>
  </select>
  <button class="pri big">อัปโหลด</button>
</form>
<?php bottom();
