<?php
/* ==========================================================================
   includes/admin-head.php — top of EVERY admin page. Set $page and $pageTitle before including.
   Guards the page (admins only), defines the sidebar and opens the shared dashboard layout.
   ========================================================================== */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/auth-check.php';
$user = require_page_role(['admin']);
$A = BASE_URL . '/admin/';
$dashBrand = 'Administrator';
$dashNav = [
  ['title' => 'OVERVIEW', 'items' => [['dashboard', 'Dashboard', 'fa-gauge', $A . 'dashboard.php']]],
  ['title' => 'USER MANAGEMENT', 'items' => [['businesses', 'Business Accounts', 'fa-store', $A . 'businesses.php'], ['lecturers', 'Lecturer Accounts', 'fa-chalkboard-user', $A . 'lecturers.php']]],
  ['title' => 'CONTENT MANAGEMENT', 'items' => [['resources', 'Academic Resources', 'fa-book-open', $A . 'resources.php'], ['scholarships', 'Scholarships', 'fa-graduation-cap', $A . 'scholarships.php'],
      ['leadership', 'Leadership Board', 'fa-users', $A . 'leadership.php'], ['landmarks', 'Campus Landmarks', 'fa-location-dot', $A . 'landmarks.php']]],
  ['title' => 'COMMUNITY MANAGEMENT', 'items' => [['reviews', 'Reviews', 'fa-star', $A . 'reviews.php'], ['reports', 'Reports', 'fa-flag', $A . 'reports.php']]],
  ['title' => 'SYSTEM', 'items' => [['trash', 'Trash', 'fa-trash-can', $A . 'trash.php'], ['settings', 'Settings', 'fa-sliders', $A . 'settings.php'],
      ['profile', 'Admin Profile', 'fa-user-shield', $A . 'profile.php'], ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]],
];
$pageScripts = array_merge(['admin.js'], $pageScripts ?? []);   // pages may add e.g. admin-content.js before including this file
include __DIR__ . '/dash-header.php';
?>
<div id="pageKey" data-key="adm-<?= e($pageKey ?? $page) ?>" hidden></div>
