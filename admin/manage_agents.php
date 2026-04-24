<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

// ── Handle inline status toggle ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    validateCsrf();
    $agId    = (int)$_POST['agent_id'];
    $newStat = ($_POST['current_status'] === 'active') ? 'inactive' : 'active';
    $pdo->prepare("UPDATE agents SET status=? WHERE id=?")->execute([$newStat, $agId]);
    setFlash('success', "Agent status updated to {$newStat}.");
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php');
    exit;
}

// ── Handle delete ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_agent'])) {
    validateCsrf();
    $agId = (int)$_POST['agent_id'];
    $pdo->prepare("DELETE FROM agents WHERE id=?")->execute([$agId]);
    setFlash('success', 'Agent deleted.');
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php');
    exit;
}

// ── Handle edit (inline, via GET ?edit=ID then POST) ─────────────────────────
$editAgent = null;
$errors    = [];
if (isset($_GET['edit'])) {
    $eId = (int)$_GET['edit'];
    $s   = $pdo->prepare("SELECT * FROM agents WHERE id=?");
    $s->execute([$eId]);
    $editAgent = $s->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_agent'])) {
    validateCsrf();
    $agId   = (int)$_POST['agent_id'];
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $city   = trim($_POST['branch_city'] ?? '');
    $status = $_POST['status'] ?? 'active';
    $pw     = $_POST['password'] ?? '';

    if (!$name)  $errors[] = 'Name required.';
    if (!$email) $errors[] = 'Email required.';
    if (!$city)  $errors[] = 'Branch city required.';

    // Check email uniqueness — exclude the current agent so unchanged emails don't conflict
    if ($email) {
        $chk = $pdo->prepare("SELECT id FROM agents WHERE email = ? AND id != ?");
        $chk->execute([$email, $agId]);
        if ($chk->fetch()) {
            $errors[] = 'That email is already used by another agent.';
        }
    }

    if (empty($errors)) {
        if ($pw) {
            $hash = password_hash($pw, PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE agents SET name=?,email=?,phone=?,branch_city=?,status=?,password_hash=? WHERE id=?")
                ->execute([$name,$email,$phone,$city,$status,$hash,$agId]);
        } else {
            $pdo->prepare("UPDATE agents SET name=?,email=?,phone=?,branch_city=?,status=? WHERE id=?")
                ->execute([$name,$email,$phone,$city,$status,$agId]);
        }
        setFlash('success','Agent updated successfully.');
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php');
        exit;
    }

    // Re-fetch edit agent so the form re-renders correctly on validation error
    $s = $pdo->prepare("SELECT * FROM agents WHERE id=?");
    $s->execute([$agId]);
    $editAgent = $s->fetch();
}

$agents    = $pdo->query("SELECT a.*, (SELECT COUNT(*) FROM couriers WHERE agent_id=a.id) AS courier_count FROM agents a ORDER BY a.branch_city, a.name")->fetchAll();
$pageTitle = 'Manage Agents';
$role      = 'admin';
$activeNav = 'manage_agents';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
  <h1>Manage Agents</h1>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/create_agent.php" class="btn btn--primary">＋ New Agent</a>
</div>

<?php if ($editAgent): ?>
<!-- Edit Form -->
<div class="form-card" style="margin-bottom:1.5rem;border-color:var(--accent);">
  <div class="form-section__title" style="margin-bottom:1rem;">✏ Edit Agent: <?= e($editAgent['name']) ?></div>
  <?php if ($errors): ?><div class="flash flash--error" style="margin-bottom:.75rem;"><span class="flash__icon">✖</span><div><?= implode(', ',array_map('htmlspecialchars',$errors)) ?></div></div><?php endif; ?>
  <form method="POST" action="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="agent_id"  value="<?= $editAgent['id'] ?>">
    <input type="hidden" name="save_agent" value="1">
    <div class="form-grid">
      <div class="form-group"><label>Full Name</label><input type="text" name="name" value="<?= e($_POST['name'] ?? $editAgent['name']) ?>" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? $editAgent['email']) ?>" required></div>
      <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?= e($_POST['phone'] ?? $editAgent['phone']) ?>"></div>
      <div class="form-group"><label>Branch City</label><input type="text" name="branch_city" value="<?= e($_POST['branch_city'] ?? $editAgent['branch_city']) ?>" required></div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="active"   <?= ($editAgent['status']==='active'  ?'selected':'') ?>>Active</option>
          <option value="inactive" <?= ($editAgent['status']==='inactive'?'selected':'') ?>>Inactive</option>
        </select>
      </div>
      <div class="form-group"><label>New Password <span style="color:var(--muted);font-size:.68rem;">(leave blank to keep)</span></label><input type="password" name="password" autocomplete="new-password"></div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.65rem;">
      <button type="submit" class="btn btn--primary">Save Changes</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php" class="btn btn--ghost">Cancel</a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Phone</th>
        <th>Branch City</th><th>Couriers</th><th>Status</th><th>Joined</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($agents)): ?>
      <tr><td colspan="9"><div class="empty-state"><div class="empty-state__icon">👤</div><p>No agents found.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($agents as $i => $ag): ?>
      <tr>
        <td style="color:var(--muted)"><?= $i+1 ?></td>
        <td style="font-weight:600;"><?= e($ag['name']) ?></td>
        <td style="font-size:.78rem;"><?= e($ag['email']) ?></td>
        <td style="font-size:.78rem;"><?= e($ag['phone'] ?? '—') ?></td>
        <td><span class="tag"><?= e($ag['branch_city']) ?></span></td>
        <td><?= number_format($ag['courier_count']) ?></td>
        <td>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="csrf_token"      value="<?= csrfToken() ?>">
            <input type="hidden" name="agent_id"        value="<?= $ag['id'] ?>">
            <input type="hidden" name="current_status"  value="<?= $ag['status'] ?>">
            <input type="hidden" name="toggle_status"   value="1">
            <button type="submit" class="badge <?= $ag['status']==='active' ? 'badge--delivered' : 'badge--booked' ?>" style="cursor:pointer;border:none;background:inherit;">
              <?= $ag['status']==='active' ? '● Active' : '○ Inactive' ?>
            </button>
          </form>
        </td>
        <td style="font-size:.75rem;"><?= fmtDate($ag['created_at']) ?></td>
        <td class="actions">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php?edit=<?= $ag['id'] ?>" class="btn btn--ghost btn--sm">Edit</a>
          <form method="POST" style="display:inline;" onsubmit="return confirmDelete('Delete this agent?')">
            <input type="hidden" name="csrf_token"   value="<?= csrfToken() ?>">
            <input type="hidden" name="agent_id"     value="<?= $ag['id'] ?>">
            <input type="hidden" name="delete_agent" value="1">
            <button type="submit" class="btn btn--danger btn--sm">Del</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
