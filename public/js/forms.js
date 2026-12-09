(function () {
  document.querySelectorAll('form[data-once]').forEach(function (form) {
    var btn = form.querySelector('button[type=submit]');
    if (!btn) return;
    var label = btn.textContent;

    form.addEventListener('submit', function (e) {
      if (e.defaultPrevented) return;          // confirmation refusée : on ne bloque rien
      btn.disabled = true;
      btn.textContent = 'Envoi en cours…';
    });

    // Bouton « Retour » du navigateur : la page revient depuis le cache, on réactive le bouton
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) {
        btn.disabled = false;
        btn.textContent = label;
      }
    });
  });
})();