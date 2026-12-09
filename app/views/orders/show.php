<?php
$actionLabels = [
    'validated' => ['Valider la commande', 'btn btn-primary', ''],
    'delivered' => ['Marquer comme livrée', 'btn btn-primary', ''],
    'cancelled' => ['Annuler la commande', 'btn btn-danger', "return confirm('Annuler cette commande ?');"],
];
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/orders')) ?>">Commandes</a></li>
    <li class="breadcrumb-item active">Commande #<?= (int) $order['id'] ?></li>
  </ol>
</nav>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h1 class="h5 mb-0">Commande #<?= (int) $order['id'] ?></h1>
    <span class="badge">Statut : <?= e($order['statut_label']) ?></span>
  </div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Client</dt>
      <dd class="col-sm-9">
        <?php if ($order['client_deleted_at'] === null): ?>
          <a href="<?= e(base_url('/customers/' . (int) $order['customer_id'])) ?>"><?= e($order['client_prenom'] . ' ' . $order['client_nom']) ?></a>
        <?php else: ?>
          <?= e($order['client_prenom'] . ' ' . $order['client_nom']) ?> (client supprimé)
        <?php endif; ?>
      </dd>
      <dt class="col-sm-3">Saisie par</dt><dd class="col-sm-9"><?= e($order['employe_prenom'] . ' ' . $order['employe_nom']) ?></dd>
      <dt class="col-sm-3">Date</dt><dd class="col-sm-9"><?= e((string) $order['created_at']) ?></dd>
      <dt class="col-sm-3">Total</dt><dd class="col-sm-9"><strong><?= e(money($order['total'])) ?></strong></dd>
    </dl>
  </div>
</div>

<?php if ($order['statut'] === 'draft'): ?>
  <p class="text-muted">Brouillon : les lignes sont modifiables. Une fois la commande validée, le stock est débité et elle n'est plus modifiable.</p>
<?php endif; ?>

<h2 class="h5">Lignes</h2>
<?php if (empty($lines)): ?>
  <div class="alert alert-info">Cette commande n'a aucune ligne.<?= $canEdit ? ' Ajoutez un maillot ci-dessous.' : '' ?></div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table bg-white">
      <thead>
        <tr><th>Produit</th><th>Taille</th><th>Quantité</th><th>Prix unitaire</th><th>Sous-total</th><?= $canEdit ? '<th>Actions</th>' : '' ?></tr>
      </thead>
      <tbody>
        <?php foreach ($lines as $l): ?>
          <tr>
            <td><?= e($l['produit_equipe'] . ' — ' . $l['produit_nom']) ?></td>
            <td><?= e($l['taille']) ?></td>
            <td><?= (int) $l['quantite'] ?></td>
            <td><?= e(money($l['prix_unitaire'])) ?></td>
            <td><?= e(money($l['quantite'] * $l['prix_unitaire'])) ?></td>
            <?php if ($canEdit): ?>
              <td>
                <form method="post" action="<?= e(base_url('/orders/' . (int) $order['id'] . '/lines/' . (int) $l['id'] . '/delete')) ?>" class="d-inline" data-once>
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" type="submit">Retirer</button>
                </form>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><th colspan="4" class="text-end">Total</th><th><?= e(money($order['total'])) ?></th><?= $canEdit ? '<th></th>' : '' ?></tr>
      </tfoot>
    </table>
  </div>
<?php endif; ?>

<?php if ($canEdit): ?>
  <div class="card mb-4">
    <div class="card-header"><h2 class="h6 mb-0">Ajouter une ligne</h2></div>
    <div class="card-body">
      <?php if (empty($products)): ?>
        <div class="alert alert-info">Aucun produit en stock pour le moment.</div>
      <?php else: ?>
        <form method="post" action="<?= e(base_url('/orders/' . (int) $order['id'] . '/lines')) ?>" novalidate data-once>
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="product_id" class="form-label">Maillot *</label>
            <select id="product_id" name="product_id" class="form-control <?= cls_invalid($errors, 'product_id') ?>">
              <option value="">— Choisir —</option>
              <?php foreach ($products as $p): ?>
                <option value="<?= (int) $p['id'] ?>" <?= (string) $p['id'] === (string) $values['product_id'] ? 'selected' : '' ?>>
                  <?= e($p['equipe'] . ' — ' . $p['nom'] . ' (' . $p['saison'] . ') · ' . money($p['prix']) . ' · stock ' . $p['stock']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($errors['product_id']) ?></div>
          </div>

          <div class="mb-3">
            <label for="taille" class="form-label">Taille *</label>
            <select id="taille" name="taille" class="form-control <?= cls_invalid($errors, 'taille') ?>">
              <option value="">— Choisir —</option>
              <?php foreach ($tailles as $t): ?>
                <option value="<?= e($t) ?>" <?= $t === $values['taille'] ? 'selected' : '' ?>><?= e($t) ?></option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($errors['taille']) ?></div>
          </div>

          <div class="mb-3">
            <label for="quantite" class="form-label">Quantité *</label>
            <input id="quantite" name="quantite" type="text" inputmode="numeric"
                   class="form-control <?= cls_invalid($errors, 'quantite') ?>" value="<?= e($values['quantite']) ?>">
            <div class="invalid-feedback"><?= e($errors['quantite']) ?></div>
          </div>

          <button class="btn btn-primary" type="submit">Ajouter la ligne</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($actions)): ?>
  <div class="d-flex gap-2 mb-4">
    <?php foreach ($actions as $to): [$label, $class, $confirm] = $actionLabels[$to]; ?>
      <form method="post" action="<?= e(base_url('/orders/' . (int) $order['id'] . '/status')) ?>"
            <?= $confirm !== '' ? 'onsubmit="' . e($confirm) . '"' : '' ?> data-once>
        <?= csrf_field() ?>
        <input type="hidden" name="to" value="<?= e($to) ?>">
        <button class="<?= e($class) ?>" type="submit"><?= e($label) ?></button>
      </form>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<a href="<?= e(base_url('/orders')) ?>">← Retour à la liste</a>