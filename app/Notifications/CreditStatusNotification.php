<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreditStatusNotification extends Notification
{
    use Queueable;

    protected $credit;
    protected $status;

    public function __construct($credit, $status)
    {
        $this->credit = $credit;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = $this->status === 'approved' ? 'approuvé' : 'rejeté';
        
        return (new MailMessage)
                    ->subject("Mise à jour de votre demande de crédit - " . $this->credit->credit_number)
                    ->line("Votre demande de crédit {$this->credit->credit_number} a été {$statusLabel}.")
                    ->action('Voir Détails', url('/credits/' . $this->credit->id))
                    ->line('Merci de votre confiance !');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'credit_id' => $this->credit->id,
            'credit_number' => $this->credit->credit_number,
            'status' => $this->status,
            'message' => "Votre demande de crédit {$this->credit->credit_number} a été " . ($this->status === 'approved' ? 'approuvée' : 'rejetée'),
        ];
    }
}
