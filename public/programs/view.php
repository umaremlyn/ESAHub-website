<?php
require_once __DIR__ . '/../includes/functions.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare("SELECT p.*, c.name AS category_name FROM programs p JOIN categories c ON c.id=p.category_id WHERE p.slug=:slug AND p.status='published' LIMIT 1");
$stmt->execute([':slug' => $slug]);
$program = $stmt->fetch();
if (!$program) { http_response_code(404); exit('Program not found.'); }
$pageTitle = $program['title'] . ' | Programs';
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container card"><p class="badge"><?= e($program['category_name']) ?></p><h1><?= e($program['title']) ?></h1><?php if($program['featured_image']): ?><img src="<?= e($program['featured_image']) ?>" alt="<?= e($program['title']) ?>" style="max-width:100%;border-radius:10px"><?php endif; ?><p><?= nl2br(e($program['description'])) ?></p><p><strong>Mode:</strong> <?= e(ucfirst($program['delivery_mode'])) ?></p><p><strong>Duration:</strong> <?= e($program['duration'] ?: 'Flexible') ?></p><p><strong>Price:</strong> <?= e($program['price_label'] ?: 'Contact us') ?></p><a class="btn" href="/programs/interest.php?program=<?= e($program['slug']) ?>">Continue to Enrollment</a></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
