<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$errors=[];$values=['title'=>'','slug'=>'','excerpt'=>'','content'=>'','status'=>'draft'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) $errors[]='Invalid token.';
 foreach($values as $k=>$_){$values[$k]=trim_post($k);} if($values['slug']==='') $values['slug']=slugify($values['title']);
 $uploadErr=validate_upload($_FILES['featured_image']??[]); if($uploadErr) $errors[]=$uploadErr;
 if(!$errors){$image=!empty($_FILES['featured_image']['name'])?process_upload($_FILES['featured_image']):null; $st=db()->prepare('INSERT INTO blog_posts(title,slug,excerpt,content,featured_image,status,created_at,updated_at) VALUES(:title,:slug,:excerpt,:content,:featured_image,:status,NOW(),NOW())'); $st->execute([':title'=>$values['title'],':slug'=>$values['slug'],':excerpt'=>$values['excerpt']?:null,':content'=>$values['content'],':featured_image'=>$image,':status'=>$values['status']]); header('Location: /admin/blog/index.php'); exit; }
}
$pageTitle='Create Blog'; require_once __DIR__ . '/../../includes/header.php';
?>
<section class="section"><div class="container card"><h1>Create Blog Post</h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label>Title</label><input data-slug-source data-slug-target="#blogslug" name="title" value="<?= e($values['title']) ?>"></div><div class="form-group"><label>Slug</label><input id="blogslug" data-slug-manual name="slug" value="<?= e($values['slug']) ?>"></div><div class="form-group"><label>Excerpt</label><textarea name="excerpt"><?= e($values['excerpt']) ?></textarea></div><div class="form-group"><label>Content</label><textarea rows="10" name="content"><?= e($values['content']) ?></textarea></div><div class="form-group"><label>Status</label><select name="status"><option value="draft">Draft</option><option value="published">Published</option></select></div><div class="form-group"><label>Featured Image</label><input type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp"></div><button class="btn" type="submit">Save Post</button></form></div></section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
