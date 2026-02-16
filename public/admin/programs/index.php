<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$programs = db()->query('SELECT p.id,p.title,p.slug,p.status,c.name category_name,p.updated_at FROM programs p JOIN categories c ON c.id=p.category_id ORDER BY p.updated_at DESC')->fetchAll();
$pageTitle = 'Manage Programs';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><a href="/admin/dashboard.php">Dashboard</a><a href="/admin/programs/index.php">Programs</a><a href="/admin/blog/index.php">Blog</a><a href="/admin/settings/index.php">Settings</a><a href="/admin/logout.php">Logout</a></aside><main class="admin-main"><h1>Programs</h1><p><a class="btn" href="/admin/programs/create.php">Add Program</a></p><div class="table-wrap"><table class="table"><tr><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr><?php foreach($programs as $p): ?><tr><td><?= e($p['title']) ?></td><td><?= e($p['category_name']) ?></td><td><?= e($p['status']) ?></td><td><a href="/admin/programs/edit.php?id=<?= (int)$p['id'] ?>">Edit</a> | <a href="/admin/programs/delete.php?id=<?= (int)$p['id'] ?>">Delete</a></td></tr><?php endforeach; ?></table></div></main></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
