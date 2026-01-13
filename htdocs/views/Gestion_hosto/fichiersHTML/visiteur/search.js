const background=document.querySelector('section');
console.log(background);
const tabImg=['imgmed.jpg','imdmed5.jpg','med2.jpg',
'med3.jpg','med4afro.jpg']
let i=0;
function changeImgBackg(){
    background.style.backgroundImage = `url('${tabImg[i]}')`;
    i=(i+1)%tabImg.length;
}
setInterval(changeImgBackg, 5000);