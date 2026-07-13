<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun - Booking Futsal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container card p-4 shadow-sm" style="max-width: 450px;">
        <h3 class="text-center mb-4">Daftar Akun Baru</h3>
        <form method="POST" action="index.php?action=register_process">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No. HP (WhatsApp)</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Registrasi</button>
        </form>
        <p class="text-center mt-3">Sudah ada akun? <a href="index.php?action=login">Login</a></p>
    </div>
</body>
</html>