<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

Carbon::setLocale('id');

use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class PrintController extends Controller
{
    public function printStruk($id)
    {
        // Ambil transaksi kamu
        $transaction = \App\Models\Transaction::with('items.product')->findOrFail($id);

        try {
            // Ganti sesuai nama printer di Windows
            $connector = new WindowsPrintConnector("POS-58");

            $printer = new Printer($connector);

            // Contoh struk
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("TOKO FUAD FROZEN FOOD\n");
            $printer->feed();

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Tanggal: " . Carbon::now()->translatedFormat('d F Y H:i') . "\n");
            $printer->text("ID: #" . $transaction->id . "\n");

            foreach ($transaction->items as $index => $item) {
                $totalWidth = 32;
                $rightWidth = 10;
                $leftWidth = $totalWidth - $rightWidth;

                $line1 = sprintf(
                    "%-{$leftWidth}s%{$rightWidth}s",
                    ($index + 1) . '. ' . $item->product->product_name,
                    'Rp ' . number_format($item->total_price, 0, ',', '.')
                );
                $printer->text($line1 . "\n");

                $line2 = '   ' . $item->quantity . ' x Rp ' . number_format($item->price, 0, ',', '.');
                $printer->text($line2 . "\n");

            }

            $printer->text("TOTAL: Rp " . number_format($transaction->total_amount) . "\n");
            $printer->text("BAYAR (CASH): Rp " . number_format($transaction->paid_amount) . "\n");
            $printer->text("KEMBALIAN: Rp " . number_format($transaction->change_amount) . "\n");
            $printer->feed(2);
            $printer->text("Terimakasih Telah Berbelanja\n");
            $printer->feed(2);

            $printer->cut();

            $printer->close();

            return "Struk berhasil dicetak!";
        } catch (\Exception $e) {
            return "Gagal mencetak: " . $e->getMessage();
        }
    }
}
