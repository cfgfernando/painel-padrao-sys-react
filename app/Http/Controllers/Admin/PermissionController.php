<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use App\Services\AuditService;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::paginate(20);
        if (request()->wantsJson()) {
            return response()->json($permissions);
        }
        return view('app');
    }

    public function create()
    {
        return view('app');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions',
        ]);

        $permission = Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web'
        ]);

        AuditService::log('CREATE_PERMISSION', [
            'permission_id' => $permission->id,
            'name' => $permission->name
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permissão criada com sucesso.');
    }

    public function edit(Permission $permission)
    {
        if (request()->wantsJson()) {
            return response()->json($permission);
        }
        return view('app');
    }

    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,'.$permission->id,
        ]);

        $permission->update(['name' => $validated['name']]);

        AuditService::log('UPDATE_PERMISSION', [
            'permission_id' => $permission->id,
            'name' => $permission->name
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permissão atualizada com sucesso.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        AuditService::log('DELETE_PERMISSION', [
            'permission_id' => $permission->id,
            'name' => $permission->name
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permissão excluída com sucesso.');
    }
}
