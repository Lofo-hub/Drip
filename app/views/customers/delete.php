<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/customers')) ?>">Clients</a></li>
    <li class="breadcrumb-item active">Supprimer</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Supprimer un client</h1>

<div class="card border-danger"><div class="card-body">
  <?php if ($blocked): ?>
    <p><strong>Suppression impossible :</strong>
       <?= e($customer['prenom'] . ' ' . $customer['nom']) ?> a des commandes en cours (en attente ou payées).</p>
    <a class="btn btn-secondary" href="<?= e(base_url('/customers/' . (int) $customer['id'])) ?>">Retour à la fiche</a>
  <?php else: ?>
    <p>Voulez-vous vraiment supprimer <strong><?= e($customer['prenom'] . ' ' . $customer['nom']) ?></strong> ?
       Le client disparaîtra des listes, mais son historique de commandes sera conservé.</p>
    <form method="post" action="<?= e(base_url('/customers/' . (int) $customer['id'] . '/delete')) ?>" data-once>
      <?= csrf_field() ?>
      <button class="btn btn-danger" type="submit">Oui, supprimer</button>
      <a class="btn btn-link" href="<?= e(base_url('/customers/' . (int) $customer['id'])) ?>">Annuler</a>
    </form>
  <?php endif; ?>
</div></div>