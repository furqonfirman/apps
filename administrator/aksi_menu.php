<?php
require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

if ($aksi === 'simpan') {
    $master_module_id = (int)($_POST['master_module_id']);
    $parent_id = (int)($_POST['parent_id']);
    $nama_sub_module = trim($_POST['nama_sub_module']);
    $url = trim($_POST['url']) ?: '#';
    $keterangan = trim($_POST['keterangan']);
    $urutan = trim($_POST['urutan']) ?: 0;
    $level = trim($_POST['level']);
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    if ($master_module_id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'Master Module ID wajib diisi']);
        exit;
    }

    if ($nama_sub_module === '') {
        echo json_encode(['status' => false, 'pesan' => 'Nama Menu wajib diisi']);
        exit;
    }

    $master_module_id = mysqli_real_escape_string($koneksi, $master_module_id);
    $parent_id = mysqli_real_escape_string($koneksi, $parent_id);
    $nama_sub_module = mysqli_real_escape_string($koneksi, $nama_sub_module);
    $url = mysqli_real_escape_string($koneksi, $url);
    $keterangan = mysqli_real_escape_string($koneksi, $keterangan);
    $urutan = mysqli_real_escape_string($koneksi, $urutan);
    $level = mysqli_real_escape_string($koneksi, $level);
    $aktif = mysqli_real_escape_string($koneksi, $aktif);

    $query = "INSERT INTO rssh_new_app.user_module_sub
              (master_module_id, parent_id, nama_sub_module, url, keterangan, urutan, level,aktif)
              VALUES ('$master_module_id','$parent_id','$nama_sub_module','$url','$keterangan','$urutan','$level','$aktif')";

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
} elseif ($aksi === 'update') {
    $id = (int)($_POST['id']);
    $master_module_id = (int)($_POST['master_module_id']);
    $parent_id = (int)($_POST['parent_id']);
    $nama_sub_module = trim($_POST['nama_sub_module']);
    $url = trim($_POST['url']) ?: '#';
    $keterangan = trim($_POST['keterangan']);
    $urutan = trim($_POST['urutan']) ?: 0;
    $level = trim($_POST['level']) ?: 0;
    $aktif = ($_POST['aktif'] == 1) ? 1 : 0;

    if ($id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'ID tidak valid']);
        exit;
    }

    if ($master_module_id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'Master Module ID wajib diisi']);
        exit;
    }

    if ($nama_sub_module === '') {
        echo json_encode(['status' => false, 'pesan' => 'Nama Menu wajib diisi']);
        exit;
    }

    $master_module_id = mysqli_real_escape_string($koneksi, $master_module_id);
    $parent_id = mysqli_real_escape_string($koneksi, $parent_id);
    $nama_sub_module = mysqli_real_escape_string($koneksi, $nama_sub_module);
    $url = mysqli_real_escape_string($koneksi, $url);
    $keterangan = mysqli_real_escape_string($koneksi, $keterangan);
    $urutan = mysqli_real_escape_string($koneksi, $urutan);
    $level = mysqli_real_escape_string($koneksi, $level);
    $aktif = mysqli_real_escape_string($koneksi, $aktif);

    $query = "UPDATE rssh_new_app.user_module_sub
              SET master_module_id='$master_module_id',
                  parent_id='$parent_id',
                  nama_sub_module='$nama_sub_module',
                  url='$url',
                  keterangan='$keterangan',
                  urutan='$urutan',
                  level='$level',
                  aktif='$aktif'
              WHERE id=$id";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status' => false, 'pesan' => 'Gagal mengupdate data', 'error' => mysqli_error($koneksi)]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Data berhasil diupdate']);
    exit;
} elseif ($aksi === 'delete') {
    $id = (int)($_POST['id']);
    if ($id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'ID tidak valid']);
        exit;
    }

    $query = "DELETE FROM rssh_new_app.user_module_sub WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status' => false, 'pesan' => 'Gagal menghapus data', 'error' => mysqli_error($koneksi)]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Data berhasil dihapus']);
    exit;
}

echo json_encode([
    'status' => false,
    'pesan' => 'Aksi tidak valid'
]);
exit;
