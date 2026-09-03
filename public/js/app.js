document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const header = document.querySelector('.header');
    const toggle = document.querySelector('.mobile-toggle');

    if (!sidebar || !header || !toggle) return;

    toggle.addEventListener('click', function () {
        sidebar.classList.toggle('active');

        if (sidebar.classList.contains('active')) {
            toggle.innerHTML = '<i class="fas fa-times"></i>';
            toggle.setAttribute('aria-label', 'Close menu');
        } else {
            toggle.innerHTML = '<i class="fas fa-bars"></i>';
            toggle.setAttribute('aria-label', 'Open menu');
        }
    });

    sidebar.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                toggle.innerHTML = '<i class="fas fa-bars"></i>';
                toggle.setAttribute('aria-label', 'Open menu');
            }
        });
    });
});