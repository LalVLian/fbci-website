<?php
// public/index.php
require __DIR__ . '/../includes/init.php';

$user = fbci_current_user($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FBCI – Site Bootstrap Check</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/app.css?v=<?php echo time(); ?>"
    >
</head>

<body>
    <h1>FBCI site is running.</h1>

    <?php if ($user): ?>
        <p>
            Logged in as:
            <strong><?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
            (role: <?php echo htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>)
        </p>
        <p><a href="<?php echo BASE_URL; ?>/admin/index.php">Go to admin dashboard</a></p>
        <p><a href="<?php echo BASE_URL; ?>/public/logout.php">Log out</a></p>
    <?php else: ?>
        <p>No user logged in yet.</p>
        <p><a href="<?php echo BASE_URL; ?>/public/login.php">Admin login</a></p>
    <?php endif; ?>
</body>
</html>
