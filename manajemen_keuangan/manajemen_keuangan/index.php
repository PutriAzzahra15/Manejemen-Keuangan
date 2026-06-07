<?php
require_once 'Transaksi.php';

// 1. Instansiasi Objek Transaksi
$dompet = new Transaksi();
$id_user_sekarang = 1; 

// --- LOGIKA BARU: TAMBAH KATEGORI BARU ---
if (isset($_POST['submit_kategori'])) {
    $nama_kategori = $_POST['nama_kategori'];
    $jenis_kategori = $_POST['jenis_kategori'];
    
    try {
        $db = $dompet->getKoneksi();
        $sqlKat = "INSERT INTO kategori (nama_kategori, jenis) VALUES (:nama, :jenis)";
        $stmtKat = $db->prepare($sqlKat);
        $stmtKat->bindParam(':nama', $nama_kategori);
        $stmtKat->bindParam(':jenis', $jenis_kategori);
        $stmtKat->execute();
        echo "<script>alert('Kategori baru berhasil ditambahkan!'); window.location='index.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Gagal menambah kategori: " . $e->getMessage() . "');</script>";
    }
}

// --- AMBIL DATA KATEGORI SECARA DINAMIS ---
try {
    $db = $dompet->getKoneksi();
    $stmtKategori = $db->query("SELECT * FROM kategori");
    $daftar_kategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftar_kategori = [];
}

// 3. Ambil data riwayat transaksi untuk hitung saldo terlebih dahulu (Demi Validasi)
$riwayat = $dompet->tampilkanRiwayat($id_user_sekarang);
$total_pemasukan = 0;
$total_pengeluaran = 0;
foreach ($riwayat as $row) {
    if ($row['jenis'] == 'Pemasukan') {
        $total_pemasukan += $row['jumlah'];
    } else {
        $total_pengeluaran += $row['jumlah'];
    }
}
$sisa_saldo = $total_pemasukan - $total_pengeluaran;


// 2. Logika ketika tombol "Simpan Transaksi" di-klik
if (isset($_POST['submit_transaksi'])) {
    $id_kategori = $_POST['id_kategori'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    // --- PROTEKSI VALIDASI SALDO MINUS ---
    // Cari tahu jenis kategori yang dipilih user apakah pengeluaran
    $jenis_dipilih = '';
    foreach ($daftar_kategori as $kat) {
        if ($kat['id_kategori'] == $id_kategori) {
            $jenis_dipilih = $kat['jenis'];
            break;
        }
    }

    if ($jenis_dipilih == 'Pengeluaran' && $jumlah > $sisa_saldo) {
        echo "<script>alert('Transaksi Ditolak! Saldo Anda tidak mencukupi untuk melakukan pengeluaran ini.'); window.location='index.php';</script>";
    } else {
        // Jika aman, simpan ke database
        $berhasil = $dompet->tambahTransaksi($id_user_sekarang, $id_kategori, $jumlah, $tanggal, $deskripsi);
        if ($berhasil) {
            echo "<script>alert('Transaksi berhasil disimpan!'); window.location='index.php';</script>";
        }
    }
}

// --- LOGIKA KETIKA TOMBOL HAPUS DI-KLIK ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $berhasil_hapus = $dompet->hapusTransaksi($id_hapus);
    if ($berhasil_hapus) {
        echo "<script>alert('Transaksi berhasil dihapus!'); window.location='index.php';</script>";
    }
}

