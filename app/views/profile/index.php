<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Mon profil</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Mon profil</h1>

<div class="card mb-4"><div class="card-body">
  <h2 class="h5 mb-3">Mes informations</h2>
  <p class="text-muted">Rôle : <strong><?= e($user['role']) ?></strong> (non modifiable depuis cette page).</p>

  <form method="post" action="<?= e(base_url('/profile')) ?>" novalidate data-once>
    <?= csrf_field() ?>
    <?= form_field('nom', 'Nom', $values, $profileErrors, ['required' => true,
          'attrs' => ['maxlength' => 100, 'autocomplete' => 'family-name']]) ?>
    <?= form_field('prenom', 'Prénom', $values, $profileErrors, ['required' => true,
          'attrs' => ['maxlength' => 100, 'autocomplete' => 'given-name']]) ?>
    <?= form_field('email', 'E-mail', $values, $profileErrors, ['required' => true, 'type' => 'email',
          'attrs' => ['maxlength' => 150, 'autocomplete' => 'email']]) ?>
    <?= form_field('telephone', 'Téléphone', $values, $profileErrors, ['required' => true, 'type' => 'tel',
          'hint' => '8 à 15 chiffres, « + » autorisé au début. Les espaces sont ignorés.',
          'attrs' => ['maxlength' => 20, 'autocomplete' => 'tel']]) ?>
    <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
  </form>
</div></div>

<div class="card"><div class="card-body">
  <h2 class="h5 mb-3">Changer mon mot de passe</h2>

  <form method="post" action="<?= e(base_url('/profile/password')) ?>" novalidate data-once>
    <?= csrf_field() ?>
    <?= form_field('current_password', 'Mot de passe actuel', [], $passwordErrors, ['required' => true, 'type' => 'password',
          'attrs' => ['autocomplete' => 'current-password']]) ?>
    <?= form_field('new_password', 'Nouveau mot de passe', [], $passwordErrors, ['required' => true, 'type' => 'password',
          'hint' => '8 à 72 caractères, différent de l\'ancien.',
          'attrs' => ['minlength' => 8, 'maxlength' => 72, 'autocomplete' => 'new-password']]) ?>
    <?= form_field('confirm_password', 'Confirmer le nouveau mot de passe', [], $passwordErrors, ['required' => true, 'type' => 'password',
          'attrs' => ['maxlength' => 72, 'autocomplete' => 'new-password']]) ?>
    <button class="btn btn-primary" type="submit">Changer le mot de passe</button>
  </form>
</div></div>