<?php
require_once __DIR__ . '/env.php';
if (function_exists('load_env')) load_env(__DIR__.'/../.env');
$vendor = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendor)) require_once $vendor;
use PHPMailer\PHPMailer\PHPMailer; use PHPMailer\PHPMailer\Exception;
function send_mail($to, $subject, $html, $replyTo=null){
  $enabled = getenv('SMTP_ENABLED') ?: '0';
  if ($enabled !== '1') return false;
  if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) { error_log('PHPMailer not installed'); return false; }
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.example.com';
    $mail->Port       = (int)(getenv('SMTP_PORT') ?: 587);
    $mail->SMTPAuth   = true;
    $mail->Username   = getenv('SMTP_USER') ?: '';
    $mail->Password   = getenv('SMTP_PASS') ?: '';
    $secure           = getenv('SMTP_SECURE') ?: 'tls';
    if ($secure === 'ssl') $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    else $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $from = getenv('SMTP_FROM') ?: 'no-reply@tunivisions.tn';
    $fromName = getenv('SMTP_FROM_NAME') ?: 'Tunivisions';
    $mail->setFrom($from, $fromName);
    $mail->addAddress($to);
    $bcc = getenv('SMTP_TO'); if ($bcc) $mail->addBCC($bcc);
    if ($replyTo) $mail->addReplyTo($replyTo);
    $mail->isHTML(true); $mail->CharSet='UTF-8';
    $mail->Subject = $subject; $mail->Body = $html; $mail->AltBody = strip_tags($html);
    $mail->send(); return true;
  } catch (Exception $e) { error_log('Mailer Error: ' . $mail->ErrorInfo); return false; }
}
