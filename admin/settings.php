<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'إعدادات الموقع';
$success = '';
$error = '';

try {
    $db = getDB();
    $allSettings = $db->query("SELECT * FROM settings ORDER BY id")->fetchAll();
} catch (Exception $e) {
    $allSettings = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE settings SET value = ? WHERE key_name = ?");
        foreach ($_POST as $key => $val) {
            if ($key === 'csrf_token') continue;
            $stmt->execute([trim($val), $key]);
        }
        $success = 'تم حفظ الإعدادات بنجاح!';
        // Reload
        $allSettings = $db->query("SELECT * FROM settings ORDER BY id")->fetchAll();
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}

$settingsMap = [];
foreach ($allSettings as $s) {
    $settingsMap[$s['key_name']] = $s;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>إعدادات الموقع</h2>
  <p>تحكم في نصوص ومعلومات الموقع من هنا</p>
</div>

<?php if ($success): ?>
<div class="alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert-error-a"><i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="admin-form">
  <input type="hidden" name="csrf_token" value="<?= csrf() ?>" />

  <?php
  // Group settings
  $groups = [
    'معلومات الموقع'    => ['site_name','site_tagline','contact_email','contact_phone','whatsapp_number'],
    'قسم الهيرو'        => ['hero_title','hero_subtitle'],
    'من نحن'            => ['about_text','vision_text','mission_text'],
    'الإحصائيات'        => ['projects_count','clients_count','years_count','team_count'],
    'الشبكات الاجتماعية'=> ['social_instagram','social_twitter','social_linkedin'],
    'تحسين SEO'         => ['meta_description','meta_keywords'],
  ];
  foreach ($groups as $groupName => $keys):
    $visibleKeys = array_filter($keys, fn($k) => isset($settingsMap[$k]));
    if (empty($visibleKeys)) continue;
  ?>
  <div class="card" style="margin-bottom:20px;">
    <div class="card-title"><i class="fa-solid fa-circle-dot"></i> <?= $groupName ?></div>
    <div class="grid-2">
      <?php foreach ($visibleKeys as $key):
        $s = $settingsMap[$key];
        $val = htmlspecialchars($s['value'] ?? '');
        $lbl = htmlspecialchars($s['label'] ?? $key);
        $type = $s['type'] ?? 'text';
      ?>
      <div class="form-group" style="<?= in_array($type, ['textarea']) ? 'grid-column:1/-1;' : '' ?>">
        <label for="setting_<?= $key ?>"><?= $lbl ?></label>
        <?php if ($type === 'textarea'): ?>
          <textarea id="setting_<?= $key ?>" name="<?= $key ?>" class="form-control" rows="3"><?= $val ?></textarea>
        <?php else: ?>
          <input type="<?= in_array($type,['email','url','phone']) ? 'text' : 'text' ?>"
                 id="setting_<?= $key ?>" name="<?= $key ?>" class="form-control" value="<?= $val ?>" />
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <button type="submit" class="btn-save">
    <i class="fa-solid fa-floppy-disk"></i>
    حفظ جميع الإعدادات
  </button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
