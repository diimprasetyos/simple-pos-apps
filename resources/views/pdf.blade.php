<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>
    <style>
        /*
         * PERHATIAN PENTING:
         * Aturan @media print { @page { size: ... } } ini BUKAN untuk Dompdf.
         * Dompdf mengabaikan aturan @page di CSS. Ukuran kertas diatur di PHP Controller
         * menggunakan `Pdf::setOptions(['defaultPaperSize' => [...]]);`.
         * Hapus bagian ini atau biarkan saja (tidak akan berpengaruh pada Dompdf).
         */
        @media print {
            /* Aturan ini akan diabaikan oleh Dompdf. Jangan andalkan ini. */
            @page {
                size: 58mm 150mm; /* Contoh ukuran untuk browser print dialog */
                margin: 2mm;
            }
            html, body {
                width: 58mm;
                /* Hapus height: 150mm; karena thermal printer tingginya auto. */
                /* overflow: hidden; ini juga tidak perlu, biarkan konten mengalir */
                font-family: 'Courier New', monospace;
                font-size: 9pt;
                line-height: 1.2;
                margin: 0;
                padding: 0;
            }
        }

        /* --- Global Styling untuk Dompdf --- */
        html, body {
            /* Dompdf akan merender berdasarkan lebar yang ditentukan di PHP controller. */
            /* Jadi width: 58mm; di sini hanyalah indikasi, bukan penentu mutlak. */
            /* Margin 0 dan padding 0 sangat penting untuk menghindari pemanjangan. */
            width: 100%; /* Gunakan 100% agar fleksibel dengan ukuran kertas dari controller */
            margin: 0;
            padding: 0;
            font-family: 'Courier New', monospace; /* Font yang cocok untuk thermal */
            font-size: 8pt; /* Turunkan ukuran font sedikit lagi (dari 9pt ke 8pt) */
            line-height: 1.1; /* Jarak baris lebih rapat */
            box-sizing: border-box; /* Pastikan padding & border masuk dalam lebar elemen */
            word-wrap: break-word; /* Paksa teks panjang pindah baris */
            overflow-wrap: break-word; /* Standar modern untuk word-wrap */
            -webkit-hyphens: auto; /* Untuk hyphenation jika diperlukan */
            -ms-hyphens: auto;
            hyphens: auto;
        }

        /* Kelas utilitas untuk perataan teks */
        .center { text-align: center !important; }
        .right { text-align: right !important; }
        .left { text-align: left !important; }

        /* --- Header --- */
        .header-shop-name {
            font-size: 10pt; /* Ukuran font judul toko lebih kecil (dari 12pt ke 10pt) */
            font-weight: bold;
            margin-bottom: 1mm; /* Kurangi margin */
        }
        .header-contact {
            font-size: 7pt; /* Ukuran font kontak lebih kecil (dari 8pt ke 7pt) */
            margin-bottom: 1mm; /* Kurangi margin */
        }

        /* --- Divider --- */
        .divider {
            border-top: 1px dashed #000;
            margin: 2mm 0; /* Kurangi margin vertikal */
            width: 100%; /* Pastikan divider mengambil lebar penuh */
        }

        /* --- Transaction Info --- */
        .transaction-info {
            display: flex;
            justify-content: space-between;
            font-size: 7pt; /* Ukuran font info transaksi lebih kecil (dari 8pt ke 7pt) */
            margin-bottom: 2mm; /* Kurangi margin */
        }
        /* Penting: Pastikan tidak ada teks yang terlalu panjang di sini */

        /* --- Item Rows (Dua Baris per Item) --- */
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1mm; /* Jarak antar item lebih rapat */
            line-height: 1; /* Rapat sekali */
        }
        .item-details {
            flex: 1; /* Mengambil ruang tersisa */
            max-width: 70%; /* Batasi lebar untuk deskripsi item */
            padding-right: 2mm; /* Sedikit padding agar tidak mepet total */
            font-size: 8pt;
        }
        .item-total {
            text-align: right;
            min-width: 30%; /* Beri min-width untuk total harga */
            font-size: 8pt;
        }
        /* Baris kedua untuk qty x price */
        .item-row.qty-price-row { /* Menambahkan class baru untuk membedakan */
            font-size: 7pt; /* Ukuran font lebih kecil */
            margin-top: -0.5mm; /* Tarik sedikit ke atas agar lebih rapat dengan baris item sebelumnya */
            padding-left: 5mm; /* Indentasi sedikit */
            justify-content: flex-start; /* Untuk kasus jika ingin mepet kiri */
        }
        .item-row.qty-price-row .item-details {
            flex: none; /* Jangan biarkan flex mengambil semua ruang */
            max-width: 100%; /* Gunakan lebar penuh yang tersedia untuk teks ini */
        }


        /* --- Total Quantity --- */
        .total-qty {
            border-top: 1px dashed #000;
            margin-top: 3mm; /* Kurangi margin */
            padding-top: 2mm; /* Kurangi padding */
            font-size: 7pt; /* Ukuran font lebih kecil */
        }

        /* --- Summary Rows (Total, Bayar, Kembali) --- */
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5mm; /* Jarak antar baris summary */
            font-size: 8pt;
            line-height: 1.1;
        }
        .summary-row .left {
            flex: 1; /* Biarkan mengambil ruang yang tersisa */
            padding-right: 3mm;
        }
        .summary-row .right {
            min-width: 40%; /* Beri min-width untuk nilai uang */
        }
        .summary-row strong {
            font-size: 9pt; /* Total bisa sedikit lebih besar */
        }

        /* --- Thank You Message --- */
        .thank-you {
            margin-top: 5mm; /* Kurangi margin atas */
            font-size: 7pt; /* Ukuran font lebih kecil */
            text-align: center;
        }

        /* --- DEBUGGING AIDS (Hapus setelah masalah teratasi) --- */
        /* * { border: 0.1px solid red !important; } */ /* Uncoment ini untuk melihat batas setiap elemen */

    </style>
