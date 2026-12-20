<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran - {{ $transaction->transaction_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .receipt {
            width: 100%;
            max-width: 80mm;
            margin: 0 auto;
            background: white;
            padding: 10px;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
        }

        .receipt-header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .receipt-header p {
            font-size: 11px;
            margin: 2px 0;
        }

        .receipt-info {
            font-size: 11px;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .receipt-info table {
            width: 100%;
        }

        .receipt-info td {
            padding: 2px 0;
        }

        .receipt-info td:first-child {
            width: 40%;
        }

        .receipt-items {
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .receipt-items table {
            width: 100%;
            font-size: 11px;
        }

        .receipt-items th {
            text-align: left;
            padding: 5px 0;
            border-bottom: 1px solid #000;
        }

        .receipt-items td {
            padding: 3px 0;
        }

        .item-name {
            width: 50%;
        }

        .item-qty {
            width: 15%;
            text-align: center;
        }

        .item-price {
            width: 35%;
            text-align: right;
        }

        .receipt-summary {
            font-size: 11px;
            margin-bottom: 10px;
        }

        .receipt-summary table {
            width: 100%;
        }

        .receipt-summary td {
            padding: 3px 0;
        }

        .receipt-summary td:first-child {
            width: 60%;
        }

        .receipt-summary td:last-child {
            text-align: right;
        }

        .receipt-summary .total-row {
            font-weight: bold;
            font-size: 13px;
            border-top: 1px solid #000;
            padding-top: 5px !important;
        }

        .receipt-footer {
            text-align: center;
            font-size: 11px;
            margin-top: 15px;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }

        .receipt-footer p {
            margin: 3px 0;
        }

        .buttons {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 5px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            font-family: Arial, sans-serif;
        }

        .btn-print {
            background-color: #4CAF50;
            color: white;
        }

        .btn-print:hover {
            background-color: #45a049;
        }

        .btn-back {
            background-color: #2196F3;
            color: white;
        }

        .btn-back:hover {
            background-color: #0b7dda;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                max-width: 100%;
                box-shadow: none;
                padding: 0;
            }

            .receipt {
                max-width: 80mm;
                padding: 5px;
            }

            .buttons {
                display: none;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="receipt" id="receipt">
            <!-- Header -->
            <div class="receipt-header">
                <h1>{{ $settingItems['app_name'] ?? 'KASIR WAROENK' }}</h1>
                @if (!empty($settingItems['address']))
                    <p>{{ $settingItems['address'] }}</p>
                @endif
                @if (!empty($settingItems['phone']))
                    <p>Telp: {{ $settingItems['phone'] }}</p>
                @endif
            </div>

            <!-- Info Transaksi -->
            <div class="receipt-info">
                <table>
                    <tr>
                        <td>No. Transaksi</td>
                        <td>: {{ $transaction->transaction_code }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td>Kasir</td>
                        <td>: {{ $transaction->user->name }}</td>
                    </tr>
                    @if ($transaction->table_number)
                        <tr>
                            <td>No. Meja</td>
                            <td>: {{ $transaction->table_number }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td>Pembayaran</td>
                        <td>: {{ strtoupper($transaction->payment_method) }}</td>
                    </tr>
                </table>
            </div>

            <!-- Items -->
            <div class="receipt-items">
                <table>
                    <thead>
                        <tr>
                            <th class="item-name">Item</th>
                            <th class="item-qty">Qty</th>
                            <th class="item-price">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->transactionItems as $item)
                            <tr>
                                <td class="item-name">{{ $item->product_name }}</td>
                                <td class="item-qty">{{ $item->quantity }}</td>
                                <td class="item-price">{{ formatRupiah($item->subtotal) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="font-size: 10px; padding-left: 5px;">
                                    {{ formatRupiah($item->product_price) }} x {{ $item->quantity }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="receipt-summary">
                <table>
                    <tr>
                        <td>Subtotal</td>
                        <td>{{ formatRupiah($transaction->subtotal) }}</td>
                    </tr>
                    @if ($transaction->tax > 0)
                        <tr>
                            <td>Pajak</td>
                            <td>{{ formatRupiah($transaction->tax) }}</td>
                        </tr>
                    @endif
                    <tr class="total-row">
                        <td>TOTAL</td>
                        <td>{{ formatRupiah($transaction->total) }}</td>
                    </tr>
                    <tr>
                        <td>Bayar</td>
                        <td>{{ formatRupiah($transaction->payment_amount) }}</td>
                    </tr>
                    <tr>
                        <td>Kembalian</td>
                        <td>{{ formatRupiah($transaction->change_amount) }}</td>
                    </tr>
                </table>
            </div>

            @if ($transaction->notes)
                <div class="receipt-info">
                    <p><strong>Catatan:</strong></p>
                    <p>{{ $transaction->notes }}</p>
                </div>
            @endif

            <!-- Footer -->
            <div class="receipt-footer">
                <p>*** TERIMA KASIH ***</p>
                <p>Barang yang sudah dibeli</p>
                <p>tidak dapat dikembalikan</p>
            </div>
        </div>

        <!-- Buttons (hidden saat print) -->
        <div class="buttons">
            <button onclick="window.print()" class="btn btn-print">🖨️ Print Nota</button>
            <a href="{{ route('home') }}" class="btn btn-back">🏠 Kembali ke Kasir</a>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat
        window.addEventListener('load', function() {
            // Tunggu sebentar agar halaman ter-render dengan sempurna
            setTimeout(() => {
                // Auto print dialog
                window.print();
            }, 300);
        });

        // Redirect ke halaman kasir setelah print atau cancel
        window.addEventListener('afterprint', function() {
            // Opsional: redirect otomatis setelah print
            // setTimeout(() => {
            //     window.location.href = '{{ route('home') }}';
            // }, 1000);
        });
    </script>
</body>

</html>
