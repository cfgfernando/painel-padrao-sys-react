<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\AuditService;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where(function($query) {
            $query->where('role', '!=', 'Servidor')
                  ->orWhereNull('role');
        })->with('roles')->paginate(10);

        if (request()->wantsJson()) {
            return response()->json($users);
        }

        return view('app');
    }

    public function create()
    {
        if (request()->wantsJson()) {
            $roles = Role::orderBy('order')->get();
            return response()->json($roles);
        }

        return view('app');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'array'
        ]);

        $user = clone $request;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['roles'][0] ?? 'User',
        ]);

        if (isset($validated['roles'])) {
            $user->syncRoles($validated['roles']);
        }

        AuditService::log('CREATE_USER', [
            'user_id' => $user->id,
            'name' => $user->name,
            'roles' => $validated['roles'] ?? []
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuário criado com sucesso.');
    }

    public function edit(User $user)
    {
        if (request()->wantsJson()) {
            $roles = Role::orderBy('order')->get();
            return response()->json(['user' => $user, 'roles' => $roles]);
        }
        return view('app');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'roles' => 'array'
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['roles'][0] ?? 'User',
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if (isset($validated['roles'])) {
            $user->syncRoles($validated['roles']);
        } else {
            $user->syncRoles([]);
        }

        AuditService::log('UPDATE_USER', [
            'user_id' => $user->id,
            'updated_fields' => $validated
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Você não pode excluir seu próprio usuário.');
        }

        $user->delete();

        AuditService::log('DELETE_USER', [
            'user_id' => $user->id,
            'name' => $user->name
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuário excluído com sucesso.');
    }
}
