<?php

// Corbeille : suppression logique -> restauration ou suppression définitive (administrateur seulement)
class TrashController
{
    private static function customers(): CustomerRepository
    {
        return new CustomerRepository(Flight::db());
    }

    private static function products(): ProductRepository
    {
        return new ProductRepository(Flight::db());
    }

    // Garde commune : administrateur + jeton CSRF
    private static function guardPost(): bool
    {
        if (!Auth::guard(Auth::ADMIN)) return false;
        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return false;
        }
        return true;
    }

    public static function index(): void
    {
        if (!Auth::guard(Auth::ADMIN)) return;

        render_page('trash/index', 'Corbeille', [
            'customers' => self::customers()->listDeleted(),
            'products'  => self::products()->listDeleted(),
        ]);
    }

    public static function restoreCustomer(string $id): void
    {
        if (!self::guardPost()) return;
        $ok = ctype_digit($id) && self::customers()->restore((int)$id);
        flash($ok ? 'success' : 'danger', $ok ? 'Le client a été restauré.' : 'Client introuvable dans la corbeille.');
        Flight::redirect(base_url('/trash'));
    }

    public static function purgeCustomer(string $id): void
    {
        if (!self::guardPost()) return;
        $repo = self::customers();

        if (!ctype_digit($id) || $repo->findDeletedById((int)$id) === null) {
            flash('danger', 'Client introuvable dans la corbeille.');
        } elseif ($repo->hasOrders((int)$id)) {
            // Règle : un client ayant des commandes ne peut pas être effacé (historique comptable)
            flash('danger', 'Suppression définitive impossible : ce client a des commandes. Il reste dans la corbeille.');
        } else {
            $repo->purge((int)$id);
            flash('success', 'Le client a été supprimé définitivement.');
        }
        Flight::redirect(base_url('/trash'));
    }

    public static function restoreProduct(string $id): void
    {
        if (!self::guardPost()) return;
        $ok = ctype_digit($id) && self::products()->restore((int)$id);
        flash($ok ? 'success' : 'danger', $ok ? 'Le produit a été restauré.' : 'Produit introuvable dans la corbeille.');
        Flight::redirect(base_url('/trash'));
    }

    public static function purgeProduct(string $id): void
    {
        if (!self::guardPost()) return;
        $repo = self::products();
        $product = ctype_digit($id) ? $repo->findDeletedById((int)$id) : null;

        if ($product === null) {
            flash('danger', 'Produit introuvable dans la corbeille.');
        } elseif ($repo->isUsedInOrders((int)$id)) {
            // Règle : un produit présent dans une commande ne peut pas être effacé
            flash('danger', 'Suppression définitive impossible : ce produit figure dans des commandes. Il reste dans la corbeille.');
        } else {
            $repo->purge((int)$id);
            ImageUploader::delete($product['image'] ?? null);   // on supprime aussi le fichier image
            flash('success', 'Le produit a été supprimé définitivement.');
        }
        Flight::redirect(base_url('/trash'));
    }
}