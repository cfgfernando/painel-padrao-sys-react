<?php

namespace Database\Seeders;

use App\Models\PortalMenu;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class PortalMenuSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('portal_menus')->truncate();
        Schema::enableForeignKeyConstraints();

        $menus = [
            // Header Left
            ['label' => 'Serviços', 'url' => 'portal.services', 'icon' => null, 'position' => 'header_left', 'order' => 1],
            ['label' => 'Mestres', 'url' => 'portal.index', 'hash' => '#professionals', 'icon' => null, 'position' => 'header_left', 'order' => 2],
            
            // Header Right
            ['label' => 'Grooming', 'url' => 'portal.products', 'icon' => null, 'position' => 'header_right', 'order' => 1],
            ['label' => 'Vault', 'url' => 'portal.tickets', 'icon' => null, 'position' => 'header_right', 'order' => 2],
            
            // Mobile Bottom
            ['label' => 'Home', 'url' => 'portal.index', 'icon' => 'home', 'position' => 'mobile_bottom', 'order' => 1],
            ['label' => 'Serviços', 'url' => 'portal.services', 'icon' => 'content_cut', 'position' => 'mobile_bottom', 'order' => 2],
            ['label' => 'Loja', 'url' => 'portal.products', 'icon' => 'shopping_bag', 'position' => 'mobile_bottom', 'order' => 3],
            ['label' => 'Vault', 'url' => 'portal.tickets', 'icon' => 'lock', 'position' => 'mobile_bottom', 'order' => 4],
            ['label' => 'Legado', 'url' => 'portal.history', 'icon' => 'history', 'position' => 'mobile_bottom', 'order' => 5],
            
            // Footer
            ['label' => 'Heritage', 'url' => 'portal.index', 'icon' => null, 'position' => 'footer', 'order' => 1],
            ['label' => 'Serviços', 'url' => 'portal.services', 'icon' => null, 'position' => 'footer', 'order' => 2],
            ['label' => 'Grooming', 'url' => 'portal.products', 'icon' => null, 'position' => 'footer', 'order' => 3],
            ['label' => 'Vault', 'url' => 'portal.tickets', 'icon' => null, 'position' => 'footer', 'order' => 4],
        ];

        foreach ($menus as $menu) {
            $url = isset($menu['hash']) ? route($menu['url']) . $menu['hash'] : route($menu['url']);
            
            PortalMenu::create([
                'label' => $menu['label'],
                'url' => $url,
                'icon' => $menu['icon'],
                'position' => $menu['position'],
                'order' => $menu['order'],
                'is_active' => true,
                'target' => '_self'
            ]);
        }
    }
}
