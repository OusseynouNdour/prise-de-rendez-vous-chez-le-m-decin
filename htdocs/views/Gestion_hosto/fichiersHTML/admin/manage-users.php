<?php
// Inclusion du contrôleur
require_once '../../../../controlers/AdminController.php';

// Instanciation du contrôleur avec la connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
$adminController = new AdminController($pdo);

// Appel de la fonction pour récupérer les visiteurs
$visiteurs = $adminController->gererUtilisateurs();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Comptes Utilisateur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6e6e6;
            color: #333;
            margin: 0;
        }
        h1 {
            background-color: #8aa4ca;
            color: #ffffff;
            padding: 10px;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #4a6fa4;
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #4a6fa4;
            color: #ffffff;
        }
        tr:nth-child(even) {
            background-color: #adbfda;
        }
        a {
            color: #6789;
            text-decoration: none;
        }
        a:hover {
            color: #ffffff;
            background-color: #4a6fa4;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .btn-form {
            display: flex;
            justify-content: center;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            table, th, td {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <h1>Gérer les Comptes Utilisateur</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($visiteurs as $visiteur) : ?>
        <tr>
            <td><?php echo $visiteur['visiteur_id']; ?></td>
            <td><?php echo $visiteur['prenom']; ?></td>
            <td><?php echo $visiteur['nom']; ?></td>
            <td><?php echo $visiteur['email']; ?></td>
            <td class="btn-form">
                <form method="post" action="../../../../routeur/traitement_suppressionvisiteur.php">
                    <input type="hidden" name="prenom" value="<?php echo $visiteur['prenom']; ?>">
                    <input type="hidden" name="nom" value="<?php echo $visiteur['nom']; ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

