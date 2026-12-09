<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <h1>Rejoins-nous</h1>
    <p class="subtitle">Crée ton compte utilisateur.</p>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-error">Vérifie les informations indiquées.</div>
    <?php endif; ?>

    <form method="post" action="/auth/register">
        <input type="hidden" name="livre_id" value="<?= (int) ($livreId ?? 0) ?>">
        <label>Nom
            <input name="nom" value="<?= htmlspecialchars($ancien['nom'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['nom'])): ?>
            <small><?= htmlspecialchars($erreurs['nom']) ?></small>
        <?php endif; ?>

        <label>Prénom
            <input name="prenom" value="<?= htmlspecialchars($ancien['prenom'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['prenom'])): ?>
            <small><?= htmlspecialchars($erreurs['prenom']) ?></small>
        <?php endif; ?>

        <label>Email
            <input type="email" name="email"
                   value="<?= htmlspecialchars($ancien['email'] ?? '') ?>" required>
        </label>
        <?php if (isset($erreurs['email'])): ?>
            <small><?= htmlspecialchars($erreurs['email']) ?></small>
        <?php endif; ?>

        <label>Mot de passe
            <input type="password" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
        </label>
        <?php if (isset($erreurs['mot_de_passe'])): ?>
            <small><?= htmlspecialchars($erreurs['mot_de_passe']) ?></small>
        <?php endif; ?>

        <button class="btn btn-primary" type="submit">Créer mon compte</button>
    </form>

    <p class="auth-link">Déjà membre ?
        <a href="/auth/connexion">Se connecter</a>
    </p>
</main>
</body>
</html>
