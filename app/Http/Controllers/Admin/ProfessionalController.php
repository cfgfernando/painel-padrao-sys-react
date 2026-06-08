<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professional;
use Illuminate\Http\Request;

class ProfessionalController extends Controller
{
    public function index()
    {
        $professionals = Professional::ordered()->get();
        return view('admin.portal.professionals.index', compact('professionals'));
    }

    public function create()
    {
        return view('admin.portal.professionals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'order' => 'integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'barber_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/portal'), $filename);
            $data['image_path'] = '/images/portal/' . $filename;
        }

        $data['is_active'] = $request->has('is_active');

        Professional::create($data);

        return redirect()->route('admin.portal.professionals.index')->with('success', 'Artífice cadastrado com sucesso.');
    }

    public function edit(Professional $professional)
    {
        return view('admin.portal.professionals.edit', compact('professional'));
    }

    public function update(Request $request, Professional $professional)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'order' => 'integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'barber_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/portal'), $filename);
            $data['image_path'] = '/images/portal/' . $filename;
        }

        $data['is_active'] = $request->has('is_active');

        $professional->update($data);

        return redirect()->route('admin.portal.professionals.index')->with('success', 'Artífice atualizado com sucesso.');
    }

    public function destroy(Professional $professional)
    {
        $professional->delete();
        return redirect()->route('admin.portal.professionals.index')->with('success', 'Artífice removido com sucesso.');
    }
}
