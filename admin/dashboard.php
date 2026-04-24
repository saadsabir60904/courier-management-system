<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

// ── Stats ────────────────────────────────────────────────────────────────────
$stats = $pdo->query("
  SELECT
    COUNT(*) AS total,
    SUM(status='in_transit') AS in_transit,
    SUM(status='out_for_delivery') AS out_for_delivery,
    SUM(status='delivered') AS delivered,
    SUM(status='booked') AS booked
  FROM couriers
")->fetch();

$agentCount    = $pdo->query("SELECT COUNT(*) FROM agents")->fetchColumn();
$customerCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// ── Recent Shipments ─────────────────────────────────────────────────────────
$recent = $pdo->query("
  SELECT c.*, a.name AS agent_name
  FROM couriers c
  LEFT JOIN agents a ON c.agent_id = a.id
  ORDER BY c.created_at DESC
  LIMIT 10
")->fetchAll();

$pageTitle = 'Dashboard';
$role      = 'admin';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<!-- Stat Cards -->
<div class="stats-grid">
  <div class="stat-card" data-aos="fade-up">
    <span class="stat-card__icon">📦</span>
    <div class="stat-card__value" data-count="<?= $stats['total'] ?>">0</div>
    <div class="stat-card__label">Total Shipments</div>
  </div>
  <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
    <span class="stat-card__icon">🔄</span>
    <div class="stat-card__value" data-count="<?= (int)$stats['in_transit'] + (int)$stats['out_for_delivery'] ?>">0</div>
    <div class="stat-card__label">In Progress</div>
  </div>
  <div class="stat-card stat-card--success" data-aos="fade-up" data-aos-delay="200">
    <span class="stat-card__icon">✅</span>
    <div class="stat-card__value" data-count="<?= $stats['delivered'] ?>">0</div>
    <div class="stat-card__label">Delivered</div>
  </div>
  <div class="stat-card stat-card--info" data-aos="fade-up" data-aos-delay="300">
    <span class="stat-card__icon">👤</span>
    <div class="stat-card__value" data-count="<?= $agentCount ?>">0</div>
    <div class="stat-card__label">Total Agents</div>
  </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions mb-2" data-aos="fade-up" data-aos-delay="400" style="display:flex;gap:1rem;flex-wrap:wrap;">
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/new_courier.php"      class="btn btn--primary">＋ New Courier</a>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php"    class="btn btn--outline">≡ View All</a>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/create_agent.php"     class="btn btn--ghost">＋ Add Agent</a>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/download_report.php"  class="btn btn--ghost">⬇ Report</a>
</div>

<!-- Recent Shipments Table -->
<div class="section-header" data-aos="fade-up" data-aos-delay="500">
  <h2>Recent Shipments</h2>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php" class="btn btn--ghost btn--sm">View All →</a>
</div>
<div class="table-wrap" data-aos="fade-up" data-aos-delay="600">
  <table>
    <thead>
      <tr>
        <th>Consignment No</th>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Route</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($recent)): ?>
      <tr><td colspan="8"><div class="empty-state"><div class="empty-state__icon">📭</div><p>No shipments yet.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($recent as $r): ?>
      <tr>
        <td><span class="text-accent" style="font-weight:600;font-size:0.8rem;"><?= e($r['consignment_no']) ?></span></td>
        <td><?= e($r['sender_name']) ?></td>
        <td><?= e($r['receiver_name']) ?></td>
        <td style="font-size:.72rem;color:var(--muted);"><?= e($r['sender_city']) ?> → <?= e($r['receiver_city']) ?></td>
        <td><span class="badge badge--<?= explode('_',$r['status'])[0] ?>"><?= statusBadge($r['status']) ?></span></td>
        <td style="font-size:.75rem;"><?= fmtDate($r['created_at']) ?></td>
        <td class="actions">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/edit_courier.php?id=<?= $r['id'] ?>" class="btn btn--ghost btn--sm">Edit</a>
          <form method="POST" action="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/delete_courier.php" style="display:inline;" onsubmit="return confirmDelete()">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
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
