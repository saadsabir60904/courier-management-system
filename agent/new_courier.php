<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$errors = [];
$city   = $_SESSION['agent_city'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $d = [];
    foreach (['sender_name','sender_address','sender_city','sender_phone',
              'receiver_name','receiver_address','receiver_city','receiver_phone',
              'courier_type','delivery_date','company','weight','charges'] as $f)
        $d[$f] = trim($_POST[$f] ?? '');

    if (!$d['sender_name'])    $errors[] = 'Sender name required.';
    if (!$d['sender_city'])    $errors[] = 'Sender city required.';
    if (!$d['sender_phone'])   $errors[] = 'Sender phone required.';
    if (!$d['receiver_name'])  $errors[] = 'Receiver name required.';
    if (!$d['receiver_city'])  $errors[] = 'Receiver city required.';
    if (!$d['receiver_phone']) $errors[] = 'Receiver phone required.';
    if (!$d['weight'] || !is_numeric($d['weight']))   $errors[] = 'Valid weight required.';
    if (!$d['charges'] || !is_numeric($d['charges'])) $errors[] = 'Valid charges required.';

    if (empty($errors)) {
        $consNo = generateConsignmentNo($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO couriers
            (consignment_no,sender_name,sender_address,sender_city,sender_phone,
             receiver_name,receiver_address,receiver_city,receiver_phone,
             courier_type,delivery_date,company,weight,charges,agent_id,created_by_role)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'agent')
        ");
        $stmt->execute([
            $consNo,
            $d['sender_name'],$d['sender_address'],$d['sender_city'],$d['sender_phone'],
            $d['receiver_name'],$d['receiver_address'],$d['receiver_city'],$d['receiver_phone'],
            $d['courier_type'] ?: 'standard',
            $d['delivery_date'] ?: null,
            $d['company'],$d['weight'],$d['charges'],
            $_SESSION['agent_id']
        ]);
        setFlash('success', "Courier booked! Consignment: {$consNo}");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php');
        exit;
    }
}

$pageTitle = 'New Courier';
$role      = 'agent';
$activeNav = 'new_courier';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div><?php endif; ?>

<div class="section-header"><h1>New Courier</h1><span class="tag text-accent"><?= e($city) ?> Branch</span></div>

<form method="POST">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="form-card form-card--wide">

    <div class="form-section">
      <div class="form-section__title">📤 Sender Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Sender Name *</label><input type="text" name="sender_name" value="<?= e($_POST['sender_name'] ?? '') ?>" required></div>
        <div class="form-group"><label>Sender Phone *</label><input type="tel" name="sender_phone" value="<?= e($_POST['sender_phone'] ?? '') ?>" required></div>
        <div class="form-group"><label>Sender City *</label><input type="text" name="sender_city" value="<?= e($_POST['sender_city'] ?? $city) ?>" required></div>
        <div class="form-group form-group--full"><label>Sender Address</label><textarea name="sender_address" rows="2"><?= e($_POST['sender_address'] ?? '') ?></textarea></div>
      </div>
    </div>

    <div class="form-section">
      <div class="form-section__title">📥 Receiver Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Receiver Name *</label><input type="text" name="receiver_name" value="<?= e($_POST['receiver_name'] ?? '') ?>" required></div>
        <div class="form-group"><label>Receiver Phone *</label><input type="tel" name="receiver_phone" value="<?= e($_POST['receiver_phone'] ?? '') ?>" required></div>
        <div class="form-group"><label>Receiver City *</label><input type="text" name="receiver_city" value="<?= e($_POST['receiver_city'] ?? '') ?>" required></div>
        <div class="form-group form-group--full"><label>Receiver Address</label><textarea name="receiver_address" rows="2"><?= e($_POST['receiver_address'] ?? '') ?></textarea></div>
      </div>
    </div>

    <div class="form-section">
      <div class="form-section__title">📋 Shipment Details</div>
      <div class="form-grid">
        <div class="form-group">
          <label>Courier Type</label>
          <select name="courier_type">
            <?php foreach (['standard'=>'Standard','express'=>'Express','fragile'=>'Fragile','document'=>'Document'] as $v=>$l): ?>
              <option value="<?= $v ?>" <?= (($_POST['courier_type']??'standard')===$v)?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Weight (kg) *</label><input type="number" name="weight" step="0.01" min="0.01" value="<?= e($_POST['weight'] ?? '') ?>" id="weight" required></div>
        <div class="form-group"><label>Charges (PKR) *</label><input type="number" name="charges" step="0.01" min="0" value="<?= e($_POST['charges'] ?? '') ?>" id="charges" data-auto="1" required></div>
        <div class="form-group"><label>Delivery Date</label><input type="date" name="delivery_date" value="<?= e($_POST['delivery_date'] ?? '') ?>"></div>
        <div class="form-group"><label>Company</label><input type="text" name="company" value="<?= e($_POST['company'] ?? '') ?>"></div>
      </div>
    </div>

    <div class="form-section" style="border-top:none;">
      <button type="submit" class="btn btn--primary btn--lg">Book Courier →</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php" class="btn btn--ghost btn--lg">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
