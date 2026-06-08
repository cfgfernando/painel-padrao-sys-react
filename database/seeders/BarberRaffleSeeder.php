<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Service;
use App\Models\Product;
use App\Models\MenuCategory;
use App\Models\Menu;

class BarberRaffleSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // CLIENTES DE DEMONSTRAÇÃO
        // ============================================================
        $clients = [
            ['name' => 'Carlos Eduardo Silva', 'phone' => '41999110001', 'category' => 'vip_monthly'],
            ['name' => 'João Pedro Santos', 'phone' => '41999110002', 'category' => 'vip_monthly'],
            ['name' => 'Fernando Oliveira', 'phone' => '41999110003', 'category' => 'vip_monthly'],
            ['name' => 'Rafael Moreira Costa', 'phone' => '41999110004', 'category' => 'regular'],
            ['name' => 'Lucas Almeida', 'phone' => '41999110005', 'category' => 'regular'],
            ['name' => 'Bruno Henrique', 'phone' => '41999110006', 'category' => 'regular'],
            ['name' => 'Thiago Nascimento', 'phone' => '41999110007', 'category' => 'regular'],
            ['name' => 'Matheus Ferreira', 'phone' => '41999110008', 'category' => 'vip_monthly'],
            ['name' => 'Gabriel Souza', 'phone' => '41999110009', 'category' => 'regular'],
            ['name' => 'Diego Martins', 'phone' => '41999110010', 'category' => 'regular'],
        ];

        foreach ($clients as $client) {
            Client::firstOrCreate(['phone' => $client['phone']], $client);
        }

        // ============================================================
        // SERVIÇOS
        // ============================================================
        $services = [
            ['name' => 'Corte Degradê', 'description' => 'Corte moderno com degradê lateral perfeito.', 'duration_minutes' => 45, 'price' => 45.00, 'sort_order' => 1],
            ['name' => 'Barba Completa', 'description' => 'Barba com toalha quente, navalha e hidratação.', 'duration_minutes' => 30, 'price' => 35.00, 'sort_order' => 2],
            ['name' => 'Corte + Barba', 'description' => 'Combo completo com corte e barba.', 'duration_minutes' => 60, 'price' => 70.00, 'sort_order' => 3],
            ['name' => 'Sobrancelha', 'description' => 'Design e alinhamento de sobrancelha com navalha.', 'duration_minutes' => 15, 'price' => 15.00, 'sort_order' => 4],
            ['name' => 'Platinado', 'description' => 'Descoloração completa com tratamento capilar.', 'duration_minutes' => 120, 'price' => 120.00, 'sort_order' => 5],
            ['name' => 'Hidratação Capilar', 'description' => 'Tratamento profundo para cabelos ressecados.', 'duration_minutes' => 30, 'price' => 40.00, 'sort_order' => 6],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        // ============================================================
        // PRODUTOS
        // ============================================================
        $products = [
            ['name' => 'Pomada Modeladora Matte', 'description' => 'Fixação forte com acabamento seco e natural.', 'price' => 45.90, 'stock_quantity' => 25, 'sort_order' => 1],
            ['name' => 'Óleo para Barba Premium', 'description' => 'Óleo hidratante com fragrância amadeirada.', 'price' => 59.90, 'stock_quantity' => 15, 'sort_order' => 2],
            ['name' => 'Shampoo Antiqueda', 'description' => 'Fortalecimento e prevenção contra queda capilar.', 'price' => 38.50, 'stock_quantity' => 30, 'sort_order' => 3],
            ['name' => 'Balm para Barba', 'description' => 'Hidratação e modelagem para barbas longas.', 'price' => 42.00, 'stock_quantity' => 3, 'sort_order' => 4],
            ['name' => 'Cera Capilar Wet Look', 'description' => 'Fixação média com brilho molhado.', 'price' => 35.00, 'stock_quantity' => 0, 'sort_order' => 5],
            ['name' => 'Pente de Madeira Artesanal', 'description' => 'Pente antiestático feito à mão em madeira.', 'price' => 28.00, 'stock_quantity' => 8, 'sort_order' => 6],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }

        // ============================================================
        // MENUS DINÂMICOS DA SIDEBAR
        // ============================================================
        $operacional = MenuCategory::firstOrCreate(
            ['name' => 'OPERACIONAL'],
            ['order' => 1]
        );

        $catalogo = MenuCategory::firstOrCreate(
            ['name' => 'CATÁLOGO'],
            ['order' => 2]
        );

        $admin = MenuCategory::firstOrCreate(
            ['name' => 'ADMINISTRAÇÃO'],
            ['order' => 3]
        );

        $menuItems = [
            // OPERACIONAL
            ['category_id' => $operacional->id, 'title' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'fas fa-chart-pie', 'order' => 1, 'is_active' => true, 'is_admin_only' => false],
            ['category_id' => $operacional->id, 'title' => 'Clientes', 'url' => '/clients', 'icon' => 'fas fa-users', 'order' => 2, 'is_active' => true, 'is_admin_only' => false],
            ['category_id' => $operacional->id, 'title' => 'Sorteios', 'url' => '/raffles', 'icon' => 'fas fa-dice', 'order' => 3, 'is_active' => true, 'is_admin_only' => false],
            ['category_id' => $operacional->id, 'title' => 'Notificações', 'url' => '/notifications', 'icon' => 'fab fa-whatsapp', 'order' => 4, 'is_active' => true, 'is_admin_only' => false],

            // CATÁLOGO
            ['category_id' => $catalogo->id, 'title' => 'Serviços', 'url' => '/services', 'icon' => 'fas fa-cut', 'order' => 1, 'is_active' => true, 'is_admin_only' => false],
            ['category_id' => $catalogo->id, 'title' => 'Produtos', 'url' => '/products', 'icon' => 'fas fa-box', 'order' => 2, 'is_active' => true, 'is_admin_only' => false],

            // ADMINISTRAÇÃO
            ['category_id' => $admin->id, 'title' => 'Usuários', 'url' => '/admin/users', 'icon' => 'fas fa-user-shield', 'order' => 1, 'is_active' => true, 'is_admin_only' => true],
            ['category_id' => $admin->id, 'title' => 'Perfis', 'url' => '/admin/roles', 'icon' => 'fas fa-id-badge', 'order' => 2, 'is_active' => true, 'is_admin_only' => true],
            ['category_id' => $admin->id, 'title' => 'Permissões', 'url' => '/admin/permissions', 'icon' => 'fas fa-key', 'order' => 3, 'is_active' => true, 'is_admin_only' => true],
            ['category_id' => $admin->id, 'title' => 'Menus', 'url' => '/admin/menus', 'icon' => 'fas fa-bars', 'order' => 4, 'is_active' => true, 'is_admin_only' => true],
            ['category_id' => $admin->id, 'title' => 'Configurações', 'url' => '/admin/settings', 'icon' => 'fas fa-cog', 'order' => 5, 'is_active' => true, 'is_admin_only' => true],
            ['category_id' => $admin->id, 'title' => 'Auditoria', 'url' => '/admin/logs', 'icon' => 'fas fa-history', 'order' => 6, 'is_active' => true, 'is_admin_only' => true],
        ];

        foreach ($menuItems as $item) {
            Menu::firstOrCreate(
                ['title' => $item['title'], 'category_id' => $item['category_id']],
                $item
            );
        }

        $this->command->info('✅ BarberRaffle: 10 clientes, 6 serviços, 6 produtos e menus da sidebar criados!');
    }
}
