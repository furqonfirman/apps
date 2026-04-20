<?php
require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

if ($aksi === 'simpan') {
    $kode_permission = trim($_POST['kode_permission']);
    $deskripsi = trim($_POST['deskripsi']);

    $kode_permission = mysqli_real_escape_string($koneksi, $kode_permission);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "INSERT INTO rssh_new_app.user_master_permission (kode_permission, deskripsi)
              VALUES ('$kode_permission', '$deskripsi')";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan' => 'Gagal menyimpan data',
            'error' => mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode([
        'status' => true,
        'pesan' => 'Data berhasil disimpan'
    ]);
    exit;
}

elseif ($aksi === 'update') {
    $id = (int)($_POST['id']);
    $kode_permission = trim($_POST['kode_permission']);
    $deskripsi = trim($_POST['deskripsi']);

    if ($id <= 0) {
        echo json_encode(['status'=>false,'pesan'=>'ID tidak valid']);
        exit;
    }

    if ($kode_permission === '') {
        echo json_encode(['status'=>false,'pesan'=>'Kode Permission wajib diisi']);
        exit;
    }

    $kode_permission = mysqli_real_escape_string($koneksi, $kode_permission);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "UPDATE rssh_new_app.user_master_permission 
              SET kode_permission='$kode_permission', deskripsi='$deskripsi' 
              WHERE id=$id";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status'=>false,'pesan'=>'Gagal mengupdate data','error'=>mysqli_error($koneksi)]);
        exit;
    }

    echo json_encode(['status'=>true,'pesan'=>'Data berhasil diupdate']);
    exit;
}

elseif ($aksi === 'delete') {
    $id = (int)($_POST['id']);
    if ($id <= 0) {
        echo json_encode(['status'=>false,'pesan'=>'ID tidak valid']);
        exit;
    }

    $query = "DELETE FROM rssh_new_app.user_master_permission WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status'=>false,'pesan'=>'Gagal menghapus data','error'=>mysqli_error($koneksi)]);
        exit;
    }

    echo json_encode(['status'=>true,'pesan'=>'Data berhasil dihapus']);
    exit;
}

echo json_encode([
    'status' => false,
    'pesan' => 'Aksi tidak valid'
]);
exit;
