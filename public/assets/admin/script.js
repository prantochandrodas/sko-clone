(() => {
    const initialize = () => {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        document.getElementById('toggleSidebar')?.addEventListener('click', () => {
            const open = sidebar?.classList.toggle('open') ?? false;
            overlay?.classList.toggle('open', open);
        });
        overlay?.addEventListener('click', () => {
            sidebar?.classList.remove('open');
            overlay.classList.remove('open');
        });
        document.getElementById('sideNav')?.addEventListener('click', event => {
            const button = event.target.closest('button.has-sub');
            if (!button) { return; }
            const submenu = document.getElementById(button.dataset.target);
            if (!submenu || !sidebar?.contains(submenu)) { return; }
            event.preventDefault();
            const open = submenu.classList.contains('hidden');
            submenu.classList.toggle('hidden', !open);
            button.classList.toggle('expanded', open);
            button.setAttribute('aria-expanded', String(open));
        });
        const toast = message => window.appNotify?.info(window.ui(message));
        document.querySelectorAll('#dashboardTabs .tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('#dashboardTabs .tab').forEach(item => item.classList.remove('active'));
                tab.classList.add('active');
                toast(tab.textContent.trim() + ' নির্বাচিত হয়েছে');
            });
        });
        document.querySelectorAll('.quick-grid button').forEach(button => {
            button.addEventListener('click', () => toast(button.textContent.trim().replace(/\s+/g, ' ') + ' ' + window.ui('ডেমো অ্যাকশন')));
        });
        document.querySelectorAll('.top-actions button').forEach(button => {
            button.addEventListener('click', () => toast('ডেমো নোটিফিকেশন / সেটিংস'));
        });
        document.querySelector('.top-search input')?.addEventListener('keydown', event => {
            if (event.key === 'Enter') { toast('অনুসন্ধান: ' + event.target.value); }
        });
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, {once: true});
    } else {
        initialize();
    }
})();
