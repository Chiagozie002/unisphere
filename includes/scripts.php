<?php /* includes/scripts.php — shared JS, loaded on every page (public and dashboards). */ ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/toast.js"></script>
<script src="<?= BASE_URL ?>/assets/js/api.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script src="<?= BASE_URL ?>/assets/js/demo-data.js"></script>
<script src="<?= BASE_URL ?>/assets/js/public.js"></script>
<?php foreach (($pageScripts ?? []) as $src): ?><script src="<?= BASE_URL ?>/assets/js/<?= e($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>
