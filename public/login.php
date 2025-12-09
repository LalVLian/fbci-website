<?php
// public/login.php
require __DIR__ . '/../includes/init.php';

$error = '';
$email = '';

// If already logged in, send to admin for now (later we'll route by role)
if (fbci_is_logged_in($pdo)) {
    fbci_redirect('/admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        // Look up active user by email
        $stmt = $pdo->prepare("
            SELECT id, name, email, password_hash, role, is_active
            FROM users
            WHERE email = :email
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || (int)$user['is_active'] !== 1) {
            $error = 'Invalid credentials.';
        } else {
            if (!in_array($user['role'], FBCI_ROLES, true)) {
                $error = 'Your account role is not allowed to access this site.';
            } elseif (!password_verify($password, $user['password_hash'])) {
                $error = 'Invalid credentials.';
            } else {
                // Success: store user id and redirect
                $_SESSION['user_id'] = (int)$user['id'];

                // Later: route by role here if needed
                fbci_redirect('/admin/index.php');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FBCI – Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/app.css?v=<?php echo time(); ?>"
    >
</head>

<body>
    <div class="login-wrapper">
        <h1>FBCI Admin Login</h1>
        <p class="subtitle">Sign in to manage the website.</p>

        <?php if ($error): ?>
            <div class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    required
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-primary">Sign in</button>
        </form>

        <div class="login-footer">
            &copy; <?php echo date('Y'); ?> FBCI. All rights reserved.
        </div>
    </div>
</body>
</html>
