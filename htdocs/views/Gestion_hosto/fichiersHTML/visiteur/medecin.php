<?php
// Inclure le modèle et le contrôleur nécessaires
require_once '../../../../controlers/VisiteurController.php';

// Créer une instance du contrôleur des médecins
$pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
$controller = new VisiteurController($pdo);

// Appeler la fonction de recherche de services du contrôleur
$services = $controller->rechercherServices();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="medecin.css">
    <title>affichage</title>
</head>
<body>
    <div class="global">
        <div class="entete">
            <h3>Information Medecin</h3>
        </div>
        <div class="info">
            <table>
                <tr>
                    <th>Prenom Medecin</th>
                    <th>Nom Medecin</th>
                    <th>Jour</th>
                    <th>heure Debut</th>
                    <th>heure Fin</th>
                </tr>
                <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo $service['prenom']; ?></td>
                    <td><?php echo $service['nom']; ?></td>
                    <td><?php echo $service['jour']; ?></td>
                    <td><?php echo $service['nouvelleHeureDebut']; ?></td>
                    <td><?php echo $service['nouvelleHeureFin']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
