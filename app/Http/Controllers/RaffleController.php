<?php

namespace App\Http\Controllers;

use App\Models\Raffle;
use App\Models\Client;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class RaffleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Raffle::withCount(['tickets' => function($q) {
            $q->where('is_valid_for_draw', true);
        }]);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $raffles = $query->orderByDesc('created_at')->paginate(15);

        $stats = [
            'draft' => Raffle::draft()->count(),
            'active' => Raffle::active()->count(),
            'finished' => Raffle::finished()->count(),
        ];

        return view('raffles.index', compact('raffles', 'stats'));
    }

    public function show(Raffle $raffle): View
    {
        $raffle->load(['tickets.client', 'winnerTicket.client', 'auditLogs' => function($q) {
            $q->orderByDesc('created_at');
        }]);
        $ticketCount = $raffle->tickets()->where('is_valid_for_draw', true)->count();
        $clientCount = $raffle->tickets()->where('is_valid_for_draw', true)->distinct('client_id')->count('client_id');

        return view('raffles.show', compact('raffle', 'ticketCount', 'clientCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prize_name' => 'required|string|max:255',
            'prize_description' => 'nullable|string',
            'tickets_vip' => 'nullable|integer|min:1',
            'tickets_regular' => 'nullable|integer|min:1',
            'qualification_days_limit' => 'nullable|integer|min:1',
            'winner_cooldown_months' => 'nullable|integer|min:1',
            'is_auto_draw' => 'nullable|in:on,1,true',
            'draw_scheduled_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'image' => 'nullable|image|max:10240',
        ]);

        $validated['is_auto_draw'] = $request->has('is_auto_draw');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (!$file->isValid()) {
                return redirect()->back()->withInput()->withErrors(['image' => 'O upload falhou. Erro interno do PHP: ' . $file->getError()]);
            }
            try {
                $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/raffles'), $filename);
                $validated['image_path'] = 'raffles/' . $filename;
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Falha ao salvar o arquivo no servidor: ' . $e->getMessage()]);
            }
        }

        if (empty($validated['tickets_vip'])) $validated['tickets_vip'] = 3;
        if (empty($validated['tickets_regular'])) $validated['tickets_regular'] = 1;

        $raffle = Raffle::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Sorteio Criado',
            'details' => "Campanha Provably Fair \"{$raffle->title}\" criada.",
        ]);

        return redirect()->route('raffles.show', $raffle)
            ->with('success', "Campanha \"{$raffle->title}\" criada com sucesso!");
    }

    public function update(Request $request, Raffle $raffle): RedirectResponse
    {
        if (in_array($raffle->status, ['closed', 'finished'])) {
            return redirect()->back()->with('error', 'Não é possível editar um sorteio travado/finalizado.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prize_name' => 'required|string|max:255',
            'prize_description' => 'nullable|string',
            'tickets_vip' => 'required|integer|min:1',
            'tickets_regular' => 'required|integer|min:1',
            'qualification_days_limit' => 'nullable|integer|min:1',
            'winner_cooldown_months' => 'nullable|integer|min:1',
            'is_auto_draw' => 'nullable|in:on,1,true',
            'draw_scheduled_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'image' => 'nullable|image|max:10240',
        ]);

        $validated['is_auto_draw'] = $request->has('is_auto_draw');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (!$file->isValid()) {
                return redirect()->back()->withInput()->withErrors(['image' => 'O upload falhou. Erro interno do PHP: ' . $file->getError()]);
            }
            try {
                $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public/raffles'), $filename);
                $validated['image_path'] = 'raffles/' . $filename;
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Falha ao salvar o arquivo no servidor: ' . $e->getMessage()]);
            }
        }

        $raffle->update($validated);

        return redirect()->route('raffles.show', $raffle)
            ->with('success', 'Configurações atualizadas com sucesso!');
    }

    public function destroy(Raffle $raffle): RedirectResponse
    {
        if ($raffle->status !== 'draft') {
            return redirect()->back()->with('error', 'Só é possível excluir sorteios em modo rascunho.');
        }

        $title = $raffle->title;
        $raffle->tickets()->delete();
        $raffle->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Sorteio Excluído',
            'details' => "Campanha \"{$title}\" excluída.",
        ]);

        return redirect()->route('raffles.index')
            ->with('success', "Campanha \"{$title}\" excluída.");
    }

    public function activate(Raffle $raffle): RedirectResponse
    {
        if ($raffle->status !== 'draft') {
            return redirect()->back()->with('error', 'Só é possível ativar sorteios em rascunho.');
        }

        $raffle->update([
            'status' => 'active',
            'starts_at' => $raffle->starts_at ?? now(),
        ]);
        $count = $raffle->distributeTickets();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Sorteio Ativado',
            'details' => "Campanha \"{$raffle->title}\" ativada. {$count} bilhetes gerados.",
        ]);

        return redirect()->route('raffles.show', $raffle)
            ->with('success', "Lote gerado! {$count} bilhetes distribuídos.");
    }

    public function regenerate(Raffle $raffle): RedirectResponse
    {
        if ($raffle->status !== 'active') {
            return redirect()->back()->with('error', 'Só é possível regenerar bilhetes de sorteios ativos (não travados).');
        }

        $count = $raffle->regenerateTickets();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Bilhetes Regenerados',
            'details' => "Campanha \"{$raffle->title}\": Lote regenerado, {$count} bilhetes totais.",
        ]);

        return redirect()->route('raffles.show', $raffle)
            ->with('success', "Lote de bilhetes atualizado! ({$count} bilhetes)");
    }

    public function lock(Raffle $raffle): RedirectResponse
    {
        if ($raffle->status !== 'active') {
            return redirect()->back()->with('error', 'Sorteio já travado ou não ativado.');
        }

        $success = $raffle->lockSeeds();

        if (!$success) {
            return redirect()->back()->with('error', 'Erro ao assinar sorteio (sem bilhetes).');
        }

        return redirect()->route('raffles.show', $raffle)
            ->with('success', "Sorteio assinado e travado! Hash do cliente gerado com sucesso.");
    }

    public function draw(Raffle $raffle): JsonResponse
    {
        if ($raffle->status !== 'closed') {
            return response()->json(['error' => 'Sorteio precisa estar assinado (travado) antes do sorteio oficial.'], 400);
        }

        $winner = $raffle->draw();

        if (!$winner) {
            return response()->json(['error' => 'Nenhum bilhete válido para sortear.'], 400);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Sorteio Realizado (Provably Fair)',
            'details' => "Campanha \"{$raffle->title}\" sorteada. Ganhador: {$winner->client->name}. Hash: {$raffle->fresh()->final_audit_hash}",
        ]);

        return response()->json([
            'success' => true,
            'winner_name' => $winner->client->name,
            'ticket_number' => $winner->ticket_number,
            'final_audit_hash' => $raffle->final_audit_hash,
        ]);
    }

    public function drawAnimation(Raffle $raffle): JsonResponse
    {
        $names = $raffle->tickets()
            ->where('is_valid_for_draw', true)
            ->with('client:id,name')
            ->get()
            ->pluck('client.name')
            ->unique()
            ->values()
            ->toArray();

        shuffle($names);

        // Fallback names in case of very few clients
        if (count($names) < 10) {
            $fillerNames = ['Buscando...', 'Calculando hash...', 'Embaralhando...', 'Processando...'];
            $names = array_merge($names, $fillerNames);
            shuffle($names);
        }

        return response()->json([
            'names' => $names,
            'total_tickets' => $raffle->tickets()->where('is_valid_for_draw', true)->count(),
        ]);
    }
}
