<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Connexion</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card">
      <div class="card-header text-center"><h1 class="h4 mb-0">Connexion</h1></div>
      <div class="card-body">

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger" role="alert"><strong>Erreur :</strong> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(base_url('/login')) ?>" novalidate data-once>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="username"
                   value="<?= e($email ?? '') ?>" required autofocus>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" name="password" type="password" class="form-control"
                   autocomplete="current-password" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Se connecter</button>
        </form>

        <p class="mt-3 mb-0 text-center">
          Pas encore de compte ? <a href="<?= e(base_url('/register')) ?>">S'inscrire</a>
        </p>
      </div>
    </div>
  </div>
</div>