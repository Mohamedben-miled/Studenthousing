(function () {
  'use strict';

  var header = document.getElementById('site-header');
  if (!header || !header.classList.contains('navbar-transparent')) return;

  function onScroll() {
    if (window.scrollY > 20) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
