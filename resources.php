<?php
/* resources.php — public page; content is rendered by assets/js/public.js (page: resources). */
$page = 'resources'; $pageTitle = 'Academic Resources';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>Academic Resources</h1><p class="text-muted mb-0">Past questions and course materials by level.</p></div></section>
  <section class="pb-5"><div class="container">
    <div id="resTabs" class="us-pills mb-3"><button data-v="past_question">Past Questions</button><button data-v="material">Course Materials</button></div>
    <h3 id="resTitle" class="mb-3"></h3>
    <input id="resSearch" class="us-input mb-3" type="search" placeholder="Search by title or course code...">
    <div id="levelPills" class="us-pills mb-4"></div>
    <div id="resGrid" class="us-grid"></div><div id="resPager" class="us-pager"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
