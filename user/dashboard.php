<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireUser();
require_once __DIR__ . '/../db/connect.php';

$pageTitle = 'My Dashboard';
$role = 'user';
$activeNav = 'dashboard';

// Fetch total couriers tracked (any consignment searched by this user's session isn't stored,
// but we can show total couriers in the system as a public stat)
$totalCouriers = $pdo->query("SELECT COUNT(*) FROM couriers")->fetchColumn();
$deliveredCount = $pdo->query("SELECT COUNT(*) FROM couriers WHERE status='delivered'")->fetchColumn();
$inTransitCount = $pdo->query("SELECT COUNT(*) FROM couriers WHERE status='in_transit'")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>
<?= renderFlash() ?>

<style>
  /* ── User Dashboard Premium Styles ── */
  .ud-welcome {
    margin-bottom: 2rem;
  }

  .ud-welcome__eyebrow {
    font-family: 'IBM Plex Mono', monospace;
    font-size: .65rem;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: .5rem;
  }

  .ud-welcome__title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 2.2rem;
    font-weight: 800;
    letter-spacing: .04em;
    color: #fff;
    line-height: 1.1;
  }

  .ud-welcome__title span {
    color: var(--muted);
  }

  /* ── Track Card ── */
  .ud-track-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 14px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
  }

  .ud-track-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, #fff 0%, rgba(255,255,255,0.1) 100%);
    border-radius: 14px 14px 0 0;
  }

  .ud-track-card__label {
    font-family: 'IBM Plex Mono', monospace;
    font-size: .68rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .5rem;
  }

  .ud-track-card__label::before {
    content: '';
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #fff;
    animation: pulse-dot 2s ease infinite;
  }

  @keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.7); }
  }

  .ud-track-form {
    display: flex;
    gap: 1rem;
    align-items: stretch;
  }

  .ud-track-input {
    flex: 1;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    padding: .85rem 1.25rem;
    color: #fff;
    font-family: 'IBM Plex Mono', monospace;
    font-size: .9rem;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    min-width: 0;
  }

  .ud-track-input:focus {
    border-color: rgba(255,255,255,0.5);
    box-shadow: 0 0 0 3px rgba(255,255,255,0.06);
  }

  .ud-track-input::placeholder {
    color: rgba(255,255,255,0.2);
  }

  .ud-track-btn {
    background: #fff;
    color: #000;
    border: none;
    border-radius: 10px;
    padding: .85rem 2rem;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    transition: background .2s, transform .15s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: .5rem;
  }

  .ud-track-btn:hover {
    background: #e8e8e8;
    transform: translateY(-1px);
  }

  /* ── Stats Row ── */
  .ud-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
    margin-bottom: 2rem;
  }

  .ud-stat {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    transition: border-color .2s, transform .2s;
  }

  .ud-stat:hover {
    border-color: rgba(255,255,255,0.18);
    transform: translateY(-3px);
  }

  .ud-stat__val {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 2.4rem;
    font-weight: 800;
    color: #fff;
    line-height: 1;
    margin-bottom: .3rem;
  }

  .ud-stat__lbl {
    font-size: .72rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .1em;
  }

  /* ── Info Cards Row ── */
  .ud-info-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin-bottom: 2rem;
  }

  .ud-info-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 1.75rem;
  }

  .ud-info-card__title {
    font-size: .78rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .1em;
    margin-bottom: 1.25rem;
    padding-bottom: .75rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex;
    align-items: center;
    gap: .5rem;
  }

  .ud-steps {
    display: flex;
    flex-direction: column;
    gap: .85rem;
  }

  .ud-step {
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .ud-step__dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .7rem;
    flex-shrink: 0;
    color: var(--muted);
  }

  .ud-step__text {
    font-size: .82rem;
    color: var(--muted);
    line-height: 1.4;
  }

  .ud-step__text strong {
    color: #ddd;
    display: block;
    font-size: .85rem;
  }

  /* Support contacts */
  .ud-contacts {
    display: flex;
    flex-direction: column;
    gap: .85rem;
  }

  .ud-contact-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: .6rem .75rem;
    border-radius: 8px;
    background: rgba(255,255,255,0.025);
  }

  .ud-contact-city {
    font-size: .78rem;
    color: var(--muted);
    min-width: 70px;
    text-transform: uppercase;
    letter-spacing: .08em;
  }

  .ud-contact-num {
    font-family: 'IBM Plex Mono', monospace;
    font-size: .8rem;
    color: #ddd;
  }

  @media (max-width: 640px) {
    .ud-track-form { flex-direction: column; }
    .ud-stats { grid-template-columns: 1fr; }
    .ud-info-row { grid-template-columns: 1fr; }
  }
