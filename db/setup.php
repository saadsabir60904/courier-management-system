<?php
/**
 * CMS — One-Time Database Setup Script
 * ─────────────────────────────────────
 * Run this ONCE by visiting:
 *   http://localhost/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/db/setup.php
 *
 * This script:
 *   1. Creates the courier_system database and all tables
 *   2. Seeds all sample data with CORRECTLY HASHED passwords
 *   3. Confirms everything is ready
 *
 * DELETE or RENAME this file after setup is complete!
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ─── Config ──────────────────────────────────────────────────────────────────
$host    = 'localhost';
$dbUser  = 'root';          // ← Change if needed
$dbPass  = '';              // ← Change if needed
$dbName  = 'courier_system';

$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';

// ─── Run Setup ────────────────────────────────────────────────────────────────
$log = [];
$success = false;

if ($confirmed) {
    try {
        // Step 1: Connect without selecting DB
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        // Step 2: Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");
        $log[] = ['ok', "Database `$dbName` created / verified."];

        // Step 3: Create tables
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username     VARCHAR(50)  NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            name         VARCHAR(100) NOT NULL,
            email        VARCHAR(150) NOT NULL UNIQUE,
            created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS agents (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username     VARCHAR(50)  NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            name         VARCHAR(100) NOT NULL,
            email        VARCHAR(150) NOT NULL UNIQUE,
            phone        VARCHAR(20),
            branch_city  VARCHAR(100) NOT NULL,
            status       ENUM('active','inactive') DEFAULT 'active',
            created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name         VARCHAR(100) NOT NULL,
            email        VARCHAR(150) NOT NULL UNIQUE,
            phone        VARCHAR(20),
            password_hash VARCHAR(255) NOT NULL,
            created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS couriers (
            id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            consignment_no    VARCHAR(20)  NOT NULL UNIQUE,
            sender_name       VARCHAR(100) NOT NULL,
            sender_address    TEXT         NOT NULL,
            sender_city       VARCHAR(100) NOT NULL,
            sender_phone      VARCHAR(20)  NOT NULL,
            receiver_name     VARCHAR(100) NOT NULL,
            receiver_address  TEXT         NOT NULL,
            receiver_city     VARCHAR(100) NOT NULL,
            receiver_phone    VARCHAR(20)  NOT NULL,
            courier_type      ENUM('standard','express','fragile','document') DEFAULT 'standard',
            delivery_date     DATE,
            company           VARCHAR(100),
            weight            DECIMAL(8,2),
            charges           DECIMAL(10,2),
            status            ENUM('booked','in_transit','out_for_delivery','delivered') DEFAULT 'booked',
            agent_id          INT UNSIGNED,
            created_by_role   ENUM('admin','agent') DEFAULT 'admin',
            created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS sms_logs (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            courier_id   INT UNSIGNED NOT NULL,
            type         ENUM('from_to','delivery') NOT NULL,
            phone_number VARCHAR(20) NOT NULL,
            message      TEXT NOT NULL,
            sent_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (courier_id) REFERENCES couriers(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS reports (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            generated_by INT UNSIGNED NOT NULL,
            role         ENUM('admin','agent') NOT NULL,
            filter_type  ENUM('date','city') NOT NULL,
            filter_value VARCHAR(255),
            created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $log[] = ['ok', 'All 6 tables created/verified.'];

        // Step 4: Seed Admin
        $adminHash = password_hash('Admin@1234', PASSWORD_BCRYPT);
        $s = $pdo->prepare("INSERT IGNORE INTO admins (username, password_hash, name, email) VALUES (?,?,?,?)");
        $s->execute(['admin', $adminHash, 'System Administrator', 'admin@couriersystem.com']);
        $log[] = ['ok', 'Admin seeded. Login: admin / Admin@1234'];

        // Step 5: Seed Agents
        $agentHash = password_hash('Agent@1234', PASSWORD_BCRYPT);
        $agents = [
            ['agent_karachi',   'Imran Khan',  'imran@cms.com', '0312-1234567', 'Karachi'],
            ['agent_lahore',    'Sara Ahmed',  'sara@cms.com',  '0321-9876543', 'Lahore'],
            ['agent_islamabad', 'Ali Hassan',  'ali@cms.com',   '0333-5556677', 'Islamabad'],
        ];
        $s = $pdo->prepare("INSERT IGNORE INTO agents (username,password_hash,name,email,phone,branch_city,status) VALUES (?,?,?,?,?,?,'active')");
        foreach ($agents as $ag) $s->execute([$ag[0],$agentHash,$ag[1],$ag[2],$ag[3],$ag[4]]);
        $log[] = ['ok', '3 Agents seeded. Login: agent_karachi / Agent@1234 (also agent_lahore, agent_islamabad)'];

        // Step 6: Seed Users
        $userHash = password_hash('User@1234', PASSWORD_BCRYPT);
        $users = [
            ['Muhammad Bilal',  'bilal@email.com',  '0311-1111111'],
            ['Ayesha Siddiqui', 'ayesha@email.com', '0322-2222222'],
            ['Usman Tariq',     'usman@email.com',  '0333-3333333'],
            ['Fatima Zahra',    'fatima@email.com', '0344-4444444'],
            ['Hassan Raza',     'hassan@email.com', '0355-5555555'],
        ];
        $s = $pdo->prepare("INSERT IGNORE INTO users (name,email,phone,password_hash) VALUES (?,?,?,?)");
        foreach ($users as $u) $s->execute([$u[0],$u[1],$u[2],$userHash]);
        $log[] = ['ok', '5 Users seeded. Login: bilal@email.com / User@1234'];

        // Step 7: Get agent IDs
        $agentIds = [];
        $res = $pdo->query("SELECT id, branch_city FROM agents");
        foreach ($res->fetchAll() as $row) $agentIds[$row['branch_city']] = $row['id'];
        $kId = $agentIds['Karachi']   ?? 1;
        $lId = $agentIds['Lahore']    ?? 2;
        $iId = $agentIds['Islamabad'] ?? 3;

        // Step 8: Seed Couriers
        $couriers = [
            ['CMS-2026-00001','Muhammad Bilal','12-A Street 5, DHA','Karachi','0311-1111111','Ayesha Siddiqui','44 Gulberg III','Lahore','0322-2222222','express','2026-04-10','TCS Express',1.5,450.00,'in_transit',$kId,'admin'],
            ['CMS-2026-00002','Usman Tariq','78 Johar Town','Lahore','0333-3333333','Hassan Raza','G-10 Markaz','Islamabad','0355-5555555','standard','2026-04-12','CMS Logistics',2.0,320.00,'booked',$lId,'admin'],
            ['CMS-2026-00003','Fatima Zahra','F-8, Islamabad','Islamabad','0344-4444444','Muhammad Bilal','15A PECHS Block 2','Karachi','0311-1111111','fragile','2026-04-09','SafeShip',0.8,780.00,'out_for_delivery',$iId,'agent'],
            ['CMS-2026-00004','Hassan Raza','G-11 Sector 3, Islamabad','Islamabad','0355-5555555','Usman Tariq','17 Model Town','Lahore','0333-3333333','document','2026-04-08','QuickDoc',0.2,150.00,'delivered',$iId,'agent'],
            ['CMS-2026-00005','Ayesha Siddiqui','Liberty Market, Lahore','Lahore','0322-2222222','Fatima Zahra','H-13 Gulshan Iqbal','Karachi','0344-4444444','standard','2026-04-15','CMS Logistics',3.2,520.00,'booked',$kId,'admin'],
            ['CMS-2026-00006','Muhammad Bilal','22 Clifton Block 4, Karachi','Karachi','0311-1111111','Ali Hassan','Blue Area, F-7','Islamabad','0333-5556677','express','2026-04-11','TCS Express',1.0,600.00,'in_transit',$kId,'agent'],
            ['CMS-2026-00007','Sara Ahmed','100 Canal Bank Rd, Lahore','Lahore','0321-9876543','Ayesha Siddiqui','206 Tariq Road','Karachi','0322-2222222','standard','2026-04-14','CMS Logistics',4.5,480.00,'delivered',$lId,'admin'],
            ['CMS-2026-00008','Hassan Raza','I-10/3 Islamabad','Islamabad','0355-5555555','Muhammad Bilal','Gulshan-e-Iqbal Block 7','Karachi','0311-1111111','fragile','2026-04-16','SafeShip',2.5,950.00,'booked',$iId,'admin'],
            ['CMS-2026-00009','Usman Tariq','Defence Rd, Lahore','Lahore','0333-3333333','Fatima Zahra','Clifton Block 9','Karachi','0344-4444444','express','2026-04-13','TCS Express',0.5,350.00,'in_transit',$lId,'agent'],
            ['CMS-2026-00010','Fatima Zahra','Sector F-6, Islamabad','Islamabad','0344-4444444','Hassan Raza','Johar Town, Lahore','Lahore','0355-5555555','document','2026-04-17','QuickDoc',0.3,180.00,'out_for_delivery',$iId,'admin'],
        ];
        $s = $pdo->prepare("INSERT IGNORE INTO couriers (consignment_no,sender_name,sender_address,sender_city,sender_phone,receiver_name,receiver_address,receiver_city,receiver_phone,courier_type,delivery_date,company,weight,charges,status,agent_id,created_by_role) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        foreach ($couriers as $co) $s->execute($co);
        $log[] = ['ok', '10 sample couriers seeded.'];

        // Step 9: Seed SMS logs
        $cIds = [];
        $res  = $pdo->query("SELECT id, consignment_no FROM couriers");
        foreach ($res->fetchAll() as $row) $cIds[$row['consignment_no']] = $row['id'];

        $smsSeed = [
            [$cIds['CMS-2026-00001'] ?? 1,'from_to','0311-1111111','Dear Muhammad Bilal, your courier CMS-2026-00001 has been booked and is now In Transit. Expected delivery: 10-Apr-2026.'],
            [$cIds['CMS-2026-00001'] ?? 1,'from_to','0322-2222222','Dear Ayesha Siddiqui, your parcel CMS-2026-00001 from Karachi is In Transit and will arrive by 10-Apr-2026.'],
            [$cIds['CMS-2026-00004'] ?? 4,'delivery','0333-3333333','Dear Usman Tariq, your parcel CMS-2026-00004 has been DELIVERED successfully. Thank you for choosing CMS Logistics!'],
            [$cIds['CMS-2026-00007'] ?? 7,'delivery','0322-2222222','Dear Ayesha Siddiqui, your parcel CMS-2026-00007 has been DELIVERED successfully. Thank you for choosing CMS Logistics!'],
        ];
        $s = $pdo->prepare("INSERT IGNORE INTO sms_logs (courier_id,type,phone_number,message) VALUES (?,?,?,?)");
        foreach ($smsSeed as $sms) $s->execute($sms);
        $log[] = ['ok', '4 sample SMS logs seeded.'];

        $success = true;
        $log[] = ['ok', '🎉 Setup complete! You can now use the application.'];

    } catch (PDOException $e) {
        $log[] = ['err', 'DB Error: ' . $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CMS — Database Setup</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=IBM+Plex+Mono:wght@400;500&display=swap">
  <style>
    :root{--bg:#0D1117;--surface:#1C2333;--border:#2D3748;--accent:#F59E0B;--text:#E5E7EB;--muted:#6B7280;--success:#10B981;--danger:#EF4444;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'IBM Plex Mono',monospace;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;}
    .card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:2.5rem 2rem;width:100%;max-width:620px;box-shadow:0 8px 32px rgba(0,0,0,.6);}
    h1{font-family:'Barlow Condensed',sans-serif;font-size:2rem;font-weight:800;color:var(--accent);letter-spacing:.08em;margin-bottom:.4rem;}
    .sub{font-size:.78rem;color:var(--muted);margin-bottom:1.5rem;}
    .warn{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:8px;padding:1rem;font-size:.8rem;color:#F87171;margin-bottom:1.5rem;line-height:1.6;}
    .form-group{margin-bottom:1rem;}
    label{display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:.35rem;}
    input{width:100%;background:var(--bg);color:var(--text);border:1px solid var(--border);border-radius:6px;padding:.6rem .85rem;font-family:'IBM Plex Mono',monospace;font-size:.82rem;outline:none;}
    input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(245,158,11,.15);}
    .btn{display:inline-block;background:var(--accent);color:#000;border:none;padding:.75rem 1.75rem;border-radius:6px;font-family:'IBM Plex Mono',monospace;font-size:.88rem;font-weight:700;cursor:pointer;width:100%;margin-top:.5rem;}
    .btn:hover{background:#FBB536;}
    .log{margin-top:1.5rem;display:flex;flex-direction:column;gap:.5rem;}
    .log-item{display:flex;align-items:flex-start;gap:.6rem;font-size:.78rem;padding:.6rem .85rem;border-radius:6px;}
    .log-ok{background:rgba(16,185,129,.1);color:#34D399;}
    .log-err{background:rgba(239,68,68,.1);color:#F87171;}
    .divider{border:none;border-top:1px solid var(--border);margin:1.25rem 0;}
    .portal-links{display:flex;flex-direction:column;gap:.5rem;margin-top:1rem;}
    .portal-link{display:block;background:var(--bg);border:1px solid var(--border);border-radius:6px;padding:.6rem 1rem;font-size:.78rem;color:var(--accent);text-decoration:none;transition:border-color .2s;}
    .portal-link:hover{border-color:var(--accent);}
    .note{font-size:.72rem;color:var(--muted);margin-top:1rem;padding:.75rem;background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.15);border-radius:6px;line-height:1.7;}
  </style>
</head>
<body>
<div class="card">
  <h1>⬡ CMS Setup</h1>
  <p class="sub">One-time database initialization for Courier Management System</p>

  <?php if (!$confirmed): ?>
  <div class="warn">
    ⚠️ <strong>Warning:</strong> This script will create the <code>courier_system</code> database and insert sample data.
    If the database already exists, tables will be created (no data is dropped). Existing records with duplicate keys will be skipped.
    <br><br>
    🗑️ <strong>Delete this file</strong> after setup is complete for security.
  </div>
  <form method="POST">
    <input type="hidden" name="confirm" value="yes">
    <div class="form-group">
      <label>MySQL Host</label>
      <input type="text" value="localhost" readonly>
    </div>
    <div class="form-group">
      <label>Database Name</label>
      <input type="text" value="courier_system" readonly>
    </div>
    <p style="font-size:.75rem;color:var(--muted);margin-bottom:1rem;">
      ℹ️ To change MySQL credentials, edit the <code>$dbUser</code> / <code>$dbPass</code> variables at the top of this file, and also update <code>db/connect.php</code>.
    </p>
    <button type="submit" class="btn">🚀 Run Setup Now</button>
  </form>

  <?php else: ?>
  <!-- Show log -->
  <div class="log">
    <?php foreach ($log as [$type, $msg]): ?>
      <div class="log-item log-<?= $type === 'ok' ? 'ok' : 'err' ?>">
        <?= $type === 'ok' ? '✔' : '✖' ?> <?= htmlspecialchars($msg) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($success): ?>
  <hr class="divider">
  <p style="font-size:.85rem;font-weight:600;margin-bottom:.75rem;">✅ Database ready! Access your portals:</p>
  <div class="portal-links">
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/login.php" class="portal-link">🛡 Admin Portal → admin / Admin@1234</a>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/login.php" class="portal-link">📦 Agent Portal → agent_karachi / Agent@1234</a>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/login.php"  class="portal-link">👤 User Portal  → bilal@email.com / User@1234</a>
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/"                class="portal-link">🏠 Landing Page →</a>
  </div>
  <div class="note">
    🔐 <strong>Security reminder:</strong> Delete or rename <code>db/setup.php</code> now that setup is complete. Leaving this file accessible is a security risk.
  </div>
  <?php else: ?>
  <p style="color:#F87171;margin-top:1rem;font-size:.82rem;">Setup failed. Check the errors above and verify your MySQL credentials in this file.</p>
  <form method="POST"><input type="hidden" name="confirm" value="yes"><button type="submit" class="btn" style="background:var(--danger);color:#fff;">Retry</button></form>
  <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
