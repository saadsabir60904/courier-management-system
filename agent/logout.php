<?php
require_once __DIR__ . '/../includes/auth.php';
requireAgent();
unset($_SESSION['agent_id']);
unset($_SESSION['agent_name']);
unset($_SESSION['agent_city']);
header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/login.php');
exit;