</style>

<!-- Welcome Header -->
<div class="ud-welcome" data-aos="fade-up">
  <div class="ud-welcome__eyebrow">⬡ Customer Dashboard</div>
  <div class="ud-welcome__title">
    Welcome back,<br>
    <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
  </div>
</div>

<!-- Track Shipment Card -->
<div class="ud-track-card" data-aos="fade-up">
  <div class="ud-track-card__label">Live Shipment Tracker</div>
  <form class="ud-track-form" method="POST"
    action="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/track.php">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input
      class="ud-track-input"
      type="text"
      id="consignment_no"
      name="consignment_no"
      placeholder="Enter consignment number e.g. CMS-2026-00001"
      required
      autofocus>
    <button type="submit" class="ud-track-btn">Track Now →</button>
  </form>
</div>

<!-- Live Stats Row -->
<div class="ud-stats" data-aos="fade-up" data-aos-delay="80">
  <div class="ud-stat">
    <div class="ud-stat__val"><?= number_format($totalCouriers) ?></div>
    <div class="ud-stat__lbl">Total Shipments</div>
  </div>
  <div class="ud-stat">
    <div class="ud-stat__val"><?= number_format($deliveredCount) ?></div>
    <div class="ud-stat__lbl">Delivered</div>
  </div>
  <div class="ud-stat">
    <div class="ud-stat__val"><?= number_format($inTransitCount) ?></div>
    <div class="ud-stat__lbl">In Transit</div>
  </div>
</div>

<!-- Info Row -->
<div class="ud-info-row" data-aos="fade-up" data-aos-delay="160">
  <!-- How to track -->
  <div class="ud-info-card">
    <div class="ud-info-card__title">📋 How It Works</div>
    <div class="ud-steps">
      <div class="ud-step">
        <div class="ud-step__dot">1</div>
        <div class="ud-step__text">
          <strong>Enter Consignment Number</strong>
          Your tracking ID starts with CMS- followed by digits.
        </div>
      </div>
      <div class="ud-step">
        <div class="ud-step__dot">2</div>
        <div class="ud-step__text">
          <strong>View Live Status</strong>
          See your parcel's current stage on an animated timeline.
        </div>
      </div>
      <div class="ud-step">
        <div class="ud-step__dot">3</div>
        <div class="ud-step__text">
          <strong>Print or Share</strong>
          Download a print-ready status page for your records.
        </div>
      </div>
    </div>
  </div>

  <!-- Support Contacts -->
  <div class="ud-info-card">
    <div class="ud-info-card__title">📞 Branch Support</div>
    <div class="ud-contacts">
      <div class="ud-contact-item">
        <span class="ud-contact-city">Karachi</span>
        <span class="ud-contact-num">021-000-0001</span>
      </div>
      <div class="ud-contact-item">
        <span class="ud-contact-city">Lahore</span>
        <span class="ud-contact-num">042-000-0002</span>
      </div>
      <div class="ud-contact-item">
        <span class="ud-contact-city">Islamabad</span>
        <span class="ud-contact-num">051-000-0003</span>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>