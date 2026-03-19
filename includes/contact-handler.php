<?php
/**
 * Contact Form Handler – Concept Miracle
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

// Rate limiting: max 5 submissions per IP per hour
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM contact_submissions WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $stmt->execute([$ip]);
    if ((int)$stmt->fetchColumn() >= 5) {
        http_response_code(429);
        exit(json_encode(['success' => false, 'message' => 'تم تجاوز الحد المسموح به. يرجى المحاولة لاحقاً.']));
    }
} catch (Exception $e) {
    // DB not ready – allow submission and skip storage
}

// Sanitize & validate
function clean(string $val): string {
    return trim(strip_tags(htmlspecialchars($val, ENT_QUOTES, 'UTF-8')));
}

$name    = clean($_POST['name']    ?? '');
$company = clean($_POST['company'] ?? '');
$phone   = clean($_POST['phone']   ?? '');
$email   = clean($_POST['email']   ?? '');
$service = clean($_POST['service'] ?? '');
$details = clean($_POST['details'] ?? '');

if (empty($name)) {
    exit(json_encode(['success' => false, 'message' => 'يرجى إدخال الاسم الكامل']));
}
if (empty($phone) && empty($email)) {
    exit(json_encode(['success' => false, 'message' => 'يرجى إدخال رقم الهاتف أو البريد الإلكتروني']));
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit(json_encode(['success' => false, 'message' => 'البريد الإلكتروني غير صحيح']));
}

// Save to database
try {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO contact_submissions (name, company, phone, email, service, details, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $company, $phone, $email, $service, $details, $ip]);
} catch (Exception $e) {
    // Log to file if DB fails
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
    @file_put_contents("$logDir/contact_fallback.log",
        date('Y-m-d H:i:s') . " | $name | $phone | $email | $service\n",
        FILE_APPEND | LOCK_EX
    );
}

// Send email notification (optional – requires mail server)
$adminEmail = ADMIN_EMAIL;
$subject = "رسالة جديدة من: $name";
$body = "الاسم: $name\nالشركة: $company\nالهاتف: $phone\nالبريد: $email\nالخدمة: $service\n\nتفاصيل:\n$details";
$headers = "From: noreply@conceptmiracle.com\r\nContent-Type: text/plain; charset=UTF-8";
@mail($adminEmail, $subject, $body, $headers);

echo json_encode(['success' => true, 'message' => 'تم إرسال رسالتك بنجاح!']);
