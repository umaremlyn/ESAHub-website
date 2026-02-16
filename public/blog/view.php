<?php
require_once __DIR__ . '/../includes/functions.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare("SELECT * FROM blog_posts WHERE slug=:slug AND status='published' LIMIT 1");
$stmt->execute([':slug' => $slug]);
$post = $stmt->fetch();
if (!$post) { http_response_code(404); exit('Post not found.'); }
$pageTitle = $post['title'] . ' | ESAHub Blog';
$pageDescription = $post['excerpt'] ?: mb_substr(strip_tags($post['content']), 0, 160);
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container card"><h1><?= e($post['title']) ?></h1><?php if($post['featured_image']): ?><img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%;border-radius:8px"><?php endif; ?><p><?= nl2br(e($post['content'])) ?></p></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
