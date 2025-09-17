/**
 * File JavaScript Utama
 * Berisi semua interaksi umum di halaman admin.
 */
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk toggle sidebar (ciutkan/lebarkan)
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle && sidebar && mainContent) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
    }
});
