<?php
/* includes/otp.php — admin OTP creation (hashed storage, expiry, resend counter). */
function issue_otp(PDO $pdo, array $user, int $resends): void
{
    $pdo->prepare('UPDATE admin_otps SET used=1 WHERE user_id=? AND used=0')->execute([$user['id']]);   // invalidate older codes
    $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);                              // cryptographically secure
    $pdo->prepare('INSERT INTO admin_otps (user_id, code_hash, expires_at, resends) VALUES (?,?, DATE_ADD(NOW(), INTERVAL ? MINUTE), ?)')
        ->execute([$user['id'], password_hash($code, PASSWORD_DEFAULT), OTP_TTL_MIN, $resends]);
    $_SESSION['otp_sent_at'] = time();
    send_mail($user['email'], APP_NAME . ' admin verification code',
        "Your verification code is $code\n\nIt expires in " . OTP_TTL_MIN . " minutes. If you did not try to log in, change your password.");
}
