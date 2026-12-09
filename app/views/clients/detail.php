<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail client</title>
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

<main class="container">
    <p class="eyebrow">Fiche client</p>
    <h1><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></h1>

    <section class="detail-card">
        <dl>
            <dt>Email</dt>
            <dd><?= htmlspecialchars($client['email']) ?></dd>
            <dt>Rôle</dt>
            <dd><span class="role"><?= htmlspecialchars($client['role']) ?></span></dd>
        </dl>
    </section>

    <div class="form-actions">
        <a class="btn btn-secondary" href="/clients/modifier/<?= (int) $client['id'] ?>">Modifier</a>
        <a class="btn btn-secondary" href="/clients">Retour à la liste</a>
    </div>
</main>
</body>
</html>
