let boutonvalides=document.querySelectorAll(".valider")
let boutonrefuses=document.querySelectorAll(".refuser")


function changement(td,valide,refuse){
    valide.addEventListener("click",() =>{
        td.classList.remove("rouge")
        td.classList.add("vert")
        valide.disabled = true
        refuse.disabled = true
        alert("notification de validation envoye a Mr --- ------")
    })
    
    refuse.addEventListener("click",() =>{
        td.classList.remove("vert")
        td.classList.add("rouge")
        valide.disabled = true
        refuse.disabled = true
        alert("notification d'annulation envoye a Mr --- ------")
    })
}

for(let i=0;i<boutonvalides.length;i++){
    const td=boutonvalides[i].closest("td") //pour recuperer le td parent corespondant
    changement(td,boutonvalides[i],boutonrefuses[i])
}
