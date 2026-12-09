<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produits</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">BIBLIO<span>RUN</span></a>
    <nav>
        <a href="/">Livres</a>
        <a class="active" href="/produits">Produits</a>
        <a href="/categories">Catégories</a>
        <?php if (!empty($_SESSION['utilisateur'])): ?>
            <?php if (in_array($_SESSION['utilisateur']['role'], ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)): ?>
                <a href="/produits/creation">Ajouter</a>
                <a href="/clients">Clients</a>
            <?php endif; ?>
            <a href="/auth/deconnexion">Déconnexion</a>
        <?php else: ?>
            <a href="/auth/connexion">Connexion</a>
            <a href="/auth/register">Sign up</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <div class="page-head">
        <div><p class="eyebrow">Catalogue</p><h1>Produits</h1></div>
        <?php if (!empty($_SESSION['utilisateur']) && in_array($_SESSION['utilisateur']['role'], ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)): ?>
            <a class="btn btn-primary" href="/produits/creation">Nouveau produit</a>
        <?php endif; ?>
    </div>
    <?php if (isset($_GET['success'])): ?><div class="alert alert-success">Produit enregistré.</div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Produit supprimé.</div><?php endif; ?>
    <?php if (!$products): ?>
        <div class="empty-state">Aucun produit disponible.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($product['name']) ?></strong></td>
                        <td><span class="role"><?= htmlspecialchars($product['category_name']) ?></span></td>
                        <td><?= number_format((float) $product['price'], 2, ',', ' ') ?> €</td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td class="actions">
                            <a href="/produits/detail/<?= (int) $product['id'] ?>">Voir</a>
                            <?php if (!empty($_SESSION['utilisateur']) && in_array($_SESSION['utilisateur']['role'], ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)): ?>
                                <a href="/produits/modifier/<?= (int) $product['id'] ?>">Modifier</a>
                            <?php endif; ?>
                            <?php if (!empty($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] === 'ADMINISTRATEUR'): ?>
                                <form method="post" action="/produits/supprimer/<?= (int) $product['id'] ?>" onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                                    <button class="link-danger" type="submit">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
