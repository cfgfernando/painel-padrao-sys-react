<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::ordered()->paginate(20);
        return view('services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:5|max:480',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $service = Service::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Serviço Criado',
            'details' => "Serviço \"{$service->name}\" cadastrado.",
        ]);

        return redirect()->route('services.index')
            ->with('success', "Serviço \"{$service->name}\" cadastrado!");
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:5|max:480',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', "Serviço \"{$service->name}\" atualizado!");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $name = $service->name;
        $service->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Serviço Excluído',
            'details' => "Serviço \"{$name}\" removido.",
        ]);

        return redirect()->route('services.index')
            ->with('success', "Serviço \"{$name}\" removido.");
    }
}
