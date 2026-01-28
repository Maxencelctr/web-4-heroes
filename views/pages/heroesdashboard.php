<?php
?>

<section class="container py-5">

    <!-- Titre et bouton déconnexion -->
    <div class="d-flex justify-content-between align-items-center mb-5 p-3">
        <h1 class="mb-0">Dashboard</h1>
        <form action="/logout" method="POST">
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>

    <div class="row text-center mb-4 p-3">
        <div class="col-md-4 col-6 mb-3">
            <a href="/herointervention" class="btn btn-outline-warning w-100">intervention</a>
        </div>
        <div class="col-md-4 col-6 mb-3 ">
            <a href="/heroprofilincident" class="btn btn-outline-warning w-100">Incident</a>
        </div>
        <div class="col-md-4 col-6 mb-3 ">
            <a href="/herohistory" class="btn btn-outline-warning w-100">archive intervention</a>
        </div>
    </div>



</section>
