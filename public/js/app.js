(function () {
  'use strict';

  // Sticky search bar on search page
  var searchBar = document.querySelector('.search-sticky');
  if (searchBar && window.matchMedia('(min-width: 901px)').matches) {
    var header = document.querySelector('.site-header');
    if (header) {
      window.addEventListener('scroll', function () {
        var headerBottom = header.getBoundingClientRect().bottom;
        searchBar.style.top = headerBottom + 8 + 'px';
      });
    }
  }

  // Confirm before destructive actions
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });
})();
