<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city       = $_SESSION['agent_city'];
$filterType = $_POST['filter_type'] ?? '';
$filterVal  = trim($_POST['filter_value'] ?? '');
$dateTo     = trim($_POST['date_to'] ?? '');
$download   = isset($_POST['download']);

$sql    = "SELECT c.consignment_no,c.sender_name,c.receiver_name,c.sender_city,c.receiver_city,c.status,DATE(c.created_at) AS ship_date,a.name AS agent_name,c.charges,c.courier_type,c.weight FROM couriers c LEFT JOIN agents a ON c.agent_id=a.id WHERE (c.sender_city=? OR c.receiver_city=?)";
$params = [$city, $city];

if ($filterType === 'date' && $filterVal) {
    $to = $dateTo ?: $filterVal;
    $sql .= " AND DATE(c.created_at) BETWEEN ? AND ?";
    $params[] = $filterVal; $params[] = $to;
}
$sql .= " ORDER BY c.created_at DESC";

if ($download) {
    $pdo->prepare("INSERT INTO reports (generated_by,role,filter_type,filter_value) VALUES (?,?,?,?)")
        ->execute([$_SESSION['agent_id'],'agent',$filterType?:'branch',$filterVal?:'all']);

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="branch_report_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output','w');
    fputcsv($out,['Consignment No','Sender','Receiver','From','To','Status','Date','Agent','Charges','Type','Weight']);
    foreach ($rows as $r) fputcsv($out,[$r['consignment_no'],$r['sender_name'],$r['receiver_name'],$r['sender_city'],$r['receiver_city'],$r['status'],$r['ship_date'],$r['agent_name']??'—',number_format($r['charges'],2),$r['courier_type'],$r['weight']]);
    fclose($out);
    exit;
}

$pageTitle = 'Download Report';
$role      = 'agent';
$activeNav = 'download_report';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<div class="section-header"><h1>Branch Report Download</h1><span class="tag text-accent"><?= e($city) ?></span></div>

<div class="form-card" style="margin-bottom:1.75rem;">
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="form-grid">
      <div class="form-group">
        <label>Optional Date Filter</label>
        <select name="filter_type" onchange="document.getElementById('dRange').style.display=this.value==='date'?'contents':'none'">
          <option value="">All Records (<?= e($city) ?>)</option>
          <option value="date" <?=$filterType==='date'?'selected':''?>>Date Range</option>
        </select>
      </div>
      <span id="dRange" style="display:<?=$filterType==='date'?'contents':'none'?>;grid-column:span 2;display:<?=$filterType==='date'?'contents':'none'?>">
        <div class="form-group"><label>Date From</label><input type="date" name="filter_value" value="<?= $filterType==='date'?e($filterVal):'' ?>"></div>
        <div class="form-group"><label>Date To</label><input type="date" name="date_to" value="<?= e($dateTo) ?>"></div>
      </span>
    </div>
    <div style="margin-top:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;">
      <button type="submit" name="preview" class="btn btn--outline">👁 Preview</button>
      <button type="submit" name="download" class="btn btn--primary">⬇ Download CSV</button>
    </div>
  </form>
</div>

<?php if (isset($_POST['preview'])): ?>
<?php $stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll(); ?>
<div class="section-header"><h2>Preview <span style="color:var(--muted);font-size:.9rem;font-weight:400;">(<?= count($rows) ?> records)</span></h2></div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment</th><th>Sender</th><th>Receiver</th><th>From</th><th>To</th><th>Status</th><th>Date</th><th>Charges</th></tr></thead>
    <tbody>
    <?php if(empty($rows)): ?><tr><td colspan="8"><div class="empty-state"><p>No records.</p></div></td></tr><?php else: ?>
    <?php foreach($rows as $r): ?>
    <tr>
      <td class="text-accent" style="font-weight:600;"><?= e($r['consignment_no']) ?></td>
      <td><?= e($r['sender_name']) ?></td><td><?= e($r['receiver_name']) ?></td>
      <td><?= e($r['sender_city']) ?></td><td><?= e($r['receiver_city']) ?></td>
      <td><?= statusBadge($r['status']) ?></td>
      <td style="font-size:.75rem;"><?= e($r['ship_date']) ?></td>
      <td class="text-accent">PKR <?= number_format($r['charges'],0) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
