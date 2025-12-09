<?php
// admin/index.php
require __DIR__ . '/../includes/init.php';

// Must be logged in
fbci_require_login($pdo);

$user = fbci_current_user($pdo);

if (!$user) {
    fbci_redirect('/public/login.php');
}

$role = $user['role'] ?? '';

switch ($role) {
    case 'super_admin':
    case 'admin':
        fbci_redirect('/admin/dashboard-admin.php');
        break;

    case 'pastor':
        fbci_redirect('/admin/dashboard-pastor.php');
        break;

    case 'office_manager':
        fbci_redirect('/admin/dashboard-office_manager.php');
        break;

    case 'media_team':
        fbci_redirect('/admin/dashboard-media.php');
        break;

    default:
        http_response_code(403);
        echo 'Forbidden: Unknown or unauthorized role.';
        exit;
}
