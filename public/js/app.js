// Recherche avec délai (400 ms) et filtres automatiques.
// location.replace : taper dans la recherche ne crée PAS une entrée d'historique par recherche,
// donc le bouton « Retour » ramène à la page précédente et non à la saisie précédente.
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('form[data-filters]').forEach(function (form) {
    var timer = null;
    var search = form.querySelector('input[data-search]');

    function go(replace) {
      var params = new URLSearchParams(new FormData(form));
      Array.from(params.keys()).forEach(function (k) { if (params.get(k) === '') params.delete(k); });
      var qs = params.toString();
      var url = form.getAttribute('action') + (qs ? '?' + qs : '');

      // Retour visuel : curseur d'attente, liste estompée, message lu par les lecteurs d'écran
      document.body.classList.add('is-loading');
      var note = document.createElement('div');
      note.className = 'col-auto loading-note';
      note.setAttribute('role', 'status');
      note.textContent = 'Chargement…';
      form.appendChild(note);

      if (replace) location.replace(url); else location.assign(url);
    }

    if (search) {
      search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () { go(true); }, 400);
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

    form.querySelectorAll('select, input[type=date]').forEach(function (el) {
      el.addEventListener('change', function () { go(false); });
    });
  });

  // Bouton « Retour » du navigateur : on enlève l'état « chargement » si la page revient du cache
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
      document.body.classList.remove('is-loading');
      document.querySelectorAll('.loading-note').forEach(function (n) { n.remove(); });
    }
  });
});