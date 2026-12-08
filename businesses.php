<?php
/* businesses.php — public page; content is rendered by assets/js/public.js (page: businesses). */
$page = 'businesses'; $pageTitle = 'Student Businesses';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>Student Businesses</h1><p class="text-muted mb-0">Discover businesses run by students, ranked by real reviews.</p></div></section>
  <section class="pb-5"><div class="container">
    <input id="bizSearch" class="us-input mb-3" type="search" placeholder="Search businesses...">
    <div id="bizPills" class="us-pills mb-4"></div>
    <div id="bizGrid" class="us-grid"></div><div id="bizPager" class="us-pager"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
