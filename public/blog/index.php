<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Blog | ESAHub Africa';
$posts = db()->query("SELECT title,slug,excerpt,featured_image,created_at FROM blog_posts WHERE status='published' ORDER BY created_at DESC")->fetchAll();
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container"><h1>Blog</h1><div class="card-grid"><?php foreach($posts as $post): ?><article class="card"><?php if($post['featured_image']): ?><img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%;border-radius:8px"><?php endif; ?><h3><a href="/blog/view.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3><p><?= e($post['excerpt'] ?: 'Read this post from ESAHub Africa') ?></p></article><?php endforeach; ?></div></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
