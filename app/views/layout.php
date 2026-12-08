<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Drip') ?> — Drip</title>
  <link rel="stylesheet" href="<?= e(base_url('/css/bootstrap.min.css')) ?>">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= e(base_url('/')) ?>">Drip</a>
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="<?= e(base_url('/customers')) ?>">Clients</a></li>
    </ul>
  </div>
</nav>

<main class="container pb-5">
  <?php foreach (get_flashes() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>" role="alert">
      <strong><?= $f['type'] === 'success' ? 'Succès :' : 'Erreur :' ?></strong> <?= e($f['message']) ?>
    </div>
  <?php endforeach; ?>

  <?= $body ?>
</main>

<script>
  // Évite le double envoi : désactive le bouton pendant l'envoi
  document.querySelectorAll('form[data-once]').forEach(function (f) {
    f.addEventListener('submit', function () {
      var b = f.querySelector('button[type=submit]');
      if (b) { b.disabled = true; b.textContent = 'Envoi en cours…'; }
    });
  });
</script>
</body>
</html>