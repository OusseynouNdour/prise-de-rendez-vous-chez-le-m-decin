<?php

require_once __DIR__ . '/../models/models.php';

class MedecinController {
    
    private $medecinModel;
    private $reservationModel;
    private $disponibiliteMedecinModel;

    
    public function __construct($pdo) {
        $this->medecinModel = new MedecinModel($pdo);
        $this->reservationModel = new ReservationModel($pdo);
        $this->disponibiliteMedecinModel = new DisponibiliteMedecin($pdo);
    }
    
    
    public function enregistrerMedecin() {
        
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $genre = $_POST['genre'];
        $cabinet = $_POST['cabinet'];
        $email = $_POST['email'];
        $motDePasse = md5($_POST['mot_de_passe']);
        $specialite = $_POST['specialite'];
        $imageprofil = NULL;
        
        
        $success = $this->medecinModel->enregistrerMedecin($prenom, $nom, $genre, $cabinet, $email, $motDePasse, $specialite, $imageprofil);
        
        if ($success) {
            return true;
        } else {
           return false;
        }
    }
    
    
    public function authentifierMedecin() {
        
        $email = $_POST['email'];
        $motDePasse = md5($_POST['mot_de_passe']);
        
        
        $authentifie = $this->medecinModel->authentifiermedecin($email, $motDePasse);
        
        if ($authentifie) {
            return true;
        } else {
            return false;
        }
    }
    
    
    public function modifierMotDePasseMedecin() {
        
        $email = $_POST['email'];
        $nouveauMotDePasse = md5($_POST['nouveau_mot_de_passe']);
        
       
        $success = $this->medecinModel->modifierMotDePassemedecin($email, $nouveauMotDePasse);
        
        if ($success) {
            return true;
        } else {
            return false;
        }
    }
    public function definirDisponibilite($medecinId) {
            $jour = $_POST['jour'];
            $heureDebut = $_POST['heureDebut'];
            $heureFin = $_POST['heureFin'];
            
            return $this->disponibiliteMedecinModel->definirDisponibilite($medecinId, $jour, $heureDebut, $heureFin);
    }
    public function modifierDisponibilite($medecinId, $jour, $nouvelleHeureDebut, $nouvelleHeureFin) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $medecinId = $_POST['medecinId'];
            $jour = $_POST['jour'];
            $nouvelleHeureDebut = $_POST['nouvelleHeureDebut'];
            $nouvelleHeureFin = $_POST['nouvelleHeureFin'];
            
            return $this->disponibiliteMedecinModel->modifierDisponibilite($medecinId, $jour, $nouvelleHeureDebut, $nouvelleHeureFin);
        } else {
            return false;
        }
    }
    
    public function recupererDisponibilite($medecinId) {
        
        $caldispo= $this->disponibiliteMedecinModel->recupererDisponibilite($medecinId);
        return $caldispo;
    }
    
    public function afficherHistoriqueReservations($medecinId) {
        $historique = $this->reservationModel->historiqueReservationsmedecin($medecinId);
        return $historique;
    }

    public function annulerReservationmedecin($medecinId, $date) {
        $result = $this->reservationModel->annulerReservationmedecin($medecinId, $date);
        
        if ($result) {
            return true;
        } else {
            return false;
        }
    }
    
}

?>
