document.addEventListener('DOMContentLoaded', function() {
    var container = document.querySelector('.container');
    container.classList.add('centered');
});

document.addEventListener('DOMContentLoaded', function() {
    var userMap = new Map();
    userMap.set("TalibeCheikh", "Deadman");
    userMap.set("sega", "diallo");
    userMap.set("junior", "michael");
    userMap.set("acherif235@", "acherif");
    userMap.set("aziz2000", "abdouaziz");
    // Ajoutez d'autres combinaisons mot de passe - nom d'utilisateur selon vos besoins

    var form = document.getElementById('myForm');

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Empêche l'envoi du formulaire par défaut

        var usernameInput = form.querySelector('[name="user_name"]');
        var passwordInput = form.querySelector('[name="pass"]');

        var username = usernameInput.value;
        var password = passwordInput.value;

        if (userMap.has(password) && userMap.get(password) === username) {
            // Si les informations sont correctes
            window.location.href = '../fichiersHtml/admin/admin.html'; // Redirection vers la page cible
        } else {
            // Si les informations sont incorrectes
            alert('Erreur de connexion. Vérifiez vos informations.');
        }
    });
});

var med = document.getElementById("medecin");
med.onclick = () =>
{
    window.location.href = '../fichiersHTML/medecin/connection_medecin.html';
}

var visit = document.getElementById("visiteur");
visit.onclick = () =>
{
    window.location.href = '';
}