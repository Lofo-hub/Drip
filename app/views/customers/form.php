<?php
$isEdit = (($mode ?? 'create') === 'edit') && !empty($customer['id']);
$actionUrl = $isEdit
    ? base_url('/customers/' . (int) $customer['id'])
    : base_url('/customers');
$pageTitle = $isEdit ? 'Modifier un client' : 'Nouveau client';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= e($pageTitle) ?> — Boutique maillots</title>
</head>
<body>
  <nav aria-label="Fil d'Ariane">
    <a href="<?= e(base_url('/')) ?>">Accueil</a> &gt;
    <a href="<?= e(base_url('/customers')) ?>">Clients</a> &gt;
    <span><?= e($pageTitle) ?></span>
  </nav>

  <h1><?= e($pageTitle) ?></h1>

  <form method="post" action="<?= e($actionUrl) ?>">
    <div>
      <label for="nom">Nom *</label><br>
      <input type="text" id="nom" name="nom" value="<?= e($customer['nom'] ?? '') ?>" required>
      <?php if (!empty($errors['nom'])): ?>
        <p><?= e($errors['nom']) ?></p>
      <?php endif; ?>
    </div>

    <div>
      <label for="prenom">Prénom *</label><br>
      <input type="text" id="prenom" name="prenom" value="<?= e($customer['prenom'] ?? '') ?>" required>
      <?php if (!empty($errors['prenom'])): ?>
        <p><?= e($errors['prenom']) ?></p>
      <?php endif; ?>
    </div>

    <div>
      <label for="telephone">Téléphone *</label><br>
      <input type="text" id="telephone" name="telephone" value="<?= e($customer['telephone'] ?? '') ?>" required>
      <?php if (!empty($errors['telephone'])): ?>
        <p><?= e($errors['telephone']) ?></p>
      <?php endif; ?>
    </div>

    <div>
      <label for="email">E-mail</label><br>
      <input type="email" id="email" name="email" value="<?= e($customer['email'] ?? '') ?>">
      <?php if (!empty($errors['email'])): ?>
        <p><?= e($errors['email']) ?></p>
      <?php endif; ?>
    </div>

    <div>
      <label for="adresse">Adresse</label><br>
      <input type="text" id="adresse" name="adresse" value="<?= e($customer['adresse'] ?? '') ?>">
      <?php if (!empty($errors['adresse'])): ?>
        <p><?= e($errors['adresse']) ?></p>
      <?php endif; ?>
    </div>

    <p>
      <button type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
      <a href="<?= e(base_url('/customers')) ?>">Annuler</a>
    </p>
  </form>
</body>
</html>