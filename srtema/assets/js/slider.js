document.addEventListener('DOMContentLoaded', function () {
  const hero = document.querySelector('.hero-slider-enabled');
  if (!hero) return;

  const slides = Array.from(hero.querySelectorAll('.hero-slide'));
  const dots = Array.from(hero.querySelectorAll('.hero-dot'));
  const previous = hero.querySelector('.hero-prev');
  const next = hero.querySelector('.hero-next');
  if (slides.length < 2) return;

  let index = 0;
  let timer = null;
  let hovered = false;
  let focused = false;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const autoplay = hero.getAttribute('data-autoplay') === 'true' && !prefersReducedMotion;
  const interval = Math.max(1000, parseInt(hero.getAttribute('data-interval'), 10) || 5000);

  function showSlide(nextIndex) {
    index = (nextIndex + slides.length) % slides.length;
    slides.forEach(function (slide, slideIndex) {
      const active = slideIndex === index;
      slide.classList.toggle('active', active);
      slide.setAttribute('aria-hidden', active ? 'false' : 'true');
    });
    dots.forEach(function (dot, dotIndex) {
      const active = dotIndex === index;
      dot.classList.toggle('active', active);
      dot.setAttribute('aria-current', active ? 'true' : 'false');
    });
  }

  function stopAuto() {
    if (timer !== null) {
      window.clearInterval(timer);
      timer = null;
    }
  }

  function startAuto() {
    stopAuto();
    if (!autoplay || hovered || focused || document.hidden) return;
    timer = window.setInterval(function () {
      showSlide(index + 1);
    }, interval);
  }

  if (previous) {
    previous.addEventListener('click', function () {
      showSlide(index - 1);
      startAuto();
    });
  }

  if (next) {
    next.addEventListener('click', function () {
      showSlide(index + 1);
      startAuto();
    });
  }

  dots.forEach(function (dot, dotIndex) {
    dot.addEventListener('click', function () {
      showSlide(dotIndex);
      startAuto();
    });
  });

  hero.addEventListener('mouseenter', function () {
    hovered = true;
    stopAuto();
  });

  hero.addEventListener('mouseleave', function () {
    hovered = false;
    startAuto();
  });

  hero.addEventListener('focusin', function () {
    focused = true;
    stopAuto();
  });
  hero.addEventListener('focusout', function (event) {
    if (!hero.contains(event.relatedTarget)) {
      focused = false;
      startAuto();
    }
  });

  document.addEventListener('visibilitychange', startAuto);
  startAuto();
});
