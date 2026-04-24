<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $consNo = strtoupper(trim($_POST['consignment_no'] ?? ''));
    if (!$consNo) {
        setFlash('error', 'Please enter a consignment number.');
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/track.php');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT id FROM couriers WHERE consignment_no=?");
    $stmt->execute([$consNo]);
    if ($stmt->fetch()) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/status.php?no=' . urlencode($consNo));
        exit;
    } else {
        setFlash('error', "No shipment found for consignment number: {$consNo}");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/track.php');
        exit;
    }
}

$pageTitle = 'Track Shipment';
$role      = 'admin';
$activeNav = 'track';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<div class="section-header">
    <h2>Track Shipment</h2>
</div>

<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:2rem;max-width:600px;">
    <p style="margin-bottom:1.5rem;color:var(--muted);">Enter the exact consignment number to view the delivery status, history, and shipment details.</p>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
            <label for="consignment_no">Consignment Number</label>
            <input type="text" id="consignment_no" name="consignment_no" placeholder="e.g. CMS-2026-00001" required style="text-transform:uppercase;">
        </div>
        <button type="submit" class="btn btn--primary">Search</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
