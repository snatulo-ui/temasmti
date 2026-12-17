document.addEventListener('DOMContentLoaded', function () {
  const menuButton = document.querySelector('.menu-toggle');
  const navigation = document.querySelector('.main-navigation');

  if (menuButton && navigation) {
    const closeMenu = function () {
      navigation.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.setAttribute('aria-label', 'Buka menu');
    };

    menuButton.addEventListener('click', function () {
      const isOpen = navigation.classList.toggle('open');
      menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      menuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
    });

    navigation.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeMenu();
    });

    document.addEventListener('click', function (event) {
      if (!navigation.contains(event.target) && !menuButton.contains(event.target)) closeMenu();
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeMenu();
    });

    const desktopBreakpoint = window.matchMedia('(min-width: 992px)');
    if (desktopBreakpoint.addEventListener) {
      desktopBreakpoint.addEventListener('change', closeMenu);
    } else {
      desktopBreakpoint.addListener(closeMenu);
    }
  }

  const searchButton = document.querySelector('.search-toggle');
  const searchPanel = document.querySelector('.search-panel');

  if (searchButton && searchPanel) {
    const closeSearch = function () {
      searchPanel.classList.remove('open');
      searchButton.setAttribute('aria-expanded', 'false');
    };

    searchButton.addEventListener('click', function () {
      const isOpen = searchPanel.classList.toggle('open');
      searchButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (isOpen) {
        const searchInput = searchPanel.querySelector('input[type="search"]');
        if (searchInput) searchInput.focus();
      }
    });

    document.addEventListener('click', function (event) {
      if (!searchPanel.contains(event.target) && !searchButton.contains(event.target)) closeSearch();
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeSearch();
    });
  }

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduceMotion) {
    const revealElements = document.querySelectorAll(
      '.site-main .section, .site-main .page-hero, .site-main .card, .site-main .gallery-item, .site-main .partner-logo, .site-main .cta-section'
    );

    if ('IntersectionObserver' in window) {
      document.body.classList.add('motion-ready');
      document.querySelectorAll('.agenda-grid, .gallery-grid, .partner-row').forEach(function (grid) {
        grid.classList.add('reveal-stagger');
      });
      const observer = new IntersectionObserver(function (entries, currentObserver) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            currentObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

      revealElements.forEach(function (element) {
        element.classList.add('reveal');
        observer.observe(element);
      });
    }
  }

  const backToTop = document.createElement('button');
  backToTop.className = 'back-top';
  backToTop.type = 'button';
  backToTop.textContent = '↑';
  backToTop.setAttribute('aria-label', 'Kembali ke atas');
  document.body.appendChild(backToTop);

  let scrollFrame = null;
  window.addEventListener('scroll', function () {
    if (scrollFrame !== null) return;
    scrollFrame = window.requestAnimationFrame(function () {
      backToTop.classList.toggle('show', window.scrollY > 500);
      scrollFrame = null;
    });
  }, { passive: true });

  backToTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
  });
});
