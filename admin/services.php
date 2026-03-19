<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'إدارة الخدمات';
$success = '';
$error = '';

try {
    $db = getDB();

    // Add / Edit service
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        if (isset($_POST['save_service'])) {
            $id    = (int)($_POST['id'] ?? 0);
            $cat   = $_POST['category'] ?? 'programming';
            $title = trim($_POST['title'] ?? '');
            $desc  = trim($_POST['description'] ?? '');
            $icon  = trim($_POST['icon'] ?? 'fa-solid fa-gear');
            $sort  = (int)($_POST['sort_order'] ?? 0);
            $active= isset($_POST['is_active']) ? 1 : 0;

            if (empty($title)) {
                $error = 'يرجى إدخال عنوان الخدمة';
            } else {
                if ($id) {
                    $db->prepare("UPDATE services SET category=?,title=?,description=?,icon=?,sort_order=?,is_active=? WHERE id=?")
                       ->execute([$cat,$title,$desc,$icon,$sort,$active,$id]);
                    $success = 'تم تحديث الخدمة.';
                } else {
                    $db->prepare("INSERT INTO services (category,title,description,icon,sort_order,is_active) VALUES (?,?,?,?,?,?)")
                       ->execute([$cat,$title,$desc,$icon,$sort,$active]);
                    $success = 'تمت إضافة الخدمة.';
                }
            }
        }
        if (isset($_POST['delete_id'])) {
            $db->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_POST['delete_id']]);
            $success = 'تم حذف الخدمة.';
        }
    }

    $editId = (int)($_GET['edit'] ?? 0);
    $editService = null;
    if ($editId) {
        $stmt = $db->prepare("SELECT * FROM services WHERE id=? LIMIT 1");
        $stmt->execute([$editId]);
        $editService = $stmt->fetch();
    }

    $services = $db->query("SELECT * FROM services ORDER BY category, sort_order, id")->fetchAll();

} catch (Exception $e) {
    $services = [];
    $error = $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>إدارة الخدمات</h2>
  <p>أضف أو عدّل خدمات الشركة</p>
</div>

<?php if ($success): ?>
<div class="alert-success" style="margin-bottom:16px;"><i class="fa-solid fa-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert-error-a" style="margin-bottom:16px;"><i class="fa-solid fa-xmark"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid-2" style="align-items:start;">
  <!-- Form -->
  <div class="card">
    <div class="card-title">
      <i class="fa-solid fa-<?= $editService ? 'pen' : 'plus' ?>"></i>
      <?= $editService ? 'تعديل الخدمة' : 'إضافة خدمة جديدة' ?>
    </div>
    <form method="POST" class="admin-form">
      <input type="hidden" name="csrf_token" value="<?= csrf() ?>" />
      <input type="hidden" name="save_service" value="1" />
      <?php if ($editService): ?>
      <input type="hidden" name="id" value="<?= $editService['id'] ?>" />
      <?php endif; ?>

      <div class="form-group">
        <label>الفئة</label>
        <select name="category" class="form-control">
          <option value="programming" <?= ($editService['category']??'')=='programming'?'selected':'' ?>>الحلول البرمجية</option>
          <option value="mobile"      <?= ($editService['category']??'')=='mobile'     ?'selected':'' ?>>تطبيقات الموبايل</option>
          <option value="marketing"   <?= ($editService['category']??'')=='marketing'  ?'selected':'' ?>>التسويق الرقمي</option>
        </select>
      </div>
      <div class="form-group">
        <label>عنوان الخدمة *</label>
        <input type="text" name="title" class="form-control" placeholder="مثال: تطوير مواقع إلكترونية" value="<?= htmlspecialchars($editService['title']??'') ?>" required />
      </div>
      <div class="form-group">
        <label>الوصف</label>
        <textarea name="description" class="form-control" rows="3" placeholder="وصف مختصر للخدمة..."><?= htmlspecialchars($editService['description']??'') ?></textarea>
      </div>
      <div class="form-group">
        <label>أيقونة Font Awesome</label>
        <input type="text" name="icon" class="form-control" placeholder="fa-solid fa-globe" value="<?= htmlspecialchars($editService['icon']??'fa-solid fa-gear') ?>" />
        <small style="color:var(--text-muted);font-size:0.78rem;">مثال: fa-solid fa-globe | fa-brands fa-android</small>
      </div>
      <div class="form-group">
        <label>ترتيب العرض</label>
        <input type="number" name="sort_order" class="form-control" value="<?= (int)($editService['sort_order']??0) ?>" min="0" />
      </div>
      <div class="form-group" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" name="is_active" id="is_active" <?= ($editService['is_active']??1) ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--primary);" />
        <label for="is_active" style="margin:0;">نشطة (مرئية في الموقع)</label>
      </div>
      <button type="submit" class="btn-save">
        <i class="fa-solid fa-floppy-disk"></i>
        <?= $editService ? 'حفظ التعديلات' : 'إضافة الخدمة' ?>
      </button>
      <?php if ($editService): ?>
      <a href="services.php" class="btn-danger" style="margin-right:8px;display:inline-flex;align-items:center;gap:6px;">
        <i class="fa-solid fa-xmark"></i> إلغاء
      </a>
      <?php endif; ?>
    </form>
  </div>

  <!-- List -->
  <div class="card">
    <div class="card-title"><i class="fa-solid fa-list"></i> قائمة الخدمات (<?= count($services) ?>)</div>
    <?php if (empty($services)): ?>
      <p style="text-align:center;color:var(--text-muted);padding:24px;">لا توجد خدمات بعد</p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <?php
      $catLabels = ['programming'=>'البرمجة','mobile'=>'الموبايل','marketing'=>'التسويق'];
      $lastCat = null;
      foreach ($services as $svc):
        if ($svc['category'] !== $lastCat):
          $lastCat = $svc['category'];
      ?>
      <div style="font-size:0.72rem;font-weight:700;color:var(--text-muted);padding:8px 4px 4px;border-top:1px solid var(--border);margin-top:4px;">
        <?= $catLabels[$lastCat] ?? $lastCat ?>
      </div>
      <?php endif; ?>
      <div style="display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;background:var(--bg);border:1px solid var(--border);">
        <span style="font-size:1.1rem;color:var(--primary);width:24px;text-align:center;"><i class="<?= htmlspecialchars($svc['icon']) ?>"></i></span>
        <span style="flex:1;font-size:0.9rem;font-weight:600;"><?= htmlspecialchars($svc['title']) ?></span>
        <?php if (!$svc['is_active']): ?>
          <span class="badge" style="background:#fef9c3;color:#a16207;">مخفية</span>
        <?php endif; ?>
        <a href="services.php?edit=<?= $svc['id'] ?>" style="color:var(--primary);font-size:0.82rem;font-weight:700;">تعديل</a>
        <form method="POST" style="display:inline;" onsubmit="return confirm('حذف هذه الخدمة؟')">
          <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
          <input type="hidden" name="delete_id" value="<?= $svc['id'] ?>">
          <button type="submit" class="btn-danger" style="padding:4px 10px;font-size:0.78rem;">حذف</button>
        </form>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
