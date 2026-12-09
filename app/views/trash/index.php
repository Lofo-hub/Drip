<?php
// Petit formulaire POST (restaurer / supprimer définitivement)
$action = function (string $url, string $label, string $class, string $confirm = ''): string {
    return '<form method="post" action="' . e(base_url($url)) . '" class="inline-form" data-once'
        . ($confirm !== '' ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '') . '>'
        . csrf_field() . '<button class="btn btn-sm ' . $class . '" type="submit">' . e($label) . '</button></form>';
};
?>
<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Corbeille</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Corbeille</h1>
<p class="text-muted">Éléments supprimés. Seul l'administrateur peut les restaurer ou les supprimer définitivement.
   Un client ayant des commandes, ou un produit présent dans une commande, ne peut pas être effacé définitivement.</p>

<h2 class="h5 mb-3">Clients (<?= count($customers) ?>)</h2>
<?php if (empty($customers)): ?>
  <div class="alert alert-info">Aucun client dans la corbeille.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead><tr><th>Client</th><th>Téléphone</th><th>Supprimé le</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
          <tr>
            <td><?= e($c['prenom'] . ' ' . $c['nom']) ?></td>
            <td><?= e($c['telephone']) ?></td>
            <td><?= e(substr((string) $c['deleted_at'], 0, 16)) ?></td>
            <td>
              <?= $action('/trash/customers/' . (int) $c['id'] . '/restore', 'Restaurer', 'btn-outline-primary') ?>
              <?php if ((int) $c['has_orders'] === 1): ?>
                <span class="text-muted">Définitif impossible (a des commandes)</span>
              <?php else: ?>
                <?= $action('/trash/customers/' . (int) $c['id'] . '/purge', 'Supprimer définitivement', 'btn-outline-danger', 'Supprimer définitivement ce client ? Cette action est irréversible.') ?>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<h2 class="h5 mb-3 mt-4">Produits (<?= count($products) ?>)</h2>
<?php if (empty($products)): ?>
  <div class="alert alert-info">Aucun produit dans la corbeille.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover bg-white">
      <thead><tr><th>Produit</th><th>Catégorie</th><th>Supprimé le</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?= e($p['equipe'] . ' — ' . $p['nom']) ?></td>
            <td><?= e($p['categorie']) ?></td>
            <td><?= e(substr((string) $p['deleted_at'], 0, 16)) ?></td>
            <td>
              <?= $action('/trash/products/' . (int) $p['id'] . '/restore', 'Restaurer', 'btn-outline-primary') ?>
              <?php if ((int) $p['used_in_orders'] === 1): ?>
                <span class="text-muted">Définitif impossible (dans des commandes)</span>
              <?php else: ?>
                <?= $action('/trash/products/' . (int) $p['id'] . '/purge', 'Supprimer définitivement', 'btn-outline-danger', 'Supprimer définitivement ce produit ? Cette action est irréversible.') ?>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>