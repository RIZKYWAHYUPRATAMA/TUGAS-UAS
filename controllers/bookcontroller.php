<?php
class BookController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getLapangan() {
        $query = "SELECT * FROM lapangan";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buatBooking($id_user, $id_lapangan, $tanggal, $jam, $durasi) {
        // Ambil harga lapangan per jam
        $queryHarga = "SELECT harga_per_jam FROM lapangan WHERE id_lapangan = :id_lapangan";
        $stmtHarga = $this->db->prepare($queryHarga);
        $stmtHarga->bindParam(':id_lapangan', $id_lapangan);
        $stmtHarga->execute();
        $lapangan = $stmtHarga->fetch(PDO::FETCH_ASSOC);
        
        $total_harga = $lapangan['harga_per_jam'] * $durasi;

        // Insert ke tabel boking
        $query = "INSERT INTO boking (id_user, id_lapangan, tanggal, jam, durasi, total_harga, status) 
                  VALUES (:id_user, :id_lapangan, :tanggal, :jam, :durasi, :total_harga, 'Pending')";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $id_user);
        $stmt->bindParam(':id_lapangan', $id_lapangan);
        $stmt->bindParam(':tanggal', $tanggal);
        $stmt->bindParam(':jam', $jam);
        $stmt->bindParam(':durasi', $durasi);
        $stmt->bindParam(':total_harga', $total_harga);

        return $stmt->execute();
    }

    public function riwayatBooking($id_user) {
        $query = "SELECT b.*, l.nama_lapangan FROM boking b 
                  JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                  WHERE b.id_user = :id_user ORDER BY b.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $id_user);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- FUNGSI BARU KHUSUS PANEL ADMIN ---
    
    // 1. Mengambil semua data booking dari database untuk ditampilkan di halaman admin
    public function getAllBooking() {
        $query = "SELECT b.*, u.nama, l.nama_lapangan 
                  FROM boking b 
                  JOIN users u ON b.id_user = u.id_user 
                  JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                  ORDER BY b.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Mengubah status booking ketika admin mengklik Setuju atau Batalkan
    public function updateStatusBooking($id_booking, $status) {
        $query = "UPDATE boking SET status = :status WHERE id_booking = :id_booking";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id_booking', $id_booking);
        return $stmt->execute();
    }

    // 3. Mengambil data detail satu transaksi booking untuk dicetak di nota/struk
    public function detailBooking($id_booking) {
        $query = "SELECT b.*, l.nama_lapangan, u.nama, u.no_hp 
                  FROM boking b 
                  JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                  JOIN users u ON b.id_user = u.id_user
                  WHERE b.id_booking = :id_booking LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_booking', $id_booking);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // 4. Menyimpan nama file bukti pembayaran ke database setelah berhasil diunggah
    public function uploadBukti($id_booking, $nama_file) {
        $query = "UPDATE boking SET bukti_pembayaran = :bukti_pembayaran WHERE id_booking = :id_booking";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':bukti_pembayaran', $nama_file);
        $stmt->bindParam(':id_booking', $id_booking);
        return $stmt->execute();
    }
    
}