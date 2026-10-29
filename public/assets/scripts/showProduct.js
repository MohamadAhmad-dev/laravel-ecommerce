const mainProductImage = document.getElementById("mainProductImage");
const productThumbnails = document.querySelectorAll(".productThumbnail");

productThumbnails.forEach(function(thumbnail){
    thumbnail.addEventListener('click', function(){
        mainProductImage.src = thumbnail.src;
    });
});