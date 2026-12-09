<?php
$link = function (int $p): string {
    return base_url('/orders?page=' . $p);
};
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Commandes</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Commandes <span class="text-muted">(<?= (int) $total ?>)</span></h1>
  <a class="btn btn-primary" href="<?= e(base_url('/orders/create')) ?>">+ Nouvelle commande</a>
</div>

<?php if (empty($orders)): ?>
  <div class="alert alert-info">Aucune commande pour l'instant. Cliquez sur « Nouvelle commande » pour commencer.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr><th>N°</th><th>Date</th><th>Client</th><th>Saisie par</th><th>Statut</th><th>Total</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?= (int) $o['id'] ?></td>
            <td><?= e(substr((string) $o['created_at'], 0, 10)) ?></td>
            <td><?= e($o['client_prenom'] . ' ' . $o['client_nom']) ?></td>
            <td><?= e($o['employe_prenom'] . ' ' . $o['employe_nom']) ?></td>
            <td><span class="badge"><?= e($o['statut_label']) ?></span></td>
            <td><?= e(money($o['total'])) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('/orders/' . (int) $o['id'])) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Pagination">
      <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page - 1)) ?>">Précédent</a></li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a></li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page + 1)) ?>">Suivant</a></li>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>