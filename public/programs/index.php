<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Programs | ESAHub Africa';
$category = trim((string)($_GET['category'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));
$params = [];
$sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM programs p JOIN categories c ON c.id=p.category_id WHERE p.status='published'";
if ($category !== '') { $sql .= ' AND c.slug=:category'; $params[':category'] = $category; }
if ($search !== '') { $sql .= ' AND (p.title LIKE :q OR p.summary LIKE :q OR p.description LIKE :q)'; $params[':q'] = "%$search%"; }
$sql .= ' ORDER BY p.created_at DESC';
$stmt = db()->prepare($sql); $stmt->execute($params); $programs = $stmt->fetchAll();
$categories = db()->query('SELECT name,slug FROM categories ORDER BY name')->fetchAll();
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container"><h1>Programs</h1><form method="get" class="card" style="margin-bottom:18px"><div class="card-grid"><div><label>Category</label><select name="category"><option value="">All categories</option><?php foreach($categories as $cat): ?><option value="<?= e($cat['slug']) ?>" <?= $category===$cat['slug']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></div><div><label>Search</label><input type="text" name="q" value="<?= e($search) ?>" placeholder="Search programs..."></div></div><button class="btn" type="submit">Filter</button></form><div class="card-grid"><?php foreach($programs as $program): ?><article class="card"><h3><a href="/programs/view.php?slug=<?= e($program['slug']) ?>"><?= e($program['title']) ?></a></h3><p><?= e($program['summary']) ?></p><p><span class="badge"><?= e(ucfirst($program['delivery_mode'])) ?></span> <?= e($program['duration'] ?: '') ?></p><p><strong><?= e($program['price_label'] ?: 'Contact for details') ?></strong></p></article><?php endforeach; ?></div></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
