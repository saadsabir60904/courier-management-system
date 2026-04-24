<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
redirectIfUser();
$pageTitle = 'User Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  validateCsrf();
  require_once __DIR__ . '/../db/connect.php';
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email && $password) {
    $stmt = $pdo->prepare('SELECT id, password_hash, name FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      setFlash('success', 'Logged in successfully.');
      header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/dashboard.php');
      exit;
    }
  }
  $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $pageTitle ?> | CMS</title>
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=IBM+Plex+Mono:wght@400;500&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <link rel="stylesheet"
    href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/style.css">
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: radial-gradient(ellipse 70% 50% at 50% 0%, rgba(245, 158, 11, .1) 0%, transparent 70%), var(--bg);
      position: relative;
      overflow: hidden;
    }

    #particles-js {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      z-index: 1;
    }

    .login-wrap {
      width: 100%;
      max-width: 420px;
      padding: 1rem;
      position: relative;
      z-index: 10;
    }

    .login-card {
      background: rgba(10, 10, 10, 0.65);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 2.5rem 2rem;
      box-shadow: var(--shadow-lg), 0 0 40px rgba(0,0,0,0.5);
    }

    .login-brand {
      text-align: center;
      margin-bottom: 2rem;
    }

    .login-brand .mark {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--accent);
      letter-spacing: .08em;
    }

    .login-brand .role-tag {
      display: inline-block;
      margin-top: .4rem;
      font-size: .68rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--muted);
      border: 1px solid var(--border);
      padding: .2rem .75rem;
      border-radius: 999px;
    }

    .login-title {
      font-size: 1.5rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 1.5rem;
      color: var(--text);
    }

    .err {
      background: rgba(239, 68, 68, .1);
      border: 1px solid rgba(239, 68, 68, .3);
      color: #F87171;
      border-radius: var(--radius);
      padding: .75rem 1rem;
      margin-bottom: 1rem;
      font-size: .8rem;
    }
  </style>
</head>

<body>
  <!-- Page Wipe Overlay -->
  <div id="pageWipe" style="transform:translateX(-101%)">
    <span class="page-wipe__logo">⧡ CMS</span>
  </div>
  <div id="particles-js"></div>
  <div class="login-wrap" style="position:relative; z-index:10;">
    <div class="login-card" data-aos="fade-up">
      <div class="login-brand">
        <div class="mark">⬡ CMS</div>
        <div class="role-tag">Customer Portal</div>
      </div>
      <h1 class="login-title">Sign In</h1>
      <?php if ($error): ?>
        <div class="err">✖ <?= e($error) ?></div><?php endif; ?>
      <form method="POST" action="" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group" style="margin-bottom:1rem;">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="you@example.com" required autofocus
            value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;padding:.75rem;">Sign In
          →</button>
      </form>
      <p style="text-align:center;margin-top:1.25rem;font-size:.75rem;color:var(--muted);">
        Don't have an account? <a
          href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/register.php"
          style="color:var(--text);font-weight:600;">Register</a>
      </p>
      <div style="margin-top:1.25rem;">
        <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/index.php"
           class="btn btn--outline"
           style="width:100%;justify-content:center;padding:.6rem;font-size:.82rem;opacity:.7;transition:opacity .2s,border-color .2s;"
           onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.7'">
          ← Back to Portal Selection
        </a>
      </div>
    </div>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js" defer></script>
  <script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/main.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof AOS !== 'undefined') AOS.init({ once: true, duration: 800 });
    });
  </script>
</body>

</html>