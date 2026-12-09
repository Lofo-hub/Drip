<?php
class AuthController {

  private const MAX_ATTEMPTS = 5;
  private const DUMMY_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

  private static function emptyRegister(): array {
    return [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
    ];
  }


  public static function showLogin() {
    if (Auth::user() !== null) { Flight::redirect(base_url('/customers')); return; }
    render_page('auth/login', 'Connexion', ['email' => '', 'error' => '']);
  }

  public static function postLogin() {
    if (!csrf_check()) { render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.'); return; }

    $data     = Flight::request()->data;
    $email    = trim((string)$data->email);
    $password = (string)$data->password;
    $ip       = $_SERVER['REMOTE_ADDR'] ?? '';
    $repo     = new UserRepository(Flight::db());

    if ($repo->countRecentFailures($email, $ip) >= self::MAX_ATTEMPTS) {
      http_response_code(429);
      render_page('auth/login', 'Connexion', [
        'email' => $email,
        'error' => 'Trop de tentatives. Réessayez dans 10 minutes.',
      ]);
      return;
    }

    $user = $repo->findByEmail($email);
    $hash = $user['password_hash'] ?? self::DUMMY_HASH;
    $ok   = password_verify($password, $hash) && $user !== null;

    if (!$ok) {
      $repo->recordFailure($email, $ip);
      render_page('auth/login', 'Connexion', [
        'email' => $email,
        'error' => 'E-mail ou mot de passe incorrect.',   // message neutre
      ]);
      return;
    }

    $repo->clearFailures($email, $ip);
    Auth::login($user);
    flash('success', 'Bienvenue, ' . $user['prenom'] . ' !');
    Flight::redirect(base_url('/products'));
  }

  public static function logout() {
    if (!csrf_check()) { render_error(403, 'Formulaire expiré ou invalide.'); return; }
    Auth::logout();
    flash('success', 'Vous êtes déconnecté.');
    Flight::redirect(base_url('/login'));
  }

  // ---------- Inscription ----------

  public static function showRegister() {
    if (Auth::user() !== null) { Flight::redirect(base_url('/customers')); return; }
    render_page('auth/register', 'Inscription', self::emptyRegister());
  }

  public static function validateRegisterAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    if (!csrf_check()) { render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.'); return; }

    $repo = new UserRepository(Flight::db());
    $svc  = new UserService($repo);
    $req  = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {
      $svc->register($res['values'], (string)$input['password']);
      flash('success', 'Compte créé. Vous pouvez maintenant vous connecter.');
      Flight::redirect(base_url(in_array($user['role'], Auth::MANAGER, true) ? '/dashboard' : '/customers'));
      return;
    }

    render_page('auth/register', 'Inscription', ['values' => $res['values'], 'errors' => $res['errors']]);
  }
}
