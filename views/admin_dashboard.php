<?php
// Validasi berlapis agar file ini tidak bisa dibuka langsung via URL browser tanpa hak akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?action=dashboard");
    exit();
}

// Mengambil fungsi data booking langsung dari controller
$semua_booking = isset($riwayat_all) ? $riwayat_all : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Pengelola - Admin Futsal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Admin Futsal</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-white me-3">Halo, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong> (Admin)</span>
                <a class="btn btn-danger btn-sm px-3" href="index.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold text-dark mb-1">Daftar Seluruh Transaksi Booking</h2>
                <p class="text-muted">Halaman khusus pengelola untuk memantau jadwal dan memperbarui status pembayaran futsal.</p>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">No Struk</th>
                                <th scope="col">Nama Penyewa</th>
                                <th scope="col">Lapangan</th>
                                <th scope="col">Tanggal & Jam</th>
                                <th scope="col">Durasi</th>
                                <th scope="col">Total Harga</th>
                                <th scope="col">Status</th>
                                <th scope="col">Bukti Transfer</th>
                                <th scope="col" class="text-center">Aksi Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($semua_booking)): ?>
                                <?php foreach ($semua_booking as $row): ?>
                                <tr>
                                    <td><strong>#B<?= $row['id_booking']; ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama_user'] ?? $row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_lapangan']); ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?> | <?= $row['jam']; ?></td>
                                    <td><?= $row['durasi']; ?> Jam</td>
                                    <td class="text-success fw-bold">Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'Pending'): ?>
                                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                        <?php elseif ($row['status'] === 'Lunas'): ?>
                                            <span class="badge bg-success px-3 py-2">Lunas</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger px-3 py-2"><?= $row['status']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- Mengubah link ke sistem Modal Bootstrap popup -->
                                        <?php if (!empty($row['bukti_pembayaran'])): ?>
                                            <button type="button" class="btn p-0 border-0" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $row['id_booking']; ?>">
                                                <img src="uploads/<?= $row['bukti_pembayaran']; ?>" alt="Struk" class="img-thumbnail" style="max-width: 70px; max-height: 70px; cursor: pointer;">
                                            </button>

                                            <!-- Jendela Popup Modal untuk Menampilkan Gambar Besar -->
                                            <div class="modal fade" id="modalBukti<?= $row['id_booking']; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Bukti Transfer #B<?= $row['id_booking']; ?></h5>
                                                            <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-center bg-dark rounded-bottom p-2">
                                                            <img src="uploads/<?= $row['bukti_pembayaran']; ?>" class="img-fluid rounded" alt="Bukti Pembayaran Besar">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Tutup / Kembali</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small italic">Belum unggah</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status'] === 'Pending'): ?>
                                            <a href="index.php?action=update_status&id=<?= $row['id_booking']; ?>&status=Lunas" class="btn btn-success btn-sm me-1 rounded-2" onclick="return confirm('Setujui pembayaran booking ini?')">Setuju (Lunas)</a>
                                            <a href="index.php?action=update_status&id=<?= $row['id_booking']; ?>&status=Batal" class="btn btn-danger btn-sm rounded-2" onclick="return confirm('Batalkan booking ini?')">Batalkan</a>
                                        <?php else: ?>
                                            <span class="text-muted small">Selesai dikelola</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Belum ada data transaksi booking.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript Bootstrap (Wajib agar tombol Close/Buka Modal Berfungsi) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>