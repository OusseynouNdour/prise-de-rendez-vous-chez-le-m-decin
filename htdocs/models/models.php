<?php

//////////// MODELE VISITEUR /////////////////////////////////
class VisiteurModel {
    
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function enregistrerVisiteur($prenom, $nom, $email, $motDePasse) {
        try {
            /*$query = $this->pdo->prepare("SELECT COUNT(*) FROM Visiteurs WHERE email = :email");
            $query->bindParam(':email', $email);
            $query->execute();
            $count = $query->fetchColumn();
            if ($count > 0) {
                return false;
            }*/
            
            $query = $this->pdo->prepare("INSERT INTO visiteurs (prenom, nom, email, mot_de_passe) 
                                         VALUES (:prenom, :nom, :email, :motDePasse)");
            $query->bindParam(':prenom', $prenom);
            $query->bindParam(':nom', $nom);
            $query->bindParam(':email', $email);
            $query->bindParam(':motDePasse', $motDePasse);
            $query->execute();
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function authentifierVisiteur($email, $motDePasse) {
        try {
            $query = $this->pdo->prepare("SELECT * FROM visiteurs WHERE email = :email AND mot_de_passe = :mot_de_passe");
            $query->bindParam(':email', $email);
            $query->bindParam(':mot_de_passe', $motDePasse);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            // Gérer l'erreur de requête ici
            echo "Erreur PDO : " . $e->getMessage();
            return false;
        }
    }
    
    
    public function modifierMotDePasseVisiteur($email, $nouveauMotDePasse) {
        try {
            
            $query = $this->pdo->prepare("UPDATE Visiteurs SET mot_de_passe = :nouveauMotDePasse WHERE email = :email");
            $query->bindParam(':email', $email);
            $query->bindParam(':nouveauMotDePasse', $nouveauMotDePasse);
            $query->execute();
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    public function supprimerVisiteur($prenom, $nom) {
        try {
            $query = $this->pdo->prepare("DELETE FROM visiteurs WHERE prenom = :prenom AND nom = :nom");
            $query->bindParam(':prenom', $prenom);
            $query->bindParam(':nom', $nom);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true; // Succès de la suppression
            } else {
                return false; // Aucune ligne affectée, la suppression a échoué
            }
        } catch (PDOException $e) {
            return false; // Erreur lors de l'exécution de la requête
        }
    }
    
}
//////  MODELE MEDECIN /////////////////////////////////////////////////////////////
class MedecinModel {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    
    public function enregistrerMedecin($prenom, $nom, $genre, $cabinet, $email, $motDePasse, $specialite, $imageprofil) {
        try {
            
            $query = $this->pdo->prepare("INSERT INTO medecins (prenom, nom, genre, cabinet, email, mot_de_passe, services, image_profil) 
                                         VALUES (:prenom, :nom, :genre, :cabinet, :email, :motDePasse, :specialite, :imageprofil)");
            $query->bindParam(':prenom', $prenom);
            $query->bindParam(':nom', $nom);
            $query->bindParam(':genre', $genre);
            $query->bindParam(':cabinet', $cabinet);
            $query->bindParam(':email', $email);
            $query->bindParam(':motDePasse', $motDePasse);
            $query->bindParam(':specialite', $specialite);
            $query->bindParam(':imageprofil', $imageprofil);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            echo ($e->getMessage());
            return false;
        }
    }
    
    public function authentifierMedecin($email, $motDePasse) {
        try {
            $query = $this->pdo->prepare("SELECT * FROM medecins WHERE email = :email AND mot_de_passe = :mot_de_passe");
            $query->bindParam(':email', $email);
            $query->bindParam(':mot_de_passe', $motDePasse);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true; 
            } else {
                return false; 
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    
    public function modifierMotDePasseMedecin($email, $nouveauMotDePasse) {
        try {
            
            $query = $this->pdo->prepare("UPDATE Medecins SET mot_de_passe = :nouveauMotDePasse WHERE email = :email");
            $query->bindParam(':email', $email);
            $query->bindParam(':nouveauMotDePasse', $nouveauMotDePasse);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    public function supprimerMedecin($prenom, $nom) {
        try {
            $query = $this->pdo->prepare("DELETE FROM Medecins WHERE prenom = :prenom AND nom = :nom");
            $query->bindParam(':prenom', $prenom);
            $query->bindParam(':nom', $nom);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true; // Succès de la suppression
            } else {
                return false; // Aucune ligne affectée, la suppression a échoué
            }
        } catch (PDOException $e) {
            return false; // Erreur lors de l'exécution de la requête
        }
    }
    
    
}
/////////// MODELE ADMINISTRATEUR ////////////////////////////////////////////////////////////////
class AdminModel {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    
    public function authentifierAdmin($nomUtilisateur, $motDePasse) {
        try {
            $query = $this->pdo->prepare("SELECT * FROM Administrateurs WHERE nom_utilisateur = :nomUtilisateur AND mot_de_passe = :motDePasse LIMIT 1");
            
            $query->bindParam(':nomUtilisateur', $nomUtilisateur);
            $query->bindParam(':motDePasse', $motDePasse);
            
            $query->execute();
            
            
            $admin = $query->fetch();

            if ($admin) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    
    public function affichervisiteurs() {
        try {
            $query = $this->pdo->query("SELECT visiteur_id,prenom,nom,email FROM Visiteurs");
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function affichermedecins() {
        try {
            $query = $this->pdo->query("SELECT prenom,nom,genre,cabinet,email,services FROM Medecins");
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function afficherreservations() {
        try {
            $query = $this->pdo->query("SELECT * FROM Reservations");
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function affichercommentaires() {
        try {
            $query = $this->pdo->query("SELECT commentaire FROM Commentaires");
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }
}

/////// MODELE DISPONIBLITE DU MEDECIN ///////////////////////////////////////////////////////////////////
class DisponibiliteMedecin {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function definirDisponibilite($medecinId, $jour, $heureDebut, $heureFin) {
        try {
            $query = $this->pdo->prepare("INSERT INTO Disponibilites_medecin (medecin_id, jour, heure_debut, heure_fin) 
                                           VALUES (:medecinId, :jour, :heureDebut, :heureFin)");
            $query->bindParam(':medecinId', $medecinId);
            $query->bindParam(':jour', $jour);
            $query->bindParam(':heureDebut', $heureDebut);
            $query->bindParam(':heureFin', $heureFin);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    public function modifierDisponibilite($medecinId, $jour, $nouvelleHeureDebut, $nouvelleHeureFin) {
        try {
            $query = $this->pdo->prepare("UPDATE Disponibilites_medecin 
                                          SET heure_debut = :nouvelleHeureDebut, heure_fin = :nouvelleHeureFin 
                                          WHERE medecin_id = :medecinId AND jour = :jour");
            $query->bindParam(':medecinId', $medecinId);
            $query->bindParam(':jour', $jour);
            $query->bindParam(':nouvelleHeureDebut', $nouvelleHeureDebut);
            $query->bindParam(':nouvelleHeureFin', $nouvelleHeureFin);
            
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true; 
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false; 
        }
    }
    
    public function recupererDisponibilite($medecinId) {
        try {
            $query = $this->pdo->prepare("SELECT * FROM Disponibilites_medecin WHERE medecin_id = :medecinId");
            $query->bindParam(':medecinId', $medecinId);
            $query->execute();

            $disponibilites = $query->fetchAll(PDO::FETCH_ASSOC);
            return $disponibilites;
        } catch (PDOException $e) {
            return false;
        }
    }
    
}

///////// MODELE DES SERVICES DISPONIBLES ////////////////////////////////////////////////////////////
class ServiceModel {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function rechercherServices($recherche) {
        try {
            $query = $this->pdo->prepare("SELECT m.prenom, m.nom, s.nomservice AS service_nom, d.jour, d.heure_debut AS nouvelleHeureDebut, d.heure_fin AS nouvelleHeureFin
                                          FROM Medecins m
                                          LEFT JOIN Services s ON m.services = s.nomservice
                                          LEFT JOIN Disponibilites_medecin d ON m.medecin_id = d.medecin_id
                                          WHERE s.nomservice LIKE :recherche");
            $query->bindValue(':recherche', "%$recherche%", PDO::PARAM_STR);
            $query->execute();
            
            $services = $query->fetchAll(PDO::FETCH_ASSOC);
            return $services;
        } catch (PDOException $e) {
            return [];
        }
    }
    
}

//////// MODELE DES RESERVATIONS //////////////////////////////////////////////////////////////////
class ReservationModel {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function effectuerReservation($utilisateurId,$medecinId, $serviceId, $date, $heure, $nombrePersonnes) {
        try {
            $query = $this->pdo->prepare("INSERT INTO Reservations (utilisateur_id,medecin_id, service_id, date, heure, nombre_personnes)
                                         VALUES (:utilisateurId, :serviceId, :date, :heure, :nombrePersonnes)");
            $query->bindParam(':utilisateurId', $utilisateurId);
            $query->bindParam(':medecinId', $medecinId);
            $query->bindParam(':serviceId', $serviceId);
            $query->bindParam(':date', $date);
            $query->bindParam(':heure', $heure);
            $query->bindParam(':nombrePersonnes', $nombrePersonnes);
            
            $query->execute();
            
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function annulerReservationutilisateur($utilisateurId, $date) {
        try {
            $query = $this->pdo->prepare("DELETE FROM Reservations WHERE utilisateur_id = :utilisateurId AND date = :date");
            $query->bindParam(':utilisateurId', $utilisateurId);
            $query->bindParam(':date', $date);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    public function annulerReservationmedecin($medecinId, $date) {
        try {
            $query = $this->pdo->prepare("DELETE FROM Reservations WHERE medecin_id = :medecinId AND date = :date");
            $query->bindParam(':medecinId', $medecinId);
            $query->bindParam(':date', $date);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }


    public function modifierReservation($reservationId, $date, $heure, $nombrePersonnes) {
        try {
            $query = $this->pdo->prepare("UPDATE Reservations SET date = :date, heure = :heure, nombre_personnes = :nombrePersonnes WHERE id = :reservationId");
            $query->bindParam(':reservationId', $reservationId);
            $query->bindParam(':date', $date);
            $query->bindParam(':heure', $heure);
            $query->bindParam(':nombrePersonnes', $nombrePersonnes);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    

    public function historiqueReservationsutilisateur($utilisateurId) {
        try {
            
            $query = $this->pdo->prepare("SELECT * FROM Reservations WHERE utilisateur_id = :utilisateurId");
            $query->bindParam(':utilisateurId', $utilisateurId);
            
            $query->execute();
            
            
            $reservations = $query->fetchAll(PDO::FETCH_ASSOC);
            return $reservations;
        } catch (PDOException $e) {
            
            return [];
        }
    }
    public function historiqueReservationsmedecin($medecinId) {
        try {
            
            $query = $this->pdo->prepare("SELECT * FROM Reservations WHERE medecin_id = :medecinId");
            $query->bindParam(':medecinId', $medecinId);
            
            $query->execute();
            
            
            $reservations = $query->fetchAll(PDO::FETCH_ASSOC);
            return $reservations;
        } catch (PDOException $e) {
            
            return [];
        }
    }
}
class CommentaireModel {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function enregistrerCommentaire($commentaire) {
        try {
            $query = $this->pdo->prepare("INSERT INTO Commentaires (commentaire) 
                                          VALUES (:commentaire)");
            $query->bindParam(':commentaire', $commentaire);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function supprimerCommentaire($commentaire) {
        try {
            $query = $this->pdo->prepare("DELETE FROM Commentaires WHERE commentaire = :commentaire");
            $query->bindParam(':commentaire', $commentaire);
            $query->execute();
            
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
}


?>
