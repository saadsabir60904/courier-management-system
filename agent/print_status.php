<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$consNo = strtoupper(trim($_GET['no'] ?? ''));
if (!$consNo) { header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/dashboard.php'); exit; }

$stmt = $pdo->prepare("SELECT c.*, a.name AS agent_name, a.branch_city AS agent_city FROM couriers c LEFT JOIN agents a ON c.agent_id=a.id WHERE c.consignment_no=?");
$stmt->execute([$consNo]);
$c = $stmt->fetch();
if (!$c) { header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/dashboard.php'); exit; }

$steps      = ['booked','in_transit','out_for_delivery','delivered'];
$currentIdx = array_search($c['status'], $steps);
$stepLabels = ['Booked','In Transit','Out for Delivery','Delivered'];
$stepIcons  = ['📋','🚚','🏠','✅'];
$progressPct= ['booked'=>0,'in_transit'=>33,'out_for_delivery'=>66,'delivered'=>100][$c['status']] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Shipment Status — <?= e($consNo) ?> | CMS</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=IBM+Plex+Mono:wght@400;500&display=swap">
  <link rel="stylesheet" href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/style.css">
  <link rel="stylesheet" href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/user.css">
  <style>
    body { background: #fff; color: #0D1117; }
    :root {
      --bg: #fff; --surface: #F9FAFB; --surface2: #F3F4F6;
      --border: #E5E7EB; --text: #0D1117; --muted: #6B7280;
    }
    .print-page { max-width: 760px; margin: 0 auto; padding: 2rem; }
    .print-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid #E5E7EB; }
    .print-logo { font-family:'Barlow Condensed',sans-serif; font-size:2rem; font-weight:800; color:#F59E0B; letter-spacing:.06em; }
    .print-title { font-family:'Barlow Condensed',sans-serif; font-size:1.1rem; font-weight:700; color:#374151; }
    .info-table { width:100%; border-collapse:collapse; margin-bottom:1.5rem; font-size:.85rem; }
    .info-table th { background:#F3F4F6; padding:.5rem .75rem; text-align:left; font-size:.72rem; text-transform:uppercase; letter-spacing:.08em; color:#6B7280; }
    .info-table td { padding:.5rem .75rem; border-bottom:1px solid #E5E7EB; }
    .timeline-print { display:flex; justify-content:space-between; margin:1.5rem 0; }
    .step { text-align:center; flex:1; }
    .step-dot { width:36px; height:36px; border-radius:50%; border:2px solid #E5E7EB; display:inline-flex; align-items:center; justify-content:center; font-size:.9rem; background:#fff; }
    .step-dot.done, .step-dot.current { background:#F59E0B; border-color:#F59E0B; color:#000; }
    .step-label { font-size:.65rem; text-transform:uppercase; letter-spacing:.08em; margin-top:.3rem; color:#6B7280; }
    .status-badge { display:inline-block; padding:.25rem .75rem; border-radius:999px; font-size:.75rem; font-weight:700; background:#FEF3C7; color:#92400E; border:1px solid #FCD34D; }
    .status-badge.delivered { background:#D1FAE5; color:#065F46; border-color:#6EE7B7; }
    .section-h { font-family:'Barlow Condensed',sans-serif; font-size:1.1rem; font-weight:700; color:#374151; border-left:3px solid #F59E0B; padding-left:.6rem; margin:1.25rem 0 .75rem; }
    @media print {
      .no-print { display:none !important; }
      body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body data-auto-print="1">

<div class="print-page">

  <!-- Print Header -->
  <div class="print-header">
    <div>
      <div class="print-logo">⬡ CMS COURIER</div>
      <div class="print-title">Shipment Status Report</div>
      <div style="font-size:.72rem;color:#9CA3AF;margin-top:.2rem;">Printed on <?= date('d M Y, h:i A') ?></div>
    </div>
    <div style="text-align:right;">
      <div style="font-size:.68rem;color:#9CA3AF;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.3rem;">Consignment No.</div>
      <div style="font-family:'IBM Plex Mono',monospace;font-size:1.2rem;font-weight:700;color:#F59E0B;"><?= e($c['consignment_no']) ?></div>
      <div style="margin-top:.4rem;">
        <span class="status-badge <?= $c['status']==='delivered'?'delivered':'' ?>"><?= ucwords(str_replace('_',' ',$c['status'])) ?></span>
      </div>
    </div>
  </div>

  <!-- Timeline -->
  <div class="section-h">Tracking Progress</div>
  <div class="timeline-print">
    <?php foreach ($steps as $i => $step):
      $cls = ($i < $currentIdx) ? 'done' : (($i === $currentIdx) ? 'current' : '');
    ?>
    <div class="step">
      <div class="step-dot <?= $cls ?>"><?= $cls ? '✔' : $stepIcons[$i] ?></div>
      <div class="step-label"><?= $stepLabels[$i] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Sender & Receiver -->
  <div class="section-h">Sender Information</div>
  <table class="info-table">
    <tr><th>Name</th><td><?= e($c['sender_name']) ?></td><th>Phone</th><td><?= e($c['sender_phone']) ?></td></tr>
    <tr><th>City</th><td><?= e($c['sender_city']) ?></td><th>Address</th><td><?= e($c['sender_address']) ?></td></tr>
  </table>

  <div class="section-h">Receiver Information</div>
  <table class="info-table">
    <tr><th>Name</th><td><?= e($c['receiver_name']) ?></td><th>Phone</th><td><?= e($c['receiver_phone']) ?></td></tr>
    <tr><th>City</th><td><?= e($c['receiver_city']) ?></td><th>Address</th><td><?= e($c['receiver_address']) ?></td></tr>
  </table>

  <div class="section-h">Shipment Details</div>
  <table class="info-table">
    <tr><th>Type</th><td><?= ucfirst(e($c['courier_type'])) ?></td><th>Weight</th><td><?= e($c['weight']) ?> kg</td></tr>
    <tr><th>Charges</th><td style="font-weight:700;color:#F59E0B;">PKR <?= number_format($c['charges'],2) ?></td><th>Company</th><td><?= e($c['company'] ?? '—') ?></td></tr>
    <tr><th>Expected Delivery</th><td><?= fmtDate($c['delivery_date']) ?></td><th>Booked On</th><td><?= fmtDate($c['created_at']) ?></td></tr>
    <tr><th>Agent</th><td colspan="3"><?= e($c['agent_name'] ?? '—') ?><?= $c['agent_city'] ? ' (' . e($c['agent_city']) . ')' : '' ?></td></tr>
  </table>

  <!-- Footer -->
  <div style="margin-top:2rem;padding-top:1rem;border-top:1px solid #E5E7EB;display:flex;justify-content:space-between;font-size:.72rem;color:#9CA3AF;">
    <span>CMS Courier Management System</span>
    <span>This is a system-generated document.</span>
  </div>

  <!-- Print Button (hidden when printing) -->
  <div class="no-print" style="text-align:center;margin-top:1.5rem;">
    <button onclick="window.print()" style="background:#F59E0B;color:#000;border:none;padding:.6rem 1.5rem;border-radius:6px;font-family:'IBM Plex Mono',monospace;font-size:.82rem;font-weight:600;cursor:pointer;">🖨️ Print This Page</button>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/status.php?no=<?= urlencode($consNo) ?>" style="display:inline-block;margin-left:.75rem;padding:.6rem 1.5rem;border:1px solid #E5E7EB;border-radius:6px;font-family:'IBM Plex Mono',monospace;font-size:.82rem;color:#374151;">← Back</a>
  </div>
</div>

<script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/user.js"></script>
</body>
</html>
