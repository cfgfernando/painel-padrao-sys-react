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
        $totalUsers = User::count();
        $totalRoles = Role::count();
        $totalPermissions = Permission::count();
        $totalLogs = AuditLog::count();
        $recentUsers = User::with('roles')->orderByDesc('created_at')->take(5)->get();

        $totalClients = Client::active()->count();
        $totalVip = Client::active()->vip()->count();
        $totalRegular = Client::active()->regular()->count();
        $totalRaffles = Raffle::finished()->count();

        $recentClients = Client::active()
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentLogs = AuditLog::with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $activeRaffle = Raffle::active()->withCount('tickets')->first();

        return view('dashboard', compact(
            'totalUsers',
            'totalRoles',
            'totalPermissions',
            'totalLogs',
            'recentUsers',
            'totalClients',
            'totalVip',
            'totalRegular',
            'totalRaffles',
            'recentClients',
            'recentLogs',
            'activeRaffle'
        ));
    }

    public function dashboardData(): JsonResponse
    {
        return response()->json([
            'totalClients' => Client::active()->count(),
            'totalVip' => Client::active()->vip()->count(),
            'totalRegular' => Client::active()->regular()->count(),
            'totalRaffles' => Raffle::finished()->count(),
            'activeRaffle' => Raffle::active()->withCount('tickets')->first(),
        ]);
    }
}
