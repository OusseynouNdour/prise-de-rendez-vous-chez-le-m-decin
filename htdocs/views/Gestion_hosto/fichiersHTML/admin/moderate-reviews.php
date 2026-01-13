<?php
// Inclusion du contrôleur
require_once '../../../../controlers/AdminController.php';

// Instanciation du contrôleur avec la connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
$adminController = new AdminController($pdo);

// Appel de la fonction pour récupérer les commentaires à modérer
$commentaires = $adminController->modererAvisCommentaires();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modération des Avis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6e6e6;
            color: #333;
            margin: 0;
        }
        header {
            background-color: #4a6fa4;
            color: #ffffff;
            padding: 10px;
            text-align: center;
        }
        main {
            padding: 20px;
        }
        h2 {
            background-color: #8aa4ca;
            color: #ffffff;
            padding: 10px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            border: 1px solid #4a6fa4;
            margin: 10px 0;
            padding: 10px;
            background-color: #ffffff;
        }
        .review-content {
            margin-bottom: 10px;
        }
        .moderation-options form {
            display: inline-block;
        }
        .moderation-options button {
            background-color: #8aa4ca;
            color: #ffffff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .moderation-options button:hover {
            background-color: #4a6fa4;
        }
    </style>
</head>
<body>
    <header>
        <h1>Modération des Avis</h1>
    </header>
    
    <main>
        <h2>Liste des Avis</h2>
        <ul>
            <!-- Affichage des commentaires -->
            <?php foreach ($commentaires as $commentaire) : ?>
                <li>
                    <div class="review-content">
                        <p><?php echo $commentaire['commentaire']; ?></p>
                    </div>
                    <div class="moderation-options">
                        <form method="post" action="../../../../routeur/traitement_suppressioncommentaire.php">
                            <input type="hidden" name="commentaire" value="<?php echo $commentaire['commentaire']; ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>
