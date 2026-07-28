<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roleAdmin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $roleAdmin->description = 'Acesso total ao sistema';
        $roleAdmin->is_active = true;
        $roleAdmin->save();
        $roleAdmin->syncPermissions(Permission::all());

        $roleAdministrador = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);
        $roleAdministrador->description = 'Acesso total ao sistema (Alias)';
        $roleAdministrador->is_active = true;
        $roleAdministrador->save();
        $roleAdministrador->syncPermissions(Permission::all());

        // Garantir que todos os usuários existentes tenham acesso Admin se necessário
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'active' => true,
            ]
        );

        $admin->syncRoles([$roleAdmin, $roleAdministrador]);

        // Garantir que qualquer usuário no banco com role 'Admin' ou 'Administrador' receba as roles
        foreach (User::whereIn('role', ['Admin', 'Administrador'])->get() as $u) {
            $u->syncRoles([$roleAdmin, $roleAdministrador]);
        }
    }
}
