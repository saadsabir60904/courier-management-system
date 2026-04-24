<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$search  = trim($_GET['search'] ?? '');
$perPage = 15;

$where  = '1=1';
$params = [];
if ($search) {
    $where .= ' AND (name LIKE ? OR email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$pg   = paginate($pdo, "SELECT COUNT(*) FROM users WHERE $where", $params, $perPage);
$stmt = $pdo->prepare("SELECT * FROM users WHERE $where ORDER BY created_at DESC LIMIT $perPage OFFSET {$pg['offset']}");
$stmt->execute($params);
$users = $stmt->fetchAll();

$pageTitle = 'Manage Customers';
$role      = 'admin';
$activeNav = 'manage_customers';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
  <h1>Customers <span style="font-size:1rem;color:var(--muted);font-weight:400;">(<?= number_format($pg['total']) ?>)</span></h1>
</div>

<div class="table-wrap">
  <div class="table-toolbar">
    <form method="GET" class="search-bar">
      <input type="text" name="search" placeholder="Search by name or email…" value="<?= e($search) ?>">
      <button type="submit" class="btn btn--outline btn--sm">Search</button>
      <?php if ($search): ?><a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_customers.php" class="btn btn--ghost btn--sm">Clear</a><?php endif; ?>
    </form>
    <span class="text-muted" style="font-size:.75rem;">View-only — customer records are managed by users themselves.</span>
  </div>
  <table>
    <thead>
      <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Registered</th></tr>
    </thead>
    <tbody>
    <?php if (empty($users)): ?>
      <tr><td colspan="5"><div class="empty-state"><div class="empty-state__icon">👥</div><p>No customers found.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($users as $i => $u): ?>
      <tr>
        <td style="color:var(--muted)"><?= $pg['offset'] + $i + 1 ?></td>
        <td style="font-weight:600;"><?= e($u['name']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e($u['phone'] ?? '—') ?></td>
        <td style="font-size:.75rem;"><?= fmtDate($u['created_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
  <?= renderPagination($pg, '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_customers.php' . ($search ? "?search=".urlencode($search) : '')) ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
