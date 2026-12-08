<?php
$isEdit = (($mode ?? 'create') === 'edit') && !empty($customer['id']);
$actionUrl = $isEdit ? base_url('/customers/' . (int) $customer['id']) : base_url('/customers');
$pageTitle = $isEdit ? 'Modifier un client' : 'Nouveau client';

$fields = [
    'nom'       => ['Nom *', 'text'],
    'prenom'    => ['Prénom *', 'text'],
    'telephone' => ['Téléphone *', 'tel'],
    'email'     => ['E-mail', 'email'],
    'adresse'   => ['Adresse', 'text'],
];
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/customers')) ?>">Clients</a></li>
    <li class="breadcrumb-item active"><?= e($pageTitle) ?></li>
  </ol>
</nav>

<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>

<div class="card"><div class="card-body">
  <form method="post" action="<?= e($actionUrl) ?>" novalidate data-once>
    <?= csrf_field() ?>

    <?php foreach ($fields as $name => [$label, $type]): ?>
      <div class="mb-3">
        <label for="<?= $name ?>" class="form-label"><?= e($label) ?></label>
        <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
               class="form-control <?= cls_invalid($errors, $name) ?>"
               value="<?= e($values[$name] ?? '') ?>">
        <div class="invalid-feedback"><?= e($errors[$name] ?? '') ?></div>
      </div>
    <?php endforeach; ?>

    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
    <a class="btn btn-link" href="<?= e(base_url('/customers')) ?>">Annuler</a>
  </form>
</div></div>