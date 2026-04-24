<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/login.php');
exit;
