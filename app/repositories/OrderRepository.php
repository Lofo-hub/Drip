<?php

class OrderRepository
{
    private PDO $pdo;

    private const SELECT = "
        SELECT o.*, s.code AS statut, s.label AS statut_label,
               c.nom AS client_nom, c.prenom AS client_prenom, c.deleted_at AS client_deleted_at,
               u.nom AS employe_nom, u.prenom AS employe_prenom
        FROM orders o
        JOIN order_statuses s ON s.id = o.status_id
        JOIN customers c ON c.id = o.customer_id
        JOIN users u ON u.id = o.user_id
    ";

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

        // Colonnes triables (liste blanche)
    public const SORTS = [
        'id'      => 'o.id',
        'date'    => 'o.created_at',
        'client'  => 'c.nom',
        'employe' => 'u.nom',
        'statut'  => 's.position',
        'total'   => 'o.total',
    ];

    // WHERE commun : droits ($userId), recherche q, statut, période du/au
    private function where(?int $userId, array $f): array
    {
        $w = ['1=1'];
        $b = [];
        if ($userId !== null) {
            $w[] = 'o.user_id = :uid';
            $b[':uid'] = $userId;
        }
        if (($f['q'] ?? '') !== '') {
            $w[] = "(CAST(o.id AS TEXT) = :qid OR c.nom LIKE :q OR c.prenom LIKE :q OR (c.prenom || ' ' || c.nom) LIKE :q)";
            $b[':qid'] = ltrim($f['q'], '#');
            $b[':q'] = '%' . $f['q'] . '%';
        }
        if (($f['statut'] ?? '') !== '') {
            $w[] = 's.code = :statut';
            $b[':statut'] = $f['statut'];
        }
        if (($f['from'] ?? '') !== '') {
            $w[] = 'date(o.created_at) >= :from';
            $b[':from'] = $f['from'];
        }
        if (($f['to'] ?? '') !== '') {
            $w[] = 'date(o.created_at) <= :to';
            $b[':to'] = $f['to'];
        }
        return [' WHERE ' . implode(' AND ', $w), $b];
    }

    public function countFiltered(?int $userId, array $f): int
    {
        [$where, $b] = $this->where($userId, $f);
        $st = $this->pdo->prepare("
            SELECT COUNT(*) FROM orders o
            JOIN order_statuses s ON s.id = o.status_id
            JOIN customers c ON c.id = o.customer_id
            JOIN users u ON u.id = o.user_id" . $where);
        $st->execute($b);
        return (int)$st->fetchColumn();
    }

    public function searchPaginated(?int $userId, array $f, string $sort, string $dir, int $limit, int $offset): array
    {
        [$where, $b] = $this->where($userId, $f);
        $col = self::SORTS[$sort] ?? 'o.id';
        $dir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
        $st = $this->pdo->prepare(self::SELECT . $where . " ORDER BY $col $dir, o.id DESC LIMIT :lim OFFSET :off");
        foreach ($b as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->bindValue(':off', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $st = $this->pdo->prepare(self::SELECT . " WHERE o.id = :id");
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function linesOf(int $orderId): array
    {
        $st = $this->pdo->prepare("
            SELECT l.*, p.nom AS produit_nom, p.equipe AS produit_equipe
            FROM order_lines l
            JOIN products p ON p.id = l.product_id
            WHERE l.order_id = :id
            ORDER BY l.id
        ");
        $st->execute([':id' => $orderId]);
        return $st->fetchAll();
    }

    public function findLine(int $orderId, int $lineId): ?array
    {
        $st = $this->pdo->prepare("SELECT * FROM order_lines WHERE id = :lid AND order_id = :oid");
        $st->execute([':lid' => $lineId, ':oid' => $orderId]);
        return $st->fetch() ?: null;
    }

    public function findLineByProductSize(int $orderId, int $productId, string $taille): ?array
    {
        $st = $this->pdo->prepare("
            SELECT * FROM order_lines WHERE order_id = :oid AND product_id = :pid AND taille = :t
        ");
        $st->execute([':oid' => $orderId, ':pid' => $productId, ':t' => $taille]);
        return $st->fetch() ?: null;
    }

    public function create(int $customerId, int $userId): int
    {
        $st = $this->pdo->prepare("
            INSERT INTO orders(customer_id, user_id, status_id)
            VALUES(:c, :u, (SELECT id FROM order_statuses WHERE code = 'draft'))
        ");
        $st->execute([':c' => $customerId, ':u' => $userId]);
        return (int)$this->pdo->lastInsertId();
    }

    public function addLine(int $orderId, int $productId, string $taille, int $qty, int $unitPrice): void
    {
        $st = $this->pdo->prepare("
            INSERT INTO order_lines(order_id, product_id, taille, quantite, prix_unitaire)
            VALUES(:o, :p, :t, :q, :pu)
        ");
        $st->execute([':o' => $orderId, ':p' => $productId, ':t' => $taille, ':q' => $qty, ':pu' => $unitPrice]);
    }

    public function addToLine(int $lineId, int $qty): void
    {
        $st = $this->pdo->prepare("UPDATE order_lines SET quantite = quantite + :q WHERE id = :id");
        $st->execute([':q' => $qty, ':id' => $lineId]);
    }

    public function deleteLine(int $lineId): void
    {
        $st = $this->pdo->prepare("DELETE FROM order_lines WHERE id = :id");
        $st->execute([':id' => $lineId]);
    }

    public function recalcTotal(int $orderId): void
    {
        $st = $this->pdo->prepare("
            UPDATE orders
            SET total = COALESCE((SELECT SUM(quantite * prix_unitaire) FROM order_lines WHERE order_id = :id1), 0)
            WHERE id = :id2
        ");
        $st->execute([':id1' => $orderId, ':id2' => $orderId]);
    }

    public function setStatus(int $orderId, string $code): void
    {
        $st = $this->pdo->prepare("
            UPDATE orders
            SET status_id = (SELECT id FROM order_statuses WHERE code = :code)
            WHERE id = :id
        ");
        $st->execute([':code' => $code, ':id' => $orderId]);
    }

    public function statuses(): array
    {
        return $this->pdo->query("SELECT id, code, label FROM order_statuses ORDER BY position")->fetchAll();
    }

    public function changeStock(int $productId, int $delta): bool
    {
        $st = $this->pdo->prepare("
            UPDATE products SET stock = stock + :d1 WHERE id = :id AND stock + :d2 >= 0
        ");
        $st->execute([':d1' => $delta, ':d2' => $delta, ':id' => $productId]);
        return $st->rowCount() === 1;
    }
}