let from=document.querySelector('form');
console.log(from)
from.addEventListener('change',function(event){
    event.preventDefault();
    validerFormulaire();
})
function validerFormulaire(){
    let nom=document.getElementById('nom').value;
    let prenom=document.getElementById('prenom').value;
    let mail=document.getElementById('email').value;
    let confirmEmail=document.getElementById('confirmEmail').value;
    let motDePasse=document.getElementById('motDePasse').value;
    let confirmMotDePasse=document.getElementById('confirmMotDePasse').value;
    
    if(nom.trim()=== "" || prenom.trim() ===""){
        alert("le champs du nom ou prenom est vide");
    }
    if(mail != confirmEmail){
        alert("le mail ne correspond pas");
    }
    //verification de mot de passe 
    let regexp=RegExp('^[a-zA-Z0-9]+[!-?]+$');
    let mot=regexp.test(motDePasse)
    if(motDePasse!=true){
        alert("le mot de passe doit contenir de caractere speciaux");
    }
    if(motDePasse != confirmMotDePasse){
        alert("le mot de passe doit etre conforme");
    }
}