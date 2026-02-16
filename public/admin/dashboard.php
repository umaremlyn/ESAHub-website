<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$programCount = (int) db()->query('SELECT COUNT(*) FROM programs')->fetchColumn();
$blogCount = (int) db()->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();
$leadCount = (int) db()->query('SELECT COUNT(*) FROM leads')->fetchColumn();
$leads = db()->query('SELECT l.full_name,l.phone,l.preferred_mode,l.created_at,p.title program_title FROM leads l JOIN programs p ON p.id=l.program_id ORDER BY l.created_at DESC LIMIT 10')->fetchAll();
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><a href="/admin/dashboard.php">Dashboard</a><a href="/admin/programs/index.php">Programs</a><a href="/admin/blog/index.php">Blog</a><a href="/admin/settings/index.php">Settings</a><a href="/admin/logout.php">Logout</a></aside><main class="admin-main"><h1>Dashboard</h1><div class="card-grid"><div class="card"><h3><?= $programCount ?></h3><p>Total Programs</p></div><div class="card"><h3><?= $blogCount ?></h3><p>Total Blog Posts</p></div><div class="card"><h3><?= $leadCount ?></h3><p>Total Leads</p></div></div><h2>Latest Leads</h2><div class="table-wrap"><table class="table"><tr><th>Name</th><th>Program</th><th>Phone</th><th>Mode</th><th>Date</th></tr><?php foreach($leads as $lead): ?><tr><td><?= e($lead['full_name']) ?></td><td><?= e($lead['program_title']) ?></td><td><?= e($lead['phone']) ?></td><td><?= e($lead['preferred_mode']) ?></td><td><?= e($lead['created_at']) ?></td></tr><?php endforeach; ?></table></div></main></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
