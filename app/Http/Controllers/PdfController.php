<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function show(Transaction $transaction)
    {

        $data = [
            'record' => $transaction,
            'transaction_items' => $transaction->transactionItems, // Asumsi ada relasi hasMany ke TransactionItem
        ];

        // Konversi ukuran kertas:
        $width_mm = 58;
        $height_mm = 200; // Panjang perkiraan. Sesuaikan.
        $width_points = $width_mm * 2.83465;
        $height_points = $height_mm * 2.83465;

        // Load PDF dengan view Blade 'pdf'
        $pdf = Pdf::loadView('pdf', $data);

        // Set kertas thermal: 58mm x 200mm portrait
        $pdf->setPaper([0, 0, $width_points, $height_points], 'portrait');

        // Tampilkan di tab baru
        return $pdf->stream('struk_' . $transaction->id . '.pdf', ['Attachment' => false]);
    }
}
