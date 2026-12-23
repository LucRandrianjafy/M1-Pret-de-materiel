<footer class="bg-dark text-white text-center py-3 mt-4 border-top border-secondary">
  <p class="mb-0">© 2026 ITUniversity</p>
</footer>

<script>
(function () {
    const html = document.documentElement;
    const btn = document.getElementById('btnTheme');
    const saved = localStorage.getItem('theme');
    const theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

    function apply(t) {
    html.setAttribute('data-bs-theme', t);
    btn.textContent = t === 'dark' ? '☀️' : '🌙';
    localStorage.setItem('theme', t);
    }

    apply(theme);

    btn.addEventListener('click', function () {
    apply(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
    });
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>