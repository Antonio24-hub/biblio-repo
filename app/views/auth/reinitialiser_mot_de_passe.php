<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <h1>Réinitialiser le mot de passe</h1>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars((string) $erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <div class="alert alert-success">
            Votre mot de passe a été mis à jour avec succès.
        </div>
        <p class="auth-link">
            <a class="btn btn-primary" href="/auth/connexion">Se connecter</a>
        </p>

    <?php elseif (!empty($tokenValide)): ?>
        <p class="subtitle">Choisissez un nouveau mot de passe d'au moins 8 caractères.</p>

        <form method="post" action="/auth/reinitialiser-mot-de-passe">
            <input type="hidden" name="token" value="<?= htmlspecialchars((string) ($token ?? ''), ENT_QUOTES, 'UTF-8') ?>">

            <label>Nouveau mot de passe
                <input type="password" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
                <?php if (!empty($erreurs['mot_de_passe'])): ?>
                    <small class="field-error"><?= htmlspecialchars((string) $erreurs['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></small>
                <?php endif; ?>
            </label>

            <label>Confirmer le nouveau mot de passe
                <input type="password" name="mot_de_passe_confirmation" minlength="8" autocomplete="new-password" required>
                <?php if (!empty($erreurs['mot_de_passe_confirmation'])): ?>
                    <small class="field-error"><?= htmlspecialchars((string) $erreurs['mot_de_passe_confirmation'], ENT_QUOTES, 'UTF-8') ?></small>
                <?php endif; ?>
            </label>

            <button class="btn btn-primary" type="submit">Enregistrer le mot de passe</button>
        </form>

    <?php else: ?>
        <p class="auth-link">
            <a href="/auth/mot-de-passe-oublie">Demander un nouveau lien de réinitialisation</a>
        </p>
        <p class="auth-link">
            <a href="/auth/connexion">Retour à la connexion</a>
        </p>
    <?php endif; ?>
</main>
</body>
</html>