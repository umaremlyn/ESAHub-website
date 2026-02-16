<?php
require_once __DIR__ . '/../includes/functions.php';

$slug = trim((string)($_GET['program'] ?? $_POST['program_slug'] ?? ''));
$stmt = db()->prepare("SELECT id,title,slug FROM programs WHERE slug=:slug AND status='published' LIMIT 1");
$stmt->execute([':slug' => $slug]);
$program = $stmt->fetch();
if (!$program) { http_response_code(404); exit('Program not found.'); }

$errors = [];
$values = ['full_name'=>'','phone'=>'','email'=>'','preferred_mode'=>'','message'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $k => $_) { $values[$k] = trim_post($k); }
    $honeypot = trim_post('company');

    if (!validate_csrf($_POST['csrf_token'] ?? null)) $errors[] = 'Invalid request token.';
    if ($honeypot !== '') $errors[] = 'Spam submission blocked.';
    if ($values['full_name'] === '') $errors[] = 'Full name is required.';
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $values['phone'])) $errors[] = 'Enter a valid phone number.';
    if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!in_array($values['preferred_mode'], ['online','physical','both'], true)) $errors[] = 'Preferred mode is required.';

    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (lead_rate_limited((int)$program['id'], $ip)) $errors[] = 'Too many submissions from your IP for this program. Try again in 1 hour.';

    if (!$errors) {
        $sql = 'INSERT INTO leads(program_id,full_name,phone,email,preferred_mode,message,created_at,ip_address,user_agent) VALUES(:program_id,:full_name,:phone,:email,:preferred_mode,:message,NOW(),:ip,:ua)';
        $insert = db()->prepare($sql);
        $insert->execute([
            ':program_id' => $program['id'],
            ':full_name' => $values['full_name'],
            ':phone' => $values['phone'],
            ':email' => $values['email'] ?: null,
            ':preferred_mode' => $values['preferred_mode'],
            ':message' => $values['message'] ?: null,
            ':ip' => $ip,
            ':ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 1000),
        ]);

        $leadId = (int) db()->lastInsertId();
        $token = bin2hex(random_bytes(16));
        $_SESSION['thanks_tokens'][$token] = ['lead_id' => $leadId, 'program_slug' => $program['slug'], 'created_at' => time()];
        header('Location: /programs/thanks.php?token=' . urlencode($token));
        exit;
    }
}

$pageTitle = 'Enrollment Interest | ' . $program['title'];
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/navbar.php';
?>
<section class="section"><div class="container"><h1>Enrollment Interest: <?= e($program['title']) ?></h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="program_slug" value="<?= e($program['slug']) ?>"><input type="text" name="company" style="display:none" tabindex="-1" autocomplete="off"><div class="form-group"><label>Full Name *</label><input required name="full_name" value="<?= e($values['full_name']) ?>"></div><div class="form-group"><label>Phone *</label><input required name="phone" pattern="[0-9+\-\s]{7,20}" value="<?= e($values['phone']) ?>"></div><div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($values['email']) ?>"></div><div class="form-group"><label>Preferred Mode *</label><select name="preferred_mode" required><option value="">Select mode</option><option value="online" <?= $values['preferred_mode']==='online'?'selected':'' ?>>Online</option><option value="physical" <?= $values['preferred_mode']==='physical'?'selected':'' ?>>Physical</option><option value="both" <?= $values['preferred_mode']==='both'?'selected':'' ?>>Both</option></select></div><div class="form-group"><label>Message</label><textarea name="message"><?= e($values['message']) ?></textarea></div><button class="btn" type="submit">Submit Interest</button></form></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
