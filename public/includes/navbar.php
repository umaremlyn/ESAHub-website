<?php $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH); ?>
<nav class="site-nav">
    <div class="container nav-wrap">
        <a class="brand" href="/">ESAHub Africa</a>
        <div class="nav-links">
            <a href="/" <?= $path === '/' ? 'class="active"' : '' ?>>Home</a>
            <a href="/programs/index.php" <?= str_starts_with($path, '/programs') ? 'class="active"' : '' ?>>Programs</a>
            <a href="/blog/index.php" <?= str_starts_with($path, '/blog') ? 'class="active"' : '' ?>>Blog</a>
            <a href="/about.php" <?= $path === '/about.php' ? 'class="active"' : '' ?>>About</a>
            <a href="/contact.php" <?= $path === '/contact.php' ? 'class="active"' : '' ?>>Contact</a>
        </div>
    </div>
</nav>
