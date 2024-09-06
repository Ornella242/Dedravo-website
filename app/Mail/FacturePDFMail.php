<?php

namespace App\Mail;

use App\Models\Facture;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class FacturePDFMail extends Mailable
{
    use Queueable, SerializesModels;

    public $facture;
    protected $pdfFilePath;

    /**
     * Create a new message instance.
     *
     * @param Facture $facture
     * @param string $pdfFilePath
     */
    public function __construct(Facture $facture, string $pdfFilePath)
    {
        $this->facture = $facture;
        $this->pdfFilePath = $pdfFilePath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $pdfFileName = basename($this->pdfFilePath);

        return $this->subject('Facture')
                    ->view('emails.facture')
                    ->attach($this->pdfFilePath, [
                        'as' => $pdfFileName,
                        'mime' => 'application/pdf',
                    ])
                    ->with([
                        'pdfFileName' => $pdfFileName,
                        'pdfFilePath' => $this->pdfFilePath,
                    ]);
    }
}
