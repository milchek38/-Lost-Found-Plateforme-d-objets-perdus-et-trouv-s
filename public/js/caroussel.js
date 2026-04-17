let img=document.querySelector('#caroussel');

//tableau contenant les adresses des images
let tabImg=['images/caroussel/caroussel_2.jpg','images/caroussel/caroussel_3.jpg','images/caroussel/caroussel_4.jpg','images/caroussel/caroussel_5.jpg','images/caroussel/caroussel_1.jpg'];

//variable indiquant quelle est l'image sélectionnée
let indexImg=0;

//fonction qui sera appelée au click sur l'image
function clickImg(){
    // console.log("click sur l'image");
    if (indexImg<(tabImg.length-1)){
        indexImg++;
    }else{
        indexImg=0;
    }
    // console.log(tabImg[indexImg]);
    img.setAttribute('src',tabImg[indexImg]);
    console.log(img.getAttribute('src'));
}

let timer=window.setInterval('clickImg()',1200);




