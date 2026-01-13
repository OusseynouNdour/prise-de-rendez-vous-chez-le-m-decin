<?php
// Inclure le fichier du contrôleur MedecinController
require_once '../controlers/MedecinController.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Créer une instance de PDO pour la connexion à la base de données
    // Assurez-vous de remplacer les valeurs ci-dessous par vos propres informations de connexion
    $pdo = new PDO("mysql:host=localhost;dbname=baseprojet",'root','');
    
    // Créer une instance du contrôleur MedecinController en lui passant la connexion PDO
    $medecinController = new MedecinController($pdo);
    
    // Appeler la méthode enregistrerMedecin du contrôleur pour enregistrer le nouveau médecin
    $v=$medecinController->enregistrerMedecin();
    if($v){
        header('location: ../views/Gestion_hosto/fichiersHTML/medecin/connection_medecin.html');
    }
    else{
        header('location: ../views/Gestion_hosto/fichiersHTML/medecin/inscription_medecin.html');
    }
}
?>
