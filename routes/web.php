<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OperacionalController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\PortalContentController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PORTAL PÚBLICO (Raiz & Landing Pages)
// ============================================================
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::post('/contato', [PortalController::class, 'submitContact'])->name('portal.contact.submit');

// Redirecionamento de compatibilidade para links /dashboard
Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
});

// ============================================================
// ROTAS DE AUTENTICAÇÃO (Breeze)
// ============================================================
require __DIR__.'/auth.php';

// ============================================================
// PAINEL ADMINISTRATIVO (/admin)
// ============================================================
Route::prefix('admin')->group(function () {

    // Área Autenticada
    Route::middleware(['auth', 'verified'])->group(function () {

        // Dashboard & Perfil
        Route::get('dashboard', [OperacionalController::class, 'dashboard'])->name('dashboard');
        Route::get('api/dashboard-data', [OperacionalController::class, 'dashboardData'])->name('dashboard.data');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Notificações
        Route::post('notifications/read-all', function () {
            if (auth()->check()) {
                auth()->user()->unreadNotifications->markAsRead();
            }
            return redirect()->back();
        })->name('notifications.read_all');

        // MÓDULO 1: GESTÃO DE LEADS & CONTATOS
        Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('admin.leads.update-status');
        Route::resource('leads', LeadController::class)->names('admin.leads')->except(['create', 'store', 'edit']);

        // MÓDULO 2: ADMINISTRAÇÃO CORE & SISTEMA (Apenas Administradores)
        Route::middleware('role:Admin,Administrador')->group(function () {
            
            // Gestão de Menus (Categorias e Itens da Sidebar)
            Route::post('menus/categories', [\App\Http\Controllers\Admin\MenuController::class, 'storeCategory'])->name('admin.menus.categories.store');
            Route::post('menus/categories/reorder', [\App\Http\Controllers\Admin\MenuController::class, 'reorderCategories'])->name('admin.menus.categories.reorder');
            Route::post('menus/categories/reorder-single', [\App\Http\Controllers\Admin\MenuController::class, 'reorderSingleCategory'])->name('admin.menus.categories.reorder-single');
            Route::put('menus/categories/{category}', [\App\Http\Controllers\Admin\MenuController::class, 'updateCategory'])->name('admin.menus.categories.update');

            Route::get('menus', [\App\Http\Controllers\Admin\MenuController::class, 'index'])->name('admin.menus.index');
            Route::post('menus/store', [\App\Http\Controllers\Admin\MenuController::class, 'store'])->name('admin.menus.store');
            Route::put('menus/{menu}', [\App\Http\Controllers\Admin\MenuController::class, 'update'])->name('admin.menus.update');
            Route::patch('menus/{menu}/toggle', [\App\Http\Controllers\Admin\MenuController::class, 'toggleStatus'])->name('admin.menus.toggle');
            Route::post('menus/reorder', [\App\Http\Controllers\Admin\MenuController::class, 'reorder'])->name('admin.menus.reorder');
            Route::delete('menus/{menu}', [\App\Http\Controllers\Admin\MenuController::class, 'destroy'])->name('admin.menus.destroy');

            // Gestão de Usuários (Users)
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');

            // Gestão de Perfis (Roles)
            Route::post('roles/order', [\App\Http\Controllers\Admin\RoleController::class, 'order'])->name('admin.roles.order');
            Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class)->names('admin.roles');

            // Gestão de Permissões (Permissions)
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class)->names('admin.permissions');

            // Trilha de Auditoria (Audit Logs)
            Route::get('logs', function() {
                $logs = \App\Models\AuditLog::with('user')->orderBy('created_at', 'desc')->paginate(30);
                return view('admin.audits.custom_index', compact('logs'));
            })->name('admin.logs.index');

            // Configurações Globais do Sistema
            Route::get('settings', [SystemSettingController::class, 'index'])->name('admin.settings.index');
            Route::post('settings', [SystemSettingController::class, 'store'])->name('admin.settings.store');

            // Motor de Landing Pages & Gestão Dinâmica do Portal
            Route::prefix('portal')->name('admin.portal.')->group(function () {
                Route::get('/settings', [PortalContentController::class, 'settings'])->name('settings');
                Route::post('/settings', [PortalContentController::class, 'updateSettings'])->name('settings.update');
                
                Route::resource('sections', \App\Http\Controllers\Admin\PortalSectionController::class)->except(['create', 'show', 'edit']);
                Route::get('sections/{section}/fields', [\App\Http\Controllers\Admin\PortalSectionController::class, 'fields'])->name('sections.fields');
                Route::post('sections/{section}/fields', [\App\Http\Controllers\Admin\PortalSectionController::class, 'storeField'])->name('sections.fields.store');
                Route::put('fields/{field}', [\App\Http\Controllers\Admin\PortalSectionController::class, 'updateField'])->name('fields.update');
                Route::delete('fields/{field}', [\App\Http\Controllers\Admin\PortalSectionController::class, 'destroyField'])->name('fields.destroy');
            });
            // Fallback para o React SPA
            Route::get('/{any?}', function () {
                return view('app');
            })->where('any', '.*');
        });
    });
});
