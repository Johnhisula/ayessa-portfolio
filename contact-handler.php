<?php
/**
 * contact-handler.php
 * ────────────────────
 * Handles the POST request from the contact form on index.php.
 *
 * Security measures:
 *  ✔ Only accepts POST requests
 *  ✔ Sanitizes all inputs with filter_var() / htmlspecialchars()
 *  ✔ Validates email address format
 *  ✔ Validates required fields are non-empty after sanitization
 *  ✔ Basic honeypot field check (anti-spam)
 *  ✔ Uses session flash messages to pass status back to the form page
 *  ✔ Redirects after POST to prevent duplicate submissions (PRG pattern)
 */

session_start();

/* ── Only accept POST ────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

/* ── Honeypot check (spam bots fill hidden fields) ───────── */
// A hidden input named "website" is present in the form; humans leave it blank.
$honeypot = trim($_POST['website'] ?? '');
if ($honeypot !== '') {
    // Silently redirect — bot detected
    header('Location: index.php#contact');
    exit;
}

/* ═══════════════════════════════════════════════════════════
   SANITIZE & VALIDATE INPUTS
   ═══════════════════════════════════════════════════════════ */

$errors = [];

/**
 * Helper: sanitize a plain-text field.
 * Strips tags, encodes special chars, trims whitespace.
 */
function sanitize_text(string $value): string {
    $value = trim($value);
    $value = strip_tags($value);
    $value = htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $value;
}

// ── Name ──────────────────────────────────────────────────
$name = sanitize_text($_POST['name'] ?? '');
if (empty($name)) {
    $errors['name'] = 'Please enter your full name.';
} elseif (mb_strlen($name) < 2) {
    $errors['name'] = 'Name must be at least 2 characters.';
} elseif (mb_strlen($name) > 80) {
    $errors['name'] = 'Name must not exceed 80 characters.';
}

// ── Email ─────────────────────────────────────────────────
$raw_email = trim($_POST['email'] ?? '');
$email     = filter_var($raw_email, FILTER_SANITIZE_EMAIL);
if (empty($email)) {
    $errors['email'] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
} elseif (mb_strlen($email) > 254) {
    $errors['email'] = 'Email address is too long.';
}

// ── Subject ───────────────────────────────────────────────
$subject = sanitize_text($_POST['subject'] ?? '');
if (empty($subject)) {
    $errors['subject'] = 'Please provide a subject.';
} elseif (mb_strlen($subject) > 150) {
    $errors['subject'] = 'Subject must not exceed 150 characters.';
}

// ── Message ───────────────────────────────────────────────
$message = sanitize_text($_POST['message'] ?? '');
if (empty($message)) {
    $errors['message'] = 'Please write your message.';
} elseif (mb_strlen($message) < 10) {
    $errors['message'] = 'Message must be at least 10 characters.';
} elseif (mb_strlen($message) > 3000) {
    $errors['message'] = 'Message must not exceed 3000 characters.';
}

/* ═══════════════════════════════════════════════════════════
   HANDLE ERRORS — store and redirect back to form
   ═══════════════════════════════════════════════════════════ */
if (!empty($errors)) {
    $_SESSION['contact_errors']  = $errors;
    $_SESSION['contact_old']     = [
        'name'    => $name,
        'email'   => $email,
        'subject' => $subject,
        'message' => $message,
    ];
    $_SESSION['contact_status']  = 'error';
    header('Location: index.php#contact');
    exit;
}

/* ═══════════════════════════════════════════════════════════
   SEND EMAIL (Simulated — swap mail() details for production)
   ═══════════════════════════════════════════════════════════ */

$to          = 'egnio.ayessa@dnsc.edu.ph';   // ← Ayessa's real email
$mail_subject = "Portfolio Contact: {$subject}";

// Plain-text email body
$body  = "You have a new message from your portfolio contact form.\n\n";
$body .= "─────────────────────────────\n";
$body .= "From:    {$name}\n";
$body .= "Email:   {$email}\n";
$body .= "Subject: {$subject}\n";
$body .= "─────────────────────────────\n\n";
$body .= "Message:\n{$message}\n\n";
$body .= "─────────────────────────────\n";
$body .= "Sent at: " . date('Y-m-d H:i:s') . "\n";

// Email headers
$headers  = "From: Portfolio Contact <noreply@dnsc.edu.ph>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

/**
 * ╔══════════════════════════════════════════════════════════╗
 * ║  PRODUCTION NOTE:                                        ║
 * ║  Replace the simulation below with a real mailer.        ║
 * ║  Recommended: PHPMailer or Symfony Mailer with SMTP.     ║
 * ║  Example using mail():                                   ║
 * ║    $sent = mail($to, $mail_subject, $body, $headers);    ║
 * ╚══════════════════════════════════════════════════════════╝
 */

// ── Simulated send (always succeeds in dev) ───────────────
// Uncomment the line below and comment the simulation for production:
// $sent = mail($to, $mail_subject, $body, $headers);

$sent = true; // Simulation: treat as success

/* ═══════════════════════════════════════════════════════════
   SET SESSION FLASH & REDIRECT (PRG Pattern)
   ═══════════════════════════════════════════════════════════ */
if ($sent) {
    $_SESSION['contact_status']  = 'success';
    $_SESSION['contact_message'] = "Thanks, {$name}! Your message has been received. I'll get back to you at {$email} within 24 hours.";
    // Clear any old error data
    unset($_SESSION['contact_errors'], $_SESSION['contact_old']);
} else {
    $_SESSION['contact_status']  = 'error';
    $_SESSION['contact_errors']  = ['general' => 'The message could not be sent. Please try again later or email me directly.'];
    $_SESSION['contact_old']     = [
        'name'    => $name,
        'email'   => $email,
        'subject' => $subject,
        'message' => $message,
    ];
}

header('Location: index.php#contact');
exit;
