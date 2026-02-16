<?php
require_once __DIR__ . '/../../includes/functions.php'; require_admin();
$id=(int)($_GET['id']??$_POST['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) exit('Invalid token');
 $del=db()->prepare('DELETE FROM blog_posts WHERE id=:id');$del->execute([':id'=>$id]); header('Location: /admin/blog/index.php'); exit;
}
$pageTitle='Delete Blog'; require_once __DIR__ . '/../../includes/header.php';
?>
<section class="section"><div class="container card"><h1>Delete Blog Post</h1><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn" type="submit">Confirm Delete</button></form></div></section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
