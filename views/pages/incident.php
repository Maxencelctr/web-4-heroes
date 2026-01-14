<?php
?>

<section class="p-1">
    <h1 class="p-3">Signaler Incident</h1>
    <form>

        <div class="d-flex flex-column p-3">

            <!-- Type et description d'incident -->
            <div class="p-2">
                <h2>Type d'incident</h2>
                <input type="text" name="type_incident" class="form-control">

                <h3>Description d'incident</h3>
                <input type="text" name="description" class="form-control mt-2">
            </div>

            <!-- Date -->
            <div class="p-2">
                <h2>Date</h2>
                <input type="date" name="date" class="form-control">
            </div>

            <!-- Adresse -->
            <div class="p-2">
                <h2>Adresse</h2>

                <div class="row">
                    <div class="col-12 col-md-6 mb-2">
                        <h3>Pays</h3>
                        <input type="text" name="pays" class="form-control">
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <h3>Ville</h3>
                        <input type="text" name="city" class="form-control">
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <h3>Rue</h3>
                        <input type="text" name="rue" class="form-control">
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <h3>Numéro</h3>
                        <input type="text" name="ruenum" class="form-control">
                    </div>
                </div>
            </div>

        </div>

    </form>
</section>

