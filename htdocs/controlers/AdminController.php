<?php

require_once __DIR__ . '/../models/models.php';

class AdminController {
    
    private $adminModel;
    private $medecinModels;
    private $visiteurModels;
    private $commentaireModels;
    
    public function __construct($pdo) {
        $this->adminModel = new AdminModel($pdo);
        $this->medecinModels = new MedecinModel($pdo);
        $this->visiteurModels = new VisiteurModel($pdo);
        $this->commentaireModels = new CommentaireModel($pdo);

    }
    
    
    public function authentifierAdmin() {
        
        $nomUtilisateur = $_POST['nom_utilisateur'];
        $motDePasse = $_POST['mot_de_passe'];
        
        
        $authentifie = $this->adminModel->authentifierAdmin($nomUtilisateur, $motDePasse);
        return $authentifie;
    }
    
    
    
    public function gererUtilisateurs() {
        $visiteurs = $this->adminModel->affichervisiteurs();
        return $visiteurs;
    }
    
    
    public function gererPrestataires() {
        $medecins = $this->adminModel->affichermedecins();
        return $medecins;
    }
    
    
    public function gererReservations() {
        $reservations = $this->adminModel->afficherreservations();
        return $reservations;
    }
    
    public function modererAvisCommentaires() {
        $commentaires= $this->adminModel->affichercommentaires();
        return $commentaires;
    }
    public function supprimerVisiteur(){
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $v=$this->visiteurModels->supprimerVisiteur($prenom, $nom);
        return $v;
    }
    public function supprimerMedecin(){
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $m=$this->medecinModels->supprimerMedecin($prenom, $nom);
        return $m;
    }
    public function supprimerCommentaire(){
       $commentaire=$_POST['commentaire'];
       $c=$this->commentaireModels->supprimerCommentaire($commentaire);
       return $c;
    }
}

?>
