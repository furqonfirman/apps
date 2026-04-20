<?php

require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

if ($aksi === 'simpan') {
    $nama = trim($_POST['nama_module']);
    $deskripsi = trim($_POST['deskripsi']);
    $aktif = (int)($_POST['aktif']);

    if ($nama === '') {
        echo json_encode([
            'status'=>false,
            'pesan'=>'Nama modul wajib diisi'
        ]);
        exit;
    }

    $nama = mysqli_real_escape_string($koneksi, $nama);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "INSERT INTO rssh_new_app.user_master_module (nama_module, deskripsi, aktif) 
              VALUES ('$nama','$deskripsi',$aktif)";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode([
            'status'=>false,
            'pesan'=>'Gagal menyimpan data'
        ]);
        exit;
    }

    echo json_encode([
        'status'=>true,
        'pesan'=>'Data berhasil disimpan'
    ]);
    exit;
}

elseif ($aksi === 'update') {
    $id = (int)($_POST['id']);
    $nama = trim($_POST['nama_module']);
    $deskripsi = trim($_POST['deskripsi']);
    $aktif = (int)($_POST['aktif']);

    if ($nama === '') {
        echo json_encode(['status'=>false,'pesan'=>'Nama modul wajib diisi']);
        exit;
    }

    $nama = mysqli_real_escape_string($koneksi, $nama);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "UPDATE rssh_new_app.user_master_module 
              SET nama_module='$nama', deskripsi='$deskripsi', aktif=$aktif 
              WHERE id=$id";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status'=>false,'pesan'=>'Gagal mengupdate data']);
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

    $query = "DELETE FROM rssh_new_app.user_master_module WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status'=>false,'pesan'=>'Gagal menghapus data']);
        exit;
    }

    echo json_encode(['status'=>true,'pesan'=>'Data berhasil dihapus']);
    exit;
}

echo json_encode([
    'status'=>false,
    'pesan'=>'A tidak valid'
]);
exit;
