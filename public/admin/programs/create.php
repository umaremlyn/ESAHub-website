<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$cats = db()->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$errors=[]; $values=['category_id'=>'','title'=>'','slug'=>'','summary'=>'','description'=>'','delivery_mode'=>'online','duration'=>'','price_label'=>'','whatsapp_prefill'=>'Hello ESAHub… I want to enroll for {PROGRAM}','status'=>'draft'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null)) $errors[]='Invalid token.';
 foreach($values as $k=>$_){$values[$k]=trim_post($k);} if($values['slug']==='') $values['slug']=slugify($values['title']);
 if($values['title']===''||$values['slug']==='') $errors[]='Title and slug required.';
 if(!in_array($values['delivery_mode'],['online','physical','both'],true)) $errors[]='Invalid mode.';
 if(!in_array($values['status'],['draft','published'],true)) $errors[]='Invalid status.';
 $uploadErr=validate_upload($_FILES['featured_image']??[]); if($uploadErr) $errors[]=$uploadErr;
 if(!$errors){
  $image = !empty($_FILES['featured_image']['name']) ? process_upload($_FILES['featured_image']) : null;
  $sql='INSERT INTO programs(category_id,title,slug,summary,description,delivery_mode,duration,price_label,featured_image,whatsapp_prefill,status,created_at,updated_at) VALUES(:category_id,:title,:slug,:summary,:description,:delivery_mode,:duration,:price_label,:featured_image,:whatsapp_prefill,:status,NOW(),NOW())';
  $st=db()->prepare($sql);$st->execute([':category_id'=>$values['category_id']?:null,':title'=>$values['title'],':slug'=>$values['slug'],':summary'=>$values['summary'],':description'=>$values['description'],':delivery_mode'=>$values['delivery_mode'],':duration'=>$values['duration']?:null,':price_label'=>$values['price_label']?:null,':featured_image'=>$image,':whatsapp_prefill'=>$values['whatsapp_prefill'],':status'=>$values['status']]);
  header('Location: /admin/programs/index.php'); exit;
 }
}
$pageTitle='Create Program'; require_once __DIR__ . '/../../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><a href="/admin/dashboard.php">Dashboard</a><a href="/admin/programs/index.php">Programs</a></aside><main class="admin-main"><h1>Create Program</h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data" class="card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label>Category</label><select name="category_id" required><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)$values['category_id']===(string)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div><div class="form-group"><label>Title</label><input data-slug-source data-slug-target="#slug" name="title" value="<?= e($values['title']) ?>" required></div><div class="form-group"><label>Slug</label><input id="slug" data-slug-manual name="slug" value="<?= e($values['slug']) ?>" required></div><div class="form-group"><label>Summary</label><textarea name="summary"><?= e($values['summary']) ?></textarea></div><div class="form-group"><label>Description</label><textarea name="description" rows="8"><?= e($values['description']) ?></textarea></div><div class="card-grid"><div class="form-group"><label>Delivery Mode</label><select name="delivery_mode"><option value="online">Online</option><option value="physical">Physical</option><option value="both">Both</option></select></div><div class="form-group"><label>Duration</label><input name="duration" value="<?= e($values['duration']) ?>"></div><div class="form-group"><label>Price Label</label><input name="price_label" value="<?= e($values['price_label']) ?>"></div><div class="form-group"><label>Status</label><select name="status"><option value="draft">Draft</option><option value="published">Published</option></select></div></div><div class="form-group"><label>WhatsApp Prefill</label><textarea name="whatsapp_prefill"><?= e($values['whatsapp_prefill']) ?></textarea></div><div class="form-group"><label>Featured Image</label><input type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp"></div><button class="btn" type="submit">Save Program</button></form></main></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
