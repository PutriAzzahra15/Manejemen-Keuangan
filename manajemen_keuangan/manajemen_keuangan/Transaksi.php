<?php
require_once 'Koneksi.php';

class Transaksi extends Koneksi {
    
    // 1. Method untuk menambah transaksi baru
    public function tambahTransaksi($id_user, $id_kategori, $jumlah, $tanggal, $deskripsi) {
        try {
            $sql = "INSERT INTO transaksi (id_user, id_kategori, jumlah, tanggal, deskripsi) 
                    VALUES (:id_user, :id_kategori, :jumlah, :tanggal, :deskripsi)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_user', $id_user);
            $stmt->bindParam(':id_kategori', $id_kategori);
            $stmt->bindParam(':jumlah', $jumlah);
            $stmt->bindParam(':tanggal', $tanggal);
            $stmt->bindParam(':deskripsi', $deskripsi);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error saat menambah transaksi: " . $e->getMessage();
            return false;
        }
    }

    // 2. Method untuk mengambil dan menampilkan semua riwayat transaksi
    public function tampilkanRiwayat($id_user) {
        try {
            $sql = "SELECT t.*, k.nama_kategori, k.jenis 
                    FROM transaksi t 
                    JOIN kategori k ON t.id_kategori = k.id_kategori 
                    WHERE t.id_user = :id_user 
                    ORDER BY t.tanggal DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_user', $id_user);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error saat mengambil data: " . $e->getMessage();
            return [];
        }
    }

    // 3. Method untuk menghapus transaksi (Pastikan berada DI DALAM class)
    public function hapusTransaksi($id_transaksi) {
        try {
            $sql = "DELETE FROM transaksi WHERE id_transaksi = :id_transaksi";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_transaksi', $id_transaksi);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error saat menghapus transaksi: " . $e->getMessage();
            return false;
        }
    }
} // Kurung kurawal penutup Class Transaksi harus berada di paling akhir bawah
?>