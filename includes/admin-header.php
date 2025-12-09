<?php
// includes/admin-header.php

if (!isset($pageTitle)) {
    $pageTitle = 'FBCI Admin';
}

$currentUser = fbci_current_user($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <link
        rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/app.css?v=<?php echo time(); ?>"
    >

    <!-- Font Awesome FREE (icons only, no Pro) -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
</head>
<body class="bg-slate-100 min-h-screen text-fbci-ink">

<!-- Mobile overlay for sidebar -->
<div
    id="adminSidebarOverlay"
    class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"
></div>

<div class="min-h-screen flex">

    <!-- SIDEBAR (off-canvas on mobile) -->
    <aside
        id="adminSidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-fbci-primary text-fbci-white transform -translate-x-full transition-transform duration-200 md:translate-x-0 md:static md:flex md:flex-col"
    >
        <div class="h-16 flex items-center justify-between px-6 border-b border-fbci-navy/70">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-full bg-fbci-navy flex items-center justify-center text-xs font-semibold tracking-wide">
                    FBCI
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold">FBCI Admin</div>
                    <div class="text-[11px] text-fbci-accent/80">
                        <?php echo htmlspecialchars($currentUser['role'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            </div>

            <!-- Close button (mobile only) -->
            <button
                id="sidebarClose"
                type="button"
                class="md:hidden inline-flex items-center justify-center rounded-full h-8 w-8 text-fbci-white/80 hover:bg-fbci-navy"
                aria-label="Close admin menu"
            >
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard-admin.php"
               class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-fbci-navy <?php echo (strpos($_SERVER['PHP_SELF'], 'dashboard-admin.php') !== false) ? 'bg-fbci-navy' : ''; ?>">
                <i class="fa-solid fa-gauge text-xs opacity-80"></i>
                <span>Dashboard</span>
            </a>

            <!-- Placeholder links for later (examples) -->
            <a href="#"
               class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-fbci-navy">
                <i class="fa-solid fa-church text-xs opacity-80"></i>
                <span>Content</span>
            </a>
            <a href="#"
               class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-fbci-navy">
                <i class="fa-solid fa-gear text-xs opacity-80"></i>
                <span>Settings</span>
            </a>
        </nav>

        <div class="px-3 py-4 border-t border-fbci-navy/70 text-xs text-fbci-white/70">
            <div class="mb-2">
                <?php if ($currentUser): ?>
                    Signed in as
                    <span class="font-medium text-fbci-white">
                        <?php echo htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                <?php else: ?>
                    Not signed in
                <?php endif; ?>
            </div>
            <a href="<?php echo BASE_URL; ?>/public/logout.php"
               class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border border-fbci-accent/60 text-[11px] font-semibold hover:bg-fbci-accent/10">
                <i class="fa-solid fa-right-from-bracket mr-1 text-[10px]"></i>
                Log out
            </a>
        </div>
    </aside>

    <!-- MAIN COLUMN -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- TOP BAR -->
        <header class="h-16 flex items-center justify-between px-4 sm:px-6 bg-white border-b border-slate-200">
            <div class="flex items-center gap-3">
                <!-- Mobile menu button -->
                <button
                    id="sidebarToggle"
                    type="button"
                    class="inline-flex md:hidden items-center justify-center rounded-md border border-slate-300 px-2.5 py-1.5 text-xs text-slate-600 gap-1 bg-white hover:bg-slate-50"
                    aria-label="Open admin menu"
                    aria-expanded="false"
                >
                    <i class="fa-solid fa-bars text-xs"></i>
                    <span>Menu</span>
                </button>

                <div>
                    <h1 class="text-sm sm:text-base font-semibold text-slate-800">
                        <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
                    </h1>
                    <?php if (!empty($currentUser['name'])): ?>
                        <p class="text-[11px] text-slate-500">
                            Welcome, <?php echo htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-3 text-xs text-slate-500">
                <span class="px-2 py-1 rounded-full bg-fbci-accent/5 border border-fbci-accent/40 flex items-center gap-1 text-fbci-ink">
                    <i class="fa-regular fa-calendar text-[11px]"></i>
                    <span><?php echo date('M j, Y'); ?></span>
                </span>
            </div>
        </header>

        <!-- PAGE CONTENT WRAPPER -->
        <main class="flex-1 px-4 sm:px-6 py-6">
