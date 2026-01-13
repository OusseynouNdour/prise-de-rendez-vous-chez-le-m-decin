function initMap() {
    // Vérifie si le navigateur prend en charge la géolocalisation
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(function (position) {
            // Obtient les coordonnées de géolocalisation de l'utilisateur
            var latitude = position.coords.latitude;
            var longitude = position.coords.longitude;

            // Crée un objet de carte Google Maps centré sur la position de l'utilisateur
            var map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: latitude, lng: longitude },
                zoom: 15
            });

            // Ajoute un marqueur à la position de l'utilisateur
            var marker = new google.maps.Marker({
                position: { lat: latitude, lng: longitude },
                map: map,
                title: "Ma Position"
            });
        });
    } else {
        // Si la géolocalisation n'est pas prise en charge
        alert("La géolocalisation n'est pas prise en charge par votre navigateur.");
    }
}

