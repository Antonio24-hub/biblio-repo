
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livres</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        h1 {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <h1>Liste des livres</h1>

    <?php if (empty($livres)): ?>

        <p>Aucun livre disponible.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>ISBN</th>
                    <th>Année</th>
                    <th>Catégorie</th>
                    <th>Quantité totale</th>
                    <th>Disponible</th>
                    <th>Détail</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($livres as $livre): ?>

                    <tr>
                        <td><?= htmlspecialchars($livre['id']) ?></td>

                        <td><?= htmlspecialchars($livre['titre']) ?></td>

                        <td><?= htmlspecialchars($livre['isbn'] ?? '') ?></td>

                        <td><?= htmlspecialchars($livre['annee_publication'] ?? '') ?></td>

                        <td><?= htmlspecialchars($livre['categorie']) ?></td>

                        <td><?= htmlspecialchars($livre['quantite_totale']) ?></td>

                        <td><?= htmlspecialchars($livre['quantite_disponible']) ?></td>

                        <td>
                            <a href="/livre/detail/<?= $livre['id'] ?>">
                                Voir détail
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
    <?php if ($totalPages > 1): ?>

        <div class="pagination">

            <!-- Page précédente -->
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">Précédent</a>
            <?php endif; ?>

            <!-- Numéros des pages -->
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <a
                    href="?page=<?= $i ?>"
                    class="<?= ($i == $page) ? 'active' : '' ?>"
                >
                    <?= $i ?>
                </a>

            <?php endfor; ?>

            <!-- Page suivante -->
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Suivant</a>
            <?php endif; ?>

        </div>

    <?php endif; ?>

</body>
</html>
