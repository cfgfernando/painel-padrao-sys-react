<?php

namespace App\Http\Controllers;

use App\Models\ClientCommunication;
use App\Models\QueueNotification;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = QueueNotification::with(['client', 'raffle']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $notifications = $query->orderByDesc('created_at')->paginate(20);

        $stats = [
            'queued' => QueueNotification::queued()->count(),
            'sent' => QueueNotification::where('status', 'sent')->count(),
            'failed' => QueueNotification::failed()->count(),
            'total' => QueueNotification::count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    public function sendWhatsApp(Request $request, QueueNotification $notification): RedirectResponse
    {
        if (!$notification->client?->phone) {
            return redirect()->back()->with('error', 'Cliente sem telefone cadastrado.');
        }

        ClientCommunication::create([
            'client_id'       => $notification->client_id,
            'raffle_id'       => $notification->raffle_id,
            'notification_id' => $notification->id,
            'type'            => 'whatsapp',
            'message_sent'    => $notification->getWhatsappMessage(),
            'sent_by_user_id' => auth()->id(),
            'sent_at'         => now(),
        ]);

        return redirect()->away($notification->getWhatsappUrl());
    }

    public function retry(QueueNotification $notification): RedirectResponse
    {
        if ($notification->status !== 'failed') {
            return redirect()->back()->with('error', 'Só é possível reenviar notificações que falharam.');
        }

        $notification->update([
            'status' => 'queued',
            'error_message' => null,
        ]);

        return redirect()->back()
            ->with('success', 'Notificação reenfileirada com sucesso!');
    }
}
