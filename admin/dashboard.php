<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'لوحة التحكم';

// Fetch stats
$stats = ['messages' => 0, 'services' => 0, 'new_messages' => 0, 'blog_posts' => 0];
try {
    $db = getDB();
    $stats['messages']     = (int)$db->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn();
    $stats['new_messages'] = (int)$db->query("SELECT COUNT(*) FROM contact_submissions WHERE status='new'")->fetchColumn();
    $stats['services']     = (int)$db->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn();
    $stats['blog_posts']   = (int)$db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
    $recentMessages = $db->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 8")->fetchAll();
} catch (Exception $e) {
    $recentMessages = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>مرحباً، <?= htmlspecialchars(getCurrentUser()['fullname']) ?> 👋</h2>
  <p>هذه نظرة عامة على موقع Concept Miracle</p>
</div>

<!-- Stats -->
<div class="stats-row">
  <div class="stat-box">
    <div class="stat-box-icon"><i class="fa-solid fa-envelope"></i></div>
    <div>
      <div class="stat-box-num"><?= $stats['messages'] ?></div>
      <div class="stat-box-label">إجمالي الرسائل</div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-icon" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)"><i class="fa-solid fa-bell"></i></div>
    <div>
      <div class="stat-box-num"><?= $stats['new_messages'] ?></div>
      <div class="stat-box-label">رسائل جديدة</div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-icon" style="background:linear-gradient(135deg,#3b82f6,#60a5fa)"><i class="fa-solid fa-gears"></i></div>
    <div>
      <div class="stat-box-num"><?= $stats['services'] ?></div>
      <div class="stat-box-label">خدمات نشطة</div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-icon" style="background:linear-gradient(135deg,#10b981,#34d399)"><i class="fa-solid fa-newspaper"></i></div>
    <div>
      <div class="stat-box-num"><?= $stats['blog_posts'] ?></div>
      <div class="stat-box-label">مقالات المدونة</div>
    </div>
  </div>
</div>

<!-- Quick Links -->
<div class="grid-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="card-title"><i class="fa-solid fa-bolt"></i> إجراءات سريعة</div>
    <div style="display:flex;flex-direction:column;gap:10px;">
      <a href="settings.php" class="nav-item" style="background:rgba(108,63,197,0.06);border-radius:10px;">
        <i class="fa-solid fa-sliders"></i> تعديل إعدادات الموقع
      </a>
      <a href="services.php" class="nav-item" style="background:rgba(108,63,197,0.06);border-radius:10px;">
        <i class="fa-solid fa-gears"></i> إدارة الخدمات
      </a>
      <a href="contacts.php" class="nav-item" style="background:rgba(108,63,197,0.06);border-radius:10px;">
        <i class="fa-solid fa-envelope"></i> عرض الرسائل الواردة
      </a>
      <a href="blog.php" class="nav-item" style="background:rgba(108,63,197,0.06);border-radius:10px;">
        <i class="fa-solid fa-plus"></i> إضافة مقالة جديدة
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-title"><i class="fa-solid fa-circle-info"></i> معلومات النظام</div>
    <div style="display:flex;flex-direction:column;gap:8px;font-size:0.88rem;color:var(--text-muted);">
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
        <span>PHP Version</span>
        <span style="color:var(--primary);font-weight:700;"><?= PHP_VERSION ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
        <span>الوقت الحالي</span>
        <span style="color:var(--primary);font-weight:700;"><?= date('H:i  Y-m-d') ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:8px 0;">
        <span>حالة قاعدة البيانات</span>
        <?php
          try { getDB(); echo '<span style="color:#16a34a;font-weight:700;">✓ متصلة</span>'; }
          catch (Exception $e) { echo '<span style="color:#dc2626;font-weight:700;">✗ غير متصلة</span>'; }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Recent Messages -->
<div class="card">
  <div class="card-title">
    <i class="fa-solid fa-envelope-open-text"></i>
    آخر الرسائل الواردة
    <a href="contacts.php" style="margin-right:auto;font-size:0.8rem;color:var(--primary);font-weight:600;">عرض الكل</a>
  </div>
  <?php if (empty($recentMessages)): ?>
    <p style="text-align:center;color:var(--text-muted);padding:24px;font-size:0.9rem;">لا توجد رسائل حتى الآن</p>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>الهاتف</th>
          <th>الخدمة</th>
          <th>الحالة</th>
          <th>التاريخ</th>
          <th>عرض</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentMessages as $msg): ?>
        <tr>
          <td><?= $msg['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($msg['name']) ?></td>
          <td dir="ltr"><?= htmlspecialchars($msg['phone'] ?? '–') ?></td>
          <td><?= htmlspecialchars($msg['service'] ?? '–') ?></td>
          <td>
            <span class="badge badge-<?= $msg['status'] ?>">
              <?= ['new'=>'جديد','read'=>'مقروء','replied'=>'تم الرد','archived'=>'مؤرشف'][$msg['status']] ?? $msg['status'] ?>
            </span>
          </td>
          <td style="color:var(--text-muted);font-size:0.82rem;"><?= date('d M Y', strtotime($msg['created_at'])) ?></td>
          <td><a href="contacts.php?view=<?= $msg['id'] ?>" style="color:var(--primary);font-weight:700;font-size:0.82rem;">عرض</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
