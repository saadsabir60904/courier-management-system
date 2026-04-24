<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
}

$filterType = $_POST['filter_type'] ?? $_GET['filter_type'] ?? '';
$filterVal  = trim($_POST['filter_value'] ?? $_GET['filter_value'] ?? '');
$dateTo     = trim($_POST['date_to'] ?? $_GET['date_to'] ?? '');
$download   = isset($_POST['download']) || isset($_GET['download']);

// Build query
$sql    = "SELECT c.consignment_no, c.sender_name, c.receiver_name, c.sender_city, c.receiver_city, c.status, DATE(c.created_at) AS ship_date, a.name AS agent_name, c.charges, c.courier_type, c.weight FROM couriers c LEFT JOIN agents a ON c.agent_id = a.id WHERE 1=1";
$params = [];

if ($filterType === 'date' && $filterVal) {
    $from = $filterVal;
    $to   = $dateTo ?: $from;
    $sql .= " AND DATE(c.created_at) BETWEEN ? AND ?";
    $params[] = $from; $params[] = $to;
} elseif ($filterType === 'city' && $filterVal) {
    $sql .= " AND (c.sender_city = ? OR c.receiver_city = ?)";
    $params[] = $filterVal; $params[] = $filterVal;
}
$sql .= " ORDER BY c.created_at DESC";

if ($download && ($filterType || !$filterVal)) {
    // Log the report
    $pdo->prepare("INSERT INTO reports (generated_by, role, filter_type, filter_value) VALUES (?,?,?,?)")
        ->execute([$_SESSION['admin_id'], 'admin', $filterType ?: 'all', $filterVal ?: 'all']);

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    $filename = 'cms_report_' . ($filterType ?: 'all') . '_' . date('Ymd_His') . '.csv';
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: no-cache');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Consignment No','Sender','Receiver','From City','To City','Status','Date','Agent','Charges (PKR)','Type','Weight (kg)']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['consignment_no'],$r['sender_name'],$r['receiver_name'],$r['sender_city'],$r['receiver_city'],$r['status'],$r['ship_date'],$r['agent_name']??'—',number_format($r['charges'],2),$r['courier_type'],$r['weight']]);
    }
    fclose($out);
    exit;
}

$cities = $pdo->query("SELECT DISTINCT sender_city AS city FROM couriers UNION SELECT DISTINCT receiver_city FROM couriers ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Download Report';
$role      = 'admin';
$activeNav = 'download_report';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header"><h1>Download Report</h1></div>

<div class="form-card" style="margin-bottom:1.75rem;">
  <form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="form-grid">
      <div class="form-group">
        <label>Filter Type</label>
        <select name="filter_type" id="filterType" onchange="toggleFilters(this.value)">
          <option value="">All Records</option>
          <option value="date" <?=$filterType==='date'?'selected':''?>>Date Range</option>
          <option value="city" <?=$filterType==='city'?'selected':''?>>City</option>
        </select>
      </div>
      <div class="form-group" id="dateFrom" style="display:<?=$filterType==='date'?'flex':'none'?>;flex-direction:column;gap:.35rem;">
        <label>Date From</label>
        <input type="date" name="filter_value" value="<?= $filterType==='date' ? e($filterVal) : '' ?>">
      </div>
      <div class="form-group" id="dateTo" style="display:<?=$filterType==='date'?'flex':'none'?>;flex-direction:column;gap:.35rem;">
        <label>Date To</label>
        <input type="date" name="date_to" value="<?= e($dateTo) ?>">
      </div>
      <div class="form-group" id="cityFilter" style="display:<?=$filterType==='city'?'flex':'none'?>;flex-direction:column;gap:.35rem;">
        <label>City</label>
        <select name="filter_value">
          <option value="">— Select City —</option>
          <?php foreach ($cities as $c): ?>
            <option value="<?= e($c) ?>" <?=$filterType==='city'&&$filterVal===$c?'selected':''?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="margin-top:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;">
      <button type="submit" name="preview" class="btn btn--outline">👁 Preview</button>
      <button type="submit" name="download" class="btn btn--primary">⬇ Download CSV</button>
    </div>
  </form>
</div>
<script>
function toggleFilters(v) {
  document.getElementById('dateFrom').style.display = v==='date' ? 'flex' : 'none';
  document.getElementById('dateTo').style.display   = v==='date' ? 'flex' : 'none';
  document.getElementById('cityFilter').style.display = v==='city' ? 'flex' : 'none';
}
</script>

<?php
// Preview table
if (isset($_POST['preview'])) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
?>
<div class="section-header">
  <h2>Preview <span style="color:var(--muted);font-size:.9rem;font-weight:400;">(<?= count($rows) ?> records)</span></h2>
</div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment No</th><th>Sender</th><th>Receiver</th><th>From</th><th>To</th><th>Status</th><th>Date</th><th>Agent</th><th>Charges</th></tr></thead>
    <tbody>
    <?php if (empty($rows)): ?>
      <tr><td colspan="9"><div class="empty-state"><p>No data for selected filter.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td class="text-accent" style="font-weight:600;"><?= e($r['consignment_no']) ?></td>
        <td><?= e($r['sender_name']) ?></td>
        <td><?= e($r['receiver_name']) ?></td>
        <td><?= e($r['sender_city']) ?></td>
        <td><?= e($r['receiver_city']) ?></td>
        <td><?= statusBadge($r['status']) ?></td>
        <td style="font-size:.75rem;"><?= e($r['ship_date']) ?></td>
        <td><?= e($r['agent_name'] ?? '—') ?></td>
        <td class="text-accent">PKR <?= number_format($r['charges'], 0) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
