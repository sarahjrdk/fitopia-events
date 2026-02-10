</main>
<footer class="py-4 border-top bg-light">
    <div class="container text-center small text-muted">
        FITOPIA - Module Gestion des événements
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('load', function () {
        var loader = document.getElementById('page-loader');
        if (loader) {
            loader.classList.add('hidden');
            setTimeout(function () {
                loader.remove();
            }, 400);
        }
    });
</script>
</body>
</html>
