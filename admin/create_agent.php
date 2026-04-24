<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $city     = trim($_POST['branch_city'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name)     $errors[] = 'Agent name is required.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!$city)     $errors[] = 'Branch city is required.';
    if (!$username || strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
    if (!$password || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (empty($errors)) {
        // Check username/email uniqueness
        $check = $pdo->prepare("SELECT id FROM agents WHERE username=? OR email=?");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $errors[] = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO agents (username, password_hash, name, email, phone, branch_city) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$username, $hash, $name, $email, $phone, $city]);
            setFlash('success', "Agent '{$name}' created successfully.");
            header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php');
            exit;
        }
    }
}

$pageTitle = 'Create Agent';
$role      = 'admin';
$activeNav = 'create_agent';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div><?php endif; ?>

<div class="section-header"><h1>Create New Agent</h1></div>

<form method="POST" action="">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="form-card">
    <div class="form-section">
      <div class="form-section__title">👤 Agent Information</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="name">Full Name *</label>
          <input type="text" id="name" name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="0300-0000000" value="<?= e($_POST['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="branch_city">Branch City *</label>
          <input type="text" id="branch_city" name="branch_city" placeholder="Karachi" value="<?= e($_POST['branch_city'] ?? '') ?>" required>
        </div>
      </div>
    </div>
    <div class="form-section">
      <div class="form-section__title">🔑 Login Credentials</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="username">Username *</label>
          <input type="text" id="username" name="username" autocomplete="off" value="<?= e($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="password">Password * <span style="color:var(--muted);font-size:.68rem;">(min. 6 chars)</span></label>
          <input type="password" id="password" name="password" autocomplete="new-password" required>
        </div>
      </div>
    </div>
    <div class="form-section" style="border-top:none;">
      <button type="submit" class="btn btn--primary btn--lg">Create Agent →</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php" class="btn btn--ghost btn--lg">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
