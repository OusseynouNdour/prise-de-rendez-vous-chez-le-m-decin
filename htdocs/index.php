<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation Médicale</title>
    <style>
        /* Styles CSS */
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #242259;
            color: #fff;
            text-align: center;
            padding: 20px;
        }
        h1 {
            font-size: 24px;
            margin: 0;
        }
        p {
            font-size: 16px;
            color: #555;
        }
        .cta-button{
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        footer{align-items: center;justify-content: space-between;height: 5%; width: auto;background-color: #242259;margin-bottom: 0;display: flex;}
        main{height: 50%;width: auto;}
        .container {
        width: 100%;
        height: 400px; /* Définissez la hauteur souhaitée pour votre div */
        padding: 0%;
        margin: 0;
        background-image: url("views/Gestion_hosto/img/th.jpg"); /* Chemin vers votre image */
        background-size: cover; /* Pour couvrir tout le div */
        background-position: center; /* Pour centrer l'image */
    
}
.icon {
    display: inline;
    padding: 10px;
    transition: background 0.3s;
}
.icon img {
    width: 30px; 
    height: 25px;
}
p a{text-decoration: none;transition: color 0.3s;}

/* Ajoutez ces styles pour rendre la page responsive */
@media screen and (max-width: 768px) {
    header {
        padding: 10px; /* Réduire l'espacement du titre */
    }

    h1 {
        font-size: 20px; /* Réduire la taille du titre */
    }

    p {
        font-size: 14px; /* Réduire la taille du texte */
    }

    .cta-button {
        padding: 8px 16px; /* Ajuster la taille des boutons */
        font-size: 14px; /* Ajuster la taille du texte des boutons */
    }

    footer {
        flex-direction: column; /* Aligner les éléments en colonne */
    }

    footer .bono {
        width: 100%; /* Prendre toute la largeur disponible */
        text-align: center; /* Centrer le texte */
    }

    footer .icon {
        margin: 5px; /* Ajouter un espacement entre les icônes */
    }
}

/* Le reste de votre CSS reste inchangé */


    </style>
</head>
<body>
    <header>
        <div>
            <h1>Réservation en Ligne de Rendez-vous Médicaux</h1>
            <p><a href="views/Gestion_hosto/fichiersHTML/page_connectio_admin.html">Prenez rendez-vous avec des médecins qualifiés en quelques clics !</a></p>
        </div>
        <div>
            <a href="views/Gestion_hosto/fichiersHTML/medecin/connection_medecin.html" class="cta-button">M&eacute;decin</a>
            <a href="views/Gestion_hosto/fichiersHTML/visiteur/connexion.html" class="cta-button">Visiteur</a>
        </div>    
    </header>
    <div class="container">

    </div>
   
    <footer style="margin-top: 0%;border:2px solid #020202 ;">
        <div class="bono" style="width: 25%;">
            <p style="font-size: large;color: #fff;padding-left: 5px;">@ 2024 Réservation Médicale</p>
        </div>
        <div style="height: 100%;padding-right: 20px;">
            <a href="#" class="icon"><img src="views/Gestion_hosto/img/facebook.png" alt="Facebook"></a>
            <a href="#" class="icon"><img src="views/Gestion_hosto/img/logo-twitter.png" alt="Twitter"></a>
            <a href="#" class="icon"><img src="views/Gestion_hosto/img/discorde.png" alt="Discord"></a>
            <a href="#" class="icon"><img src="views/Gestion_hosto/img/linkedin.png" alt="LinkedIn"></a>
        </div>
                
    </footer>
</body>
</html>
