(function () {
    const dashboard = document.querySelector('.dashboard');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const searchInput = document.getElementById('globalSearchInput');

    // 1. Toggle Sidebar & Simpan Status di localStorage
    if (dashboard && sidebarToggle) {
        const savedState = localStorage.getItem('scoutware_sidebar_collapsed');
        if (savedState === '1' && window.innerWidth > 720) {
            dashboard.classList.add('sidebar-collapsed');
        }

        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 720) {
                dashboard.classList.toggle('sidebar-open');
            } else {
                dashboard.classList.toggle('sidebar-collapsed');
                const isCollapsed = dashboard.classList.contains('sidebar-collapsed');
                localStorage.setItem('scoutware_sidebar_collapsed', isCollapsed ? '1' : '0');
            }
        });

        // Tutup sidebar mobile jika klik area luar sidebar
        document.addEventListener('click', function (e) {
            if (
                window.innerWidth <= 720 &&
                dashboard.classList.contains('sidebar-open') &&
                !e.target.closest('.sidebar') &&
                !e.target.closest('#sidebarToggle')
            ) {
                dashboard.classList.remove('sidebar-open');
            }
        });
    }

    // 2. Global Search Bar di Header (Tekan Enter untuk mencari)
    if (searchInput) {
        const urlParams = new URLSearchParams(window.location.search);
        const currentQ = urlParams.get('q');
        if (currentQ && !searchInput.value) {
            searchInput.value = currentQ;
        }

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const keyword = this.value.trim();
                const role = this.dataset.role || 'user';
                const targetPage = role === 'admin' ? 'devices.php' : 'katalog.php';

                if (keyword !== '') {
                    window.location.href = `${targetPage}?q=${encodeURIComponent(keyword)}`;
                } else {
                    window.location.href = targetPage;
                }
            }
        });
    }

    // 3. Auto-hide Alert Sukses setelah 4.5 detik
    document.querySelectorAll('.alert-success').forEach(function (alertEl) {
        setTimeout(function () {
            alertEl.style.transition = 'opacity 0.4s ease';
            alertEl.style.opacity = '0';
            setTimeout(function () {
                alertEl.remove();
            }, 400);
        }, 4500);
    });
})();