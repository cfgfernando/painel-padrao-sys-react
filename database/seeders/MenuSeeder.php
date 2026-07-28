<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Limpar tabelas para evitar duplicações
        Schema::disableForeignKeyConstraints();
        DB::table('menus')->truncate();
        DB::table('menu_categories')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Criar Categorias de Menu
        $catPrincipal     = MenuCategory::create(['name' => 'Navegação Principal', 'order' => 1]);
        $catGestao        = MenuCategory::create(['name' => 'Gestão de Contatos', 'order' => 2]);
        $catAcessos       = MenuCategory::create(['name' => 'Controle de Acessos', 'order' => 3]);
        $catAdministracao = MenuCategory::create(['name' => 'Administração do Sistema', 'order' => 4]);

        // 2. Itens - Navegação Principal
        Menu::create([
            'category_id' => $catPrincipal->id,
            'title'       => 'Dashboard',
            'url'         => '/admin/dashboard',
            'icon'        => 'fas fa-th-large',
            'order'       => 1
        ]);

        // 3. Itens - Gestão de Contatos
        Menu::create([
            'category_id' => $catGestao->id,
            'title'       => 'Leads & Mensagens',
            'url'         => '/admin/leads',
            'icon'        => 'fas fa-envelope-open-text',
            'order'       => 1
        ]);

        // 4. Itens - Controle de Acessos
        Menu::create([
            'category_id' => $catAcessos->id,
            'title'       => 'Usuários',
            'url'         => '/admin/users',
            'icon'        => 'fas fa-users',
            'order'       => 1
        ]);
 
        Menu::create([
            'category_id' => $catAcessos->id,
            'title'       => 'Perfis (Roles)',
            'url'         => '/admin/roles',
            'icon'        => 'fas fa-shield-alt',
            'order'       => 2
        ]);
 
        Menu::create([
            'category_id' => $catAcessos->id,
            'title'       => 'Permissões',
            'url'         => '/admin/permissions',
            'icon'        => 'fas fa-key',
            'order'       => 3
        ]);

        // 5. Itens - Administração do Sistema
        Menu::create([
            'category_id' => $catAdministracao->id,
            'title'       => 'Gerenciar Menus',
            'url'         => '/admin/menus',
            'icon'        => 'fas fa-bars-staggered',
            'order'       => 1
        ]);

        Menu::create([
            'category_id' => $catAdministracao->id,
            'title'       => 'Tema & Portal',
            'url'         => '/admin/portal/settings',
            'icon'        => 'fas fa-palette',
            'order'       => 2
        ]);

        Menu::create([
            'category_id' => $catAdministracao->id,
            'title'       => 'Configurações Globais',
            'url'         => '/admin/settings',
            'icon'        => 'fas fa-cog',
            'order'       => 3
        ]);

        Menu::create([
            'category_id' => $catAdministracao->id,
            'title'       => 'Logs de Auditoria',
            'url'         => '/admin/logs',
            'icon'        => 'fas fa-fingerprint',
            'order'       => 4
        ]);
    }
}
