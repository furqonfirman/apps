<?php

require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

if ($aksi === 'simpan') {
    $pegawai_id = trim($_POST['pegawai_id']);
    $master_role_id = trim($_POST['master_role_id']);

    $pegawai_id = mysqli_real_escape_string($koneksi, $pegawai_id);
    $master_role_id = mysqli_real_escape_string($koneksi, $master_role_id);

    $cekDuplikat = "SELECT id FROM rssh_new_app.user_role 
                    WHERE pegawai_id = '$pegawai_id' 
                    AND master_role_id = '$master_role_id'";
    $resCek = mysqli_query($koneksi, $cekDuplikat);

    if (mysqli_num_rows($resCek) > 0) {
        // Jika ditemukan data yang sama
        echo json_encode([
            'status' => false,
            'pesan' => 'Pegawai tersebut sudah terdaftar di Group/Role ini!'
        ]);
        exit;
    }

    $query = "INSERT INTO rssh_new_app.user_role (pegawai_id, master_role_id) 
              VALUES ('$pegawai_id','$master_role_id')";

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
    $pegawai_id = trim($_POST['pegawai_id']);
    $master_role_id = trim($_POST['master_role_id']);

    $pegawai_id = mysqli_real_escape_string($koneksi, $pegawai_id);
    $master_role_id = mysqli_real_escape_string($koneksi, $master_role_id);
    $cekDuplikat = "SELECT id FROM rssh_new_app.user_role 
                    WHERE pegawai_id = '$pegawai_id' 
                    AND master_role_id = '$master_role_id'";
    $resCek = mysqli_query($koneksi, $cekDuplikat);

    if (mysqli_num_rows($resCek) > 0) {
        // Jika ditemukan data yang sama
        echo json_encode([
            'status' => false,
            'pesan' => 'Pegawai tersebut sudah terdaftar di Group/Role ini!'
        ]);
        exit;
    }

    $query = "UPDATE rssh_new_app.user_role 
              SET pegawai_id='$pegawai_id', master_role_id='$master_role_id'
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

    $query = "DELETE FROM rssh_new_app.user_role WHERE id=$id";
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
