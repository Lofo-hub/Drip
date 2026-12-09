<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Tableau de bord</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Tableau de bord</h1>

<form method="get" action="<?= e(base_url('/dashboard')) ?>" class="row g-2 mb-4">
  <div class="col-auto">
    <label for="periode" class="form-label">Période du chiffre d'affaires</label>
    <select id="periode" name="periode" class="form-control">
      <?php foreach ($periodes as $code => $label): ?>
        <option value="<?= e($code) ?>" <?= $code === $periode ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto align-self-end">
    <button class="btn btn-outline-secondary" type="submit">Afficher</button>
  </div>
</form>

<div class="kpi-grid">
  <section class="kpi-card" aria-labelledby="kpi-today">
    <h2 class="kpi-label" id="kpi-today">Commandes du jour</h2>
    <p class="kpi-value"><?= (int) $ordersToday ?></p>
    <p class="kpi-note">Aujourd'hui, <?= e($todayLabel) ?> (tous statuts)</p>
  </section>

  <section class="kpi-card" aria-labelledby="kpi-revenue">
    <h2 class="kpi-label" id="kpi-revenue">Chiffre d'affaires</h2>
    <p class="kpi-value"><?= e(money($revenue)) ?></p>
    <p class="kpi-note"><?= e($periodes[$periode]) ?> (du <?= e($fromLabel) ?> au <?= e($todayLabel) ?>), commandes validées et livrées</p>
  </section>

  <section class="kpi-card" aria-labelledby="kpi-pending">
    <h2 class="kpi-label" id="kpi-pending">Commandes en attente</h2>
    <p class="kpi-value"><?= (int) $pending ?></p>
    <p class="kpi-note">Validées, pas encore livrées (état actuel)</p>
  </section>
</div>

<section class="card mb-4" aria-labelledby="chart-heading">
  <div class="card-header">
    <h2 id="chart-heading" class="h6 mb-0">Évolution du chiffre d'affaires par jour : <?= e($periodes[$periode]) ?></h2>
  </div>
  <div class="card-body">
    <?php if ($revenue === 0): ?>
      <div class="alert alert-info">
        Aucune vente validée ou livrée sur cette période. Essayez une période plus longue,
        ou <a href="<?= e(base_url('/orders')) ?>">consultez les commandes</a>.
      </div>
    <?php else: ?>
      <?= $chart ?>
      <details class="mt-3">
        <summary>Voir les données du graphique</summary>
        <div class="table-responsive">
          <table class="table bg-white">
            <thead><tr><th>Jour</th><th>Commandes</th><th>Chiffre d'affaires</th></tr></thead>
            <tbody>
              <?php foreach ($points as $p): ?>
                <tr>
                  <td><?= e($p['label']) ?></td>
                  <td><?= (int) $p['orders'] ?></td>
                  <td><?= e(money($p['value'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </details>
    <?php endif; ?>
  </div>
</section>