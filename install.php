<?php
/**
 * Concept Miracle – Auto Installer
 * Visit this page once to set up the database, then delete it.
 */

$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbName = 'concept_miracle';

$steps = [];
$errors = [];

try {
    // 1. Connect without selecting a database
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $steps[] = '✅ تم الاتصال بـ MySQL بنجاح';

    // 2. Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbName`");
    $steps[] = '✅ تم إنشاء قاعدة البيانات: ' . $dbName;

    // 3. Create tables
    $sql = "
    CREATE TABLE IF NOT EXISTS `admin_users` (
      `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `username`   VARCHAR(60)  NOT NULL UNIQUE,
      `email`      VARCHAR(120) NOT NULL UNIQUE,
      `password`   VARCHAR(255) NOT NULL,
      `full_name`  VARCHAR(120) NOT NULL DEFAULT 'Admin',
      `role`       ENUM('super','editor') NOT NULL DEFAULT 'editor',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `settings` (
      `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `key_name`   VARCHAR(100) NOT NULL UNIQUE,
      `value`      TEXT,
      `label`      VARCHAR(200),
      `type`       ENUM('text','textarea','image','email','phone','url','toggle') DEFAULT 'text',
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `services` (
      `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `category`    ENUM('programming','mobile','marketing') NOT NULL DEFAULT 'programming',
      `title`       VARCHAR(200) NOT NULL,
      `description` TEXT,
      `icon`        VARCHAR(100) DEFAULT 'fa-solid fa-gear',
      `sort_order`  TINYINT UNSIGNED DEFAULT 0,
      `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
      `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `contact_submissions` (
      `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `name`       VARCHAR(120) NOT NULL,
      `company`    VARCHAR(120),
      `phone`      VARCHAR(30),
      `email`      VARCHAR(120),
      `service`    VARCHAR(80),
      `details`    TEXT,
      `ip_address` VARCHAR(45),
      `status`     ENUM('new','read','replied','archived') DEFAULT 'new',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `blog_posts` (
      `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `title`          VARCHAR(300) NOT NULL,
      `slug`           VARCHAR(300) NOT NULL UNIQUE,
      `excerpt`        TEXT,
      `content`        LONGTEXT,
      `featured_image` VARCHAR(255),
      `meta_title`     VARCHAR(200),
      `meta_desc`      TEXT,
      `is_published`   TINYINT(1) DEFAULT 0,
      `published_at`   TIMESTAMP NULL,
      `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      `updated_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ";

    foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
        if (!empty($stmt)) $pdo->exec($stmt);
    }
    $steps[] = '✅ تم إنشاء جميع الجداول';

    // 4. Insert default admin (password: Admin@123)
    $hash = password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12]);
    $pdo->exec("INSERT IGNORE INTO `admin_users` (username, email, password, full_name, role)
                VALUES ('admin', 'admin@conceptmiracle.com', '$hash', 'المدير العام', 'super')");
    $steps[] = '✅ تم إنشاء حساب المدير';

    // 5. Insert default settings
    $settings = [
        ['site_name',         'Concept Miracle',                        'اسم الموقع',               'text'],
        ['site_tagline',      'حلول رقمية متكاملة',                    'الشعار/التاق لاين',        'text'],
        ['contact_email',     'info@conceptmiracle.com',                'البريد الإلكتروني',        'email'],
        ['contact_phone',     '+966500000000',                          'رقم الهاتف',               'phone'],
        ['whatsapp_number',   '966500000000',                           'رقم واتساب (بدون +)',       'phone'],
        ['hero_title',        'نحوّل أفكارك إلى نجاح رقمي متكامل',     'عنوان الهيرو',             'text'],
        ['hero_subtitle',     'Concept Miracle هي شركة متخصصة في الحلول الرقمية المتكاملة', 'وصف الهيرو', 'textarea'],
        ['about_text',        'Concept Miracle هي شركة متخصصة في الحلول الرقمية',           'نص من نحن', 'textarea'],
        ['vision_text',       'أن نكون من الشركات الرائدة في تقديم الحلول الرقمية',         'نص الرؤية', 'textarea'],
        ['mission_text',      'تحويل أفكار عملائنا إلى مشاريع رقمية ناجحة',                'نص الرسالة', 'textarea'],
        ['projects_count',    '150',    'عدد المشاريع',        'text'],
        ['clients_count',     '98',     'نسبة رضا العملاء',    'text'],
        ['years_count',       '5',      'سنوات الخبرة',        'text'],
        ['team_count',        '15',     'عدد الفريق',          'text'],
        ['social_instagram',  '#',      'رابط إنستغرام',       'url'],
        ['social_twitter',    '#',      'رابط تويتر/X',        'url'],
        ['social_linkedin',   '#',      'رابط لينكدإن',        'url'],
        ['meta_description',  'Concept Miracle شركة متخصصة في الحلول الرقمية المتكاملة', 'الوصف الميتا', 'textarea'],
        ['meta_keywords',     'شركة حلول رقمية, تطوير مواقع, برمجة متاجر',              'الكلمات المفتاحية', 'textarea'],
    ];
    $ins = $pdo->prepare("INSERT IGNORE INTO `settings` (key_name, value, label, type) VALUES (?,?,?,?)");
    foreach ($settings as $s) $ins->execute($s);
    $steps[] = '✅ تم إضافة إعدادات الموقع';

    // 6. Insert sample services
    $services = [
        ['programming', 'تطوير مواقع إلكترونية',  'تصميم وتطوير مواقع احترافية.', 'fa-solid fa-globe',  1],
        ['programming', 'برمجة متاجر إلكترونية',   'بناء متاجر قابلة للنمو.',      'fa-solid fa-store',  2],
        ['programming', 'تطوير أنظمة خاصة',        'برمجة أنظمة ERP وCRM.',        'fa-solid fa-database',3],
        ['mobile',      'تطبيقات Android',          'تطوير تطبيقات Android.',       'fa-brands fa-android',1],
        ['mobile',      'تطبيقات iOS',              'بناء تطبيقات iPhone.',         'fa-brands fa-apple',  2],
        ['marketing',   'إدارة التواصل الاجتماعي', 'إدارة حسابات التواصل.',        'fa-solid fa-share-nodes',1],
        ['marketing',   'تحسين SEO',                'استراتيجية تصدر البحث.',       'fa-solid fa-magnifying-glass',2],
    ];
    $ins2 = $pdo->prepare("INSERT IGNORE INTO `services` (category,title,description,icon,sort_order) VALUES (?,?,?,?,?)");
    foreach ($services as $sv) $ins2->execute($sv);
    $steps[] = '✅ تم إضافة الخدمات الافتراضية';

    $success = true;

} catch (PDOException $e) {
    $errors[] = '❌ خطأ: ' . $e->getMessage();
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>تثبيت Concept Miracle</title>
  <meta name="robots" content="noindex,nofollow">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Cairo',sans-serif;background:linear-gradient(160deg,#faf8ff,#f0ebff 50%,#e8f4ff);min-height:100vh;display:flex;align-items:center;justify-content:center;direction:rtl;color:#1e1b2e}
    .box{background:#fff;border:1px solid rgba(108,63,197,0.12);border-radius:24px;padding:40px;max-width:560px;width:100%;box-shadow:0 16px 48px rgba(108,63,197,0.12)}
    .logo{display:flex;align-items:center;gap:12px;margin-bottom:28px}
    .logo-icon{width:48px;height:48px;background:linear-gradient(135deg,#6c3fc5,#8b5cf6);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem}
    h1{font-size:1.5rem;font-weight:900}
    h1 small{display:block;font-size:0.8rem;color:#7c7a8e;font-weight:400;margin-top:2px}
    .step{padding:10px 14px;border-radius:10px;font-size:0.9rem;margin-bottom:8px;font-weight:600}
    .step-ok{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0}
    .step-err{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
    .divider{border:none;border-top:1px solid rgba(108,63,197,0.1);margin:24px 0}
    .creds{background:linear-gradient(135deg,rgba(108,63,197,0.06),rgba(59,130,246,0.04));border:1px solid rgba(108,63,197,0.12);border-radius:12px;padding:20px}
    .creds h3{font-size:1rem;font-weight:800;margin-bottom:12px;color:#1e1b2e}
    .cred-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(108,63,197,0.08);font-size:0.9rem}
    .cred-row:last-child{border:none}
    .cred-val{font-weight:700;color:#6c3fc5;font-family:monospace;font-size:1rem}
    .btn{display:inline-flex;align-items:center;gap:10px;padding:12px 28px;background:linear-gradient(135deg,#6c3fc5,#8b5cf6);color:#fff;border-radius:99px;font-size:0.95rem;font-weight:700;text-decoration:none;transition:.3s;box-shadow:0 4px 20px rgba(108,63,197,0.4);margin-top:20px}
    .btn:hover{transform:translateY(-2px);box-shadow:0 8px 32px rgba(108,63,197,.5)}
    .warn{margin-top:16px;padding:12px 16px;background:#fef9c3;color:#a16207;border:1px solid #fef08a;border-radius:10px;font-size:0.85rem}
  </style>
</head>
<body>
<div class="box">
  <div class="logo">
    <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
    <h1>تثبيت Concept Miracle <small>إعداد قاعدة البيانات</small></h1>
  </div>

  <?php foreach ($steps as $step): ?>
    <div class="step step-ok"><?= $step ?></div>
  <?php endforeach; ?>
  <?php foreach ($errors as $err): ?>
    <div class="step step-err"><?= htmlspecialchars($err) ?></div>
  <?php endforeach; ?>

  <?php if ($success): ?>
  <hr class="divider">
  <div class="creds">
    <h3>🔑 بيانات تسجيل الدخول</h3>
    <div class="cred-row"><span>اسم المستخدم</span><span class="cred-val">admin</span></div>
    <div class="cred-row"><span>كلمة المرور</span><span class="cred-val">Admin@123</span></div>
  </div>
  <a href="admin/login.php" class="btn">
    <i class="fa-solid fa-right-to-bracket"></i>
    الذهاب للوحة التحكم
  </a>
  <div class="warn">
    ⚠️ <strong>مهم:</strong> احذف ملف <code>install.php</code> بعد تسجيل الدخول لأسباب أمنية.
  </div>
  <?php else: ?>
  <div class="step step-err" style="margin-top:16px;">
    تأكد من تشغيل MySQL في XAMPP Control Panel ثم أعد تحميل هذه الصفحة.
  </div>
  <?php endif; ?>
</div>
</body>
</html>
