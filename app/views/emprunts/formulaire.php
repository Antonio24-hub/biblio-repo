<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Emprunter <?= htmlspecialchars($livre['titre']) ?></title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">BIBLIO<span>RUN</span></a>
    <nav>
        <a href="/livres">Livres</a>
        <a href="/emprunts">Mes emprunts</a>
        <a href="/auth/deconnexion">Déconnexion</a>
    </nav>
</header>
<main class="container narrow">
    <p class="eyebrow">Nouvel emprunt</p>
    <h1><?= htmlspecialchars($livre['titre']) ?></h1>
    <?php if (!empty($erreur)): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
    <section class="detail-card">
        <p>ISBN : <?= htmlspecialchars($livre['isbn'] ?: 'Non renseigné') ?></p>
        <p>Exemplaires disponibles : <strong><?= (int) $livre['quantite_disponible'] ?></strong></p>
    </section>
    <?php if ((int) $livre['quantite_disponible'] > 0): ?>
        <form class="admin-form" method="post" action="/emprunts/creation">
            <input type="hidden" name="livre_id" value="<?= (int) $livre['id'] ?>">
            <label>Date de retour prévue
                <input type="date" name="date_retour_prevue" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= htmlspecialchars($dateRetour) ?>" required>
            </label>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Confirmer l’emprunt</button>
                <a class="btn btn-secondary" href="/livre/detail/<?= (int) $livre['id'] ?>">Annuler</a>
            </div>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
