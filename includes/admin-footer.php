<?php
// includes/admin-footer.php
?>
        </main>

        <!-- SIMPLE ADMIN FOOTER (separate from public site footer) -->
        <footer class="border-t border-slate-200 bg-white">
            <div class="px-4 sm:px-6 py-3 text-[11px] text-slate-500 flex justify-between">
                <span>&copy; <?php echo date('Y'); ?> FBCI Admin.</span>
                <span>Internal use only.</span>
            </div>
        </footer>
    </div> <!-- /main column -->

</div> <!-- /min-h-screen flex -->

<!-- Mobile sidebar toggle script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('sidebarToggle');
    var closeBtn  = document.getElementById('sidebarClose');
    var sidebar   = document.getElementById('adminSidebar');
    var overlay   = document.getElementById('adminSidebarOverlay');

    if (!sidebar) return;

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        if (overlay) overlay.classList.remove('hidden');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        if (overlay) overlay.classList.add('hidden');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            closeSidebar();
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            closeSidebar();
        });
    }
});
</script>

</body>
</html>
