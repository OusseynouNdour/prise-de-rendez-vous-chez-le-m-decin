// Exemple de validation du champ de recherche
/*document.querySelector('form').addEventListener('submit', function(event) {
    var query = document.querySelector('input[name="q"]').value;
    if (!query) {
      event.preventDefault(); // Empêche la soumission du formulaire si le champ de recherche est vide
      alert('Veuillez entrer un terme de recherche.');
    }
  });*/
  // Liste de services fictive pour les besoins de l'exemple
const services = [
    { name: "ophtalmo", description: "traitement yeux" },
    { name: "abdou aziz", description: "Description du service 2" },
    { name: "ousseynou", description: "Description du service 3" }
  ];
  
  document.getElementById('search-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Empêche le formulaire de se soumettre et de recharger la page
    
    const query = document.getElementById('search-input').value.toLowerCase();
    
    // Filtrer les services en fonction de la recherche
    const filteredServices = services.filter(service => {
      return service.name.toLowerCase().includes(query) || service.description.toLowerCase().includes(query);
    });
    
    // Afficher les résultats de la recherche
    displayResults(filteredServices);
  });
  
  function displayResults(results) {
    const resultList = document.getElementById('search-results');
    resultList.innerHTML = ''; // Effacer les résultats précédents
    
    if (results.length === 0) {
      resultList.innerHTML = "<p>Aucun résultat trouvé.</p>";
      return;
    }
    
    results.forEach(service => {
      const listItem = document.createElement('li');
      listItem.textContent = `${service.name}: ${service.description}`;
      resultList.appendChild(listItem);
    });
  }
  
  