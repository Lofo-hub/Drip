<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/orders')) ?>">Commandes</a></li>
    <li class="breadcrumb-item active">Nouvelle commande</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Nouvelle commande</h1>

<div class="card"><div class="card-body">
  <?php if (empty($customers)): ?>
    <div class="alert alert-info">Aucun client enregistré. <a href="<?= e(base_url('/customers/create')) ?>">Créez d'abord un client.</a></div>
  <?php else: ?>
    <form method="post" action="<?= e(base_url('/orders')) ?>" novalidate data-once>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="customer_id" class="form-label">Client *</label>
        <select id="customer_id" name="customer_id" class="form-control <?= $error !== '' ? 'is-invalid' : '' ?>">
          <option value="">— Choisir un client —</option>
          <?php foreach ($customers as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (string) $c['id'] === (string) $customer_id ? 'selected' : '' ?>>
              <?= e($c['nom'] . ' ' . $c['prenom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= e($error) ?></div>
      </div>
      <p class="text-muted">La commande est créée en brouillon. Vous ajoutez les maillots à l'étape suivante.</p>
      <button class="btn btn-primary" type="submit">Créer la commande</button>
      <a class="btn btn-link" href="<?= e(base_url('/orders')) ?>">Annuler</a>
    </form>
  <?php endif; ?>
</div></div>