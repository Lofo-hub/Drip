<nav aria-label="Fil d'Ariane">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(base_url('/')) ?>">Accueil</a></li>
    <li class="breadcrumb-item active">Inscription</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header text-center"><h1 class="h4 mb-0">Inscription</h1></div>
      <div class="card-body">

        <form id="registerForm" method="post" action="<?= e(base_url('/register')) ?>" novalidate data-validate-url="<?= e(base_url('/api/validate/register')) ?>">
          <?= csrf_field() ?>
          <div id="formStatus" class="alert d-none"></div>

          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input id="nom" name="nom" class="form-control <?= cls_invalid($errors,'nom') ?>" value="<?= e($values['nom'] ?? '') ?>">
            <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
          </div>

          <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input id="prenom" name="prenom" class="form-control <?= cls_invalid($errors,'prenom') ?>" value="<?= e($values['prenom'] ?? '') ?>">
            <div class="invalid-feedback" id="prenomError"><?= e($errors['prenom'] ?? '') ?></div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" name="email" class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>">
            <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                   class="form-control <?= cls_invalid($errors,'password') ?>">
            <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
          </div>

          <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirmation</label>
            <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password"
                   class="form-control <?= cls_invalid($errors,'confirm_password') ?>">
            <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
          </div>

          <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input id="telephone" name="telephone" class="form-control <?= cls_invalid($errors,'telephone') ?>" value="<?= e($values['telephone'] ?? '') ?>">
            <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
          </div>

          <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
        </form>

        <p class="mt-3 mb-0 text-center">
          Déjà un compte ? <a href="<?= e(base_url('/login')) ?>">Se connecter</a>
        </p>

        <script src="<?= e(base_url('/js/validation-ajax.js')) ?>" defer></script>
      </div>
    </div>
  </div>
</div>