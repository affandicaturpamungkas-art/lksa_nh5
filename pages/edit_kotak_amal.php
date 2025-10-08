<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Verifikasi otorisasi: Hanya Pimpinan, Kepala LKSA, dan Petugas Kotak Amal yang bisa mengakses
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Petugas Kotak Amal') {
    die("Akses ditolak.");
}

$id_kotak_amal = $_GET['id'] ?? '';
if (empty($id_kotak_amal)) {
    die("ID Kotak Amal tidak ditemukan.");
}

// Ambil data kotak amal dari database
$sql = "SELECT * FROM KotakAmal WHERE ID_KotakAmal = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_kotak_amal);
$stmt->execute();
$result = $stmt->get_result();
$data_kotak_amal = $result->fetch_assoc();

if (!$data_kotak_amal) {
    die("Data kotak amal tidak ditemukan.");
}

?>

<h1>Edit Kotak Amal</h1>
<div class="form-container">
    <form action="proses_edit_kotak_amal.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_kotak_amal" value="<?php echo htmlspecialchars($data_kotak_amal['ID_KotakAmal']); ?>">
        
        <div class="form-section">
            <h2>Informasi Kotak Amal</h2>
            <div class="form-group">
                <label>Nama Toko:</label>
                <input type="text" name="nama_toko" value="<?php echo htmlspecialchars($data_kotak_amal['Nama_Toko']); ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat Toko:</label>
                <input type="text" name="alamat_toko" value="<?php echo htmlspecialchars($data_kotak_amal['Alamat_Toko']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Pemilik:</label>
                <input type="text" name="nama_pemilik" value="<?php echo htmlspecialchars($data_kotak_amal['Nama_Pemilik']); ?>">
            </div>
            <div class="form-group">
                <label>Nomor WA Pemilik:</label>
                <input type="text" name="wa_pemilik" value="<?php echo htmlspecialchars($data_kotak_amal['WA_Pemilik']); ?>">
            </div>
            <div class="form-group">
                <label>Email Pemilik:</label>
                <input type="email" name="email_pemilik" value="<?php echo htmlspecialchars($data_kotak_amal['Email']); ?>">
            </div>
            <div class="form-group">
                <label>Jadwal Pengambilan:</label>
                <?php
                    $jadwal_saat_ini = explode(", ", $data_kotak_amal['Jadwal_Pengambilan']);
                    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                ?>
                <div>
                    <?php foreach ($hari as $h) { ?>
                        <input type="checkbox" name="jadwal_pengambilan[]" value="<?php echo $h; ?>" <?php echo in_array($h, $jadwal_saat_ini) ? 'checked' : ''; ?>>
                        <?php echo $h; ?>
                    <?php } ?>
                </div>
            </div>
            <div class="form-group">
                <label>Foto Saat Ini:</label>
                <?php if ($data_kotak_amal['Foto']) { ?>
                    <img src="../assets/img/<?php echo htmlspecialchars($data_kotak_amal['Foto']); ?>" alt="Foto Kotak Amal" style="width: 100px; height: 100px; object-fit: cover;">
                <?php } else { ?>
                    <p>Belum ada foto.</p>
                <?php } ?>
            </div>
            <div class="form-group">
                <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($data_kotak_amal['Foto']); ?>">
                <label>Unggah Foto Baru:</label>
                <input type="file" name="foto" accept="image/*">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="kotak-amal.php" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>