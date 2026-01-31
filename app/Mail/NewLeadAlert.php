<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewLeadAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function build()
    {
        return $this->subject('🔥 Novo Lead: ' . $this->lead->name)
                    ->html("
                        <h2>Novo Lead Chegando!</h2>
                        <p><strong>Nome:</strong> {$this->lead->name}</p>
                        <p><strong>WhatsApp:</strong> {$this->lead->phone}</p>
                        <p><strong>E-mail:</strong> {$this->lead->email}</p>
                        <hr>
                        <p><strong>Origem (UTM Source):</strong> {$this->lead->utm_source}</p>
                        <p><strong>Campanha:</strong> {$this->lead->utm_campaign}</p>
                        <p><strong>Conteúdo:</strong> {$this->lead->utm_content}</p>
                    ");
    }
}