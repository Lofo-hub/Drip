<?php
$params = $filters + ['sort' => $sort, 'dir' => $dir];
$link = function (int $p) use ($params): string {
    return list_url('/products', $params + ['page' => $p]);
};
$th = fn(string $col, string $label): string => sort_th('/products', $params, $col, $label);
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Produits</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Produits <span class="text-muted">(<?= (int) $total ?>)</span></h1>
  <?php if (Auth::can(Auth::MANAGER)): ?>
    <a class="btn btn-primary" href="<?= e(base_url('/products/create')) ?>">+ Nouveau produit</a>
  <?php endif; ?>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(base_url('/products')) ?>" data-filters>
  <div class="col-md-6">
    <input class="form-control" type="search" name="q" data-search value="<?= e($filters['q']) ?>"
           placeholder="Rechercher (produit, équipe, saison)" aria-label="Rechercher un produit">
  </div>
  <div class="col-auto">
    <select class="form-select" name="category" aria-label="Catégorie">
      <option value="">Toutes les catégories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= $filters['category'] === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select class="form-select" name="saison" aria-label="Saison">
      <option value="">Toutes les saisons</option>
      <?php foreach ($saisons as $s): ?>
        <option value="<?= e($s) ?>" <?= $filters['saison'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select class="form-select" name="stock" aria-label="Disponibilité">
      <option value="">Tout le stock</option>
      <option value="dispo" <?= $filters['stock'] === 'dispo' ? 'selected' : '' ?>>En stock</option>
      <option value="rupture" <?= $filters['stock'] === 'rupture' ? 'selected' : '' ?>>Rupture</option>
    </select>
  </div>
  <input type="hidden" name="sort" value="<?= e($sort) ?>">
  <input type="hidden" name="dir" value="<?= e($dir) ?>">
  <noscript><div class="col-auto"><button class="btn btn-outline-secondary" type="submit">Filtrer</button></div></noscript>
  <?php if ($hasFilters): ?>
    <div class="col-auto"><a class="btn btn-link" href="<?= e(base_url('/products')) ?>">Réinitialiser</a></div>
  <?php endif; ?>
</form>

<?php if (empty($products)): ?>
  <div class="alert alert-info">
    <?php if ($hasFilters): ?>
      Aucun produit ne correspond à votre recherche ou à vos filtres.
      <a href="<?= e(base_url('/products')) ?>">Réinitialiser</a>
    <?php else: ?>
      Aucun produit pour l'instant.
      <?= Auth::can(Auth::MANAGER) ? 'Créez le premier !' : 'Un gestionnaire doit en ajouter.' ?>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr>
          <th>Images</th><th><?= $th('equipe', 'Équipe') ?></th><th><?= $th('nom', 'Produit') ?></th><th><?= $th('saison', 'Saison') ?></th><th><?= $th('categorie', 'Catégorie') ?></th><th><?= $th('prix', 'Prix') ?></th><th><?= $th('stock', 'Stock') ?></th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
  <?php $img = product_image_url($p['image'] ?? null); ?>
  <?php if ($img): ?>
    <img class="product-thumb" src="<?= e($img) ?>" alt="Maillot <?= e($p['equipe'] . ' ' . $p['nom']) ?>" loading="lazy">
  <?php else: ?>
    <span class="product-thumb product-thumb--empty" role="img" aria-label="Pas d'image">–</span>
  <?php endif; ?>
</td>
            <td><?= e($p['equipe']) ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= e($p['saison']) ?></td>
            <td><?= e($p['categorie']) ?></td>
            <td><?= number_format((float) $p['prix'], 0, ',', ' ') ?> Ar</td>
            <td>
              <?= (int) $p['stock'] === 0 ? '<strong>Rupture</strong>' : (int) $p['stock'] ?>
            </td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('/products/' . (int) $p['id'])) ?>">Voir</a>
              <?php if (Auth::can(Auth::MANAGER)): ?>
                <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('/products/' . (int) $p['id'] . '/edit')) ?>">Modifier</a>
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
          <a class="page-link" href="<?= e($link($page - 1)) ?>">Précédent</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= e($link($page + 1)) ?>">Suivant</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>