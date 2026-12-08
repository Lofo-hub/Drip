<div class="text-center py-5">
  <h1 class="display-4"><?= (int) $code ?></h1>
  <p class="lead"><?= e($message) ?></p>
  <a class="btn btn-primary" href="<?= e(base_url('/customers')) ?>">Retour à la liste des clients</a>
</div>