<?php
// Inclure le fichier du contrôleur MedecinController
require_once '../controlers/VisiteurController.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Créer une instance de PDO pour la connexion à la base de données
    // Assurez-vous de remplacer les valeurs ci-dessous par vos propres informations de connexion
    $pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
    
    // Créer une instance du contrôleur MedecinController en lui passant la connexion PDO
    $visiteurController = new VisiteurController($pdo);
    
    // Appeler la méthode enregistrerMedecin du contrôleur pour enregistrer le nouveau médecin
    $v=$visiteurController->enregistrerVisiteur();
    if($v){
        header('location: ../views/Gestion_hosto/fichiersHTML/visiteur/connexion.html');
    }
    else{
        header('location: ../views/Gestion_hosto/fichiersHTML//inscription.html');
    }
}
?>
