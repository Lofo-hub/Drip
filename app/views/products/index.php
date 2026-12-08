<?php
$link = function (int $p): string {
    return base_url('/products?page=' . $p);
};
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

<?php if (empty($products)): ?>
  <div class="alert alert-info">
    Aucun produit pour l'instant.
    <?= Auth::can(Auth::MANAGER) ? 'Créez le premier !' : 'Un gestionnaire doit en ajouter.' ?>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead>
        <tr>
          <th>Images</th><th>Équipe</th><th>Produit</th><th>Saison</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th>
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