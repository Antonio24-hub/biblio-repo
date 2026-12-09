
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

    <title>Détail du livre</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 30px;
        }

        .conteneur {
            max-width: 900px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
        }

        h2 {
            margin-top: 30px;
            padding-bottom: 8px;
            border-bottom: 1px solid #ddd;
        }

        .info {
            margin: 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .retour {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 15px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1><?= afficher($livre['titre']) ?></h1>

    <h2>Informations principales</h2>

    <p class="info">
        <strong>Auteur :</strong>
        <?= afficher($livre['auteurs']) ?>
    </p>

    <p class="info">
        <strong>Catégorie :</strong>
        <?= afficher($livre['categorie']) ?>
    </p>

    <p class="info">
        <strong>ISBN :</strong>
        <?= afficher($livre['isbn']) ?>
    </p>

    <p class="info">
        <strong>Année de publication :</strong>
        <?= afficher($livre['annee_publication']) ?>
    </p>

    <h2>Détails du livre</h2>

    <p>
        <strong>Description :</strong>
        <?= afficher($livre['description']) ?>
    </p>

    <p>
        <strong>Informations complémentaires :</strong>
        <?= afficher($livre['informations_complementaires']) ?>
    </p>

    <h2>Disponibilité</h2>

    <p>
        <strong>Quantité totale :</strong>
        <?= (int) $livre['quantite_totale'] ?>
    </p>

    <p>
        <strong>Quantité disponible :</strong>
        <?= (int) $livre['quantite_disponible'] ?>
    </p>

    <p>
        <strong>Statut :</strong>
        <?= afficher($livre['statut_disponibilite']) ?>
    </p>

    <p>
        <strong>Remarque :</strong>
        <?= afficher($livre['remarque']) ?>
    </p>

    <h2>Historique des emprunts</h2>

    <?php if (empty($emprunts)): ?>

        <p>Aucun emprunt enregistré pour ce livre.</p>

    <?php else: ?>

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

    <?php endif; ?>

    <a href="/livres" class="retour">
        Retour à la liste
    </a>

</div>

</body>
</html>
