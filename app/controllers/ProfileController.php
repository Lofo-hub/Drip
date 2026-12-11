<?php

class ProfileController
{
    private const MAX_ATTEMPTS = 5;

    private static function repo(): UserRepository
    {
        return new UserRepository(Flight::db());
    }

    private static function emptyErrors(): array
    {
        return ['profile' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
                'password' => ['current_password' => '', 'new_password' => '', 'confirm_password' => '']];
    }

    private static function show(array $user, array $values, array $profileErrors, array $passwordErrors): void
    {
        render_page('profile/index', 'Mon profil', [
            'user'           => $user,
            'values'         => $values,
            'profileErrors'  => $profileErrors,
            'passwordErrors' => $passwordErrors,
        ]);
    }

    public static function index(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $user = Auth::user();
        $e = self::emptyErrors();
        self::show($user, [
            'nom' => $user['nom'], 'prenom' => $user['prenom'],
            'email' => $user['email'], 'telephone' => $user['telephone'],
        ], $e['profile'], $e['password']);
    }

    public static function update(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;
        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $user = Auth::user();
        $data = Flight::request()->data;

        // Liste blanche : on ne lit QUE ces 4 champs. « role », « id »… envoyés dans la requête sont ignorés.
        $input = [
            'nom' => $data->nom, 'prenom' => $data->prenom,
            'email' => $data->email, 'telephone' => $data->telephone,
        ];

        $repo = self::repo();
        $res = Validator::validateProfile($input, $repo, (int)$user['id']);

        if ($res['ok']) {
            try {
                $repo->updateProfile((int)$user['id'], $res['values']);
                flash('success', 'Votre profil a été mis à jour.');
                Flight::redirect(base_url('/profile'));
                return;
            } catch (PDOException $ex) {
                $res['errors']['email'] = 'Cet e-mail est déjà utilisé par un autre compte.';   // course entre deux requêtes
            }
        }

        $e = self::emptyErrors();
        self::show($user, $res['values'], $res['errors'], $e['password']);
    }

    public static function password(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;
        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $user = Auth::user();
        $repo = self::repo();
        $data = Flight::request()->data;
        $e = self::emptyErrors();
        $values = [
            'nom' => $user['nom'], 'prenom' => $user['prenom'],
            'email' => $user['email'], 'telephone' => $user['telephone'],
        ];

        // Anti force brute sur l'ancien mot de passe (même mécanisme que la connexion)
        $key = 'pwd:' . (int)$user['id'];
        $ip  = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($repo->countRecentFailures($key, $ip) >= self::MAX_ATTEMPTS) {
            http_response_code(429);
            $e['password']['current_password'] = 'Trop de tentatives. Réessayez dans 10 minutes.';
            self::show($user, $values, $e['profile'], $e['password']);
            return;
        }

        $input = [
            'current_password' => $data->current_password,
            'new_password'     => $data->new_password,
            'confirm_password' => $data->confirm_password,
        ];
        $res = Validator::validatePassword($input, $repo->findPasswordHash((int)$user['id']));

        if ($res['ok']) {
            $repo->updatePassword((int)$user['id'], password_hash((string)$input['new_password'], PASSWORD_DEFAULT));
            $repo->clearFailures($key, $ip);
            session_regenerate_id(true);    // nouvel identifiant de session après un changement sensible
            flash('success', 'Votre mot de passe a été modifié.');
            Flight::redirect(base_url('/profile'));
            return;
        }

        if ($res['errors']['current_password'] === 'Le mot de passe actuel est incorrect.') {
            $repo->recordFailure($key, $ip);
        }
        self::show($user, $values, $e['profile'], $res['errors']);   // les mots de passe ne sont jamais réaffichés
    }
}