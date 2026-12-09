
<?php
function e($valeur) {
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

// Préparer les paramètres pour conserver les filtres dans la pagination
$parametresPagination = [
    'q' => $recherche ?? '',
    'categorie' => $categorieSelectionnee ?? '',
    'disponibilite' => $disponibiliteSelectionnee ?? ''
];

$queryPagination = http_build_query($parametresPagination);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catalogue - Bibliothèque</title>

    <link rel="stylesheet" href="/css/catalogue.css">
</head>

<body>

    <header class="entete">
        <div class="entete-contenu">
            <a class="logo" href="/">BIBLIO<span>RUN</span></a>
            <nav class="navigation">
                <a href="/" class="active">Livres</a>
                <a href="/produits">Produits</a>
                <a href="/categories">Catégories</a>
                <?php if (!empty($_SESSION['utilisateur'])): ?>
                    <?php if ($_SESSION['utilisateur']['role'] === 'GESTIONNAIRE'): ?>
                        <a href="/livres/creation">Ajouter</a>
                        <a href="/emprunts/gestion">Emprunts</a>
                        <a href="/administration/statistiques">Statistiques</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['utilisateur']['role'] === 'ADMINISTRATEUR'): ?>
                        <a href="/clients">Utilisateurs</a>
                        <a href="/administration/regles">Règles</a>
                        <a href="/administration/statistiques">Statistiques</a>
                    <?php endif; ?>
                    <span class="user-badge"><?= htmlspecialchars($_SESSION['utilisateur']['prenom']) ?></span>
                    <?php if (in_array($_SESSION['utilisateur']['role'], ['UTILISATEUR','GESTIONNAIRE','ADMINISTRATEUR'], true)): ?><a href="/reservations">Réservations</a><?php endif; ?>
                    <?php if ($_SESSION['utilisateur']['role'] === 'UTILISATEUR'): ?><a href="/emprunts">Mes emprunts</a><?php endif; ?>
                    <a href="/auth/deconnexion">Déconnexion</a>
                <?php else: ?>
                    <a href="/auth/connexion">Connexion</a>
                    <a class="bouton-signup" href="/auth/register">Sign up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>

        <section class="catalogue-title">
            <div>
                <h2>Notre catalogue</h2>
                <p>Explorez les livres disponibles dans notre bibliothèque.</p>
            </div>

            <span class="compteur">
                <?= (int) $totalLivres ?> livre(s)
            </span>
        </section>

        <!-- Recherche et filtres -->
        <form action="/livres" method="GET" class="filtres">

            <div class="champ recherche">
                <label for="q">Rechercher un livre ou un auteur</label>

                <input
                    type="text"
                    id="q"
                    name="q"
                    placeholder="Ex : Le Petit Prince..."
                    value="<?= e($recherche ?? '') ?>"
                >
            </div>

            <div class="champ">
                <label for="categorie">Catégorie</label>

                <select name="categorie" id="categorie">
                    <option value="">Toutes les catégories</option>

                    <?php foreach ($categories as $cat): ?>
                        <option
                            value="<?= (int) $cat['id'] ?>"
                            <?= ((string) ($categorieSelectionnee ?? '') === (string) $cat['id']) ? 'selected' : '' ?>
                        >
                            <?= e($cat['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="disponibilite">Disponibilité</label>

                <select name="disponibilite" id="disponibilite">
                    <option value="">Tous les livres</option>

                    <option
                        value="disponible"
                        <?= (($disponibiliteSelectionnee ?? '') === 'disponible') ? 'selected' : '' ?>
                    >
                        Disponible
                    </option>

                    <option
                        value="indisponible"
                        <?= (($disponibiliteSelectionnee ?? '') === 'indisponible') ? 'selected' : '' ?>
                    >
                        Indisponible
                    </option>
                </select>
            </div>

            <button type="submit" class="bouton-rechercher">
                Rechercher
            </button>

            <a href="/livres" class="bouton-reset">
                Réinitialiser
            </a>

        </form>


        <!-- Liste des livres -->
        <?php if (empty($livres)): ?>

            <div class="vide">
                <h3>Aucun livre trouvé</h3>
                <p>Essayez de modifier votre recherche ou vos filtres.</p>
            </div>

        <?php else: ?>

            <div class="livres">

                <?php foreach ($livres as $livre): ?>

                    <div class="carte">

                        <!-- Couverture -->
                        <?php if (!empty($livre['image'])): ?>

                            <img
                                class="couverture"
                                src="<?= e($livre['image']) ?>"
                                alt="Couverture de <?= e($livre['titre']) ?>"
                            >

                        <?php else: ?>

                            <div class="couverture couverture-vide">
                                <span>Pas de couverture</span>
                            </div>

                        <?php endif; ?>


                        <div class="contenu">

                            <h3><?= e($livre['titre']) ?></h3>

                            <p>
                                <strong>Auteur(s) :</strong>
                                <?= e($livre['auteurs'] ?? 'Non renseigné') ?>
                            </p>

                            <p>
                                <strong>Catégorie :</strong>
                                <?= e($livre['categorie']) ?>
                            </p>

                            <?php if ((int) $livre['quantite_disponible'] > 0): ?>

                                <p class="disponible">
                                    Disponible
                                    (<?= (int) $livre['quantite_disponible'] ?>)
                                </p>

                            <?php else: ?>

                                <p class="indisponible">
                                    Indisponible
                                </p>

                            <?php endif; ?>

                            <a
                                class="bouton"
                                href="/livre/detail/<?= (int) $livre['id'] ?>"
                            >
                                Voir le détail
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


       
<!-- Pagination -->
<?php if ($totalPages > 1): ?>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?<?= e($queryPagination) ?>&page=<?= $page - 1 ?>">
                Précédent
            </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a
                href="?<?= e($queryPagination) ?>&page=<?= $i ?>"
                class="<?= ($i == $page) ? 'active' : '' ?>"
            >
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?<?= e($queryPagination) ?>&page=<?= $page + 1 ?>">
                Suivant
            </a>
        <?php endif; ?>

    </div>

<?php endif; ?>


    </main>

</body>
</html>


