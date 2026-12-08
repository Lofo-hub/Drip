<?php $authUser = Auth::user(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Drip') ?> — Drip</title>
  <meta name="theme-color" content="#050505">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&family=Space+Mono:wght@400;700&display=swap">
  <link rel="stylesheet" href="<?= e(base_url('/css/app.css')) ?>">
  
</head>
<body>
<div class="scroll-progress" aria-hidden="true"></div>

<div class="announce" aria-label="Annonces">
  <div class="marquee"><div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <div class="marquee-group" <?= $i ? 'aria-hidden="true"' : '' ?>>
        <span>Éditions limitées</span><span>Nouvelle saison 2026/2027</span><span>Prix en Ariary</span><span>Clubs · Sélections · Rétro</span><span>Éditions limitées</span><span>Nouvelle saison 2026/2027</span><span>Prix en Ariary</span><span>Clubs · Sélections · Rétro</span>
      </div>
    <?php endfor; ?>
  </div></div>
</div>

<header class="site-header">
  <div class="container">
    <nav class="site-nav" aria-label="Navigation principale">
    <a href="<?= e(base_url('/')) ?>">Accueil</a>
    <a href="<?= e(base_url('/#catalogue')) ?>">Catalogue</a>
      <?php if (Auth::can(Auth::EMPLOYEE)): ?>
        <a href="<?= e(base_url('/products')) ?>">Produits</a>
        <a href="<?= e(base_url('/customers')) ?>">Clients</a>
      <?php endif; ?>
    </nav>

    <a class="brand" href="<?= e(base_url('/')) ?>" aria-label="Drip, accueil">DRIP</a>

    <div class="site-actions">
    <?php if ($authUser): ?>
        <span class="user-chip"><?= e($authUser['prenom']) ?> · <?= e($authUser['role']) ?></span>
        <form method="post" action="<?= e(base_url('/logout')) ?>" class="inline-form">
        <?= csrf_field() ?>
        <button type="submit" class="link-btn">Déconnexion</button>
        </form>
    <?php else: ?>
        <a href="<?= e(base_url('/login')) ?>">Connexion</a>
        <a href="<?= e(base_url('/register')) ?>">Inscription</a>
    <?php endif; ?>
    </div>
    
  </div>
</header>

<?php $flashes = get_flashes(); if ($flashes): ?>
  <div class="container flash-zone">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="alert">
        <strong><?= $f['type'] === 'success' ? 'Succès :' : ($f['type'] === 'warning' ? 'Attention :' : 'Erreur :') ?></strong>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (!empty($full)): ?>
  <?= $body ?>
<?php else: ?>
  <main class="container page">
    <?= $body ?>
  </main>
<?php endif; ?>

<footer class="site-footer">
  <div class="container footer-row">
    <span>Drip — boutique de maillots</span>
    <span>Prix en Ariary (Ar)</span>
  </div>
  <div class="footer-mark" aria-hidden="true">DRIP DRIP DRIP</div>
</footer>

<script src="<?= e(base_url('/js/app.js')) ?>" defer></script>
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