<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\Appointment;
use App\Services\GoogleCalendarService;

class SyncGoogleCalendarEvent implements ShouldQueue
{
    use Queueable;

    protected $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function handle(GoogleCalendarService $calendarService): void
    {
        if ($this->appointment->status === 'scheduled') {
            $calendarService->pushEvent($this->appointment);
        }
    }
}
