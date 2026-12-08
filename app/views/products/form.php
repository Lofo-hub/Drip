<?php
$isEdit = (($mode ?? 'create') === 'edit') && !empty($product['id']);
$actionUrl = $isEdit ? base_url('/products/' . (int) $product['id']) : base_url('/products');
$pageTitle = $isEdit ? 'Modifier un produit' : 'Nouveau produit';

$fields = [
    'equipe' => ['Équipe *', 'text', ''],
    'nom'    => ['Nom du produit *', 'text', ''],
    'saison' => ['Saison * (ex. 2026/2027)', 'text', ''],
    'prix'   => ['Prix en Ariary *', 'text', 'inputmode="numeric"'],
    'stock'  => ['Stock *', 'text', 'inputmode="numeric"'],
];
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/products')) ?>">Produits</a></li>
    <li class="breadcrumb-item active"><?= e($pageTitle) ?></li>
  </ol>
</nav>

<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>

<div class="card"><div class="card-body">
  <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" novalidate data-once>
    <?= csrf_field() ?>

    <?php foreach (['equipe', 'nom', 'saison'] as $name): [$label, $type, $attr] = $fields[$name]; ?>
      <div class="mb-3">
        <label for="<?= $name ?>" class="form-label"><?= e($label) ?></label>
        <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" <?= $attr ?>
               class="form-control <?= cls_invalid($errors, $name) ?>" value="<?= e($values[$name] ?? '') ?>">
        <div class="invalid-feedback"><?= e($errors[$name] ?? '') ?></div>
      </div>
    <?php endforeach; ?>

    <div class="mb-3">
      <label for="category_id" class="form-label">Catégorie *</label>
      <select id="category_id" name="category_id" class="form-control <?= cls_invalid($errors, 'category_id') ?>">
        <option value="">— Choisir —</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= (string) $c['id'] === (string) ($values['category_id'] ?? '') ? 'selected' : '' ?>>
            <?= e($c['nom']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($errors['category_id'] ?? '') ?></div>
    </div>

    <?php foreach (['prix', 'stock'] as $name): [$label, $type, $attr] = $fields[$name]; ?>
      <div class="mb-3">
        <label for="<?= $name ?>" class="form-label"><?= e($label) ?></label>
        <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" <?= $attr ?>
               class="form-control <?= cls_invalid($errors, $name) ?>" value="<?= e($values[$name] ?? '') ?>">
        <div class="invalid-feedback"><?= e($errors[$name] ?? '') ?></div>
      </div>
    <?php endforeach; ?>
    <div class="mb-3">
      <label for="image" class="form-label">Image du maillot (JPEG, PNG ou WebP, 2 Mo maximum)</label>

      <?php if ($isEdit && product_image_url($product['image'] ?? null)): ?>
        <div class="mb-2">
          <img class="product-thumb" src="<?= e(product_image_url($product['image'])) ?>"
               alt="Image actuelle de <?= e($product['equipe'] . ' ' . $product['nom']) ?>">
          <label class="ms-2">
            <input type="checkbox" name="remove_image" value="1"> Supprimer l'image actuelle
          </label>
        </div>
      <?php endif; ?>

      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
             class="form-control <?= cls_invalid($errors, 'image') ?>">
      <div class="invalid-feedback"><?= e($errors['image'] ?? '') ?></div>
      <div class="form-text">Si le formulaire revient avec une erreur, il faudra choisir à nouveau l'image : un navigateur ne peut pas préremplir un champ fichier.</div>
    </div>
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le produit' ?></button>
    <a class="btn btn-link" href="<?= e(base_url('/products')) ?>">Annuler</a>
  </form>
</div></div>