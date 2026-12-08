<?php
/* scholarships.php — public page; content is rendered by assets/js/public.js (page: scholarships). */
$page = 'scholarships'; $pageTitle = 'Scholarships';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>Scholarships</h1><p class="text-muted mb-0">Active scholarships and opportunities. Expired ones are removed automatically.</p></div></section>
  <section class="pb-5"><div class="container">
    <div id="schPills" class="us-pills mb-4"></div><div id="schGrid" class="us-grid"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
