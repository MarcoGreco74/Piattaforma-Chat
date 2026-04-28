    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/plugins/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?php foreach ($extraJs ?? [] as $jsFile): ?>
        <script src="<?= BASE_URL ?>/assets/js/<?= htmlspecialchars($jsFile, ENT_QUOTES, 'UTF-8') ?>"></script>
    <?php endforeach; ?>
</body>
</html>
