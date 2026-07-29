<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Exibe a lista de leads / mensagens recebidos.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Lead::query();

        if ($status && in_array($status, ['new', 'read', 'archived'])) {
            $query->where('status', $status);
        }

        $leads = $query->orderBy('created_at', 'desc')->paginate(15);
        $counts = [
            'all' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'read' => Lead::where('status', 'read')->count(),
            'archived' => Lead::where('status', 'archived')->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json(compact('leads', 'counts', 'status'));
        }

        return view('app');
    }

    /**
     * Exibe os detalhes de um lead e marca como lido.
     */
    public function show(Request $request, Lead $lead)
    {
        if ($lead->status === 'new') {
            $lead->update(['status' => 'read']);
        }

        if ($request->wantsJson()) {
            return response()->json($lead);
        }

        return view('app');
    }

    /**
     * Atualiza o status do lead (new, read, archived).
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:new,read,archived',
            'notes' => 'nullable|string',
        ]);

        $lead->update([
            'status' => $request->input('status'),
            'notes' => $request->input('notes', $lead->notes),
        ]);

        return redirect()->back()->with('success', 'Status do Lead atualizado com sucesso.');
    }

    /**
     * Remove um lead.
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('admin.leads.index')->with('success', 'Lead excluído com sucesso.');
    }
}
