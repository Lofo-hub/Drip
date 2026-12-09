<?php

class DashboardController
{
    private const PERIODES = [
        'aujourdhui' => "Aujourd'hui",
        '7j'         => '7 derniers jours',
        '30j'        => '30 derniers jours',
        'mois'       => 'Ce mois-ci',
    ];
    private const TIMEZONE = 'Indian/Antananarivo';

    public static function index(): void
    {
        if (!Auth::guard(Auth::MANAGER)) return;

        $periode = (string)(Flight::request()->query->periode ?? '30j');
        if (!isset(self::PERIODES[$periode])) {
            $periode = '30j';
        }

        $tz  = new DateTimeZone(self::TIMEZONE);
        $utc = new DateTimeZone('UTC');

        $today    = new DateTimeImmutable('today', $tz);   
        $tomorrow = $today->modify('+1 day');

        switch ($periode) {
            case 'aujourdhui': $from = $today; break;
            case '7j':         $from = $today->modify('-6 days'); break;
            case 'mois':       $from = $today->modify('first day of this month'); break;
            default:           $from = $today->modify('-29 days');
        }

        $toUtc = function (DateTimeImmutable $d) use ($utc): string {
            return $d->setTimezone($utc)->format('Y-m-d H:i:s');
        };

        $modifier = sprintf('%+d hours', intdiv($tz->getOffset($today), 3600));

        $repo = new DashboardRepository(Flight::db());

        $ordersToday = $repo->ordersCount($toUtc($today), $toUtc($tomorrow));
        $pending     = $repo->pendingCount();
        $daily       = $repo->dailyRevenue($toUtc($from), $toUtc($tomorrow), $modifier);

        $points = [];
        for ($d = $from; $d < $tomorrow; $d = $d->modify('+1 day')) {
            $key = $d->format('Y-m-d');
            $points[] = [
                'label'  => $d->format('d/m'),
                'value'  => $daily[$key]['ca'] ?? 0,
                'orders' => $daily[$key]['nb'] ?? 0,
            ];
        }
        $revenue = (int)array_sum(array_column($points, 'value'));

        render_page('dashboard/index', 'Tableau de bord', [
            'periode'     => $periode,
            'periodes'    => self::PERIODES,
            'ordersToday' => $ordersToday,
            'pending'     => $pending,
            'revenue'     => $revenue,
            'points'      => $points,
            'chart'       => $revenue > 0 ? Chart::line($points, "Chiffre d'affaires par jour : " . self::PERIODES[$periode]) : '',
            'fromLabel'   => $from->format('d/m/Y'),
            'todayLabel'  => $today->format('d/m/Y'),
        ]);
    }
}