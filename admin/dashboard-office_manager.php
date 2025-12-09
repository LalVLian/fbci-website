<?php
// admin/dashboard-office_manager.php
require __DIR__ . '/../includes/init.php';

fbci_require_role($pdo, 'office_manager');

$pageTitle = 'Office Manager Dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="grid gap-6 md:grid-cols-2">
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Office overview</h2>
        <p class="text-sm text-slate-600">
            This space will later include tools for managing messages, event registrations,
            and administrative notes.
        </p>
    </section>

    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Coming soon</h2>
        <p class="text-sm text-slate-600">
            We’ll connect this area to inbox, member records, and printable reports.
        </p>
    </section>
</div>

<?php
require __DIR__ . '/../includes/admin-footer.php';
