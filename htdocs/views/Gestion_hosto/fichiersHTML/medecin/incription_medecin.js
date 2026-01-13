
let passwd=document.getElementById("passwd")
let passwd2=document.getElementById("confirmation")
let main=document.querySelector("main")
let form=document.querySelector("form")
function verifierconfirmationpasswd(balise1,balise2){
  if(balise1.value!==balise2.value){
    alert("le mot de passe doit etre identique pour confirmer le mot de pass")
    balise2.value=''
    return false
  }
}
form.addEventListener("submit",(event) =>{
  event.preventDefault()
  if(verifierconfirmationpasswd(passwd,passwd2)!==false){
   console.log("mot de pass identiques")
  }

})