<?php

namespace App\Notifications;

use App\Models\Lease;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaseAlert extends Notification
{
    use Queueable;

    /**
     * @param  'adjustment'|'guarantee'|'ending'|'overdue'|'maintenance_overdue'  $type
     */
    public function __construct(public Lease $lease, public string $type, public ?string $extra = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $property = $this->lease->property->title;

        return match ($this->type) {
            'adjustment' => (new MailMessage)
                ->subject("Reajuste do contrato de \"{$property}\" se aproxima")
                ->greeting('Reajuste de aluguel')
                ->line("O contrato de locação do imóvel \"{$property}\" tem reajuste previsto para {$this->lease->next_adjustment_at->format('d/m/Y')} (índice {$this->lease->adjustmentIndexLabel()}).")
                ->line('Providencie o cálculo e a comunicação às partes com antecedência.'),

            'guarantee' => (new MailMessage)
                ->subject("Garantia do contrato de \"{$property}\" vencendo")
                ->greeting('Garantia locatícia vencendo')
                ->line("A garantia ({$this->lease->guaranteeTypeLabel()}) do contrato de \"{$property}\" vence em {$this->lease->guarantee_expires_at->format('d/m/Y')}.")
                ->line('Verifique a renovação com o inquilino.'),

            'ending' => (new MailMessage)
                ->subject("Contrato de \"{$property}\" perto do fim")
                ->greeting('Fim de contrato se aproxima')
                ->line("O contrato de locação de \"{$property}\" termina em {$this->lease->ends_at->format('d/m/Y')}.")
                ->line('Combine com o proprietário e o inquilino sobre renovação ou desocupação.'),

            'overdue' => (new MailMessage)
                ->subject("Cobrança em atraso — \"{$property}\"")
                ->greeting('Aluguel em atraso')
                ->line("A cobrança de {$this->extra} do imóvel \"{$property}\" está em atraso desde ontem.")
                ->line('Entre em contato com o inquilino o quanto antes.'),

            'maintenance_overdue' => (new MailMessage)
                ->subject("Chamado de manutenção fora do prazo — \"{$property}\"")
                ->greeting('Chamado de manutenção atrasado')
                ->line("O chamado de manutenção \"{$this->extra}\" do imóvel \"{$property}\" passou do prazo combinado.")
                ->line('Verifique o andamento com o responsável.'),
        };
    }
}
