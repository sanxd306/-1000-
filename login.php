<?php require 'lib.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=cut($_POST['name']??'',30);$pass=(string)($_POST['pass']??'');
  if(isset($_POST['register'])){
    if(!hash_equals(INVITE_CODE,(string)($_POST['code']??'')))$err='รหัสเชิญไม่ถูกต้อง';
    elseif($name===''||strlen($pass)<6)$err='กรุณาใส่ชื่อ และรหัสผ่านอย่างน้อย 6 ตัว';
    elseif(q('SELECT 1 FROM users WHERE name=?',[$name])->fetch())$err='ชื่อนี้มีคนใช้แล้ว';
    else{q('INSERT INTO users(name,pass) VALUES(?,?)',[$name,password_hash($pass,PASSWORD_DEFAULT)]);}
  }
  if(!$err){
    $u=q('SELECT * FROM users WHERE name=?',[$name])->fetch();
    if($u&&password_verify($pass,$u['pass'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];go('index.php');}
    $err='ชื่อหรือรหัสผ่านไม่ถูกต้อง';
  }
}
top('เข้าสู่ระบบ'); ?>
<h1>เข้าสู่ระบบ</h1>
<p class="err"><?=h($err)?></p>
<form method="post" class="box"><?=csrf()?>
  <input name="name" placeholder="ชื่อ" required maxlength="30">
  <input name="pass" type="password" placeholder="รหัสผ่าน" required>
  <button class="pri">เข้าสู่ระบบ</button>
  <details><summary>เพื่อนใหม่ สมัครสมาชิก</summary>
    <input name="code" placeholder="รหัสเชิญ">
    <button name="register" value="1">สมัคร</button>
  </details>
</form>
<?php bottom();
