<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 20px auto;
            width: 300px;
            font-size: 12px;
        }

        .center { text-align: center; }
        .line {
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        .item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 6px 0;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
        }
        .print-button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            cursor: pointer;
        }

        @media print {
            .print-button { display: none; }
            body { margin: 0 auto; }
        }
    </style>
</head>
<body>

    <div class="center">
        <h2>KANTIN</h2>
        <p>Terima kasih sudah berbelanja</p>
    </div>

    <div class="line"></div>

    <p>No. Transaksi: {{ $transaction->invoice_number }}</p>
    <p>Tanggal: {{ $transaction->transaction_date->format('d/m/Y H:i') }}</p>

    <div class="line"></div>

    @foreach ($transaction->items as $item)
        <div>
            <strong>{{ $item->product_name }}</strong>
            <div class="item">
                <span>{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="line"></div>

    <div class="item total">
        <span>Total</span>
        <span>Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
    </div>

    <div class="item">
        <span>Bayar</span>
        <span>Rp{{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
    </div>

    <div class="item">
        <span>Kembalian</span>
        <span>Rp{{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
    </div>

    <div class="line"></div>

    <div class="center">
        <p>Terima kasih 🙏</p>
        <p>Selamat berbelanja kembali</p>
    </div>

    <button class="print-button" onclick="window.print()">
        CETAK STRUK
    </button>
    
    <script>
    window.onload = function () {
        window.print();
    };
</script>

</body>
</html>