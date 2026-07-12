document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('heroSliderContainer');
  const track = document.getElementById('heroSliderTrack');
  const slides = document.querySelectorAll('.hero-slide');
  const prevBtn = document.getElementById('sliderPrevBtn');
  const nextBtn = document.getElementById('sliderNextBtn');
  const dotsContainer = document.getElementById('sliderDots');
  const dots = document.querySelectorAll('.slider-dot');

  if (!track || slides.length === 0) return;

  let currentIndex = 0;
  const slideCount = slides.length;
  let autoplayTimer = null;
  const autoplayDelay = 4500; // 4.5 seconds

  // Touch Swipe Variables
  let touchStartX = 0;
  let touchEndX = 0;
  let isSwiping = false;

  // Move Track to Current Slide
  const updateSlider = () => {
    // Apply transform calculation
    track.style.transform = `translateX(-${currentIndex * 100}%)`;

    // Update active slide class (useful for screen readers/custom styling)
    slides.forEach((slide, idx) => {
      if (idx === currentIndex) {
        slide.classList.add('active');
      } else {
        slide.classList.remove('active');
      }
    });

    // Update dots indicator active state
    dots.forEach((dot, idx) => {
      if (idx === currentIndex) {
        dot.classList.add('active');
      } else {
        dot.classList.remove('active');
      }
    });
  };

  // Move slide actions
  const nextSlide = () => {
    currentIndex = (currentIndex + 1) % slideCount;
    updateSlider();
  };

  const prevSlide = () => {
    currentIndex = (currentIndex - 1 + slideCount) % slideCount;
    updateSlider();
  };

  const goToSlide = (index) => {
    if (index >= 0 && index < slideCount) {
      currentIndex = index;
      updateSlider();
    }
  };

  // Autoplay Management
  const startAutoplay = () => {
    stopAutoplay(); // Clear any existing timers first
    autoplayTimer = setInterval(nextSlide, autoplayDelay);
  };

  const stopAutoplay = () => {
    if (autoplayTimer) {
      clearInterval(autoplayTimer);
      autoplayTimer = null;
    }
  };

  // Event Listeners (Arrows)
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoplay(); // Reset timer
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoplay(); // Reset timer
    });
  }

  // Event Listeners (Dots)
  dots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      goToSlide(idx);
      startAutoplay(); // Reset timer
    });
  });

  // Pause autoplay on mouse enter and resume on leave (Desktop)
  if (container) {
    container.addEventListener('mouseenter', stopAutoplay);
    container.addEventListener('mouseleave', startAutoplay);

    // Mobile Swipe Events
    container.addEventListener('touchstart', (e) => {
      touchStartX = e.touches[0].clientX;
      isSwiping = true;
      stopAutoplay();
    }, { passive: true });

    container.addEventListener('touchmove', (e) => {
      if (!isSwiping) return;
      touchEndX = e.touches[0].clientX;
    }, { passive: true });

    container.addEventListener('touchend', () => {
      if (!isSwiping) return;
      
      const deltaX = touchStartX - touchEndX;
      const swipeThreshold = 50; // Minimum drag distance to register swipe

      if (Math.abs(deltaX) > swipeThreshold) {
        if (deltaX > 0) {
          // Swiped left -> Next slide
          nextSlide();
        } else {
          // Swiped right -> Previous slide
          prevSlide();
        }
      }

      isSwiping = false;
      startAutoplay(); // Resume timer
    });
  }

  // Initial setup
  updateSlider();
  startAutoplay();
});
