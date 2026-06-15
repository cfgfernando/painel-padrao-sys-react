<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class BarberMenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Criar Categorias Adicionais se não existirem
        $catGestao = MenuCategory::firstOrCreate(
            ['name' => 'Gestão de Barbearia'],
            ['order' => 4]
        );
        $catInventario = MenuCategory::firstOrCreate(
            ['name' => 'Inventário'],
            ['order' => 5]
        );
        $catPortal = MenuCategory::firstOrCreate(
            ['name' => 'Portal Público'],
            ['order' => 6]
        );

        // 2. Itens - Gestão de Barbearia
        Menu::updateOrCreate(['url' => '/admin/clients'], [
            'category_id' => $catGestao->id,
            'title'       => 'Clientes',
            'icon'        => 'fas fa-users',
            'order'       => 1
        ]);
        
        Menu::updateOrCreate(['url' => '/admin/appointments'], [
            'category_id' => $catGestao->id,
            'title'       => 'Agendamentos',
            'icon'        => 'fas fa-calendar-check',
            'order'       => 2
        ]);
        
        Menu::updateOrCreate(['url' => '/admin/raffles'], [
            'category_id' => $catGestao->id,
            'title'       => 'Sorteios',
            'icon'        => 'fas fa-dice',
            'order'       => 3
        ]);
        
        Menu::updateOrCreate(['url' => '/admin/notifications'], [
            'category_id' => $catGestao->id,
            'title'       => 'Notificações',
            'icon'        => 'fab fa-whatsapp',
            'order'       => 4
        ]);
        
        // 3. Itens - Inventário
        Menu::updateOrCreate(['url' => '/admin/services'], [
            'category_id' => $catInventario->id,
            'title'       => 'Serviços',
            'icon'        => 'fas fa-cut',
            'order'       => 1
        ]);
        
        Menu::updateOrCreate(['url' => '/admin/products'], [
            'category_id' => $catInventario->id,
            'title'       => 'Produtos',
            'icon'        => 'fas fa-box',
            'order'       => 2
        ]);
        
        // 4. Analytics
        Menu::updateOrCreate(['url' => '/admin/analytics'], [
            'category_id' => MenuCategory::where('name', 'Navegação Principal')->first()->id ?? 1,
            'title'       => 'Analytics',
            'icon'        => 'fas fa-chart-line',
            'order'       => 2
        ]);
        
        // 5. Itens - Portal Público
        Menu::updateOrCreate(['url' => '/admin/portal/settings'], [
            'category_id' => $catPortal->id,
            'title'       => 'Configurações (Textos)',
            'icon'        => 'fas fa-globe',
            'order'       => 1
        ]);
        Menu::updateOrCreate(['url' => '/admin/portal/professionals'], [
            'category_id' => $catPortal->id,
            'title'       => 'Os Artífices (Equipe)',
            'icon'        => 'fas fa-users-cog',
            'order'       => 2
        ]);
        Menu::updateOrCreate(['url' => '/admin/portal/menus'], [
            'category_id' => $catPortal->id,
            'title'       => 'Menus de Navegação',
            'icon'        => 'fas fa-bars',
            'order'       => 3
        ]);
    }
}
