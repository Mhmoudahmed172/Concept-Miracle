<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تسجيل الدخول – لوحة تحكم Concept Miracle</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    :root {
      --primary: #6c3fc5;
      --primary-light: #8b5cf6;
      --gradient: linear-gradient(135deg, #6c3fc5 0%, #8b5cf6 100%);
    }
    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(160deg, #faf8ff 0%, #f0ebff 50%, #e8f4ff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      direction: rtl;
    }
    .login-wrap {
      width: 100%;
      max-width: 440px;
      padding: 24px;
    }
    .login-logo {
      text-align: center;
      margin-bottom: 32px;
    }
    .logo-icon-lg {
      width: 72px; height: 72px;
      background: var(--gradient);
      border-radius: 20px;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem; color: #fff;
      margin: 0 auto 12px;
      box-shadow: 0 8px 32px rgba(108,63,197,0.35);
    }
    .login-logo h1 { font-size: 1.5rem; font-weight: 900; color: #1e1b2e; }
    .login-logo p  { font-size: 0.85rem; color: #7c7a8e; margin-top: 4px; }
    .login-card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(108,63,197,0.1);
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 16px 48px rgba(108,63,197,0.12);
    }
    .login-card h2 { font-size: 1.3rem; font-weight: 800; color: #1e1b2e; margin-bottom: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-group label {
      display: block; font-size: 0.88rem; font-weight: 700;
      color: #1e1b2e; margin-bottom: 8px;
    }
    .input-wrap { position: relative; }
    .input-wrap i {
      position: absolute; top: 50%; transform: translateY(-50%);
      right: 14px; color: #9ca3af; font-size: 0.95rem;
    }
    .form-control {
      width: 100%; padding: 13px 42px 13px 16px;
      border: 1.5px solid rgba(108,63,197,0.15);
      border-radius: 12px; font-family: 'Cairo', sans-serif;
      font-size: 0.95rem; color: #1e1b2e;
      background: #fff; transition: 0.2s;
      direction: rtl;
    }
    .form-control:focus {
      outline: none; border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(108,63,197,0.1);
    }
    .btn-login {
      width: 100%; padding: 14px;
      background: var(--gradient); color: #fff;
      border: none; border-radius: 12px;
      font-family: 'Cairo', sans-serif; font-size: 1rem; font-weight: 700;
      cursor: pointer; transition: 0.3s; display: flex;
      align-items: center; justify-content: center; gap: 8px;
      box-shadow: 0 4px 20px rgba(108,63,197,0.4);
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(108,63,197,0.5); }
    .alert {
      padding: 12px 16px; border-radius: 10px; font-size: 0.9rem;
      margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
    }
    .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .footer-link { text-align: center; margin-top: 20px; }
    .footer-link a { color: var(--primary); font-size: 0.88rem; text-decoration: none; }
    .footer-link a:hover { text-decoration: underline; }
  </style>
</head>
<body>
<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . adminUrl('dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'طلب غير صالح. يرجى إعادة المحاولة.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (adminLogin($username, $password)) {
            header('Location: ' . adminUrl('dashboard.php'));
            exit;
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    }
}
?>

<div class="login-wrap">
  <div class="login-logo">
    <div class="logo-icon-lg"><i class="fa-solid fa-bolt"></i></div>
    <h1>Concept Miracle</h1>
    <p>لوحة إدارة المحتوى</p>
  </div>

  <div class="login-card">
    <h2>تسجيل الدخول</h2>

    <?php if ($error): ?>
    <div class="alert alert-error">
      <i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?= csrf() ?>" />

      <div class="form-group">
        <label for="loginUsername">اسم المستخدم</label>
        <div class="input-wrap">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="loginUsername" name="username" class="form-control"
                 placeholder="أدخل اسم المستخدم" required autocomplete="username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />
        </div>
      </div>

      <div class="form-group">
        <label for="loginPassword">كلمة المرور</label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="loginPassword" name="password" class="form-control"
                 placeholder="أدخل كلمة المرور" required autocomplete="current-password" />
        </div>
      </div>

      <button type="submit" class="btn-login">
        <i class="fa-solid fa-right-to-bracket"></i>
        دخول
      </button>
    </form>

    <div class="footer-link">
      <a href="../index.html"><i class="fa-solid fa-arrow-right"></i> العودة للموقع</a>
    </div>
  </div>
</div>
</body>
</html>
