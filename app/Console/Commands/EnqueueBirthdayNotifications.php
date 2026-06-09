<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;
use App\Models\QueueNotification;
use Carbon\Carbon;

class EnqueueBirthdayNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:birthday';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enfileira notificações para clientes que fazem aniversário hoje.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::now();
        
        $clients = Client::active()
            ->whereMonth('birthdate', $today->month)
            ->whereDay('birthdate', $today->day)
            ->get();

        $count = 0;
        foreach ($clients as $client) {
            // Check if not already enqueued today
            $alreadyEnqueued = QueueNotification::where('client_id', $client->id)
                ->where('type', 'birthday')
                ->whereDate('created_at', $today->toDateString())
                ->exists();

            if (!$alreadyEnqueued && $client->phone) {
                QueueNotification::create([
                    'client_id' => $client->id,
                    'type' => 'birthday',
                    'message' => "Feliz Aniversário, {$client->name}! 🎉 Venha dar um trato no visual hoje com desconto especial. Agende seu horário!",
                    'status' => 'queued',
                ]);
                $count++;
            }
        }

        $this->info("{$count} notificações de aniversário enfileiradas.");
    }
}
