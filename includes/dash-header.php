<?php
/* ==========================================================================
   includes/dash-header.php — REUSABLE dashboard layout (lecturer now, admin in Phase 6).
   Before including set: $user, $page (active key), $pageTitle, $dashNav (groups of items),
   $dashBrand (label under the logo), and optionally $pageScripts.
   $dashNav = [ ['title' => 'GROUP' or '', 'items' => [ [key, label, fa-icon, href], ... ]], ... ]
   ========================================================================== */
$noNav = true; $navClass = 'dash-body';
include __DIR__ . '/header.php';
$avatar = null;
if ($pdo = db()) { $a = $pdo->prepare('SELECT avatar FROM users WHERE id=?'); $a->execute([$user['id']]); $avatar = $a->fetchColumn() ?: null; }
?>
<script>window.DEMO_PREVIEW = <?= DEMO_PREVIEW ? 'true' : 'false' ?>;</script>
<div class="dash-overlay" id="dashOverlay"></div>

<!-- SIDEBAR -->
<aside class="dash-sidebar" id="dashSidebar">
  <a class="us-brand dash-logo" href="<?= BASE_URL ?>/index.php"><span class="us-logo"><i class="fa-solid fa-globe"></i></span>UniSphere</a>
  <div class="dash-role"><?= e($dashBrand ?? '') ?></div>
  <nav>
    <?php foreach ($dashNav as $group): ?>
      <?php if (!empty($group['title'])): ?><div class="dash-group"><?= e($group['title']) ?></div><?php endif; ?>
      <?php foreach ($group['items'] as [$key, $label, $icon, $href]): ?>
        <a class="dash-link<?= $key === $page ? ' active' : '' ?>" href="<?= e($href) ?>"><i class="fa-solid <?= e($icon) ?>"></i><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
</aside>

<!-- TOP BAR: sidebar toggle, page title, profile picture -->
<div class="dash-content">
  <header class="dash-top">
    <button class="us-icon-btn" id="sidebarToggle" type="button" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
    <h1 class="dash-title"><?= e($pageTitle) ?></h1>
    <?php if ($user['role'] === 'admin'): ?>
    <!-- Notification bell: counts are filled by admin.js -->
    <div class="dropdown ms-auto"><button class="us-icon-btn position-relative" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-solid fa-bell"></i><span class="notif-dot" id="notifDot" hidden></span></button>
      <div class="dropdown-menu dropdown-menu-end p-2" style="min-width:250px" id="notifMenu"><div class="px-2 small text-muted">Loading...</div></div></div>
    <?php endif; ?>
    <div class="dropdown<?= $user['role'] === 'admin' ? '' : ' ms-auto' ?>">
      <button class="us-avatar-btn dash-avatar" data-bs-toggle="dropdown" aria-label="Account menu">
        <?php if ($avatar): ?><img src="<?= BASE_URL . '/' . e($avatar) ?>" alt=""><?php else: ?><?= e(strtoupper(mb_substr($user['full_name'], 0, 1))) ?><?php endif; ?>
      </button>
      <div class="dropdown-menu dropdown-menu-end">
        <div class="px-3 py-2"><strong class="d-block"><?= e($user['full_name']) ?></strong><small class="text-muted"><?= e($user['email']) ?></small></div>
        <hr class="dropdown-divider">
        <a class="dropdown-item" href="<?= BASE_URL ?>/index.php"><i class="fa-solid fa-house me-2"></i>View website</a>
        <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
      </div>
    </div>
  </header>
  <main class="dash-main">
