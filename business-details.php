<?php
/* business-details.php — unique page per business (?id=). Rendered by public.js (page: details). */
$page = 'details'; $pageTitle = 'Business Details';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top pb-5"><div class="container">
    <a href="<?= BASE_URL ?>/businesses.php" class="us-link small"><i class="fa-solid fa-arrow-left me-1"></i>All businesses</a>
    <div id="bizRoot" class="mt-3"><div class="us-skel"></div></div>
  </div></section>
</main>

<!-- Review modal: name, interactive stars, text. Reviews cannot be edited after submission. -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <form id="reviewForm" novalidate>
    <div class="modal-header border-0"><h5 class="modal-title">Write a Review</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label small fw-semibold">Your name</label><input name="name" class="us-input mb-3" maxlength="80" required>
      <label class="form-label small fw-semibold">Rating</label>
      <div class="us-star-pick mb-2"><?php for ($i = 1; $i <= 5; $i++): ?><button type="button" data-v="<?= $i ?>" aria-label="<?= $i ?> stars"><i class="fa-solid fa-star"></i></button><?php endfor; ?></div>
      <label class="form-label small fw-semibold">Your review</label><textarea name="body" class="us-input" rows="4" maxlength="1000" required></textarea>
      <div class="alert alert-warning small mt-3 mb-0"><i class="fa-solid fa-circle-info me-1"></i>Reviews cannot be edited after submission.</div>
    </div>
    <div class="modal-footer border-0"><button class="us-btn-primary btn" type="submit">Submit Review</button></div>
  </form>
</div></div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
