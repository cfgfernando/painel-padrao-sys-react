<?php
$menus = \App\Models\Menu::all();
foreach($menus as $menu) {
    if (!str_starts_with($menu->url, '/admin/') && !str_starts_with($menu->url, 'http')) {
        $menu->url = '/admin/' . ltrim($menu->url, '/');
        $menu->save();
        echo "Updated: " . $menu->url . "\n";
    }
}
