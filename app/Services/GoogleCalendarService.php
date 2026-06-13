<?php

namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use App\Models\GoogleCalendarSync;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setApplicationName(config('app.name'));
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(route('google.calendar.callback'));
        $this->client->setScopes(Google_Service_Calendar::CALENDAR);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('select_account consent');
    }

    public function getAuthUrl()
    {
        return $this->client->createAuthUrl();
    }

    public function authenticate($code, $professionalId)
    {
        $token = $this->client->fetchAccessTokenWithAuthCode($code);
        if (isset($token['error'])) {
            Log::error('Google Calendar Auth Error', $token);
            return false;
        }

        $sync = GoogleCalendarSync::updateOrCreate(
            ['professional_id' => $professionalId],
            [
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'expires_at' => Carbon::now()->addSeconds($token['expires_in']),
                'calendar_id' => 'primary', // Default
            ]
        );

        return $sync;
    }

    protected function setTokenForProfessional($professionalId)
    {
        $sync = GoogleCalendarSync::where('professional_id', $professionalId)->first();
        if (!$sync) return false;

        $this->client->setAccessToken($sync->access_token);

        if ($this->client->isAccessTokenExpired()) {
            if ($sync->refresh_token) {
                $newToken = $this->client->fetchAccessTokenWithRefreshToken($sync->refresh_token);
                $sync->update([
                    'access_token' => $newToken['access_token'],
                    'expires_at' => Carbon::now()->addSeconds($newToken['expires_in']),
                ]);
            } else {
                return false;
            }
        }

        return $sync;
    }

    public function pushEvent(Appointment $appointment)
    {
        $sync = $this->setTokenForProfessional($appointment->professional_id);
        if (!$sync) return;

        $service = new Google_Service_Calendar($this->client);
        
        $event = new Google_Service_Calendar_Event([
            'summary' => 'Agendamento: ' . $appointment->client->name,
            'description' => "Serviço: {$appointment->service->name}\nPreço: {$appointment->price}\n" . $appointment->notes,
            'start' => [
                'dateTime' => $appointment->scheduled_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ],
            'end' => [
                'dateTime' => $appointment->scheduled_at->addMinutes($appointment->service->duration_minutes)->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ],
        ]);

        try {
            $service->events->insert($sync->calendar_id, $event);
            Log::info("Event pushed to Google Calendar for Appointment ID {$appointment->id}");
        } catch (\Exception $e) {
            Log::error("Failed to push event to Google Calendar: " . $e->getMessage());
        }
    }
}
