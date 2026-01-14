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
    <div class="p-3 d-flex flex-column align-items-start">
        <h6>Abonnez-vous à notre newsletter</h6>
        <p>les dernières news, articles et ressources envoyés chaque semaine dans votre boite de réception</p>

            <form id="newsletterForm" method="POST" style="display: inline-flex; gap: 10px;">
        <input type="email" name="email" required placeholder="Votre email">
        <button type="submit">S'abonner</button>
    </form>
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

    </div>

    <div id="copyrite" class="p-2 d-flex flex-column align-items-start">
        <p>copyrite</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
>>>>>>> views/layouts/footer.php
</body>
</html>