// Ambil ulang riwayat akhir setelah operasi jika ada
$riwayat = $dompet->tampilkanRiwayat($id_user_sekarang);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Keuangan Pro - Kelompok 13</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f0f4f8;
            --card-bg: #ffffff;
            --text-main: #2d3748;
            --text-muted: #718096;
            --primary: #4a90e2;
            --success: #2ec4b6;
            --danger: #e63946;
        }
        body { font-family: 'Poppins', sans-serif; margin: 0; padding: 40px 20px; background-color: var(--bg-color); color: var(--text-main); }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 40px; }
        .header h2 { margin: 0; font-weight: 700; color: #1a202c; }
        .header p { margin: 5px 0 0 0; color: var(--text-muted); font-size: 14px; }
        
        .main-layout { display: grid; grid-template-columns: 1fr; gap: 30px; }
        @media (min-width: 768px) { .main-layout { grid-template-columns: 360px 1fr; } }

        .card { background: var(--card-bg); padding: 25px; border-radius: 16px; box-shadow: 0 10px 25px rgba(160, 174, 192, 0.15); border: 1px solid rgba(255, 255, 255, 0.8); margin-bottom: 25px; }
        .card h3 { margin-top: 0; margin-bottom: 20px; font-size: 17px; font-weight: 600; color: #2d3748; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 12px; color: var(--text-muted); text-transform: uppercase; }
        .form-control { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e0; border-radius: 10px; box-sizing: border-box; font-size: 14px; font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        .form-control:focus { outline: none; border-color: var(--primary); background-color: #fff; }
        
        button { background: linear-gradient(135deg, #4a90e2, #357abd); color: white; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-size: 14px; font-weight: 600; width: 100%; transition: all 0.3s; }
        button:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(74, 144, 226, 0.2); }
        .btn-secondary { background: linear-gradient(135deg, #718096, #4a5568); margin-top: 5px; }

        .saldo-wrapper { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .saldo-box { padding: 20px; border-radius: 16px; color: white; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .bg-pemasukan { background: linear-gradient(135deg, #2ec4b6, #0cb0a0); }
        .bg-pengeluaran { background: linear-gradient(135deg, #ff9f1c, #ff6b6b); }
        .bg-saldo { background: linear-gradient(135deg, #4a90e2, #63b3ed); }
        .saldo-title { font-size: 11px; opacity: 0.85; text-transform: uppercase; font-weight: 600; }
        .saldo-amount { margin: 5px 0 0 0; font-size: 20px; font-weight: 700; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; font-size: 13px; }
        th { background-color: #f7fafc; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-size: 11px; border-bottom: 2px solid #edf2f7; }
        td { border-bottom: 1px solid #edf2f7; }
        
        .badge { display: inline-block; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pemasukan { background-color: #e6fffa; color: #00a389; }
        .badge-pengeluaran { background-color: #fff5f5; color: #e53e3e; }
        .btn-hapus { color: #dc3545; text-decoration: none; font-weight: 600; font-size: 12px; padding: 4px 8px; border: 1px solid #f5c6cb; border-radius: 6px; background-color: #fff5f5; }
        .btn-hapus:hover { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Dashboard Keuangan Kontrol Pro</h2>
        <p>Implementasi Struktur OOP Modern & Sistem Keamanan Saldo • Kelompok 13</p>
    </div>
    
    <div class="main-layout">
        <div>
            <div class="card">
                <h3>Catat Transaksi</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Pilih Kategori</label>
                        <select name="id_kategori" class="form-control" required>
                            <?php foreach($daftar_kategori as $kat): ?>
                                <option value="<?php echo $kat['id_kategori']; ?>">
                                    <?php echo $kat['nama_kategori'] . " (" . $kat['jenis'] . ")"; ?>
                                option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Uang (Rp)</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 25000" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan..."></textarea>
                    </div>
                    <button type="submit" name="submit_transaksi">Simpan Transaksi</button>
                </form>
            </div>

            <div class="card">
                <h3>Buat Kategori Baru</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Misal: Transportasi, Investasi" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis</label>
                        <select name="jenis_kategori" class="form-control" required>
                            <option value="Pengeluaran">Pengeluaran</option>
                            <option value="Pemasukan">Pemasukan</option>
                        </select>
                    </div>
                    <button type="submit" name="submit_kategori" class="btn-secondary">Tambah Kategori</button>
                </form>
            </div>
        </div>

        <div>
            <div class="saldo-wrapper">
                <div class="saldo-box bg-pemasukan">
                    <div class="saldo-title">Total Pemasukan</div>
                    <h3 class="saldo-amount">Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></h3>
                </div>
                <div class="saldo-box bg-pengeluaran">
                    <div class="saldo-title">Total Pengeluaran</div>
                    <h3 class="saldo-amount">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></h3>
                </div>
                <div class="saldo-box bg-saldo">
                    <div class="saldo-title">Sisa Saldo</div>
                    <h3 class="saldo-amount">Rp <?php echo number_format($sisa_saldo, 0, ',', '.'); ?></h3>
                </div>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; margin-bottom: 20px;">
                    <h3 style="margin: 0; border: none; padding: 0;">Riwayat Keuangan Terbaru</h3>
                    <button onclick="window.print()" style="width: auto; padding: 6px 15px; font-size: 12px; background: #4a5568;">Cetak PDF</button>
                </div>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($riwayat)): ?>
                                <tr><td colspan="6" style="text-align:center; color: var(--text-muted);">Belum ada data transaksi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($riwayat as $row): ?>
                                    <?php $badge_class = ($row['jenis'] == 'Pemasukan') ? 'badge-pemasukan' : 'badge-pengeluaran'; ?>
                                    <tr>
                                        <td style="white-space: nowrap;"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                                        <td><strong><?php echo $row['nama_kategori']; ?></strong></td>
                                        <td><span class="badge <?php echo $badge_class; ?>"><?php echo $row['jenis']; ?></span></td>
                                        <td style="font-weight: 500;">Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                                        <td>
                                            <a href="index.php?hapus=<?php echo $row['id_transaksi']; ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>