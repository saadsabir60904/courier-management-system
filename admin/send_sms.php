<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$preId  = (int)($_GET['courier_id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $courier_id  = (int)($_POST['courier_id'] ?? 0);
    $phone       = trim($_POST['phone_number'] ?? '');
    $message     = trim($_POST['message'] ?? '');
    $type        = $_POST['sms_type'] ?? 'from_to';

    if (!$courier_id) $errors[] = 'Select a courier.';
    if (!$phone)      $errors[] = 'Phone number is required.';
    if (!$message)    $errors[] = 'Message cannot be empty.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO sms_logs (courier_id, type, phone_number, message) VALUES (?,?,?,?)");
        $stmt->execute([$courier_id, $type, $phone, $message]);
        setFlash('success', "SMS logged successfully for $phone.");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/send_sms.php');
        exit;
    }
}

// All couriers for dropdown
$couriers = $pdo->query("SELECT id, consignment_no, sender_name, sender_phone, receiver_name, receiver_phone, sender_city, receiver_city, status, delivery_date FROM couriers ORDER BY created_at DESC")->fetchAll();

// SMS History
$smsLogs = $pdo->query("
    SELECT s.*, c.consignment_no
    FROM sms_logs s
    JOIN couriers c ON s.courier_id = c.id
    WHERE s.type = 'from_to'
    ORDER BY s.sent_at DESC
    LIMIT 30
")->fetchAll();

$pageTitle = 'Send SMS';
$role      = 'admin';
$activeNav = 'send_sms';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><div><?= implode('<br>',array_map('htmlspecialchars',$errors)) ?></div></div><?php endif; ?>

<div class="section-header"><h1>Send SMS — From/To Notification</h1></div>

<div class="form-card" style="margin-bottom:1.75rem;">
  <form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="sms_type" value="from_to">
    <div class="form-grid">
      <div class="form-group form-group--full">
        <label for="courier_id">Select Courier</label>
        <select id="courier_id" name="courier_id" required>
          <option value="">— Select Consignment —</option>
          <?php foreach ($couriers as $c): ?>
            <option value="<?= $c['id'] ?>"
              data-sender-phone="<?= e($c['sender_phone']) ?>"
              data-receiver-phone="<?= e($c['receiver_phone']) ?>"
              data-sender-name="<?= e($c['sender_name']) ?>"
              data-receiver-name="<?= e($c['receiver_name']) ?>"
              data-sender-city="<?= e($c['sender_city']) ?>"
              data-receiver-city="<?= e($c['receiver_city']) ?>"
              data-consignment="<?= e($c['consignment_no']) ?>"
              data-status="<?= e($c['status']) ?>"
              data-delivery="<?= e($c['delivery_date'] ?? '') ?>"
              <?= $preId===$c['id']?'selected':'' ?>>
              <?= e($c['consignment_no']) ?> — <?= e($c['sender_name']) ?> → <?= e($c['receiver_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Sender Phone</label>
        <div class="sms-preview" style="min-height:40px;padding:.5rem .85rem;" id="sender_phone_display">—</div>
      </div>
      <div class="form-group">
        <label>Receiver Phone</label>
        <div class="sms-preview" style="min-height:40px;padding:.5rem .85rem;" id="receiver_phone_display">—</div>
      </div>
      <div class="form-group">
        <label for="phone_number">Send To Phone Number *</label>
        <input type="tel" id="phone_number" name="phone_number" placeholder="0300-0000000" value="<?= e($_POST['phone_number'] ?? '') ?>">
      </div>
      <div class="form-group form-group--full">
        <label for="sms_message">Message *</label>
        <textarea id="sms_message" name="message" rows="4"><?= e($_POST['message'] ?? '') ?></textarea>
        <span class="text-muted" style="font-size:.7rem;">Message auto-fills when courier is selected.</span>
      </div>
    </div>
    <div style="margin-top:1rem;">
      <button type="submit" class="btn btn--primary">✉ Log SMS</button>
    </div>
  </form>
</div>

<!-- SMS Log -->
<div class="section-header"><h2>SMS Log History</h2></div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment</th><th>To</th><th>Message</th><th>Sent At</th></tr></thead>
    <tbody>
    <?php if (empty($smsLogs)): ?>
      <tr><td colspan="4"><div class="empty-state"><div class="empty-state__icon">📭</div><p>No SMS logs yet.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($smsLogs as $log): ?>
      <tr>
        <td class="text-accent" style="font-weight:600;"><?= e($log['consignment_no']) ?></td>
        <td><?= e($log['phone_number']) ?></td>
        <td style="max-width:380px;white-space:pre-wrap;font-size:.75rem;"><?= e($log['message']) ?></td>
        <td style="font-size:.75rem;white-space:nowrap;"><?= e($log['sent_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
