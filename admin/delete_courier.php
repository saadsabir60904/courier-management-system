<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../db/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php');
    exit;
}
validateCsrf();

$id = (int)($_POST['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM couriers WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'Courier deleted successfully.');
} else {
    setFlash('error', 'Invalid courier ID.');
}
header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php');
exit;
