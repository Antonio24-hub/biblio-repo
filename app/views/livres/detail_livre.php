
<?php
function afficher($valeur)
{
    return htmlspecialchars(
        $valeur ?? 'Non renseigné',
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= afficher($livre['titre']) ?> - Ma Bibliothèque</title>

    <link rel="stylesheet" href="/css/detail-livre.css">
</head>

<body>

    <header class="entete">
        <a href="/" class="logo">BIBLIO<span>RUN</span></a>
        <nav class="navigation">
            <a href="/">Livres</a>
            <a href="/produits">Produits</a>
            <?php if (!empty($_SESSION['utilisateur'])): ?>
                <?php if (in_array($_SESSION['utilisateur']['role'], ['ADMINISTRATEUR', 'GESTIONNAIRE'], true)): ?>
                    <a href="/clients">Clients</a>
                <?php endif; ?>
                <a href="/emprunts">Mes emprunts</a>
                <a href="/auth/deconnexion">Déconnexion</a>
            <?php else: ?>
                <a href="/auth/connexion">Connexion</a>
                <a class="bouton-signup" href="/auth/register">Sign up</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <!-- Présentation principale -->
        <section class="produit">

            <!-- Informations à gauche -->
            <div class="informations">

                <p class="categorie">
                    <?= afficher($livre['categorie']) ?>
                </p>

                <h1><?= afficher($livre['titre']) ?></h1>

                <p class="auteur">
                    Par <?= afficher($livre['auteurs']) ?>
                </p>

                <div class="separateur"></div>

                <div class="disponibilite">
                    <?php if ((int) $livre['quantite_disponible'] > 0): ?>

                        <span class="point vert"></span>
                        <span>
                            Disponible -
                            <?= (int) $livre['quantite_disponible'] ?> exemplaire(s)
                        </span>

                    <?php else: ?>

                        <span class="point rouge"></span>
                        <span>Actuellement indisponible</span>

                    <?php endif; ?>
                </div>

                <div class="infos-courtes">
                    <p>
                        <strong>ISBN :</strong>
                        <?= afficher($livre['isbn']) ?>
                    </p>

                    <p>
                        <strong>Année de publication :</strong>
                        <?= afficher($livre['annee_publication']) ?>
                    </p>
                </div>

                <div class="form-actions">
                    <?php if ((int) $livre['quantite_disponible'] > 0): ?>
                        <?php if (!empty($_SESSION['utilisateur'])):
                        $role=$_SESSION['utilisateur']['role']; ?>
                        <?php if ($role === 'UTILISATEUR'): ?>
                            <a href="/emprunts/creation/<?= (int) $livre['id'] ?>" class="bouton-retour">Demander un emprunt</a>
                        <?php endif; ?>
                        <?php if ($role === 'UTILISATEUR'): ?>
                            <form method="post" action="/reservations/creation/<?= (int) $livre['id'] ?>"><button type="submit" class="bouton-retour">Réserver</button></form>
                        <?php endif; ?>
                        <?php else: ?>
                            <a href="/auth/register?livre=<?= (int) $livre['id'] ?>" class="bouton-retour">
                                Demander un emprunt
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] === 'GESTIONNAIRE'): ?>
                        <a href="/livres/modifier/<?= (int) $livre['id'] ?>" class="bouton-retour">Modifier le livre</a>
                    <?php endif; ?>
                    <a href="/livres" class="bouton-retour bouton-retour-secondaire">
                        Retour au catalogue
                    </a>
                </div>

            </div>


            <!-- Grande image à droite -->
            <div class="image-produit">

                <?php if (!empty($livre['image'])): ?>

                    <img
                        src="<?= afficher($livre['image']) ?>"
                        alt="Couverture de <?= afficher($livre['titre']) ?>"
                    >

                <?php else: ?>

                    <div class="image-absente">
                        <span>Couverture non disponible</span>
                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- Description et informations complémentaires -->
        <section class="details">

            <div class="bloc-detail">
                <h2>Description</h2>

                <p>
                    <?= afficher($livre['description']) ?>
                </p>
            </div>

            <div class="bloc-detail">
                <h2>Informations complémentaires</h2>

                <p>
                    <?= afficher($livre['informations_complementaires']) ?>
                </p>
            </div>

        </section>


        <!-- Disponibilité détaillée -->
        <section class="stock">

            <h2>Disponibilité du livre</h2>

            <div class="stock-infos">

                <div>
                    <span>Quantité totale</span>
                    <strong><?= (int) $livre['quantite_totale'] ?></strong>
                </div>

                <div>
                    <span>Quantité disponible</span>
                    <strong><?= (int) $livre['quantite_disponible'] ?></strong>
                </div>

                <div>
                    <span>Statut</span>
                    <strong><?= afficher($livre['statut_disponibilite']) ?></strong>
                </div>

            </div>

            <?php if (!empty($livre['remarque'])): ?>
                <p class="remarque">
                    <?= afficher($livre['remarque']) ?>
                </p>
            <?php endif; ?>

        </section>


        <!-- Historique des emprunts -->
        <section class="historique">

            <h2>Historique des emprunts</h2>

            <?php if (empty($emprunts)): ?>

                <p class="message-vide">
                    Aucun emprunt enregistré pour ce livre.
                </p>

            <?php else: ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date d'emprunt</th>
                                <th>Retour prévu</th>
                                <th>Date de retour</th>
                                <th>Statut</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($emprunts as $emprunt): ?>

                                <tr>
                                    <td><?= afficher($emprunt['date_emprunt']) ?></td>
                                    <td><?= afficher($emprunt['date_retour_prevue']) ?></td>
                                    <td><?= afficher($emprunt['date_retour']) ?></td>
                                    <td><?= afficher($emprunt['statut']) ?></td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

    </main>

    <footer>
        <p>Ma Bibliothèque - Découvrez votre prochaine lecture.</p>
    </footer>

</body>
</html>
