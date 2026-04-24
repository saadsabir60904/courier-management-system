<?php
// ─── Authentication Helper Functions ────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) { session_start(); }

/**
 * Require admin session — redirect to login if not authenticated.
 */
function requireAdmin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/login.php');
        exit;
    }
}

/**
 * Require agent session — redirect to login if not authenticated.
 */
function requireAgent(): void {
    if (empty($_SESSION['agent_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/login.php');
        exit;
    }
}

/**
 * Require user session — redirect to login if not authenticated.
 */
function requireUser(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/login.php');
        exit;
    }
}

/**
 * Require any logged in session
 */
function requireLogin(): void {
    if (empty($_SESSION['user_id']) && empty($_SESSION['admin_id']) && empty($_SESSION['agent_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/index.php');
        exit;
    }
}

/**
 * Redirect logged-in admin away from login page.
 */
function redirectIfAdmin(): void {
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/admin/dashboard.php');
        exit;
    }
}

/**
 * Redirect logged-in agent away from login page.
 */
function redirectIfAgent(): void {
    if (!empty($_SESSION['agent_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/agent/dashboard.php');
        exit;
    }
}

/**
 * Redirect logged-in user away from login/register page.
 */
function redirectIfUser(): void {
    if (!empty($_SESSION['user_id'])) {
        header('Location: /E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/user/dashboard.php');
        exit;
    }
}
