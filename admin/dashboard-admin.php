<?php
// admin/dashboard-admin.php
require __DIR__ . '/../includes/init.php';

// Only super_admin and admin
fbci_require_role($pdo, ['super_admin', 'admin']);

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="grid gap-6 md:grid-cols-3">
    <!-- Overview card -->
    <section class="md:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Overview</h2>
        <p class="text-sm text-slate-600">
            This is the main control panel for the FBCI website. From here you’ll later manage
            users, site settings, sermons, events, and homepage content.
        </p>
    </section>

    <!-- Quick actions -->
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Quick actions</h2>
        <div class="space-y-2 text-sm">
            <a href="#"
               class="block px-3 py-2 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50">
                Manage users (coming soon)
            </a>
            <a href="#"
               class="block px-3 py-2 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50">
                Site settings (coming soon)
            </a>
        </div>
    </section>
</div>

<?php
require __DIR__ . '/../includes/admin-footer.php';
