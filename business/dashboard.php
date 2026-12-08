<?php
/* business/dashboard.php — business owner dashboard. Public navbar, NO sidebar, NO footer (per spec).
   All data is filled by assets/js/business.js from api/business/get-dashboard.php. */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['business']);
$page = 'biz-dashboard'; $pageTitle = 'Dashboard'; $pageScripts = ['business.js'];
include __DIR__ . '/../includes/header.php';
?>
<script>window.DEMO_PREVIEW = <?= DEMO_PREVIEW ? 'true' : 'false' ?>; window.PRODUCT_LIMIT = <?= PRODUCT_LIMIT ?>;</script>
<main class="us-page-top pb-5"><div class="container">
  <h1>Dashboard</h1>
  <p class="text-muted">Manage your business profile and products.</p>
  <nav class="us-subnav"><a class="active" href="dashboard.php">Dashboard</a><a href="reviews.php">My Reviews</a></nav>
  <div id="pendingNote" class="alert alert-warning" hidden><i class="fa-solid fa-hourglass-half me-2"></i>Your business is awaiting admin approval. It will appear publicly once approved.</div>

  <!-- A. STATISTICS -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="us-card us-stat"><i class="fa-solid fa-star"></i><div><div class="v" id="stRating">-</div><div class="l">Average rating</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="us-card us-stat"><i class="fa-solid fa-comments"></i><div><div class="v" id="stReviews">-</div><div class="l">Total reviews</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="us-card us-stat"><i class="fa-solid fa-box"></i><div><div class="v" id="stProducts">-</div><div class="l">Published products</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="us-card us-stat"><i class="fa-solid fa-ranking-star"></i><div><div class="v" id="stRank">-</div><div class="l">Category ranking</div></div></div></div>
  </div>

  <div class="row g-4">
    <!-- B1. BUSINESS PROFILE (slightly narrower column) -->
    <div class="col-lg-5"><div class="us-card">
      <h5 class="mb-3">Business Profile</h5>
      <form id="profileForm" novalidate>
        <div class="us-bizimg"><div id="bizImg" class="w-100 h-100"></div>
          <label class="btn us-btn-primary btn-sm change mb-0"><i class="fa-solid fa-camera me-1"></i>Change<input id="bizFile" name="image" type="file" accept="image/jpeg,image/png,image/webp" hidden></label></div>
        <div class="mb-3"><label class="form-label small fw-semibold" for="pf-name">Business name</label><input id="pf-name" name="name" class="us-input" maxlength="120" required><div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label small fw-semibold" for="pf-cat">Category</label><select id="pf-cat" name="category_id" class="us-input" required></select><div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label small fw-semibold" for="pf-desc">Description</label><textarea id="pf-desc" name="description" rows="4" maxlength="600" class="us-input" required></textarea><div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label small fw-semibold" for="pf-phone">WhatsApp phone number</label><input id="pf-phone" name="phone" type="tel" class="us-input" required><div class="invalid-feedback"></div></div>
        <div class="d-flex gap-2"><button class="btn us-btn-primary" type="submit">Submit</button><button class="btn btn-outline-secondary" type="button" id="clearProfile">Clear</button></div>
      </form>
    </div></div>

    <!-- B2. PRODUCTS -->
    <div class="col-lg-7"><div class="us-card">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0">Products <span class="us-pcount" id="pCount"></span></h5>
        <button class="btn us-btn-primary btn-sm" id="addProductBtn" type="button"><i class="fa-solid fa-plus me-1"></i>Add Product</button>
      </div>
      <div class="table-responsive"><table class="us-table"><thead><tr><th>Product</th><th class="d-desc">Description</th><th>Actions</th></tr></thead><tbody id="prodBody"></tbody></table></div>
    </div></div>
  </div>

  <!-- C. ACCOUNT SECURITY -->
  <div class="us-card mt-4"><h5 class="mb-3">Account Security</h5>
    <form id="pwForm" class="row g-3" novalidate>
      <div class="col-md-4"><label class="form-label small fw-semibold" for="pw-cur">Current password</label><input id="pw-cur" name="current_password" type="password" class="us-input" autocomplete="current-password" required><div class="invalid-feedback"></div></div>
      <div class="col-md-4"><label class="form-label small fw-semibold" for="pw-new">New password</label><input id="pw-new" name="new_password" type="password" class="us-input" autocomplete="new-password" required><div class="invalid-feedback"></div></div>
      <div class="col-md-4"><label class="form-label small fw-semibold" for="pw-new2">Confirm new password</label><input id="pw-new2" name="confirm_password" type="password" class="us-input" autocomplete="new-password" required><div class="invalid-feedback"></div></div>
      <div class="col-12"><button class="btn us-btn-primary" type="submit">Change Password</button> <span class="small text-muted ms-2">8+ characters with a letter and a number.</span></div>
    </form>
  </div>
</div></main>

<!-- Add / Edit product modal (one modal, two modes) -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <form id="productForm" novalidate>
    <div class="modal-header border-0"><h5 class="modal-title" id="productTitle">Add Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="mb-3"><label class="form-label small fw-semibold">Product name</label><input name="name" class="us-input" maxlength="120" required><div class="invalid-feedback"></div></div>
      <div class="mb-3"><label class="form-label small fw-semibold">Product image <span class="text-muted fw-normal" id="imgHint">(JPG, PNG or WEBP, max 3MB)</span></label><input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="us-input"><div class="invalid-feedback"></div></div>
      <div class="mb-3"><label class="form-label small fw-semibold">Short description</label><textarea name="description" rows="3" maxlength="500" class="us-input"></textarea></div>
      <div><label class="form-label small fw-semibold">Price (optional)</label><input name="price" type="number" min="0" step="0.01" class="us-input" placeholder="Leave empty for services or negotiable items"><div class="invalid-feedback"></div></div>
    </div>
    <div class="modal-footer border-0"><button class="btn us-btn-primary" type="submit">Save Product</button></div>
  </form>
</div></div></div>

<!-- Delete confirmation modal (deletion is permanent) -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-body text-center p-4"><i class="fa-solid fa-triangle-exclamation fs-1 text-danger mb-2"></i>
    <h5>Delete this product?</h5><p class="text-muted mb-4"><strong id="delName"></strong> will be permanently deleted. This cannot be undone.</p>
    <button class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="confirmDelete">Delete</button></div>
</div></div></div>
<?php include __DIR__ . '/../includes/scripts.php'; /* footer intentionally not included on this page */ ?>
