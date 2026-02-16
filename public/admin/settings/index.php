<?php
require_once __DIR__ . '/../../includes/functions.php'; require_admin();
$settings=get_settings();$errors=[];$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) $errors[]='Invalid token.';
 $address=trim_post('hub_address');$phone=trim_post('phone');$email=trim_post('email');
 if($address===''||$phone===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Please provide valid address, phone and email.';
 if(!$errors){$up=db()->prepare('UPDATE settings SET hub_address=:a,phone=:p,email=:e,updated_at=NOW() WHERE id=1');$up->execute([':a'=>$address,':p'=>$phone,':e'=>$email]);$settings=get_settings();$success='Settings updated.';}
}
$pageTitle='Site Settings'; require_once __DIR__ . '/../../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><a href="/admin/dashboard.php">Dashboard</a><a href="/admin/settings/index.php">Settings</a></aside><main class="admin-main"><h1>Site Settings</h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><?php if($success): ?><div class="flash success"><?= e($success) ?></div><?php endif; ?><form method="post" class="card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label>Address</label><textarea name="hub_address"><?= e($settings['hub_address']) ?></textarea></div><div class="form-group"><label>Phone</label><input name="phone" value="<?= e($settings['phone']) ?>"></div><div class="form-group"><label>Email</label><input name="email" value="<?= e($settings['email']) ?>"></div><button class="btn" type="submit">Save Settings</button></form></main></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
