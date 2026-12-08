<?php

class CustomerController
{
    private static function repo(): CustomerRepository
    {
        return new CustomerRepository(Flight::db());
    }

    private static function validateCustomer(array $input, CustomerRepository $repo, ?int $ignoreId = null): array
    {
        $values = [
            'nom' => trim((string)($input['nom'] ?? '')),
            'prenom' => trim((string)($input['prenom'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
            'telephone' => trim((string)($input['telephone'] ?? '')),
            'adresse' => trim((string)($input['adresse'] ?? '')),
        ];

        $errors = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'telephone' => '',
            'adresse' => '',
        ];

        if ($values['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($values['nom']) > 100) {
            $errors['nom'] = '100 caractères maximum.';
        }

        if ($values['prenom'] === '') {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($values['prenom']) > 100) {
            $errors['prenom'] = '100 caractères maximum.';
        }

        if ($values['email'] !== '') {
            if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Adresse e-mail invalide.';
            } elseif ($repo->emailExists($values['email'], $ignoreId)) {
                $errors['email'] = 'Cet e-mail est déjà utilisé.';
            }
        }

        if ($values['telephone'] === '') {
            $errors['telephone'] = 'Le téléphone est obligatoire.';
        } elseif (mb_strlen($values['telephone']) > 20) {
            $errors['telephone'] = '20 caractères maximum.';
        }

        if (mb_strlen($values['adresse']) > 255) {
            $errors['adresse'] = '255 caractères maximum.';
        }

        $ok = count(array_filter($errors)) === 0;
        return ['ok' => $ok, 'values' => $values, 'errors' => $errors];
    }

    public static function index(): void
    {
        $req = Flight::request();
        $q = trim((string)($req->query->q ?? ''));
        $sort = (string)($req->query->sort ?? 'id');
        $dir = (string)($req->query->dir ?? 'DESC');
        $page = max(1, (int)($req->query->page ?? 1));
        $perPage = 10;

        $repo = self::repo();
        $total = $repo->countActive($q);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $customers = $repo->paginateActive($perPage, $offset, $q, $sort, $dir);

        Flight::render('customers/index', [
            'customers' => $customers,
            'q' => $q,
            'sort' => $sort,
            'dir' => $dir,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public static function show(string $id): void
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return;
        }
        $repo = self::repo();
        $customer = $repo->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return;
        }

        $orders = $repo->getOrdersByCustomer((int)$id);
        Flight::render('customers/show', [
            'customer' => $customer,
            'orders' => $orders,
        ]);
    }

    public static function createForm(): void
    {
        Flight::render('customers/form', [
            'mode' => 'create',
            'customer' => null,
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
        ]);
    }

    public static function store(): void
    {
        $repo = self::repo();
        $data = (array)Flight::request()->data;
        $res = self::validateCustomer($data, $repo);

        if (!$res['ok']) {
            Flight::render('customers/form', [
                'mode' => 'create',
                'customer' => null,
                'values' => $res['values'],
                'errors' => $res['errors'],
            ]);
            return;
        }

        $newId = $repo->create($res['values']);
        Flight::redirect(BASE_URL . '/customers/' . $newId);
    }

    public static function editForm(string $id): void
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return;
        }
        $repo = self::repo();
        $customer = $repo->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return;
        }

        Flight::render('customers/form', [
            'mode' => 'edit',
            'customer' => $customer,
            'values' => [
                'nom' => $customer['nom'],
                'prenom' => $customer['prenom'],
                'email' => (string)($customer['email'] ?? ''),
                'telephone' => $customer['telephone'],
                'adresse' => (string)($customer['adresse'] ?? ''),
            ],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
        ]);
    }

    public static function update(string $id): void
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return;
        }
        $repo = self::repo();
        $customer = $repo->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return;
        }

        $data = (array)Flight::request()->data;
        $res = self::validateCustomer($data, $repo, (int)$id);

        if (!$res['ok']) {
            Flight::render('customers/form', [
                'mode' => 'edit',
                'customer' => $customer,
                'values' => $res['values'],
                'errors' => $res['errors'],
            ]);
            return;
        }

        $repo->update((int)$id, $res['values']);
        Flight::redirect(BASE_URL . '/customers/' . (int)$id);
    }

    public static function deleteConfirm(string $id): void
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return;
        }
        $repo = self::repo();
        $customer = $repo->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return;
        }

        Flight::render('customers/delete', [
            'customer' => $customer,
            'hasOrders' => $repo->hasOrders((int)$id),
        ]);
    }

    public static function destroy(string $id): void
    {
        if (!ctype_digit($id)) {
            Flight::notFound();
            return;
        }
        $repo = self::repo();
        $customer = $repo->findActiveById((int)$id);
        if ($customer === null) {
            Flight::notFound();
            return;
        }

        $repo->softDelete((int)$id);
        Flight::redirect(BASE_URL . '/customers');
    }
}