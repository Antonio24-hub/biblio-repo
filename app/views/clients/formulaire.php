<?php
$isEdit = !empty($client['id']);
$action = $isEdit
    ? '/clients/modifier/' . (int) $client['id']
    : '/clients/creation';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Modifier' : 'Créer' ?> un client</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <nav>
        <a href="/clients">← Clients</a>
        <a href="/auth/deconnexion">Déconnexion</a>
    </nav>
</header>

<main class="container narrow">
    <p class="eyebrow">Gestion des clients</p>
    <h1><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h1>

    <form class="admin-form" method="post" action="<?= $action ?>">
        <label>Nom
            <input name="nom" value="<?= htmlspecialchars($client['nom'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['nom'])): ?>
            <small><?= htmlspecialchars($erreurs['nom']) ?></small>
        <?php endif; ?>

        <label>Prénom
            <input name="prenom" value="<?= htmlspecialchars($client['prenom'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['prenom'])): ?>
            <small><?= htmlspecialchars($erreurs['prenom']) ?></small>
        <?php endif; ?>

        <label>Email
            <input type="email" name="email"
                   value="<?= htmlspecialchars($client['email'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['email'])): ?>
            <small><?= htmlspecialchars($erreurs['email']) ?></small>
        <?php endif; ?>

        <?php if (!$isEdit): ?>
            <label>Mot de passe
                <input type="password" name="mot_de_passe" minlength="8" required>
            </label>
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <small><?= htmlspecialchars($erreurs['mot_de_passe']) ?></small>
            <?php endif; ?>
        <?php endif; ?>

        <label>Rôle
            <select name="id_role" required>
                <?php if (!$isEdit): ?><option value="">Choisir un rôle</option><?php endif; ?>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= (int) $role['id'] ?>"
                        <?= ((string) ($client['id_role'] ?? '') === (string) $role['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (isset($erreurs['id_role'])): ?>
            <small><?= htmlspecialchars($erreurs['id_role']) ?></small>
        <?php endif; ?>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Enregistrer' : 'Créer' ?></button>
            <a class="btn btn-secondary" href="/clients">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
