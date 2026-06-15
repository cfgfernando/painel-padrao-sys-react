<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Appointment;
use App\Observers\AppointmentObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registrar serviços da aplicação.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap dos serviços da aplicação.
     */
    public function boot(): void
    {
        // =====================================================================
        // Registro de Gates RBAC Core
        // =====================================================================
        Gate::define('view-audit-logs', function ($user) {
            return $user->role === 'Admin' || $user->role === 'Administrador';
        });

        // ---------------------------------------------------------------------
        // Menus Dinâmicos e Configurações (Sidebar / Topbar)
        // ---------------------------------------------------------------------
        // ---------------------------------------------------------------------
        // Menus Dinâmicos e Configurações (Sidebar / Topbar)
        // ---------------------------------------------------------------------
        \Illuminate\Support\Facades\View::composer(['layouts.app', 'layouts.guest', 'dashboard', 'welcome'], function ($view) {
            if (\Illuminate\Support\Facades\Schema::hasTable('menu_categories')) {
                $menuCategories = \App\Models\MenuCategory::with(['items' => function($q) {
                    $q->where('is_active', true)->orderBy('order');
                }])->where('is_active', true)->orderBy('order')->get();
                $view->with('menuCategories', $menuCategories);
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('system_settings')) {
                $systemSettings = \App\Models\SystemSetting::pluck('value', 'key')->toArray();
                $view->with('systemSettings', $systemSettings);
            }
        });

        Paginator::useTailwind();
        Appointment::observe(AppointmentObserver::class);
    }
}
