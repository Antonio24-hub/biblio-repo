<h1>Ajouter un livre</h1>

<form action="/livres/ajouter" method="POST">

    <div>
        <label>Titre :</label>
        <input
            type="text"
            name="titre"
            value="<?= htmlspecialchars($ancien['titre'] ?? '') ?>"
        >
        <span><?= $erreurs['titre'] ?? '' ?></span>
    </div>

    <div>
        <label>ISBN :</label>
        <input
            type="text"
            name="isbn"
            value="<?= htmlspecialchars($ancien['isbn'] ?? '') ?>"
        >
        <span><?= $erreurs['isbn'] ?? '' ?></span>
    </div>

    <div>
        <label>Année de publication :</label>
        <input
            type="number"
            name="annee_publication"
            value="<?= htmlspecialchars($ancien['annee_publication'] ?? '') ?>"
        >
        <span><?= $erreurs['annee_publication'] ?? '' ?></span>
    </div>

    <div>
        <label>Quantité totale :</label>
        <input
            type="number"
            name="quantite_totale"
            value="<?= htmlspecialchars($ancien['quantite_totale'] ?? '1') ?>"
        >
        <span><?= $erreurs['quantite_totale'] ?? '' ?></span>
    </div>

    <div>
        <label>Catégorie :</label>

        <select name="id_categorie">
            <option value="">Choisir une catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option
                    value="<?= $categorie['id'] ?>"
                    <?= (isset($ancien['id_categorie']) &&
                        $ancien['id_categorie'] == $categorie['id'])
                        ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($categorie['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <span><?= $erreurs['id_categorie'] ?? '' ?></span>
    </div>

    <button type="submit">Enregistrer</button>

</form>