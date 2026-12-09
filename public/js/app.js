// Recherche avec délai : on attend que l'utilisateur arrête de taper (400 ms)
// avant d'envoyer le formulaire (évite une requête par touche).
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('form[data-filters]').forEach(function (form) {
    var timer = null;
    var search = form.querySelector('input[data-search]');

    if (search) {
      search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () { form.submit(); }, 400);
      });
      // Après le rechargement, on remet le curseur à la fin du texte
      if (sessionStorage.getItem('drip-search-focus') === location.pathname) {
        search.focus();
        search.setSelectionRange(search.value.length, search.value.length);
      }
      search.addEventListener('focus', function () {
        sessionStorage.setItem('drip-search-focus', location.pathname);
      });
    }

    // Les listes déroulantes et dates filtrent immédiatement
    form.querySelectorAll('select, input[type=date]').forEach(function (el) {
      el.addEventListener('change', function () { form.submit(); });
    });
  });
});