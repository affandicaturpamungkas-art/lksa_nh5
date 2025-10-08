<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check: Hanya Pimpinan, Kepala LKSA, dan Petugas Kotak Amal yang bisa mengakses
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Petugas Kotak Amal') {
    die("Akses ditolak.");
}

// Ambil ID pengguna dan LKSA dari sesi
$id_user = $_SESSION['id_user'];
$id_lksa = $_SESSION['id_lksa'];

?>

<h1>Tambah Kotak Amal Baru</h1>
<div class="form-container">
    <form action="proses_kotak_amal.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($id_user); ?>">
        <input type="hidden" name="id_lksa" value="<?php echo htmlspecialchars($id_lksa); ?>">

        <div class="form-section">
            <h2>Informasi Toko</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Toko:</label>
                    <input type="text" name="nama_toko" required>
                </div>
                <div class="form-group">
                    <label>Alamat Toko:</label>
                    <input type="text" name="alamat_toko" required>
                </div>
            </div>
            <div class="form-group">
                <label>Link Google Maps:</label>
                <input type="text" name="gmaps_alamat" placeholder="Salin tautan dari fitur 'Bagikan' Google Maps di sini">
            </div>
        </div>

        <div class="form-section">
            <h2>Informasi Pemilik</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Pemilik:</label>
                    <input type="text" name="nama_pemilik">
                </div>
                <div class="form-group">
                    <label>Nomor WA Pemilik:</label>
                    <input type="text" name="wa_pemilik">
                </div>
            </div>
            <div class="form-group">
                <label>Email Pemilik:</label>
                <input type="email" name="email_pemilik">
            </div>
        </div>
        
        <div class="form-section">
            <h2>Informasi Lainnya</h2>
            <div class="form-group">
                <label>Jadwal Pengambilan:</label>
                <div class="checkbox-group">
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Senin">Senin
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Selasa">Selasa
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Rabu">Rabu
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Kamis">Kamis
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Jumat">Jumat
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Sabtu">Sabtu
                    <input type="checkbox" name="jadwal_pengambilan[]" value="Minggu">Minggu
                </div>
            </div>
            <div class="form-group">
                <label>Keterangan:</label>
                <textarea name="keterangan" rows="4" cols="50"></textarea>
            </div>
            <div class="form-group">
                <label>Unggah Foto:</label>
                <input type="file" name="foto" accept="image/*">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan Kotak Amal</button>
            <a href="kotak-amal.php" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>