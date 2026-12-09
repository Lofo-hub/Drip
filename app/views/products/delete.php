<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item"><a href="<?= e(base_url('/products')) ?>">Produits</a></li>
    <li class="breadcrumb-item active">Supprimer</li>
  </ol>
</nav>

<h1 class="h3 mb-3">Supprimer un produit</h1>

<div class="card border-danger"><div class="card-body">
  <p>Voulez-vous vraiment supprimer <strong><?= e($product['equipe'] . ' — ' . $product['nom']) ?></strong> ?
     Le produit disparaîtra du catalogue et des commandes futures, mais les commandes passées le conservent.
     Un administrateur pourra le restaurer depuis la corbeille.</p>
  <form method="post" action="<?= e(base_url('/products/' . (int) $product['id'] . '/delete')) ?>" data-once>
    <?= csrf_field() ?>
    <button class="btn btn-danger" type="submit">Oui, supprimer</button>
    <a class="btn btn-link" href="<?= e(base_url('/products/' . (int) $product['id'])) ?>">Annuler</a>
  </form>
</div></div>