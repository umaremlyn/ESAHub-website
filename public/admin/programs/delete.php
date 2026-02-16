<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$id=(int)($_GET['id']??$_POST['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) exit('Invalid token');
 $del=db()->prepare('DELETE FROM programs WHERE id=:id');$del->execute([':id'=>$id]);
 header('Location: /admin/programs/index.php'); exit;
}
$pageTitle='Delete Program'; require_once __DIR__ . '/../../includes/header.php';
?>
<section class="section"><div class="container card"><h1>Delete Program</h1><p>Are you sure you want to delete this program?</p><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn" type="submit">Yes, Delete</button></form></div></section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
