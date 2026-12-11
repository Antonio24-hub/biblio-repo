<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <h1>Connexion</h1>
    <p class="subtitle">Accède à ton espace.</p>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="post" action="/auth/connexion">
        <input type="hidden" name="livre_id" value="<?= (int) ($livreId ?? 0) ?>">
        <label>Email
            <input type="email" name="email"
                   value="<?= htmlspecialchars($ancien['email'] ?? '') ?>" required>
        </label>
        <label>Mot de passe
            <input type="password" name="mot_de_passe" autocomplete="current-password" required>
        </label>
        <p class="auth-link">
            <a href="/auth/mot-de-passe-oublie">Mot de passe oublié ?</a>
        </p>
        <button class="btn btn-primary" type="submit">Se connecter</button>
    </form>

    <p class="auth-link">Nouveau membre ?
        <a href="/auth/register">Créer un compte</a>
    </p>
</main>
</body>
</html>
