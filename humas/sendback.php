<?php
header('Content-Type: application/json');


require('../laporan/nyambung.php'); 

try {
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception("id pesan not poundds.");
    }

    $id = $_POST['id'];
    $token = "PgW7Py8fxMwPn-qSfK32";

    if (!$koneksi) {
        throw new Exception("Gagal terhubung ke database.");
    }

    $query = "SELECT m.id, m.message, p.HP 
              FROM rssh_new_app.wa_message m 
              JOIN rssh_hcr.pegawai p ON m.pegawai_id = p.PEGAWAI_ID
              WHERE m.id = ?";
    
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        throw new Exception("Data pesan tidak ditemukan.");
    }

    $nomor_hp = $data['HP'];
    $pesan_final = $data['message'];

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

    $res_curl  = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    $res_json = json_decode($res_curl, true);
    $is_success = (isset($res_json['status']) && $res_json['status'] == true);
    
    $msg_fonnte = $is_success ? 
                  (isset($res_json['detail']) ? $res_json['detail'] : "Pesan berhasil dikirim.") : 
                  (isset($res_json['reason']) ? $res_json['reason'] : "Gagal kirim (API Error)");

    $status_db = $is_success ? 'terkirim' : 'gagal';

    $stmt_upd = $koneksi->prepare("UPDATE rssh_new_app.wa_message SET status = ?, response_full = ?, status_code = ?, updated_at = NOW() WHERE id = ?");
    $stmt_upd->bind_param("ssii", $status_db, $res_curl, $http_code, $id);
    
    if ($stmt_upd->execute()) {
        $response['status'] = $is_success ? 'success' : 'error';
        $response['message'] = $msg_fonnte;
        
        /* 
           $response['debug_response'] = $res_json; 
        */
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;