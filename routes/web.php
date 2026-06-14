<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\OperacionalController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RaffleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\SystemSettingController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PORTAL PÚBLICO (Raiz)
// ============================================================
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/servicos', [PortalController::class, 'services'])->name('portal.services');
Route::get('/produtos', [PortalController::class, 'products'])->name('portal.products');
Route::match(['get', 'post'], '/bilhetes', [PortalController::class, 'checkTickets'])->name('portal.tickets');
Route::get('/historico', [PortalController::class, 'history'])->name('portal.history');

// Autocadastro de Clientes
Route::get('/cadastro', [PortalController::class, 'registerForm'])->name('portal.register');
Route::post('/cadastro', [PortalController::class, 'registerClient'])->name('portal.register.submit');

// Redirecionamento de compatibilidade para links antigos do painel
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

    // ============================================================
    // ÁREA AUTENTICADA (Breeze + Admin Core)
    // ============================================================
    Route::middleware(['auth', 'verified'])->group(function () {

        // ----------------------------------------------------------
        // DASHBOARD & PERFIL
        // ----------------------------------------------------------
        Route::get('dashboard', [OperacionalController::class, 'dashboard'])->name('dashboard');
        Route::get('api/dashboard-data', [OperacionalController::class, 'dashboardData'])->name('dashboard.data');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ----------------------------------------------------------
        // MÓDULO 1: GESTÃO DE CLIENTES
        // ----------------------------------------------------------
        Route::get('clients/search', [ClientController::class, 'search'])->name('clients.search');
        Route::get('clients/{client}/history', [ClientController::class, 'history'])->name('clients.history');
        Route::post('clients/claim-prize/{ticket}', [ClientController::class, 'claimPrize'])->name('clients.claim_prize');
        Route::post('clients/{client}/register-consumption', [ClientController::class, 'registerConsumption'])->name('clients.register-consumption');
        Route::get('clients/qrcode', [ClientController::class, 'qrcode'])->name('clients.qrcode');
        Route::resource('clients', ClientController::class)->except(['show']);

        // Appointments
        Route::resource('appointments', AppointmentController::class)->except(['show']);

        // Analytics
        Route::get('analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');

        // ----------------------------------------------------------
        // MÓDULO 2: MOTOR DE SORTEIOS
        // ----------------------------------------------------------
        Route::post('raffles/{raffle}/activate', [RaffleController::class, 'activate'])->name('raffles.activate');
        Route::post('raffles/{raffle}/regenerate', [RaffleController::class, 'regenerate'])->name('raffles.regenerate');
        Route::post('raffles/{raffle}/lock', [RaffleController::class, 'lock'])->name('raffles.lock');
        Route::post('raffles/{raffle}/draw', [RaffleController::class, 'draw'])->name('raffles.draw');
        Route::get('raffles/{raffle}/draw-animation', [RaffleController::class, 'drawAnimation'])->name('raffles.draw-animation');
        Route::resource('raffles', RaffleController::class);

        // ----------------------------------------------------------
        // MÓDULO 3: FILA DE NOTIFICAÇÕES
        // ----------------------------------------------------------
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/{notification}/send-whatsapp', [NotificationController::class, 'sendWhatsApp'])->name('notifications.send-whatsapp');
        Route::post('notifications/{notification}/retry', [NotificationController::class, 'retry'])->name('notifications.retry');
        Route::post('notifications/read-all', function () {
            auth()->user()->unreadNotifications->markAsRead();
            return redirect()->back();
        })->name('notifications.read_all');

        // ----------------------------------------------------------
        // MÓDULO CATÁLOGO: SERVIÇOS & PRODUTOS
        // ----------------------------------------------------------
        Route::resource('services', ServiceController::class)->except(['create', 'edit', 'show']);
        Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);

        // ----------------------------------------------------------
        // MÓDULO DE ADMINISTRAÇÃO CORE (Apenas Administradores)
        // ----------------------------------------------------------
        Route::middleware('role:Admin')->group(function () {
            
            // Categorias de Menu (Gerenciar Menus)
            Route::post('menus/categories', [\App\Http\Controllers\Admin\MenuController::class, 'storeCategory'])->name('admin.menus.categories.store');
            Route::post('menus/categories/reorder', [\App\Http\Controllers\Admin\MenuController::class, 'reorderCategories'])->name('admin.menus.categories.reorder');
            Route::post('menus/categories/reorder-single', [\App\Http\Controllers\Admin\MenuController::class, 'reorderSingleCategory'])->name('admin.menus.categories.reorder-single');
            Route::put('menus/categories/{category}', [\App\Http\Controllers\Admin\MenuController::class, 'updateCategory'])->name('admin.menus.categories.update');

            // Itens de Menu (Gerenciar Menus)
            Route::get('menus', [\App\Http\Controllers\Admin\MenuController::class, 'index'])->name('admin.menus.index');
            Route::post('menus/store', [\App\Http\Controllers\Admin\MenuController::class, 'store'])->name('admin.menus.store');
            Route::put('menus/{menu}', [\App\Http\Controllers\Admin\MenuController::class, 'update'])->name('admin.menus.update');
            Route::patch('menus/{menu}/toggle', [\App\Http\Controllers\Admin\MenuController::class, 'toggleStatus'])->name('admin.menus.toggle');
            Route::post('menus/reorder', [\App\Http\Controllers\Admin\MenuController::class, 'reorder'])->name('admin.menus.reorder');
            Route::delete('menus/{menu}', [\App\Http\Controllers\Admin\MenuController::class, 'destroy'])->name('admin.menus.destroy');

            // Gestão de Usuários
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');

            // Gestão de Perfis (Roles)
            Route::post('roles/order', [\App\Http\Controllers\Admin\RoleController::class, 'order'])->name('admin.roles.order');
            Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class)->names('admin.roles');

            // Gestão de Permissões (Permissions)
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class)->names('admin.permissions');

            // Trilha de Auditoria Customizada (Logs de Atividade)
            Route::get('logs', function() {
                $logs = \App\Models\AuditLog::with('user')->orderBy('created_at', 'desc')->paginate(30);
                return view('admin.audits.custom_index', compact('logs'));
            })->name('admin.logs.index');

            // Configurações do Sistema
            Route::get('settings', [SystemSettingController::class, 'index'])->name('admin.settings.index');
            Route::post('settings', [SystemSettingController::class, 'store'])->name('admin.settings.store');

            // Gestão Dinâmica do Portal
            Route::prefix('portal')->name('admin.portal.')->group(function () {
                // Settings
                Route::get('/settings', [App\Http\Controllers\Admin\PortalContentController::class, 'settings'])->name('settings');
                Route::post('/settings', [App\Http\Controllers\Admin\PortalContentController::class, 'updateSettings'])->name('settings.update');
                
                // Sections (Estrutura do Portal)
                Route::resource('sections', App\Http\Controllers\Admin\PortalSectionController::class)->except(['create', 'show', 'edit']);
                Route::get('sections/{section}/fields', [App\Http\Controllers\Admin\PortalSectionController::class, 'fields'])->name('sections.fields');
                Route::post('sections/{section}/fields', [App\Http\Controllers\Admin\PortalSectionController::class, 'storeField'])->name('sections.fields.store');
                Route::delete('sections/fields/{setting}', [App\Http\Controllers\Admin\PortalSectionController::class, 'destroyField'])->name('sections.fields.destroy');
                
                // Professionals
                Route::resource('professionals', App\Http\Controllers\Admin\ProfessionalController::class)->except(['show']);

                // Menus
                Route::resource('menus', App\Http\Controllers\Admin\PortalMenuController::class)->except(['show']);
            });

            // Auditoria Forense Geral (Spatie Audits se configurado)
            Route::get('audits', [AuditController::class, 'index'])->name('admin.audits.index');
            Route::get('audits/{audit}', [AuditController::class, 'show'])->name('admin.audits.show');
        });
    });
});
