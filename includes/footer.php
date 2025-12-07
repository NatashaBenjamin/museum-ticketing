<footer class="bg-light text-center py-3 mt-auto">
  <p class="mb-0">© <?= date('Y') ?> GalleryGateway. All rights reserved.</p>
</footer>

<!-- Bootstrap JS (fixes dropdowns, modals, etc) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dark Mode Toggle Script -->
<script>
  const toggleBtn = document.getElementById('themeToggle');
  const themeIcon = document.getElementById('themeIcon');

  function updateIcon(theme) {
    themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
  }

  toggleBtn.addEventListener('click', () => {
    let isDark = document.body.classList.toggle('dark-mode');
    const newTheme = isDark ? 'dark' : 'light';
    localStorage.setItem('theme', newTheme);
    updateIcon(newTheme);
  });

  document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
      document.body.classList.add('dark-mode');
    }
    updateIcon(savedTheme || 'light');
  });
</script>

<!-- Dark Mode Styles -->
<style>
  body.dark-mode {
    background-color: #121212;
    color: #f1f1f1;
  }

  .dark-mode .navbar,
  .dark-mode .dropdown-menu,
  .dark-mode .card,
  .dark-mode .form-control,
  .dark-mode .table,
  .dark-mode .btn,
  .dark-mode .modal-content {
    background-color: #1e1e1e !important;
    color: #f1f1f1 !important;
  }

  .dark-mode .btn-outline-primary {
    color: #f1f1f1 !important;
    border-color: #f1f1f1 !important;
  }

  .dark-mode footer {
    background-color: #1e1e1e !important;
    color: #ccc;
  }
</style>

</body>
</html>



