<?php

class OrderService
{
    public const TRANSITIONS = [
        'draft'     => ['validated', 'cancelled'],
        'validated' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    private PDO $pdo;
    private OrderRepository $orders;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->orders = new OrderRepository($pdo);
    }

    public function addLine(int $orderId, array $product, string $taille, int $qty): void
    {
        $this->pdo->beginTransaction();
        try {
            $existing = $this->orders->findLineByProductSize($orderId, (int)$product['id'], $taille);
            if ($existing) {
                $this->orders->addToLine((int)$existing['id'], $qty);
            } else {
                $this->orders->addLine($orderId, (int)$product['id'], $taille, $qty, (int)$product['prix']);
            }
            $this->orders->recalcTotal($orderId);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function removeLine(int $orderId, int $lineId): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->orders->deleteLine($lineId);
            $this->orders->recalcTotal($orderId);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function changeStatus(array $order, string $to): ?string
    {
        $from = $order['statut'];
        if (!in_array($to, self::TRANSITIONS[$from] ?? [], true)) {
            return 'Ce changement de statut est impossible.';
        }

        $this->pdo->beginTransaction();
        try {
            $lines = $this->orders->linesOf((int)$order['id']);

            if ($to === 'validated') {
                if (!$lines) {
                    $this->pdo->rollBack();
                    return 'Ajoutez au moins une ligne avant de valider la commande.';
                }
                foreach ($lines as $l) {
                    if (!$this->orders->changeStock((int)$l['product_id'], -(int)$l['quantite'])) {
                        $this->pdo->rollBack();
                        return 'Stock insuffisant pour ' . $l['produit_equipe'] . ' — ' . $l['produit_nom'] . '.';
                    }
                }
            } elseif ($to === 'cancelled' && $from === 'validated') {
                foreach ($lines as $l) {
                    $this->orders->changeStock((int)$l['product_id'], (int)$l['quantite']);   
                }
            }

            $this->orders->setStatus((int)$order['id'], $to);
            $this->pdo->commit();
            return null;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
}