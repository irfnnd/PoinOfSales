<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= esc($sale['invoice'] ?? 'TRX-' . $transaction['transaction_id']); ?></title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            width: 76mm;
            margin: 2mm auto;
            padding: 2mm;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 8px;
        }
        .header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .info-table, .item-table, .total-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            font-size: 10px;
            padding: 1px 0;
        }
        .item-table th {
            text-align: left;
            font-size: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 3px;
        }
        .item-table td {
            padding: 3px 0;
            font-size: 11px;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-table td {
            padding: 2px 0;
            font-size: 11px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }
        .no-print {
            margin-top: 15px;
            text-align: center;
        }
        .btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h3>POINT OF SALES</h3>
        <p>Jl. Contoh Toko Retail POS No. 123</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>

    <table class="info-table">
        <tr>
            <td>No. Invoice</td>
            <td>: <?= esc($sale['invoice'] ?? ('TRX' . $transaction['transaction_id'])); ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: <?= date('d/m/Y H:i', strtotime($transaction['transaction_date'])); ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: <?= esc($sale['user_name'] ?? 'Kasir'); ?></td>
        </tr>
        <tr>
            <td>Customer</td>
            <td>: <?= esc($transaction['customer_name'] ?? 'Umum'); ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width: 45%;">Item</th>
                <th style="width: 15%; text-align: center;">Qty</th>
                <th style="width: 20%; text-align: right;">Harga</th>
                <th style="width: 20%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['item_name']); ?></td>
                    <td class="text-center"><?= esc($item['quantity']); ?></td>
                    <td class="text-right"><?= number_format($item['price'], 0, ',', '.'); ?></td>
                    <td class="text-right"><?= number_format($item['total'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="divider"></div>

    <table class="total-table">
        <tr>
            <td>Sub Total</td>
            <td class="text-right">Rp. <?= number_format($transaction['sub_total'], 0, ',', '.'); ?></td>
        </tr>
        <?php if (!empty($transaction['discount']) && $transaction['discount'] > 0): ?>
            <tr>
                <td>Discount</td>
                <td class="text-right"><?= esc($transaction['discount']); ?>%</td>
            </tr>
        <?php endif; ?>
        <tr style="font-weight: bold;">
            <td>Grand Total</td>
            <td class="text-right">Rp. <?= number_format($transaction['grand_total'], 0, ',', '.'); ?></td>
        </tr>
        <?php if (!empty($sale['cash'])): ?>
            <tr>
                <td>Cash</td>
                <td class="text-right">Rp. <?= number_format($sale['cash'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-right">Rp. <?= number_format($sale['remaining'], 0, ',', '.'); ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="divider"></div>

    <div class="footer">
        <p>Terima Kasih Atas Kunjungan Anda!</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak Ulang</button>
        <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
    </div>

</body>
</html>

