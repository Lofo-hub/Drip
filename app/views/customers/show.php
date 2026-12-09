<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Client #<?= (int) $customer['id'] ?> — Boutique maillots</title>
</head>
<body>
  <nav aria-label="Fil d'Ariane">
    <a href="<?= e(base_url('/')) ?>">Accueil</a> &gt;
    <a href="<?= e(base_url('/customers')) ?>">Clients</a> &gt;
    <span><?= e($customer['prenom'] . ' ' . $customer['nom']) ?></span>
  </nav>

  <h1><?= e($customer['prenom'] . ' ' . $customer['nom']) ?></h1>

  <p>
    <a class="btn btn-sm btn-primary" href="<?= e(base_url('/orders/create?customer_id=' . (int) $customer['id'])) ?>">Nouvelle commande</a>
    <a href="<?= e(base_url('/customers/' . (int) $customer['id'] . '/edit')) ?>">Modifier</a> |
    <?php if (Auth::can(Auth::MANAGER)): ?>
    <a href="<?= e(base_url('/customers/' . (int) $customer['id'] . '/delete')) ?>">Supprimer</a> |
    <?php endif; ?>
    <a href="<?= e(base_url('/customers')) ?>">Retour à la liste</a>
  </p>

  <ul>
    <li><strong>Téléphone :</strong> <?= e($customer['telephone']) ?></li>
    <li><strong>E-mail :</strong> <?= e($customer['email'] ?? 'Non renseigné') ?></li>
    <li><strong>Adresse :</strong> <?= e($customer['adresse'] ?? 'Non renseignée') ?></li>
    <li><strong>Inscrit le :</strong> <?= e($customer['created_at'] ?? '') ?></li>
  </ul>

  <h2>Commandes du client (<?= count($orders ?? []) ?>)</h2>

  <?php if (empty($orders)): ?>
    <p>Aucune commande enregistrée pour ce client.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr>
          <th>Commande #</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Articles</th>
          <th>Total (Ar)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= e($order['created_at']) ?></td>
            <td><?= e($order['statut_label']) ?></td>
            <td><?= (int) $order['total_articles'] ?></td>
            <td><?= e(number_format((float) $order['total'], 0, ',', ' ')) ?> Ar</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>