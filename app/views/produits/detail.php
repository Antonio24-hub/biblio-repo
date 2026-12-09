<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/">BIBLIO<span>RUN</span></a><nav><a href="/produits">← Produits</a><a href="/auth/connexion">Connexion</a></nav></header>
<main class="container">
    <p class="eyebrow">Détail du produit</p>
    <h1><?= htmlspecialchars($product['name']) ?></h1>
    <section class="detail-card">
        <dl>
            <dt>Description</dt><dd><?= htmlspecialchars($product['description'] ?: 'Non renseignée') ?></dd>
            <dt>Catégorie</dt><dd><span class="role"><?= htmlspecialchars($product['category_name']) ?></span></dd>
            <dt>Prix</dt><dd><?= number_format((float) $product['price'], 2, ',', ' ') ?> €</dd>
            <dt>Stock</dt><dd><?= (int) $product['stock'] ?> unité(s)</dd>
        </dl>
    </section>
    <div class="form-actions"><a class="btn btn-secondary" href="/produits">Retour à la liste</a>
        <?php if (!empty($_SESSION['utilisateur']) && in_array($_SESSION['utilisateur']['role'], ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)): ?>
            <a class="btn btn-primary" href="/produits/modifier/<?= (int) $product['id'] ?>">Modifier</a>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
