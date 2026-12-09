<?php

class OrderController
{
    private const PER_PAGE = 10;
    private const TAILLES = ['S', 'M', 'L', 'XL', 'XXL'];

    private static function orders(): OrderRepository
    {
        return new OrderRepository(Flight::db());
    }

    private static function isManager(array $user): bool
    {
        return in_array($user['role'], Auth::MANAGER, true);
    }

    private static function loadOrAbort(string $id): ?array
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return null;
        }
        $order = self::orders()->findById((int)$id);
        if ($order === null) {
            Flight::notFound();
            return null;
        }
        $user = Auth::user();
        if (!self::isManager($user) && (int)$order['user_id'] !== (int)$user['id']) {
            render_error(403, "Cette commande ne vous appartient pas.");
            return null;
        }
        return $order;
    }

    private static function allowedActions(array $order, array $user): array
    {
        $isManager = self::isManager($user);
        $isOwner = (int)$order['user_id'] === (int)$user['id'];
        $actions = [];
        foreach (OrderService::TRANSITIONS[$order['statut']] as $to) {
            if ($to === 'validated' && ($isManager || $isOwner)) $actions[] = $to;
            if (in_array($to, ['delivered', 'cancelled'], true) && $isManager) $actions[] = $to;
        }
        return $actions;
    }

    private static function renderShow(array $order, array $errors = [], array $values = []): void
    {
        $canEdit = $order['statut'] === 'draft';
        render_page('orders/show', 'Commande #' . $order['id'], [
            'order'    => $order,
            'lines'    => self::orders()->linesOf((int)$order['id']),
            'products' => $canEdit ? (new ProductRepository(Flight::db()))->availableForOrder() : [],
            'tailles'  => self::TAILLES,
            'canEdit'  => $canEdit,
            'actions'  => self::allowedActions($order, Auth::user()),
            'errors'   => $errors + ['product_id' => '', 'taille' => '', 'quantite' => ''],
            'values'   => $values + ['product_id' => '', 'taille' => '', 'quantite' => '1'],
        ]);
    }

        public static function index(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $user = Auth::user();
        $scope = self::isManager($user) ? null : (int)$user['id'];   // un employé ne voit que ses commandes

        $repo = self::orders();
        $statuses = $repo->statuses();
        $validCodes = array_column($statuses, 'code');

        $statut = query_str('statut', 20);
        $filters = [
            'q'      => query_str('q'),
            'statut' => in_array($statut, $validCodes, true) ? $statut : '',
            'from'   => query_date('from'),
            'to'     => query_date('to'),
        ];
        [$sort, $dir] = query_sort(OrderRepository::SORTS, 'id', 'desc');

        $total = $repo->countFiltered($scope, $filters);
        $totalPages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min(max(1, (int)(Flight::request()->query->page ?? 1)), $totalPages);
        $orders = $repo->searchPaginated($scope, $filters, $sort, $dir, self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        $hasFilters = implode('', $filters) !== '';

        render_page('orders/index', 'Commandes', compact(
            'orders', 'page', 'totalPages', 'total', 'filters', 'sort', 'dir', 'statuses', 'hasFilters'
        ));
    }

    public static function createForm(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        render_page('orders/create', 'Nouvelle commande', [
            'customers'   => (new CustomerRepository(Flight::db()))->listForSelect(),
            'customer_id' => (string)(Flight::request()->query->customer_id ?? ''),
            'error'       => '',
        ]);
    }

    public static function store(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $customers = new CustomerRepository(Flight::db());
        $cid = trim((string)(Flight::request()->data->customer_id ?? ''));

        if (!ctype_digit($cid) || $customers->findActiveById((int)$cid) === null) {
            render_page('orders/create', 'Nouvelle commande', [
                'customers' => $customers->listForSelect(), 'customer_id' => $cid,
                'error' => 'Choisissez un client valide.',
            ]);
            return;
        }

        $id = self::orders()->create((int)$cid, (int)Auth::user()['id']);
        flash('success', 'Commande créée en brouillon. Ajoutez maintenant des lignes.');
        Flight::redirect(base_url('/orders/' . $id));
    }

    public static function show(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $order = self::loadOrAbort($id);
        if ($order === null) return;

        self::renderShow($order);
    }

    public static function addLine(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $order = self::loadOrAbort($id);
        if ($order === null) return;

        if ($order['statut'] !== 'draft') {
            flash('danger', "Cette commande n'est plus modifiable.");
            Flight::redirect(base_url('/orders/' . (int)$id));
            return;
        }

        $d = Flight::request()->data->getData();
        $values = [
            'product_id' => trim((string)($d['product_id'] ?? '')),
            'taille'     => trim((string)($d['taille'] ?? '')),
            'quantite'   => trim((string)($d['quantite'] ?? '')),
        ];
        $errors = ['product_id' => '', 'taille' => '', 'quantite' => ''];

        $products = new ProductRepository(Flight::db());
        $product = null;

        if (!ctype_digit($values['product_id'])
            || ($product = $products->findActiveById((int)$values['product_id'])) === null) {
            $errors['product_id'] = 'Choisissez un produit valide.';
        }
        if (!in_array($values['taille'], self::TAILLES, true)) {
            $errors['taille'] = 'Choisissez une taille.';
        }
        if (!ctype_digit($values['quantite']) || (int)$values['quantite'] < 1 || (int)$values['quantite'] > 50) {
            $errors['quantite'] = 'La quantité doit être un entier entre 1 et 50.';
        } elseif ($product !== null) {
            $existing = self::orders()->findLineByProductSize((int)$id, (int)$product['id'], $values['taille']);
            $already = $existing ? (int)$existing['quantite'] : 0;
            if ($already + (int)$values['quantite'] > (int)$product['stock']) {
                $errors['quantite'] = 'Stock insuffisant : ' . (int)$product['stock'] . ' disponible(s).';
            }
        }

        if (count(array_filter($errors)) > 0) {
            self::renderShow($order, $errors, $values);
            return;
        }

        (new OrderService(Flight::db()))->addLine((int)$id, $product, $values['taille'], (int)$values['quantite']);
        flash('success', 'La ligne a été ajoutée. Le total est mis à jour.');
        Flight::redirect(base_url('/orders/' . (int)$id));
    }

    public static function removeLine(string $id, string $lineId): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $order = self::loadOrAbort($id);
        if ($order === null) return;

        if ($order['statut'] !== 'draft') {
            flash('danger', "Cette commande n'est plus modifiable.");
            Flight::redirect(base_url('/orders/' . (int)$id));
            return;
        }

        if (!ctype_digit($lineId) || self::orders()->findLine((int)$id, (int)$lineId) === null) {
            Flight::notFound();
            return;
        }

        (new OrderService(Flight::db()))->removeLine((int)$id, (int)$lineId);
        flash('success', 'La ligne a été supprimée. Le total est mis à jour.');
        Flight::redirect(base_url('/orders/' . (int)$id));
    }

    public static function status(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $order = self::loadOrAbort($id);
        if ($order === null) return;

        $to = (string)(Flight::request()->data->to ?? '');
        if (!in_array($to, self::allowedActions($order, Auth::user()), true)) {
            render_error(403, "Vous n'avez pas le droit d'effectuer cette action sur cette commande.");
            return;
        }

        $error = (new OrderService(Flight::db()))->changeStatus($order, $to);
        if ($error !== null) {
            flash('danger', $error);
        } else {
            $messages = [
                'validated' => 'Commande validée : le stock a été mis à jour.',
                'delivered' => 'Commande marquée comme livrée.',
                'cancelled' => 'Commande annulée.',
            ];
            flash('success', $messages[$to]);
        }
        Flight::redirect(base_url('/orders/' . (int)$id));
    }
}