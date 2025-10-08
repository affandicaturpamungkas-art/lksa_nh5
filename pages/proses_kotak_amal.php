<?php
session_start();
include '../config/database.php';

// Fungsi untuk mengunggah file foto
function handle_upload($file) {
    $target_dir = "C:/xampp/htdocs/lksa_nh/assets/img/";
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed_extensions = array("jpg", "jpeg", "png", "gif");

    if (!in_array($file_extension, $allowed_extensions)) {
        return ['error' => "Maaf, hanya file JPG, JPEG, PNG, & GIF yang diizinkan."];
    }

    if ($file["size"] > 5000000) { // 5MB
        return ['error' => "Maaf, ukuran file terlalu besar."];
    }

    $unique_filename = uniqid('kotak_amal_') . '.' . $file_extension;
    $target_file = $target_dir . $unique_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['filename' => $unique_filename];
    } else {
        return ['error' => "Maaf, terjadi kesalahan saat mengunggah file Anda."];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form
    $id_lksa = $_POST['id_lksa'] ?? '';
    $nama_toko = $_POST['nama_toko'] ?? '';
    $alamat_toko = $_POST['alamat_toko'] ?? '';
    $nama_pemilik = $_POST['nama_pemilik'] ?? '';
    $wa_pemilik = $_POST['wa_pemilik'] ?? '';
    $email_pemilik = $_POST['email_pemilik'] ?? '';
    $jadwal_array = $_POST['jadwal_pengambilan'] ?? [];
    $gmaps_alamat = $_POST['gmaps_alamat'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $foto_path = null;

    // Menggabungkan jadwal pengambilan menjadi string
    $jadwal_pengambilan = implode(", ", $jadwal_array);
    
    // Menangani unggahan foto
    if (!empty($_FILES['foto']['name'])) {
        $upload_result = handle_upload($_FILES['foto']);
        if (isset($upload_result['error'])) {
            die($upload_result['error']);
        }
        $foto_path = $upload_result['filename'];
    }

    // Membuat ID Kotak Amal yang unik sesuai format KA_LKSA_NH_thbltgl_XXX
    $tgl_id = date('ymd');
    $counter_sql = "SELECT COUNT(*) AS total FROM KotakAmal WHERE ID_KotakAmal LIKE 'KA_LKSA_NH_{$tgl_id}_%'";
    $result = $conn->query($counter_sql);
    $row = $result->fetch_assoc();
    $counter = $row['total'] + 1;
    $id_kotak_amal = "KA_LKSA_NH_" . $tgl_id . "_" . str_pad($counter, 3, '0', STR_PAD_LEFT);

    // Kueri SQL untuk memasukkan data kotak amal
    $sql = "INSERT INTO KotakAmal (ID_KotakAmal, Id_lksa, Nama_Toko, Alamat_Toko, Nama_Pemilik, WA_Pemilik, Email, Jadwal_Pengambilan, Ket, Foto, Gmaps_alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error saat menyiapkan kueri: " . $conn->error);
    }

    $stmt->bind_param("sssssssssss", $id_kotak_amal, $id_lksa, $nama_toko, $alamat_toko, $nama_pemilik, $wa_pemilik, $email_pemilik, $jadwal_pengambilan, $keterangan, $foto_path, $gmaps_alamat);

    if ($stmt->execute()) {
        header("Location: kotak-amal.php");
        exit;
    } else {
        die("Error saat menyimpan data kotak amal: " . $stmt->error);
    }
} else {
    header("Location: tambah_kotak_amal.php");
    exit;
}

$conn->close();
?>