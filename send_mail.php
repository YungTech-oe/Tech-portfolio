<?php
// ─── YungTech Co. — Contact Form Mailer ───────────────────────────────────
// Place this file in the same folder as index.php
// Requires PHP mail() to be enabled on your server (works on most shared hosts)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ── Your email address ──────────────────────────────────────────────────────
define('OWNER_EMAIL', 'emmyyung245@gmail.com');
define('SITE_NAME',   'YungTech Co.');

// ── Only accept POST requests ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// ── Sanitise & validate inputs ──────────────────────────────────────────────
function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

$firstName = clean($_POST['first_name'] ?? '');
$lastName  = clean($_POST['last_name']  ?? '');
$email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$service   = clean($_POST['service']  ?? '');
$budget    = clean($_POST['budget']   ?? '');
$message   = clean($_POST['message']  ?? '');

// Required field check
if (!$firstName || !$lastName || !$email || !$message) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Valid email check
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// ── Build the email ──────────────────────────────────────────────────────────
$fullName = "$firstName $lastName";
$subject  = "[" . SITE_NAME . "] New project enquiry from $fullName";

$body  = "You have a new project enquiry via your portfolio.\n";
$body .= str_repeat("─", 50) . "\n\n";
$body .= "Name    : $fullName\n";
$body .= "Email   : $email\n";
$body .= "Service : " . ($service ?: 'Not specified') . "\n";
$body .= "Budget  : " . ($budget  ?: 'Not specified') . "\n\n";
$body .= "Message :\n$message\n\n";
$body .= str_repeat("─", 50) . "\n";
$body .= "Sent from: " . SITE_NAME . " portfolio contact form\n";
$body .= "Date/Time: " . date('D, d M Y H:i:s T') . "\n";

$headers  = "From: " . SITE_NAME . " <noreply@yungtechco.com>\r\n";
$headers .= "Reply-To: $fullName <$email>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// ── Send ─────────────────────────────────────────────────────────────────────
$sent = mail(OWNER_EMAIL, $subject, $body, $headers);

if ($sent) {
    // ── Auto-reply to the client ─────────────────────────────────────────────
    $replySubject = "We received your message — " . SITE_NAME;
    $replyBody    = "Hi $firstName,\n\n";
    $replyBody   .= "Thanks for reaching out to " . SITE_NAME . "! 🚀\n\n";
    $replyBody   .= "I've received your message and will get back to you within 24 hours.\n\n";
    $replyBody   .= "Here's a summary of what you sent:\n";
    $replyBody   .= str_repeat("─", 40) . "\n";
    $replyBody   .= "Service  : " . ($service ?: 'Not specified') . "\n";
    $replyBody   .= "Budget   : " . ($budget  ?: 'Not specified') . "\n";
    $replyBody   .= "Message  : $message\n";
    $replyBody   .= str_repeat("─", 40) . "\n\n";
    $replyBody   .= "Talk soon,\nThe YungTech Co. Team\n";
    $replyBody   .= "📧 emmyyung245@gmail.com | 📱 +234 813 596 1715\n";

    $replyHeaders  = "From: " . SITE_NAME . " <emmyyung245@gmail.com>\r\n";
    $replyHeaders .= "Reply-To: " . SITE_NAME . " <emmyyung245@gmail.com>\r\n";
    $replyHeaders .= "MIME-Version: 1.0\r\n";
    $replyHeaders .= "Content-Type: text/plain; charset=UTF-8\r\n";

    mail($email, $replySubject, $replyBody, $replyHeaders);

    echo json_encode(['success' => true, 'message' => "Message sent! We'll be in touch within 24 hours."]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Mail server error. Please try emailing us directly at emmyyung245@gmail.com']);
}
