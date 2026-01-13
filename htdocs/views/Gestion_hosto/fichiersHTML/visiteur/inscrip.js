
document.addEventListener('change', function () {
    // Fonction pour vérifier si une chaîne contient uniquement des lettres
    function estUneLettre(chaine) {
      let ch=RegExp('^[a-zA-Z]+$')
      let resu=ch.test(chaine);
      if(chaine){
        return true;
      }else{
        return false;
      }
      
    }

    // Fonction pour valider le formulaire
    function validerFormulaire() {
      // Récupérer les valeurs des champs
      var nom = document.getElementById('nom').value;
      var prenom = document.getElementById('prenom').value;
      var email = document.getElementById('email').value;
      var confirmEmail = document.getElementById('confirmEmail').value;
      var motDePasse = document.getElementById('motDePasse').value;
      var confirmMotDePasse = document.getElementById('confirmMotDePasse').value;
       //effacement de espace 
       nom.trim();
       prenom.trim();
      // Vérifier que les champs du nom et du prénom contiennent uniquement des lettres
      if (!estUneLettre(nom) || !estUneLettre(prenom)) {
        alert('Le nom et le prénom doivent contenir uniquement des lettres.');
        return false;
      }

      // Vérifier que les champs de l'email et de la confirmation d'email correspondent
      if (email !== confirmEmail) {
        alert("Les adresses e-mail ne correspondent pas.");
        return false;
      }

      // Vérification des champs du mot de passe et de la confirmation de mot de passe correspondent
      if (motDePasse !== confirmMotDePasse) {
        alert("Les mots de passe ne correspondent pas.");
        return false;
      }

      // Si toutes les vérifications sont réussies, le formulaire est valide
      return true;
    }

    // Associer la fonction de validation au formulaire lors de la soumission
    document.querySelector('form').addEventListener('submit', function (e) {
      if (!validerFormulaire()) {
        // Empêcher l'envoi du formulaire si la validation échoue
        e.preventDefault();
      }
    });
  });