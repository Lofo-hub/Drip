<?php

class ProductRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function countActive(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL")->fetchColumn();
    }

    public function paginateActive(int $limit, int $offset): array
    {
        $st = $this->pdo->prepare("
            SELECT p.*, c.nom AS categorie
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE p.deleted_at IS NULL
            ORDER BY p.id DESC
            LIMIT :lim OFFSET :off
        ");
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->bindValue(':off', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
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
}