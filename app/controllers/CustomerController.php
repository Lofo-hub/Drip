<?php
class CustomerController
{
    private const PER_PAGE = 10;

    private static function repo(): CustomerRepository
    {
        return new CustomerRepository(Flight::db());
    }

    private static function emptyErrors(): array
    {
        return ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''];
    }

    // Retourne le client, ou affiche un 404 et retourne null
    private static function findOr404(string $id): ?array
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return null;
        }
        $customer = self::repo()->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return null;
        }
        return $customer;
    }
    private static function validateCustomer(array $input, CustomerRepository $repo, ?int $ignoreId = null): array
    {
        $values = [
            'nom' => trim((string)($input['nom'] ?? '')),
            'prenom' => trim((string)($input['prenom'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
            'telephone' => '',
            'adresse' => trim((string)($input['adresse'] ?? '')),
        ];
        $errors = self::emptyErrors();

        $errors['nom'] = Validator::name($values['nom'], 'Le nom');
        $errors['prenom'] = Validator::name($values['prenom'], 'Le prénom');

        $errors['email'] = Validator::email($values['email'], false);
        if ($errors['email'] === '' && $values['email'] !== '' && $repo->emailExists($values['email'], $ignoreId)) {
            $errors['email'] = 'Cet e-mail est déjà utilisé.';
        }

        [$values['telephone'], $errors['telephone']] = Validator::telephone($input['telephone'] ?? '');

        if (mb_strlen($values['adresse']) > 255) {
            $errors['adresse'] = "L'adresse est trop longue (255 caractères maximum).";
        }

        return ['ok' => count(array_filter($errors)) === 0, 'values' => $values, 'errors' => $errors];
    }

        public static function index(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $filters = ['q' => query_str('q'), 'from' => query_date('from'), 'to' => query_date('to')];
        [$sort, $dir] = query_sort(CustomerRepository::SORTS, 'id', 'desc');

        $repo = self::repo();
        $total = $repo->countActive($filters);
        $totalPages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min(max(1, (int)(Flight::request()->query->page ?? 1)), $totalPages);

        $customers = $repo->paginateActive(self::PER_PAGE, ($page - 1) * self::PER_PAGE, $filters, $sort, $dir);
        $hasFilters = implode('', $filters) !== '';

        render_page('customers/index', 'Clients', compact('customers', 'filters', 'sort', 'dir', 'page', 'totalPages', 'total', 'hasFilters'));
    }

    public static function show(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $customer = self::findOr404($id);
        if ($customer === null) return;

        render_page('customers/show', 'Client #' . $customer['id'], [
            'customer' => $customer,
            'orders' => self::repo()->getOrdersByCustomer((int)$id),
        ]);
    }

    public static function createForm(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        render_page('customers/form', 'Nouveau client', [
            'mode' => 'create',
            'customer' => null,
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
            'errors' => self::emptyErrors(),
        ]);
    }

    public static function store(): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $repo = self::repo();
        $res = self::validateCustomer(Flight::request()->data->getData(), $repo);

        if (!$res['ok']) {
            render_page('customers/form', 'Nouveau client', [
                'mode' => 'create',
                'customer' => null,
                'values' => $res['values'],
                'errors' => $res['errors'],
            ]);
            return;
        }

        $newId = $repo->create($res['values']);
        flash('success', 'Le client a été créé.');
        Flight::redirect(base_url('/customers/' . $newId));   // évite le double envoi au rafraîchissement
    }

    public static function editForm(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        $customer = self::findOr404($id);
        if ($customer === null) return;

        render_page('customers/form', 'Modifier un client', [
            'mode' => 'edit',
            'customer' => $customer,
            'values' => [
                'nom' => $customer['nom'],
                'prenom' => $customer['prenom'],
                'email' => (string)($customer['email'] ?? ''),
                'telephone' => $customer['telephone'],
                'adresse' => (string)($customer['adresse'] ?? ''),
            ],
            'errors' => self::emptyErrors(),
        ]);
    }

    public static function update(string $id): void
    {
        if (!Auth::guard(Auth::EMPLOYEE)) return;

        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $customer = self::findOr404($id);
        if ($customer === null) return;

        $repo = self::repo();
        $res = self::validateCustomer(Flight::request()->data->getData(), $repo, (int)$id);

        if (!$res['ok']) {
            render_page('customers/form', 'Modifier un client', [
                'mode' => 'edit',
                'customer' => $customer,
                'values' => $res['values'],
                'errors' => $res['errors'],
            ]);
            return;
        }

        $repo->update((int)$id, $res['values']);
        flash('success', 'Le client a été modifié.');
        Flight::redirect(base_url('/customers/' . (int)$id));
    }

    public static function deleteConfirm(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        $customer = self::findOr404($id);
        if ($customer === null) return;

        render_page('customers/delete', 'Supprimer un client', [
            'customer' => $customer,
            'blocked' => self::repo()->hasActiveOrders((int)$id),
        ]);
    }

    public static function destroy(string $id): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;
        
        if (!csrf_check()) {
            render_error(403, 'Formulaire expiré ou invalide. Veuillez réessayer.');
            return;
        }

        $customer = self::findOr404($id);
        if ($customer === null) return;

        $repo = self::repo();
        if ($repo->hasActiveOrders((int)$id)) {
            flash('danger', 'Suppression impossible : ce client a des commandes en cours.');
            Flight::redirect(base_url('/customers/' . (int)$id));
            return;
        }

        $repo->softDelete((int)$id);
        flash('success', 'Le client a été supprimé.');
        Flight::redirect(base_url('/customers'));
    }
}