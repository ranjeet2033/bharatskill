document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (window.innerWidth >= 992 && localStorage.getItem('bsn_sidebar_collapsed') === '1') {
        body.classList.add('sidebar-collapsed');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                body.classList.toggle('sidebar-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('bsn_sidebar_collapsed', body.classList.contains('sidebar-collapsed') ? '1' : '0');
            }
        });
    }

    function closeMobileSidebar() {
        if (body.classList.contains('sidebar-open')) {
            body.classList.remove('sidebar-open');
            if (toggleBtn) toggleBtn.focus();
        }
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileSidebar);
    }

    const closeBtn = document.getElementById('sidebarCloseBtn');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeMobileSidebar);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMobileSidebar();
        }
    });

    // Sidebar Live Menu Search
    const menuSearch = document.getElementById('bsnMenuSearch');
    if (menuSearch) {
        menuSearch.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.bsn-sidebar nav .nav-link').forEach(function (link) {
                const text = link.textContent.toLowerCase();
                link.style.display = (!q || text.includes(q)) ? 'flex' : 'none';
            });
        });
    }

    // Dark Mode Toggle
    const modeBtn = document.getElementById('bsnModeToggle');
    const savedMode = localStorage.getItem('bsn_admin_mode') || 'light';
    document.documentElement.setAttribute('data-mode', savedMode);
    if (modeBtn) {
        modeBtn.addEventListener('click', function () {
            const next = document.documentElement.getAttribute('data-mode') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-mode', next);
            localStorage.setItem('bsn_admin_mode', next);
        });
    }

    // Platform Hub Search & Category Filter
    const hubSearch = document.getElementById('bsnHubSearch');
    const hubFilterBtns = document.querySelectorAll('.bsn-hub-filters button');
    let activeGroup = 'All';

    function filterHub() {
        const q = hubSearch ? hubSearch.value.trim().toLowerCase() : '';
        document.querySelectorAll('.bsn-module-tile').forEach(function (tile) {
            const group = tile.getAttribute('data-group') || '';
            const label = tile.textContent.toLowerCase();
            const matchGroup = (activeGroup === 'All' || group === activeGroup);
            const matchText = (!q || label.includes(q));
            tile.style.display = (matchGroup && matchText) ? 'flex' : 'none';
        });
    }

    if (hubSearch) {
        hubSearch.addEventListener('input', filterHub);
    }
    hubFilterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            hubFilterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeGroup = this.getAttribute('data-filter') || 'All';
            filterHub();
        });
    });
});
