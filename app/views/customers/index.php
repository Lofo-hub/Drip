<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Clients — Boutique maillots</title>
</head>
<body>
  <h1>Clients (<?= (int)($total ?? 0) ?>)</h1>

  <form method="get" action="<?= htmlspecialchars(BASE_URL . '/customers', ENT_QUOTES, 'UTF-8') ?>">
    <input type="text" name="q" value="<?= htmlspecialchars((string)($q ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher un client...">
    <button type="submit">Rechercher</button>
  </form>

  <p><a href="<?= htmlspecialchars(BASE_URL . '/customers/create', ENT_QUOTES, 'UTF-8') ?>">+ Nouveau client</a></p>

  <?php if (empty($customers)): ?>
    <p>Aucun client trouvé.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr>
          <th>ID</th>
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
            <td><?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars((string)$c['nom'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$c['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$c['telephone'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($c['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <a href="<?= htmlspecialchars(BASE_URL . '/customers/' . (int)$c['id'], ENT_QUOTES, 'UTF-8') ?>">Voir</a>
              <a href="<?= htmlspecialchars(BASE_URL . '/customers/' . (int)$c['id'] . '/edit', ENT_QUOTES, 'UTF-8') ?>">Modifier</a>
              <a href="<?= htmlspecialchars(BASE_URL . '/customers/' . (int)$c['id'] . '/delete', ENT_QUOTES, 'UTF-8') ?>">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>