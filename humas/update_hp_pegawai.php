<?php
require('../laporan/nyambung.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
    $hp = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);

    $query = "UPDATE rssh_hcr.pegawai SET HP = '$hp' WHERE PEGAWAI_ID = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        if (mysqli_affected_rows($koneksi) > 0) {
            echo json_encode(['success' => true, 'message' => 'Nomor HP berhasil diperbarui.']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Tidak ada perubahan data (Nomor HP sama).']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($koneksi)]);
    }
}
?>