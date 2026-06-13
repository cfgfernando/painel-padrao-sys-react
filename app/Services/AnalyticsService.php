<?php

namespace App\Services;

use App\Repositories\AnalyticsRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class AnalyticsService
{
    protected $repository;

    public function __construct(AnalyticsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getDashboardMetrics()
    {
        return Cache::remember('analytics_dashboard_metrics_v2', 3600, function () {
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();

            return [
                'total_clients' => $this->repository->getTotalClients(),
                'new_clients' => $this->repository->getNewClientsCountBetween($startOfMonth, $endOfMonth),
                'total_raffles' => $this->repository->getTotalRaffles(),
                'total_tickets' => $this->repository->getTotalTickets(),
            ];
        });
    }

    public function getTicketsByRaffle()
    {
        return Cache::remember('analytics_tickets_raffle', 3600, function () {
            return $this->repository->getTicketsByRaffle();
        });
    }

    public function getClientsGrowth()
    {
        return Cache::remember('analytics_clients_growth', 86400, function () {
            $start = Carbon::now()->subDays(30)->startOfDay();
            $end = Carbon::now()->endOfDay();

            return $this->repository->getClientsGrowthData($start, $end);
        });
    }

    public function invalidateCaches()
    {
        Cache::forget('analytics_dashboard_metrics_v2');
        Cache::forget('analytics_tickets_raffle');
        Cache::forget('analytics_clients_growth');
    }
}
