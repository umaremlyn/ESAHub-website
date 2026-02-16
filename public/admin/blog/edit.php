<?php
require_once __DIR__ . '/../../includes/functions.php'; require_admin();
$id=(int)($_GET['id']??$_POST['id']??0);$st=db()->prepare('SELECT * FROM blog_posts WHERE id=:id');$st->execute([':id'=>$id]);$post=$st->fetch(); if(!$post){exit('Post not found');}
$errors=[];$values=$post;
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) $errors[]='Invalid token.';
 foreach(['title','slug','excerpt','content','status'] as $k){$values[$k]=trim_post($k);} if($values['slug']==='')$values['slug']=slugify($values['title']);
 $uploadErr=validate_upload($_FILES['featured_image']??[]); if($uploadErr) $errors[]=$uploadErr;
 if(!$errors){$image=$post['featured_image']; if(!empty($_FILES['featured_image']['name'])) $image=process_upload($_FILES['featured_image'])?:$image; $up=db()->prepare('UPDATE blog_posts SET title=:title,slug=:slug,excerpt=:excerpt,content=:content,featured_image=:featured_image,status=:status,updated_at=NOW() WHERE id=:id');$up->execute([':title'=>$values['title'],':slug'=>$values['slug'],':excerpt'=>$values['excerpt']?:null,':content'=>$values['content'],':featured_image'=>$image,':status'=>$values['status'],':id'=>$id]); header('Location: /admin/blog/index.php'); exit; }
}
$pageTitle='Edit Blog'; require_once __DIR__ . '/../../includes/header.php';
?>
<section class="section"><div class="container card"><h1>Edit Blog Post</h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>"><div class="form-group"><label>Title</label><input name="title" value="<?= e($values['title']) ?>"></div><div class="form-group"><label>Slug</label><input name="slug" value="<?= e($values['slug']) ?>"></div><div class="form-group"><label>Excerpt</label><textarea name="excerpt"><?= e($values['excerpt']) ?></textarea></div><div class="form-group"><label>Content</label><textarea rows="10" name="content"><?= e($values['content']) ?></textarea></div><div class="form-group"><label>Status</label><select name="status"><option value="draft" <?= $values['status']==='draft'?'selected':'' ?>>Draft</option><option value="published" <?= $values['status']==='published'?'selected':'' ?>>Published</option></select></div><div class="form-group"><label>Featured Image</label><input type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp"></div><button class="btn" type="submit">Update Post</button></form></div></section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
