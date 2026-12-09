<?php
$params = $filters + ['sort' => $sort, 'dir' => $dir];
$link = function (int $p) use ($params): string {
    return list_url('/orders', $params + ['page' => $p]);
};
$th = fn(string $col, string $label): string => sort_th('/orders', $params, $col, $label);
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

<form class="row g-2 mb-3" method="get" action="<?= e(base_url('/orders')) ?>" data-filters>
  <div class="col-md-6">
    <input class="form-control" type="search" name="q" data-search value="<?= e($filters['q']) ?>"
           placeholder="Rechercher (n° de commande, client)" aria-label="Rechercher une commande">
  </div>
  <div class="col-auto">
    <select class="form-select" name="statut" aria-label="Statut">
      <option value="">Tous les statuts</option>
      <?php foreach ($statuses as $st): ?>
        <option value="<?= e($st['code']) ?>" <?= $filters['statut'] === $st['code'] ? 'selected' : '' ?>><?= e($st['label']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <input class="form-control" type="date" name="from" value="<?= e($filters['from']) ?>" aria-label="Du">
  </div>
  <div class="col-auto">
    <input class="form-control" type="date" name="to" value="<?= e($filters['to']) ?>" aria-label="Au">
  </div>
  <input type="hidden" name="sort" value="<?= e($sort) ?>">
  <input type="hidden" name="dir" value="<?= e($dir) ?>">
  <noscript><div class="col-auto"><button class="btn btn-outline-secondary" type="submit">Filtrer</button></div></noscript>
  <?php if ($hasFilters): ?>
    <div class="col-auto"><a class="btn btn-link" href="<?= e(base_url('/orders')) ?>">Réinitialiser</a></div>
  <?php endif; ?>
</form>

<?php if (empty($orders)): ?>
  <div class="alert alert-info">
    <?php if ($hasFilters): ?>
      Aucune commande ne correspond à votre recherche ou à vos filtres.
      <a href="<?= e(base_url('/orders')) ?>">Réinitialiser</a>
    <?php else: ?>
      Aucune commande pour l'instant. Cliquez sur « Nouvelle commande » pour commencer.
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr><th><?= $th('id', 'N°') ?></th><th><?= $th('date', 'Date') ?></th><th><?= $th('client', 'Client') ?></th><th><?= $th('employe', 'Saisie par') ?></th><th><?= $th('statut', 'Statut') ?></th><th><?= $th('total', 'Total') ?></th><th>Actions</th></tr>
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