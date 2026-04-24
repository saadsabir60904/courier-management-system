<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city = $_SESSION['agent_city'];

// Stats for this agent's branch city
$stats = $pdo->prepare("
  SELECT
    COUNT(*) AS total,
    SUM(status='booked') AS booked,
    SUM(status='in_transit') AS in_transit,
    SUM(status='out_for_delivery') AS out_for_delivery,
    SUM(status='delivered') AS delivered
  FROM couriers
  WHERE sender_city = ? OR receiver_city = ?
");
$stats->execute([$city, $city]);
$stats = $stats->fetch();

// Recent couriers for this branch
$recent = $pdo->prepare("
  SELECT c.*, a.name AS agent_name
  FROM couriers c
  LEFT JOIN agents a ON c.agent_id = a.id
  WHERE c.sender_city = ? OR c.receiver_city = ?
  ORDER BY c.created_at DESC
  LIMIT 8
");
$recent->execute([$city, $city]);
$recent = $recent->fetchAll();

$pageTitle = 'Dashboard';
$role      = 'agent';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<!-- Stat Cards -->
<div class="stats-grid">
  <div class="stat-card" data-aos="fade-up">
    <span class="stat-card__icon">🏢</span>
    <div class="stat-card__value" data-count="<?= $stats['total'] ?>">0</div>
    <div class="stat-card__label">Branch Shipments</div>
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
</div>

<!-- Quick Actions -->
<div class="quick-actions mb-2" data-aos="fade-up" data-aos-delay="300" style="display:flex;gap:1rem;flex-wrap:wrap;">
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/new_courier.php"   class="btn btn--primary">＋ Book Courier</a>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php" class="btn btn--outline">≡ Branch Couriers</a>
</div>

<!-- Recent Shipments -->
<div class="section-header" data-aos="fade-up" data-aos-delay="400">
  <h2>Recent Dispatches (<?= e($city) ?>)</h2>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php" class="btn btn--ghost btn--sm">View All →</a>
</div>
<div class="table-wrap" data-aos="fade-up" data-aos-delay="500">
  <table>
    <thead>
      <tr>
        <th>Consignment No</th>
        <th>Route</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($recent)): ?>
      <tr><td colspan="4"><div class="empty-state"><div class="empty-state__icon">📭</div><p>No shipments connected to this branch yet.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($recent as $r): ?>
      <tr>
        <td><span class="text-accent" style="font-weight:600;font-size:0.8rem;"><?= e($r['consignment_no']) ?></span></td>
        <td style="font-size:.72rem;color:var(--muted);"><?= e($r['sender_city']) ?> → <?= e($r['receiver_city']) ?></td>
        <td><span class="badge badge--<?= explode('_',$r['status'])[0] ?>"><?= statusBadge($r['status']) ?></span></td>
        <td class="actions">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/edit_courier.php?id=<?= $r['id'] ?>" class="btn btn--ghost btn--sm">Update Status</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
