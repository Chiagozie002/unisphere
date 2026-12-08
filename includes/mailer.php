<?php
/* ==========================================================================
   includes/mailer.php — minimal mail sender (PHP mail()). Swap the body of
   send_mail() for PHPMailer/SMTP in production if your host needs it.
   With APP_DEBUG = true the message is also written to the PHP error log, so
   OTPs and temporary passwords are readable during local development.
   ========================================================================== */
function send_mail(string $to, string $subject, string $body): bool
{
    if (APP_DEBUG) error_log("[UniSphere mail] to=$to subject=$subject\n$body");
    $headers = "From: " . APP_NAME . " <" . MAIL_FROM . ">\r\nContent-Type: text/plain; charset=utf-8\r\n";
    return @mail($to, $subject, $body, $headers);
}
