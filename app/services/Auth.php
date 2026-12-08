<?php

class Auth
{
    // Rôles autorisés, du plus large au plus restreint
    public const EMPLOYEE = ['utilisateur', 'gestionnaire', 'admin'];
    public const MANAGER  = ['gestionnaire', 'admin'];
    public const ADMIN    = ['admin'];

    private static ?array $current = null;
    private static bool $loaded = false;

    // Utilisateur connecté (relu en base), ou null
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            try {
                $id = $_SESSION['user_id'] ?? null;
                if ($id !== null) {
                    self::$current = (new UserRepository(Flight::db()))->findById((int)$id);
                    if (self::$current === null) {
                        unset($_SESSION['user_id']);   // compte supprimé
                    }
                }
            } catch (Throwable $e) {
                self::$current = null;
            }
        }
        return self::$current;
    }

    public static function can(array $roles = self::EMPLOYEE): bool
    {
        $user = self::user();
        return $user !== null && in_array($user['role'], $roles, true);
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);       
        unset($_SESSION['csrf']);         
        $_SESSION['user_id'] = (int)$user['id'];
        self::$loaded = false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();                   
        self::$loaded = false;
        self::$current = null;
    }

    
    public static function guard(array $roles = self::EMPLOYEE): bool
    {
        $user = self::user();

        if ($user === null) {
            flash('warning', 'Veuillez vous connecter pour accéder à cette page.');
            Flight::redirect(base_url('/login'));
            return false;
        }
        if (!in_array($user['role'], $roles, true)) {
            render_error(403, "Vous n'avez pas le droit d'accéder à cette page.");
            return false;
        }
        return true;
    }
}