<?php
/* includes/header.php — <head>, theme bootstrapping and navbar for public pages.
   Set $pageTitle (and optionally $navClass) before including. */
require_once __DIR__ . '/../config/app.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <meta name="base-url" content="<?= e(BASE_URL) ?>">

  <!-- Apply saved theme BEFORE paint so there is no light/dark flash -->
  <script>try{document.documentElement.dataset.theme=localStorage.getItem('us-theme')||'light'}catch(e){}</script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/public.css" rel="stylesheet">
</head>
<body class="<?= e($navClass ?? '') ?>" data-page="<?= e($page ?? '') ?>">
<?php if (!empty($noNav)): /* dashboards draw their own sidebar + top bar */ elseif (!empty($hideNav)): ?>
<!-- Auth pages: simple bar, NO theme toggle (theme is inherited from the site) -->
<header class="us-authbar"><div class="container d-flex justify-content-between align-items-center">
  <a class="us-brand" href="<?= BASE_URL ?>/index.php"><span class="us-logo"><i class="fa-solid fa-globe"></i></span>UniSphere</a>
  <a class="us-link small" href="<?= BASE_URL ?>/index.php"><i class="fa-solid fa-arrow-left me-1"></i>Back to website</a>
</div></header>
<?php else: include __DIR__ . '/navbar.php'; endif; ?>
