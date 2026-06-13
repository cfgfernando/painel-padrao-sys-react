<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Jobs\SyncGoogleCalendarEvent;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        SyncGoogleCalendarEvent::dispatch($appointment);
    }

    public function updated(Appointment $appointment): void
    {
        SyncGoogleCalendarEvent::dispatch($appointment);
    }


    /**
     * Handle the Appointment "deleted" event.
     */
    public function deleted(Appointment $appointment): void
    {
        //
    }

    /**
     * Handle the Appointment "restored" event.
     */
    public function restored(Appointment $appointment): void
    {
        //
    }

    /**
     * Handle the Appointment "force deleted" event.
     */
    public function forceDeleted(Appointment $appointment): void
    {
        //
    }
}
