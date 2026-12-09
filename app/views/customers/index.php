<?php
$params = $filters + ['sort' => $sort, 'dir' => $dir];
$link = function (array $over = []) use ($params, $page): string {
    return list_url('/customers', array_merge($params, ['page' => $page], $over));
};
$th = fn(string $col, string $label): string => sort_th('/customers', $params, $col, $label);
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Clients</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Clients <span class="text-muted">(<?= (int) $total ?>)</span></h1>
  <a class="btn btn-primary" href="<?= e(base_url('/customers/create')) ?>">+ Nouveau client</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(base_url('/customers')) ?>" data-filters>
  <div class="col-md-6">
    <input class="form-control" type="search" name="q" data-search value="<?= e($filters['q']) ?>"
           placeholder="Rechercher (nom, prénom, e-mail, téléphone)" aria-label="Rechercher un client">
  </div>
  <div class="col-auto">
    <input class="form-control" type="date" name="from" value="<?= e($filters['from']) ?>" aria-label="Inscrit du">
  </div>
  <div class="col-auto">
    <input class="form-control" type="date" name="to" value="<?= e($filters['to']) ?>" aria-label="Inscrit au">
  </div>
  <input type="hidden" name="sort" value="<?= e($sort) ?>">
  <input type="hidden" name="dir" value="<?= e($dir) ?>">
  <noscript><div class="col-auto"><button class="btn btn-outline-secondary" type="submit">Filtrer</button></div></noscript>
  <?php if ($hasFilters): ?>
    <div class="col-auto"><a class="btn btn-link" href="<?= e(base_url('/customers')) ?>">Réinitialiser</a></div>
  <?php endif; ?>
</form>

<?php if (empty($customers)): ?>
  <div class="alert alert-info">
    <?php if ($hasFilters): ?>
      Aucun client ne correspond à votre recherche ou à vos filtres.
      <a href="<?= e(base_url('/customers')) ?>">Réinitialiser</a>
    <?php else: ?>
      Aucun client pour l'instant. Créez le premier !
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr>
          <th><?= $th('nom', 'Nom') ?></th>
          <th><?= $th('prenom', 'Prénom') ?></th>
          <th><?= $th('telephone', 'Téléphone') ?></th>
          <th>E-mail</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
          <tr>
            <td><?= e($c['nom']) ?></td>
            <td><?= e($c['prenom']) ?></td>
            <td><?= e($c['telephone']) ?></td>
            <td><?= e($c['email'] ?? '') ?></td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('/customers/' . (int) $c['id'])) ?>">Voir</a>
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('/customers/' . (int) $c['id'] . '/edit')) ?>">Modifier</a>
              <?php if (Auth::can(Auth::MANAGER)): ?>
              <a class="btn btn-sm btn-outline-danger" href="<?= e(base_url('/customers/' . (int) $c['id'] . '/delete')) ?>">Supprimer</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Pagination">
      <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= e($link(['page' => $page - 1])) ?>">Précédent</a>
        </li>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= e($link(['page' => $p])) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= e($link(['page' => $page + 1])) ?>">Suivant</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>