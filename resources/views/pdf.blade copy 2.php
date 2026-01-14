<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>
    <style>
        @media print {
            @page {
                size: 58mm 150mm; /* 58mm lebar, 150mm tinggi perkiraan */
                margin: 2mm;
            }
            html, body {
                width: 58mm;
                height: 150mm; /* Atau pakai height: 150vh; kalau prefer viewport */
                overflow: hidden;
                font-family: 'Courier New', monospace; /* Font rapi */
                font-size: 9pt;
                line-height: 1.2;
                margin: 0;
                padding: 0;
            }
        }
        html, body {
            width: 58mm;
            margin: 0 auto;
            font-family: 'Courier New', monospace;
            font-size: 9pt;
            line-height: 1.2;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .left { text-align: left; }
        .header-shop-name {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .header-contact {
            font-size: 8pt;
            margin-bottom: 2px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 3px 0;
        }
        .transaction-info {
            display: flex;
            justify-content: space-between;
            font-size: 8pt;
            margin-bottom: 3px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .item-details {
            flex: 1;
        }
        .item-total {
            text-align: right;
            min-width: 40%;
        }
        .total-qty {
            border-top: 1px dashed #000;
            margin-top: 4px;
            padding-top: 3px;
            font-size: 8pt;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .thank-you {
            margin-top: 10px;
            font-size: 8pt;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="center">
        <div class="header-shop-name">Toko Fuad Frozen Food</div>
        <div class="header-contact">No. Telp +62 812-3371-9926</div>
    </div>

    <div class="divider"></div>

    <div class="transaction-info">
        <p>Date: {{ \Carbon\Carbon::parse($record->transaction_date)->format('d M Y') }}</p>
        <p>ID: #{{ $record->id }}</p>
    </div>

    <div class="divider"></div>

    @foreach($record->items as $index => $item)
    <div class="item-row">
        <div class="item-details">{{ $index + 1 }}. {{ $item->product->product_name }}</div>
        <div class="item-total">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
    </div>
    <div class="item-row" style="padding-left: 10px;">
        <div class="item-details">{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</div>
    </div>
    @endforeach

    <div class="total-qty">
        <div class="left">Total QTY : {{$record->quantity}}</div>
    </div>

    <div class="divider"></div>

    <div class="summary-row">
        <div class="left">Sub Total</div>
        <div class="right">Rp {{ number_format($record->total_amount, 0, ',', '.') }}</div>
    </div>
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
        <em>Terimakasih Telah Berbelanja</em>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
