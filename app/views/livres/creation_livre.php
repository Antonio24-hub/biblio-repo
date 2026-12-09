<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">BIBLIO<span>RUN</span></a>
    <nav>
        <a href="/">Livres</a>
        <a href="/clients">Clients</a>
        <a href="/auth/deconnexion">Déconnexion</a>
    </nav>
</header>
<main class="container narrow">
    <p class="eyebrow">Catalogue</p>
    <h1>Ajouter un livre</h1>

    <form action="/livres/ajouter" method="POST" class="admin-form">
        <label>Titre
            <input type="text" name="titre" value="<?= htmlspecialchars($ancien['titre'] ?? '') ?>" required>
        </label>
        <?php if (!empty($erreurs['titre'])): ?><small><?= htmlspecialchars($erreurs['titre']) ?></small><?php endif; ?>

        <label>ISBN
            <input type="text" name="isbn" value="<?= htmlspecialchars($ancien['isbn'] ?? '') ?>">
        </label>
        <?php if (!empty($erreurs['isbn'])): ?><small><?= htmlspecialchars($erreurs['isbn']) ?></small><?php endif; ?>

        <label>Année de publication
            <input type="number" name="annee_publication" value="<?= htmlspecialchars($ancien['annee_publication'] ?? '') ?>">
        </label>

        <label>Quantité totale
            <input type="number" name="quantite_totale" min="1" value="<?= htmlspecialchars($ancien['quantite_totale'] ?? '1') ?>" required>
        </label>

        <label>Catégorie
            <select name="id_categorie" required>
                <option value="">Choisir une catégorie</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>"
                        <?= (isset($ancien['id_categorie']) && (string)$ancien['id_categorie'] === (string)$categorie['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
