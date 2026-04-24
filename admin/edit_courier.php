<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php'); exit; }

$courier = $pdo->prepare("SELECT * FROM couriers WHERE id = ?");
$courier->execute([$id]);
$courier = $courier->fetch();
if (!$courier) { setFlash('error','Courier not found.'); header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $d = [];
    foreach (['sender_name','sender_address','sender_city','sender_phone',
              'receiver_name','receiver_address','receiver_city','receiver_phone',
              'courier_type','delivery_date','company','weight','charges','status','agent_id'] as $f)
        $d[$f] = trim($_POST[$f] ?? '');

    if (!$d['sender_name'])    $errors[] = 'Sender name required.';
    if (!$d['receiver_name'])  $errors[] = 'Receiver name required.';
    if (!$d['weight'] || !is_numeric($d['weight'])) $errors[] = 'Valid weight required.';
    if (!$d['charges'] || !is_numeric($d['charges'])) $errors[] = 'Valid charges required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE couriers SET
              sender_name=?, sender_address=?, sender_city=?, sender_phone=?,
              receiver_name=?, receiver_address=?, receiver_city=?, receiver_phone=?,
              courier_type=?, delivery_date=?, company=?, weight=?, charges=?,
              status=?, agent_id=?
            WHERE id=?
        ");
        $stmt->execute([
            $d['sender_name'], $d['sender_address'], $d['sender_city'], $d['sender_phone'],
            $d['receiver_name'], $d['receiver_address'], $d['receiver_city'], $d['receiver_phone'],
            $d['courier_type'], $d['delivery_date'] ?: null, $d['company'],
            $d['weight'], $d['charges'],
            $d['status'], $d['agent_id'] ?: null,
            $id
        ]);
        setFlash('success', 'Courier updated successfully.');
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php');
        exit;
    }
    // Merge POST into $courier for re-display
    $courier = array_merge($courier, $d);
}

$agents = $pdo->query("SELECT id, name, branch_city FROM agents WHERE status='active' ORDER BY name")->fetchAll();
$pageTitle = 'Edit Courier';
$role      = 'admin';
$activeNav = 'view_couriers';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?>
  <div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div>
<?php endif; ?>

<div class="section-header">
  <h1>Edit Courier</h1>
  <span class="consignment-display"><?= e($courier['consignment_no']) ?></span>
</div>

<form method="POST" action="">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="form-card form-card--wide">

    <div class="form-section">
      <div class="form-section__title">📤 Sender Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Sender Name *</label><input type="text" name="sender_name" value="<?= e($courier['sender_name']) ?>" required></div>
        <div class="form-group"><label>Sender Phone *</label><input type="tel" name="sender_phone" value="<?= e($courier['sender_phone']) ?>" required></div>
        <div class="form-group"><label>Sender City *</label><input type="text" name="sender_city" value="<?= e($courier['sender_city']) ?>" required></div>
        <div class="form-group form-group--full"><label>Sender Address</label><textarea name="sender_address" rows="2"><?= e($courier['sender_address']) ?></textarea></div>
      </div>
    </div>

    <div class="form-section">
      <div class="form-section__title">📥 Receiver Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Receiver Name *</label><input type="text" name="receiver_name" value="<?= e($courier['receiver_name']) ?>" required></div>
        <div class="form-group"><label>Receiver Phone *</label><input type="tel" name="receiver_phone" value="<?= e($courier['receiver_phone']) ?>" required></div>
        <div class="form-group"><label>Receiver City *</label><input type="text" name="receiver_city" value="<?= e($courier['receiver_city']) ?>" required></div>
        <div class="form-group form-group--full"><label>Receiver Address</label><textarea name="receiver_address" rows="2"><?= e($courier['receiver_address']) ?></textarea></div>
      </div>
    </div>

    <div class="form-section">
      <div class="form-section__title">📋 Shipment Details &amp; Status</div>
      <div class="form-grid">
        <div class="form-group">
          <label>Courier Type</label>
          <select name="courier_type">
            <?php foreach (['standard','express','fragile','document'] as $t): ?>
              <option value="<?= $t ?>" <?= $courier['courier_type']===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status">
            <?php foreach (['booked'=>'Booked','in_transit'=>'In Transit','out_for_delivery'=>'Out for Delivery','delivered'=>'Delivered'] as $sv=>$sl): ?>
              <option value="<?= $sv ?>" <?= $courier['status']===$sv?'selected':'' ?>><?= $sl ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Weight (kg)</label><input type="number" name="weight" step="0.01" value="<?= e($courier['weight']) ?>"></div>
        <div class="form-group"><label>Charges (PKR)</label><input type="number" name="charges" step="0.01" value="<?= e($courier['charges']) ?>"></div>
        <div class="form-group"><label>Delivery Date</label><input type="date" name="delivery_date" value="<?= e($courier['delivery_date'] ?? '') ?>"></div>
        <div class="form-group"><label>Company</label><input type="text" name="company" value="<?= e($courier['company'] ?? '') ?>"></div>
        <div class="form-group">
          <label>Assigned Agent</label>
          <select name="agent_id">
            <option value="">— None —</option>
            <?php foreach ($agents as $ag): ?>
              <option value="<?= $ag['id'] ?>" <?= (string)$courier['agent_id']===(string)$ag['id']?'selected':'' ?>><?= e($ag['name']) ?> (<?= e($ag['branch_city']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="form-section" style="border-top:none;">
      <button type="submit" class="btn btn--primary btn--lg">Save Changes</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php" class="btn btn--ghost btn--lg">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
