<?php
// Inclure le fichier du contrôleur VisiteurController
require_once '../controlers/AdminController.php';

// Vérifier si le formulaire de commentaire a été soumis via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commentaire'])) {
    // Créer une nouvelle instance de VisiteurController en passant l'objet PDO en paramètre
    $pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
    $adminController = new AdminController($pdo);

    // Appeler la méthode enregistrerCommentaire du contrôleur pour enregistrer le commentaire
    $enregistrementReussi = $adminController->supprimerCommentaire();

    if ($enregistrementReussi) {
        // Rediriger vers une page de succès si l'enregistrement du commentaire est réussi
        header('Location: ../views/Gestion_hosto/fichiersHTML/admin/moderate-reviews.php');
        exit; // Terminer le script pour éviter toute autre sortie
    } else {
        // Rediriger vers une page d'erreur si l'enregistrement du commentaire a échoué
        header('Location: ../views/Gestion_hosto/fichiersHTML/admin/moderate-reviews.php');
        exit; // Terminer le script pour éviter toute autre sortie
    }
} else {
    // Rediriger vers une page d'erreur si le formulaire n'a pas été soumis correctement
    header('Location: ../views/Gestion_hosto/fichiersHTML/admin/moderate-reviews.php');
    exit; // Terminer le script pour éviter toute autre sortie
}
?>
