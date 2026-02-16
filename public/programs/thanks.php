<?php
require_once __DIR__ . '/../includes/functions.php';
$token = trim((string)($_GET['token'] ?? ''));
$data = $_SESSION['thanks_tokens'][$token] ?? null;
if (!$data || (time() - (int)$data['created_at']) > 1800) {
    http_response_code(403);
    exit('Invalid or expired thank-you link.');
}
unset($_SESSION['thanks_tokens'][$token]);

$leadStmt = db()->prepare('SELECT * FROM leads WHERE id=:id LIMIT 1');
$leadStmt->execute([':id' => $data['lead_id']]);
$lead = $leadStmt->fetch();
$programStmt = db()->prepare('SELECT title FROM programs WHERE slug=:slug LIMIT 1');
$programStmt->execute([':slug' => $data['program_slug']]);
$program = $programStmt->fetch();
if (!$lead || !$program) { exit('Unable to load your details.'); }

$whatsappUrl = build_whatsapp_message($lead, $program);
$pageTitle = 'Thank You | ESAHub Africa';
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container card"><h1>Thank You, <?= e($lead['full_name']) ?>!</h1><p>Your interest has been received successfully.</p><a class="btn" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Open WhatsApp</a></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
