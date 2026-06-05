<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperacionalController extends Controller
{
    /**
     * Exibe o painel administrativo genérico com os 4 cartões de resumo e tabela de registros recentes.
     */
    public function dashboard(Request $request): View
    {
        // 4 Cartões de Resumo
        $totalUsers       = User::count();
        $totalRoles       = Role::count();
        $totalPermissions = Permission::count();
        $totalLogs        = AuditLog::count();

        // Tabela de Registros Recentes (Últimos 10 usuários ou logs)
        $recentUsers = User::with('roles')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentLogs = AuditLog::with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalRoles',
            'totalPermissions',
            'totalLogs',
            'recentUsers',
            'recentLogs'
        ));
    }
}
