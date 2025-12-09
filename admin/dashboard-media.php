<?php
// admin/dashboard-media.php
require __DIR__ . '/../includes/init.php';

fbci_require_role($pdo, 'media_team');

$pageTitle = 'Media Team Dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="grid gap-6 md:grid-cols-2">
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Media overview</h2>
        <p class="text-sm text-slate-600">
            This area will later let you manage sermons media, images, and livestream info for the site.
        </p>
    </section>

    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Next steps</h2>
        <p class="text-sm text-slate-600">
            We’ll add upload tools, media libraries, and homepage highlights here.
        </p>
    </section>
</div>

<?php
require __DIR__ . '/../includes/admin-footer.php';
