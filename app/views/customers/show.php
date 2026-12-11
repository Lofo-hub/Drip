<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/customers')) ?>">Clients</a></li>
    <li class="breadcrumb-item active"><?= e($customer['prenom'] . ' ' . $customer['nom']) ?></li>
  </ol>
</nav>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h1 class="h5 mb-0"><?= e($customer['prenom'] . ' ' . $customer['nom']) ?></h1>
    <div>
      <a class="btn btn-sm btn-primary" href="<?= e(base_url('/orders/create?customer_id=' . (int) $customer['id'])) ?>">Nouvelle commande</a>
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('/customers/' . (int) $customer['id'] . '/edit')) ?>">Modifier</a>
      <?php if (Auth::can(Auth::MANAGER)): ?>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(base_url('/customers/' . (int) $customer['id'] . '/delete')) ?>">Supprimer</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Téléphone</dt><dd class="col-sm-9"><?= e($customer['telephone']) ?></dd>
      <dt class="col-sm-3">E-mail</dt><dd class="col-sm-9"><?= e($customer['email'] ?? 'Non renseigné') ?></dd>
      <dt class="col-sm-3">Adresse</dt><dd class="col-sm-9"><?= e($customer['adresse'] ?? 'Non renseignée') ?></dd>
      <dt class="col-sm-3">Inscrit le</dt><dd class="col-sm-9"><?= e(substr((string) ($customer['created_at'] ?? ''), 0, 10)) ?></dd>
    </dl>
  </div>
</div>

<h2 class="h5 mb-3">Commandes du client (<?= count($orders ?? []) ?>)</h2>

<?php if (empty($orders)): ?>
  <div class="alert alert-info">
    Aucune commande pour ce client. Cliquez sur « Nouvelle commande » pour en créer une.
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr><th>Commande</th><th>Date</th><th>Statut</th><th>Articles</th><th>Total</th></tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= e(substr((string) $order['created_at'], 0, 10)) ?></td>
            <td><span class="badge"><?= e($order['statut_label']) ?></span></td>
            <td><?= (int) $order['total_articles'] ?></td>
            <td><?= e(number_format((float) $order['total'], 0, ',', ' ')) ?> Ar</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<a href="<?= e(base_url('/customers')) ?>">← Retour à la liste</a>