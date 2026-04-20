<?php
require('../laporan/nyambung.php');

$aksi = $_POST['aksi'];

if ($aksi === 'simpan') {
    $role_id = (int)$_POST['role_id'];
    $sub_module_id = (int)$_POST['sub_module_id'];
    $permissions = json_decode($_POST['permissions'], true);
    $parent_ids = isset($_POST['parent_ids']) ? json_decode($_POST['parent_ids'], true) : [];

    if ($role_id <= 0 || $sub_module_id <= 0) {
        echo json_encode(['status' => false, 'pesan' => 'Data tidak lengkap']);
        exit;
    }

    mysqli_begin_transaction($koneksi);

    try {
        // Hapus dari tabel akses menu
        $delAccess = "DELETE FROM rssh_new_app.user_role_access 
                      WHERE master_role_id = $role_id AND module_sub_id = $sub_module_id";
        mysqli_query($koneksi, $delAccess);

        // Hapus dari tabel detail permission
        $delPerms = "DELETE FROM rssh_new_app.user_role_permission 
                     WHERE master_role_id = $role_id AND sub_module_id = $sub_module_id";
        mysqli_query($koneksi, $delPerms);


        /* -----------------------------------------------------------
           2. INSERT DATA BARU (JIKA ADA YANG DICENTANG)
        ----------------------------------------------------------- */

        if (!empty($permissions)) {
            if (!empty($parent_ids)) {
                foreach ($parent_ids as $p_id) {
                    $p_id = (int)$p_id;
                    // Cek apakah sudah ada akses ke parent ini sebelumnya
                    $cekParent = mysqli_query($koneksi, "SELECT id FROM rssh_new_app.user_role_access 
                                                        WHERE master_role_id = $role_id 
                                                        AND module_sub_id = $p_id");

                    if (mysqli_num_rows($cekParent) == 0) {
                        // Jika belum ada, masukkan induknya ke tabel access
                        mysqli_query($koneksi, "INSERT INTO rssh_new_app.user_role_access 
                                               (master_role_id, module_sub_id) 
                                               VALUES ($role_id, $p_id)");
                    }
                }
            }
            $insAccess = "INSERT INTO rssh_new_app.user_role_access (master_role_id, module_sub_id) 
                          VALUES ($role_id, $sub_module_id)";

            if (!mysqli_query($koneksi, $insAccess)) {
                throw new Exception("Gagal simpan ke user_role_access: " . mysqli_error($koneksi));
            }

            // B. Insert ke user_role_permission (Looping setiap permission yang dicentang)
            foreach ($permissions as $row) {
                $perm_id = (int)$row['permission_id'];

                $insPerm = "INSERT INTO rssh_new_app.user_role_permission 
                            (master_role_id, permission_id, sub_module_id) 
                            VALUES ($role_id, $perm_id, $sub_module_id)";

                if (!mysqli_query($koneksi, $insPerm)) {
                    throw new Exception("Gagal simpan ke user_role_permission: " . mysqli_error($koneksi));
                }
            }
        }

        // Selesaikan Transaksi
        mysqli_commit($koneksi);
        echo json_encode(['status' => true, 'pesan' => 'Hak akses berhasil diperbarui']);
    } catch (Exception $e) {
        // rollback
        mysqli_rollback($koneksi);
        echo json_encode([
            'status' => false,
            'pesan' => 'Gagal simpan data',
            'error' => $e->getMessage()
        ]);
    }
    exit;
}
