<?php /* includes/dash-footer.php — closes the dashboard layout. No public footer on dashboards. */ ?>
  </main>
</div>
<?php $pageScripts = array_merge(['dash.js'], $pageScripts ?? []); include __DIR__ . '/scripts.php'; ?>
