<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$posts=db()->query('SELECT id,title,slug,status,updated_at FROM blog_posts ORDER BY updated_at DESC')->fetchAll();
$pageTitle='Manage Blog'; require_once __DIR__ . '/../../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><a href="/admin/dashboard.php">Dashboard</a><a href="/admin/blog/index.php">Blog</a></aside><main class="admin-main"><h1>Blog Posts</h1><p><a class="btn" href="/admin/blog/create.php">Add Post</a></p><div class="table-wrap"><table class="table"><tr><th>Title</th><th>Status</th><th>Actions</th></tr><?php foreach($posts as $p): ?><tr><td><?= e($p['title']) ?></td><td><?= e($p['status']) ?></td><td><a href="/admin/blog/edit.php?id=<?= (int)$p['id'] ?>">Edit</a> | <a href="/admin/blog/delete.php?id=<?= (int)$p['id'] ?>">Delete</a></td></tr><?php endforeach; ?></table></div></main></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
