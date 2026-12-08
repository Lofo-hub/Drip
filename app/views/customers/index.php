<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Clients — Boutique maillots</title>
</head>
<body>
  <nav aria-label="Fil d'Ariane">
    <a href="<?= e(base_url('/')) ?>">Accueil</a> &gt; <span>Clients</span>
  </nav>

  <h1>Clients (<?= (int) ($total ?? 0) ?>)</h1>

  <?php /* <form method="get" action="<?= e(base_url('/customers')) ?>">
    <input type="text" name="q" value="<?= e($q ?? '') ?>" placeholder="Rechercher un client...">
    <input type="hidden" name="sort" value="<?= e($sort ?? 'id') ?>">
    <input type="hidden" name="dir" value="<?= e($dir ?? 'desc') ?>">
    <button type="submit">Rechercher</button>
    <?php if (!empty($q)): ?>
      <a href="<?= e(base_url('/customers')) ?>">Réinitialiser</a>
    <?php endif; ?>
  </form>*/ ?>

  <p><a href="<?= e(base_url('/customers/create')) ?>">+ Nouveau client</a></p>

  <?php if (empty($customers)): ?>
    <p>Aucun client trouvé.</p>
  <?php else: ?>
    <?php
      $nextDir = (strtolower((string) ($dir ?? 'desc')) === 'asc') ? 'desc' : 'asc';
      $baseQuery = ['q' => $q ?? '', 'dir' => $nextDir];
    ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Téléphone</th>
          <th>E-mail</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
          <tr>
      
            <td><?= e($c['nom']) ?></td>
            <td><?= e($c['prenom']) ?></td>
            <td><?= e($c['telephone']) ?></td>
            <td><?= e($c['email'] ?? '') ?></td>
            <td>
              <a href="<?= e(base_url('/customers/' . (int) $c['id'])) ?>">Voir</a>
              <a href="<?= e(base_url('/customers/' . (int) $c['id'] . '/edit')) ?>">Modifier</a>
              <a href="<?= e(base_url('/customers/' . (int) $c['id'] . '/delete')) ?>">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (($totalPages ?? 1) > 1): ?>
      <p>
        Page <?= (int) $page ?> / <?= (int) $totalPages ?> :
        <?php for ($p = 1; $p <= (int) $totalPages; $p++): ?>
          <?php $pageUrl = base_url('/customers?' . http_build_query(['q' => $q ?? '', 'sort' => $sort ?? 'id', 'dir' => $dir ?? 'desc', 'page' => $p])); ?>
          <?php if ($p === (int) $page): ?>
            <strong>[<?= $p ?>]</strong>
          <?php else: ?>
            <a href="<?= e($pageUrl) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </p>
    <?php endif; ?>
  <?php endif; ?>
</body>
</html>