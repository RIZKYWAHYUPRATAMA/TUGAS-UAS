<?php
/** @var array $detail */
// Validasi akses: Hanya izinkan jika sudah login, data ada, dan statusnya WAJIB Lunas
if (!isset($_SESSION['user_id']) || !$detail || $detail['status'] !== 'Lunas') {
    header("Location: index.php?action=riwayat");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran #B<?= $detail['id_booking']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 20px auto; color: #333; }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; font-size: 14px; }
        .total { font-weight: bold; font-size: 16px; }
        .status { font-weight: bold; text-transform: uppercase; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="text-center">
        <h2>FUTSAL ZONE</h2>
        <p>Bukti Pemesanan Lapangan Dinamis</p>
    </div>

    <div class="line"></div>

    <table>
        <tr><td>No Struk:</td><td align="right">#B<?= $detail['id_booking']; ?></td></tr>
        <tr><td>Nama:</td><td align="right"><?= htmlspecialchars($detail['nama']); ?></td></tr>
        <tr><td>No HP:</td><td align="right"><?= $detail['no_hp']; ?></td></tr>
        <tr><td>Tanggal Main:</td><td align="right"><?= $detail['tanggal']; ?></td></tr>
        <tr><td>Jam:</td><td align="right"><?= $detail['jam']; ?> WIB</td></tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td><?= htmlspecialchars($detail['nama_lapangan']); ?> (<?= $detail['durasi']; ?> Jam)</td>
            <td align="right">Rp <?= number_format($detail['total_harga'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr class="total">
            <td>TOTAL BAYAR:</td>
            <td align="right">Rp <?= number_format($detail['total_harga'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>STATUS:</td>
            <td align="right" class="status"><?= $detail['status']; ?></td>
        </tr>
    </table>

    <div class="line"></div>
    <p class="text-center" style="font-size: 12px;">Terima kasih telah berolahraga!<br>Harap datang 15 menit sebelum jadwal.</p>

    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor:pointer;">Cetak Sekarang</button>
        <a href="index.php?action=riwayat" style="margin-left: 10px; font-size: 12px; color: blue;">Kembali ke Riwayat</a>
    </div>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>