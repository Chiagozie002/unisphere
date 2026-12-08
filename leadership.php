<?php
/* leadership.php — public page; content is rendered by assets/js/public.js (page: leadership). */
$page = 'leadership'; $pageTitle = 'Leadership Board';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>Leadership Board</h1><p class="text-muted mb-0">The people leading the faculty and its student bodies.</p></div></section>
  <section class="pb-5"><div class="container">
    <h4 class="mb-3">Major Leaders</h4><div id="majorLeaders" class="us-grid mb-5"></div>
    <h4 class="mb-3">Other Leaders</h4><div id="minorLeaders" class="us-grid"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
