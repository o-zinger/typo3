
/* Created by Content Blocks */
(function() {
    'use strict';

    const carousels = document.querySelectorAll("[data-carousel]");

    carousels.forEach(function(carousel) {
        const buttons = carousel.querySelectorAll("[data-carousel-button]");
        const slides = carousel.querySelector("[data-slides]");
        const dots = carousel.querySelectorAll("[data-carousel-dot]");

        function changeSlide(newIndex) {
            const activeSlide = slides.querySelector("[data-active]");
            const activeDot = carousel.querySelector(".carousel-dot[data-active]");

            if (newIndex < 0) newIndex = slides.children.length - 1;
            if (newIndex >= slides.children.length) newIndex = 0;

            slides.children[newIndex].dataset.active = true;
            delete activeSlide.dataset.active;

            if (dots.length > 0) {
                dots[newIndex].dataset.active = true;
                delete activeDot.dataset.active;
            }
        }

        buttons.forEach(function(button) {
            button.addEventListener("click", function() {
                const offset = button.dataset.carouselButton === "next" ? 1 : -1;
                const activeSlide = slides.querySelector("[data-active]");
                const newIndex = Array.from(slides.children).indexOf(activeSlide) + offset;
                changeSlide(newIndex);
            });
        });

        dots.forEach(function(dot, index) {
            dot.addEventListener("click", function() {
                changeSlide(index);
            });
        });

        carousel.setAttribute('tabindex', '0');
        carousel.addEventListener("keydown", function(e) {
            if (e.key === "ArrowLeft") {
                e.preventDefault();
                const activeSlide = slides.querySelector("[data-active]");
                const currentIndex = Array.from(slides.children).indexOf(activeSlide);
                changeSlide(currentIndex - 1);
            } else if (e.key === "ArrowRight") {
                e.preventDefault();
                const activeSlide = slides.querySelector("[data-active]");
                const currentIndex = Array.from(slides.children).indexOf(activeSlide);
                changeSlide(currentIndex + 1);
            }
        });
    });
})();


// 2

document.addEventListener("DOMContentLoaded", () => {

    const slides = document.querySelectorAll(".reviews .item");
    const buttons = document.querySelectorAll(".reviews .button");

    if (!slides.length || buttons.length < 2) return;

    let current = 0;

    const updateSlides = (index) => {
        const total = slides.length;

        slides.forEach(slide =>
            slide.classList.remove("active", "prev", "next")
        );

        const prev = (index - 1 + total) % total;
        const next = (index + 1) % total;

        slides[index].classList.add("active");
        slides[prev].classList.add("prev");
        slides[next].classList.add("next");

        current = index;
    };

    buttons[0].addEventListener("click", () => {
        updateSlides((current - 1 + slides.length) % slides.length);
    });

    buttons[1].addEventListener("click", () => {
        updateSlides((current + 1) % slides.length);
    });


    updateSlides(0);

});

// 3


const track = document.getElementById('sliderTrack');
const slides = document.querySelectorAll('.slide_news');
const dotsContainer = document.getElementById('dots');

let currentIndex = 0;
//let autoPlayInterval;
let isPlaying = true;
const totalSlides = slides.length;
const visibleSlides = 3;
const maxIndex = totalSlides - visibleSlides;

for (let i = 0; i <= maxIndex; i++) {
    const dot = document.createElement('div');
    dot.className = 'dot';
    if (i === 0) dot.classList.add('active');
    dot.onclick = () => goToSlide(i);
    dotsContainer.appendChild(dot);
}

const dots = document.querySelectorAll('.dot');

function updateSlider() {
    /*const slideWidth = slides[0].offsetWidth;
    const gap = 20;
    const offset = -(currentIndex * (slideWidth + gap));
    track.style.transform = `translateX(${offset}px)`;*/

    if (!slides || slides.length === 0) {
        console.log('false sliders');
        return;
    }

    const slideWidth = slides[0].offsetWidth;
    const gap = 20;
    const offset = -(currentIndex * (slideWidth + gap));
    track.style.transform = `translateX(${offset}px)`;


    // Update dots
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
    });
}

function nextSlide() {
    currentIndex = (currentIndex + 1) > maxIndex ? 0 : currentIndex + 1;
    updateSlider();
}

function prevSlide() {
    currentIndex = (currentIndex - 1) < 0 ? maxIndex : currentIndex - 1;
    updateSlider();
}

function goToSlide(index) {
    currentIndex = index;
    updateSlider();
    resetAutoPlay();
}

function startAutoPlay() {
    autoPlayInterval = setInterval(nextSlide, 3000);
    isPlaying = true;
}

function stopAutoPlay() {
    clearInterval(autoPlayInterval);
    isPlaying = false;
}

function toggleAutoPlay() {
    if (isPlaying) {
        stopAutoPlay();
    } else {
        startAutoPlay();
    }
}

function resetAutoPlay() {
    if (isPlaying) {
        stopAutoPlay();
        startAutoPlay();
    }
}

function resetSlider() {
    currentIndex = 0;
    updateSlider();

}

window.addEventListener('resize', updateSlider);




/*
function activateGT() {
  alert("Aktivierung Google Translator über Cookies unten links");
}*/



