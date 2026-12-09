<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque - Choix du profil</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 900px;
            text-align: center;
        }

        h1 {
            font-size: 42px;
            color: #252525;
            margin-bottom: 15px;
        }

        .description {
            color: #777;
            margin-bottom: 45px;
            font-size: 16px;
        }

        .profils {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .profil {
            background: white;
            padding: 35px 20px;
            border-radius: 12px;
            text-decoration: none;
            color: #252525;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .profil:hover {
            transform: translateY(-5px);
            border-color: #555;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .profil h2 {
            margin-bottom: 10px;
            font-size: 23px;
        }

        .profil p {
            color: #777;
            font-size: 14px;
        }

        .indisponible {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        @media (max-width: 600px) {
            .profils {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Quel est votre profil ?</h1>

        <p class="description">
            Bienvenue dans notre bibliothèque.
            Choisissez votre espace pour continuer.
        </p>

        <div class="profils">

            <a href="/livres" class="profil">
                <h2>Visiteur</h2>
                <p>Consulter le catalogue des livres disponibles.</p>
            </a>

            <div class="profil indisponible">
                <h2>Lecteur</h2>
                <p>Accéder à vos emprunts et réservations.</p>
            </div>

            <div class="profil indisponible">
                <h2>Bibliothécaire</h2>
                <p>Gérer les livres, les emprunts et les réservations.</p>
            </div>

            <div class="profil indisponible">
                <h2>Administrateur</h2>
                <p>Gérer les utilisateurs et les paramètres.</p>
            </div>

        </div>

    </div>

</body>
</html>