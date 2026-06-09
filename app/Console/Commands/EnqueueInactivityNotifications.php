<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;
use App\Models\QueueNotification;
use Carbon\Carbon;

class EnqueueInactivityNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:inactivity';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enfileira notificações de saudade para clientes inativos há mais de 30 dias.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limitDate = Carbon::now()->subDays(30);
        
        $clients = Client::active()
            ->where('last_service_date', '<=', $limitDate)
            ->get();

        $count = 0;
        foreach ($clients as $client) {
            // Check if we haven't already sent an inactivity message recently (e.g., in the last 15 days)
            $alreadySentRecently = QueueNotification::where('client_id', $client->id)
                ->where('type', 'inactivity')
                ->where('created_at', '>=', Carbon::now()->subDays(15))
                ->exists();

            if (!$alreadySentRecently && $client->phone) {
                $days = Carbon::parse($client->last_service_date)->diffInDays(Carbon::now());
                QueueNotification::create([
                    'client_id' => $client->id,
                    'type' => 'inactivity',
                    'message' => "Olá {$client->name}! Faz {$days} dias que você não vem dar aquele trato. Que tal agendar um horário essa semana?",
                    'status' => 'queued',
                ]);
                $count++;
            }
        }

        $this->info("{$count} notificações de inatividade enfileiradas.");
    }
}
