let currentYear = new Date().getFullYear();
let currentMonth = new Date().getMonth();

document.addEventListener('DOMContentLoaded', function() {
  generateCalendar(currentMonth, currentYear);
  attachEventListeners();
});

function attachEventListeners() {
  document.getElementById('prevMonth').addEventListener('click', function() {
    changeMonth(-1);
  });

  document.getElementById('nextMonth').addEventListener('click', function() {
    changeMonth(1);
  });

  document.getElementById('validateAvailability').addEventListener('click', function() {
    const selectedDate = document.getElementById('selectedDate').textContent;
    const startTime = document.getElementById('startTime').value;
    const endTime = document.getElementById('endTime').value;
    if (selectedDate !== 'Aucune' && startTime && endTime) {
      alert(`Disponibilité définie pour le ${selectedDate} de ${startTime} à ${endTime}`);
      // Ici, vous pouvez ajouter le code pour enregistrer la disponibilité dans une base de données ou un calendrier
    } else {
      alert('Veuillez sélectionner une date et définir les heures de début et de fin.');
    }
  });
}

function changeMonth(change) {
  currentMonth += change;
  
  if (currentMonth < 0) {
    currentMonth = 11;
    currentYear--;
  } else if (currentMonth > 11) {
    currentMonth = 0;
    currentYear++;
  }

  generateCalendar(currentMonth, currentYear);
}

function generateCalendar(month, year) {
  const calendar = document.getElementById('calendar');
  calendar.innerHTML = ''; // Vider le calendrier avant de le regénérer

  const currentMonthText = document.getElementById('currentMonth');
  const months = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                  "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
  currentMonthText.textContent = months[month] + ' ' + year;

  createDaysOfWeek(calendar);

  const firstDayOfMonth = new Date(year, month, 1);
  const daysInMonth = new Date(year, month + 1, 0).getDate();

  // Calcul pour les cases vides avant le premier jour du mois
  let emptyCells = firstDayOfMonth.getDay() - 1;
  emptyCells = emptyCells === -1 ? 6 : emptyCells; // Ajustement si la semaine commence par Dimanche

  for (let i = 0; i < emptyCells; i++) {
    const emptyCell = document.createElement('div');
    emptyCell.className = 'day empty';
    calendar.appendChild(emptyCell);
  }

  // Remplissage des jours du mois
  for (let day = 1; day <= daysInMonth; day++) {
    createDay(day, month, year, calendar);
  }
}

function createDaysOfWeek(calendar) {
  const daysOfWeek = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
  daysOfWeek.forEach(day => {
    const dayElement = document.createElement('div');
    dayElement.className = 'day header';
    dayElement.textContent = day;
    calendar.appendChild(dayElement);
  });
}

function createDay(day, month, year, calendar) {
  const dayElement = document.createElement('div');
  dayElement.className = 'day';
  dayElement.textContent = day;
  
  dayElement.addEventListener('click', function() {
    document.getElementById('selectedDate').textContent = `${day}/${month + 1}/${year}`;
  });

  calendar.appendChild(dayElement);
}
document.addEventListener('DOMContentLoaded', function() {
  const historySection = document.querySelector('.history');

  document.querySelectorAll('.rendezvous').forEach(function(rdv) {
      const rdvInfo = rdv.dataset.rdv; // Utilisez data-rdv pour stocker l'info du RDV

      rdv.querySelector('.confirmer').addEventListener('click', function() {
          addRdvToHistory(rdvInfo, 'confirmé');
      });

      rdv.querySelector('.annuler').addEventListener('click', function() {
          addRdvToHistory(rdvInfo, 'annulé');
      });
  });

  function addRdvToHistory(rdvInfo, status) {
      const newRdvEntry = document.createElement('div');
      newRdvEntry.classList.add('history-entry');
      newRdvEntry.innerText = `${rdvInfo} - ${status}`;
      historySection.appendChild(newRdvEntry);
  }
});
