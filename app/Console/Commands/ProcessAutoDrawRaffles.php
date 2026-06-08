<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Raffle;
use Illuminate\Support\Facades\Log;

class ProcessAutoDrawRaffles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'raffles:auto-draw';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica e executa sorteios agendados automaticamente (Provably Fair)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $raffles = Raffle::where('status', 'active')
            ->where('is_auto_draw', true)
            ->whereNotNull('draw_scheduled_at')
            ->where('draw_scheduled_at', '<=', now())
            ->get();

        if ($raffles->isEmpty()) {
            return;
        }

        $this->info("Encontrados {$raffles->count()} sorteios agendados maduros.");

        foreach ($raffles as $raffle) {
            $this->info("Processando sorteio ID: {$raffle->id} - {$raffle->title}");

            try {
                // Passo 1: Travar Sementes (Gera o Client Seed Hash)
                $success = $raffle->lockSeeds();
                
                if (!$success) {
                    $this->error("Falha ao travar o sorteio ID: {$raffle->id}. (Sem bilhetes válidos?)");
                    Log::error("AutoDraw falhou no Lock", ['raffle_id' => $raffle->id]);
                    continue;
                }

                // Passo 2: Executa Sorteio Provably Fair
                $winner = $raffle->draw();

                if ($winner) {
                    $this->info("Sorteio {$raffle->id} finalizado com sucesso. Vencedor ID: {$winner->client_id} / Bilhete: {$winner->ticket_number}");
                    Log::info("AutoDraw Concluído", ['raffle_id' => $raffle->id, 'winner' => $winner->id]);
                } else {
                    $this->error("Sorteio travou, mas draw() retornou nulo. ID: {$raffle->id}");
                }
            } catch (\Exception $e) {
                $this->error("Erro crítico processando sorteio ID {$raffle->id}: {$e->getMessage()}");
                Log::error("AutoDraw Exception", ['raffle_id' => $raffle->id, 'error' => $e->getMessage()]);
            }
        }
    }
}
