
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Utilisateur</title>
    <style>
body { font-family: sans-serif; background-color: #f4f4f9; padding: 20px; }
        form { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        fieldset { border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin-bottom: 20px; }
        legend { font-weight: bold; color: #007bff; padding: 0 10px; }
        label { display: block; margin-top: 10px; font-size: 0.9em; color: #555; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
                    .submit-btn { width: 100%; background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; margin-top: 10px; }
        .submit-btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <form action="UserController.php" method="POST">
        <h2>Créer un compte</h2>

        <fieldset>
            <legend>Informations personnelles</legend>

            <label for="civility">Civilité</label>
            <select name="civility" id="civility">
                <option value="M.">Monsieur</option>
                <option value="Mme">Madame</option>
                <option value="Autre">Autre</option>
            </select>

            <label for="Fullname">Nom et Prénom</label>
            <input type="text" name="Fullname" id="Fullname" required>


            <label for="birthdate">Date de naissance</label>
            <input type="date" name="birthdate" id="birthdate" required>
        </fieldset>

        <fieldset>
            <legend>Informations complémentaires</legend>

            <label for="phonenumber">Numéro de téléphone</label>
            <input type="tel" name="phonenumber" id="phonenumber">
        </fieldset>

        <fieldset>
            <legend>Coordonnées* </legend>

            <label for="address">Adresse complète</label>
            <input type="text" name="address" id="address">

            <label for="city">Ville</label>
            <input type="text" name="city" id="city">

            <label for="codepostal">Code Postal</label>
            <input type="text" name="codepostal" id="codepostal" maxlength="5">

            <label for="country">Pays</label>
            <input type="text" name="country" id="country" value="France">
        </fieldset>

        <fieldset>
            <legend>Sécurité* </legend>

            <label for="username">Nom d'utilisateur (Pseudo)</label>
            <input type="text" name="username" id="username" required>

            <label for="email">Adresse Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
        </fieldset>

        <button type="submit" class="submit-btn">M'inscrire</button>
    </form>

</body>
</html>