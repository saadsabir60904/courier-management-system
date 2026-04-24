<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city = $_SESSION['agent_city'];
$id   = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php'); exit; }

// Only allow edit if courier belongs to agent's branch
$courier = $pdo->prepare("SELECT * FROM couriers WHERE id=? AND (sender_city=? OR receiver_city=?)");
$courier->execute([$id, $city, $city]);
$courier = $courier->fetch();
if (!$courier) {
    setFlash('error', 'Courier not found or not in your branch.');
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $d = [];
    foreach (['sender_name','sender_address','sender_city','sender_phone',
              'receiver_name','receiver_address','receiver_city','receiver_phone',
              'courier_type','delivery_date','company','weight','charges','status'] as $f)
        $d[$f] = trim($_POST[$f] ?? '');

    if (!$d['sender_name'])    $errors[] = 'Sender name required.';
    if (!$d['receiver_name'])  $errors[] = 'Receiver name required.';
    if (!$d['weight'])         $errors[] = 'Weight required.';
    if (!$d['charges'])        $errors[] = 'Charges required.';

    if (empty($errors)) {
        $pdo->prepare("
            UPDATE couriers SET
              sender_name=?,sender_address=?,sender_city=?,sender_phone=?,
              receiver_name=?,receiver_address=?,receiver_city=?,receiver_phone=?,
              courier_type=?,delivery_date=?,company=?,weight=?,charges=?,status=?
            WHERE id=?
        ")->execute([
            $d['sender_name'],$d['sender_address'],$d['sender_city'],$d['sender_phone'],
            $d['receiver_name'],$d['receiver_address'],$d['receiver_city'],$d['receiver_phone'],
            $d['courier_type'],$d['delivery_date']?:null,$d['company'],
            $d['weight'],$d['charges'],$d['status'],$id
        ]);
        setFlash('success','Courier updated.');
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php');
        exit;
    }
    $courier = array_merge($courier, $d);
}

$pageTitle = 'Edit Courier';
$role      = 'agent';
$activeNav = 'view_couriers';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div><?php endif; ?>

<div class="section-header">
  <h1>Edit Courier</h1>
  <span class="consignment-display"><?= e($courier['consignment_no']) ?></span>
</div>

<form method="POST">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="form-card form-card--wide">
    <div class="form-section">
      <div class="form-section__title">📤 Sender</div>
      <div class="form-grid">
        <div class="form-group"><label>Sender Name</label><input type="text" name="sender_name" value="<?= e($courier['sender_name']) ?>" required></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="sender_phone" value="<?= e($courier['sender_phone']) ?>"></div>
        <div class="form-group"><label>City</label><input type="text" name="sender_city" value="<?= e($courier['sender_city']) ?>"></div>
        <div class="form-group form-group--full"><label>Address</label><textarea name="sender_address" rows="2"><?= e($courier['sender_address']) ?></textarea></div>
      </div>
    </div>
    <div class="form-section">
      <div class="form-section__title">📥 Receiver</div>
      <div class="form-grid">
        <div class="form-group"><label>Receiver Name</label><input type="text" name="receiver_name" value="<?= e($courier['receiver_name']) ?>" required></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="receiver_phone" value="<?= e($courier['receiver_phone']) ?>"></div>
        <div class="form-group"><label>City</label><input type="text" name="receiver_city" value="<?= e($courier['receiver_city']) ?>"></div>
        <div class="form-group form-group--full"><label>Address</label><textarea name="receiver_address" rows="2"><?= e($courier['receiver_address']) ?></textarea></div>
      </div>
    </div>
    <div class="form-section">
      <div class="form-section__title">📋 Details &amp; Status</div>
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
      </div>
    </div>
    <div class="form-section" style="border-top:none;">
      <button type="submit" class="btn btn--primary btn--lg">Save Changes</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php" class="btn btn--ghost btn--lg">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
