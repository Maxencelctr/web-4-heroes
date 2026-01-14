<footer>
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
</script>
</body>
</html>