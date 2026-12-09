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
         <?= csrf_field() ?>
          <?= form_field('nom', 'Nom', $values, $errors, ['required' => true,
                'attrs' => ['maxlength' => 100, 'autocomplete' => 'family-name']]) ?>
          <?= form_field('prenom', 'Prénom', $values, $errors, ['required' => true,
                'attrs' => ['maxlength' => 100, 'autocomplete' => 'given-name']]) ?>
          <?= form_field('telephone', 'Téléphone', $values, $errors, ['required' => true, 'type' => 'tel',
                'hint' => '8 à 15 chiffres, « + » autorisé au début. Les espaces sont ignorés.',
                'attrs' => ['maxlength' => 20, 'autocomplete' => 'tel']]) ?>
          <?= form_field('email', 'E-mail', $values, $errors, ['type' => 'email',
                'attrs' => ['maxlength' => 150, 'autocomplete' => 'email']]) ?>
          <?= form_field('adresse', 'Adresse', $values, $errors, [
                'attrs' => ['maxlength' => 255, 'autocomplete' => 'street-address']]) ?>
    <?php endforeach; ?>

    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
    <a class="btn btn-link" href="<?= e(base_url('/customers')) ?>">Annuler</a>
  </form>
</div></div>