<?php

class CustomerRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function countActive(string $q = ''): int
    {
        if ($q !== '') {
            $sql = "SELECT COUNT(*) FROM customers
                    WHERE deleted_at IS NULL
                      AND (nom LIKE :q OR prenom LIKE :q OR email LIKE :q OR telephone LIKE :q)";
            $st = $this->pdo->prepare($sql);
            $st->execute([':q' => '%' . $q . '%']);
            return (int)$st->fetchColumn();
        }

        return (int)$this->pdo->query("SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL")->fetchColumn();
    }

    public function paginateActive(int $limit, int $offset, string $q = '', string $sort = 'id', string $dir = 'DESC'): array
    {
        $allowedSort = [
            'id' => 'id',
            'nom' => 'nom',
            'prenom' => 'prenom',
            'telephone' => 'telephone',
            'created_at' => 'created_at',
        ];
        $col = $allowedSort[$sort] ?? 'id';
        $orderDir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';

        if ($q !== '') {
            $sql = "SELECT id, nom, prenom, email, telephone, adresse, created_at
                    FROM customers
                    WHERE deleted_at IS NULL
                      AND (nom LIKE :q OR prenom LIKE :q OR email LIKE :q OR telephone LIKE :q)
                    ORDER BY {$col} {$orderDir}
                    LIMIT :limit OFFSET :offset";
            $st = $this->pdo->prepare($sql);
            $st->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR);
            $st->bindValue(':limit', $limit, PDO::PARAM_INT);
            $st->bindValue(':offset', $offset, PDO::PARAM_INT);
            $st->execute();
            return $st->fetchAll();
        }

        $sql = "SELECT id, nom, prenom, email, telephone, adresse, created_at
                FROM customers
                WHERE deleted_at IS NULL
                ORDER BY {$col} {$orderDir}
                LIMIT :limit OFFSET :offset";
        $st = $this->pdo->prepare($sql);
        $st->bindValue(':limit', $limit, PDO::PARAM_INT);
        $st->bindValue(':offset', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function findActiveById(int $id): ?array
    {
        $st = $this->pdo->prepare("
            SELECT id, nom, prenom, email, telephone, adresse, created_at
            FROM customers
            WHERE id = :id AND deleted_at IS NULL
            LIMIT 1
        ");
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($email === '') {
            return false;
        }
        if ($excludeId !== null) {
            $st = $this->pdo->prepare("SELECT 1 FROM customers WHERE email = :email AND id != :id LIMIT 1");
            $st->execute([':email' => $email, ':id' => $excludeId]);
            return (bool)$st->fetchColumn();
        }
        $st = $this->pdo->prepare("SELECT 1 FROM customers WHERE email = :email LIMIT 1");
        $st->execute([':email' => $email]);
        return (bool)$st->fetchColumn();
    }

    public function create(array $data): int
    {
        $st = $this->pdo->prepare("
            INSERT INTO customers (nom, prenom, email, telephone, adresse)
            VALUES (:nom, :prenom, :email, :telephone, :adresse)
        ");
        $st->execute([
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'] !== '' ? $data['email'] : null,
            ':telephone' => $data['telephone'],
            ':adresse' => $data['adresse'] !== '' ? $data['adresse'] : null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $st = $this->pdo->prepare("
            UPDATE customers
            SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone, adresse = :adresse
            WHERE id = :id AND deleted_at IS NULL
        ");
        return $st->execute([
            ':id' => $id,
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'] !== '' ? $data['email'] : null,
            ':telephone' => $data['telephone'],
            ':adresse' => $data['adresse'] !== '' ? $data['adresse'] : null,
        ]);
    }

    public function hasOrders(int $id): bool
    {
        $st = $this->pdo->prepare("SELECT 1 FROM orders WHERE customer_id = :id LIMIT 1");
        $st->execute([':id' => $id]);
        return (bool)$st->fetchColumn();
    }

    public function hasActiveOrders(int $id): bool
    {
        $st = $this->pdo->prepare("
            SELECT 1
            FROM orders o
            JOIN order_statuses s ON s.id = o.status_id
            WHERE o.customer_id = :id AND s.code IN ('draft', 'validated')
            LIMIT 1
        ");
        $st->execute([':id' => $id]);
        return (bool)$st->fetchColumn();
    }

    public function softDelete(int $id): bool
    {
        $st = $this->pdo->prepare("
            UPDATE customers
            SET deleted_at = CURRENT_TIMESTAMP
            WHERE id = :id AND deleted_at IS NULL
        ");
        return $st->execute([':id' => $id]);
    }

    public function getOrdersByCustomer(int $customerId): array
    {
        $st = $this->pdo->prepare("
            SELECT o.id, s.code AS statut, s.label AS statut_label, o.total, o.created_at,
                   u.prenom AS user_prenom, u.nom AS user_nom,
                   COALESCE(SUM(ol.quantite), 0) AS total_articles
            FROM orders o
            JOIN order_statuses s ON s.id = o.status_id
            JOIN users u ON u.id = o.user_id
            LEFT JOIN order_lines ol ON ol.order_id = o.id
            WHERE o.customer_id = :customer_id
            GROUP BY o.id, s.code, s.label, o.total, o.created_at, u.prenom, u.nom
            ORDER BY o.created_at DESC, o.id DESC
        ");
        $st->execute([':customer_id' => $customerId]);
        return $st->fetchAll();
    }
    public function listForSelect(): array
    {
        return $this->pdo->query(
            "SELECT id, nom, prenom FROM customers WHERE deleted_at IS NULL ORDER BY nom, prenom"
        )->fetchAll();
    }
}