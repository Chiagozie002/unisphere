<?php
/* admin-otp.php — authentication page. Inherits the site theme; has no theme toggle. */
require_once __DIR__ . '/../config/app.php';
if (empty($_SESSION['otp_user'])) { header('Location: ' . BASE_URL . '/auth/admin-login.php'); exit; } $pageTitle = 'Verify Code';
$hideNav = true; $navClass = 'auth-page'; $pageScripts = ['auth.js'];
include __DIR__ . '/../includes/header.php';
?>
<main class="us-auth"><div class="us-auth-card text-center">
  <h1 class="mb-1">Verification Code</h1>
  <p class="text-muted small mb-4">Step 2 of 2: enter the 6-digit code we emailed you. It expires in <?= OTP_TTL_MIN ?> minutes.</p>
  <!-- 6 boxes: auto-advance, paste support, backspace navigation (auth.js) -->
  <form id="otpForm" data-endpoint="auth/admin-verify-otp.php" novalidate>
    <div class="us-otp mb-4"><?php for ($i = 0; $i < 6; $i++): ?><input class="us-input" inputmode="numeric" maxlength="1" autocomplete="one-time-code" aria-label="Digit <?= $i + 1 ?>"><?php endfor; ?></div>
    <button class="btn us-btn-primary w-100" type="submit">Verify &amp; Login</button>
  </form>
  <button id="resendOtp" class="btn btn-link mt-3" type="button" data-endpoint="auth/admin-resend-otp.php" data-wait="<?= OTP_RESEND_WAIT_SEC ?>">Resend code</button>
</div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
