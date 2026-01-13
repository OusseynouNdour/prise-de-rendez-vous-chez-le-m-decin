<?php
require_once '../models/models.php';
class DisponibiliteMedecinController {
    private $disponibiliteMedecinModel;
    
    public function __construct($pdo) {
        $this->disponibiliteMedecinModel = new DisponibiliteMedecin($pdo);
    }
    
    public function definirDisponibilite($medecinId, $jour, $heureDebut, $heureFin) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $medecinId = $_POST['medecinId'];
            $jour = $_POST['jour'];
            $heureDebut = $_POST['heureDebut'];
            $heureFin = $_POST['heureFin'];
            
            return $this->disponibiliteMedecinModel->definirDisponibilite($medecinId, $jour, $heureDebut, $heureFin);
        } else {
            return false;
        }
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
        
        $caldispo = $this->disponibiliteMedecinModel->recupererDisponibilite($medecinId);
        return $caldispo;
    }
    
}

?>
