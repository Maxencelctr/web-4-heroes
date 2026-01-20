<h1>Modifier l'incident</h1>

<form method="post">
    <label>Description :</label>
    <input type="text" name="description" value="<?= htmlspecialchars($incident['description']) ?>" required>

    <label>Date :</label>
    <input type="date" name="date" value="<?= htmlspecialchars($incident['date']) ?>" required>

    <label>Priorité :</label>
    <input type="text" name="priority" value="<?= htmlspecialchars($incident['priority']) ?>" required>

    <label>Status :</label>
    <input type="text" name="status" value="<?= htmlspecialchars($incident['status']) ?>" required>

    <label>Pays :</label>
    <input type="text" name="pays" value="<?= htmlspecialchars($incident['pays']) ?>" required>

    <label>Ville :</label>
    <input type="text" name="city" value="<?= htmlspecialchars($incident['city']) ?>" required>

    <label>Rue :</label>
    <input type="text" name="rue" value="<?= htmlspecialchars($incident['rue']) ?>" required>

    <label>Numéro de rue :</label>
    <input type="number" name="numrue" value="<?= htmlspecialchars($incident['numrue']) ?>" required>

    <label>Type :</label>
    <input type="number" name="type_idtype" value="<?= htmlspecialchars($incident['type_idtype']) ?>" required>

    <label>Utilisateur :</label>
    <input type="number" name="users_id" value="<?= htmlspecialchars($incident['users_id']) ?>" required>

    <label>Vilain :</label>
    <input type="number" name="villain_profile_id" value="<?= htmlspecialchars($incident['villain_profile_id'] ?? '') ?>">

    <button type="submit">Enregistrer</button>
</form>
