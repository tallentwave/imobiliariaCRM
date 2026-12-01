<?php

namespace App\Notifications;

use App\Models\DossierItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DossierExpiryAlert extends Notification
{
    use Queueable;

    public function __construct(public DossierItem $item) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $property = $this->item->dossier->property->title;

        return (new MailMessage)
            ->subject("Documento do dossiê vencendo — \"{$property}\"")
            ->greeting('Certidão do dossiê vencendo')
            ->line("O item \"{$this->item->typeLabel()}\" do dossiê de \"{$property}\" vence em {$this->item->expires_at->format('d/m/Y')}.")
            ->line('Providencie a renovação para não perder o selo de imóvel verificado.')
            ->action('Abrir dossiê', route('admin.properties.dossier.show', $this->item->dossier->property));
    }
}
