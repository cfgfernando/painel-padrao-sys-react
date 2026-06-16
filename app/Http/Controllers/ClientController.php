<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::query();

        if ($filter = $request->get('filter', 'active')) {
            match ($filter) {
                'active' => $query->active(),
                'inactive' => $query->inactive(),
                'vip' => $query->vip()->active(),
                'regular' => $query->regular()->active(),
                default => null,
            };
        }

        if ($search = $request->get('search')) {
            $cpfClean = preg_replace('/\D/', '', $search);
            $query->where(function ($q) use ($search, $cpfClean) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
                  
                if (!empty($cpfClean)) {
                    $q->orWhere('phone', 'LIKE', "%{$cpfClean}%");
                }
                  
                if (strlen($cpfClean) === 11) {
                    $q->orWhere('cpf_hash', Client::hashCpf($cpfClean));
                }
            });
        }

        $perPage = $request->get('per_page', 20);
        $clients = $query->orderByDesc('created_at')->paginate($perPage);

        $stats = [
            'total' => Client::active()->count(),
            'vip' => Client::active()->vip()->count(),
            'regular' => Client::active()->regular()->count(),
            'inactive' => Client::withTrashed()->whereNotNull('deleted_at')->count(),
        ];

        return view('clients.index', compact('clients', 'stats', 'filter', 'perPage'));
    }

    public function search(Request $request): JsonResponse
    {
        $search = $request->get('q', '');

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $cpfClean = preg_replace('/\D/', '', $search);

        $clients = Client::active()
            ->where(function ($q) use ($search, $cpfClean) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
                  
                if (!empty($cpfClean)) {
                    $q->orWhere('phone', 'LIKE', "%{$cpfClean}%");
                }
                  
                if (strlen($cpfClean) === 11) {
                    $q->orWhere('cpf_hash', Client::hashCpf($cpfClean));
                }
            })
            ->take(20)
            ->get(['id', 'name', 'phone', 'category']);

        return response()->json($clients);
    }

    public function qrcode(): View
    {
        $url = route('portal.register');
        return view('clients.qrcode', compact('url'));
    }

    public function create(): View
    {
        $barbers = \App\Models\Professional::active()->ordered()->get();
        return view('clients.create', compact('barbers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'required|string|max:20|unique:clients,phone',
            'cpf'                => 'required|string|max:14',
            'category'           => 'required|in:regular,vip_monthly',
            'is_active'          => 'required|boolean',
            'birthdate'          => 'nullable|date',
            'last_service_date'  => 'nullable|date',
            'favorite_barber_id' => 'nullable|exists:professionals,id',
            'lgpd_opt_in'        => 'nullable|boolean',
        ]);

        $validated['phone']    = preg_replace('/\D/', '', $validated['phone']);
        $cpfClean              = preg_replace('/\D/', '', $validated['cpf']);
        $validated['cpf']      = $cpfClean;
        $validated['cpf_hash'] = Client::hashCpf($cpfClean);
        $validated['lgpd_opt_in'] = $request->has('lgpd_opt_in');

        $client = Client::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Cliente Criado',
            'details' => "Cliente \"{$client->name}\" cadastrado como {$client->category_label}.",
        ]);

        return redirect()->route('clients.index')
            ->with('success', "Cliente \"{$client->name}\" cadastrado com sucesso!");
    }

    public function edit(Client $client): View
    {
        $barbers = \App\Models\Professional::active()->ordered()->get();
        $history = $client->tickets()
            ->with('raffle')
            ->orderByDesc('is_winner')
            ->latest()
            ->paginate(10);
        $communications = $client->communications()
            ->with('raffle')
            ->latest('sent_at')
            ->get();
        return view('clients.edit', compact('client', 'barbers', 'history', 'communications'));
    }

    public function claimPrize(\App\Models\RaffleTicket $ticket): RedirectResponse
    {
        $ticket->update(['prize_claimed_at' => now()]);
        return redirect()->back()->with('success', 'Retirada de brinde registrada com sucesso!');
    }

    public function registerConsumption(Client $client): RedirectResponse
    {
        try {
            $client->update(['last_service_date' => now()]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'Consumo Registrado',
                'details' => "Consumo de hoje (" . now()->format('d/m/Y') . ") registrado para o cliente \"{$client->name}\".",
            ]);

            $msg = "Consumo registrado com sucesso para {$client->name} hoje!";

            // Gera bilhete caso haja sorteio ativo e o cliente ainda não tenha
            $raffle = \App\Models\Raffle::active()->first();
            if ($raffle) {
                $hasTicket = \App\Models\RaffleTicket::where('raffle_id', $raffle->id)
                    ->where('client_id', $client->id)
                    ->exists();

                if (!$hasTicket) {
                    $qty = $client->category === 'vip_monthly' ? $raffle->tickets_vip : $raffle->tickets_regular;
                    $lastTicket = \App\Models\RaffleTicket::where('raffle_id', $raffle->id)->orderByDesc('index_position')->first();
                    $nextNumber = $lastTicket ? (int) substr($lastTicket->ticket_number, -4) + 1 : 1;
                    $indexPosition = $lastTicket ? $lastTicket->index_position + 1 : 0;
                    
                    $generatedMsg = [];
                    for ($i = 0; $i < $qty; $i++) {
                        $ticketNumber = 'BR-' . date('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                        \App\Models\RaffleTicket::create([
                            'raffle_id'         => $raffle->id,
                            'client_id'         => $client->id,
                            'ticket_number'     => $ticketNumber,
                            'index_position'    => $indexPosition,
                            'is_valid_for_draw' => true,
                        ]);
                        $generatedMsg[] = $ticketNumber;
                        $nextNumber++;
                        $indexPosition++;
                    }

                    $msg .= " Como o cliente consumiu, " . $qty . " bilhete(s) do sorteio foram gerados: " . implode(', ', $generatedMsg) . ".";
                } else {
                    dd("SISTEMA PARADO PARA DIAGNÓSTICO: O cliente já possui bilhete no sorteio ativo '{$raffle->title}' e a regra só permite um cadastro por sorteio. Volte e cadastre um cliente TOTALMENTE NOVO.");
                }
            } else {
                dd("SISTEMA PARADO PARA DIAGNÓSTICO: O código não encontrou NENHUM sorteio com status 'Ativo' rodando no banco de dados. O status no painel pode estar diferente do banco real.");
            }

            return redirect()->back()->with('success', $msg);

        } catch (\Throwable $e) {
            // Se algo quebrar, retorna o erro exato na tela para nós vermos!
            return redirect()->back()->with('success', "ERRO FATAL CAPTURADO: " . $e->getMessage() . " na linha " . $e->getLine());
        }
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => "required|string|max:20|unique:clients,phone,{$client->id}",
            'cpf'                => 'required|string|max:14',
            'category'           => 'required|in:regular,vip_monthly',
            'is_active'          => 'required|boolean',
            'birthdate'          => 'nullable|date',
            'last_service_date'  => 'nullable|date',
            'favorite_barber_id' => 'nullable|exists:professionals,id',
            'lgpd_opt_in'        => 'nullable|boolean',
        ]);

        $validated['phone']    = preg_replace('/\D/', '', $validated['phone']);
        $cpfClean              = preg_replace('/\D/', '', $validated['cpf']);
        $validated['cpf']      = $cpfClean;
        $validated['cpf_hash'] = Client::hashCpf($cpfClean);
        $validated['lgpd_opt_in'] = $request->has('lgpd_opt_in');

        $client->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Cliente Atualizado',
            'details' => "Cliente \"{$client->name}\" atualizado.",
        ]);

        return redirect()->route('clients.index')
            ->with('success', "Cliente \"{$client->name}\" atualizado com sucesso!");
    }

    public function destroy(Client $client): RedirectResponse
    {
        $name = $client->name;
        $client->update(['is_active' => false]);
        $client->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Cliente Excluído',
            'details' => "Cliente \"{$name}\" desativado e removido (soft delete).",
        ]);

        return redirect()->route('clients.index')
            ->with('success', "Cliente \"{$name}\" removido com sucesso.");
    }

    public function history(Client $client, Request $request)
    {
        $query = $client->tickets()->with('raffle');

        if ($request->filled('search')) {
            $query->whereHas('raffle', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('win_status') && $request->win_status !== 'all') {
            $query->where('is_winner', $request->win_status === 'winner');
        }

        if ($request->filled('claim_status') && $request->claim_status !== 'all') {
            if ($request->claim_status === 'claimed') {
                $query->whereNotNull('prize_claimed_at');
            } else {
                $query->whereNull('prize_claimed_at');
            }
        }

        $history = $query->orderByDesc('is_winner')->latest()->paginate(10);

        $communications = $client->communications()
            ->with('raffle')
            ->latest('sent_at')
            ->get();

        return view('clients.partials.history_table', compact('client', 'history', 'communications'));
    }
}
