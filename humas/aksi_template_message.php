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
    $category_id = (int)$_POST['category_id'];
    $title       = trim($_POST['title']);
    $message     = trim($_POST['message']);
    $is_active   = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

    if ($category_id <= 0 || $title === '' || $message === '') {
        echo json_encode(['status' => false, 'pesan' => 'Data wajib diisi dengan lengkap']);
        exit;
    }

    $title   = mysqli_real_escape_string($koneksi, $title);
    $message = mysqli_real_escape_string($koneksi, $message);

    $query = "INSERT INTO rssh_new_app.wa_template
              (category_id, title, message, is_active)
              VALUES
              ($category_id, '$title', '$message', $is_active)";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal menyimpan template: ' . mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Template berhasil disimpan']);
    exit;
}

/* -----------------------------------------------------------
   2. AKSI UPDATE
----------------------------------------------------------- */
elseif ($aksi === 'update') {
    $id          = (int)$_POST['id'];
    $category_id = (int)$_POST['category_id'];
    $title       = trim($_POST['title']);
    $message     = trim($_POST['message']);
    $is_active   = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

    if ($id <= 0 || $category_id <= 0 || $title === '' || $message === '') {
        echo json_encode(['status' => false, 'pesan' => 'Data tidak lengkap atau ID salah']);
        exit;
    }

    $title   = mysqli_real_escape_string($koneksi, $title);
    $message = mysqli_real_escape_string($koneksi, $message);

    $query = "UPDATE rssh_new_app.wa_template
              SET category_id = $category_id,
                  title       = '$title',
                  message     = '$message',
                  is_active   = $is_active
              WHERE id = $id";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal mengupdate template: ' . mysqli_error($koneksi)
        ]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Template berhasil diupdate']);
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

    $query = "DELETE FROM rssh_new_app.wa_template WHERE id = $id";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        echo json_encode([
            'status' => false,
            'pesan'  => 'Data gagal dihapus atau masih digunakan tabel lain'
        ]);
        exit;
    }

    echo json_encode(['status' => true, 'pesan' => 'Template berhasil dihapus']);
    exit;
}

/* -----------------------------------------------------------
   RESPONSE DEFAULT
----------------------------------------------------------- */
echo json_encode([
    'status' => false,
    'pesan'  => 'Aksi tidak ditemukan'
]);
exit;
