<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <style>
        @media print {
            @page {
                size: 80mm auto; /* 80mm lebar, tinggi menyesuaikan konten */
                margin: 5mm;
            }

            body {
                width: 80mm;
                margin: 0 auto;
                font-family: sans-serif;
                font-size: 11px;
                color: #000;
            }
        }

        body {
            width: 80mm;
            margin: 0 auto;
            font-family: sans-serif;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
        }

        .right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h3>Transaction Receipt</h3>
        <p>Date: {{ \Carbon\Carbon::parse($record->transaction_date)->format('d M Y') }}</p>
        <p>ID: #{{ $record->id }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th class="right">Qty</th>
                <th class="right">Price</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($record->items as $item)
            <tr>
                <td>{{ $item->product->product_name }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="right"><strong>Total: Rp {{ number_format($record->total_amount, 0, ',', '.') }}</strong></p>
    <p class="right">Paid: Rp {{ number_format($record->paid_amount, 0, ',', '.') }}</p>
    <p class="right">Change: Rp {{ number_format($record->change_amount, 0, ',', '.') }}</p>

    <div style="text-align: center; margin-top: 20px;">
        <em>Thank you for your purchase!</em>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
