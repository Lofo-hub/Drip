<?php

class DashboardRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ordersCount(string $fromUtc, string $toUtc): int
    {
        $st = $this->pdo->prepare("
            SELECT COUNT(*) FROM orders
            WHERE created_at >= :f AND created_at < :t
        ");
        $st->execute([':f' => $fromUtc, ':t' => $toUtc]);
        return (int)$st->fetchColumn();
    }

    public function pendingCount(): int
    {
        return (int)$this->pdo->query("
            SELECT COUNT(*)
            FROM orders o
            JOIN order_statuses s ON s.id = o.status_id
            WHERE s.code = 'validated'
        ")->fetchColumn();
    }

    public function dailyRevenue(string $fromUtc, string $toUtc, string $offsetModifier): array
    {
        $st = $this->pdo->prepare("
            SELECT date(o.created_at, :mod) AS jour,
                   SUM(o.total) AS ca,
                   COUNT(*) AS nb
            FROM orders o
            JOIN order_statuses s ON s.id = o.status_id
            WHERE s.code IN ('validated', 'delivered')
              AND o.created_at >= :f AND o.created_at < :t
            GROUP BY jour
            ORDER BY jour
        ");
        $st->execute([':mod' => $offsetModifier, ':f' => $fromUtc, ':t' => $toUtc]);

        $out = [];
        foreach ($st->fetchAll() as $r) {
            $out[$r['jour']] = ['ca' => (int)$r['ca'], 'nb' => (int)$r['nb']];
        }
        return $out;
    }
}