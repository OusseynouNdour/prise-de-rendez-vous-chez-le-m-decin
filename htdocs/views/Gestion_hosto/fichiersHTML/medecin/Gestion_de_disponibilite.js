const body=document.querySelector("body")
const dateActuelle = new Date().toISOString().split('T')[0];        
document.getElementById("date1").min = dateActuelle;
/*document.querySelector(".datesuiv").min= dateActuelle;*/
let field1=document.querySelector(".fields1")

/*function ajoutdate(){
     let cree=document.createElement("input")
     cree.classList.add="datesuiv"
     cree.type="date"
     field1.appendChild(cree)
}*/
let buton=document.querySelector("form")
buton.addEventListener("submit",(event) =>{
    event.preventDefault()
    document.getElementById("valide").disabled=true
    let lien=document.createElement("a")
    lien.href="reservgest.html"
    lien.textContent="voir les reservations"
    body.appendChild(lien)
})