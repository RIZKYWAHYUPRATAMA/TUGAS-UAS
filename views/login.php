<!DOCTYPE html>
<html>
<head>
    <title>Login - Booking Futsal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container card p-4 shadow-sm" style="max-width: 400px;">
        <h3 class="text-center mb-4">Login Pelanggan</h3>
        <form method="POST" action="index.php?action=login_process">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="text-center mt-3">Belum punya akun? <a href="index.php?action=register">Daftar di sini</a></p>
    </div>
</body>
</html>