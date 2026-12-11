<div class="text-center py-5">
  <h1 class="display-4"><?= (int) $code ?></h1>
  <p class="lead"><strong>Erreur :</strong> <?= e($message) ?></p>
  <a class="btn btn-primary" href="<?= e(base_url('/')) ?>">Retour à l'accueil</a>
  <a class="btn btn-link" href="<?= e(base_url('/products')) ?>">Voir les produits</a>
</div>