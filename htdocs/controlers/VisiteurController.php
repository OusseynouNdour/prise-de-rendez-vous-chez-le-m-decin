<?php

//require_once '../models/models.php';
// Dans VisiteurController.php
require_once __DIR__ . '/../models/models.php';

class VisiteurController {
    
    private $visiteurModel;
    private $reservationModel;
    private $serviceModel;
    private $commentaireModel;

    public function __construct($pdo) {
        $this->visiteurModel = new VisiteurModel($pdo);
        $this->reservationModel = new ReservationModel($pdo);
        $this->serviceModel = new ServiceModel($pdo);
        $this->commentaireModel = new CommentaireModel($pdo);

    }
    
    
    public function enregistrerVisiteur() {
        
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $motDePasse = md5($_POST['mot_de_passe']);
        
        
        $success = $this->visiteurModel->enregistrerVisiteur($prenom, $nom, $email, $motDePasse);
        
        return $success;
    }
    
   
    public function authentifierVisiteur() {
        
        $email = $_POST['email'];
        $motDePasse = md5($_POST['mot_de_passe']);
        
        
        $authentifie = $this->visiteurModel->authentifierVisiteur($email, $motDePasse);
        
        return $authentifie;
    }
    
    
    public function modifierMotDePasseVisiteur() {
        
        $email = $_POST['email'];
        $nouveauMotDePasse = md5($_POST['nouveau_mot_de_passe']);
        
        
        $success = $this->visiteurModel->modifierMotDePasseVisiteur($email, $nouveauMotDePasse);
        
        if ($success) {
            return true;
        } else {
            return false;
        }
    }
    public function afficherHistoriqueReservations($utilisateurId) {
        $historique = $this->reservationModel->historiqueReservationsutilisateur($utilisateurId);
        return $historique;
    }

    public function annulerReservationutilsateur($utilisateurId, $date) {
        $result = $this->reservationModel->annulerReservationutilisateur($utilisateurId, $date);
        
        if ($result) {
            return true;
        } else {
            return false;
        }
    }
    public function modifierReservation($reservationId, $date, $heure, $nombrePersonnes) {
        $result = $this->reservationModel->modifierReservation($reservationId, $date, $heure, $nombrePersonnes);
        
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    public function rechercherServices() {
        if(isset($_POST['recherche'])) {
            $recherche = $_POST['recherche'];
            return $this->serviceModel->rechercherServices($recherche);
        } else {
            return [];
        }
    }
    public function enregistrerCommentaire() {
            $commentaire = $_POST['commentaire'];

            $enregistrementReussi = $this->commentaireModel->enregistrerCommentaire($commentaire);

            return $enregistrementReussi;
    }
    
}

?>
