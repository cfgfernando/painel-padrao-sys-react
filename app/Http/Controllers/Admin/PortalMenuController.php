<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalMenu;
use Illuminate\Http\Request;

class PortalMenuController extends Controller
{
    public function index()
    {
        $menus = PortalMenu::ordered()->get();
        return view('admin.portal.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.portal.menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'position' => 'required|in:header_left,header_right,mobile_bottom,footer',
            'order' => 'required|integer',
            'is_active' => 'boolean',
            'target' => 'required|in:_self,_blank',
        ]);

        $validated['is_active'] = $request->has('is_active');

        PortalMenu::create($validated);

        return redirect()->route('admin.portal.menus.index')
            ->with('success', 'Menu criado com sucesso!');
    }

    public function edit(PortalMenu $menu)
    {
        return view('admin.portal.menus.create', compact('menu'));
    }

    public function update(Request $request, PortalMenu $menu)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'position' => 'required|in:header_left,header_right,mobile_bottom,footer',
            'order' => 'required|integer',
            'is_active' => 'boolean',
            'target' => 'required|in:_self,_blank',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $menu->update($validated);

        return redirect()->route('admin.portal.menus.index')
            ->with('success', 'Menu atualizado com sucesso!');
    }

    public function destroy(PortalMenu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.portal.menus.index')
            ->with('success', 'Menu removido com sucesso!');
    }
}
