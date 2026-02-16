<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact | ESAHub Africa';
$settings = get_settings();
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="section"><div class="container"><h1>Contact ESAHub Africa</h1><p><strong>Address:</strong> <?= e($settings['hub_address']) ?></p><p><strong>Phone:</strong> <a href="tel:<?= e($settings['phone']) ?>"><?= e($settings['phone']) ?></a></p><p><strong>Email:</strong> <a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></p></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
