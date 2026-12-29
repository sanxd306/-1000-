<?php require 'lib.php'; $u=need();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['logout'])){session_destroy();go('login.php');}
  $name=cut($_POST['name']??'',30);
  if($name===''||q('SELECT 1 FROM users WHERE name=? AND id<>?',[$name,$u['id']])->fetch())$err='ใช้ชื่อนี้ไม่ได้';
  else{
    $f=save_image($_FILES['avatar']['tmp_name']??'');
    if($f&&$u['avatar'])@unlink(__DIR__.'/uploads/'.$u['avatar']);
    q('UPDATE users SET name=?,avatar=? WHERE id=?',[$name,$f?:$u['avatar'],$u['id']]);go('profile.php');
  }
}
top('โปรไฟล์'); ?>
<h1>โปรไฟล์</h1>
<p class="err"><?=h($err)?></p>
<form method="post" enctype="multipart/form-data" class="box"><?=csrf()?>
  <?=avatar($u['avatar'])?>
  <label>เปลี่ยนรูปโปรไฟล์ <input type="file" name="avatar" accept="image/*"></label>
  <input name="name" value="<?=h($u['name'])?>" required maxlength="30">
  <button class="pri">บันทึก</button>
  <button name="logout" value="1">ออกจากระบบ</button>
</form>
<?php bottom();
