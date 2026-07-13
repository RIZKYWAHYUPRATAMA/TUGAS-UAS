<?php
session_start();
require_once "config/database.php";
require_once "controllers/AuthController.php";
require_once "controllers/BookController.php";

$database = new Database();
$db = $database->getConnection();

$authController = new AuthController($db);
$bookController = new BookController($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

// --- PROTEKSI KEAMANAN ADMIN ---
// Jika ada yang mencoba mengakses aksi admin, pastikan rolenya adalah admin
$admin_actions = ['admin_dashboard', 'update_status']; 
if (in_array($action, $admin_actions)) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // Jika bukan admin, tendang langsung ke dashboard pelanggan biasa
        header("Location: index.php?action=dashboard");
        exit();
    }
}

switch ($action) {
    case 'login':
        include "views/login.php";
        break;

    case 'login_process':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Jalankan fungsi login. 
            // Jika akun benar, AuthController akan langsung memotong alur dan memindahkan halaman.
            $login_success = $authController->login($_POST['email'], $_POST['password']);
            
            // Kode di bawah ini HANYA akan berjalan jika fungsi login di atas mengembalikan nilai FALSE (gagal)
            if (!$login_success) {
                echo "<script>alert('Login Gagal! Periksa Email/Password.'); window.location='index.php?action=login';</script>";
            }
        }
        break;

    case 'register':
        include "views/register.php";
        break;

    case 'register_process':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($authController->register($_POST['nama'], $_POST['no_hp'], $_POST['email'], $_POST['password'])) {
                echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='index.php?action=login';</script>";
            } else {
                echo "<script>alert('Pendaftaran Gagal!'); window.location='index.php?action=register';</script>";
            }
        }
        break;

    case 'dashboard':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
        $data_lapangan = $bookController->getLapangan();
        include "views/dashboard.php";
        break;

    case 'book_process':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($bookController->buatBooking($_SESSION['user_id'], $_POST['id_lapangan'], $_POST['tanggal'], $_POST['jam'], $_POST['durasi'])) {
                echo "<script>alert('Booking berhasil dicatat!'); window.location='index.php?action=riwayat';</script>";
            } else {
                echo "<script>alert('Gagal melakukan booking!'); window.location='index.php?action=dashboard';</script>";
            }
        }
        break;

    case 'riwayat':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
        $riwayat = $bookController->riwayatBooking($_SESSION['user_id']);
        include "views/riwayat.php";
        break;

    case 'cetak_bukti':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
        // Mengambil id data booking yang mau dicetak
        $id_booking = $_GET['id'];
        
        // Kita gunakan fungsi detail booking (atau buat query baru) untuk mengambil data satu transaksi ini
        // Kita bisa memanfaatkan fungsi riwayat tetapi difilter berdasarkan id_booking
        $detail = $bookController->detailBooking($id_booking);
        
        include "views/cetak_bukti.php";
        break;

    case 'upload_bukti':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit(); }
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['bukti'])) {
            $id_booking = $_POST['id_booking'];
            $errors = [];
            
            $file_name = $_FILES['bukti']['name'];
            $file_size = $_FILES['bukti']['size'];
            $file_tmp = $_FILES['bukti']['tmp_name'];
            
            // Ambil ekstensi file
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $extensions = ["jpeg", "jpg", "png"];
            
            // Validasi format file
            if (in_array($file_ext, $extensions) === false) {
                $errors[] = "Ekstensi file tidak diperbolehkan, pilih file JPG, JPEG, atau PNG.";
            }
            
            // Validasi ukuran file (maksimal 2MB)
            if ($file_size > 2097152) {
                $errors[] = 'Ukuran file tidak boleh lebih dari 2 MB';
            }
            
            if (empty($errors) == true) {
                // Buat nama file unik baru berdasarkan ID booking dan timestamp
                $nama_file_baru = "bukti_" . $id_booking . "_" . time() . "." . $file_ext;
                
                // Pindahkan file ke folder uploads
                if (move_uploaded_file($file_tmp, "uploads/" . $nama_file_baru)) {
                    // Update nama file ke database melalui controller
                    $bookController->uploadBukti($id_booking, $nama_file_baru);
                }
            } else {
                // Tampilkan pesan error jika validasi gagal
                echo "<script>alert('" . $errors[0] . "');</script>";
            }
        }
        // Redirect kembali ke riwayat setelah selesai memproses
        echo "<script>window.location='index.php?action=riwayat';</script>";
        exit();
        break;

    case 'admin_dashboard':
        // Memanggil fungsi baru untuk mengambil seluruh data transaksi dari database
        if (method_exists($bookController, 'getAllBooking')) {
            $riwayat_all = $bookController->getAllBooking();
        }
        // Memanggil file tampilan dashboard khusus pengelola/admin
        include "views/admin_dashboard.php";
        break;

    case 'update_status':
        // Aksi perantara untuk memperbarui status transaksi saat tombol ditekan
        if (isset($_GET['id']) && isset($_GET['status'])) {
            $id_booking = $_GET['id'];
            $status_baru = $_GET['status'];
            
            if ($bookController->updateStatusBooking($id_booking, $status_baru)) {
                echo "<script>alert('Status transaksi berhasil diperbarui!'); window.location='index.php?action=admin_dashboard';</script>";
            } else {
                echo "<script>alert('Gagal memperbarui status!'); window.location='index.php?action=admin_dashboard';</script>";
            }
        }
        break;

    case 'logout':
        $authController->logout();
        break;

    default:
        header("Location: index.php?action=login");
        break;
}