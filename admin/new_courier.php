<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $fields = ['sender_name','sender_address','sender_city','sender_phone',
                'receiver_name','receiver_address','receiver_city','receiver_phone',
                'courier_type','delivery_date','company','weight','charges','agent_id'];
    $d = [];
    foreach ($fields as $f) $d[$f] = trim($_POST[$f] ?? '');

    if (!$d['sender_name'])    $errors[] = 'Sender name is required.';
    if (!$d['sender_address']) $errors[] = 'Sender address is required.';
    if (!$d['sender_city'])    $errors[] = 'Sender city is required.';
    if (!$d['sender_phone'])   $errors[] = 'Sender phone is required.';
    if (!$d['receiver_name'])  $errors[] = 'Receiver name is required.';
    if (!$d['receiver_city'])  $errors[] = 'Receiver city is required.';
    if (!$d['receiver_phone']) $errors[] = 'Receiver phone is required.';
    if (!$d['weight'] || !is_numeric($d['weight'])) $errors[] = 'Valid weight is required.';
    if (!$d['charges'] || !is_numeric($d['charges'])) $errors[] = 'Valid charges amount is required.';

    if (empty($errors)) {
        $consNo = generateConsignmentNo($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO couriers
            (consignment_no, sender_name, sender_address, sender_city, sender_phone,
             receiver_name, receiver_address, receiver_city, receiver_phone,
             courier_type, delivery_date, company, weight, charges, agent_id, created_by_role)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $consNo,
            $d['sender_name'], $d['sender_address'], $d['sender_city'], $d['sender_phone'],
            $d['receiver_name'], $d['receiver_address'], $d['receiver_city'], $d['receiver_phone'],
            $d['courier_type'] ?: 'standard',
            $d['delivery_date'] ?: null,
            $d['company'],
            $d['weight'], $d['charges'],
            $d['agent_id'] ?: null,
            'admin'
        ]);
        setFlash('success', "Courier booked! Consignment No: {$consNo}");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php');
        exit;
    }
}

$agents = $pdo->query("SELECT id, name, branch_city FROM agents WHERE status='active' ORDER BY name")->fetchAll();

$pageTitle = 'New Courier';
$role      = 'admin';
$activeNav = 'new_courier';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?>
  <div class="flash flash--error"><span class="flash__icon">✖</span><ul style="margin:0;padding-left:1rem;"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul></div>
<?php endif; ?>

<div class="section-header"><h1>New Courier / Bill</h1></div>

<form method="POST" action="" id="courierForm">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="form-card form-card--wide">

    <!-- Sender Info -->
    <div class="form-section">
      <div class="form-section__title">📤 Sender Information</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="sender_name">Sender Name *</label>
          <input type="text" id="sender_name" name="sender_name" value="<?= e($_POST['sender_name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="sender_phone">Sender Phone *</label>
          <input type="tel" id="sender_phone" name="sender_phone" placeholder="0300-0000000" value="<?= e($_POST['sender_phone'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="sender_city">Sender City *</label>
          <input type="text" id="sender_city" name="sender_city" placeholder="Karachi" value="<?= e($_POST['sender_city'] ?? '') ?>" required>
        </div>
        <div class="form-group form-group--full">
          <label for="sender_address">Sender Address *</label>
          <textarea id="sender_address" name="sender_address" rows="2" required><?= e($_POST['sender_address'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Receiver Info -->
    <div class="form-section">
      <div class="form-section__title">📥 Receiver Information</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="receiver_name">Receiver Name *</label>
          <input type="text" id="receiver_name" name="receiver_name" value="<?= e($_POST['receiver_name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="receiver_phone">Receiver Phone *</label>
          <input type="tel" id="receiver_phone" name="receiver_phone" placeholder="0300-0000000" value="<?= e($_POST['receiver_phone'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="receiver_city">Receiver City *</label>
          <input type="text" id="receiver_city" name="receiver_city" placeholder="Lahore" value="<?= e($_POST['receiver_city'] ?? '') ?>" required>
        </div>
        <div class="form-group form-group--full">
          <label for="receiver_address">Receiver Address *</label>
          <textarea id="receiver_address" name="receiver_address" rows="2" required><?= e($_POST['receiver_address'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Shipment Details -->
    <div class="form-section">
      <div class="form-section__title">📋 Shipment Details</div>
      <div class="form-grid">
        <div class="form-group">
          <label for="courier_type">Courier Type</label>
          <select id="courier_type" name="courier_type">
            <?php foreach (['standard'=>'Standard','express'=>'Express','fragile'=>'Fragile','document'=>'Document'] as $v=>$l): ?>
              <option value="<?= $v ?>" <?= (($_POST['courier_type']??'standard')===$v)?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="weight">Weight (kg) *</label>
          <input type="number" id="weight" name="weight" step="0.01" min="0.01" value="<?= e($_POST['weight'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="charges">Charges (PKR) *</label>
          <input type="number" id="charges" name="charges" step="0.01" min="0" data-auto="1" value="<?= e($_POST['charges'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="delivery_date">Expected Delivery Date</label>
          <input type="date" id="delivery_date" name="delivery_date" value="<?= e($_POST['delivery_date'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="company">Company Name</label>
          <input type="text" id="company" name="company" placeholder="CMS Logistics" value="<?= e($_POST['company'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="agent_id">Assign Agent</label>
          <select id="agent_id" name="agent_id">
            <option value="">— Select Agent —</option>
            <?php foreach ($agents as $ag): ?>
              <option value="<?= $ag['id'] ?>" data-city="<?= e($ag['branch_city']) ?>" <?= (($_POST['agent_id']??'')===$ag['id'])?'selected':'' ?>>
                <?= e($ag['name']) ?> (<?= e($ag['branch_city']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="form-section" style="border-top:none;padding-top:.5rem;">
      <button type="submit" class="btn btn--primary btn--lg">Book Courier →</button>
      <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php" class="btn btn--ghost btn--lg">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
