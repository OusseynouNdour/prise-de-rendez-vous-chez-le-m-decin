<?php

require_once '../controlers/VisiteurController.php';

// Vérifie si les données ont été soumises via la méthode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
    // Crée une nouvelle instance du contrôleur des médecins
    $controllerMedecin = new VisiteurController($pdo);

    // Appelle la fonction d'authentification du médecin
    $v = $controllerMedecin->authentifierVisiteur();

    // Redirection en fonction du résultat de l'authentification
    if ($v) {
        // Authentification réussie, rediriger vers la page appropriée
        header('Location: ../views/Gestion_hosto/fichiersHTML/visiteur/acceuil.html');
    } else {
        // Authentification échouée, rediriger vers la page de connexion avec un message d'erreur
        header('Location: ../views/Gestion_hosto/fichiersHTML/visiteur/connexion.html');
    }
} else {
    // Si les données n'ont pas été soumises via la méthode POST, rediriger vers la page de connexion
    header('Location: ../views/Gestion_hosto/fichiersHTML/visiteur/connexion.html');
}

?>
