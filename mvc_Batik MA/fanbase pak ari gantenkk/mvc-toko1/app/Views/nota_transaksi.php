<!DOCTYPE html>
<html>
<head>
    <title>Nota Transaksi</title>
    <style>
        body {
            font-family: "Courier New", monospace;
            width: 320px;
            margin: auto;
            border: 1px solid #444;
            padding: 15px;
            background: #fafafa;
        }

        h2 {
            text-align: center;
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .info {
            font-size: 14px;
            margin-top: 10px;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        table th {
            border-bottom: 1px dashed #999;
            padding-bottom: 5px;
            font-size: 14px;
        }

        table td {
            font-size: 14px;
            padding: 4px 0;
        }

        .line {
            border-top: 1px dashed #999;
            margin: 12px 0;
        }

        .total-box {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            border-top: 1px dashed #999;
            padding-top: 10px;
            color: #555;
        }

        button {
            width: 100%;
            padding: 10px;
            background: black;
            color: white;
            border: none;
            margin-top: 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: #333;
        }

        @media print {
            button {
                display: none;
            }

            body {
                border: none;
                width: 100%;
                margin: 0;
            }
        }
    </style>
</head>

<body>

<h2>BATIK MA</h2>
<div style="text-align:center; font-size:12px; margin-top:5px;">
    Jl. Selat Karimata Bandengan No. 123, Pekalongan<br>
    Telp: 0812-3456-7890
</div>

<div class="info">
    <strong>ID Transaksi:</strong> <?= $transaksi['id_transaksi'] ?><br>
    <strong>Tanggal:</strong> <?= $transaksi['tanggal'] ?><br>
    <strong>Pelanggan:</strong> <?= $transaksi['nama_pelanggan'] ?>
</div>

<div class="line"></div>

<table>
    <tr>
        <th style="text-align:left;">Barang</th>
        <th>Qty</th>
        <th style="text-align:right;">Subtotal</th>
    </tr>

    <?php foreach ($detail as $d): ?>
    <tr>
        <td><?= $d['nama_barang'] ?></td>
        <td style="text-align:center;"><?= $d['jumlah'] ?></td>
        <td style="text-align:right;">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="line"></div>

<div class="total-box">
    Total: Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
</div>

<div class="footer">
    Terima kasih telah berbelanja!<br>
    Barang yang sudah dibeli tidak dapat ditukar.
</div>

<button onclick="window.print()">Print Nota</button>

</body>
</html>
