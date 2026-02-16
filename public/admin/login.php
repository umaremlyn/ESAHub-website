<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin_logged_in()) { header('Location: /admin/dashboard.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request token.';
    } else {
        $username = trim_post('username');
        $password = trim_post('password');
        $stmt = db()->prepare('SELECT * FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: /admin/dashboard.php');
            exit;
        }
        $errors[] = 'Invalid credentials.';
    }
}
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section"><div class="container" style="max-width:460px"><h1>Admin Login</h1><?php if($errors): ?><div class="flash error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label>Username</label><input name="username" required></div><div class="form-group"><label>Password</label><input type="password" name="password" required></div><button class="btn" type="submit">Login</button></form></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
