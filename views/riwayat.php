<?php
if(!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }

// Pisahkan data secara otomatis berdasarkan status tanpa mengubah query controller
$riwayat_aktif = [];
$riwayat_batal = [];

if (!empty($riwayat)) {
    foreach ($riwayat as $row) {
        if ($row['status'] == 'Batal') {
            $riwayat_batal[] = $row;
        } else {
            $riwayat_aktif[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Booking Saya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Riwayat Transaksi Pemesanan Anda</h4>
                <p class="text-muted small mb-0">Pantau status pembayaran dan cetak struk resmi booking Anda.</p>
            </div>
            <a href="index.php?action=dashboard" class="btn btn-secondary shadow-sm">Kembali ke Dashboard</a>
        </div>

        <!-- Sistem Navigasi Tab Bootstrap -->
        <ul class="nav nav-tabs mb-3" id="riwayatTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="aktif-tab" data-bs-toggle="tab" data-bs-target="#aktif" type="button" role="tab">
                    Pemesanan Aktif (<?= count($riwayat_aktif); ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-danger fw-bold" id="batal-tab" data-bs-toggle="tab" data-bs-target="#batal" type="button" role="tab">
                    Dibatalkan/Gagal (<?= count($riwayat_batal); ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content card border-0 shadow-sm p-4 rounded-3 bg-white" id="riwayatTabContent">
            
            <!-- TAB 1: PEMESANAN AKTIF (PENDING & LUNAS) -->
            <div class="tab-pane fade show active" id="aktif" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Durasi</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Bukti Transfer</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($riwayat_aktif)): ?>
                                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada pemesanan yang sedang berjalan.</td></tr>
                            <?php else: ?>
                                <?php foreach($riwayat_aktif as $row): ?>
                                <tr>
                                    <td>#<?= $row['id_booking']; ?></td>
                                    <td><?= $row['nama_lapangan']; ?></td>
                                   <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                    <td><?= $row['jam']; ?></td>
                                    <td><?= $row['durasi']; ?> Jam</td>
                                    <td class="fw-bold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['status'] == 'Lunas' ? 'success' : 'warning'; ?>">
                                            <?= $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(!empty($row['bukti_pembayaran'])): ?>
                                            <span class="badge bg-info text-dark">Sudah Diunggah</span>
                                        <?php else: ?>
                                            <form action="index.php?action=upload_bukti" method="POST" enctype="multipart/form-data" class="d-flex gap-1">
                                                <input type="hidden" name="id_booking" value="<?= $row['id_booking']; ?>">
                                                <input type="file" name="bukti" class="form-control form-control-sm" accept="image/*" required>
                                                <button type="submit" class="btn btn-success btn-sm">Kirim</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'Lunas'): ?>
                                            <a href="index.php?action=cetak_bukti&id=<?= $row['id_booking']; ?>" target="_blank" class="btn btn-primary btn-sm rounded-2 shadow-sm">
                                                Cetak Struk
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted font-monospace" style="font-size: 13px;">Tidak Tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: PEMESANAN DIBATALKAN -->
            <div class="tab-pane fade" id="batal" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-danger">
                            <tr>
                                <th>ID</th>
                                <th>Nama Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Durasi</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th class="text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($riwayat_batal)): ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat transaksi yang dibatalkan.</td></tr>
                            <?php else: ?>
                                <?php foreach($riwayat_batal as $row): ?>
                                <tr class="table-light">
                                    <td class="text-muted">#<?= $row['id_booking']; ?></td>
                                    <td class="text-muted"><?= $row['nama_lapangan']; ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                    <td class="text-muted"><?= $row['jam']; ?></td>
                                    <td class="text-muted"><?= $row['durasi']; ?> Jam</td>
                                    <td class="text-muted text-decoration-line-through">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-danger">Batal</span></td>
                                    <td class="text-center text-muted italic small">Transaksi kedaluwarsa / dibatalkan pengelola</td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Script JS Bootstrap untuk mengaktifkan fungsi perpindahan Tab -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>