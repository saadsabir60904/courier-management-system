<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$consNo = strtoupper(trim($_GET['no'] ?? ''));
if (!$consNo) {
    setFlash('error','No consignment number provided.');
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.*, a.name AS agent_name, a.branch_city AS agent_city FROM couriers c LEFT JOIN agents a ON c.agent_id=a.id WHERE c.consignment_no=?");
$stmt->execute([$consNo]);
$c = $stmt->fetch();

if (!$c) {
    setFlash('error',"Consignment {$consNo} not found.");
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/dashboard.php');
    exit;
}

// Determine timeline progress
$steps = ['booked','in_transit','out_for_delivery','delivered'];
$currentIdx = array_search($c['status'], $steps);
$progressPct = ['booked'=>0,'in_transit'=>33,'out_for_delivery'=>66,'delivered'=>100][$c['status']] ?? 0;

$pageTitle = 'Status — ' . e($consNo);
$role      = 'admin';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
  <div style="display:flex;align-items:center;gap:1rem;">
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/dashboard.php" class="btn btn--outline btn--sm">← Back</a>
    <h1>Shipment Details</h1>
  </div>
  <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/print_status.php?no=<?= urlencode($consNo) ?>" target="_blank" class="btn btn--primary btn--sm">🖨 Print Receipt</a>
</div>

<div class="form-grid" style="gap:2rem;">
  
  <div class="form-card" style="width:100%;max-width:none;" data-aos="fade-up">
    <div class="form-section__title" style="display:flex;justify-content:space-between;">
      <span>Tracking: <span class="text-accent"><?= e($c['consignment_no']) ?></span></span>
      <?= statusBadge($c['status']) ?>
    </div>
    
    <div class="timeline" style="margin-top:2.5rem;padding:0 1rem;position:relative;display:flex;justify-content:space-between;">
      <div style="position:absolute;top:15px;left:5%;right:5%;height:4px;background:var(--border);z-index:1;">
        <div id="timelineProgress" style="height:100%;width:0;background:var(--accent);transition:width 1s cubic-bezier(0.4, 0, 0.2, 1);box-shadow:0 0 10px var(--accent);" data-width="<?= $progressPct ?>"></div>
      </div>
      <?php foreach ($steps as $i => $step):
        $isDone    = $i <= $currentIdx;
        $isCurrent = $i === $currentIdx;
        $color = $isDone ? 'var(--accent)' : 'var(--border)';
        $boxSh = $isCurrent ? '0 0 0 6px var(--accent-dim)' : 'none';
      ?>
      <div class="timeline-step" style="position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:.75rem;">
        <div style="width:34px;height:34px;border-radius:50%;background:<?= $color ?>;border:4px solid var(--bg);box-shadow:<?= $boxSh ?>;transition:all .3s;"></div>
        <span style="font-size:.75rem;font-weight:600;color:<?= $isDone ? 'var(--text)' : 'var(--muted)' ?>;text-transform:uppercase;letter-spacing:.05em;text-align:center;max-width:80px;line-height:1.2;">
          <?= str_replace('_', ' ', $step) ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="form-grid" style="grid-template-columns:1fr 1fr;gap:2rem;margin-top:1rem;grid-column:1/-1;">
    <div class="form-card" style="width:100%;max-width:none;" data-aos="fade-up" data-aos-delay="100">
      <h3 style="font-size:.9rem;color:var(--muted);text-transform:uppercase;margin-bottom:1rem;letter-spacing:.05em;">Sender</h3>
      <div style="font-size:1.1rem;font-weight:600;margin-bottom:.25rem;"><?= e($c['sender_name']) ?></div>
      <div style="font-size:.85rem;color:var(--muted);"><span style="display:inline-block;width:20px;">📞</span> <?= e($c['sender_phone']) ?></div>
      <div style="font-size:.85rem;color:var(--muted);margin-top:.5rem;line-height:1.5;">
        <span style="display:inline-block;width:20px;vertical-align:top;">📍</span>
        <span style="display:inline-block;max-width:calc(100% - 25px);"><?= e($c['sender_address']) ?><br><strong><?= e($c['sender_city']) ?></strong></span>
      </div>
    </div>

    <div class="form-card" style="width:100%;max-width:none;" data-aos="fade-up" data-aos-delay="200">
      <h3 style="font-size:.9rem;color:var(--muted);text-transform:uppercase;margin-bottom:1rem;letter-spacing:.05em;">Receiver</h3>
      <div style="font-size:1.1rem;font-weight:600;margin-bottom:.25rem;"><?= e($c['receiver_name']) ?></div>
      <div style="font-size:.85rem;color:var(--muted);"><span style="display:inline-block;width:20px;">📞</span> <?= e($c['receiver_phone']) ?></div>
      <div style="font-size:.85rem;color:var(--muted);margin-top:.5rem;line-height:1.5;">
        <span style="display:inline-block;width:20px;vertical-align:top;">📍</span>
        <span style="display:inline-block;max-width:calc(100% - 25px);"><?= e($c['receiver_address']) ?><br><strong><?= e($c['receiver_city']) ?></strong></span>
      </div>
    </div>
  </div>

  <div class="table-wrap" style="grid-column:1/-1;margin-top:1rem;" data-aos="fade-up" data-aos-delay="300">
    <table style="margin:0;">
      <tbody>
        <tr>
          <td style="color:var(--muted);">Service Type</td>
          <td><span class="tag"><?= e($c['courier_type']) ?></span></td>
          <td style="color:var(--muted);">Total Charges</td>
          <td style="font-weight:600;color:var(--accent);">PKR <?= number_format($c['charges'], 2) ?></td>
        </tr>
        <tr>
          <td style="color:var(--muted);">Weight</td>
          <td><?= e($c['weight']) ?> kg</td>
          <td style="color:var(--muted);">Assigned Agent</td>
          <td><?= e($c['agent_name'] ?? '—') ?> <?= isset($c['agent_city']) ? "({$c['agent_city']})" : '' ?></td>
        </tr>
        <tr>
          <td style="color:var(--muted);">Booked On</td>
          <td><?= fmtDate($c['created_at']) ?></td>
          <td style="color:var(--muted);">Expected Delivery</td>
          <td style="font-weight:500;"><?= $c['delivery_date'] ? fmtDate($c['delivery_date']) : '—' ?></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
