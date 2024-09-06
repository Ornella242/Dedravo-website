<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Demande;
use Illuminate\Support\Facades\Mail;

class NouvelleDemande extends Notification
{
    use Queueable;
    protected $demande;
    /**
     * Create a new notification instance.
     */
    public function __construct(Demande $demande)
    {
        $this->demande = $demande;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        Mail::to('contact@criosconsulting.com');
        return (new MailMessage)
        ->subject('Nouvelle demande')
        ->view('mail.custom_notification', ['demande' => $this->demande]);
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'nameService' => $this->demande->service->nameService,
            'userName' => $this->demande->user->lastname,
            'demande_id' => $this->demande->id,
        ];
    }



}
