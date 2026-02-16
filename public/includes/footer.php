<?php $settings = get_settings(); ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4>ESAHub Africa</h4>
            <p>Empowering African communities with practical learning and innovation.</p>
        </div>
        <div>
            <h4>Contact</h4>
            <p><?= e($settings['hub_address']) ?></p>
            <p><a href="tel:<?= e($settings['phone']) ?>"><?= e($settings['phone']) ?></a></p>
            <p><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></p>
        </div>
    </div>
</footer>
<script src="/assets/js/main.js"></script>
</body>
</html>
