<?php
require('../laporan/nyambung.php');

// Pastikan request datang dari POST
if (!isset($_POST['aksi'])) {
    echo json_encode(['status' => false, 'pesan' => 'Aksi tidak valid']);
    exit;
}

$aksi = $_POST['aksi'];

/* -----------------------------------------------------------
   1. AKSI SIMPAN (INSERT)
----------------------------------------------------------- */
if ($aksi === 'simpan') {
    $nama = trim($_POST['category_name']);
    $deskripsi = trim($_POST['description']);

    if ($nama === '') {
        echo json_encode(['status' => false, 'pesan' => 'Nama kategori wajib diisi']);
        exit;
    }

    $nama = mysqli_real_escape_string($koneksi, $nama);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);
    $cek = mysqli_query($koneksi, "SELECT id FROM rssh_new_app.wa_category WHERE category_name = '$nama'");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(['status' => false, 'pesan' => 'Nama kategori sudah digunakan']);
        exit;
    }

    $query = "INSERT INTO rssh_new_app.wa_category (category_name, description) 
              VALUES ('$nama', '$deskripsi')";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status' => false, 'pesan' => 'Gagal menyimpan kategori: ' . mysqli_error($koneksi)]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Kategori berhasil disimpan']);
    exit;
}

/* -----------------------------------------------------------
   2. AKSI UPDATE
----------------------------------------------------------- */
elseif ($aksi === 'update') {
    $id = (int)$_POST['id'];
    $nama = trim($_POST['category_name']);
    $deskripsi = trim($_POST['description']);

    if ($id <= 0 || $nama === '') {
        echo json_encode(['status' => false, 'pesan' => 'Data tidak lengkap atau ID salah']);
        exit;
    }

    $nama = mysqli_real_escape_string($koneksi, $nama);
    $deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);
    $cek = mysqli_query($koneksi, "SELECT id FROM rssh_new_app.wa_category WHERE category_name = '$nama'");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(['status' => false, 'pesan' => 'Nama kategori sudah digunakan']);
        exit;
    }

    $query = "UPDATE rssh_new_app.wa_category 
              SET category_name = '$nama', 
                  description = '$deskripsi'
              WHERE id = $id";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode(['status' => false, 'pesan' => 'Gagal mengupdate kategori']);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Kategori berhasil diupdate']);
    exit;
}

/* -----------------------------------------------------------
   3. AKSI DELETE
----------------------------------------------------------- */
elseif ($aksi === 'delete') {
    $id = (int)$_POST['id'];

    if ($id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'ID tidak valid']);
        exit;
    }

    $query = "DELETE FROM rssh_new_app.wa_category WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    
    if (!$result) {
        echo json_encode(['status' => false, 'pesan' => 'Data gagal dihapus atau masih digunakan tabel lain']);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Kategori berhasil dihapus']);
    exit;
}

/* -----------------------------------------------------------
   RESPONSE DEFAULT
----------------------------------------------------------- */
echo json_encode([
    'status' => false,
    'pesan' => 'Aksi tidak ditemukan'
]);
exit;