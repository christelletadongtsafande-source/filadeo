<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Demande;

class ReponseDemandeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;
    public $messageAdmin;

    /**
     * Create a new message instance.
     */
    public function __construct(Demande $demande, $messageAdmin)
    {
        $this->demande = $demande;
        $this->messageAdmin = $messageAdmin;
    }

    public function build()
    {
        return $this->subject('Réponse à votre demande - ' . $this->demande->offre->name)
                    ->view('emails.demandes.reponse');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Réponse à votre demande - ' . $this->demande->offre->name
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.demandes.reponse',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
