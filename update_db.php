<?php
require_once __DIR__ . '/db/connect.php';

// Generate a fresh hash using the local PHP environment
$freshHash = password_hash('Admin@1234', PASSWORD_DEFAULT);

try {
    // Update Admins
    $stmt = $pdo->prepare("UPDATE admins SET password_hash = ?");
    $stmt->execute([$freshHash]);
    
    // Update Agents
    $stmt = $pdo->prepare("UPDATE agents SET password_hash = ?");
    $stmt->execute([$freshHash]);
    
    // Update Users
    $stmt = $pdo->prepare("UPDATE users SET password_hash = ?");
    $stmt->execute([$freshHash]);

    // Change bilal@email.com to saad@gmail.com
    $stmt = $pdo->prepare("UPDATE users SET email = 'saad@gmail.com' WHERE email = 'bilal@email.com'");
    $stmt->execute();
    
    echo "Successfully updated password hashes and changed bilal's email to saad@gmail.com!";
} catch (PDOException $e) {
    echo "Error updating DB: " . $e->getMessage();
}
