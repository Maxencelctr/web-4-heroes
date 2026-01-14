<footer class="d-flex flex-column">
    <nav class="d-flex flex-row align-items-center">
        <img class="p-3" src="public/img/logo.png">
        <div class="p-3">
            <h6>OUTILS</h6>
            <a class="d-block">Bibliothèque de films</a>
            <a class="d-block">Déclaration d'incidents</a>
            <a class="d-block">Liste des super-vilains</a>
        </div>
        <div class="p-3">
            <h6>RESSOURCES</h6>
            <a class="d-block">API gouvernementale</a>
            <a class="d-block">Blog</a>
            <a class="d-block">Comment ça marche ?</a>
        </div>
        <div class="p-3">
            <h6>ENTREPRISE</h6>
            <a class="d-block">Espace presse</a>
            <a class="d-block">Contactez-nous</a>
            <a class="d-block">Recrutement</a>
        </div>
        <div class="p-3">
            <h6>LEGAL</h6>
            <a class="d-block">Utilisation des données</a>
            <a class="d-block">CGU</a>
            <a class="d-block">CCV</a>
        </div>
    </nav>

    <div class="container">
        <div class="row align-items-start justify-content-between">

            <!-- Texte newsletter -->
            <div class="col-12 col-md-6 mb-3">
                <h6>Abonnez-vous à notre newsletter</h6>
                <p>Les dernières news, articles et ressources envoyés chaque semaine dans votre boîte de réception.</p>
            </div>

            <!-- Formulaire newsletter -->
            <div class="col-12 col-md-6 mb-3">
                <form id="newsletterForm" method="POST" class="d-flex flex-column flex-sm-row gap-2">
                    <input type="email" name="email" required placeholder="Votre email" class="form-control">
                    <button type="submit" class="btn btn-primary">S'abonner</button>
                </form>
            </div>

        </div>

        <!-- Copyright -->
        <div id="copyrite" class="text-start mt-3">
            <p>© 2026 Heroes SOS</p>
        </div>
    </div>
</footer>

<script>
    document.getElementById('newsletterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('/Projets/web-4-heros/newsletter_subscribe.php', {
            method: 'POST',
            body: new FormData(this)
        });
        this.reset();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
