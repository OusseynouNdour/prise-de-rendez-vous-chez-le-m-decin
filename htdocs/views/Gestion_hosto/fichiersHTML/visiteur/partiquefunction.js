function ajouterReservation() {
    let date = document.getElementById("date").value;
    let temps = document.getElementById("time").value;

    const reservationsContainer = document.getElementById('reservations');

    // Créer un élément de réservation
    const reservationItem = document.createElement('div');
    reservationItem.classList.add('reservation-item');
    reservationItem.innerHTML = `
        <table>
            <tr>
               <td colspan="2">Date: ${date}</td>
               <td>Heure: ${temps}</td>
               <td><button class="annuler" onclick="annulerReservation(this)">Annuler</button></td>
               <td><button class="modifier" onclick="modifier">modifier</button></td>
            </tr>
       </table> `;

    // Ajouter l'élément de réservation au conteneur
    reservationsContainer.appendChild(reservationItem);
}

function annulerReservation(button) {
        // Récupérer la ligne (tr) parente du bouton
        const reservationRow = button.closest('tr');
      
        // Supprimer la ligne de réservation du tableau
        if (reservationRow) {
          reservationRow.remove();
          annuler.style.visibility = 'hidden';
        }
}

function modifier(button){
      const modifier=button.closest('button')
      console.log(modifier);
}


