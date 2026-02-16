<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    return trim($text, '-');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function get_settings(): array
{
    $stmt = db()->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
    $settings = $stmt->fetch();

    return $settings ?: [
        'hub_address' => '1st floor of Risk Mitigation and Engineering Plaza opp zone 1 police station Buk Road Kano.',
        'phone' => '+2347013596333',
        'email' => 'esahubafrica@gmail.com',
    ];
}

function validate_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return 'Upload failed. Please try again.';
    }

    if (($file['size'] ?? 0) > (2 * 1024 * 1024)) {
        return 'Image must be 2MB or less.';
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        return 'Only JPG, PNG, and WEBP images are allowed.';
    }

    return null;
}

function process_upload(array $file): ?string
{
    $error = validate_upload($file);
    if ($error !== null) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $ext = $extMap[$mime] ?? 'jpg';

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = uniqid('img_', true) . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return null;
    }

    return UPLOAD_WEB_PATH . $filename;
}

function trim_post(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

function lead_rate_limited(int $programId, string $ipAddress): bool
{
    $sql = 'SELECT COUNT(*) FROM leads WHERE program_id = :program_id AND ip_address = :ip AND created_at >= (NOW() - INTERVAL 1 HOUR)';
    $stmt = db()->prepare($sql);
    $stmt->execute([':program_id' => $programId, ':ip' => $ipAddress]);
    return (int) $stmt->fetchColumn() >= 3;
}

function build_whatsapp_message(array $lead, array $program): string
{
    $msg = sprintf(
        "Hello ESAHub, my name is %s. I'm interested in %s. Preferred mode: %s. My phone: %s.",
        $lead['full_name'],
        $program['title'],
        $lead['preferred_mode'],
        $lead['phone']
    );

    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($msg);
}
