<?php
require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

/* =========================
   SIMPAN DATA ROLE
   ========================= */
if ($aksi === 'simpan') {

    $nama_role = trim($_POST['nama_role']);
    $deskripsi = trim($_POST['deskripsi']);
    $aktif = isset($_POST['aktif']) ? (int)$_POST['aktif'] : 1;

    if ($nama_role === '') {
        echo json_encode([
            'status' => false,
            'pesan' => 'Nama Role wajib diisi'
        ]);
        exit;
    }

    $nama_role = mysqli_real_escape_string($koneksi, $nama_role);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "
        INSERT INTO rssh_new_app.user_master_role
        (nama_role, deskripsi, aktif)
        VALUES ('$nama_role', '$deskripsi', $aktif)
    ";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal menyimpan data',
            'error'  => mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode([
        'status' => true,
        'pesan'  => 'Group Akses berhasil disimpan'
    ]);
    exit;
}


/* =========================
   UPDATE DATA ROLE
   ========================= */
elseif ($aksi === 'update') {

    $id = (int)($_POST['id']);
    $nama_role = trim($_POST['nama_role']);
    $deskripsi = trim($_POST['deskripsi']);
    $aktif = isset($_POST['aktif']) ? (int)$_POST['aktif'] : 1;

    if ($id <= 0) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'ID role tidak valid'
        ]);
        exit;
    }

    if ($nama_role === '') {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Nama Role wajib diisi'
        ]);
        exit;
    }

    $nama_role = mysqli_real_escape_string($koneksi, $nama_role);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

    $query = "
        UPDATE rssh_new_app.user_master_role
        SET nama_role='$nama_role',
            deskripsi='$deskripsi',
            aktif=$aktif
        WHERE id=$id
    ";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal mengupdate data',
            'error'  => mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode([
        'status' => true,
        'pesan'  => 'Group Akses berhasil diupdate'
    ]);
    exit;
}


/* =========================
   DELETE DATA ROLE
   ========================= */
elseif ($aksi === 'delete') {

    $id = (int)($_POST['id']);

    if ($id <= 0) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'ID role tidak valid'
        ]);
        exit;
    }

    $query = "
        DELETE FROM rssh_new_app.user_master_role
        WHERE id=$id
    ";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal menghapus data',
            'error'  => mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode([
        'status' => true,
        'pesan'  => 'Group Akses berhasil dihapus'
    ]);
    exit;
}


/* =========================
   AKSI TIDAK VALID
   ========================= */
echo json_encode([
    'status' => false,
    'pesan'  => 'Aksi tidak valid'
]);
exit;
