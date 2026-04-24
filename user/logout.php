<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/login.php');
exit;
