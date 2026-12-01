/**
 * OutfitMaker - Global UI Interactions
 */

document.addEventListener('DOMContentLoaded', function () {
  var toggleBtn = document.getElementById('userMenuToggle');
  var dropdown = document.getElementById('userDropdown');

  if (toggleBtn && dropdown) {
    toggleBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = dropdown.classList.toggle('open');
      toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (e) {
      if (!dropdown.contains(e.target) && e.target !== toggleBtn) {
        dropdown.classList.remove('open');
        toggleBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }
});
