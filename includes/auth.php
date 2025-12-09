<?php
// includes/auth.php

/**
 * Get the current logged-in user from the session, or null.
 *
 * @param PDO $pdo
 * @return array|null
 */
function fbci_current_user(PDO $pdo): ?array
{
    static $cachedUser = null;

    if ($cachedUser !== null) {
        return $cachedUser;
    }

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId || !ctype_digit((string) $userId)) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT id, name, email, role, is_active
        FROM users
        WHERE id = :id
        LIMIT 1
    ");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();

    if (!$user || (int) $user['is_active'] !== 1) {
        // Inactive or missing → clear session
        unset($_SESSION['user_id']);
        return null;
    }

    // Ensure role is one of our defined roles
    if (!in_array($user['role'], FBCI_ROLES, true)) {
        return null;
    }

    $cachedUser = $user;
    return $cachedUser;
}

/**
 * Check if someone is logged in.
 */
function fbci_is_logged_in(PDO $pdo): bool
{
    return fbci_current_user($pdo) !== null;
}

/**
 * Check if current user has a specific role (or one of multiple roles).
 *
 * @param PDO $pdo
 * @param string|array $roles
 */
function fbci_has_role(PDO $pdo, $roles): bool
{
    $user = fbci_current_user($pdo);
    if (!$user) {
        return false;
    }

    $roles = (array) $roles;
    return in_array($user['role'], $roles, true);
}

/**
 * Require the user to be logged in, or redirect to login page.
 */
function fbci_require_login(PDO $pdo): void
{
    if (!fbci_is_logged_in($pdo)) {
        // Later we’ll add redirect back URL
        fbci_redirect('/public/login.php');
    }
}

/**
 * Require that the user has at least one of the given roles.
 *
 * @param PDO $pdo
 * @param string|array $roles
 */
function fbci_require_role(PDO $pdo, $roles): void
{
    fbci_require_login($pdo);

    if (!fbci_has_role($pdo, $roles)) {
        // Simple 403 page for now; you can customize later
        http_response_code(403);
        echo 'Forbidden: You do not have permission to access this page.';
        exit;
    }
}
