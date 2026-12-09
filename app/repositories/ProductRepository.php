<?php

class ProductRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

        // Colonnes triables (liste blanche : jamais de nom de colonne venant de l'URL tel quel)
    public const SORTS = [
        'equipe'    => 'p.equipe',
        'nom'       => 'p.nom',
        'saison'    => 'p.saison',
        'categorie' => 'c.nom',
        'prix'      => 'p.prix',
        'stock'     => 'p.stock',
        'id'        => 'p.id',
    ];

    // WHERE commun au comptage et à la liste : filtres = q, category, stock, saison
    private function where(array $f): array
    {
        $w = ['p.deleted_at IS NULL'];
        $b = [];
        if (($f['q'] ?? '') !== '') {
            $w[] = '(p.nom LIKE :q OR p.equipe LIKE :q OR p.saison LIKE :q)';
            $b[':q'] = '%' . $f['q'] . '%';
        }
        if (($f['category'] ?? '') !== '') {
            $w[] = 'p.category_id = :cat';
            $b[':cat'] = (int)$f['category'];
        }
        if (($f['stock'] ?? '') === 'dispo') {
            $w[] = 'p.stock > 0';
        } elseif (($f['stock'] ?? '') === 'rupture') {
            $w[] = 'p.stock = 0';
        }
        if (($f['saison'] ?? '') !== '') {
            $w[] = 'p.saison = :saison';
            $b[':saison'] = $f['saison'];
        }
        return [' WHERE ' . implode(' AND ', $w), $b];
    }

    public function countFiltered(array $f): int
    {
        [$where, $b] = $this->where($f);
        $st = $this->pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id" . $where);
        $st->execute($b);
        return (int)$st->fetchColumn();
    }

    public function searchPaginated(array $f, string $sort, string $dir, int $limit, int $offset): array
    {
        [$where, $b] = $this->where($f);
        $col = self::SORTS[$sort] ?? 'p.id';
        $dir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
        $st = $this->pdo->prepare("
            SELECT p.*, c.nom AS categorie
            FROM products p
            JOIN categories c ON c.id = p.category_id
            $where
            ORDER BY $col $dir, p.id DESC
            LIMIT :lim OFFSET :off
        ");
        foreach ($b as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->bindValue(':off', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function saisons(): array
    {
        return $this->pdo->query("SELECT DISTINCT saison FROM products WHERE deleted_at IS NULL ORDER BY saison DESC")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function findActiveById(int $id): ?array
    {
        $st = $this->pdo->prepare("
            SELECT p.*, c.nom AS categorie
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id AND p.deleted_at IS NULL
        ");
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function categories(): array
    {
        return $this->pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();
    }

    public function categoryExists(int $id): bool
    {
        $st = $this->pdo->prepare("SELECT 1 FROM categories WHERE id = :id");
        $st->execute([':id' => $id]);
        return (bool)$st->fetchColumn();
    }

    public function create(array $v): int
    {
        $st = $this->pdo->prepare("
            INSERT INTO products(category_id, nom, equipe, saison, prix, stock)
            VALUES(:cat, :nom, :equipe, :saison, :prix, :stock)
        ");
        $st->execute([
            ':cat' => (int)$v['category_id'], ':nom' => $v['nom'], ':equipe' => $v['equipe'],
            ':saison' => $v['saison'], ':prix' => (int)$v['prix'], ':stock' => (int)$v['stock'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $v): void
    {
        $st = $this->pdo->prepare("
            UPDATE products
            SET category_id = :cat, nom = :nom, equipe = :equipe, saison = :saison, prix = :prix, stock = :stock
            WHERE id = :id AND deleted_at IS NULL
        ");
        $st->execute([
            ':cat' => (int)$v['category_id'], ':nom' => $v['nom'], ':equipe' => $v['equipe'],
            ':saison' => $v['saison'], ':prix' => (int)$v['prix'], ':stock' => (int)$v['stock'],
            ':id' => $id,
        ]);
    }
    
        public function setImage(int $id, ?string $image): void
    {
        $st = $this->pdo->prepare("UPDATE products SET image = :image WHERE id = :id AND deleted_at IS NULL");
        $st->execute([':image' => $image, ':id' => $id]);
    }
    public function availableForOrder(): array
    {
        return $this->pdo->query("
            SELECT id, nom, equipe, saison, prix, stock
            FROM products
            WHERE deleted_at IS NULL AND stock > 0
            ORDER BY equipe, nom
        ")->fetchAll();
    }


    // ---------- Étape 5 : suppression logique / définitive ----------

    public function softDelete(int $id): bool
    {
        $st = $this->pdo->prepare("UPDATE products SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL");
        $st->execute([':id' => $id]);
        return $st->rowCount() === 1;
    }

    // Produits dans la corbeille (supprimés logiquement), avec indicateur « utilisé dans une commande »
    public function listDeleted(): array
    {
        return $this->pdo->query("
            SELECT p.*, c.nom AS categorie,
                   EXISTS(SELECT 1 FROM order_lines l WHERE l.product_id = p.id) AS used_in_orders
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE p.deleted_at IS NOT NULL
            ORDER BY p.deleted_at DESC
        ")->fetchAll();
    }

    public function findDeletedById(int $id): ?array
    {
        $st = $this->pdo->prepare("SELECT * FROM products WHERE id = :id AND deleted_at IS NOT NULL");
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function restore(int $id): bool
    {
        $st = $this->pdo->prepare("UPDATE products SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL");
        $st->execute([':id' => $id]);
        return $st->rowCount() === 1;
    }

    public function isUsedInOrders(int $id): bool
    {
        $st = $this->pdo->prepare("SELECT 1 FROM order_lines WHERE product_id = :id LIMIT 1");
        $st->execute([':id' => $id]);
        return (bool)$st->fetchColumn();
    }

    // Suppression définitive : uniquement une ligne déjà dans la corbeille
    public function purge(int $id): bool
    {
        $st = $this->pdo->prepare("DELETE FROM products WHERE id = :id AND deleted_at IS NOT NULL");
        $st->execute([':id' => $id]);
        return $st->rowCount() === 1;
    }
}