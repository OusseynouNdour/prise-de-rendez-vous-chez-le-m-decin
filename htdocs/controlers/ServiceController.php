<?php
require_once '../models/models.php';


class ServiceController {
    
    private $serviceModel;
    
    public function __construct($pdo) {
        $this->serviceModel = new ServiceModel($pdo);
    }
    
    public function rechercherServices($recherche) {
        return $this->serviceModel->rechercherServices($recherche);
    }
    
}

?>