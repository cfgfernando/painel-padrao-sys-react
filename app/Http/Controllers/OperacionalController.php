<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lead;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class OperacionalController extends Controller
{
    public function dashboard(Request $request): View
    {
        // Métricas Gerais do Sistema
        $totalUsers      = User::count();
        $totalLeads      = Lead::count();
        $newLeads        = Lead::new()->count();
        $totalAuditLogs  = AuditLog::count();

        // Registros Recentes
        $recentLeads     = Lead::recent()->take(5)->get();
        $recentLogs      = AuditLog::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        // Tema do Portal Ativo
        $activeTheme     = SystemSetting::get('landing_page_theme', PortalSetting::get('landing_page_theme', 'corporate'));

        // Dados para Gráfico: Evolução Mensal de Leads e Registros
        $chartData       = $this->getMonthlyChartData();

        return view('dashboard', compact(
            'totalUsers',
            'totalLeads',
            'newLeads',
            'totalAuditLogs',
            'recentLeads',
            'recentLogs',
            'activeTheme',
            'chartData'
        ));
    }

    private function getMonthlyChartData(): array
    {
        $months = [];
        $leadsData = [];
        $usersData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabel = ucfirst($date->translatedFormat('M/Y'));
            
            $months[] = $monthLabel;
            
            $leadsData[] = Lead::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
                
            $usersData[] = User::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        return [
            'labels' => $months,
            'leads'  => $leadsData,
            'users'  => $usersData,
        ];
    }

    public function dashboardData(): JsonResponse
    {
        return response()->json([
            'chartData' => $this->getMonthlyChartData(),
        ]);
    }
}
