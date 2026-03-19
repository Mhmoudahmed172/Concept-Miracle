<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'المدونة';
$success = '';
$error = '';

try {
    $db = getDB();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        if (isset($_POST['save_post'])) {
            $id          = (int)($_POST['id'] ?? 0);
            $title       = trim($_POST['title'] ?? '');
            $slug        = trim($_POST['slug'] ?? '');
            $excerpt     = trim($_POST['excerpt'] ?? '');
            $content     = trim($_POST['content'] ?? '');
            $meta_title  = trim($_POST['meta_title'] ?? '');
            $meta_desc   = trim($_POST['meta_desc'] ?? '');
            $published   = isset($_POST['is_published']) ? 1 : 0;

            if (empty($title)) { $error = 'يرجى إدخال عنوان المقال'; }
            else {
                if (empty($slug)) $slug = strtolower(preg_replace('/\s+/', '-', $title));
                if ($id) {
                    $db->prepare("UPDATE blog_posts SET title=?,slug=?,excerpt=?,content=?,meta_title=?,meta_desc=?,is_published=?,published_at=? WHERE id=?")
                       ->execute([$title,$slug,$excerpt,$content,$meta_title,$meta_desc,$published,$published?date('Y-m-d H:i:s'):null,$id]);
                    $success = 'تم تحديث المقال.';
                } else {
                    $db->prepare("INSERT INTO blog_posts (title,slug,excerpt,content,meta_title,meta_desc,is_published,published_at) VALUES (?,?,?,?,?,?,?,?)")
                       ->execute([$title,$slug,$excerpt,$content,$meta_title,$meta_desc,$published,$published?date('Y-m-d H:i:s'):null]);
                    $success = 'تمت إضافة المقال.';
                }
            }
        }
        if (isset($_POST['delete_id'])) {
            $db->prepare("DELETE FROM blog_posts WHERE id=?")->execute([(int)$_POST['delete_id']]);
            $success = 'تم حذف المقال.';
        }
    }

    $editId = (int)($_GET['edit'] ?? 0);
    $editPost = null;
    if ($editId) {
        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id=? LIMIT 1");
        $stmt->execute([$editId]);
        $editPost = $stmt->fetch();
    }

    $posts = $db->query("SELECT id,title,slug,is_published,created_at FROM blog_posts ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    $posts = [];
    $error = $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>إدارة المدونة</h2>
  <p>أضف وعدّل مقالات المدونة (مستقبلي)</p>
</div>

<?php if ($success): ?>
<div class="alert-success" style="margin-bottom:16px;"><i class="fa-solid fa-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert-error-a" style="margin-bottom:16px;"><i class="fa-solid fa-xmark"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-title">
    <i class="fa-solid fa-<?= $editPost ? 'pen' : 'plus' ?>"></i>
    <?= $editPost ? 'تعديل المقال' : 'إضافة مقال جديد' ?>
  </div>
  <form method="POST" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= csrf() ?>" />
    <input type="hidden" name="save_post" value="1" />
    <?php if ($editPost): ?><input type="hidden" name="id" value="<?= $editPost['id'] ?>" /><?php endif; ?>

    <div class="grid-2">
      <div class="form-group">
        <label>عنوان المقال *</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($editPost['title']??'') ?>" required />
      </div>
      <div class="form-group">
        <label>الرابط (Slug)</label>
        <input type="text" name="slug" class="form-control" placeholder="my-post-slug" dir="ltr" value="<?= htmlspecialchars($editPost['slug']??'') ?>" />
      </div>
    </div>
    <div class="form-group">
      <label>مقتطف / وصف مختصر</label>
      <textarea name="excerpt" class="form-control" rows="2"><?= htmlspecialchars($editPost['excerpt']??'') ?></textarea>
    </div>
    <div class="form-group">
      <label>محتوى المقال</label>
      <textarea name="content" class="form-control" rows="6" placeholder="اكتب محتوى المقال هنا..."><?= htmlspecialchars($editPost['content']??'') ?></textarea>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label>عنوان Meta (SEO)</label>
        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($editPost['meta_title']??'') ?>" />
      </div>
      <div class="form-group">
        <label>وصف Meta (SEO)</label>
        <input type="text" name="meta_desc" class="form-control" value="<?= htmlspecialchars($editPost['meta_desc']??'') ?>" />
      </div>
    </div>
    <div class="form-group" style="display:flex;align-items:center;gap:10px;">
      <input type="checkbox" name="is_published" id="is_pub" <?= ($editPost['is_published']??0) ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--primary);" />
      <label for="is_pub" style="margin:0;">نشر المقال (مرئي للزوار)</label>
    </div>
    <button type="submit" class="btn-save">
      <i class="fa-solid fa-floppy-disk"></i>
      <?= $editPost ? 'حفظ التعديلات' : 'إضافة المقال' ?>
    </button>
    <?php if ($editPost): ?>
    <a href="blog.php" class="btn-danger" style="margin-right:8px;display:inline-flex;align-items:center;gap:4px;"><i class="fa-solid fa-xmark"></i> إلغاء</a>
    <?php endif; ?>
  </form>
</div>

<!-- Posts List -->
<div class="card">
  <div class="card-title"><i class="fa-solid fa-newspaper"></i> المقالات (<?= count($posts) ?>)</div>
  <?php if (empty($posts)): ?>
    <p style="text-align:center;color:var(--text-muted);padding:24px;">لا توجد مقالات بعد</p>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>العنوان</th><th>الرابط</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
      <tbody>
        <?php foreach ($posts as $post): ?>
        <tr>
          <td><?= $post['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($post['title']) ?></td>
          <td dir="ltr" style="font-size:0.8rem;color:var(--text-muted);"><?= htmlspecialchars($post['slug']) ?></td>
          <td><span class="badge" style="background:<?= $post['is_published'] ? '#f0fdf4;color:#16a34a' : '#fef9c3;color:#a16207' ?>"><?= $post['is_published'] ? 'منشور' : 'مسودة' ?></span></td>
          <td style="font-size:0.82rem;color:var(--text-muted);"><?= date('d M Y', strtotime($post['created_at'])) ?></td>
          <td style="display:flex;gap:8px;">
            <a href="blog.php?edit=<?= $post['id'] ?>" style="color:var(--primary);font-weight:700;font-size:0.82rem;">تعديل</a>
            <form method="POST" style="display:inline;" onsubmit="return confirm('حذف هذا المقال؟')">
              <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
              <input type="hidden" name="delete_id" value="<?= $post['id'] ?>">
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
