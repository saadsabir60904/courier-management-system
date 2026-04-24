<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city  = $_SESSION['agent_city'];
$stats = $pdo->prepare("
    SELECT
        SUM(status='booked')           AS booked,
        SUM(status='in_transit')       AS in_transit,
        SUM(status='out_for_delivery') AS out_for_delivery,
        SUM(status='delivered')        AS delivered,
        COUNT(*)                       AS total
    FROM couriers
    WHERE sender_city=? OR receiver_city=?
");
$stats->execute([$city, $city]);
$stats = $stats->fetch();

$total = max(1, (int)$stats['total']);
$pcts  = [
    'booked'           => round($stats['booked']           / $total * 100),
    'in_transit'       => round($stats['in_transit']       / $total * 100),
    'out_for_delivery' => round($stats['out_for_delivery'] / $total * 100),
    'delivered'        => round($stats['delivered']        / $total * 100),
];

// build SVG donut data
$colors = ['booked'=>'#6B7280','in_transit'=>'#F59E0B','out_for_delivery'=>'#3B82F6','delivered'=>'#10B981'];
$labels = ['booked'=>'Booked','in_transit'=>'In Transit','out_for_delivery'=>'Out for Delivery','delivered'=>'Delivered'];

// Recent list
$recent = $pdo->prepare("SELECT * FROM couriers WHERE sender_city=? OR receiver_city=? ORDER BY created_at DESC LIMIT 20");
$recent->execute([$city,$city]);
$recent = $recent->fetchAll();

$pageTitle = 'Branch Status';
$role      = 'agent';
$activeNav = 'branch_status';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
  <h1>Branch Status</h1>
  <span class="tag text-accent"><?= e($city) ?></span>
</div>

<div class="branch-banner">
  <span class="branch-banner__icon">📍</span>
  <div>
    <div class="branch-banner__label">Showing statistics for</div>
    <div class="branch-banner__city"><?= e($city) ?> Branch</div>
  </div>
  <div style="margin-left:auto;text-align:right;">
    <div style="font-family:'Barlow Condensed',sans-serif;font-size:2.5rem;font-weight:800;color:var(--accent);line-height:1;"><?= $stats['total'] ?></div>
    <div style="font-size:.7rem;color:var(--muted);letter-spacing:.1em;text-transform:uppercase;">Total Shipments</div>
  </div>
</div>

<!-- Two-column: donut + legend -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.75rem;" class="branch-cols">
  <!-- Donut Chart -->
  <div class="table-wrap" style="padding:1.5rem;display:flex;flex-direction:column;align-items:center;gap:1.25rem;">
    <h2 style="font-size:1.1rem;align-self:flex-start;">Status Breakdown</h2>
    <div class="donut-wrap">
      <svg width="180" height="180" viewBox="0 0 180 180" class="donut-ring" style="transform:rotate(-90deg)">
        <?php
        $circumference = 2 * M_PI * 80; // r=80
        $offset = 0;
        foreach (['booked','in_transit','out_for_delivery','delivered'] as $k):
            $count = (int)$stats[$k];
            $dash  = ($count / $total) * $circumference;
            $gap   = $circumference - $dash;
        ?>
        <circle cx="90" cy="90" r="80"
          fill="none"
          stroke="<?= $colors[$k] ?>"
          stroke-width="18"
          stroke-dasharray="<?= number_format($dash,2) ?> <?= number_format($gap,2) ?>"
          stroke-dashoffset="-<?= number_format($offset,2) ?>">
        </circle>
        <?php $offset += $dash; ?>
        <?php endforeach; ?>
        <!-- Center text -->
        <text x="90" y="90" text-anchor="middle" dominant-baseline="middle"
              fill="#F59E0B" font-size="28" font-weight="800" font-family="Barlow Condensed, sans-serif"
              style="transform:rotate(90deg);transform-origin:90px 90px;">
          <?= $stats['total'] ?>
        </text>
        <text x="90" y="110" text-anchor="middle"
              fill="#6B7280" font-size="10" font-family="IBM Plex Mono, monospace"
              style="transform:rotate(90deg);transform-origin:90px 90px;">TOTAL</text>
      </svg>
      <div class="donut-legend">
        <?php foreach (['booked','in_transit','out_for_delivery','delivered'] as $k): ?>
        <div class="donut-legend__item">
          <div class="donut-legend__dot" style="background:<?= $colors[$k] ?>"></div>
          <span><?= $labels[$k] ?></span>
          <span style="margin-left:auto;font-weight:600;color:var(--text);"><?= $stats[$k] ?> <span style="color:var(--muted);font-size:.72rem;">(<?= $pcts[$k] ?>%)</span></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Stat Cards -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:.85rem;align-content:start;">
    <?php foreach (['booked','in_transit','out_for_delivery','delivered'] as $k): ?>
    <div class="stat-card" style="--before-color:<?= $colors[$k] ?>">
      <span class="stat-card__icon"><?= ['booked'=>'📋','in_transit'=>'🔄','out_for_delivery'=>'🚚','delivered'=>'✅'][$k] ?></span>
      <div class="stat-card__value" style="color:<?= $colors[$k] ?>;font-size:2rem;" data-count="<?= $stats[$k] ?>">0</div>
      <div class="stat-card__label"><?= $labels[$k] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<style>
@media(max-width:700px){.branch-cols{grid-template-columns:1fr;}}
</style>

<!-- Shipment List -->
<div class="section-header"><h2>All Branch Shipments</h2></div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment No</th><th>Sender</th><th>Receiver</th><th>Route</th><th>Status</th><th>Date</th><th>Charges</th></tr></thead>
    <tbody>
    <?php if (empty($recent)): ?>
      <tr><td colspan="7"><div class="empty-state"><p>No data.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($recent as $r): ?>
      <tr>
        <td class="text-accent" style="font-weight:600;"><?= e($r['consignment_no']) ?></td>
        <td><?= e($r['sender_name']) ?></td>
        <td><?= e($r['receiver_name']) ?></td>
        <td style="font-size:.75rem;color:var(--muted);"><?= e($r['sender_city']) ?> → <?= e($r['receiver_city']) ?></td>
        <td><?= statusBadge($r['status']) ?></td>
        <td style="font-size:.75rem;"><?= fmtDate($r['created_at']) ?></td>
        <td class="text-accent">PKR <?= number_format($r['charges'],0) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
