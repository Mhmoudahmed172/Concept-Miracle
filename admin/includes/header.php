<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'لوحة التحكم') ?> – Concept Miracle CMS</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    :root {
      --primary: #6c3fc5;
      --primary-light: #8b5cf6;
      --gradient: linear-gradient(135deg, #6c3fc5, #8b5cf6);
      --sidebar-w: 260px;
      --topbar-h: 64px;
      --bg: #f8f7ff;
      --card-bg: #fff;
      --border: rgba(108,63,197,0.1);
      --text: #1e1b2e;
      --text-muted: #7c7a8e;
      --radius: 14px;
      --shadow: 0 4px 20px rgba(108,63,197,0.08);
    }
    body { font-family: 'Cairo', sans-serif; background: var(--bg); color: var(--text); direction: rtl; min-height: 100vh; }
    a { text-decoration: none; color: inherit; }
    input, textarea, select, button { font-family: 'Cairo', sans-serif; }

    /* Sidebar */
    .sidebar {
      position: fixed; top:0; right:0; bottom:0;
      width: var(--sidebar-w); background: #fff;
      border-left: 1px solid var(--border);
      display: flex; flex-direction: column;
      z-index: 200; transition: 0.3s;
      overflow-y: auto;
    }
    .sidebar-header {
      padding: 20px 24px;
      display: flex; align-items: center; gap: 12px;
      border-bottom: 1px solid var(--border);
      flex-shrink: 0;
    }
    .sidebar-logo {
      width: 38px; height: 38px;
      background: var(--gradient);
      border-radius: 10px;
      display: flex; align-items:center; justify-content:center;
      color: #fff; font-size: 1rem;
    }
    .sidebar-brand { font-size: 0.95rem; font-weight: 900; color: var(--text); line-height: 1.2; }
    .sidebar-brand small { display:block; font-size: 0.7rem; color: var(--text-muted); font-weight: 400; }
    .sidebar-nav { padding: 16px 12px; flex: 1; }
    .nav-section-label {
      font-size: 0.72rem; font-weight: 700; color: var(--text-muted);
      text-transform: uppercase; letter-spacing: 0.05em;
      padding: 12px 12px 6px;
    }
    .nav-item {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 14px; border-radius: 10px;
      color: var(--text-muted); font-size: 0.9rem; font-weight: 600;
      transition: 0.2s; margin-bottom: 2px;
    }
    .nav-item:hover { background: rgba(108,63,197,0.06); color: var(--primary); }
    .nav-item.active { background: rgba(108,63,197,0.1); color: var(--primary); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.95rem; }
    .sidebar-footer { padding: 16px; border-top: 1px solid var(--border); flex-shrink: 0; }
    .sidebar-user {
      display: flex; align-items: center; gap: 12px;
      padding: 10px; border-radius: 10px;
      background: var(--bg);
    }
    .user-avatar {
      width: 36px; height: 36px;
      background: var(--gradient); color: #fff;
      border-radius: 50%; display: flex;
      align-items: center; justify-content: center;
      font-size: 0.85rem; font-weight: 700;
      flex-shrink: 0;
    }
    .user-info { flex:1; min-width:0; }
    .user-name { font-size: 0.88rem; font-weight: 700; color: var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .user-role { font-size: 0.72rem; color: var(--text-muted); }
    .logout-btn { color: #ef4444; font-size: 0.88rem; cursor:pointer; background:none; border:none; padding:4px; }
    .logout-btn:hover { color: #dc2626; }

    /* Top Bar */
    .topbar {
      position: fixed; top:0; left:0;
      right: var(--sidebar-w); height: var(--topbar-h);
      background: #fff; border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 28px; z-index: 100;
    }
    .topbar-title { font-size: 1.1rem; font-weight: 800; color: var(--text); }
    .topbar-actions { display: flex; gap: 12px; }
    .topbar-btn {
      padding: 8px 16px; border-radius: 8px;
      font-size: 0.85rem; font-weight: 600;
      background: rgba(108,63,197,0.08); color: var(--primary);
      border: none; cursor: pointer; transition: 0.2s;
      display: flex; align-items: center; gap: 6px;
    }
    .topbar-btn:hover { background: var(--primary); color: #fff; }

    /* Main Content */
    .main-content {
      margin-right: var(--sidebar-w);
      padding-top: var(--topbar-h);
      min-height: 100vh;
    }
    .page-content { padding: 28px; }

    /* Cards */
    .card {
      background: var(--card-bg); border: 1px solid var(--border);
      border-radius: var(--radius); padding: 24px;
      box-shadow: var(--shadow);
    }
    .card-title {
      font-size: 1.05rem; font-weight: 800; color: var(--text);
      margin-bottom: 20px; padding-bottom: 12px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; gap: 8px;
    }
    .card-title i { color: var(--primary); }

    /* Stats grid */
    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-box {
      background: var(--card-bg); border: 1px solid var(--border);
      border-radius: var(--radius); padding: 20px 24px;
      box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;
    }
    .stat-box-icon {
      width: 48px; height: 48px; background: var(--gradient);
      border-radius: 12px; display: flex; align-items:center; justify-content:center;
      color: #fff; font-size: 1.2rem; flex-shrink: 0;
    }
    .stat-box-num { font-size: 1.8rem; font-weight: 900; color: var(--text); line-height: 1; }
    .stat-box-label { font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; }

    /* Table */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      padding: 10px 14px; text-align: right;
      font-size: 0.8rem; font-weight: 700; color: var(--text-muted);
      background: var(--bg); border-bottom: 1px solid var(--border);
    }
    tbody td { padding: 12px 14px; font-size: 0.88rem; border-bottom: 1px solid var(--border); }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: rgba(108,63,197,0.03); }

    /* Badges */
    .badge {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 3px 10px; border-radius: 99px;
      font-size: 0.75rem; font-weight: 700;
    }
    .badge-new     { background: #f0fdf4; color: #16a34a; }
    .badge-read    { background: #eff6ff; color: #3b82f6; }
    .badge-replied { background: #f5f3ff; color: var(--primary); }
    .badge-archived{ background: #f9fafb; color: #6b7280; }

    /* Form elements (admin) */
    .admin-form .form-group { margin-bottom: 18px; }
    .admin-form label { display:block; font-size:0.85rem; font-weight:700; color:var(--text); margin-bottom:6px; }
    .admin-form .form-control {
      width:100%; padding: 10px 14px;
      border: 1.5px solid var(--border); border-radius: 10px;
      font-size: 0.9rem; color: var(--text); background: var(--bg);
      direction:rtl; transition: 0.2s;
    }
    .admin-form .form-control:focus { outline:none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108,63,197,0.1); }
    .btn-save {
      padding: 10px 24px; background: var(--gradient); color:#fff;
      border:none; border-radius:10px; font-size:0.9rem; font-weight:700;
      cursor:pointer; transition:0.2s; display:inline-flex; align-items:center; gap:8px;
    }
    .btn-save:hover { opacity:0.9; transform:translateY(-1px); }
    .btn-danger {
      padding: 8px 16px; background: #fef2f2; color:#dc2626;
      border: 1px solid #fecaca; border-radius:8px; font-size:0.85rem;
      font-weight:700; cursor:pointer; transition:0.2s;
    }
    .btn-danger:hover { background:#dc2626; color:#fff; }
    .alert-success { padding:12px 16px; background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; border-radius:10px; margin-bottom:16px; font-size:0.88rem; }
    .alert-error-a   { padding:12px 16px; background:#fef2f2; color:#dc2626; border:1px solid #fecaca; border-radius:10px; margin-bottom:16px; font-size:0.88rem; }

    /* Page title */
    .page-header { margin-bottom: 24px; }
    .page-header h2 { font-size: 1.4rem; font-weight: 900; color: var(--text); }
    .page-header p  { font-size: 0.9rem; color: var(--text-muted); margin-top: 4px; }

    /* Grid */
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    @media (max-width: 900px) {
      .sidebar { display: none; }
      .topbar  { right: 0; }
      .main-content { margin-right: 0; }
      .stats-row { grid-template-columns: 1fr 1fr; }
      .grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
      .stats-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo"><i class="fa-solid fa-bolt"></i></div>
    <div class="sidebar-brand">
      Concept Miracle
      <small>لوحة إدارة المحتوى</small>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">الرئيسية</div>
    <a href="dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-gauge-high"></i> لوحة التحكم
    </a>

    <div class="nav-section-label">المحتوى</div>
    <a href="settings.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-sliders"></i> إعدادات الموقع
    </a>
    <a href="services.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-gears"></i> إدارة الخدمات
    </a>
    <a href="blog.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'blog.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-newspaper"></i> المدونة
    </a>

    <div class="nav-section-label">التفاعل</div>
    <a href="contacts.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'contacts.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-envelope"></i> الرسائل الواردة
      <?php
        try {
          $db = getDB();
          $newCount = (int)$db->query("SELECT COUNT(*) FROM contact_submissions WHERE status='new'")->fetchColumn();
          if ($newCount > 0) echo "<span style='margin-right:auto;background:var(--primary);color:#fff;padding:2px 8px;border-radius:99px;font-size:0.72rem;'>$newCount</span>";
        } catch (Exception $e) {}
      ?>
    </a>

    <div class="nav-section-label">النظام</div>
    <a href="<?= SITE_URL ?>/index.html" target="_blank" class="nav-item">
      <i class="fa-solid fa-arrow-up-right-from-square"></i> عرض الموقع
    </a>
    <a href="logout.php" class="nav-item" style="color:#ef4444;">
      <i class="fa-solid fa-right-from-bracket"></i> تسجيل الخروج
    </a>
  </nav>

  <div class="sidebar-footer">
    <?php $user = getCurrentUser(); ?>
    <div class="sidebar-user">
      <div class="user-avatar"><?= mb_substr($user['fullname'], 0, 1, 'UTF-8') ?></div>
      <div class="user-info">
        <div class="user-name"><?= htmlspecialchars($user['fullname']) ?></div>
        <div class="user-role"><?= $user['role'] === 'super' ? 'مدير عام' : 'محرر' ?></div>
      </div>
    </div>
  </div>
</aside>

<!-- Top Bar -->
<div class="topbar">
  <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'لوحة التحكم') ?></div>
  <div class="topbar-actions">
    <a href="<?= SITE_URL ?>/index.html" target="_blank" class="topbar-btn">
      <i class="fa-solid fa-globe"></i> عرض الموقع
    </a>
  </div>
</div>

<!-- Main -->
<div class="main-content">
  <div class="page-content">
