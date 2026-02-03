function validatePassword() {
    let p = document.getElementById("pass").value;
    let cp = document.getElementById("cpass").value;

    if (p !== cp) {
        alert("Passwords do not match!");
        return false;
    }
    return true;
}
let currentSlide = 0;
const slides = document.querySelectorAll(".carousel-images img");
const totalSlides = slides.length;

// Function to move the carousel slide
function moveSlide(direction) {
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides; // Loop the slide around

    // Adjust the position of images in the carousel
    document.querySelector(".carousel-images").style.transform = `translateX(-${currentSlide * 630}px)`; // 630px is the image width + margin
}
