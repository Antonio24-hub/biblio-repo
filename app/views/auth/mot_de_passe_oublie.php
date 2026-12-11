<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <h1>Mot de passe oublié</h1>
    <p class="subtitle">Entre ton e-mail pour recevoir un lien valable 30 minutes.</p>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars((string) $erreur, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($devLink)): ?>
        <p class="subtitle">
            Lien de test (dev) :
            <a href="<?= htmlspecialchars((string) $devLink, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars((string) $devLink, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </p>
    <?php endif; ?>

    <form method="post" action="/auth/mot-de-passe-oublie">
        <label>Email
            <input type="email" name="email"
                   value="<?= htmlspecialchars((string) ($ancien['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
        <button class="btn btn-primary" type="submit">Envoyer le lien</button>
    </form>

    <p class="auth-link"><a href="/auth/connexion">Retour à la connexion</a></p>
</main>
</body>
</html>