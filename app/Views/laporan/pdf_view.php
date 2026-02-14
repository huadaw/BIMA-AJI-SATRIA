<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2, .header h3 {
            margin: 0;
        }
        .meta {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 2px 5px;
            border-radius: 3px;
            color: #000;
            font-size: 10px;
        }
        .bg-success { background-color: #d1e7dd; }
        .bg-warning { background-color: #fff3cd; }
        .bg-danger { background-color: #f8d7da; }
        .bg-secondary { background-color: #e2e3e5; }
    </style>
</head>
<body>
    <div class="header">
        <h2>RENTAL MOBIL MAJU JAYA</h2>
        <h3>Laporan Transaksi Sewa</h3>
        <p>Jl. C.Bangas ELTIBIZ</p>
    </div>

    <div class="meta">
        <strong>Periode Laporan:</strong> 
        <?php if($dari == 'Awal'): ?>
            Semua Periode
        <?php else: ?>
            <?= date('d F Y', strtotime($dari)) ?> s/d <?= date('d F Y', strtotime($sampai)) ?>
        <?php endif; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th>Tgl Sewa</th>
                <th>Pelanggan</th>
                <th>Mobil</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($laporan as $l): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($l['tanggal_sewa'])) ?></td>
                    <td><?= $l['nama'] ?></td>
                    <td><?= $l['kode_mobil'] ?> - <?= $l['merk'] ?></td>
                    <td>
                        <?php if ($l['tanggal_kembali_real']): ?>
                            <?= date('d/m/Y', strtotime($l['tanggal_kembali_real'])) ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-right">Rp <?= number_format($l['denda'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($l['total_pembayaran'], 0, ',', '.') ?></td>
                    <td class="text-center">
                        <?= $l['status'] ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Jakarta, <?= date('d F Y') ?></p>
        <br><br><br>
        <p><strong>Admin Rental</strong></p>
    </div>
    <div style="position: fixed; bottom: 0px; left: 0px; right: 0px; text-align: center; font-size: 10px; color: #555; border-top: 1px solid #ccc; padding-top: 5px;">
        Dicetak oleh: <strong>Bima Aji Satria</strong> | Email: kingneversdie@gmail.com | Tanggal: <?= date('d-m-Y H:i:s') ?>
    </div>
</body>
</html>
