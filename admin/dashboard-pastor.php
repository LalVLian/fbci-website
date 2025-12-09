<?php
// admin/dashboard-pastor.php
require __DIR__ . '/../includes/init.php';

fbci_require_role($pdo, 'pastor');

$pageTitle = 'Pastor Dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="grid gap-6 md:grid-cols-2">
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Your area</h2>
        <p class="text-sm text-slate-600">
            Here you will later manage sermons, scriptures, and key announcements for the church.
        </p>
    </section>

    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Next steps</h2>
        <p class="text-sm text-slate-600">
            We’ll add sermon creation, media attachments, and scheduling tools in this area.
        </p>
    </section>
</div>

<?php
require __DIR__ . '/../includes/admin-footer.php';
