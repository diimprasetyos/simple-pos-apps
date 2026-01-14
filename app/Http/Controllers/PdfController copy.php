<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    // public function show(Transaction $transaction)
    // {
    //     // Ensure relationship is loaded
    //     $transaction->load('items.product');

    //     $pdf = Pdf::loadView('pdf', [
    //         'record' => $transaction,
    //     ]);

    //     return $pdf->stream('receipt-' . $transaction->id . '.pdf');
    // }
    // public function show(Transaction $transaction)
    // {
    //     $filename = 'receipt-' . $transaction->id . '.pdf';

    //     return Pdf::loadView('pdf', ['record' => $transaction])
    //         ->stream($filename, ['Attachment' => false]);
    // }
    public function show(Transaction $transaction)
    {
        return view('pdf', ['record' => $transaction]);
    }
}
