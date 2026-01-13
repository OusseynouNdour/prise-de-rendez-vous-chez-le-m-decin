<?php
// Inclusion du contrôleur
require_once '../controlers/AdminController.php';

// Instanciation du contrôleur avec la connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
$adminController = new AdminController($pdo);

// Vérification si les données ont été soumises via la méthode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Appel de la fonction pour supprimer le visiteur
    $suppressionReussie = $adminController->supprimerMedecin();

    // Redirection en fonction du résultat de la suppression
    if ($suppressionReussie) {
        // Suppression réussie, rediriger vers une page de confirmation par exemple
        header('Location: ../views/Gestion_hosto/fichiersHTML/admin/manage-service-providers.php');
        exit(); // Arrêter le script après la redirection
    } else {
        // Suppression échouée, rediriger vers une page d'erreur ou simplement afficher un message d'erreur
        header('Location: ../views/Gestion_hosto/fichiersHTML/admin/manage-service-providers.php');
    }
} else {
    // Si les données n'ont pas été soumises via la méthode POST, rediriger vers une page d'erreur ou afficher un message d'erreur
    header('Location: ../views/Gestion_hosto/fichiersHTML/admin/manage-service-providers.php');
}
?>