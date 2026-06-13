<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['client', 'professional', 'service'])
            ->orderBy('scheduled_at', 'asc')
            ->whereDate('scheduled_at', '>=', now()->startOfDay())
            ->paginate(50);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $clients = Client::active()->orderBy('name')->get();
        $professionals = Professional::active()->orderBy('name')->get();
        $services = Service::active()->ordered()->get();

        return view('appointments.create', compact('clients', 'professionals', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'professional_id' => 'required|exists:professionals,id',
            'service_id' => 'required|exists:services,id',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ]);

        $service = Service::find($validated['service_id']);
        $validated['price'] = $service->price;
        $validated['status'] = 'scheduled';

        $appointment = Appointment::create($validated);

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento criado com sucesso!');
    }

    public function edit(Appointment $appointment)
    {
        $clients = Client::active()->orderBy('name')->get();
        $professionals = Professional::active()->orderBy('name')->get();
        $services = Service::active()->ordered()->get();

        return view('appointments.edit', compact('appointment', 'clients', 'professionals', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'professional_id' => 'required|exists:professionals,id',
            'service_id' => 'required|exists:services,id',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($appointment->service_id != $validated['service_id']) {
            $service = Service::find($validated['service_id']);
            $validated['price'] = $service->price;
        }

        $appointment->update($validated);

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento cancelado com sucesso!');
    }
}
