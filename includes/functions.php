<?php
// ─── Helper / Utility Functions ─────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) { session_start(); }

/**
 * Generate a unique consignment number: CMS-YYYY-NNNNN
 */
function generateConsignmentNo(PDO $pdo): string {
    $year = date('Y');
    $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING_INDEX(consignment_no, '-', -1) AS UNSIGNED)) AS max_seq FROM couriers WHERE consignment_no LIKE 'CMS-{$year}-%'");
    $row = $stmt->fetch();
    $next = ($row['max_seq'] ?? 0) + 1;
    return sprintf('CMS-%s-%05d', $year, $next);
}

/**
 * Flash message — set a message in session to display once.
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Render and clear flash message HTML.
 */
function renderFlash(): string {
    if (empty($_SESSION['flash'])) return '';
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $type    = htmlspecialchars($flash['type']);
    $message = htmlspecialchars($flash['message']);
    $icon = $type === 'success' ? '✔' : ($type === 'error' ? '✖' : 'ℹ');
    return "<div class=\"flash flash--{$type}\" role=\"alert\"><span class=\"flash__icon\">{$icon}</span><span>{$message}</span></div>";
}

/**
 * Generate CSRF token and store in session.
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token.
 */
function validateCsrf(): void {
    $submitted = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submitted)) {
        http_response_code(403);
        die('CSRF token mismatch. Please go back and try again.');
    }
}

/**
 * Sanitize string for HTML output.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return status badge HTML.
 */
function statusBadge(string $status): string {
    $labels = [
        'booked'           => 'Booked',
        'in_transit'       => 'In Transit',
        'out_for_delivery' => 'Out for Delivery',
        'delivered'        => 'Delivered',
    ];
    $label = $labels[$status] ?? ucfirst($status);
    return "<span class=\"badge badge--{$status}\">" . e($label) . "</span>";
}

/**
 * Format date for display.
 */
function fmtDate(?string $date): string {
    if (!$date) return '—';
    return date('d M Y', strtotime($date));
}

/**
 * Paginate a PDO query result count.
 * Returns ['offset', 'total_pages', 'current_page']
 */
function paginate(PDO $pdo, string $countSql, array $params, int $perPage = 15): array {
    $stmt = $pdo->prepare($countSql);
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    $page  = max(1, (int)($_GET['page'] ?? 1));
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page  = min($page, $totalPages);
    return [
        'total'       => $total,
        'offset'      => ($page - 1) * $perPage,
        'total_pages' => $totalPages,
        'current_page'=> $page,
        'per_page'    => $perPage,
    ];
}

/**
 * Render pagination links HTML.
 */
function renderPagination(array $pg, string $baseUrl): string {
    if ($pg['total_pages'] <= 1) return '';
    $sep = strpos($baseUrl, '?') !== false ? '&' : '?';
    $html = '<nav class="pagination" aria-label="Pagination">';
    for ($i = 1; $i <= $pg['total_pages']; $i++) {
        $active = $i === $pg['current_page'] ? ' pagination__item--active' : '';
        $html .= "<a href=\"{$baseUrl}{$sep}page={$i}\" class=\"pagination__item{$active}\">{$i}</a>";
    }
    $html .= '</nav>';
    return $html;
}
