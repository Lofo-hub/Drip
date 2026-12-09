<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/products')) ?>">Produits</a></li>
    <li class="breadcrumb-item active"><?= e($product['equipe'] . ' — ' . $product['nom']) ?></li>
  </ol>
</nav>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h1 class="h5 mb-0"><?= e($product['equipe'] . ' — ' . $product['nom']) ?></h1>
    <?php if (Auth::can(Auth::MANAGER)): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('/products/' . (int) $product['id'] . '/edit')) ?>">Modifier</a>
      <a class="btn btn-sm btn-outline-danger" href="<?= e(base_url('/products/' . (int) $product['id'] . '/delete')) ?>">Supprimer</a>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <?php $img = product_image_url($product['image'] ?? null); ?>
<?php if ($img): ?>
  <img class="product-photo mb-3" src="<?= e($img) ?>" alt="Maillot <?= e($product['equipe'] . ' ' . $product['nom']) ?>">
<?php else: ?>
  <p class="text-muted">Aucune image pour ce produit.</p>
<?php endif; ?>
    <dl class="row mb-0">
      <dt class="col-sm-3">Catégorie</dt><dd class="col-sm-9"><?= e($product['categorie']) ?></dd>
      <dt class="col-sm-3">Saison</dt><dd class="col-sm-9"><?= e($product['saison']) ?></dd>
      <dt class="col-sm-3">Prix</dt><dd class="col-sm-9"><?= number_format((float) $product['prix'], 0, ',', ' ') ?> Ar</dd>
      <dt class="col-sm-3">Stock</dt>
      <dd class="col-sm-9"><?= (int) $product['stock'] === 0 ? 'Rupture de stock' : (int) $product['stock'] . ' en stock' ?></dd>
    </dl>
  </div>
</div>

<a href="<?= e(base_url('/products')) ?>">← Retour à la liste</a>