<?php $user = $_SESSION['utilisateur'] ?? null; ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clients</title>
    <link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/livres">BIBLIO<span>RUN</span></a>
    <nav>
        <a href="/livres">Livres</a>
        <a class="active" href="/clients">Clients</a>
        <a href="/auth/deconnexion">Déconnexion</a>
    </nav>
</header>

<main class="container">
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Clients</h1>
        </div>
        <a class="btn btn-primary" href="/clients/creation">Ajouter un client</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération effectuée avec succès.</div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Client supprimé.</div>
    <?php endif; ?>

    <?php if (!$clients): ?>
        <div class="empty-state">Aucun client enregistré.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><span class="role"><?= htmlspecialchars($client['role']) ?></span></td>
                        <td class="actions">
                            <a href="/clients/detail/<?= (int) $client['id'] ?>">Voir</a>
                            <a href="/clients/modifier/<?= (int) $client['id'] ?>">Modifier</a>
                            <?php if ($user['role'] === 'ADMINISTRATEUR'): ?>
                                <form method="post"
                                      action="/clients/supprimer/<?= (int) $client['id'] ?>"
                                      onsubmit="return confirm('Supprimer définitivement ce client ?');">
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
