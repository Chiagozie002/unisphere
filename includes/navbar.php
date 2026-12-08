<?php
/* includes/navbar.php — REPEATED COMPONENT: public navbar (all public pages).
   Resources menu uses plain level links (no hover submenus) so it works on touch. */
$user  = current_user();
$home  = BASE_URL . '/index.php';
$levels = [100, 200, 300, 400, 500];
?>
<nav class="us-nav navbar navbar-expand-lg fixed-top" id="usNav">
  <div class="container">
    <a class="navbar-brand us-brand" href="<?= $home ?>">
      <span class="us-logo"><i class="fa-solid fa-globe"></i></span>UniSphere
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#usMenu" aria-label="Open menu">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Off-canvas on mobile, inline on desktop -->
    <div class="offcanvas offcanvas-end us-offcanvas" tabindex="-1" id="usMenu">
      <div class="offcanvas-header">
        <span class="us-brand">UniSphere</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body align-items-lg-center">
        <ul class="navbar-nav mx-lg-auto gap-lg-1">
          <li class="nav-item"><a class="nav-link" href="<?= $home ?>">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $home ?>#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/leadership.php">Leadership Board</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/scholarships.php">Scholarships</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/businesses.php">Businesses</a></li>

          <!-- Resources: click-to-open dropdown, level links listed under each group -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Resources</a>
            <div class="dropdown-menu us-mega">
              <?php foreach (['Past Questions' => 'past-questions', 'Course Materials' => 'course-materials'] as $label => $type): ?>
                <div class="us-mega-group">
                  <span class="us-mega-title"><?= $label ?></span>
                  <div class="us-mega-levels">
                    <?php foreach ($levels as $lv): ?>
                      <a href="<?= BASE_URL ?>/resources.php?type=<?= $type ?>&level=<?= $lv ?>"><?= $lv ?> Level</a>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
              <a class="dropdown-item mt-1" href="<?= BASE_URL ?>/cgpa-calculator.php"><i class="fa-solid fa-calculator me-2"></i>CGPA Calculator</a>
            </div>
          </li>
        </ul>

        <!-- Right side: theme toggle + profile (logged in) or Get Started (visitor) -->
        <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
          <button class="us-icon-btn" id="themeToggle" type="button" aria-label="Toggle theme">
            <i class="fa-solid fa-moon"></i>
          </button>

          <?php if ($user && in_array($user['role'], ['business', 'lecturer'], true)): ?>
            <div class="dropdown">
              <button class="us-avatar-btn" data-bs-toggle="dropdown" aria-label="Account menu">
                <?= e(strtoupper(mb_substr($user['full_name'], 0, 1))) ?>
              </button>
              <div class="dropdown-menu dropdown-menu-end us-profile-menu">
                <div class="px-3 py-2">
                  <strong class="d-block"><?= e($user['full_name']) ?></strong>
                  <small class="text-muted"><?= e($user['email']) ?></small>
                </div>
                <hr class="dropdown-divider">
                <a class="dropdown-item" href="<?= BASE_URL . '/' . e($user['role']) ?>/dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
                <?php if ($user['role'] === 'business'): ?>
                  <a class="dropdown-item" href="<?= BASE_URL ?>/business/reviews.php"><i class="fa-solid fa-star me-2"></i>My Reviews</a>
                <?php else: ?>
                  <a class="dropdown-item" href="<?= BASE_URL ?>/lecturer/settings.php"><i class="fa-solid fa-gear me-2"></i>Account Settings</a>
                <?php endif; ?>
                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
              </div>
            </div>
          <?php else: ?>
            <div class="dropdown">
              <button class="btn us-btn-primary" data-bs-toggle="dropdown">Get Started</button>
              <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="<?= BASE_URL ?>/auth/business-login.php"><i class="fa-solid fa-store me-2"></i>Business Account</a>
                <a class="dropdown-item" href="<?= BASE_URL ?>/auth/lecturer-login.php"><i class="fa-solid fa-chalkboard-user me-2"></i>Lecturer Account</a>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</nav>
