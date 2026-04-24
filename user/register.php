<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
redirectIfUser();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    require_once __DIR__ . '/../db/connect.php';

    $name    = trim($_POST['name']             ?? '');
    $email   = trim($_POST['email']            ?? '');
    $phone   = trim($_POST['phone']            ?? '');
    $pw      = $_POST['password']              ?? '';
    $pwConf  = $_POST['confirm_password']      ?? '';

    if (strlen($name) < 2)                              $errors[] = 'Name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Valid email address required.';
    if (!preg_match('/^[\d\-\+\s]{7,20}$/', $phone))   $errors[] = 'Valid phone number required.';
    if (strlen($pw) < 6)                                $errors[] = 'Password must be at least 6 characters.';
    if ($pw !== $pwConf)                                $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($pw, PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users (name,email,phone,password_hash) VALUES (?,?,?,?)")
                ->execute([$name,$email,$phone,$hash]);
            setFlash('success','Account created! Please log in.');
            header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
$role      = 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register | CMS</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=IBM+Plex+Mono:wght@400;500&display=swap">
  <link rel="stylesheet" href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/style.css">
  <link rel="stylesheet" href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/user.css">
  <style>
    body{background:var(--bg);}
    .reg-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;}
    .reg-card{width:100%;max-width:520px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:2.5rem 2rem;box-shadow:var(--shadow-lg);}
    .reg-brand{text-align:center;margin-bottom:2rem;}
    .reg-brand .mark{font-family:'Barlow Condensed',sans-serif;font-size:2rem;font-weight:800;color:var(--accent);letter-spacing:.08em;}
    .reg-brand .sub{font-size:.7rem;color:var(--muted);letter-spacing:.16em;text-transform:uppercase;margin-top:.3rem;}
  </style>
</head>
<body>
<?php if (!empty($_SESSION['flash'])): ?>
  <div style="position:fixed;top:1rem;right:1rem;z-index:999;"><?= renderFlash() ?></div>
<?php endif; ?>
<div class="reg-wrap page-content">
  <div class="reg-card">
    <div class="reg-brand">
      <div class="mark">⬡ CMS</div>
      <div class="sub">Create Your Account</div>
    </div>
    <?php if ($errors): ?>
      <div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div>
    <?php endif; ?>
    <form method="POST" id="registerForm" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group" style="margin-bottom:.85rem;">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" placeholder="Muhammad Bilal" value="<?= e($_POST['name'] ?? '') ?>" required autofocus>
      </div>
      <div class="form-group" style="margin-bottom:.85rem;">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" placeholder="you@email.com" value="<?= e($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group" style="margin-bottom:.85rem;">
        <label for="phone">Phone Number *</label>
        <input type="tel" id="phone" name="phone" placeholder="0300-0000000" value="<?= e($_POST['phone'] ?? '') ?>" required>
      </div>
      <div class="form-group" style="margin-bottom:.85rem;">
        <label for="password">Password * <span style="color:var(--muted);font-size:.68rem;">(min. 6 chars)</span></label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <div class="form-group" style="margin-bottom:1.5rem;">
        <label for="confirm_password">Confirm Password *</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;padding:.75rem;">Create Account →</button>
    </form>
    <p style="text-align:center;margin-top:1.25rem;font-size:.78rem;color:var(--muted);">
      Already have an account? <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/login.php" style="color:var(--text);font-weight:600;">Sign In</a>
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
<script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/main.js"></script>
<script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/user.js"></script>
</body>
</html>
