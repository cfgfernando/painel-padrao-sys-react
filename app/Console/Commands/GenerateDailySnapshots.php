<?php

namespace App\Console\Commands;

use App\Models\DailyAnalyticsSnapshot;
use App\Repositories\AnalyticsRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateDailySnapshots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analytics:snapshot {--date= : The date to generate snapshot for (Y-m-d)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gera e salva o snapshot de analytics do dia anterior no banco para relatórios rápidos';

    /**
     * Execute the console command.
     */
    public function handle(AnalyticsRepository $repository)
    {
        $dateStr = $this->option('date');
        $date = $dateStr ? Carbon::parse($dateStr) : Carbon::yesterday();

        $this->info("Gerando snapshot de analytics para o dia: {$date->format('Y-m-d')}");

        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();

        $snapshot = DailyAnalyticsSnapshot::updateOrCreate(
            ['date' => $date->format('Y-m-d')],
            [
                'total_revenue' => $repository->getRevenueBetween($startOfDay, $endOfDay),
                'appointments_count' => $repository->getAppointmentsCountBetween($startOfDay, $endOfDay),
                'new_clients_count' => $repository->getNewClientsCountBetween($startOfDay, $endOfDay),
                'revenue_by_professional' => $repository->getRevenueByProfessional($startOfDay, $endOfDay),
                'appointments_heatmap' => $repository->getHeatmapData($startOfDay, $endOfDay),
            ]
        );

        $this->info("Snapshot gerado com sucesso! (ID: {$snapshot->id})");
    }
}
