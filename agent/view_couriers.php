<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city   = $_SESSION['agent_city'];
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$where  = '(c.sender_city = ? OR c.receiver_city = ?)';
$params = [$city, $city];

if ($search) {
    $where .= ' AND (c.consignment_no LIKE ? OR c.sender_name LIKE ? OR c.receiver_name LIKE ?)';
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($status) { $where .= ' AND c.status = ?'; $params[] = $status; }

$pg   = paginate($pdo, "SELECT COUNT(*) FROM couriers c WHERE $where", $params);
$stmt = $pdo->prepare("SELECT c.*, a.name AS agent_name FROM couriers c LEFT JOIN agents a ON c.agent_id=a.id WHERE $where ORDER BY c.created_at DESC LIMIT 15 OFFSET {$pg['offset']}");
$stmt->execute($params);
$couriers = $stmt->fetchAll();

$pageTitle = 'Branch Couriers';
$role      = 'agent';
$activeNav = 'view_couriers';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
  <h1>Branch Couriers <span style="font-size:1rem;color:var(--muted);font-weight:400;">(<?= number_format($pg['total']) ?>)</span></h1>
  <div style="display:flex;gap:.5rem;">
    <span class="tag text-accent"><?= e($city) ?></span>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/new_courier.php" class="btn btn--primary btn--sm">＋ New</a>
  </div>
</div>

<div class="table-wrap">
  <div class="table-toolbar">
    <form method="GET" class="search-bar">
      <input type="text" name="search" placeholder="Search…" value="<?= e($search) ?>">
      <select name="status">
        <option value="">All Statuses</option>
        <?php foreach (['booked','in_transit','out_for_delivery','delivered'] as $s): ?>
          <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn--outline btn--sm">Filter</button>
      <?php if ($search||$status): ?><a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php" class="btn btn--ghost btn--sm">Clear</a><?php endif; ?>
    </form>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/download_report.php" class="btn btn--ghost btn--sm">⬇ Export</a>
  </div>
  <table>
    <thead>
      <tr><th>Consignment No</th><th>Sender</th><th>Receiver</th><th>From</th><th>To</th><th>Type</th><th>Status</th><th>Date</th><th>Charges</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if (empty($couriers)): ?>
      <tr><td colspan="10"><div class="empty-state"><div class="empty-state__icon">📭</div><p>No couriers found.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($couriers as $c): ?>
      <tr>
        <td><span class="text-accent" style="font-weight:600;font-size:.8rem;"><?= e($c['consignment_no']) ?></span></td>
        <td><?= e($c['sender_name']) ?></td>
        <td><?= e($c['receiver_name']) ?></td>
        <td style="color:var(--muted);font-size:.78rem;"><?= e($c['sender_city']) ?></td>
        <td style="color:var(--muted);font-size:.78rem;"><?= e($c['receiver_city']) ?></td>
        <td><span class="tag"><?= e($c['courier_type']) ?></span></td>
        <td><?= statusBadge($c['status']) ?></td>
        <td style="font-size:.75rem;"><?= fmtDate($c['created_at']) ?></td>
        <td class="text-accent" style="font-weight:600;">PKR <?= number_format($c['charges'],0) ?></td>
        <td class="actions">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/edit_courier.php?id=<?= $c['id'] ?>" class="btn btn--ghost btn--sm">Edit</a>
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/send_sms.php?courier_id=<?= $c['id'] ?>" class="btn btn--ghost btn--sm">SMS</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
  <?php
  $qs = http_build_query(array_filter(['search'=>$search,'status'=>$status]));
  echo renderPagination($pg, '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php' . ($qs ? "?$qs" : ''));
  ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
