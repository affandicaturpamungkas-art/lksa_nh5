<?php
session_start();
include '../config/database.php';

if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA') {
    die("Akses ditolak.");
}

$id_user = $_GET['id'] ?? '';

if ($id_user) {
    // Hapus file foto jika ada
    $get_foto_sql = "SELECT Foto FROM User WHERE Id_user = ?";
    $get_foto_stmt = $conn->prepare($get_foto_sql);
    $get_foto_stmt->bind_param("s", $id_user);
    $get_foto_stmt->execute();
    $foto_result = $get_foto_stmt->get_result();
    $foto_row = $foto_result->fetch_assoc();
    if ($foto_row && $foto_row['Foto']) {
        $file_path = "C:/xampp/htdocs/lksa_nh/assets/img/" . $foto_row['Foto'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $get_foto_stmt->close();
    
    // Hapus data pengguna dari database
    $sql = "DELETE FROM User WHERE Id_user = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_user);
    if ($stmt->execute()) {
        header("Location: users.php");
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    header("Location: users.php");
}

$stmt->close();
$conn->close();
exit;
?>