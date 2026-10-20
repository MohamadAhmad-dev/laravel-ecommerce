const slides = document.querySelectorAll('.homeSlide');
const prevSlide = document.getElementById('prevSlide');
const nextSlide = document.getElementById('nextSlide');

let currentSlide = 0;

function showSlide(index){
    slides.forEach(slide => {
        slide.classList.remove('active');
    });

    slides[index].classList.add('active');
}

if(slides.length >0 && prevSlide && nextSlide){
    showSlide(currentSlide);

nextSlide.addEventListener('click',()=>{
    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide = 0;
    }

    showSlide(currentSlide);
});

prevSlide.addEventListener('click',()=>{
    currentSlide--;

    if(currentSlide < 0){
        currentSlide = slides.length -1;
    }

    showSlide(currentSlide);
});

setInterval(()=>{
    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide=0;
    }

    showSlide(currentSlide);
},5000);

}