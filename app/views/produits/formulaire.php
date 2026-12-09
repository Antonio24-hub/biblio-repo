<?php $isEdit = !empty($product['id']); $action = $isEdit ? '/produits/modifier/' . (int) $product['id'] : '/produits/creation'; ?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $isEdit ? 'Modifier' : 'Créer' ?> un produit</title><link rel="stylesheet" href="/css/nike.css"></head>
<body>
<header class="topbar"><a class="brand" href="/">BIBLIO<span>RUN</span></a><nav><a href="/produits">← Produits</a><a href="/auth/deconnexion">Déconnexion</a></nav></header>
<main class="container narrow">
    <p class="eyebrow">Gestion des produits</p><h1><?= $isEdit ? 'Modifier le produit' : 'Nouveau produit' ?></h1>
    <form class="admin-form" method="post" action="<?= $action ?>">
        <label>Nom<input name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required></label>
        <?php if (isset($erreurs['name'])): ?><small><?= htmlspecialchars($erreurs['name']) ?></small><?php endif; ?>
        <label>Description<textarea name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea></label>
        <label>Prix (€)<input type="number" name="price" min="0" step="0.01" value="<?= htmlspecialchars((string) ($product['price'] ?? '0')) ?>" required></label>
        <?php if (isset($erreurs['price'])): ?><small><?= htmlspecialchars($erreurs['price']) ?></small><?php endif; ?>
        <label>Stock<input type="number" name="stock" min="0" step="1" value="<?= htmlspecialchars((string) ($product['stock'] ?? '0')) ?>" required></label>
        <?php if (isset($erreurs['stock'])): ?><small><?= htmlspecialchars($erreurs['stock']) ?></small><?php endif; ?>
        <label>Catégorie<select name="category_id" required><option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= ((string) ($product['category_id'] ?? '') === (string) $category['id']) ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option><?php endforeach; ?>
        </select></label>
        <?php if (isset($erreurs['category_id'])): ?><small><?= htmlspecialchars($erreurs['category_id']) ?></small><?php endif; ?>
        <label>Image (URL optionnelle)<input name="image" value="<?= htmlspecialchars($product['image'] ?? '') ?>"></label>
        <div class="form-actions"><button class="btn btn-primary" type="submit"><?= $isEdit ? 'Enregistrer' : 'Créer' ?></button><a class="btn btn-secondary" href="/produits">Annuler</a></div>
    </form>
</main>
</body>
</html>
