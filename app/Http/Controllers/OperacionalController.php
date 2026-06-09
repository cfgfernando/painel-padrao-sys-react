<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Models\Raffle;
use App\Models\AuditLog;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class OperacionalController extends Controller
{
    public function dashboard(Request $request): View
    {
        // Métricas Gerais
        $totalClients = Client::active()->count();
        $newClientsMonth = Client::active()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalRaffles = Raffle::finished()->count();
        
        $activeRafflesCount = Raffle::active()->count();

        // Top 5 Clientes (Por total de bilhetes)
        $topClients = Client::active()
            ->withCount('tickets')
            ->orderByDesc('tickets_count')
            ->take(5)
            ->get();

        // Sorteios Ativos
        $activeRaffles = Raffle::active()
            ->withCount('tickets')
            ->orderBy('created_at', 'desc')
            ->get();

        // Últimos Ganhadores (Sorteios finalizados)
        $recentFinishedRaffles = Raffle::finished()
            ->with(['winnerTicket.client'])
            ->orderByDesc('drawn_at')
            ->take(5)
            ->get();

        // Dados para Gráfico: Evolução Mensal (Últimos 6 meses)
        $chartData = $this->getMonthlyChartData();

        return view('dashboard', compact(
            'totalClients',
            'newClientsMonth',
            'totalRaffles',
            'activeRafflesCount',
            'topClients',
            'activeRaffles',
            'recentFinishedRaffles',
            'chartData'
        ));
    }

    private function getMonthlyChartData(): array
    {
        $months = [];
        $clientsData = [];
        $ticketsData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabel = $date->translatedFormat('M/Y'); // Ex: jun/2026
            
            $months[] = $monthLabel;
            
            $clientsData[] = Client::active()
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
                
            $ticketsData[] = \App\Models\RaffleTicket::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        return [
            'labels' => $months,
            'clients' => $clientsData,
            'tickets' => $ticketsData,
        ];
    }

    public function dashboardData(): JsonResponse
    {
        return response()->json([
            'chartData' => $this->getMonthlyChartData(),
        ]);
    }
}
