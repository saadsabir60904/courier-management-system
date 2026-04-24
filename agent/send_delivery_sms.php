<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAgent();
require_once __DIR__ . '/../db/connect.php';

$city   = $_SESSION['agent_city'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $cid     = (int)($_POST['courier_id'] ?? 0);
    $phone   = trim($_POST['phone_number'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$cid)    $errors[] = 'Select a courier.';
    if (!$phone)  $errors[] = 'Phone required.';
    if (!$message)$errors[] = 'Message required.';

    if (empty($errors)) {
        $pdo->prepare("INSERT INTO sms_logs (courier_id,type,phone_number,message) VALUES (?,?,?,?)")
            ->execute([$cid,'delivery',$phone,$message]);
        $pdo->prepare("UPDATE couriers SET status='delivered' WHERE id=?")->execute([$cid]);
        setFlash('success', "Delivery SMS logged. Courier marked Delivered.");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/send_delivery_sms.php');
        exit;
    }
}

$couriers = $pdo->prepare("SELECT id,consignment_no,sender_name,sender_phone,receiver_name,receiver_phone,sender_city,receiver_city,status FROM couriers WHERE status!='delivered' AND (sender_city=? OR receiver_city=?) ORDER BY created_at DESC");
$couriers->execute([$city,$city]);
$couriers = $couriers->fetchAll();

$smsLogs = $pdo->prepare("SELECT s.*,c.consignment_no FROM sms_logs s JOIN couriers c ON s.courier_id=c.id WHERE s.type='delivery' AND (c.sender_city=? OR c.receiver_city=?) ORDER BY s.sent_at DESC LIMIT 20");
$smsLogs->execute([$city,$city]);
$smsLogs = $smsLogs->fetchAll();

$pageTitle = 'Delivery Confirmation SMS';
$role      = 'agent';
$activeNav = 'send_delivery_sms';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><div><?= implode('<br>',array_map('htmlspecialchars',$errors)) ?></div></div><?php endif; ?>

<div class="section-header"><h1>Delivery Confirmation SMS</h1><span class="tag text-accent"><?= e($city) ?></span></div>

<div class="form-card" style="margin-bottom:1.75rem;">
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="form-grid">
      <div class="form-group form-group--full">
        <label>Select Courier (Active Only)</label>
        <select id="courier_id" name="courier_id" required>
          <option value="">— Select —</option>
          <?php foreach ($couriers as $c): ?>
            <option value="<?= $c['id'] ?>"
              data-receiver-phone="<?= e($c['receiver_phone']) ?>"
              data-receiver-name="<?= e($c['receiver_name']) ?>"
              data-sender-name="<?= e($c['sender_name']) ?>"
              data-sender-city="<?= e($c['sender_city']) ?>"
              data-receiver-city="<?= e($c['receiver_city']) ?>"
              data-consignment="<?= e($c['consignment_no']) ?>"
              data-status="<?= e($c['status']) ?>">
              <?= e($c['consignment_no']) ?> — <?= e($c['receiver_name']) ?> (<?= e($c['receiver_city']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Receiver Phone</label>
        <div class="sms-preview" style="min-height:40px;padding:.5rem .85rem;" id="receiver_phone_display">—</div>
      </div>
      <div class="form-group"><label for="phone_number">Confirm Send To *</label><input type="tel" id="phone_number" name="phone_number" value="<?= e($_POST['phone_number'] ?? '') ?>"></div>
      <div class="form-group form-group--full">
        <label>Delivery Message *</label>
        <input type="hidden" id="msgTemplate" value="delivery">
        <textarea id="sms_message" name="message" rows="3"><?= e($_POST['message'] ?? '') ?></textarea>
      </div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.75rem;align-items:center;">
      <button type="submit" class="btn btn--primary">✅ Confirm &amp; Log</button>
      <span class="text-muted" style="font-size:.75rem;">Updates status to <strong>Delivered</strong>.</span>
    </div>
  </form>
</div>

<div class="section-header"><h2>Delivery Log</h2></div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment</th><th>To</th><th>Message</th><th>Sent At</th></tr></thead>
    <tbody>
    <?php if (empty($smsLogs)): ?>
      <tr><td colspan="4"><div class="empty-state"><p>No delivery SMS yet.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($smsLogs as $log): ?>
      <tr>
        <td class="text-accent" style="font-weight:600;"><?= e($log['consignment_no']) ?></td>
        <td><?= e($log['phone_number']) ?></td>
        <td style="max-width:360px;font-size:.75rem;"><?= e($log['message']) ?></td>
        <td style="font-size:.75rem;"><?= e($log['sent_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
