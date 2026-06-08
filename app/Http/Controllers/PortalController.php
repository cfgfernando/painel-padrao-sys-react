<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use App\Models\Raffle;
use App\Models\Client;
use App\Models\RaffleTicket;
use App\Models\PortalSetting;
use App\Models\Professional;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

class PortalController extends Controller
{
    public function __construct()
    {
        try {
            ViewFacade::share('settings', PortalSetting::all()->keyBy('key'));
            ViewFacade::share('portalMenus', \App\Models\PortalMenu::active()->ordered()->get()->groupBy('position'));
        } catch (\Exception $e) {
            ViewFacade::share('settings', collect());
            ViewFacade::share('portalMenus', collect());
        }
    }
    public function index(): View
    {
        $services = Service::active()->ordered()->take(6)->get();
        $products = Product::active()->ordered()->take(6)->get();
        $activeRaffle = Raffle::active()->first();
        $professionals = Professional::active()->ordered()->get();

        return view('portal.index', compact('services', 'products', 'activeRaffle', 'professionals'));
    }

    public function services(Request $request): View
    {
        $services = Service::active()->ordered()->get();
        if ($request->header('HX-Request')) {
            return view('portal.partials.services_list', compact('services'));
        }
        return view('portal.services', compact('services'));
    }

    public function products(Request $request): View
    {
        $products = Product::active()->ordered()->get();
        if ($request->header('HX-Request')) {
            return view('portal.partials.products_list', compact('products'));
        }
        return view('portal.products', compact('products'));
    }

    public function checkTickets(Request $request): View
    {
        $tickets      = collect();
        $phone        = null;
        $client       = null;
        $activeRaffle = null;

        $hasCpf   = $request->filled('cpf');
        $hasPhone = $request->filled('phone');

        if ($request->isMethod('post') && ($hasCpf || $hasPhone)) {

            if ($hasCpf) {
                // Busca explícita por CPF (aba CPF)
                $cpfDigits = preg_replace('/\D/', '', $request->input('cpf'));
                $client    = Client::byCpf($cpfDigits)->first();

            } elseif ($hasPhone) {
                // Busca por telefone (aba Celular) ou via GET query string
                $phoneDigits = preg_replace('/\D/', '', $request->input('phone'));

                // Se tiver 11 dígitos e não parecer celular (sem DDD), tentar CPF também
                $client = Client::where('phone', $phoneDigits)->first();

                if (!$client && strlen($phoneDigits) === 11) {
                    // Fallback: tentar como CPF
                    $client = Client::byCpf($phoneDigits)->first();
                }
            }

            if ($client) {
                $phone        = $client->formatted_phone;
                $activeRaffle = Raffle::active()->first();

                if ($activeRaffle) {
                    $tickets = RaffleTicket::where('client_id', $client->id)
                        ->where('raffle_id', $activeRaffle->id)
                        ->get();
                }
            }

        } elseif ($request->isMethod('get') && $request->filled('phone')) {
            // Suporte a link direto ?phone=XXXXX (redirect após cadastro)
            $phoneDigits = preg_replace('/\D/', '', $request->input('phone'));
            $client      = Client::where('phone', $phoneDigits)->first();

            if ($client) {
                $phone        = $client->formatted_phone;
                $activeRaffle = Raffle::active()->first();

                if ($activeRaffle) {
                    $tickets = RaffleTicket::where('client_id', $client->id)
                        ->where('raffle_id', $activeRaffle->id)
                        ->get();
                }
            }
        }

        if ($request->header('HX-Request')) {
            return view('portal.partials.tickets_list', compact('tickets', 'phone', 'client', 'activeRaffle'));
        }

        return view('portal.tickets', compact('tickets', 'phone', 'client', 'activeRaffle'));
    }

    public function registerForm(): View
    {
        $barbers = \App\Models\Professional::active()->ordered()->get();
        return view('portal.register', compact('barbers'));
    }

    public function registerClient(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'required|string|max:20',
            'cpf'                => 'required|string|max:14',
            'birth_date'         => 'nullable|date',
            'favorite_barber_id' => 'nullable|exists:professionals,id',
            'lgpd_consent'       => 'required|accepted',
        ]);

        $phoneNum = preg_replace('/\D/', '', $request->phone);
        $cpfClean = preg_replace('/\D/', '', $request->cpf);

        // Validação do CPF (deve ter 11 dígitos)
        if (strlen($cpfClean) !== 11) {
            return back()->withErrors(['cpf' => 'CPF inválido. Informe os 11 dígitos.'])->withInput();
        }

        $cpfHash = Client::hashCpf($cpfClean);

        // 1º Verificar duplicata por CPF
        if (Client::where('cpf_hash', $cpfHash)->exists()) {
            return back()->withErrors([
                'cpf' => 'CPF já cadastrado. Consulte seus bilhetes pelo telefone ou pelo número do CPF.',
            ])->withInput();
        }

        // 2º Verificar duplicata por telefone
        $client = Client::where('phone', $phoneNum)->first();

        if ($client) {
            // Cliente já existe pelo telefone — apenas gera bilhete se elegivel
        } else {
            $client = Client::create([
                'name'               => $request->name,
                'phone'              => $phoneNum,
                'cpf'                => $cpfClean,
                'cpf_hash'           => $cpfHash,
                'category'           => 'regular',
                'birthdate'          => $request->birth_date,
                'favorite_barber_id' => $request->favorite_barber_id,
                'lgpd_opt_in'        => true,
                'is_active'          => true,
            ]);

            // Notifica admins
            $admins = \App\Models\User::role('Administrador')->get();
            if ($admins->count() > 0) {
                \Illuminate\Support\Facades\Notification::send(
                    $admins,
                    new \App\Notifications\NewClientRegisteredNotification($client)
                );
            }
        }

        // Tenta gerar bilhete se houver sorteio ativo
        $raffle        = Raffle::active()->first();
        $ticketMsg     = 'Cadastro realizado com sucesso!';
        $ticketNumber  = null;
        $raffleTitle   = null;
        $prizeName     = null;

        if ($raffle) {
            $raffleTitle = $raffle->title;
            $prizeName   = $raffle->prize_name;

            $hasTicket = RaffleTicket::where('raffle_id', $raffle->id)
                ->where('client_id', $client->id)
                ->exists();

            if (!$hasTicket) {
                $lastTicket    = RaffleTicket::where('raffle_id', $raffle->id)->orderByDesc('index_position')->first();
                $nextNumber    = $lastTicket ? (int) substr($lastTicket->ticket_number, -4) + 1 : 1;
                $indexPosition = $lastTicket ? $lastTicket->index_position + 1 : 0;
                $ticketNumber  = 'BR-' . date('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                RaffleTicket::create([
                    'raffle_id'         => $raffle->id,
                    'client_id'         => $client->id,
                    'ticket_number'     => $ticketNumber,
                    'index_position'    => $indexPosition,
                    'is_valid_for_draw' => true,
                ]);
                $ticketMsg = 'Cadastro realizado! Seu número da sorte é o ' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            } else {
                $ticketMsg = 'Você já possui um bilhete neste sorteio ativo.';
            }
        }

        return redirect()->route('portal.index')->with([
            'success'       => $ticketMsg,
            'ticket_number' => $ticketNumber,
            'raffle_title'  => $raffleTitle,
            'prize_name'    => $prizeName,
        ]);
    }

    public function history(): View
    {
        $raffles = Raffle::finished()
            ->with(['winnerTicket.client'])
            ->orderByDesc('drawn_at')
            ->paginate(12);

        return view('portal.history', compact('raffles'));
    }
}
