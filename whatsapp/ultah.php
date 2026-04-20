<?php
include("../laporan/nyambung.php");
header('Content-Type: text/html; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
mysqli_set_charset($koneksi, "utf8mb4");

$token         = "PgW7Py8fxMwPn-qSfK32";
$category_name = "birthday";

$temp_query = "SELECT t.id, t.message 
               FROM rssh_new_app.wa_template t
               JOIN rssh_new_app.wa_category c ON t.category_id = c.id
               WHERE c.category_name = ? AND t.is_active = 1 LIMIT 1";

$stmt_temp = $koneksi->prepare($temp_query);
$stmt_temp->bind_param("s", $category_name);
$stmt_temp->execute();
$res_temp = $stmt_temp->get_result();
$data_temp = $res_temp->fetch_assoc();

if (!$data_temp) {
    die("Error: Template kategori '$category_name' tidak ditemukan.");
}

$template_id   = $data_temp['id'];
$template_body = $data_temp['message'];

$query = "SELECT 
            p.PEGAWAI_ID, 
            p.NIP,
            u.namaunit,
            j.JBT_NAMA as jabatan,
            p.HP, 
            CONCAT_WS(' ', p.GELAR_DPN, p.NAMA, p.GELAR_BLK) AS NAMA_LENGKAP_GELAR,
            p.TGLAHIR,
            (YEAR(CURDATE()) - YEAR(p.TGLAHIR)) AS UMUR_SEKARANG
        FROM rssh_hcr.pegawai p
        LEFT JOIN rssh_hcr.ms_unit u 
            ON p.idunit = u.idunit
        LEFT JOIN rssh_hcr.ms_jabatan j
            ON p.ID_JABATAN = j.JBT_ID
        WHERE 
            DATE_FORMAT(p.TGLAHIR, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')
            AND p.AKTIF = 1;";

$sql = mysqli_query($koneksi, $query);

while ($data = mysqli_fetch_assoc($sql)) {
    $nama       = trim(preg_replace('/\s+/', ' ', $data['NAMA_LENGKAP_GELAR']));
    $pegawai_id = $data['PEGAWAI_ID'];
    $umur       = $data['UMUR_SEKARANG'];
    $nomor_raw  = trim($data['HP']);
    $namaunit   = $data['namaunit'];
    $jabatan    = $data['jabatan'];

    $cek_query = "SELECT id, status FROM rssh_new_app.wa_message 
                  WHERE pegawai_id = ? 
                  AND category = ? 
                  AND DATE(created_at) = CURDATE()";

    $stmt_cek = $koneksi->prepare($cek_query);
    $stmt_cek->bind_param("is", $pegawai_id, $category_name);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();
    $existing_log = $result_cek->fetch_assoc();

    if ($existing_log && $existing_log['status'] == 'terkirim') {
        echo "Pesan sudah sukses terkirim ke $nama<br>";
        continue;
    }

    $existing_id = ($existing_log) ? $existing_log['id'] : null;

    $pesan_final = str_replace(['{{nama}}', '{{usia}}', '{{namaunit}}', '{{jabatan}}'], [$nama, $umur, $namaunit, $jabatan], $template_body);
    $nomor_hp = (substr($nomor_raw, 0, 2) == '08') ? '62' . substr($nomor_raw, 1) : $nomor_raw;

    $curl = curl_init();
    $data_post = http_build_query(['target' => $nomor_hp, 'message' => $pesan_final]);

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POSTFIELDS => $data_post,
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token",
            "Content-Type: application/x-www-form-urlencoded"
        ),
    ));

    $response  = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    $result = json_decode($response, true);
    $status_kirim = (isset($result['status']) && $result['status'] == true) ? 'terkirim' : 'gagal';
    $full_res     = $response ? $response : "No Response / Timeout";

    try {
        if ($existing_id) {
            // Jika sebelumnya gagal, UPDATE datanya
            $stmt_log = $koneksi->prepare("UPDATE rssh_new_app.wa_message 
                SET message = ?, status = ?, response_full = ?, status_code = ?, updated_at = NOW() 
                WHERE id = ?");
            $stmt_log->bind_param("ssssi", $pesan_final, $status_kirim, $full_res, $http_code, $existing_id);
            $action = "diperbarui (Update)";
        } else {
            // Jika belum ada INSERT baru
            $stmt_log = $koneksi->prepare("INSERT INTO rssh_new_app.wa_message 
                (pegawai_id, template_id, message, category, status, response_full, status_code, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt_log->bind_param("iissssi", $pegawai_id, $template_id, $pesan_final, $category_name, $status_kirim, $full_res, $http_code);
            $action = "disimpan (Insert)";
        }
        $stmt_log->execute();

        echo "Log $nama $action. Status Akhir: $status_kirim<br>";
    } catch (Exception $e) {
        echo "Gagal memproses log $nama: " . $e->getMessage() . "<br>";
    }
}
echo "Proses Selesai.";
