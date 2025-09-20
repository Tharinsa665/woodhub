// background.js
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.bg-slide');
    let currentIndex = 0;

    // Set interval for switching slides
    setInterval(() => {
        // Remove 'active' from current slide
        slides[currentIndex].classList.remove('active');

        // Move to next slide (loop back to 0)
        currentIndex = (currentIndex + 1) % slides.length;

        // Add 'active' to new slide
        slides[currentIndex].classList.add('active');
    }, 2000); // Change image every 2 seconds
});
