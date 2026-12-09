<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes emprunts</title><link rel="stylesheet" href="/css/nike.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">BIBLIO<span>RUN</span></a>
    <nav><a href="/livres">Livres</a><a class="active" href="/emprunts">Mes emprunts</a><a href="/auth/deconnexion">Déconnexion</a></nav>
</header>
<main class="container">
    <p class="eyebrow">Mon compte</p><h1>Mes emprunts</h1>
    <?php if (isset($_GET['success'])): ?><div class="alert alert-success">Votre demande d’emprunt a été envoyée.</div><?php endif; ?>
    <?php if (!$emprunts): ?>
        <div class="empty-state">Vous n’avez encore emprunté aucun livre.<br><br><a class="btn btn-primary" href="/livres">Explorer le catalogue</a></div>
    <?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Livre</th><th>Date d’emprunt</th><th>Retour prévu</th><th>Statut</th></tr></thead><tbody>
            <?php foreach ($emprunts as $emprunt): ?>
                <tr>
                    <td><strong><?= htmlspecialchars((string) ($emprunt['titre'] ?? '')) ?></strong></td>
                    <td><?= htmlspecialchars((string) ($emprunt['date_emprunt'] ?? '')) ?: 'En attente de validation' ?></td>
                    <td><?= htmlspecialchars((string) ($emprunt['date_retour_prevue'] ?? '')) ?: '-' ?></td>
                    <td><span class="role"><?= htmlspecialchars((string) ($emprunt['statut'] ?? 'EN_ATTENTE')) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</main>
</body>
</html>
