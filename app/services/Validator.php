<?php
class Validator {

  public static function normalizeTelephone($tel) {
    return preg_replace('/\s+/', '', trim((string)$tel));
  }


  public static function name(string $value, string $label): string {
    $len = mb_strlen($value);
    return ($len < 2 || $len > 100) ? $label . ' doit contenir entre 2 et 100 caractères.' : '';
  }

  public static function email(string $value, bool $required): string {
    if ($value === '') return $required ? "L'e-mail est obligatoire." : '';
    if (mb_strlen($value) > 150) return "L'e-mail est trop long (150 caractères maximum).";
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) return "L'e-mail n'est pas valide (ex. nom@domaine.com).";
    return '';
  }

  public static function telephone($raw): array {
    $tel = self::normalizeTelephone($raw);
    if ($tel === '') return [$tel, 'Le téléphone est obligatoire.'];
    if (!preg_match('/^\+?[0-9]{8,15}$/', $tel)) {
      return [$tel, 'Téléphone invalide : 8 à 15 chiffres, « + » autorisé au début (ex. 034 12 345 67).'];
    }
    return [$tel, ''];
  }


  public static function validateRegister(array $input, ?UserRepository $repo = null): array {
    $errors = [
      'nom' => '', 'prenom' => '', 'email' => '',
      'password' => '', 'confirm_password' => '', 'telephone' => ''
    ];

    $values = [
      'nom' => trim((string)($input['nom'] ?? '')),
      'prenom' => trim((string)($input['prenom'] ?? '')),
      'email' => trim((string)($input['email'] ?? '')),
      'telephone' => '',
    ];

    $password = (string)($input['password'] ?? '');
    $confirm  = (string)($input['confirm_password'] ?? '');

    $errors['nom'] = self::name($values['nom'], 'Le nom');
    $errors['prenom'] = self::name($values['prenom'], 'Le prénom');
    $errors['email'] = self::email($values['email'], true);

    if (strlen($password) < 8) {
      $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif (strlen($password) > 72) {
      $errors['password'] = "Le mot de passe ne doit pas dépasser 72 caractères.";
    }

    if (strlen($confirm) < 8) {
      $errors['confirm_password'] = "Veuillez confirmer le mot de passe (min 8 caractères).";
    } elseif ($password !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
      if ($errors['password'] === '') $errors['password'] = "Vérifiez le mot de passe et sa confirmation.";
    }

    [$values['telephone'], $errors['telephone']] = self::telephone($input['telephone'] ?? '');

    if ($repo && $errors['email'] === '' && $repo->emailExists($values['email'])) {
      $errors['email'] = "Cet email est déjà utilisé.";
    }

    $ok = true;
    foreach ($errors as $m) { if ($m !== '') { $ok = false; break; } }

    return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
  }

  // ---------- Étape 7 : profil ----------

  // Seuls nom, prénom, e-mail, téléphone sont lus. Un éventuel « role » dans $input est ignoré.
  public static function validateProfile(array $input, UserRepository $repo, int $userId): array {
    $errors = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
    $values = [
      'nom'    => trim((string)($input['nom'] ?? '')),
      'prenom' => trim((string)($input['prenom'] ?? '')),
      'email'  => trim((string)($input['email'] ?? '')),
      'telephone' => '',
    ];

    $errors['nom']    = self::name($values['nom'], 'Le nom');
    $errors['prenom'] = self::name($values['prenom'], 'Le prénom');
    $errors['email']  = self::email($values['email'], true);
    [$values['telephone'], $errors['telephone']] = self::telephone($input['telephone'] ?? '');

    if ($errors['email'] === '' && $repo->emailTakenByOther($values['email'], $userId)) {
      $errors['email'] = "Cet e-mail est déjà utilisé par un autre compte.";
    }

    return ['ok' => implode('', $errors) === '', 'errors' => $errors, 'values' => $values];
  }

  // Changement de mot de passe : ancien obligatoire, nouveau 8 à 72 caractères, confirmation identique
  public static function validatePassword(array $input, ?string $currentHash): array {
    $errors = ['current_password' => '', 'new_password' => '', 'confirm_password' => ''];
    $current = (string)($input['current_password'] ?? '');
    $new     = (string)($input['new_password'] ?? '');
    $confirm = (string)($input['confirm_password'] ?? '');

    if ($current === '') {
      $errors['current_password'] = "Saisissez votre mot de passe actuel.";
    } elseif ($currentHash === null || !password_verify($current, $currentHash)) {
      $errors['current_password'] = "Le mot de passe actuel est incorrect.";
    }

    if (strlen($new) < 8) {
      $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
    } elseif (strlen($new) > 72) {
      $errors['new_password'] = "Le mot de passe ne doit pas dépasser 72 caractères.";
    } elseif ($current !== '' && $new === $current) {
      $errors['new_password'] = "Le nouveau mot de passe doit être différent de l'ancien.";
    }

    if ($confirm === '') {
      $errors['confirm_password'] = "Veuillez confirmer le nouveau mot de passe.";
    } elseif ($new !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
    }

    return ['ok' => implode('', $errors) === '', 'errors' => $errors];
  }
}