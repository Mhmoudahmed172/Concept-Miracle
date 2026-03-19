<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'الرسائل الواردة';
$success = '';

try {
    $db = getDB();

    // Handle status update
    if (isset($_POST['update_status']) && verifyCsrf()) {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'read';
        if (in_array($status, ['new','read','replied','archived'])) {
            $db->prepare("UPDATE contact_submissions SET status=? WHERE id=?")->execute([$status, $id]);
            $success = 'تم تحديث الحالة.';
        }
    }

    // Handle delete
    if (isset($_POST['delete_id']) && verifyCsrf()) {
        $db->prepare("DELETE FROM contact_submissions WHERE id=?")->execute([(int)$_POST['delete_id']]);
        $success = 'تم حذف الرسالة.';
    }

    $viewId = (int)($_GET['view'] ?? 0);
    $viewMsg = null;
    if ($viewId) {
        $stmt = $db->prepare("SELECT * FROM contact_submissions WHERE id=? LIMIT 1");
        $stmt->execute([$viewId]);
        $viewMsg = $stmt->fetch();
        // Mark as read
        if ($viewMsg && $viewMsg['status'] === 'new') {
            $db->prepare("UPDATE contact_submissions SET status='read' WHERE id=?")->execute([$viewId]);
            if ($viewMsg) $viewMsg['status'] = 'read';
        }
    }

    $filter = $_GET['filter'] ?? '';
    $where  = $filter ? "WHERE status='$filter'" : '';
    $messages = $db->query("SELECT * FROM contact_submissions $where ORDER BY created_at DESC")->fetchAll();

} catch (Exception $e) {
    $messages = [];
    $viewMsg  = null;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>الرسائل الواردة</h2>
  <p>رسائل العملاء المرسلة عبر نموذج التواصل</p>
</div>

<?php if ($success): ?>
<div class="alert-success" style="margin-bottom:16px;"><i class="fa-solid fa-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- View Single Message -->
<?php if ($viewMsg): ?>
<div class="card" style="margin-bottom:24px;background:linear-gradient(135deg,#faf8ff,#fff);">
  <div class="card-title">
    <i class="fa-solid fa-envelope-open"></i>
    رسالة من: <?= htmlspecialchars($viewMsg['name']) ?>
    <a href="contacts.php" style="margin-right:auto;font-size:0.8rem;font-weight:600;">← عودة للقائمة</a>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;font-size:0.9rem;">
    <div><strong>الاسم:</strong> <?= htmlspecialchars($viewMsg['name']) ?></div>
    <div><strong>الشركة:</strong> <?= htmlspecialchars($viewMsg['company'] ?? '–') ?></div>
    <div><strong>الهاتف:</strong> <a href="tel:<?= $viewMsg['phone'] ?>" dir="ltr" style="color:var(--primary)"><?= htmlspecialchars($viewMsg['phone'] ?? '–') ?></a></div>
    <div><strong>البريد:</strong> <a href="mailto:<?= $viewMsg['email'] ?>" style="color:var(--primary)"><?= htmlspecialchars($viewMsg['email'] ?? '–') ?></a></div>
    <div><strong>الخدمة:</strong> <?= htmlspecialchars($viewMsg['service'] ?? '–') ?></div>
    <div><strong>التاريخ:</strong> <?= date('d M Y – H:i', strtotime($viewMsg['created_at'])) ?></div>
  </div>
  <div style="background:var(--bg);border-radius:10px;padding:16px;margin-bottom:20px;">
    <strong style="font-size:0.85rem;color:var(--text-muted);">تفاصيل المشروع:</strong>
    <p style="margin-top:8px;font-size:0.92rem;line-height:1.7;"><?= nl2br(htmlspecialchars($viewMsg['details'] ?? 'لا توجد تفاصيل')) ?></p>
  </div>
  <form method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
    <input type="hidden" name="csrf_token" value="<?= csrf() ?>" />
    <input type="hidden" name="id" value="<?= $viewMsg['id'] ?>" />
    <input type="hidden" name="update_status" value="1" />
    <select name="status" class="form-control" style="width:auto;direction:rtl;padding:8px 12px;border-radius:8px;border:1.5px solid var(--border);font-family:Cairo,sans-serif;">
      <option value="new"      <?= $viewMsg['status']==='new'      ? 'selected':'' ?>>جديد</option>
      <option value="read"     <?= $viewMsg['status']==='read'     ? 'selected':'' ?>>مقروء</option>
      <option value="replied"  <?= $viewMsg['status']==='replied'  ? 'selected':'' ?>>تم الرد</option>
      <option value="archived" <?= $viewMsg['status']==='archived' ? 'selected':'' ?>>مؤرشف</option>
    </select>
    <button type="submit" class="btn-save" style="padding:8px 18px;font-size:0.85rem;">تحديث الحالة</button>
    <?php if ($viewMsg['phone']): ?>
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$viewMsg['phone']) ?>" target="_blank" class="btn-save" style="background:linear-gradient(135deg,#25D366,#128C7E);padding:8px 18px;font-size:0.85rem;">
      <i class="fa-brands fa-whatsapp"></i> رد واتساب
    </a>
    <?php endif; ?>
  </form>
</div>
<?php endif; ?>

<!-- Filter Tabs -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
  <?php
  $filters = [''=> 'الكل', 'new'=>'جديد', 'read'=>'مقروء', 'replied'=>'تم الرد', 'archived'=>'مؤرشف'];
  foreach ($filters as $f => $label):
  ?>
  <a href="contacts.php?filter=<?= $f ?>"
     style="padding:6px 16px;border-radius:99px;font-size:0.82rem;font-weight:700;border:1.5px solid <?= ($filter===$f)?'var(--primary)':'var(--border)' ?>;color:<?= ($filter===$f)?'#fff':'var(--text-muted)' ?>;background:<?= ($filter===$f)?'var(--primary)':'var(--card-bg)' ?>;">
    <?= $label ?>
  </a>
  <?php endforeach; ?>
</div>

<!-- Messages Table -->
<div class="card">
  <div class="card-title"><i class="fa-solid fa-inbox"></i> قائمة الرسائل (<?= count($messages) ?>)</div>
  <?php if (empty($messages)): ?>
    <p style="text-align:center;color:var(--text-muted);padding:32px;font-size:0.9rem;">لا توجد رسائل</p>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>الاسم</th><th>الشركة</th><th>الهاتف</th><th>الخدمة</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $msg): ?>
        <tr style="<?= $msg['status']==='new' ? 'font-weight:700;background:rgba(108,63,197,0.03);' : '' ?>">
          <td><?= $msg['id'] ?></td>
          <td><?= htmlspecialchars($msg['name']) ?></td>
          <td><?= htmlspecialchars($msg['company'] ?? '–') ?></td>
          <td dir="ltr"><?= htmlspecialchars($msg['phone'] ?? '–') ?></td>
          <td><?= htmlspecialchars($msg['service'] ?? '–') ?></td>
          <td><span class="badge badge-<?= $msg['status'] ?>"><?= ['new'=>'جديد','read'=>'مقروء','replied'=>'تم الرد','archived'=>'مؤرشف'][$msg['status']] ?? $msg['status'] ?></span></td>
          <td style="color:var(--text-muted);font-size:0.82rem;"><?= date('d M Y', strtotime($msg['created_at'])) ?></td>
          <td style="display:flex;gap:8px;align-items:center;">
            <a href="contacts.php?view=<?= $msg['id'] ?>&filter=<?= $filter ?>" style="color:var(--primary);font-weight:700;font-size:0.82rem;">عرض</a>
            <form method="POST" style="display:inline;" onsubmit="return confirm('حذف هذه الرسالة؟')">
              <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
              <input type="hidden" name="delete_id" value="<?= $msg['id'] ?>">
              <button type="submit" class="btn-danger" style="padding:4px 10px;font-size:0.78rem;">حذف</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
