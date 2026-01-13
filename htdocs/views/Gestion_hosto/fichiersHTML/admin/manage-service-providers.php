<?php
// Inclusion du contrôleur
require_once '../../../../controlers/AdminController.php';

// Instanciation du contrôleur avec la connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
$adminController = new AdminController($pdo);

// Appel de la fonction pour récupérer les visiteurs
$medecins = $adminController->gererPrestataires();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Prestataires de Services</title>
    <script src="../../fichiersJS/main.js"></script>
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
        nav ul {
            list-style: none;
            padding: 0;
            text-align: center;
        }
        nav li {
            display: inline;
            margin: 0 10px;
        }
        nav a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            padding: 20px;
        }
        h2 {
            background-color: #8aa4ca;
            color: #ffffff;
            padding: 10px;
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
        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        form input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        form input[type="submit"] {
            background-color: #8aa4ca;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
        }
        form input[type="submit"]:hover {
            background-color: #4a6fa4;
        }
        .btn-form {
            display: flex;
            justify-content: center;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            nav li {
                display: block;
                margin: 10px 0;
            }

            form input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Gestion des Prestataires de Services</h1>
        <nav>
            <ul>
                <li><a href="manage-users.php">Utilisateurs</a></li>
                <li><a href="manage-reservations.html">Réservations</a></li>
                <!-- Ajoutez d'autres liens de navigation ici -->
            </ul>
        </nav>
    </header>
    
    <main>
        <h2>Liste des Prestataires de Services</h2>
        <table>
            <tr>
                <th>prenom</th>
                <th>nom</th>
                <th>genre</th>
                <th>cabinet</th>
                <th>email</th>
                <th>specialite</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($medecins as $medecin) : ?>
            <tr>
                <td><?php echo $medecin['prenom']; ?></td>
                <td><?php echo $medecin['nom']; ?></td>
                <td><?php echo $medecin['genre']; ?></td>
                <td><?php echo $medecin['cabinet']; ?></td>
                <td><?php echo $medecin['email']; ?></td>
                <td><?php echo $medecin['services']; ?></td>
                <td class="btn-form">
                    <form method="post" action="../../../../routeur/traitement_suppressionmedecin.php">
                        <input type="hidden" name="prenom" value="<?php echo $medecin['prenom']; ?>">
                        <input type="hidden" name="nom" value="<?php echo $medecin['nom']; ?>">
                        <button type="submit">Supprimer</button>
                   </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
    
    <footer>
        <!-- Pied de page ici -->
    </footer>
</body>
</html>

