<?php

namespace App\Service;

use App\Entity\Guest;
use Dompdf\Dompdf;
use Dompdf\Options;

class PdfService
{
    public function generateTicket(Guest $guest, string $qrCodeBase64): string
    {
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .ticket { border: 3px solid #003366; padding: 20px; border-radius: 10px; }
                .header { background-color: #003366; color: white; padding: 15px; text-align: center; }
                .header h1 { margin: 0; font-size: 24px; }
                .content { padding: 20px; }
                .ticket-number { font-size: 22px; font-weight: bold; color: #003366; text-align: center; margin: 20px 0; }
                .info-row { margin: 10px 0; font-size: 14px; }
                .label { font-weight: bold; color: #003366; }
                .qr-code { text-align: center; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="ticket">
                <div class="header">
                    <h1>ISM Data Science Institute</h1>
                    <p>Summit Registration Ticket</p>
                </div>
                <div class="content">
                    <div class="ticket-number">' . $guest->getTicketNumber() . '</div>
                    <div class="info-row"><span class="label">Name:</span> ' . $guest->getFirstName() . ' ' . $guest->getLastName() . '</div>
                    <div class="info-row"><span class="label">Email:</span> ' . $guest->getEmail() . '</div>
                    <div class="info-row"><span class="label">Phone:</span> ' . ($guest->getPhone() ?? 'N/A') . '</div>
                    <div class="info-row"><span class="label">Meal Preference:</span> ' . ($guest->getMealPreference() ?? 'Standard') . '</div>
                    <div class="qr-code">
                        <img src="' . $qrCodeBase64 . '" width="150" height="150" />
                        <p>Scan for check-in</p>
                    </div>
                </div>
            </div>
        </body>
        </html>';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        return $dompdf->output();
    }
}