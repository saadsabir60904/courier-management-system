<?php
require_once __DIR__ . '/db/connect.php';
$freshHash = password_hash('Admin@1234', PASSWORD_DEFAULT);

try {
    // 1. Update user Saad's name
    $pdo->query("UPDATE users SET name = 'Saad' WHERE email = 'saad@gmail.com'");

    // 2. Update existing agents with the first 3 names
    $pdo->query("UPDATE agents SET name = 'Hassan Ahmed' WHERE id = 1");
    $pdo->query("UPDATE agents SET name = 'Muhummad Zohaib Khan' WHERE id = 2");
    $pdo->query("UPDATE agents SET name = 'Muhummad Saad' WHERE id = 3");

    // 3. Insert the next 3 agents if they don't exist
    $newAgents = [
        ['MUHAMMAD INSHAAL', 'agent_inshaal', 'Peshawar', 'inshaal@cms.com'],
        ['JEHANZAIB', 'agent_jehanzaib', 'Quetta', 'jehanzaib@cms.com'],
        ['AYAN HUSSAIN', 'agent_ayan', 'Multan', 'ayan@cms.com']
    ];

    foreach($newAgents as $a) {
        $stmt = $pdo->prepare("SELECT id FROM agents WHERE username=?");
        $stmt->execute([$a[1]]);
        if(!$stmt->fetch()) {
            $ins = $pdo->prepare("INSERT INTO agents (name, username, password_hash, branch_city, email) VALUES (?, ?, ?, ?, ?)");
            $ins->execute([$a[0], $a[1], $freshHash, $a[2], $a[3]]);
        }
    }
    
    echo "Agents and user names updated!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
