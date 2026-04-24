<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $courier_id = (int)($_POST['courier_id'] ?? 0);
    $phone      = trim($_POST['phone_number'] ?? '');
    $message    = trim($_POST['message'] ?? '');

    if (!$courier_id) $errors[] = 'Select a courier.';
    if (!$phone)      $errors[] = 'Phone number required.';
    if (!$message)    $errors[] = 'Message cannot be empty.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO sms_logs (courier_id, type, phone_number, message) VALUES (?,?,?,?)");
        $stmt->execute([$courier_id, 'delivery', $phone, $message]);
        // Mark courier as delivered
        $pdo->prepare("UPDATE couriers SET status='delivered' WHERE id=?")->execute([$courier_id]);
        setFlash('success', "Delivery SMS logged for $phone. Courier marked as Delivered.");
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/send_delivery_sms.php');
        exit;
    }
}

$couriers = $pdo->query("
    SELECT id, consignment_no, sender_name, sender_phone, receiver_name, receiver_phone, sender_city, receiver_city, status
    FROM couriers
    WHERE status != 'delivered'
    ORDER BY created_at DESC
")->fetchAll();

$smsLogs = $pdo->query("
    SELECT s.*, c.consignment_no
    FROM sms_logs s
    JOIN couriers c ON s.courier_id = c.id
    WHERE s.type = 'delivery'
    ORDER BY s.sent_at DESC
    LIMIT 30
")->fetchAll();

$pageTitle = 'Delivery Confirmation SMS';
$role      = 'admin';
$activeNav = 'send_delivery_sms';
include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>
<?php if ($errors): ?><div class="flash flash--error"><span class="flash__icon">✖</span><div><?= implode('<br>',array_map('htmlspecialchars',$errors)) ?></div></div><?php endif; ?>

<div class="section-header"><h1>Delivery Confirmation SMS</h1></div>

<div class="form-card" style="margin-bottom:1.75rem;">
  <form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="sms_type" value="delivery">
    <div class="form-grid">
      <div class="form-group form-group--full">
        <label for="courier_id">Select Courier (Active Only)</label>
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
      <div class="form-group">
        <label for="phone_number">Confirm Send To *</label>
        <input type="tel" id="phone_number" name="phone_number" value="<?= e($_POST['phone_number'] ?? '') ?>">
      </div>
      <div class="form-group form-group--full">
        <label for="sms_message">Delivery Message *</label>
        <input type="hidden" id="msgTemplate" value="delivery">
        <textarea id="sms_message" name="message" rows="3"><?= e($_POST['message'] ?? '') ?></textarea>
      </div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.75rem;align-items:center;">
      <button type="submit" class="btn btn--primary">✅ Confirm Delivery &amp; Log SMS</button>
      <span class="text-muted" style="font-size:.75rem;">This will also update courier status to <strong>Delivered</strong>.</span>
    </div>
  </form>
</div>

<div class="section-header"><h2>Delivery SMS Log</h2></div>
<div class="table-wrap">
  <table>
    <thead><tr><th>Consignment</th><th>To</th><th>Message</th><th>Sent At</th></tr></thead>
    <tbody>
    <?php if (empty($smsLogs)): ?>
      <tr><td colspan="4"><div class="empty-state"><div class="empty-state__icon">📭</div><p>No delivery SMS logs yet.</p></div></td></tr>
    <?php else: ?>
      <?php foreach ($smsLogs as $log): ?>
      <tr>
        <td class="text-accent" style="font-weight:600;"><?= e($log['consignment_no']) ?></td>
        <td><?= e($log['phone_number']) ?></td>
        <td style="max-width:380px;font-size:.75rem;"><?= e($log['message']) ?></td>
        <td style="font-size:.75rem;"><?= e($log['sent_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
