<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Catégories</title><link rel="stylesheet" href="/css/nike.css"></head>
<body>
<header class="topbar"><a class="brand" href="/">BIBLIO<span>RUN</span></a><nav><a href="/produits">Produits</a><a class="active" href="/categories">Catégories</a><a href="/auth/deconnexion">Déconnexion</a></nav></header>
<main class="container narrow">
    <p class="eyebrow">Organisation</p><h1>Catégories</h1>
    <?php if (isset($_GET['success'])): ?><div class="alert alert-success">Catégorie ajoutée.</div><?php endif; ?>
    <?php if (!empty($erreur)): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
    <?php if (!empty($_SESSION['utilisateur']) && in_array($_SESSION['utilisateur']['role'], ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)): ?>
        <form class="admin-form" method="post" action="/categories/creation">
            <label>Nouvelle catégorie<input name="name" required></label>
            <div><button class="btn btn-primary" type="submit">Ajouter</button></div>
        </form>
    <?php endif; ?>
    <div class="table-wrap" style="margin-top:24px"><table><thead><tr><th>Catégorie</th></tr></thead><tbody>
        <?php foreach ($categories as $category): ?><tr><td><?= htmlspecialchars($category['name']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</main>
</body>
</html>
