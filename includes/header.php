<?php
// ─── Shared Header / Navigation PHP Component ────────────────────────────────
if (!isset($pageTitle))
  $pageTitle = 'CMS';
if (!isset($role))
  $role = 'public';
if (!isset($activeNav))
  $activeNav = '';

$cssExtra = '';

// Sidebar nav data per role
$adminNav = [
  ['icon' => '◈', 'label' => 'Dashboard', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/dashboard.php', 'key' => 'dashboard'],
  ['icon' => '＋', 'label' => 'New Courier', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/new_courier.php', 'key' => 'new_courier'],
  ['icon' => '≡', 'label' => 'View Couriers', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/view_couriers.php', 'key' => 'view_couriers'],
  ['icon' => '✉', 'label' => 'Send SMS', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/send_sms.php', 'key' => 'send_sms'],
  ['icon' => '✉', 'label' => 'Delivery SMS', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/send_delivery_sms.php', 'key' => 'send_delivery_sms'],
  ['icon' => '👤', 'label' => 'Agents', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_agents.php', 'key' => 'manage_agents'],
  ['icon' => '＋', 'label' => 'Create Agent', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/create_agent.php', 'key' => 'create_agent'],
  ['icon' => '👥', 'label' => 'Customers', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/manage_customers.php', 'key' => 'manage_customers'],
  ['icon' => '⬇', 'label' => 'Download Report', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/download_report.php', 'key' => 'download_report'],
  ['icon' => '🔍', 'label' => 'Track Shipment', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/track.php', 'key' => 'track'],
];
$agentNav = [
  ['icon' => '◈', 'label' => 'Dashboard', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/dashboard.php', 'key' => 'dashboard'],
  ['icon' => '＋', 'label' => 'New Courier', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/new_courier.php', 'key' => 'new_courier'],
  ['icon' => '≡', 'label' => 'View Couriers', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/view_couriers.php', 'key' => 'view_couriers'],
  ['icon' => '✉', 'label' => 'Send SMS', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/send_sms.php', 'key' => 'send_sms'],
  ['icon' => '✉', 'label' => 'Delivery SMS', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/send_delivery_sms.php', 'key' => 'send_delivery_sms'],
  ['icon' => '📊', 'label' => 'Branch Status', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/branch_status.php', 'key' => 'branch_status'],
  ['icon' => '⬇', 'label' => 'Download Report', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/download_report.php', 'key' => 'download_report'],
  ['icon' => '🔍', 'label' => 'Track Shipment', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/track.php', 'key' => 'track'],
];
$userNav = [
  ['label' => 'Dashboard', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/dashboard.php'],
  ['label' => 'Logout', 'href' => '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/logout.php'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="CMS — Courier Management System. Track and manage shipments across Pakistan.">
  <title><?= htmlspecialchars($pageTitle) ?> | CMS Courier</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
  <link rel="stylesheet"
    href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>

<body>

  <!-- Page Wipe Overlay (cinematic navigation transition) -->
  <!-- Starts hidden off-screen left; main.js controls reveal on navigation -->
  <div id="pageWipe" style="transform:translateX(-101%)">
    <span class="page-wipe__logo">⧡ CMS</span>
  </div>

  <!-- Preloader: CSS auto-dismisses after 1s; JS dismisses instantly on DOMContentLoaded -->
  <div class="preloader" id="preloader">
    <div class="preloader__spinner"></div>
  </div>

  <?php if ($role === 'admin' || $role === 'agent'): ?>
    <!-- ═══════════════════ SIDEBAR LAYOUT ═══════════════════ -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="layout">
      <aside class="sidebar" id="sidebar">
        <div class="sidebar__logo">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/index.php" class="logo-mark"
            style="text-decoration:none; color:inherit;">⬡ CMS</a>
          <span class="logo-sub"><?= $role === 'admin' ? 'Admin Control' : 'Agent Portal' ?></span>
        </div>
        <nav class="sidebar__nav" aria-label="Main Navigation">
          <?php
          $navItems = $role === 'admin' ? $adminNav : $agentNav;
          foreach ($navItems as $item):
            $isActive = $activeNav === $item['key'] ? ' active' : '';
            ?>
            <a href="<?= $item['href'] ?>" class="nav-item<?= $isActive ?>">
              <span class="nav-icon"><?= $item['icon'] ?></span>
              <?= htmlspecialchars($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>
        <div class="sidebar__footer">
          <div class="sidebar__user">
            <?php if ($role === 'admin' && !empty($_SESSION['admin_name'])): ?>
              <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong>
              <span>Administrator</span>
            <?php elseif ($role === 'agent' && !empty($_SESSION['agent_name'])): ?>
              <strong><?= htmlspecialchars($_SESSION['agent_name']) ?></strong>
              <span><?= htmlspecialchars($_SESSION['agent_city'] ?? '') ?> Branch</span>
            <?php endif; ?>
          </div>
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $role ?>/logout.php"
            class="btn btn--ghost btn--sm" style="width:100%;justify-content:center;">⏻ Logout</a>
        </div>
      </aside>
      <div class="main">
        <header class="topbar">
          <div style="display:flex;align-items:center;gap:.85rem;">
            <button class="hamburger" id="hamburgerBtn" aria-label="Menu">☰</button>
            <span class="topbar__title"><?= htmlspecialchars($pageTitle) ?></span>
          </div>
          <div class="topbar__right">
            <span class="tag"><?= strtoupper($role) ?></span>
            <?php if ($role === 'agent' && !empty($_SESSION['agent_city'])): ?>
              <span class="tag text-accent"><?= htmlspecialchars($_SESSION['agent_city']) ?></span>
            <?php endif; ?>
          </div>
        </header>
        <div class="content page-content">

        <?php elseif ($role === 'user'): ?>
          <!-- ═══════════════════ TOP NAVBAR / USER LAYOUT ═══════════════════ -->
          <nav class="navbar">
            <div class="navbar__container">
              <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/index.php"
                class="navbar__brand">⬡ CMS</a>
              <div class="navbar__links">
                <?php foreach ($userNav as $link): ?>
                  <a href="<?= $link['href'] ?>"><?= htmlspecialchars($link['label']) ?></a>
                <?php endforeach; ?>
                <?php if (!empty($_SESSION['user_name'])): ?>
                  <span
                    style="color:var(--muted);font-size:.75rem;border-left:1px solid var(--border);padding-left:.75rem;">
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                  </span>
                <?php endif; ?>
              </div>
            </div>
          </nav>
          <div class="page-content">

          <?php else: ?>
            <!-- ═══════════════════ PUBLIC / LANDING LAYOUT ═══════════════════ -->
            <div class="page-content">
            <?php endif; ?>