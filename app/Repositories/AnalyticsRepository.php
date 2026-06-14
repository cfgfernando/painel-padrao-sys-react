<?php

namespace App\Repositories;

use App\Models\Client;
use App\Models\Raffle;
use App\Models\RaffleTicket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsRepository
{
    public function getTotalClients()
    {
        return Client::count();
    }

    public function getNewClientsCountBetween(Carbon $start, Carbon $end)
    {
        return Client::whereBetween('created_at', [$start, $end])->count();
    }

    public function getTotalRaffles()
    {
        return Raffle::count();
    }

    public function getTotalTickets()
    {
        return RaffleTicket::count();
    }

    public function getTicketsByRaffle()
    {
        return Raffle::withCount('tickets')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get()
            ->map(function ($item) {
                return [
                    'raffle_name' => $item->title ?? 'Sorteio #' . $item->id,
                    'tickets_count' => $item->tickets_count,
                    'status' => $item->status,
                ];
            })
            ->toArray();
    }

    public function getClientsGrowthData(Carbon $start, Carbon $end)
    {
        // Evolução de cadastros de clientes
        $clients = DB::table('clients')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(id) as count')
            )
            ->whereBetween('created_at', [$start, $end])
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();

        return json_decode(json_encode($clients), true);
    }
}
