<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'ESAHub Africa | Empowering Growth';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$categories = db()->query('SELECT id, name, slug FROM categories ORDER BY name ASC LIMIT 4')->fetchAll();
$programs = db()->query("SELECT p.title,p.slug,p.summary,p.delivery_mode,p.duration,p.price_label,c.name category_name FROM programs p JOIN categories c ON c.id=p.category_id WHERE p.status='published' ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$posts = db()->query("SELECT title,slug,excerpt,created_at FROM blog_posts WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetchAll();
$settings = get_settings();
?>
<section class="hero"><div class="container"><h1>Empowering communities through practical education and innovation.</h1><p>ESAHub Africa supports youth, women, and families with career, business, and digital skills programs.</p><a class="btn" href="/programs/index.php">Explore Programs</a></div></section>
<section class="section"><div class="container"><div class="section-title"><h2>Program Categories</h2></div><div class="card-grid"><?php foreach($categories as $category): ?><a class="card" href="/programs/index.php?category=<?= e($category['slug']) ?>"><h3><?= e($category['name']) ?></h3></a><?php endforeach; ?></div></div></section>
<section class="section"><div class="container"><div class="section-title"><h2>Featured Programs</h2></div><div class="card-grid"><?php foreach($programs as $program): ?><article class="card"><span class="badge"><?= e(ucfirst($program['delivery_mode'])) ?></span><h3><a href="/programs/view.php?slug=<?= e($program['slug']) ?>"><?= e($program['title']) ?></a></h3><p><?= e($program['summary']) ?></p><p><strong><?= e($program['duration'] ?: 'Flexible duration') ?></strong> • <?= e($program['price_label'] ?: 'Contact for fee') ?></p></article><?php endforeach; ?></div></div></section>
<section class="section"><div class="container"><div class="section-title"><h2>Latest Blog</h2></div><div class="card-grid"><?php foreach($posts as $post): ?><article class="card"><h3><a href="/blog/view.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3><p><?= e($post['excerpt'] ?: 'Read latest updates from ESAHub Africa.') ?></p></article><?php endforeach; ?></div></div></section>
<section class="section"><div class="container card"><h2>Contact Us</h2><p><?= e($settings['hub_address']) ?></p><p><a href="tel:<?= e($settings['phone']) ?>"><?= e($settings['phone']) ?></a> • <a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></p></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
