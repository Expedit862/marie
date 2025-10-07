</div> <!-- Fin container -->

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">
        &copy; <span id="year"></span> - Système de Gestion des Actes d'État Civil | Mairie
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mettre automatiquement l'année dans le footer
    document.getElementById('year').textContent = new Date().getFullYear();

    // Animation fade-in sur les alertes
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('fade');
                alert.classList.remove('show');
            }, 4000);
        });
    }
</script>

</body>
</html>
