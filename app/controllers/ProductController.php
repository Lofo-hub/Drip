<?php

class ProductController
{
    private const PER_PAGE = 10;

    private static function repo(): ProductRepository
    {
        return new ProductRepository(Flight::db());
    }

    private static function emptyErrors(): array
    {
        return ['nom' => '', 'equipe' => '', 'saison' => '', 'category_id' => '', 'prix' => '', 'stock' => '', 'image' => ''];
    }

    private static function emptyValues(): array
    {
        return ['nom' => '', 'equipe' => '', 'saison' => '', 'category_id' => '', 'prix' => '', 'stock' => '0'];
    }

    private static function findOr404(string $id): ?array
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return null;
        }
        $product = self::repo()->findActiveById((int)$id);
        if ($product === null) {
            Flight::notFound();
            return null;
        }
        return $product;
    }

    private static function validateProduct(array $input, ProductRepository $repo): array
    {
        $values = [
            'nom'         => trim((string)($input['nom'] ?? '')),
            'equipe'      => trim((string)($input['equipe'] ?? '')),
            'saison'      => trim((string)($input['saison'] ?? '')),
            'category_id' => trim((string)($input['category_id'] ?? '')),
            'prix'        => str_replace(' ', '', trim((string)($input['prix'] ?? ''))),
            'stock'       => trim((string)($input['stock'] ?? '')),
        ];
        $errors = self::emptyErrors();

        if ($values['nom'] === '' || mb_strlen($values['nom']) > 150) {
            $errors['nom'] = 'Le nom est obligatoire (150 caractères maximum).';
        }

        if ($values['equipe'] === '' || mb_strlen($values['equipe']) > 100) {
            $errors['equipe'] = "L'équipe est obligatoire (100 caractères maximum).";
        }

        // Saison au format 2026/2027 : deux années consécutives
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $values['saison'], $m) || (int)$m[2] !== (int)$m[1] + 1) {
            $errors['saison'] = 'Saison invalide (format attendu : 2026/2027).';
        }

        if (!ctype_digit($values['category_id']) || !$repo->categoryExists((int)$values['category_id'])) {
            $errors['category_id'] = 'Choisissez une catégorie valide.';
        }

        // Prix en Ariary : entier, sans décimales
        if (!ctype_digit($values['prix']) || (int)$values['prix'] < 1 || (int)$values['prix'] > 10000000) {
            $errors['prix'] = 'Le prix doit être un nombre entier d\'Ariary entre 1 et 10 000 000.';
        }

        if (!ctype_digit($values['stock']) || (int)$values['stock'] > 100000) {
            $errors['stock'] = 'Le stock doit être un entier entre 0 et 100 000.';
        }

        return ['ok' => count(array_filter($errors)) === 0, 'values' => $values, 'errors' => $errors];
    }

    // ---------- Lecture : tous les employés ----------

        public static function index(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $repo = self::repo();

        // 1) Lecture et nettoyage des paramètres de l'URL
        $filters = [
            'q'        => query_str('q'),
            'category' => ctype_digit(query_str('category', 10)) ? query_str('category', 10) : '',
            'stock'    => in_array(query_str('stock', 10), ['dispo', 'rupture'], true) ? query_str('stock', 10) : '',
            'saison'   => query_str('saison', 9),
        ];
        [$sort, $dir] = query_sort(ProductRepository::SORTS, 'id', 'desc');

        // 2) Comptage puis page demandée (tri et filtres appliqués en SQL, sur toutes les données)
        $total = $repo->countFiltered($filters);
        $totalPages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min(max(1, (int)(Flight::request()->query->page ?? 1)), $totalPages);
        $products = $repo->searchPaginated($filters, $sort, $dir, self::PER_PAGE, ($page - 1) * self::PER_PAGE);

        $categories = $repo->categories();
        $saisons = $repo->saisons();
        $hasFilters = implode('', $filters) !== '';

        render_page('products/index', 'Produits', compact(
            'products', 'page', 'totalPages', 'total', 'filters', 'sort', 'dir', 'categories', 'saisons', 'hasFilters'
        ));
    }

    public static function show(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $product = self::findOr404($id);
        if ($product === null) return;

        render_page('products/show', $product['nom'] . ' — ' . $product['equipe'], ['product' => $product]);
    }

    // ---------- Écriture : gestionnaire et administrateur ----------

    public static function createForm(): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        render_page('products/form', 'Nouveau produit', [
            'mode' => 'create', 'product' => null,
            'values' => self::emptyValues(), 'errors' => self::emptyErrors(),
            'categories' => self::repo()->categories(),
        ]);
    }

    public static function store(): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

                $repo = self::repo();
        $res = self::validateProduct(Flight::request()->data->getData(), $repo);

        $img = ImageUploader::check($_FILES['image'] ?? null);
        if ($img['error'] !== '') {
            $res['ok'] = false;
            $res['errors']['image'] = $img['error'];
        }

        if (!$res['ok']) {
            render_page('products/form', 'Nouveau produit', [
                'mode' => 'create', 'product' => null,
                'values' => $res['values'], 'errors' => $res['errors'],
                'categories' => $repo->categories(),
            ]);
            return;
        }

        $newId = $repo->create($res['values']);
        if ($img['status'] === 'ok') {
            $repo->setImage($newId, ImageUploader::save($img));
        }
        flash('success', 'Le produit a été créé.');
        Flight::redirect(base_url('/products/' . $newId));
    }

    public static function editForm(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        $product = self::findOr404($id);
        if ($product === null) return;

        render_page('products/form', 'Modifier un produit', [
            'mode' => 'edit', 'product' => $product,
            'values' => [
                'nom' => $product['nom'], 'equipe' => $product['equipe'], 'saison' => $product['saison'],
                'category_id' => (string)$product['category_id'],
                'prix' => (string)(int)$product['prix'], 'stock' => (string)$product['stock'],
            ],
            'errors' => self::emptyErrors(),
            'categories' => self::repo()->categories(),
        ]);
    }

    public static function update(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $product = self::findOr404($id);
        if ($product === null) return;

                $repo = self::repo();
        $res = self::validateProduct(Flight::request()->data->getData(), $repo);

        $img = ImageUploader::check($_FILES['image'] ?? null);
        if ($img['error'] !== '') {
            $res['ok'] = false;
            $res['errors']['image'] = $img['error'];
        }

        if (!$res['ok']) {
            render_page('products/form', 'Modifier un produit', [
                'mode' => 'edit', 'product' => $product,
                'values' => $res['values'], 'errors' => $res['errors'],
                'categories' => $repo->categories(),
            ]);
            return;
        }

        $repo->update((int)$id, $res['values']);

        if ($img['status'] === 'ok') {
            $newName = ImageUploader::save($img);
            $repo->setImage((int)$id, $newName);
            ImageUploader::delete($product['image'] ?? null);   // supprime l'ancienne image
        } elseif (!empty(Flight::request()->data->remove_image)) {
            $repo->setImage((int)$id, null);
            ImageUploader::delete($product['image'] ?? null);
        }

        flash('success', 'Le produit a été modifié.');
        Flight::redirect(base_url('/products/' . (int)$id));
    }

    public static function deleteConfirm(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        $product = self::findOr404($id);
        if ($product === null) return;

        render_page('products/delete', 'Supprimer un produit', ['product' => $product]);
    }

    public static function destroy(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $product = self::findOr404($id);
        if ($product === null) return;

        // On remplit deleted_at : la ligne reste en base (historique des commandes intact)
        self::repo()->softDelete((int)$id);
        flash('success', 'Le produit a été déplacé dans la corbeille.');
        Flight::redirect(base_url('/products'));
    }
}