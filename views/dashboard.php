<?php
/** @var array $data_lapangan */
if(!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
?>
<?php
if(!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Booking Futsal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand mb-0 h1">Futsal Booking</span>
        <div>
            <span class="text-light me-3">Halo, <?= $_SESSION['user_nama']; ?></span>
            <a href="index.php?action=riwayat" class="btn btn-outline-info btn-sm">Riwayat Saya</a>
            <a href="index.php?action=logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 600px;">
        <div class="card p-4 shadow">
            <h4 class="mb-4 text-center">Formulir Booking Lapangan</h4>
            <form method="POST" action="index.php?action=book_process">
                <div class="mb-3">
                    <label>Pilih Lapangan</label>
                    <select name="id_lapangan" class="form-control" required>
                        <?php foreach($data_lapangan as $lap): ?>
                            <option value="<?= $lap['id_lapangan']; ?>"><?= $lap['nama_lapangan']; ?> (Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.'); ?>/jam)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Tanggal Main</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Durasi Bermain (Jam)</label>
                    <input type="number" name="durasi" min="1" max="5" class="form-control" value="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Booking Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>