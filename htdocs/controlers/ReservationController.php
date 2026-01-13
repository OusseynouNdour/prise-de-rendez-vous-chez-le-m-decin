<?php
require_once '../models/models.php';


class ReservationController {
    
    private $reservationModel;
    
    public function __construct($pdo) {
        $this->reservationModel = new ReservationModel($pdo);
    }
    
    public function effectuerReservation() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $utilisateurId = $_POST['utilisateurId'];
            $medecinId = $_POST['medecinId'];
            $serviceId = $_POST['serviceId'];
            $date = $_POST['date'];
            $heure = $_POST['heure'];
            $nombrePersonnes = $_POST['nombrePersonnes'];
            //$autresChamps = $_POST['autresChamps'];
            
            
            return $this->reservationModel->effectuerReservation($utilisateurId,$medecinId, $serviceId, $date, $heure, $nombrePersonnes, $autresChamps);
        } else {
            
            return false;
        }
    }
    
    
}

?>