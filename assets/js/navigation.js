(function () {
  const toggle = document.querySelector('[data-aromiq-menu-toggle]');
  const nav = document.querySelector('[data-aromiq-nav]');

  if (!toggle || !nav) {
    return;
  }

  toggle.addEventListener('click', function () {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
})();