</head>
<body>
    <div class="center">
        <div class="header-shop-name">Toko Fuad Frozen Food</div>
        <div class="header-contact">No. Telp +62 812-3371-9926</div>
    </div>

    <div class="divider"></div>

    <div class="transaction-info">
        <p>Date: {{ \Carbon\Carbon::parse($record->transaction_date)->format('d M Y H:i') }}</p> {{-- Tambahkan waktu --}}
        <p>ID: #{{ $record->id }}</p>
    </div>
    {{-- Tambahkan info Kasir jika ada --}}
    @if(isset($record->cashier_name))
    <div class="transaction-info" style="margin-top: -1mm;">
        <p>Kasir: {{ $record->cashier_name }}</p>
    </div>
    @endif

    <div class="divider"></div>

    @foreach($record->items as $index => $item)
    <div class="item-row">
        <div class="item-details">{{ $index + 1 }}. {{ $item->product->product_name }}</div>
        <div class="item-total">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
    </div>
    {{-- Baris kedua untuk quantity x price, gunakan class baru --}}
    <div class="item-row qty-price-row">
        <div class="item-details">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
    </div>
    @endforeach

    <div class="total-qty">
        <div class="left">Total QTY : {{ $record->quantity }}</div>
    </div>

    <div class="divider"></div>

    <div class="summary-row">
        <div class="left">Sub Total</div>
        <div class="right">Rp {{ number_format($record->sub_total_amount ?? $record->total_amount, 0, ',', '.') }}</div> {{-- Asumsi ada sub_total_amount --}}
    </div>
    @if(isset($record->discount_amount) && $record->discount_amount > 0) {{-- Tambah diskon jika ada --}}
    <div class="summary-row">
        <div class="left">Diskon</div>
        <div class="right">Rp {{ number_format($record->discount_amount, 0, ',', '.') }}</div>
    </div>
    @endif
    <div class="summary-row">
        <div class="left"><strong>Total</strong></div>
        <div class="right"><strong>Rp {{ number_format($record->total_amount, 0, ',', '.') }}</strong></div>
    </div>
    <div class="summary-row">
        <div class="left">Bayar (Cash)</div>
        <div class="right">Rp {{ number_format($record->paid_amount, 0, ',', '.') }}</div>
    </div>
    <div class="summary-row">
        <div class="left">Kembali</div>
        <div class="right">Rp {{ number_format($record->change_amount, 0, ',', '.') }}</div>
    </div>

    <div class="thank-you">
        <em>Terimakasih Telah Berbelanja</em><br>
        <p style="font-size: 6pt; margin-top: 1mm;">Kunjungi kami lagi!</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>